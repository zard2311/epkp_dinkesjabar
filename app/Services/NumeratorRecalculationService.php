<?php

namespace App\Services;

use App\Dinkes\Performance;
use App\Dinkes\Indicator;
use App\Dinkes\SubAssessment;
use App\Dinkes\PartSubAssessment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * NumeratorRecalculationService
 *
 * Recalculates `numerator` di tabel performances ketika setting
 * `is_cumulative_numerator` pada indikator berubah.
 *
 * - `numerator_input` = nilai murni per-TW yang diinput user (TIDAK PERNAH berubah)
 * - `numerator`       = nilai untuk kalkulasi (kumulatif / per-TW sesuai setting saat ini)
 *
 * Dengan pendekatan ini, mengubah setting indikator tidak perlu re-input data.
 */
class NumeratorRecalculationService
{
    /**
     * Recalculate numerator for ALL performances of a given indicator.
     *
     * @param  int  $indicatorId
     * @param  int  $newIsCumulative  (1 = kumulatif, 0 = per-TW)
     * @return int  jumlah row yang di-update
     */
    public function recalculateForIndicator(int $indicatorId, int $newIsCumulative, bool $updateTotals = true): int
    {
        $indicator = Indicator::find($indicatorId);
        if (!$indicator) {
            return 0;
        }

        // Cari cluster indikator untuk optimasi PartSubAssessment
        $category = DB::table('categories')->where('id', $indicator->c_id)->first();
        $clusterType = $category ? (int)$category->cluster : null;

        $updated = 0;

        DB::transaction(function () use ($indicator, $newIsCumulative, $clusterType, $updateTotals, &$updated) {
            // Ambil semua performances indikator ini, kelompokkan per (puskesmas, tahun), urut TW
            $rows = DB::table('performances')
                ->join('assessments', 'performances.a_id', '=', 'assessments.id')
                ->where('performances.i_id', $indicator->id)
                ->whereNull('performances.deleted_at')
                ->select(
                    'performances.id',
                    'performances.sa_id',
                    'performances.numerator',
                    'performances.numerator_input',
                    'performances.denominator',
                    'performances.result',
                    'performances.status',
                    'assessments.user_id as puskesmas_user_id',
                    'assessments.year',
                    'assessments.type as tw'
                )
                ->orderBy('assessments.user_id')
                ->orderBy('assessments.year')
                ->orderBy('assessments.type')
                ->get();

            // Kelompokkan per (puskesmas_user_id + year)
            $groups = $rows->groupBy(fn($r) => $r->puskesmas_user_id . '_' . $r->year);
            $batchUpdates = [];
            $saDeltas = []; // sa_id => ['verified' => float, 'all' => float]

            foreach ($groups as $records) {
                $cumulativeSum = 0;

                foreach ($records as $record) {
                    // Gunakan numerator_input jika valid.
                    // Jika numerator_input bernilai 0 padahal numerator > 0 (karena migrasi lama),
                    // fallback ke numerator sebagai nilai murni yang diinput user
                    $rawInput = ($record->numerator_input !== null && !($record->numerator_input == 0 && (float)$record->numerator > 0))
                        ? (float)$record->numerator_input
                        : (float)$record->numerator;

                    if ($newIsCumulative == 1) {
                        // Kumulatif: akumulasi dari TW1 s.d TW ini
                        $cumulativeSum += $rawInput;
                        $newNumerator = $cumulativeSum;
                    } else {
                        // Per-TW: gunakan nilai murni TW ini
                        $newNumerator = $rawInput;
                    }

                    // Hitung result & result_old in-memory
                    [$resultOld, $result] = $this->calculateResultValues($newNumerator, (float)$record->denominator, $indicator);

                    // Hitung selisih result untuk update SubAssessment & PartSubAssessment instan
                    $oldResult = (float)$record->result;
                    $delta = $result - $oldResult;
                    if (abs($delta) > 0.0001 && $record->sa_id) {
                        if (!isset($saDeltas[$record->sa_id])) {
                            $saDeltas[$record->sa_id] = ['verified' => 0.0, 'all' => 0.0];
                        }
                        if ((int)$record->status == 2) {
                            $saDeltas[$record->sa_id]['verified'] += $delta;
                        }
                        $saDeltas[$record->sa_id]['all'] += $delta;
                    }

                    $batchUpdates[] = [
                        'id'              => $record->id,
                        'numerator'       => $newNumerator,
                        'numerator_input' => $rawInput,
                        'result_old'      => $resultOld,
                        'result'          => $result,
                    ];

                    $updated++;
                }
            }

            // Eksekusi batch update cepat menggunakan single SQL CASE statements
            $this->batchUpdatePerformances($batchUpdates);

            // Update sub_total_result dan sub_total_sa via delta CASE (instan < 0.1s, tanpa scan table 800rb baris)
            if ($updateTotals && !empty($saDeltas)) {
                $this->applySubAssessmentDeltas($saDeltas, $clusterType);
            }
        });

        // Sinkronisasi data agregat di tabel performance_per_regions (dashboard Kab/Kota & Provinsi)
        $this->syncPerformancePerRegionsForIndicator($indicator->id);

        Log::info("NumeratorRecalculation: indicator={$indicator->id}, is_cumulative={$newIsCumulative}, rows={$updated}");

        return $updated;
    }

    /**
     * Batch update performances using CASE statements in chunks of 250 rows
     *
     * @param  array  $updates
     */
    private function batchUpdatePerformances(array $updates): void
    {
        if (empty($updates)) {
            return;
        }

        foreach (array_chunk($updates, 250) as $chunk) {
            $ids = [];
            $numCases = '';
            $numInputCases = '';
            $resOldCases = '';
            $resCases = '';

            foreach ($chunk as $row) {
                $id = (int)$row['id'];
                $ids[] = $id;
                $num = (float)$row['numerator'];
                $numInput = (float)$row['numerator_input'];
                $resOld = (float)$row['result_old'];
                $res = (float)$row['result'];

                $numCases .= "WHEN {$id} THEN {$num} ";
                $numInputCases .= "WHEN {$id} THEN {$numInput} ";
                $resOldCases .= "WHEN {$id} THEN {$resOld} ";
                $resCases .= "WHEN {$id} THEN {$res} ";
            }

            $idList = implode(',', $ids);
            $sql = "UPDATE performances SET 
                numerator = CASE id {$numCases} END,
                numerator_input = CASE id {$numInputCases} END,
                result_old = CASE id {$resOldCases} END,
                result = CASE id {$resCases} END
                WHERE id IN ({$idList})";

            DB::statement($sql);
        }
    }

    /**
     * Hitung nilai result_old dan result (konversi) in-memory berdasarkan parameter indikator
     *
     * @param  float  $newNumerator
     * @param  float  $denominator
     * @param  Indicator  $indicator
     * @return array [float $resultOld, float $result]
     */
    public function calculateResultValues(float $newNumerator, float $denominator, $indicator): array
    {
        // Hitung result_old
        if ($newNumerator == 0 && $denominator == 0) {
            $resultOld = 100.0;
        } elseif ($indicator->is_times == 1) {
            $resultOld = ($denominator == 0) ? 0.0 : ($newNumerator / $denominator * 100);
        } else {
            $resultOld = ($denominator == 0) ? 0.0 : ($newNumerator / $denominator);
        }

        // Hitung result (konversi ke nilai akhir)
        if ($indicator->target_type == 1) {
            // Semakin tinggi semakin baik
            if ($resultOld >= $indicator->target) {
                $result = 100.0;
            } elseif ($newNumerator == 0 && $denominator == 0) {
                $result = 100.0;
            } elseif ($denominator == 0) {
                $result = 0.0;
            } else {
                if ($indicator->is_times == 1) {
                    $result = $newNumerator / ($denominator * $indicator->target / 100) * 100;
                } else {
                    $result = $newNumerator / ($denominator * $indicator->target / 100);
                }
            }
        } else {
            // Semakin rendah semakin baik
            if ($resultOld < $indicator->target) {
                $result = 100.0;
            } elseif ($newNumerator == 0 && $denominator == 0) {
                $result = 100.0;
            } elseif ($denominator == 0) {
                $result = 0.0;
            } else {
                $result = ($indicator->exclude_conversion == 0)
                    ? 100 - ((($resultOld - $indicator->target) / (100 - $indicator->target)) * 100)
                    : 0.0;
            }
        }

        return [round($resultOld, 2), round($result, 2)];
    }

    /**
     * Update sub_total_result dan sub_total_sa pada SubAssessment dan PartSubAssessment
     * secara instan menggunakan delta agregat (tanpa scan tabel performances ratusan ribu baris)
     *
     * @param  array  $saDeltas  [sa_id => ['verified' => float, 'all' => float]]
     * @param  int|null  $clusterType
     */
    public function applySubAssessmentDeltas(array $saDeltas, ?int $clusterType = null): void
    {
        if (empty($saDeltas)) {
            return;
        }

        $indicatorCount = Indicator::count();
        if ($indicatorCount == 0) {
            return;
        }

        $clusterCount = 0;
        if ($clusterType !== null) {
            $clusterCount = DB::table('indicators')
                ->join('categories', 'categories.id', '=', 'indicators.c_id')
                ->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
                ->whereNull('categories.deleted_at')
                ->whereNull('sub_categories.deleted_at')
                ->where('categories.cluster', $clusterType)
                ->count();
        }

        // 1. Batch update sub_assessments using delta CASE in chunks of 250
        $chunks = array_chunk($saDeltas, 250, true);
        foreach ($chunks as $chunk) {
            $ids = [];
            $verCases = '';
            $allCases = '';

            foreach ($chunk as $saId => $delta) {
                $saId = (int)$saId;
                $ids[] = $saId;
                $dVer = (float)($delta['verified'] / $indicatorCount);
                $dAll = (float)($delta['all'] / $indicatorCount);

                $verCases .= "WHEN {$saId} THEN {$dVer} ";
                $allCases .= "WHEN {$saId} THEN {$dAll} ";
            }

            if (!empty($ids)) {
                $idList = implode(',', $ids);
                $sql = "UPDATE sub_assessments SET 
                    sub_total_result = GREATEST(0, sub_total_result + CASE id {$verCases} ELSE 0 END),
                    sub_total_sa = GREATEST(0, sub_total_sa + CASE id {$allCases} ELSE 0 END)
                    WHERE id IN ({$idList})";
                DB::statement($sql);
            }
        }

        // 2. Batch update part_sub_assessments using delta CASE in chunks of 250
        if ($clusterType !== null && $clusterCount > 0) {
            foreach ($chunks as $chunk) {
                $saIds = [];
                $verCases = '';
                $allCases = '';

                foreach ($chunk as $saId => $delta) {
                    $saId = (int)$saId;
                    $saIds[] = $saId;
                    $dVer = (float)($delta['verified'] / $clusterCount);
                    $dAll = (float)($delta['all'] / $clusterCount);

                    $verCases .= "WHEN {$saId} THEN {$dVer} ";
                    $allCases .= "WHEN {$saId} THEN {$dAll} ";
                }

                if (!empty($saIds)) {
                    $saIdList = implode(',', $saIds);
                    $sql = "UPDATE part_sub_assessments SET 
                        sub_total_result = GREATEST(0, sub_total_result + CASE sa_id {$verCases} ELSE 0 END),
                        sub_total_sa = GREATEST(0, sub_total_sa + CASE sa_id {$allCases} ELSE 0 END)
                        WHERE sa_id IN ({$saIdList}) AND cluster_type = {$clusterType}";
                    DB::statement($sql);
                }
            }
        }
    }

    /**
     * Sinkronisasi data agregat di tabel performance_per_regions untuk indikator tertentu.
     * Digunakan oleh Dashboard Dinkes Kab/Kota & Provinsi.
     *
     * @param int $indicatorId
     */
    public function syncPerformancePerRegionsForIndicator(int $indicatorId): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('performance_per_regions')) {
            return;
        }

        // Jika skema bukan tabel agregat legacy (misal skema 2026 tanpa kolom sum_sa), lewati
        if (!\Illuminate\Support\Facades\Schema::hasColumn('performance_per_regions', 'sum_sa')) {
            return;
        }

        // Ambil total puskesmas per wilayah (role_id = 5)
        $puskCounts = DB::table('regions as r')
            ->leftJoin('admins as a', function ($join) {
                $join->on('a.region_id', '=', 'r.id')->whereNull('a.deleted_at');
            })
            ->leftJoin('model_has_roles as mhr', function ($join) {
                $join->on('mhr.model_id', '=', 'a.id')->where('mhr.role_id', 5);
            })
            ->whereNotNull('mhr.model_id')
            ->groupBy('r.id')
            ->select('r.id', DB::raw('COUNT(DISTINCT a.id) as total_pusk'))
            ->pluck('total_pusk', 'id')
            ->toArray();

        // Agregasi live performances untuk indikator ini
        $rows = DB::table('performances as p')
            ->join('assessments as a', 'a.id', '=', 'p.a_id')
            ->join('admins as adm', 'adm.id', '=', 'a.user_id')
            ->where('p.i_id', $indicatorId)
            ->whereNull('p.deleted_at')
            ->whereNull('a.deleted_at')
            ->groupBy('adm.region_id', 'a.year', 'a.type')
            ->select(
                'adm.region_id',
                'a.year',
                'a.type',
                DB::raw('COUNT(DISTINCT a.user_id) as total_assessment'),
                DB::raw('COUNT(DISTINCT CASE WHEN p.status = 2 THEN a.user_id END) as total_assessment_validated'),
                DB::raw('SUM(COALESCE(p.result, 0)) as sum_sa'),
                DB::raw('SUM(CASE WHEN p.status = 2 THEN COALESCE(p.result, 0) ELSE 0 END) as sum_validated')
            )
            ->get();

        foreach ($rows as $row) {
            $regId = $row->region_id;
            $totPusk = $puskCounts[$regId] ?? 1;
            $totAss = (int)$row->total_assessment;
            $totVal = (int)$row->total_assessment_validated;
            $sumSa = (float)$row->sum_sa;
            $sumVal = (float)$row->sum_validated;

            $resSaAll = $totPusk > 0 ? round($sumSa / $totPusk, 2) : 0;
            $resValAll = $totPusk > 0 ? round($sumVal / $totPusk, 2) : 0;
            $resSaIsi = $totAss > 0 ? round($sumSa / $totAss, 2) : 0;
            $resValIsi = $totVal > 0 ? round($sumVal / $totVal, 2) : 0;

            DB::table('performance_per_regions')
                ->where('region_id', $regId)
                ->where('i_id', $indicatorId)
                ->where('year', $row->year)
                ->where('type', $row->type)
                ->update([
                    'total_assessment' => $totAss,
                    'total_assessment_validated' => $totVal,
                    'sum_sa' => $sumSa,
                    'sum_validated' => $sumVal,
                    'result_sa_all' => $resSaAll,
                    'result_validated_all' => $resValAll,
                    'result_sa_isi' => $resSaIsi,
                    'result_validated_isi' => $resValIsi,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Sinkronisasi data agregat di tabel performance_per_regions untuk satu wilayah, indikator, tahun, dan TW.
     * Eksekusi instan (< 10ms) saat user input/update data performa.
     *
     * @param int $regionId
     * @param int $indicatorId
     * @param int $year
     * @param int $type
     */
    public function syncPerformancePerRegionsSingle(int $regionId, int $indicatorId, int $year, int $type): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('performance_per_regions')) {
            return;
        }

        // Jika skema bukan tabel agregat legacy (misal skema 2026 tanpa kolom sum_sa), lewati
        if (!\Illuminate\Support\Facades\Schema::hasColumn('performance_per_regions', 'sum_sa')) {
            return;
        }

        $totalPusk = DB::table('admins as a')
            ->join('model_has_roles as mhr', function ($join) {
                $join->on('mhr.model_id', '=', 'a.id')->where('mhr.role_id', 5);
            })
            ->where('a.region_id', $regionId)
            ->whereNull('a.deleted_at')
            ->count(DB::raw('DISTINCT a.id'));

        $totalPusk = $totalPusk > 0 ? $totalPusk : 1;

        $stats = DB::table('performances as p')
            ->join('assessments as a', 'a.id', '=', 'p.a_id')
            ->join('admins as adm', 'adm.id', '=', 'a.user_id')
            ->where('adm.region_id', $regionId)
            ->where('p.i_id', $indicatorId)
            ->where('a.year', $year)
            ->where('a.type', $type)
            ->whereNull('p.deleted_at')
            ->whereNull('a.deleted_at')
            ->select(
                DB::raw('COUNT(DISTINCT a.user_id) as total_assessment'),
                DB::raw('COUNT(DISTINCT CASE WHEN p.status = 2 THEN a.user_id END) as total_assessment_validated'),
                DB::raw('SUM(COALESCE(p.result, 0)) as sum_sa'),
                DB::raw('SUM(CASE WHEN p.status = 2 THEN COALESCE(p.result, 0) ELSE 0 END) as sum_validated')
            )
            ->first();

        $totAss = (int)($stats->total_assessment ?? 0);
        $totVal = (int)($stats->total_assessment_validated ?? 0);
        $sumSa = (float)($stats->sum_sa ?? 0);
        $sumVal = (float)($stats->sum_validated ?? 0);

        $resSaAll = round($sumSa / $totalPusk, 2);
        $resValAll = round($sumVal / $totalPusk, 2);
        $resSaIsi = $totAss > 0 ? round($sumSa / $totAss, 2) : 0;
        $resValIsi = $totVal > 0 ? round($sumVal / $totVal, 2) : 0;

        DB::table('performance_per_regions')
            ->where('region_id', $regionId)
            ->where('i_id', $indicatorId)
            ->where('year', $year)
            ->where('type', $type)
            ->update([
                'total_puskesmas' => $totalPusk,
                'total_assessment' => $totAss,
                'total_assessment_validated' => $totVal,
                'sum_sa' => $sumSa,
                'sum_validated' => $sumVal,
                'result_sa_all' => $resSaAll,
                'result_validated_all' => $resValAll,
                'result_sa_isi' => $resSaIsi,
                'result_validated_isi' => $resValIsi,
                'updated_at' => now(),
            ]);
    }
}
