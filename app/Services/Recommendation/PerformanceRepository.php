<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\DB;

/**
 * PerformanceRepository
 *
 * Data access untuk capaian kinerja (performances) — dipakai Path C.
 *
 * Catatan relasi: performances.i_id → indicators.id
 */
class PerformanceRepository
{
    /**
     * Ambil capaian (result_old) untuk puskesmas + indikator + periode penilaian.
     */
    public function getCapaianByPuskesmas(int $puskesmasUserId, int $i_id, int $year, int $triwulan): ?float
    {
        $row = DB::table('performances as p')
            ->join('sub_assessments as sa', 'sa.id', '=', 'p.sa_id')
            ->join('assessments as a', 'a.id', '=', 'p.a_id')
            ->where('sa.user_id', $puskesmasUserId)
            ->where('p.i_id', $i_id)
            ->where('a.year', $year)
            ->where('a.type', $triwulan)
            ->whereNull('p.deleted_at')
            ->whereNull('sa.deleted_at')
            ->whereNull('a.deleted_at')
            ->orderBy('p.updated_at', 'desc')
            ->first(['p.result_old']);

        if (!$row || $row->result_old === null) {
            return null;
        }

        return (float) $row->result_old;
    }

    /**
     * Ambil result_old untuk beberapa window (year, triwulan) — rolling failure rate.
     *
     * @param array<array{0:int,1:int}> $windows [[year, triwulan], ...]
     * @return array<float>
     */
    public function getCapaianHistoryByPuskesmas(int $puskesmasUserId, int $i_id, array $windows): array
    {
        if (empty($windows)) {
            return [];
        }

        $rows = DB::table('performances as p')
            ->join('sub_assessments as sa', 'sa.id', '=', 'p.sa_id')
            ->join('assessments as a', 'a.id', '=', 'p.a_id')
            ->where('sa.user_id', $puskesmasUserId)
            ->where('p.i_id', $i_id)
            ->whereNull('p.deleted_at')
            ->whereNull('sa.deleted_at')
            ->whereNull('a.deleted_at')
            ->where(function ($q) use ($windows) {
                foreach ($windows as $w) {
                    $q->orWhere(function ($q2) use ($w) {
                        $q2->where('a.year', (int) $w[0])->where('a.type', (int) $w[1]);
                    });
                }
            })
            ->get(['p.result_old']);

        $values = [];
        foreach ($rows as $row) {
            if ($row->result_old !== null) {
                $values[] = (float) $row->result_old;
            }
        }

        return $values;
    }
}
