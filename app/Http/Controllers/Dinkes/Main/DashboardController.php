<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Admins;
use App\Dinkes\Assessment;
use App\Dinkes\Category;
use App\Dinkes\CategoryManagement;
use App\Dinkes\Indicator;
use App\Dinkes\IndicatorManagement;
use App\Dinkes\Management;
use App\Dinkes\ManagementPerRegion;
use App\Dinkes\PartSubAssessment;
use App\Dinkes\Performance;
use App\Dinkes\PerformancePerRegion;
use App\Dinkes\Region;
use App\Dinkes\SubAssessment;
use App\Http\Controllers\Controller;
use App\Jobs\DashboardManagement;
use App\Jobs\DashboardPerformance;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public $title = 'Dashboard';
    public $type = 1;

    protected $cachedCategories = null;
    protected $cachedIndicatorCounts = null;
    protected $cachedMgmtCategories = null;
    protected $cachedMgmtIndicatorCounts = null;
    protected $livePerfCache = [];
    protected $liveMgmtCache = [];

    protected function getCachedCategories()
    {
        if ($this->cachedCategories === null) {
            $this->cachedCategories = Category::orderBy('orders', 'asc')->get();
        }
        return $this->cachedCategories;
    }

    protected function getCachedIndicatorCounts()
    {
        if ($this->cachedIndicatorCounts === null) {
            $this->cachedIndicatorCounts = Indicator::selectRaw('c_id, count(*) as count')
                ->groupBy('c_id')
                ->pluck('count', 'c_id')
                ->toArray();
        }
        return $this->cachedIndicatorCounts;
    }

    protected function getCachedMgmtCategories()
    {
        if ($this->cachedMgmtCategories === null) {
            $this->cachedMgmtCategories = CategoryManagement::orderBy('orders', 'asc')->get();
        }
        return $this->cachedMgmtCategories;
    }

    protected function getCachedMgmtIndicatorCounts()
    {
        if ($this->cachedMgmtIndicatorCounts === null) {
            $this->cachedMgmtIndicatorCounts = IndicatorManagement::selectRaw('c_id, count(*) as count')
                ->groupBy('c_id')
                ->pluck('count', 'c_id')
                ->toArray();
        }
        return $this->cachedMgmtIndicatorCounts;
    }

    public function getActiveYear()
    {
        $activeDb = session('active_epkp_db', config('database.connections.mysql.database', 'dinkes_epkp2026'));
        if (preg_match('/\d{4}/', $activeDb, $matches)) {
            return (int) $matches[0];
        }
        return (int) date('Y');
    }

    public function __construct()
    {
        ini_set('memory_limit', '512M');
        $this->middleware('auth:admin');
        $this->middleware('permission:assessment-kabupaten', [
            'only' =>
                [
                    'indexDinkes',
                    'spiderPerformanceDinkes',
                    'spiderManagementDinkes',
                    'pieStatusFilledPerRegion',
                    'exportDashboardPuskesmas',
                    'exportDashboardDinkes',
                ]
        ]);
        $this->middleware('permission:assessment-admin', [
            'only' =>
                [
                    'indexProv',
                    'generatePerformanceDinkesKabKota',
                    'generateManagementDinkesKabKota',
                    'generateNewPerformanceDinkesKabKota',
                    'generateNewManagementDinkesKabKota',
                    'exportDashboardProv',
                ]
        ]);
        $this->middleware('permission:assessment-user', [
            'only' =>
                ['index', 'spiderManagementPuskesmas', 'spiderPerformancePuskesmas', 'exportDashboardPuskesmas']
        ]);
    }

    public function indexProv(Request $request)//dashboard provinsi
    {
        $title = $this->title;
        $listRegion = Region::all();
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $regionId = isset($request->region) ? $request->region : 1;
        } else {
            $regionId = Auth::user()->region_id;
        }
        $region = Region::where('id', $regionId)->first();
        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;
        $isAnnual = in_array($type, [5, 6]);
        if ($isAnnual) {
            $hasAssessments = \App\Dinkes\Assessment::where('year', $year)->whereIn('type', [1, 2, 3, 4])->exists();
        } else {
            $hasAssessments = \App\Dinkes\Assessment::where('year', $year)->where('type', $type)->exists();
        }

        // Jika tidak ada assessment, cek tabel agregat
        if (!$hasAssessments) {
            $hasPerf = $isAnnual ? PerformancePerRegion::where('year', $year)->whereIn('type', [1, 2, 3, 4])->exists() : PerformancePerRegion::where('year', $year)->where('type', $type)->exists();
            if (!$hasPerf) {
                // Coba cari tahun terakhir yang punya data
                $latestYear = \App\Dinkes\Performance::join('assessments', 'assessments.id', '=', 'performances.a_id')
                    ->whereNull('assessments.deleted_at')
                    ->when(!$isAnnual, fn($q) => $q->where('assessments.type', $type))
                    ->when($isAnnual, fn($q) => $q->whereIn('assessments.type', [1, 2, 3, 4]))
                    ->max('assessments.year');
                if ($latestYear && $latestYear != $year && !isset($request->year_filter)) {
                    $year = $latestYear;
                } else {
                    return view('admin.dinkes.dashboard.dashboard-prov-empty', compact('title', 'year', 'type'));
                }
            }
        } else {
            // Ada assessments tapi mungkin belum ada data performances/managements
            $hasLivePerf = \App\Dinkes\Performance::join('assessments', 'assessments.id', '=', 'performances.a_id')
                ->where('assessments.year', $year)
                ->whereNull('assessments.deleted_at')
                ->when(!$isAnnual, fn($q) => $q->where('assessments.type', $type))
                ->when($isAnnual, fn($q) => $q->whereIn('assessments.type', [1, 2, 3, 4]))
                ->exists();
            if (!$hasLivePerf && !isset($request->year_filter)) {
                // Fallback ke tahun terakhir yang punya data
                $latestYear = \App\Dinkes\Performance::join('assessments', 'assessments.id', '=', 'performances.a_id')
                    ->whereNull('assessments.deleted_at')
                    ->when(!$isAnnual, fn($q) => $q->where('assessments.type', $type))
                    ->when($isAnnual, fn($q) => $q->whereIn('assessments.type', [1, 2, 3, 4]))
                    ->max('assessments.year');
                if ($latestYear) {
                    $year = $latestYear;
                }
            }
        }

        $activeDb = session('active_epkp_db', config('database.connections.mysql.database', 'dinkes_epkp2026'));
        $provCacheKey = "epkp_prov_viewdata_{$activeDb}_{$year}_{$type}";
        if ($request->has('refresh')) {
            Cache::forget($provCacheKey);
        }

        $viewData = Cache::remember($provCacheKey, 300, function () use ($title, $year, $type, $region, $regionId, $listRegion) {
        $performanceAll = $this->performanceIndicatorAll($listRegion, $year, $type);
        $managementAll = $this->managementIndicatorAll($listRegion, $year, $type);
        $spiderPerformance = $this->performanceAll($listRegion, $year, $type);
        $spiderManagement = $this->managementAll($listRegion, $year, $type);
        $statusFilled = $this->pieStatusFilledAll($listRegion, $year, $type);

        $categoryPerformance = Category::orderBy('orders', 'ASC')->get();
        $categoryManagement = CategoryManagement::orderBy('orders', 'ASC')->get();

        // ===== PERHITUNGAN TREN & TOP 10 KAB/KOTA UNTUK DASHBOARD PROVINSI =====
        $assessmentsProv = Assessment::with([
            'management',
            'subAssessmentPerformance.partSubAssessment',
            'admins.region'
        ])
        ->where('year', $year)
        ->whereIn('type', [1, 2, 3, 4])
        ->whereNull('deleted_at')
        ->whereHas('admins.ownRole', function ($q) {
            $q->where('role_id', 5);
        })
        ->get();

        // Kelompokkan assessment berdasarkan region_id
        $assessmentsByRegion = $assessmentsProv->groupBy(function ($as) {
            return optional($as->admins)->region_id;
        });

        $regionTrends = [];
        $regionPerformanceTrends = [];

        $rankCluster1 = [];
        $rankCluster2 = [];
        $rankCluster3 = [];
        $rankCluster4 = [];
        $rankCluster5 = [];
        $rankOverall  = [];

        $allPuskesmasProv = Admins::with('region')
            ->whereHas('ownRole', function ($q) {
                $q->where('role_id', 5);
            })
            ->get();
        $puskCountByRegion = $allPuskesmasProv->groupBy('region_id')->map->count();

        foreach ($listRegion as $reg) {
            $regAssessments = $assessmentsByRegion->get($reg->id) ?? collect();
            $totalPuskInReg = (int) ($puskCountByRegion->get($reg->id) ?? 0);

            // Hitung rata-rata per triwulan untuk grafik tren (TW 1 - 4)
            $regScoresMgmt = [null, null, null, null];
            $regScoresPerf = [null, null, null, null];

            for ($tw = 1; $tw <= 4; $tw++) {
                $twAsList = $regAssessments->where('type', $tw);
                if ($twAsList->isNotEmpty()) {
                    $mList = [];
                    $pList = [];
                    foreach ($twAsList as $asItem) {
                        if ($asItem->management && $asItem->management->sub_total_result !== null) {
                            $mList[] = floatval($asItem->management->sub_total_result);
                        }
                        if ($asItem->subAssessmentPerformance) {
                            $valP = floatval($asItem->subAssessmentPerformance->sub_total_result);
                            if ($valP <= 0 && $asItem->subAssessmentPerformance->partSubAssessment) {
                                $partVals = [];
                                foreach ([2, 3, 4, 5] as $cType) {
                                    $part = $asItem->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', $cType);
                                    if ($part && $part->sub_total_result !== null && floatval($part->sub_total_result) > 0) {
                                        $partVals[] = floatval($part->sub_total_result);
                                    }
                                }
                                if (count($partVals) > 0) {
                                    $valP = array_sum($partVals) / count($partVals);
                                }
                            }
                            if ($valP > 0) {
                                $pList[] = $valP;
                            }
                        }
                    }
                    if (count($mList) > 0) {
                        $regScoresMgmt[$tw - 1] = round(array_sum($mList) / count($mList), 2);
                    }
                    if (count($pList) > 0) {
                        $regScoresPerf[$tw - 1] = round(array_sum($pList) / count($pList), 2);
                    }
                }
            }

            $regionTrends[] = [
                'name' => $reg->name,
                'data' => $regScoresMgmt
            ];

            $regionPerformanceTrends[] = [
                'name' => $reg->name,
                'data' => $regScoresPerf
            ];

            // Hitung nilai per klaster untuk periode aktif (TW 1-4 atau Tahunan)
            if ($type == 5 || $type == 6) {
                // Mode Tahunan: Akumulasi progres triwulan untuk Pelayanan (Klaster 2-5) & Rata-rata untuk Manajemen (Klaster 1)
                $puskAssessmentsGroup = $regAssessments->groupBy('user_id');
                $puskMgmtScores = [];
                $puskC2Scores = [];
                $puskC3Scores = [];
                $puskC4Scores = [];
                $puskC5Scores = [];
                $puskPerfScores = [];

                foreach ($puskAssessmentsGroup as $uId => $pAsList) {
                    $c1Vals = [];
                    $c1ByTw = [];
                    $clusterByTw = [2 => [], 3 => [], 4 => [], 5 => []];

                    foreach ($pAsList as $asItem) {
                        $tw = $asItem->type;
                        if ($asItem->management && $asItem->management->sub_total_result !== null) {
                            $mVal = floatval($asItem->management->sub_total_result);
                            $c1ByTw[$tw] = $mVal;
                            if ($year < 2026 || $mVal > 0) {
                                $c1Vals[] = $mVal;
                            }
                        }
                        if ($asItem->subAssessmentPerformance && $asItem->subAssessmentPerformance->partSubAssessment) {
                            foreach ([2, 3, 4, 5] as $cType) {
                                $part = $asItem->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', $cType);
                                if ($part && $part->sub_total_result !== null) {
                                    $clusterByTw[$cType][$tw] = floatval($part->sub_total_result);
                                }
                            }
                        }
                    }

                    if ($year >= 2026) {
                        // Khusus 2026+: gunakan nilai input capaian Klaster 1 terakhir yang > 0 (tidak dirata-rata)
                        $latestC1 = 0;
                        foreach ([4, 3, 2, 1] as $twCand) {
                            if (($c1ByTw[$twCand] ?? 0) > 0) {
                                $latestC1 = $c1ByTw[$twCand];
                                break;
                            }
                        }
                        if ($latestC1 > 0 || !empty($c1ByTw)) {
                            $puskMgmtScores[] = $latestC1;
                        }
                    } elseif (count($c1Vals) > 0) {
                        $puskMgmtScores[] = array_sum($c1Vals) / count($c1Vals);
                    }

                    $cFinal = [];
                    // Deteksi periode kumulatif (2026+) atau puskesmas hanya mengisi TW 4
                    $allTwFilled = [];
                    foreach ([2, 3, 4, 5] as $cType) {
                        $allTwFilled = array_merge($allTwFilled, array_keys($clusterByTw[$cType]));
                    }
                    $allTwFilled = array_unique($allTwFilled);
                    $isKumulatifYear = ($year >= 2026);
                    $useDirectTw = $isKumulatifYear || ($type == 6) || (count($allTwFilled) === 1 && in_array(4, $allTwFilled));

                    if ($useDirectTw) {
                        if ($type == 6) {
                            $targetTw = 4;
                        } else {
                            // Pilih triwulan terbaru (4 -> 1) yang benar-benar memiliki nilai > 0 agar TW kosong tidak menimpa TW sebelumnya
                            $targetTw = null;
                            foreach ([4, 3, 2, 1] as $twCand) {
                                $sumCand = ($clusterByTw[2][$twCand] ?? 0) + ($clusterByTw[3][$twCand] ?? 0) + ($clusterByTw[4][$twCand] ?? 0) + ($clusterByTw[5][$twCand] ?? 0);
                                if ($sumCand > 0) {
                                    $targetTw = $twCand;
                                    break;
                                }
                            }
                            if ($targetTw === null) {
                                $targetTw = !empty($allTwFilled) ? max($allTwFilled) : 4;
                            }
                        }
                    }

                    foreach ([2, 3, 4, 5] as $cType) {
                        if ($useDirectTw) {
                            $val = $clusterByTw[$cType][$targetTw] ?? 0;
                            $cFinal[$cType] = min(100, round(floatval($val), 2));
                        } else {
                            // Mode Standar (2025 ke bawah): Akumulasi progres 4 triwulan (sum min(TW, 25))
                            $sum = 0;
                            for ($tw = 1; $tw <= 4; $tw++) {
                                $val = $clusterByTw[$cType][$tw] ?? 0;
                                $sum += min(max(0, $val), 25);
                            }
                            $cFinal[$cType] = min(100, round($sum, 2));
                        }
                    }

                    $puskC2Scores[] = $cFinal[2];
                    $puskC3Scores[] = $cFinal[3];
                    $puskC4Scores[] = $cFinal[4];
                    $puskC5Scores[] = $cFinal[5];
                    $puskPerfScores[] = array_sum($cFinal) / 4;
                }

                $divPusk   = $totalPuskInReg > 0 ? $totalPuskInReg : (count($puskPerfScores) ?: 1);
                $scoreC1   = count($puskMgmtScores) ? round(array_sum($puskMgmtScores) / $divPusk, 2) : 0;
                $scoreC2   = count($puskC2Scores)   ? round(array_sum($puskC2Scores)   / $divPusk, 2) : 0;
                $scoreC3   = count($puskC3Scores)   ? round(array_sum($puskC3Scores)   / $divPusk, 2) : 0;
                $scoreC4   = count($puskC4Scores)   ? round(array_sum($puskC4Scores)   / $divPusk, 2) : 0;
                $scoreC5   = count($puskC5Scores)   ? round(array_sum($puskC5Scores)   / $divPusk, 2) : 0;
                $scorePerf = count($puskPerfScores) ? round(array_sum($puskPerfScores) / $divPusk, 2) : 0;
            } else {
                // Mode Triwulan Tertentu (1, 2, 3, 4)
                $activeAsList = $regAssessments->where('type', $type);
                $c1Values = [];
                $c2Values = [];
                $c3Values = [];
                $c4Values = [];
                $c5Values = [];
                $perfValues = [];

                foreach ($activeAsList as $activeAs) {
                    if ($activeAs->management && $activeAs->management->sub_total_result !== null) {
                        $c1Values[] = floatval($activeAs->management->sub_total_result);
                    }
                    if ($activeAs->subAssessmentPerformance) {
                        if ($activeAs->subAssessmentPerformance->sub_total_result !== null) {
                            $perfValues[] = floatval($activeAs->subAssessmentPerformance->sub_total_result);
                        }
                        if ($activeAs->subAssessmentPerformance->partSubAssessment) {
                            $p2 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 2);
                            if ($p2 && $p2->sub_total_result !== null) $c2Values[] = floatval($p2->sub_total_result);
                            $p3 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 3);
                            if ($p3 && $p3->sub_total_result !== null) $c3Values[] = floatval($p3->sub_total_result);
                            $p4 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 4);
                            if ($p4 && $p4->sub_total_result !== null) $c4Values[] = floatval($p4->sub_total_result);
                            $p5 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 5);
                            if ($p5 && $p5->sub_total_result !== null) $c5Values[] = floatval($p5->sub_total_result);
                        }
                    }
                }

                $divPusk   = $totalPuskInReg > 0 ? $totalPuskInReg : (count($activeAsList) ?: 1);
                $scoreC1 = count($c1Values) ? round(array_sum($c1Values) / $divPusk, 2) : 0;
                $scoreC2 = count($c2Values) ? round(array_sum($c2Values) / $divPusk, 2) : 0;
                $scoreC3 = count($c3Values) ? round(array_sum($c3Values) / $divPusk, 2) : 0;
                $scoreC4 = count($c4Values) ? round(array_sum($c4Values) / $divPusk, 2) : 0;
                $scoreC5 = count($c5Values) ? round(array_sum($c5Values) / $divPusk, 2) : 0;
                $scorePerf = count($perfValues) ? round(array_sum($perfValues) / $divPusk, 2) : 0;
            }

            // Fallback: jika scorePerf 0 tapi klaster 2-5 ada nilai
            if ($scorePerf <= 0) {
                $clusterParts = array_filter([$scoreC2, $scoreC3, $scoreC4, $scoreC5], fn($v) => $v > 0);
                if (count($clusterParts) > 0) {
                    $scorePerf = round(array_sum($clusterParts) / count($clusterParts), 2);
                }
            }

            // Hitung kategori/kelompok Kab/Kota untuk tie-breaker dan badge
            $mgmtScoreKK = ($scoreC1 >= 8.5) ? 3 : (($scoreC1 >= 5.5) ? 2 : (($scoreC1 > 0) ? 1 : 0));
            $perfScoreKK = ($scorePerf >= 90.0) ? 3 : (($scorePerf >= 80.0) ? 2 : (($scorePerf > 0) ? 1 : 0));
            $minScoreKK  = ($mgmtScoreKK > 0 && $perfScoreKK > 0) ? min($mgmtScoreKK, $perfScoreKK) : 0;
            $kategoriKK  = ($minScoreKK == 3) ? 'Baik' : (($minScoreKK == 2) ? 'Cukup' : (($minScoreKK == 1) ? 'Kurang' : '-'));

            // Simpan ke array ranking jika memiliki data
            $regData = [
                'id'         => $reg->id,
                'name'       => $reg->name,
                'mgmt_score' => $scoreC1,
                'c2_score'   => $scoreC2,
                'c3_score'   => $scoreC3,
                'c4_score'   => $scoreC4,
                'c5_score'   => $scoreC5,
                'score'      => $scorePerf,
                'tier'       => $minScoreKK,
                'kategori'   => $kategoriKK,
            ];

            $rankCluster1[] = array_merge($regData, ['score' => $scoreC1]);
            $rankCluster2[] = array_merge($regData, ['score' => $scoreC2]);
            $rankCluster3[] = array_merge($regData, ['score' => $scoreC3]);
            $rankCluster4[] = array_merge($regData, ['score' => $scoreC4]);
            $rankCluster5[] = array_merge($regData, ['score' => $scoreC5]);
            $rankOverall[]  = $regData;
        }

        // Urutkan ranking (Score tertinggi di atas)
        usort($rankCluster1, fn($a, $b) => $b['score'] <=> $a['score']);
        usort($rankCluster2, fn($a, $b) => $b['score'] <=> $a['score']);
        usort($rankCluster3, fn($a, $b) => $b['score'] <=> $a['score']);
        usort($rankCluster4, fn($a, $b) => $b['score'] <=> $a['score']);
        usort($rankCluster5, fn($a, $b) => $b['score'] <=> $a['score']);
        // Rekap Keseluruhan: jika nilai pelayanan sama, prioritaskan nilai manajemen (Klaster 1)
        usort($rankOverall, function($a, $b) {
            if ($b['score'] == $a['score']) {
                $mgmtA = $a['mgmt_score'] ?? 0;
                $mgmtB = $b['mgmt_score'] ?? 0;
                if ($mgmtB != $mgmtA) {
                    return $mgmtB <=> $mgmtA;
                }
                return strcmp($a['name'], $b['name']);
            }
            return $b['score'] <=> $a['score'];
        });

        // Tampilkan seluruh klasemen Kab/Kota (tidak dibatasi top 10)
        $top10Cluster1 = $rankCluster1;
        $top10Cluster2 = $rankCluster2;
        $top10Cluster3 = $rankCluster3;
        $top10Cluster4 = $rankCluster4;
        $top10Cluster5 = $rankCluster5;
        $top10Overall  = $rankOverall;

        // ===== KLASEMEN 10 TERBAIK SELURUH PUSKESMAS DI JAWA BARAT =====
        $assessmentsByPuskProv = $assessmentsProv->groupBy('user_id');

        $puskRankCluster1 = [];
        $puskRankCluster2 = [];
        $puskRankCluster3 = [];
        $puskRankCluster4 = [];
        $puskRankCluster5 = [];
        $puskRankOverall  = [];

        foreach ($allPuskesmasProv as $puskItem) {
            $puskAsList = $assessmentsByPuskProv->get($puskItem->id) ?? collect();

            if ($type == 5 || $type == 6) {
                $c1Vals = [];
                $c1ByTw = [];
                $cByTw = [2 => [], 3 => [], 4 => [], 5 => []];

                foreach ($puskAsList as $asItem) {
                    $tw = $asItem->type;
                    if ($asItem->management && $asItem->management->sub_total_result !== null) {
                        $mVal = floatval($asItem->management->sub_total_result);
                        $c1ByTw[$tw] = $mVal;
                        if ($year < 2026 || $mVal > 0) {
                            $c1Vals[] = $mVal;
                        }
                    }
                    if ($asItem->subAssessmentPerformance && $asItem->subAssessmentPerformance->partSubAssessment) {
                        foreach ([2, 3, 4, 5] as $cType) {
                            $part = $asItem->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', $cType);
                            if ($part && $part->sub_total_result !== null) {
                                $cByTw[$cType][$tw] = floatval($part->sub_total_result);
                            }
                        }
                    }
                }

                if ($year >= 2026) {
                    // Khusus 2026+: gunakan nilai input capaian Klaster 1 terakhir yang > 0 (tidak dirata-rata)
                    $pScoreC1 = 0;
                    foreach ([4, 3, 2, 1] as $twCand) {
                        if (($c1ByTw[$twCand] ?? 0) > 0) {
                            $pScoreC1 = round($c1ByTw[$twCand], 2);
                            break;
                        }
                    }
                } else {
                    $pScoreC1 = count($c1Vals) ? round(array_sum($c1Vals) / count($c1Vals), 2) : 0;
                }

                $allTwFilled = [];
                foreach ([2, 3, 4, 5] as $cType) {
                    $allTwFilled = array_merge($allTwFilled, array_keys($cByTw[$cType]));
                }
                $allTwFilled = array_unique($allTwFilled);
                $isKumulatifYear = ($year >= 2026);
                $useDirectTw = $isKumulatifYear || ($type == 6) || (count($allTwFilled) === 1 && in_array(4, $allTwFilled));

                $targetTwPusk = 4;
                if ($useDirectTw) {
                    if ($type == 6) {
                        $targetTwPusk = 4;
                    } else {
                        $targetTwPusk = null;
                        foreach ([4, 3, 2, 1] as $twCand) {
                            $sumCand = ($cByTw[2][$twCand] ?? 0) + ($cByTw[3][$twCand] ?? 0) + ($cByTw[4][$twCand] ?? 0) + ($cByTw[5][$twCand] ?? 0);
                            if ($sumCand > 0) {
                                $targetTwPusk = $twCand;
                                break;
                            }
                        }
                        if ($targetTwPusk === null) {
                            $targetTwPusk = !empty($allTwFilled) ? max($allTwFilled) : 4;
                        }
                    }
                }

                $cFinalPusk = [];
                foreach ([2, 3, 4, 5] as $cType) {
                    if ($useDirectTw) {
                        $val = $cByTw[$cType][$targetTwPusk] ?? 0;
                        $cFinalPusk[$cType] = min(100, round(floatval($val), 2));
                    } else {
                        $sum = 0;
                        for ($tw = 1; $tw <= 4; $tw++) {
                            $val = $cByTw[$cType][$tw] ?? 0;
                            $sum += min(max(0, $val), 25);
                        }
                        $cFinalPusk[$cType] = min(100, round($sum, 2));
                    }
                }

                $pScoreC2 = $cFinalPusk[2];
                $pScoreC3 = $cFinalPusk[3];
                $pScoreC4 = $cFinalPusk[4];
                $pScoreC5 = $cFinalPusk[5];
                $pScorePerf = round(array_sum($cFinalPusk) / 4, 2);
            } else {
                $activeAs = $puskAsList->firstWhere('type', $type);
                $pScoreC1 = ($activeAs && $activeAs->management) ? round(floatval($activeAs->management->sub_total_result), 2) : 0;

                $pScoreC2 = 0; $pScoreC3 = 0; $pScoreC4 = 0; $pScoreC5 = 0; $pScorePerf = 0;
                if ($activeAs && $activeAs->subAssessmentPerformance) {
                    $pScorePerf = round(floatval($activeAs->subAssessmentPerformance->sub_total_result), 2);
                    if ($activeAs->subAssessmentPerformance->partSubAssessment) {
                        $p2 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 2);
                        if ($p2) $pScoreC2 = round(floatval($p2->sub_total_result), 2);
                        $p3 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 3);
                        if ($p3) $pScoreC3 = round(floatval($p3->sub_total_result), 2);
                        $p4 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 4);
                        if ($p4) $pScoreC4 = round(floatval($p4->sub_total_result), 2);
                        $p5 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 5);
                        if ($p5) $pScoreC5 = round(floatval($p5->sub_total_result), 2);
                    }
                }
            }

            if ($pScorePerf <= 0) {
                $clusterParts = array_filter([$pScoreC2, $pScoreC3, $pScoreC4, $pScoreC5], fn($v) => $v > 0);
                if (count($clusterParts) > 0) {
                    $pScorePerf = round(array_sum($clusterParts) / count($clusterParts), 2);
                }
            }

            $regionName = optional($puskItem->region)->name ?? '-';

            $puskRankCluster1[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScoreC1,
            ];
            $puskRankCluster2[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScoreC2,
            ];
            $puskRankCluster3[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScoreC3,
            ];
            $puskRankCluster4[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScoreC4,
            ];
            $puskRankCluster5[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScoreC5,
            ];

            $mgmtRankPusk = ($pScoreC1 >= 8.5) ? 3 : (($pScoreC1 >= 5.5) ? 2 : (($pScoreC1 > 0) ? 1 : 0));
            $perfRankPusk = ($pScorePerf >= 90.0) ? 3 : (($pScorePerf >= 80.0) ? 2 : (($pScorePerf > 0) ? 1 : 0));
            $minRankPusk  = ($mgmtRankPusk > 0 && $perfRankPusk > 0) ? min($mgmtRankPusk, $perfRankPusk) : 0;
            $kategoriPuskProv = ($minRankPusk == 3) ? 'Baik' : (($minRankPusk == 2) ? 'Cukup' : (($minRankPusk == 1) ? 'Kurang' : '-'));

            $puskRankOverall[] = [
                'id'          => $puskItem->id,
                'name'        => $puskItem->name,
                'region_name' => $regionName,
                'score'       => $pScorePerf,
                'mgmt_score'  => $pScoreC1,
                'c2_score'    => $pScoreC2,
                'c3_score'    => $pScoreC3,
                'c4_score'    => $pScoreC4,
                'c5_score'    => $pScoreC5,
                'kategori'    => $kategoriPuskProv,
            ];
        }

        $sortPuskDesc = function (&$arr) {
            usort($arr, function ($a, $b) {
                if ($b['score'] == $a['score']) {
                    $mgmtA = $a['mgmt_score'] ?? 0;
                    $mgmtB = $b['mgmt_score'] ?? 0;
                    if ($mgmtB != $mgmtA) {
                        return $mgmtB <=> $mgmtA;
                    }
                    return strcmp($a['name'], $b['name']);
                }
                return $b['score'] <=> $a['score'];
            });
        };

        $sortPuskDesc($puskRankCluster1);
        $sortPuskDesc($puskRankCluster2);
        $sortPuskDesc($puskRankCluster3);
        $sortPuskDesc($puskRankCluster4);
        $sortPuskDesc($puskRankCluster5);
        $sortPuskDesc($puskRankOverall);

        $top10PuskCluster1 = array_slice($puskRankCluster1, 0, 10);
        $top10PuskCluster2 = array_slice($puskRankCluster2, 0, 10);
        $top10PuskCluster3 = array_slice($puskRankCluster3, 0, 10);
        $top10PuskCluster4 = array_slice($puskRankCluster4, 0, 10);
        $top10PuskCluster5 = array_slice($puskRankCluster5, 0, 10);
        $top10PuskOverall  = array_slice($puskRankOverall,  0, 10);

        // ===== SCORECARD PROVINSI =====
        // Hitung berapa Kab/Kota yang sudah mengisi assessment pada periode ini
        $totalRegion       = $listRegion->count();
        $regionFilled      = 0; // Kab/Kota yang punya assessment pada periode ini
        $regionValidated   = 0; // Kab/Kota yang assessmentnya sudah ada nilai tervalidasi

        $allPuskesmasProv = Admins::with('region')
            ->whereHas('ownRole', function ($q) {
                $q->where('role_id', 5);
            })
            ->get();
        $puskCountByRegion = $allPuskesmasProv->groupBy('region_id')->map->count();

        foreach ($listRegion as $reg) {
            $regAssessments = $assessmentsByRegion->get($reg->id) ?? collect();
            $totalPuskInReg = (int) ($puskCountByRegion->get($reg->id) ?? 0);
            $activePeriodAs = in_array($type, [5, 6])
                ? $regAssessments
                : $regAssessments->where('type', $type);
            if ($activePeriodAs->isNotEmpty()) {
                $regionFilled++;
            }
            // Cek apakah ada nilai tervalidasi (management/kinerja tidak null/0)
            $hasValidated = $activePeriodAs->filter(function($a) {
                return ($a->management && $a->management->sub_total_result !== null)
                    || ($a->subAssessmentPerformance && $a->subAssessmentPerformance->sub_total_result !== null);
            })->isNotEmpty();
            if ($hasValidated) {
                $regionValidated++;
            }
        }
        $totalPuskesmasAll = $statusFilled['total_puskesmas'] ?? 0;
        $puskValidatedAll  = count(array_filter($statusFilled['table'] ?? [], fn($p) => (($p['performance'] ?? 0) > 0 || ($p['management'] ?? 0) > 0)));

        $scorecardProv = [
            'total_region'          => $totalRegion,
            'region_filled'         => $regionFilled,
            'region_validated'      => $regionValidated,
            'region_unfilled'       => $totalRegion - $regionFilled,
            'total_puskesmas'       => $totalPuskesmasAll,
            'puskesmas_validated'   => $puskValidatedAll,
        ];

        // ===== TABEL CAPAIAN SETIAP KABUPATEN / KOTA =====
        $regionListTable = [];
        $puskByRegionName = collect($statusFilled['table'] ?? [])->groupBy('region');
        foreach ($listRegion as $reg) {
            $regPusks = $puskByRegionName->get($reg->name) ?? collect();
            $nakReg = $this->calculateNilaiAkhirKabKota($regPusks->toArray());
            $regionListTable[] = [
                'id'                   => $reg->id,
                'name'                 => $reg->name,
                'total_puskesmas'      => $nakReg['total_puskesmas'],
                'pusk_validated_count' => $nakReg['pusk_validated_count'],
                'management_sa'        => $nakReg['management_sa'],
                'management_validated' => $nakReg['management_validated'],
                'management_score'     => $nakReg['management_score'],
                'management_status'    => $nakReg['management_status'],
                'performance_sa'       => $nakReg['performance_sa'],
                'performance_validated'=> $nakReg['performance_validated'],
                'performance_score'    => $nakReg['performance_score'],
                'performance_status'   => $nakReg['performance_status'],
                'kelompok'             => $nakReg['kelompok'],
                'kelompok_text'        => $nakReg['kelompok_text'],
            ];
        }

        // ===== NILAI AKHIR PROVINSI (rata-rata seluruh Kab/Kota) =====
        $allMgmtValidated  = [];
        $allMgmtSa         = [];
        $allPerfValidated  = [];
        $allPerfSa         = [];
        foreach ($regionListTable as $rItem) {
            if ($rItem['management_validated'] > 0) $allMgmtValidated[] = $rItem['management_validated'];
            if ($rItem['management_sa'] > 0)        $allMgmtSa[]        = $rItem['management_sa'];
            if ($rItem['performance_validated'] > 0)$allPerfValidated[] = $rItem['performance_validated'];
            if ($rItem['performance_sa'] > 0)       $allPerfSa[]        = $rItem['performance_sa'];
        }
        $avgMgmtValidated  = count($allMgmtValidated) ? round(array_sum($allMgmtValidated) / count($allMgmtValidated), 2) : 0;
        $avgPerfValidated  = count($allPerfValidated)  ? round(array_sum($allPerfValidated)  / count($allPerfValidated),  2) : 0;
        $avgMgmtSa         = count($allMgmtSa)         ? round(array_sum($allMgmtSa)         / count($allMgmtSa),         2) : 0;
        $avgPerfSa         = count($allPerfSa)          ? round(array_sum($allPerfSa)          / count($allPerfSa),          2) : 0;

        // Tentukan kelompok provinsi berdasarkan nilai manajemen + kinerja
        $mgmtScore = 0;
        $perfScore  = 0;
        if ($avgMgmtValidated >= 7) $mgmtScore = 3;
        elseif ($avgMgmtValidated >= 5) $mgmtScore = 2;
        elseif ($avgMgmtValidated > 0)  $mgmtScore = 1;
        if ($avgPerfValidated >= 80) $perfScore = 3;
        elseif ($avgPerfValidated >= 60) $perfScore = 2;
        elseif ($avgPerfValidated > 0)   $perfScore = 1;
        $kelompokProv = 0;
        if ($mgmtScore > 0 && $perfScore > 0) {
            $kelompokProv = min($mgmtScore, $perfScore);
        }
        $kelompokProvText = $kelompokProv == 3 ? 'Kelompok 1: Baik'
            : ($kelompokProv == 2 ? 'Kelompok 2: Cukup'
            : ($kelompokProv == 1 ? 'Kelompok 3: Kurang' : 'Belum Selesai'));
        $mgmtStatusText = $mgmtScore == 3 ? 'Baik' : ($mgmtScore == 2 ? 'Cukup' : ($mgmtScore == 1 ? 'Kurang' : '-'));
        $perfStatusText  = $perfScore  == 3 ? 'Baik' : ($perfScore  == 2 ? 'Cukup' : ($perfScore  == 1 ? 'Kurang' : '-'));

        $nilaiAkhirProv = [
            'management_sa'         => $avgMgmtSa,
            'management_validated'  => $avgMgmtValidated,
            'management_score'      => $mgmtScore,
            'management_status'     => $mgmtStatusText,
            'performance_sa'        => $avgPerfSa,
            'performance_validated' => $avgPerfValidated,
            'performance_score'     => $perfScore,
            'performance_status'    => $perfStatusText,
            'kelompok'              => $kelompokProv,
            'kelompok_text'         => $kelompokProvText,
            'region_validated_count'=> $regionValidated,
            'total_region'          => $totalRegion,
            'total_puskesmas'       => $totalPuskesmasAll,
            'pusk_validated_count'  => $puskValidatedAll,
        ];

        $viewData = compact(
                'title',
                'year',
                'type',
                'region',
                'regionId',
                'spiderPerformance',
                'spiderManagement',
                'statusFilled',
                'categoryPerformance',
                'performanceAll',
                'managementAll',
                'categoryManagement',
                'listRegion',
                'regionTrends',
                'regionPerformanceTrends',
                'top10Cluster1',
                'top10Cluster2',
                'top10Cluster3',
                'top10Cluster4',
                'top10Cluster5',
                'top10Overall',
                'top10PuskCluster1',
                'top10PuskCluster2',
                'top10PuskCluster3',
                'top10PuskCluster4',
                'top10PuskCluster5',
                'top10PuskOverall',
                'scorecardProv',
                'nilaiAkhirProv',
                'regionListTable'
            );
        return $viewData;
        });

        return view('admin.dinkes.dashboard.dashboard-prov', $viewData);
    }

    public function onlineUsers(Request $request)
    {
        $authUser = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if (!$authUser || (!$authUser->hasRole('SuperAdmin') && !$authUser->hasRole('Kabupaten'))) {
            abort(403, 'Akses terbatas hanya untuk Dinas Kesehatan Provinsi dan Kabupaten/Kota.');
        }

        $isKabupaten = $authUser->hasRole('Kabupaten');
        $userRegionId = $authUser->region_id;
        $regionName = null;

        if ($isKabupaten) {
            $region = \App\Dinkes\Region::find($userRegionId);
            $regionName = $region ? $region->name : 'Daerah';
            $title = 'Pengguna Puskesmas Online - ' . $regionName;
        } else {
            $title = 'Pengguna Sedang Online';
        }
        
        $onlineUsers = collect([]);
        try {
            // Dapatkan semua database tahun (2025, 2026, dst)
            $databases = \App\Services\PasswordSyncService::getAllowedDatabasesWithLabels();
            
            // Simpan koneksi aktif saat ini untuk dikembalikan nanti
            $currentDb = \Illuminate\Support\Facades\Config::get('database.connections.mysql.database');
            
            foreach ($databases as $dbName => $label) {
                // Pindah koneksi
                \Illuminate\Support\Facades\Config::set('database.connections.mysql.database', $dbName);
                \Illuminate\Support\Facades\DB::purge('mysql');
                \Illuminate\Support\Facades\DB::reconnect('mysql');
                
                // User umum (tabel users) hanya ditampilkan untuk SuperAdmin Provinsi
                // Dinkes Kab/Kota hanya melihat user Puskesmas
                $users = collect([]);
                if (!$isKabupaten && \Illuminate\Support\Facades\Schema::hasColumn('users', 'last_activity')) {
                    $users = \Illuminate\Support\Facades\DB::table('users')
                        ->select('id', 'name', 'last_activity')
                        ->whereNotNull('last_activity')
                        ->where('last_activity', '>=', now()->subMinutes(15))
                        ->get()
                        ->map(function($user) use ($label) {
                            $user->user_type = 'users';
                            $user->region_name = null;
                            $user->role_name = 'Umum';
                            $user->current_activity = \Illuminate\Support\Facades\Cache::get('user_activity_users_' . $user->id, 'other');
                            $user->active_db = $label;
                            return $user;
                        });
                }
                    
                $admins = collect([]);
                if (\Illuminate\Support\Facades\Schema::hasColumn('admins', 'last_activity')) {
                    $query = \Illuminate\Support\Facades\DB::table('admins')
                        ->leftJoin('regions', 'admins.region_id', '=', 'regions.id')
                        ->leftJoin('model_has_roles', function($join) {
                            $join->on('admins.id', '=', 'model_has_roles.model_id')
                                 ->where(function($q) {
                                     $q->where('model_has_roles.model_type', '=', 'App\Admins')
                                       ->orWhere('model_has_roles.model_type', 'like', '%Admins%');
                                 });
                        })
                        ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->select(
                            'admins.id', 
                            'admins.name', 
                            'admins.last_activity', 
                            'admins.region_id', 
                            'regions.name as region_name',
                            'roles.name as role_name'
                        )
                        ->whereNotNull('admins.last_activity')
                        ->where('admins.last_activity', '>=', now()->subMinutes(15));

                    if ($isKabupaten) {
                        // Dinkes Kab/Kota HANYA melihat user Puskesmas di wilayahnya
                        $query->where('admins.region_id', $userRegionId)
                              ->where(function($q) {
                                  $q->where('roles.name', 'Puskesmas')
                                    ->orWhereRaw('LOWER(roles.name) = ?', ['puskesmas']);
                              });
                    }

                    $admins = $query->get()
                        ->map(function($admin) use ($label) {
                            $admin->user_type = 'admins';
                            $admin->current_activity = \Illuminate\Support\Facades\Cache::get('user_activity_admins_' . $admin->id, 'other');
                            $admin->active_db = $label;
                            return $admin;
                        });
                }
                    
                $onlineUsers = $onlineUsers->concat($users)->concat($admins);
            }
            
            // Kembalikan koneksi semula
            \Illuminate\Support\Facades\Config::set('database.connections.mysql.database', $currentDb);
            \Illuminate\Support\Facades\DB::purge('mysql');
            \Illuminate\Support\Facades\DB::reconnect('mysql');
            
            // Hapus duplikat jika user yang sama login di dua DB, kita ambil yang terbaru
            $onlineUsers = $onlineUsers->sortByDesc('last_activity')->unique(function ($item) {
                return $item->user_type . '_' . $item->id;
            });
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("DashboardController Error: " . $e->getMessage());
        }

        return view('admin.dinkes.dashboard.online-users', compact('title', 'onlineUsers', 'isKabupaten', 'regionName'));
    }

    public function performanceIndicatorAll($listRegion, $year, $type) //dashboard provinsi
    {
        $regionCount = $listRegion->count() != 0 ? $listRegion->count() : 1;
        $regionIds = $listRegion->pluck('id')->toArray();

        if ($type == 5) {
            $allPerfs = PerformancePerRegion::where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->whereIn('region_id', $regionIds)
                ->get()
                ->groupBy('i_id');
        } else {
            $allPerfs = PerformancePerRegion::where('year', $year)
                ->where('type', $type)
                ->whereIn('region_id', $regionIds)
                ->get()
                ->groupBy('i_id');
        }

        // ---- FALLBACK: jika tabel agregat kosong, hitung langsung dari tabel performances ----
        if ($allPerfs->isEmpty()) {
            if ($type == 5) {
                $assessmentIds = Assessment::where('year', $year)->whereIn('type', [1, 2, 3, 4])->whereNull('deleted_at')->pluck('id')->toArray();
            } else {
                $assessmentIds = Assessment::where('year', $year)->where('type', $type)->whereNull('deleted_at')->pluck('id')->toArray();
            }
            $liveData = $this->buildLivePerformancePerRegion($assessmentIds);
            $allPerfs  = $liveData->groupBy('i_id');
        }

        $performanceIndicator = Indicator::join('categories', 'categories.id', '=', 'indicators.c_id')
            ->join('sub_categories', 'sub_categories.id', '=', 'indicators.sc_id')
            ->whereNull('categories.deleted_at')
            ->whereNull('sub_categories.deleted_at')
            ->select('indicators.*', 'categories.orders as cat_order')
            ->with(['category', 'subCategory'])
            ->orderBy('cat_order')
            ->get();

        $result = [];
        foreach ($performanceIndicator as $key => $indicator) {
            $perfs = $allPerfs->get($indicator->id);
            if ($type == 5) {
                if ($indicator->is_cumulative_numerator == 1) {
                    $sum_sa = 0;
                    $sum_validated = 0;
                    if ($perfs) {
                        foreach ($perfs->groupBy('region_id') as $rPerfs) {
                            $latest = $rPerfs->sortByDesc('type')->first();
                            if ($latest) {
                                $sum_sa += $latest->result_sa_all;
                                $sum_validated += $latest->result_validated_all;
                            }
                        }
                    }
                } else {
                    // Non-kumulatif: rata-rata per region dari TW yang tersedia
                    if ($perfs) {
                        $sum_sa = 0;
                        $sum_validated = 0;
                        foreach ($perfs->groupBy('region_id') as $rPerfs) {
                            $twCount = $rPerfs->count();
                            $sum_sa += $twCount > 0 ? $rPerfs->sum('result_sa_all') / $twCount : 0;
                            $sum_validated += $twCount > 0 ? $rPerfs->sum('result_validated_all') / $twCount : 0;
                        }
                    } else {
                        $sum_sa = 0;
                        $sum_validated = 0;
                    }
                }
            } else {
                $sum_sa = $perfs ? $perfs->sum('result_sa_all') : 0;
                $sum_validated = $perfs ? $perfs->sum('result_validated_all') : 0;
            }

            $target = $indicator->target_type == 1 ? '>=' : '<';
            $catOrders = $indicator->category ? $indicator->category->orders : '';
            $catName = $indicator->category ? $indicator->category->name : '';
            $subName = $indicator->subCategory ? $indicator->subCategory->name : '';

            $result[$key]['number'] = $catOrders . '.' . $indicator->orders;
            $result[$key]['category'] = $catName;
            $result[$key]['indicator_name'] = $indicator->name . '<br><small class="mb-0">' . $subName . '</small>';
            $result[$key]['target'] = $target . ' ' . $indicator->target . '%';
            $result[$key]['result_sa_all'] = round($sum_sa / $regionCount, 2);
            $result[$key]['result_validated_all'] = round($sum_validated / $regionCount, 2);
        }

        return $result;
    }

    public function managementIndicatorAll($listRegion, $year, $type)
    {
        $regionCount = $listRegion->count() != 0 ? $listRegion->count() : 1;
        $regionIds = $listRegion->pluck('id')->toArray();

        if ($type == 5) {
            $allMgmts = ManagementPerRegion::where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->whereIn('region_id', $regionIds)
                ->get()
                ->groupBy('i_id');
        } else {
            $allMgmts = ManagementPerRegion::where('year', $year)
                ->where('type', $type)
                ->whereIn('region_id', $regionIds)
                ->get()
                ->groupBy('i_id');
        }

        // ---- FALLBACK: jika tabel agregat kosong, hitung langsung dari tabel managements ----
        if ($allMgmts->isEmpty()) {
            if ($type == 5) {
                $assessmentIds = Assessment::where('year', $year)->whereIn('type', [1, 2, 3, 4])->whereNull('deleted_at')->pluck('id')->toArray();
            } else {
                $assessmentIds = Assessment::where('year', $year)->where('type', $type)->whereNull('deleted_at')->pluck('id')->toArray();
            }
            $liveData = $this->buildLiveManagementPerRegion($assessmentIds);
            $allMgmts  = $liveData->groupBy('i_id');
        }

        $managementIndicator = IndicatorManagement::with(['category', 'subCategory'])->get();

        $result = [];
        foreach ($managementIndicator as $key => $indicator) {
            $mgmts = $allMgmts->get($indicator->id);
            // Untuk type 5 tahunan: 2026+ gunakan nilai input capaian TW terakhir (tidak dirata-rata); 2025 rata-rata
            if ($type == 5 && $mgmts) {
                $sum_sa = 0;
                $sum_validated = 0;
                if ($year >= 2026) {
                    foreach ($mgmts->groupBy('region_id') as $rMgmts) {
                        $sorted = $rMgmts->sortByDesc('type');
                        $latestSa = $sorted->first(fn($x) => floatval($x->result_sa_all) > 0) ?? $sorted->first();
                        $latestVal = $sorted->first(fn($x) => floatval($x->result_validated_all) > 0) ?? $sorted->first();
                        $sum_sa += $latestSa ? floatval($latestSa->result_sa_all) : 0;
                        $sum_validated += $latestVal ? floatval($latestVal->result_validated_all) : 0;
                    }
                } else {
                    foreach ($mgmts->groupBy('region_id') as $rMgmts) {
                        $twCount = $rMgmts->count();
                        $sum_sa += $twCount > 0 ? $rMgmts->sum('result_sa_all') / $twCount : 0;
                        $sum_validated += $twCount > 0 ? $rMgmts->sum('result_validated_all') / $twCount : 0;
                    }
                }
            } else {
                $sum_sa = $mgmts ? $mgmts->sum('result_sa_all') : 0;
                $sum_validated = $mgmts ? $mgmts->sum('result_validated_all') : 0;
            }

            $target = $indicator->target_type == 1 ? '>=' : '<';
            $catOrders = $indicator->category ? $indicator->category->orders : '';
            $catName = $indicator->category ? $indicator->category->name : '';
            $subName = $indicator->subCategory ? $indicator->subCategory->name : '';

            $result[$key]['number'] = $catOrders . '.' . $indicator->orders;
            $result[$key]['category'] = $catName;
            $result[$key]['indicator_name'] = $indicator->name . '<br><small class="mb-0">' . $subName . '</small>';
            $result[$key]['target'] = $target . ' ' . $indicator->target . '%';
            $result[$key]['result_sa_all'] = round($sum_sa / $regionCount, 2);
            $result[$key]['result_validated_all'] = round($sum_validated / $regionCount, 2);
        }

        return $result;
    }

    public function performanceAll($listRegion, $year, $type)
    {
        $regionIds = $listRegion->pluck('id')->toArray();
        if ($type == 5) {
            $allPerfsFlat = PerformancePerRegion::where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->whereIn('region_id', $regionIds)
                ->get();
        } else {
            $allPerfsFlat = PerformancePerRegion::where('year', $year)
                ->where('type', $type)
                ->whereIn('region_id', $regionIds)
                ->get();
        }

        // ---- FALLBACK: jika tabel agregat kosong, gunakan data live ----
        if ($allPerfsFlat->isEmpty()) {
            if ($type == 5) {
                $assessmentIds = Assessment::where('year', $year)->whereIn('type', [1, 2, 3, 4])->whereNull('deleted_at')->pluck('id')->toArray();
            } else {
                $assessmentIds = Assessment::where('year', $year)->where('type', $type)->whereNull('deleted_at')->pluck('id')->toArray();
            }
            // Untuk spider chart, gunakan satu koleksi tanpa region (semua jadi satu region virtual)
            $liveData = $this->buildLivePerformancePerRegion($assessmentIds);
            $allPerfs = $liveData->groupBy(fn($i) => 'global');
        } else {
            $allPerfs = $allPerfsFlat->groupBy('region_id');
        }

        $allPerformancePerRegion = [];
        // Jika mode fallback (global), iterasi hanya sekali
        $iterKeys = $allPerfs->has('global') ? ['global'] : $listRegion->pluck('id')->toArray();
        foreach ($iterKeys as $regionKey) {
            $performancePerRegion = $allPerfs->get($regionKey, collect());
            if ($type == 5 && $performancePerRegion->isNotEmpty() && !$allPerfs->has('global')) {
                $performancePerRegion = $performancePerRegion->groupBy('i_id')->map(function ($items) {
                    $first = clone $items->first();
                    $indicator = Indicator::find($first->i_id);
                    if ($indicator && $indicator->is_cumulative_numerator == 1) {
                        $latest = $items->sortByDesc('type')->first();
                        $first->result_sa_all = $latest->result_sa_all;
                        $first->result_validated_all = $latest->result_validated_all;
                    } else {
                        // Non-kumulatif: rata-rata dari TW yang tersedia (bukan selalu /4)
                        $twCount = $items->count();
                        $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                        $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                    }
                    return $first;
                })->values();
            }
            $allPerformancePerRegion[] = $this->spiderPerformanceDinkes($performancePerRegion);
        }
        $regionCount = $listRegion->count() != 0 ? $listRegion->count() : 1;
        $result = [
            'category' => [],
            'performance_sa' => [],
            'performance_validated' => [],
            'table' => []
        ];
        foreach ($allPerformancePerRegion as $item) {
            $result['category'] = $item['category'];
            foreach ($item['performance_sa'] as $key => $i) {
                $result['performance_sa'][$key] = ($result['performance_sa'][$key] ?? 0) + $i;
            }
            foreach ($item['performance_validated'] as $key => $i) {
                $result['performance_validated'][$key] = ($result['performance_validated'][$key] ?? 0) + $i;
            }
        }
        $divided = [
            'category' => $result['category'],
            'performance_sa' => [],
            'performance_validated' => [],
            'table' => []
        ];
        foreach ($result['performance_sa'] as $keyA => $i) {
            $divided['performance_sa'][$keyA] = $i / $regionCount;
        }
        foreach ($result['performance_validated'] as $keyB => $i) {
            $divided['performance_validated'][$keyB] = $i / $regionCount;
        }
        foreach ($result['category'] as $keyC => $i) {
            $divided['table'][$keyC] = [
                'name' => $i,
                'sa' => $divided['performance_sa'][$keyC] ?? 0,
                'validated' => $divided['performance_validated'][$keyC] ?? 0
            ];
        }
        return $divided;
    }

    /**
     * Build a PerformancePerRegion-compatible collection from live performances table.
     * Used as fallback when performance_per_regions has no data for the given period.
     */
    protected function buildLivePerformancePerRegion(array $assessmentIds): \Illuminate\Support\Collection
    {
        if (empty($assessmentIds)) return collect();

        $cacheKey = md5(implode(',', $assessmentIds));
        if (isset($this->livePerfCache[$cacheKey])) {
            return $this->livePerfCache[$cacheKey];
        }

        $indicators = Indicator::with(['category', 'subCategory'])->get()->keyBy('id');

        // Agregasi langsung di SQL agar tidak menghidrasi ratusan ribu model Eloquent ke memori
        $rows = DB::table('performances')
            ->whereIn('a_id', $assessmentIds)
            ->where(function ($q) {
                $q->whereNotNull('result')
                  ->orWhere(function ($q2) {
                      $q2->whereNotNull('numerator')->whereNotNull('denominator');
                  });
            })
            ->selectRaw('
                i_id,
                COUNT(*) as total_assessment,
                SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total_validated,
                SUM(CASE WHEN COALESCE(result, 0) = 0 AND denominator > 0 THEN (numerator / denominator) * 100 ELSE COALESCE(result, 0) END) as sum_result,
                SUM(CASE WHEN status = 2 THEN (CASE WHEN COALESCE(result, 0) = 0 AND denominator > 0 THEN (numerator / denominator) * 100 ELSE COALESCE(result, 0) END) ELSE 0 END) as sum_validated
            ')
            ->groupBy('i_id')
            ->get();

        $collection = collect();
        foreach ($rows as $row) {
            $indicator = $indicators->get($row->i_id);
            if (!$indicator) continue;

            $totalAssessment = (int) $row->total_assessment;
            $totalValidated  = (int) $row->total_validated;
            $sumResult       = (float) $row->sum_result;
            $sumValidated    = (float) $row->sum_validated;

            $result_sa_all        = $totalAssessment > 0 ? $sumResult / $totalAssessment : 0;
            $result_validated_all = $totalAssessment > 0 ? $sumValidated / $totalAssessment : 0;

            $obj = (object) [
                'i_id'                       => $row->i_id,
                'c_id'                       => $indicator->c_id,
                'indicator'                  => $indicator,
                'total_assessment'           => $totalAssessment,
                'total_assessment_validated' => $totalValidated,
                'result_sa_all'              => $result_sa_all,
                'result_validated_all'       => $result_validated_all,
                'result_sa_isi'              => $result_sa_all,
                'result_validated_isi'       => $result_validated_all,
            ];
            $collection->push($obj);
        }

        $this->livePerfCache[$cacheKey] = $collection;
        return $collection;
    }

    /**
     * Build a ManagementPerRegion-compatible collection from live managements table.
     * Used as fallback when management_per_regions has no data for the given period.
     */
    protected function buildLiveManagementPerRegion(array $assessmentIds): \Illuminate\Support\Collection
    {
        if (empty($assessmentIds)) return collect();

        $cacheKey = md5(implode(',', $assessmentIds));
        if (isset($this->liveMgmtCache[$cacheKey])) {
            return $this->liveMgmtCache[$cacheKey];
        }

        $indicators = IndicatorManagement::with(['category', 'subCategory'])->get()->keyBy('id');

        // Agregasi langsung di SQL agar tidak menghidrasi ratusan ribu model Eloquent ke memori
        $rows = DB::table('managements')
            ->whereIn('a_id', $assessmentIds)
            ->whereNotNull('value')
            ->selectRaw('
                i_id,
                COUNT(*) as total_assessment,
                SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total_validated,
                SUM(COALESCE(value, 0)) as sum_value,
                SUM(CASE WHEN status = 2 THEN COALESCE(value, 0) ELSE 0 END) as sum_validated
            ')
            ->groupBy('i_id')
            ->get();

        $collection = collect();
        foreach ($rows as $row) {
            $indicator = $indicators->get($row->i_id);
            if (!$indicator) continue;

            $totalAssessment = (int) $row->total_assessment;
            $totalValidated  = (int) $row->total_validated;
            $sumValue        = (float) $row->sum_value;
            $sumValidated    = (float) $row->sum_validated;

            $result_sa_all        = $totalAssessment > 0 ? $sumValue / $totalAssessment : 0;
            $result_validated_all = $totalAssessment > 0 ? $sumValidated / $totalAssessment : 0;

            $obj = (object) [
                'i_id'                       => $row->i_id,
                'c_id'                       => $indicator->c_id,
                'indicator'                  => $indicator,
                'total_assessment'           => $totalAssessment,
                'total_assessment_validated' => $totalValidated,
                'result_sa_all'              => $result_sa_all,
                'result_validated_all'       => $result_validated_all,
                'result_sa_isi'              => $result_sa_all,
                'result_validated_isi'       => $result_validated_all,
            ];
            $collection->push($obj);
        }

        $this->liveMgmtCache[$cacheKey] = $collection;
        return $collection;
    }

    public function spiderPerformanceDinkes($performanceAll)
    {
        $sa = [];
        $validated = [];
        $table = [];
        $category = $this->getCachedCategories();
        $indicatorCounts = $this->getCachedIndicatorCounts();
        if ($performanceAll && $performanceAll->isNotEmpty()) {
            foreach ($category as $key => $cat) {
                $indicatorCount = $indicatorCounts[$cat->id] ?? 0;
                $performance = $performanceAll->where('c_id', $cat->id);
                $sum_sa = 0;
                $sum_validated = 0;
                foreach ($performance as $per) {
                    $sum_sa += $per->result_sa_all;
                    $sum_validated += $per->result_validated_all;
                }
                $sa_cal = $indicatorCount ? $sum_sa / $indicatorCount : 0;
                $validated_cal = $indicatorCount ? $sum_validated / $indicatorCount : 0;
                $table[$key]['name'] = $cat->name;
                $table[$key]['sa'] = $sa_cal;
                $table[$key]['validated'] = $validated_cal;
                $sa[$key] = $sa_cal;
                $validated[$key] = $validated_cal;
            }
            $categoryNames = $category->pluck('name')->toArray();
        } else {
            $categoryNames = $category->pluck('name')->toArray();
        }
        $result['category'] = $categoryNames;
        $result['performance_sa'] = $sa;
        $result['performance_validated'] = $validated;
        $result['table'] = $table;
        return $result;
    }

    public function spiderPerformanceDinkesCluster($performanceAll, $cluster)
    {
        $sa = [];
        $validated = [];
        $table = [];
        $category = $this->getCachedCategories()->where('cluster', $cluster);
        $indicatorCounts = $this->getCachedIndicatorCounts();
        if ($performanceAll && $performanceAll->isNotEmpty()) {
            foreach ($category as $key => $cat) {
                $indicatorCount = $indicatorCounts[$cat->id] ?? 0;
                $performance = $performanceAll->where('c_id', $cat->id);
                $sum_sa = 0;
                $sum_validated = 0;
                foreach ($performance as $per) {
                    $sum_sa += $per->result_sa_all;
                    $sum_validated += $per->result_validated_all;
                }
                $sa_cal = $indicatorCount ? $sum_sa / $indicatorCount : 0;
                $validated_cal = $indicatorCount ? $sum_validated / $indicatorCount : 0;
                $table[$key]['name'] = $cat->name;
                $table[$key]['sa'] = $sa_cal;
                $table[$key]['validated'] = $validated_cal;
                $sa[$key] = $sa_cal;
                $validated[$key] = $validated_cal;
            }
            $categoryNames = $category->pluck('name')->toArray();
        } else {
            $categoryNames = $category->pluck('name')->toArray();
        }
        $result['category'] = $categoryNames;
        $result['performance_sa'] = array_values($sa);
        $result['performance_validated'] = array_values($validated);
        $result['table'] = array_values($table);
        return $result;
    }

    public function managementAll($listRegion, $year, $type)
    {
        $regionIds = $listRegion->pluck('id')->toArray();
        if ($type == 5) {
            $allMgmtsFlat = ManagementPerRegion::where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->whereIn('region_id', $regionIds)
                ->get();
        } else {
            $allMgmtsFlat = ManagementPerRegion::where('year', $year)
                ->where('type', $type)
                ->whereIn('region_id', $regionIds)
                ->get();
        }

        // ---- FALLBACK: jika tabel agregat kosong, gunakan data live ----
        if ($allMgmtsFlat->isEmpty()) {
            if ($type == 5) {
                $assessmentIds = Assessment::where('year', $year)->whereIn('type', [1, 2, 3, 4])->whereNull('deleted_at')->pluck('id')->toArray();
            } else {
                $assessmentIds = Assessment::where('year', $year)->where('type', $type)->whereNull('deleted_at')->pluck('id')->toArray();
            }
            $liveData = $this->buildLiveManagementPerRegion($assessmentIds);
            $allMgmts = $liveData->groupBy(fn($i) => 'global');
        } else {
            $allMgmts = $allMgmtsFlat->groupBy('region_id');
        }

        $allManagementPerRegion = [];
        // Jika mode fallback (global), iterasi hanya sekali
        $iterKeys = $allMgmts->has('global') ? ['global'] : $listRegion->pluck('id')->toArray();
        foreach ($iterKeys as $regionKey) {
            $managementPerRegion = $allMgmts->get($regionKey, collect());
            if ($type == 5 && $managementPerRegion->isNotEmpty() && !$allMgmts->has('global')) {
                $managementPerRegion = $managementPerRegion->groupBy('i_id')->map(function ($items) {
                    $first = clone $items->first();
                    // Non-kumulatif: rata-rata dari TW yang tersedia
                    $twCount = $items->count();
                    $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                    $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                    return $first;
                })->values();
            }
            $allManagementPerRegion[] = $this->spiderManagementDinkes($managementPerRegion);
        }
        $regionCount = $listRegion->count() != 0 ? $listRegion->count() : 1;
        $result = [
            'category' => [],
            'management_sa' => [],
            'management_validated' => []
        ];
        foreach ($allManagementPerRegion as $item) {
            $result['category'] = $item['category'];
            foreach ($item['management_sa'] as $key => $i) {
                $result['management_sa'][$key] = ($result['management_sa'][$key] ?? 0) + $i;
            }
            foreach ($item['management_validated'] as $key => $i) {
                $result['management_validated'][$key] = ($result['management_validated'][$key] ?? 0) + $i;
            }
        }
        $divided = [
            'category' => $result['category'],
            'management_sa' => [],
            'management_validated' => [],
            'table' => []
        ];
        foreach ($result['management_sa'] as $keyA => $i) {
            $divided['management_sa'][$keyA] = $i / $regionCount;
        }
        foreach ($result['management_validated'] as $keyB => $i) {
            $divided['management_validated'][$keyB] = $i / $regionCount;
        }
        foreach ($result['category'] as $keyC => $i) {
            $divided['table'][$keyC] = [
                'name' => $i,
                'sa' => $divided['management_sa'][$keyC] ?? 0,
                'validated' => $divided['management_validated'][$keyC] ?? 0
            ];
        }
        return $divided;
    }

    public function spiderManagementDinkes($managementAll)
    {
        $sa = [];
        $validated = [];
        $table = [];
        $category = $this->getCachedMgmtCategories();
        $indicatorCounts = $this->getCachedMgmtIndicatorCounts();
        if ($managementAll && $managementAll->isNotEmpty()) {
            foreach ($category as $key => $cat) {
                $indicatorCount = $indicatorCounts[$cat->id] ?? 0;
                $management = $managementAll->where('c_id', $cat->id);
                $sum_sa = 0;
                $sum_validated = 0;
                foreach ($management as $item) {
                    $sum_sa += $item->result_sa_all;
                    $sum_validated += $item->result_validated_all;
                }
                $sa_cal = $indicatorCount ? $sum_sa / $indicatorCount : 0;
                $validated_cal = $indicatorCount ? $sum_validated / $indicatorCount : 0;
                $table[$key]['name'] = $cat->name;
                $table[$key]['sa'] = $sa_cal;
                $table[$key]['validated'] = $validated_cal;
                $sa[$key] = $sa_cal;
                $validated[$key] = $validated_cal;
            }
            $categoryNames = $category->pluck('name')->toArray();
        } else {
            $categoryNames = $category->pluck('name')->toArray();
        }
        $result['category'] = $categoryNames;
        $result['management_sa'] = $sa;
        $result['management_validated'] = $validated;
        $result['table'] = $table;
        return $result;
    }

    public function pieStatusFilledAll($regions, $year, $type)
    {
        $allStatusFilled = [];
        foreach ($regions as $region) {
            $allStatusFilled[] = $this->pieStatusFilledPerRegion($region->id, $year, $type);
        }
        $regionCount = $regions->count() != 0 ? $regions->count() : 1;
        $result = [
            'finished_performance_sa' => 0,
            'unfinished_performance_sa' => 0,
            'finished_management_sa' => 0,
            'unfinished_management_sa' => 0,
            'finished_all_sa' => 0,
            'unfinished_all_sa' => 0,
            'finished_performance' => 0,
            'unfinished_performance' => 0,
            'finished_management' => 0,
            'unfinished_management' => 0,
            'finished_all' => 0,
            'unfinished_all' => 0,
            'total_puskesmas' => 0,
            'kelompok0' => 0,
            'kelompok1' => 0,
            'kelompok2' => 0,
            'kelompok3' => 0,
            'kelompok0_sa' => 0,
            'kelompok1_sa' => 0,
            'kelompok2_sa' => 0,
            'kelompok3_sa' => 0,
            'table' => []
        ];
        foreach ($allStatusFilled as $status) {
            $result['finished_performance_sa'] = $result['finished_performance_sa'] + $status['finished_performance_sa'];
            $result['unfinished_performance_sa'] = $result['unfinished_performance_sa'] + $status['unfinished_performance_sa'];
            $result['finished_management_sa'] = $result['finished_management_sa'] + $status['finished_management_sa'];
            $result['unfinished_management_sa'] = $result['unfinished_management_sa'] + $status['unfinished_management_sa'];
            $result['finished_all_sa'] = $result['finished_all_sa'] + $status['finished_all_sa'];
            $result['unfinished_all_sa'] = $result['unfinished_all_sa'] + $status['unfinished_all_sa'];
            $result['finished_performance'] = $result['finished_performance'] + $status['finished_performance'];
            $result['unfinished_performance'] = $result['unfinished_performance'] + $status['unfinished_performance'];
            $result['finished_management'] = $result['finished_management'] + $status['finished_management'];
            $result['unfinished_management'] = $result['unfinished_management'] + $status['unfinished_management'];
            $result['finished_all'] = $result['finished_all'] + $status['finished_all'];
            $result['unfinished_all'] = $result['unfinished_all'] + $status['unfinished_all'];
            $result['total_puskesmas'] = $result['total_puskesmas'] + $status['total_puskesmas'];
            $result['kelompok0'] = $result['kelompok0'] + $status['kelompok0'];
            $result['kelompok1'] = $result['kelompok1'] + $status['kelompok1'];
            $result['kelompok2'] = $result['kelompok2'] + $status['kelompok2'];
            $result['kelompok3'] = $result['kelompok3'] + $status['kelompok3'];
            $result['kelompok0_sa'] = $result['kelompok0_sa'] + $status['kelompok0_sa'];
            $result['kelompok1_sa'] = $result['kelompok1_sa'] + $status['kelompok1_sa'];
            $result['kelompok2_sa'] = $result['kelompok2_sa'] + $status['kelompok2_sa'];
            $result['kelompok3_sa'] = $result['kelompok3_sa'] + $status['kelompok3_sa'];
            $result['table'] = array_merge($result['table'], $status['table']);
        }
        $result['finished_performance_sa'] = $result['finished_performance_sa'] != 0 ? $result['finished_performance_sa'] / $regionCount : 0;
        $result['unfinished_performance_sa'] = $result['unfinished_performance_sa'] != 0 ? $result['unfinished_performance_sa'] / $regionCount : 0;
        $result['finished_management_sa'] = $result['finished_management_sa'] != 0 ? $result['finished_management_sa'] / $regionCount : 0;
        $result['unfinished_management_sa'] = $result['unfinished_management_sa'] != 0 ? $result['unfinished_management_sa'] / $regionCount : 0;
        $result['finished_all_sa'] = $result['finished_all_sa'] != 0 ? $result['finished_all_sa'] / $regionCount : 0;
        $result['unfinished_all_sa'] = $result['unfinished_all_sa'] != 0 ? $result['unfinished_all_sa'] / $regionCount : 0;
        $result['finished_performance'] = $result['finished_performance'] != 0 ? $result['finished_performance'] / $regionCount : 0;
        $result['unfinished_performance'] = $result['unfinished_performance'] != 0 ? $result['unfinished_performance'] / $regionCount : 0;
        $result['finished_management'] = $result['finished_management'] != 0 ? $result['finished_management'] / $regionCount : 0;
        $result['unfinished_management'] = $result['unfinished_management'] != 0 ? $result['unfinished_management'] / $regionCount : 0;
        return $result;
    }

    public function pieStatusFilledPerRegion($regionId, $year, $type)
    {
        $pieType = ($type == 5 || $type == 6) ? 4 : $type;
        $admins = Admins::with('region')->where('region_id', $regionId)->whereHas(
            'ownRole',
            function ($q) {
                $q->where('role_id', 5);
            }
        )->with([
                    'subAssessmentsPerformance' => function ($q) use ($year, $pieType) {
                        $q->without(['assessment', 'performance'])
                          ->whereHas(
                            'assessment',
                            function ($q) use ($year, $pieType) {
                                $q->where('year', $year);
                                $q->where('type', $pieType);
                                $q->where('deleted_at', null);
                            }
                        );
                    },
                    'subAssessmentsManagement' => function ($q) use ($year, $pieType) {
                        $q->without(['assessment', 'management'])
                          ->whereHas(
                            'assessment',
                            function ($q) use ($year, $pieType) {
                                $q->where('year', $year);
                                $q->where('type', $pieType);
                                $q->where('deleted_at', null);
                            }
                        );
                    }
                ]);

        if ($type == 5 || $type == 6) {
            $admins = $admins->with([
                'allSubAssessmentsPerformance' => function ($q) use ($year) {
                    $q->without(['assessment', 'performance'])
                      ->whereHas('assessment', function ($q) use ($year) {
                        $q->where('year', $year);
                        $q->whereIn('type', [1, 2, 3, 4]);
                        $q->where('deleted_at', null);
                    });
                },
                'allSubAssessmentsManagement' => function ($q) use ($year) {
                    $q->without(['assessment', 'management'])
                      ->whereHas('assessment', function ($q) use ($year) {
                        $q->where('year', $year);
                        $q->whereIn('type', [1, 2, 3, 4]);
                        $q->where('deleted_at', null);
                    });
                }
            ]);
        }

        $admins = $admins->get();

        $annualPartSubsByAdmin = collect();
        $annualMgmtSubsByAdmin = collect();
        if (($type == 5 || $type == 6) && $admins->isNotEmpty()) {
            $adminIds = $admins->pluck('id')->toArray();
            $annualPartSubsByAdmin = \Illuminate\Support\Facades\DB::table('part_sub_assessments')
                ->join('assessments', 'part_sub_assessments.a_id', '=', 'assessments.id')
                ->whereIn('part_sub_assessments.user_id', $adminIds)
                ->where('assessments.year', $year)
                ->whereIn('assessments.type', [1, 2, 3, 4])
                ->whereNull('assessments.deleted_at')
                ->whereIn('part_sub_assessments.cluster_type', [2, 3, 4, 5])
                ->select(
                    'part_sub_assessments.user_id',
                    'part_sub_assessments.cluster_type',
                    'assessments.type as tw',
                    'part_sub_assessments.sub_total_result',
                    'part_sub_assessments.sub_total_sa'
                )
                ->get()
                ->groupBy('user_id');

            $annualMgmtSubsByAdmin = \Illuminate\Support\Facades\DB::table('sub_assessments')
                ->join('assessments', 'sub_assessments.a_id', '=', 'assessments.id')
                ->whereIn('sub_assessments.user_id', $adminIds)
                ->where('sub_assessments.name', 'MANAGEMENT')
                ->where('assessments.year', $year)
                ->whereIn('assessments.type', [1, 2, 3, 4])
                ->whereNull('assessments.deleted_at')
                ->select(
                    'sub_assessments.user_id',
                    'assessments.type as tw',
                    'sub_assessments.sub_total_result',
                    'sub_assessments.sub_total_sa'
                )
                ->get()
                ->groupBy('user_id');
        }
        $finished_performance_sa = 0;
        $unfinished_performance_sa = 0;
        $finished_management_sa = 0;
        $unfinished_management_sa = 0;
        $finished_all_sa = 0;
        $unfinished_all_sa = 0;
        $total_puskesmas = 0;

        $finished_performance = 0;
        $unfinished_performance = 0;
        $finished_management = 0;
        $unfinished_management = 0;
        $finished_all = 0;
        $unfinished_all = 0;

        $kelompok0 = 0;
        $kelompok1 = 0;
        $kelompok2 = 0;
        $kelompok3 = 0;

        $kelompok0_sa = 0;
        $kelompok1_sa = 0;
        $kelompok2_sa = 0;
        $kelompok3_sa = 0;
        $arr = [];
        foreach ($admins as $key => $item) {
            $arr[$key]['name'] = $item->name;
            $arr[$key]['region'] = $item->region ? $item->region->name : '-';
            $arr[$key]['assessment_id'] = null;
            $arr[$key]['puskesmas_id'] = $item->id;
            $arr[$key]['performance_sa'] = 0;
            $arr[$key]['performance'] = 0;
            $arr[$key]['management_sa'] = 0;
            $arr[$key]['management'] = 0;
            if ($type == 5 || $type == 6) {
                $arr[$key]['assessment_id'] = null;

                // --- 1. Manajemen: Khusus 2026+ gunakan nilai input terakhir yang > 0 (tidak dirata-rata); 2025 rata-rata ---
                if ($year >= 2026) {
                    $userMgmtSubs = $annualMgmtSubsByAdmin[$item->id] ?? collect();
                    $latestSa = 0;
                    $latestRes = 0;
                    $twOrder = ($type == 6) ? [4] : [4, 3, 2, 1];
                    foreach ($twOrder as $twCand) {
                        $rowTw = $userMgmtSubs->firstWhere('tw', $twCand);
                        if ($latestSa == 0 && $rowTw && floatval($rowTw->sub_total_sa) > 0) {
                            $latestSa = floatval($rowTw->sub_total_sa);
                        }
                        if ($latestRes == 0 && $rowTw && floatval($rowTw->sub_total_result) > 0) {
                            $latestRes = floatval($rowTw->sub_total_result);
                        }
                    }
                    $arr[$key]['management_sa'] = round($latestSa, 2);
                    $arr[$key]['management'] = round($latestRes, 2);
                } else {
                    $manSumSa = 0;
                    $manSumResult = 0;
                    $manTwCountSa = 0;
                    $manTwCountRes = 0;
                    if ($item->allSubAssessmentsManagement) {
                        foreach ($item->allSubAssessmentsManagement as $sub) {
                            $manSumSa += floatval($sub->sub_total_sa);
                            $manTwCountSa++;
                            $manSumResult += floatval($sub->sub_total_result);
                            $manTwCountRes++;
                        }
                    }
                    $arr[$key]['management_sa'] = $manTwCountSa > 0 ? round($manSumSa / $manTwCountSa, 2) : 0;
                    $arr[$key]['management'] = $manTwCountRes > 0 ? round($manSumResult / $manTwCountRes, 2) : 0;
                }

                // --- 2. Pelayanan (Klaster 2, 3, 4, 5): Akumulasi Progres Triwulanan & Fallback TW 4 ---
                $userParts = $annualPartSubsByAdmin[$item->id] ?? collect();
                if ($userParts->isNotEmpty()) {
                    $clusterVal = [2 => 0, 3 => 0, 4 => 0, 5 => 0];
                    $clusterSa  = [2 => 0, 3 => 0, 4 => 0, 5 => 0];

                    $filledTws = $userParts->pluck('tw')->unique()->toArray();
                    $isKumulatifYear = ($year >= 2026);
                    $useDirectTw = $isKumulatifYear || ($type == 6) || (count($filledTws) === 1 && in_array(4, $filledTws));

                    if ($useDirectTw) {
                        // Untuk 2026+ (indikator kumulatif): pilih TW terbaru yang memiliki data > 0 (atau TW 4 jika type=6)
                        if ($type == 6) {
                            $targetTwRes = 4;
                            $targetTwSa  = 4;
                        } else {
                            $targetTwRes = null;
                            $targetTwSa  = null;
                            foreach ([4, 3, 2, 1] as $twCand) {
                                if ($targetTwRes === null && $userParts->where('tw', $twCand)->sum('sub_total_result') > 0) {
                                    $targetTwRes = $twCand;
                                }
                                if ($targetTwSa === null && $userParts->where('tw', $twCand)->sum('sub_total_sa') > 0) {
                                    $targetTwSa = $twCand;
                                }
                            }
                            $fallbackTw = !empty($filledTws) ? max($filledTws) : 4;
                            $targetTwRes = $targetTwRes ?? $fallbackTw;
                            $targetTwSa  = $targetTwSa  ?? $fallbackTw;
                        }
                        foreach ([2, 3, 4, 5] as $cType) {
                            $pRes = $userParts->first(fn($x) => $x->cluster_type == $cType && $x->tw == $targetTwRes);
                            $pSa  = $userParts->first(fn($x) => $x->cluster_type == $cType && $x->tw == $targetTwSa);
                            $clusterVal[$cType] = min(100, round(floatval($pRes ? $pRes->sub_total_result : 0), 2));
                            $clusterSa[$cType]  = min(100, round(floatval($pSa  ? $pSa->sub_total_sa      : 0), 2));
                        }
                    } else {
                        // Mode Standar: Akumulasi progres 4 triwulan
                        foreach ($userParts as $ps) {
                            $cType = $ps->cluster_type;
                            if (isset($clusterVal[$cType])) {
                                $clusterVal[$cType] += min(max(0, floatval($ps->sub_total_result)), 25);
                                $clusterSa[$cType]  += min(max(0, floatval($ps->sub_total_sa)), 25);
                            }
                        }
                        foreach ([2, 3, 4, 5] as $cType) {
                            $clusterVal[$cType] = min(100, round($clusterVal[$cType], 2));
                            $clusterSa[$cType]  = min(100, round($clusterSa[$cType], 2));
                        }
                    }

                    $arr[$key]['performance']    = min(100, round(array_sum($clusterVal) / 4, 2));
                    $arr[$key]['performance_sa'] = min(100, round(array_sum($clusterSa)  / 4, 2));
                } else {
                    $perfSumVal = 0;
                    $perfSumSa  = 0;
                    if ($item->allSubAssessmentsPerformance) {
                        foreach ($item->allSubAssessmentsPerformance as $sub) {
                            $perfSumVal += min(max(0, floatval($sub->sub_total_result)), 25);
                            $perfSumSa  += min(max(0, floatval($sub->sub_total_sa)), 25);
                        }
                    }
                    $arr[$key]['performance']    = min(100, round($perfSumVal, 2));
                    $arr[$key]['performance_sa'] = min(100, round($perfSumSa, 2));
                }
            } else {
                if ($item->subAssessmentsPerformance) {
                    $arr[$key]['assessment_id'] = $item->subAssessmentsPerformance->a_id;
                    $arr[$key]['performance_sa'] = $item->subAssessmentsPerformance->sub_total_sa;
                    $arr[$key]['performance'] = $item->subAssessmentsPerformance->sub_total_result;
                }
                if ($item->subAssessmentsManagement) {
                    $arr[$key]['management_sa'] = $item->subAssessmentsManagement->sub_total_sa;
                    $arr[$key]['management'] = $item->subAssessmentsManagement->sub_total_result;
                }
            }

            if ($item->subAssessmentsPerformance) {
                if ($item->subAssessmentsPerformance->status_sa != 0) {
                    $finished_performance_sa++;
                } else {
                    $unfinished_performance_sa++;
                }
                if ($item->subAssessmentsPerformance->status != 0) {
                    $finished_performance++;
                } else {
                    $unfinished_performance++;
                }
            } else {
                $unfinished_performance_sa++;
                $unfinished_performance++;
            }
            if ($item->subAssessmentsManagement) {
                if ($item->subAssessmentsManagement->status_sa != 0) {
                    $finished_management_sa++;
                } else {
                    $unfinished_management_sa++;
                }
                if ($item->subAssessmentsManagement->status != 0) {
                    $finished_management++;
                } else {
                    $unfinished_management++;
                }
            } else {
                $unfinished_management_sa++;
                $unfinished_management++;
            }
            if ($item->subAssessmentsPerformance && $item->subAssessmentsManagement) {
                if ($item->subAssessmentsPerformance->status_sa != 0 && $item->subAssessmentsManagement->status_sa != 0) {
                    $finished_all_sa++;
                    $arr[$key]['status_sa'] = 1;
                } else {
                    $unfinished_all_sa++;
                    $arr[$key]['status_sa'] = 0;
                }
                if ($item->subAssessmentsPerformance->status != 0 && $item->subAssessmentsManagement->status != 0) {
                    $finished_all++;
                    $arr[$key]['status'] = 1;
                } else {
                    $unfinished_all++;
                    $arr[$key]['status'] = 0;
                }
            } else {
                $unfinished_all_sa++;
                $arr[$key]['status_sa'] = 0;
                $unfinished_all++;
                $arr[$key]['status'] = 0;
            }
            $total_puskesmas++;
            if ($arr[$key]['performance_sa']) {
                $conv = ($arr[$key]['performance_sa'] / 100) * 25;
                if ($conv >= 22.5) {
                    $arr[$key]['score_performance_sa'] = 3;
                } elseif ($conv >= 20 && $conv < 22.5) {
                    $arr[$key]['score_performance_sa'] = 2;
                } else {
                    $arr[$key]['score_performance_sa'] = 1;
                }
            } else {
                $arr[$key]['score_performance_sa'] = 0;
            }
            if ($arr[$key]['management_sa']) {
                if ($arr[$key]['management_sa'] >= 8.5) {
                    $arr[$key]['score_management_sa'] = 3;
                } elseif ($arr[$key]['management_sa'] >= 5.5 && $arr[$key]['management_sa'] < 8.5) {
                    $arr[$key]['score_management_sa'] = 2;
                } else {
                    $arr[$key]['score_management_sa'] = 1;
                }
            } else {
                $arr[$key]['score_management_sa'] = 0;
            }

            if ($arr[$key]['performance']) {
                $conv = ($arr[$key]['performance'] / 100) * 25;
                if ($conv >= 22.5) {
                    $arr[$key]['score_performance'] = 3;
                } elseif ($conv >= 20 && $conv < 22.5) {
                    $arr[$key]['score_performance'] = 2;
                } else {
                    $arr[$key]['score_performance'] = 1;
                }
            } else {
                $arr[$key]['score_performance'] = 0;
            }

            if ($arr[$key]['management']) {
                if ($arr[$key]['management'] >= 8.5) {
                    $arr[$key]['score_management'] = 3;
                } elseif ($arr[$key]['management'] >= 5.5 && $arr[$key]['management'] < 8.5) {
                    $arr[$key]['score_management'] = 2;
                } else {
                    $arr[$key]['score_management'] = 1;
                }
            } else {
                $arr[$key]['score_management'] = 0;
            }


            // Kelompok SA mengikuti nilai terkecil antara Cakupan Kegiatan SA dan Manajemen SA
            // Sesuai standar Permenkes: Kelompok 1 = Baik (skor 3), Kelompok 2 = Cukup (skor 2), Kelompok 3 = Kurang (skor 1)
            if ($arr[$key]['score_performance_sa'] == 0 || $arr[$key]['score_management_sa'] == 0) {
                $kelompok0_sa++;
                $arr[$key]['kelompok_sa'] = 0;
            } else {
                $minScoreSa = min($arr[$key]['score_performance_sa'], $arr[$key]['score_management_sa']);
                if ($minScoreSa == 3) {
                    $arr[$key]['kelompok_sa'] = 1;
                    $kelompok1_sa++;
                } elseif ($minScoreSa == 2) {
                    $arr[$key]['kelompok_sa'] = 2;
                    $kelompok2_sa++;
                } else {
                    $arr[$key]['kelompok_sa'] = 3;
                    $kelompok3_sa++;
                }
            }

            // Kelompok Tervalidasi mengikuti nilai terkecil antara Cakupan Kegiatan dan Manajemen
            // Sesuai standar Permenkes: Kelompok 1 = Baik (skor 3), Kelompok 2 = Cukup (skor 2), Kelompok 3 = Kurang (skor 1)
            if ($arr[$key]['score_performance'] == 0 || $arr[$key]['score_management'] == 0) {
                $kelompok0++;
                $arr[$key]['kelompok'] = 0;
            } else {
                $minScore = min($arr[$key]['score_performance'], $arr[$key]['score_management']);
                if ($minScore == 3) {
                    $arr[$key]['kelompok'] = 1;
                    $kelompok1++;
                } elseif ($minScore == 2) {
                    $arr[$key]['kelompok'] = 2;
                    $kelompok2++;
                } else {
                    $arr[$key]['kelompok'] = 3;
                    $kelompok3++;
                }
            }

        }
        $result['finished_performance_sa'] = $finished_performance_sa;
        $result['unfinished_performance_sa'] = $unfinished_performance_sa;
        $result['finished_management_sa'] = $finished_management_sa;
        $result['unfinished_management_sa'] = $unfinished_management_sa;
        $result['finished_all_sa'] = $finished_all_sa;
        $result['unfinished_all_sa'] = $unfinished_all_sa;

        $result['finished_performance'] = $finished_performance;
        $result['unfinished_performance'] = $unfinished_performance;
        $result['finished_management'] = $finished_management;
        $result['unfinished_management'] = $unfinished_management;
        $result['finished_all'] = $finished_all;
        $result['unfinished_all'] = $unfinished_all;
        $result['total_puskesmas'] = $total_puskesmas;

        $result['kelompok0'] = $kelompok0;
        $result['kelompok1'] = $kelompok1;
        $result['kelompok2'] = $kelompok2;
        $result['kelompok3'] = $kelompok3;

        $result['kelompok0_sa'] = $kelompok0_sa;
        $result['kelompok1_sa'] = $kelompok1_sa;
        $result['kelompok2_sa'] = $kelompok2_sa;
        $result['kelompok3_sa'] = $kelompok3_sa;

        $result['table'] = $arr;
        return $result;
    }

    /**
     * Hitung Nilai Akhir Kabupaten/Kota dari rekapitulasi seluruh Puskesmas
     */

    /**
     * Hitung Nilai Akhir Puskesmas dari SubAssessment (sub_total_result).
     * Sumber data SAMA dengan yang dipakai tabel Detail Puskesmas di Dashboard Kab/Kota
     * (pieStatusFilledPerRegion) → angka pasti konsisten.
     */
    public function calculateNilaiAkhirPuskesmasFromSubAssessment(int $userId, int $year, int $type): array
    {
        // Untuk laporan Tahunan (type=5 atau 6), gunakan akumulasi target triwulanan atau fallback TW 4 jika hanya isi TW 4
        if ($type == 5 || $type == 6) {
            $mgmtSubs = \Illuminate\Support\Facades\DB::table('sub_assessments')
                ->join('assessments', 'sub_assessments.a_id', '=', 'assessments.id')
                ->where('sub_assessments.user_id', $userId)
                ->where('sub_assessments.name', 'MANAGEMENT')
                ->where('assessments.year', $year)
                ->whereIn('assessments.type', [1, 2, 3, 4])
                ->whereNull('assessments.deleted_at')
                ->select('assessments.type as tw', 'sub_assessments.sub_total_result', 'sub_assessments.sub_total_sa')
                ->get();

            if ($year >= 2026) {
                // Khusus 2026+: gunakan nilai input capaian Klaster 1 terakhir yang > 0 (tidak dirata-rata)
                $avgMgmt = 0;
                $avgMgmtSa = 0;
                $twOrder = ($type == 6) ? [4] : [4, 3, 2, 1];
                foreach ($twOrder as $twCand) {
                    $mRow = $mgmtSubs->firstWhere('tw', $twCand);
                    if ($avgMgmt == 0 && $mRow && floatval($mRow->sub_total_result) > 0) {
                        $avgMgmt = round(floatval($mRow->sub_total_result), 2);
                    }
                    if ($avgMgmtSa == 0 && $mRow && floatval($mRow->sub_total_sa) > 0) {
                        $avgMgmtSa = round(floatval($mRow->sub_total_sa), 2);
                    }
                }
            } else {
                $mgmtResSum = 0; $mgmtResCnt = 0;
                $mgmtSaSum  = 0; $mgmtSaCnt  = 0;
                foreach ($mgmtSubs as $mSub) {
                    $mgmtResSum += floatval($mSub->sub_total_result);
                    $mgmtResCnt++;
                    $mgmtSaSum += floatval($mSub->sub_total_sa);
                    $mgmtSaCnt++;
                }
                $avgMgmt   = $mgmtResCnt > 0 ? round($mgmtResSum / $mgmtResCnt, 2) : 0;
                $avgMgmtSa = $mgmtSaCnt  > 0 ? round($mgmtSaSum  / $mgmtSaCnt,  2) : 0;
            }

            // Pelayanan (Klaster 2, 3, 4, 5): Akumulasi progres triwulanan sum(min(Capaian TW_i, 25)) atau fallback TW 4
            $partSubs = \Illuminate\Support\Facades\DB::table('part_sub_assessments')
                ->join('assessments', 'part_sub_assessments.a_id', '=', 'assessments.id')
                ->where('part_sub_assessments.user_id', $userId)
                ->where('assessments.year', $year)
                ->whereIn('assessments.type', [1, 2, 3, 4])
                ->whereNull('assessments.deleted_at')
                ->whereIn('part_sub_assessments.cluster_type', [2, 3, 4, 5])
                ->select('part_sub_assessments.cluster_type', 'assessments.type as tw', 
                         'part_sub_assessments.sub_total_result', 'part_sub_assessments.sub_total_sa')
                ->get();

            if ($partSubs->isNotEmpty()) {
                $clusterVal = [2 => 0, 3 => 0, 4 => 0, 5 => 0];
                $clusterSa  = [2 => 0, 3 => 0, 4 => 0, 5 => 0];

                $filledTws = $partSubs->pluck('tw')->unique()->toArray();
                $isKumulatifYear = ($year >= 2026);
                $useDirectTw = $isKumulatifYear || ($type == 6) || (count($filledTws) === 1 && in_array(4, $filledTws));

                if ($useDirectTw) {
                    // Untuk 2026+ (indikator kumulatif): pilih TW terbaru yang memiliki nilai > 0 (atau TW 4 jika type=6)
                    if ($type == 6) {
                        $targetTwRes = 4;
                        $targetTwSa  = 4;
                    } else {
                        $targetTwRes = null;
                        $targetTwSa  = null;
                        foreach ([4, 3, 2, 1] as $twCand) {
                            if ($targetTwRes === null && $partSubs->where('tw', $twCand)->sum('sub_total_result') > 0) {
                                $targetTwRes = $twCand;
                            }
                            if ($targetTwSa === null && $partSubs->where('tw', $twCand)->sum('sub_total_sa') > 0) {
                                $targetTwSa = $twCand;
                            }
                        }
                        $fallbackTw = !empty($filledTws) ? max($filledTws) : 4;
                        $targetTwRes = $targetTwRes ?? $fallbackTw;
                        $targetTwSa  = $targetTwSa  ?? $fallbackTw;
                    }
                    foreach ([2, 3, 4, 5] as $cType) {
                        $pRes = $partSubs->first(fn($x) => $x->cluster_type == $cType && $x->tw == $targetTwRes);
                        $pSa  = $partSubs->first(fn($x) => $x->cluster_type == $cType && $x->tw == $targetTwSa);
                        $clusterVal[$cType] = min(100, round(floatval($pRes ? $pRes->sub_total_result : 0), 2));
                        $clusterSa[$cType]  = min(100, round(floatval($pSa  ? $pSa->sub_total_sa      : 0), 2));
                    }
                } else {
                    foreach ($partSubs as $ps) {
                        $cType = $ps->cluster_type;
                        if (isset($clusterVal[$cType])) {
                            $clusterVal[$cType] += min(max(0, floatval($ps->sub_total_result)), 25);
                            $clusterSa[$cType]  += min(max(0, floatval($ps->sub_total_sa)), 25);
                        }
                    }
                    foreach ([2, 3, 4, 5] as $cType) {
                        $clusterVal[$cType] = min(100, round($clusterVal[$cType], 2));
                        $clusterSa[$cType]  = min(100, round($clusterSa[$cType], 2));
                    }
                }

                $avgPerf   = min(100, round(array_sum($clusterVal) / 4, 2));
                $avgPerfSa = min(100, round(array_sum($clusterSa)  / 4, 2));
            } else {
                $perfSubs = \App\Dinkes\SubAssessment::where('user_id', $userId)
                    ->where('name', 'CAKUPAN PENILAIAN KEGIATAN')
                    ->whereHas('assessment', function ($q) use ($year) {
                        $q->where('year', $year)->whereIn('type', [1, 2, 3, 4])->where('deleted_at', null);
                    })->get();

                $sumPerfVal = 0;
                $sumPerfSa  = 0;
                foreach ($perfSubs as $sub) {
                    $sumPerfVal += min(max(0, floatval($sub->sub_total_result)), 25);
                    $sumPerfSa  += min(max(0, floatval($sub->sub_total_sa)), 25);
                }
                $avgPerf   = min(100, round($sumPerfVal, 2));
                $avgPerfSa = min(100, round($sumPerfSa, 2));
            }
        } else {
            $pieType = $type;
            $perfSub = \App\Dinkes\SubAssessment::where('user_id', $userId)
                ->where('name', 'CAKUPAN PENILAIAN KEGIATAN')
                ->whereHas('assessment', function ($q) use ($year, $pieType) {
                    $q->where('year', $year)->where('type', $pieType)->where('deleted_at', null);
                })->orderBy('total_filled', 'desc')->first();

            $mgmtSub = \App\Dinkes\SubAssessment::where('user_id', $userId)
                ->where('name', 'MANAGEMENT')
                ->whereHas('assessment', function ($q) use ($year, $pieType) {
                    $q->where('year', $year)->where('type', $pieType)->where('deleted_at', null);
                })->orderBy('total_filled', 'desc')->first();

            $avgPerf   = $perfSub ? floatval($perfSub->sub_total_result) : 0;
            $avgPerfSa = $perfSub ? floatval($perfSub->sub_total_sa) : 0;
            $avgMgmt   = $mgmtSub ? floatval($mgmtSub->sub_total_result) : 0;
            $avgMgmtSa = $mgmtSub ? floatval($mgmtSub->sub_total_sa) : 0;
        }

        // Status Manajemen (skala 0-10)
        if ($avgMgmt >= 8.5)      { $mgmtStatus = 'Baik';          $mgmtScore = 3; }
        elseif ($avgMgmt >= 5.5)  { $mgmtStatus = 'Cukup';         $mgmtScore = 2; }
        elseif ($avgMgmt > 0)     { $mgmtStatus = 'Kurang';        $mgmtScore = 1; }
        else                       { $mgmtStatus = 'Belum Ada Data'; $mgmtScore = 0; }

        // Status Cakupan Kegiatan (%)
        if ($avgPerf >= 90.0)     { $perfStatus = 'Baik';           $perfScore = 3; }
        elseif ($avgPerf >= 80.0) { $perfStatus = 'Cukup';          $perfScore = 2; }
        elseif ($avgPerf > 0)     { $perfStatus = 'Kurang';         $perfScore = 1; }
        else                       { $perfStatus = 'Belum Ada Data';  $perfScore = 0; }

        // Kelompok Puskesmas
        if ($mgmtScore == 0 || $perfScore == 0) {
            $kelompok = 0; $kelompokText = 'Belum Selesai';
        } else {
            $min = min($mgmtScore, $perfScore);
            if ($min == 3)      { $kelompok = 1; $kelompokText = 'Kelompok 1 (Baik)'; }
            elseif ($min == 2)  { $kelompok = 2; $kelompokText = 'Kelompok 2 (Cukup)'; }
            else                { $kelompok = 3; $kelompokText = 'Kelompok 3 (Kurang)'; }
        }

        return [
            'management_validated'  => round($avgMgmt, 2),
            'management_status'     => $mgmtStatus,
            'management_score'      => $mgmtScore,
            'management_sa'         => round($avgMgmtSa, 2),
            'performance_validated' => round($avgPerf, 2),
            'performance_status'    => $perfStatus,
            'performance_score'     => $perfScore,
            'performance_sa'        => round($avgPerfSa, 2),
            'kelompok'              => $kelompok,
            'kelompok_text'         => $kelompokText,
        ];
    }

    /**
     * Hitung Nilai Akhir Puskesmas dari data spider (per-kategori).
     * - management_validated: rata-rata nilai tervalidasi kategori manajemen (skala 0-10)
     * - performance_validated: rata-rata nilai tervalidasi cakupan kegiatan (% 0-100)
     */
    public function calculateNilaiAkhirPuskesmas(array $spiderManagement, array ...$spiderClusters): array
    {
        // Hitung rata-rata manajemen dari array nilai per kategori
        $mgmtValidated = array_filter(
            $spiderManagement['management_validated'] ?? [],
            fn($v) => is_numeric($v)
        );
        $avgMgmt = count($mgmtValidated) > 0
            ? round(array_sum($mgmtValidated) / count($mgmtValidated), 2)
            : 0;

        $mgmtSa = array_filter(
            $spiderManagement['management_sa'] ?? [],
            fn($v) => is_numeric($v)
        );
        $avgMgmtSa = count($mgmtSa) > 0
            ? round(array_sum($mgmtSa) / count($mgmtSa), 2)
            : 0;

        // Hitung rata-rata cakupan kegiatan dari semua klaster 2-5
        $allPerfValidated = [];
        $allPerfSa = [];
        foreach ($spiderClusters as $cluster) {
            foreach ($cluster['performance_validated'] ?? [] as $v) {
                if (is_numeric($v)) $allPerfValidated[] = $v;
            }
            foreach ($cluster['performance_sa'] ?? [] as $v) {
                if (is_numeric($v)) $allPerfSa[] = $v;
            }
        }
        $avgPerf = count($allPerfValidated) > 0
            ? round(array_sum($allPerfValidated) / count($allPerfValidated), 2)
            : 0;
        $avgPerfSa = count($allPerfSa) > 0
            ? round(array_sum($allPerfSa) / count($allPerfSa), 2)
            : 0;

        // Status Manajemen (skala 0-10): >= 8.5 Baik, >= 5.5 Cukup, < 5.5 Kurang
        if ($avgMgmt >= 8.5) {
            $mgmtStatus = 'Baik'; $mgmtScore = 3;
        } elseif ($avgMgmt >= 5.5) {
            $mgmtStatus = 'Cukup'; $mgmtScore = 2;
        } elseif ($avgMgmt > 0) {
            $mgmtStatus = 'Kurang'; $mgmtScore = 1;
        } else {
            $mgmtStatus = 'Belum Ada Data'; $mgmtScore = 0;
        }

        // Status Cakupan Kegiatan (%): >= 90 Baik, >= 80 Cukup, < 80 Kurang
        if ($avgPerf >= 90.0) {
            $perfStatus = 'Baik'; $perfScore = 3;
        } elseif ($avgPerf >= 80.0) {
            $perfStatus = 'Cukup'; $perfScore = 2;
        } elseif ($avgPerf > 0) {
            $perfStatus = 'Kurang'; $perfScore = 1;
        } else {
            $perfStatus = 'Belum Ada Data'; $perfScore = 0;
        }

        // Kelompok Puskesmas
        if ($mgmtScore == 0 || $perfScore == 0) {
            $kelompok = 0;
            $kelompokText = 'Belum Selesai';
        } else {
            $min = min($mgmtScore, $perfScore);
            if ($min == 3) { $kelompok = 1; $kelompokText = 'Kelompok 1 (Baik)'; }
            elseif ($min == 2) { $kelompok = 2; $kelompokText = 'Kelompok 2 (Cukup)'; }
            else { $kelompok = 3; $kelompokText = 'Kelompok 3 (Kurang)'; }
        }

        return [
            'management_validated'  => $avgMgmt,
            'management_status'     => $mgmtStatus,
            'management_score'      => $mgmtScore,
            'management_sa'         => $avgMgmtSa,
            'performance_validated' => $avgPerf,
            'performance_status'    => $perfStatus,
            'performance_score'     => $perfScore,
            'performance_sa'        => $avgPerfSa,
            'kelompok'              => $kelompok,
            'kelompok_text'         => $kelompokText,
        ];
    }

    public function calculateNilaiAkhirKabKota(array $statusFilledTable): array
    {
        $totalPusk = count($statusFilledTable);
        if ($totalPusk === 0) {
            return [
                'management_validated' => 0,
                'management_status'    => 'Belum Ada Data',
                'management_score'     => 0,
                'performance_validated'=> 0,
                'performance_status'   => 'Belum Ada Data',
                'performance_score'    => 0,
                'management_sa'        => 0,
                'performance_sa'       => 0,
                'kelompok'             => 0,
                'kelompok_text'        => 'Belum Selesai',
                'total_puskesmas'      => 0,
                'pusk_validated_count' => 0,
            ];
        }

        $puskWithMgmt = array_filter($statusFilledTable, fn($p) => isset($p['management']) && floatval($p['management']) > 0);
        $puskWithPerf = array_filter($statusFilledTable, fn($p) => isset($p['performance']) && floatval($p['performance']) > 0);
        $puskWithMgmtSa = array_filter($statusFilledTable, fn($p) => isset($p['management_sa']) && floatval($p['management_sa']) > 0);
        $puskWithPerfSa = array_filter($statusFilledTable, fn($p) => isset($p['performance_sa']) && floatval($p['performance_sa']) > 0);

        $avgMgmtValidated = count($puskWithMgmt) > 0 
            ? round(array_sum(array_column($puskWithMgmt, 'management')) / count($puskWithMgmt), 2) 
            : 0;

        $avgPerfValidated = count($puskWithPerf) > 0 
            ? round(array_sum(array_column($puskWithPerf, 'performance')) / count($puskWithPerf), 2) 
            : 0;

        $avgMgmtSa = count($puskWithMgmtSa) > 0 
            ? round(array_sum(array_column($puskWithMgmtSa, 'management_sa')) / count($puskWithMgmtSa), 2) 
            : 0;

        $avgPerfSa = count($puskWithPerfSa) > 0 
            ? round(array_sum(array_column($puskWithPerfSa, 'performance_sa')) / count($puskWithPerfSa), 2) 
            : 0;

        // Penentuan Status Manajemen (skala 0 - 10)
        // >= 8.5 : Baik, 5.5 - 8.4 : Cukup, < 5.5 : Kurang
        if ($avgMgmtValidated >= 8.5) {
            $mgmtStatus = 'Baik';
            $mgmtScore = 3;
        } elseif ($avgMgmtValidated >= 5.5) {
            $mgmtStatus = 'Cukup';
            $mgmtScore = 2;
        } elseif ($avgMgmtValidated > 0) {
            $mgmtStatus = 'Kurang';
            $mgmtScore = 1;
        } else {
            $mgmtStatus = 'Belum Ada Data';
            $mgmtScore = 0;
        }

        // Penentuan Status Cakupan Kegiatan (% 0 - 100)
        // Standar Permenkes 44: conv = (perf / 100) * 25
        // conv >= 22.5 (>= 90%) : Baik (skor 3)
        // conv >= 20 (>= 80%) : Cukup (skor 2)
        // conv < 20 (< 80%) : Kurang (skor 1)
        if ($avgPerfValidated >= 90.0) {
            $perfStatus = 'Baik';
            $perfScore = 3;
        } elseif ($avgPerfValidated >= 80.0) {
            $perfStatus = 'Cukup';
            $perfScore = 2;
        } elseif ($avgPerfValidated > 0) {
            $perfStatus = 'Kurang';
            $perfScore = 1;
        } else {
            $perfStatus = 'Belum Ada Data';
            $perfScore = 0;
        }

        // Penentuan Kelompok Kab/Kota (Permenkes 44):
        if ($mgmtScore == 0 || $perfScore == 0) {
            $kelompok = 0;
            $kelompokText = 'Belum Selesai';
        } else {
            $minScore = min($mgmtScore, $perfScore);
            if ($minScore == 3) {
                $kelompok = 1;
                $kelompokText = 'Kelompok 1 (Baik)';
            } elseif ($minScore == 2) {
                $kelompok = 2;
                $kelompokText = 'Kelompok 2 (Cukup)';
            } else {
                $kelompok = 3;
                $kelompokText = 'Kelompok 3 (Kurang)';
            }
        }

        return [
            'management_validated' => $avgMgmtValidated,
            'management_status'    => $mgmtStatus,
            'management_score'     => $mgmtScore,
            'performance_validated'=> $avgPerfValidated,
            'performance_status'   => $perfStatus,
            'performance_score'    => $perfScore,
            'management_sa'        => $avgMgmtSa,
            'performance_sa'       => $avgPerfSa,
            'kelompok'             => $kelompok,
            'kelompok_text'        => $kelompokText,
            'total_puskesmas'      => $totalPusk,
            'pusk_validated_count' => max(count($puskWithMgmt), count($puskWithPerf)),
        ];
    }

    /**
     * Helper to get revised indicators for a Puskesmas
     */
    protected function getRevisedIndicatorsPuskesmas($userId, $year, $type)
    {
        $targetTypes = ($type == 5) ? [1, 2, 3, 4] : [$type];

        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->pluck('id')
            ->toArray();

        if (empty($assessments)) {
            return collect();
        }

        $perfRevised = Performance::with(['indicator.category', 'indicator.subCategory', 'assessment'])
            ->whereIn('a_id', $assessments)
            ->where('status', 3)
            ->get();

        $mgmtRevised = Management::with(['indicator.category', 'indicator.subCategory', 'assessment'])
            ->whereIn('a_id', $assessments)
            ->where('status', 3)
            ->get();

        $saIds = $perfRevised->pluck('sa_id')->unique()->toArray();
        $partSubAssessments = PartSubAssessment::whereIn('sa_id', $saIds)->get();

        $result = collect();

        $clusterNames = [
            1 => 'Klaster 1: Manajemen Puskesmas',
            2 => 'Klaster 2: Pelayanan KIA, KB & Gizi',
            3 => 'Klaster 3: Usia Produktif & Lansia',
            4 => 'Klaster 4: P2P & Kesling',
            5 => 'Klaster 5: Lintas Klaster'
        ];

        foreach ($perfRevised as $perf) {
            $cType = $perf->indicator->cluster ?? 2;
            $part = $partSubAssessments->first(function ($p) use ($perf, $cType) {
                return $p->sa_id == $perf->sa_id && $p->cluster_type == $cType;
            });

            $url = $part ? route('admin.main.performance.index', Crypt::encryptString($part->id)) . '#row' . $perf->i_id : '#';

            $result->push((object)[
                'id' => $perf->id,
                'type_assessment' => 'Kinerja',
                'cluster_type' => $cType,
                'cluster_label' => $clusterNames[$cType] ?? "Klaster $cType",
                'category_name' => $perf->indicator->category->name ?? '-',
                'subcategory_name' => $perf->indicator->subCategory->name ?? null,
                'indicator_name' => $perf->indicator->name ?? '-',
                'tw' => $perf->assessment->type ?? '-',
                'note' => $perf->note ?? 'Mohon lengkapi/perbaiki dokumen bukti dukung.',
                'url' => $url,
                'i_id' => $perf->i_id
            ]);
        }

        foreach ($mgmtRevised as $mgmt) {
            $url = route('admin.main.management.index', Crypt::encryptString($mgmt->sa_id)) . '#row' . $mgmt->i_id;

            $result->push((object)[
                'id' => $mgmt->id,
                'type_assessment' => 'Manajemen',
                'cluster_type' => 1,
                'cluster_label' => $clusterNames[1],
                'category_name' => $mgmt->indicator->category->name ?? '-',
                'subcategory_name' => $mgmt->indicator->subCategory->name ?? null,
                'indicator_name' => $mgmt->indicator->name ?? '-',
                'tw' => $mgmt->assessment->type ?? '-',
                'note' => $mgmt->note ?? 'Mohon lengkapi/perbaiki dokumen bukti dukung.',
                'url' => $url,
                'i_id' => $mgmt->i_id
            ]);
        }

        return $result->sortBy(['cluster_type', 'tw'])->values();
    }

    /**
     * Helper to get revised indicators across Kabupaten/Kota
     */
    protected function getRevisedIndicatorsDinkes($assessmentIds)
    {
        if (empty($assessmentIds)) {
            return collect();
        }

        $perfRevised = Performance::with(['indicator.category', 'assessment.admins'])
            ->whereIn('a_id', $assessmentIds)
            ->where('status', 3)
            ->get();

        $mgmtRevised = Management::with(['indicator.category', 'assessment.admins'])
            ->whereIn('a_id', $assessmentIds)
            ->where('status', 3)
            ->get();

        $saIds = $perfRevised->pluck('sa_id')->unique()->toArray();
        $partSubAssessments = PartSubAssessment::whereIn('sa_id', $saIds)->get();

        $result = collect();

        $clusterNames = [
            1 => 'Klaster 1: Manajemen Puskesmas',
            2 => 'Klaster 2: Pelayanan KIA, KB & Gizi',
            3 => 'Klaster 3: Usia Produktif & Lansia',
            4 => 'Klaster 4: P2P & Kesling',
            5 => 'Klaster 5: Lintas Klaster'
        ];

        foreach ($perfRevised as $perf) {
            $cType = $perf->indicator->cluster ?? 2;
            $part = $partSubAssessments->first(function ($p) use ($perf, $cType) {
                return $p->sa_id == $perf->sa_id && $p->cluster_type == $cType;
            });

            $url = $part ? route('admin.main.performance.index', Crypt::encryptString($part->id)) . '#row' . $perf->i_id : '#';

            $result->push((object)[
                'id' => $perf->id,
                'puskesmas_name' => $perf->assessment->admins->name ?? '-',
                'puskesmas_id' => $perf->assessment->user_id ?? 0,
                'type_assessment' => 'Kinerja',
                'cluster_type' => $cType,
                'cluster_label' => $clusterNames[$cType] ?? "Klaster $cType",
                'category_name' => $perf->indicator->category->name ?? '-',
                'indicator_name' => $perf->indicator->name ?? '-',
                'tw' => $perf->assessment->type ?? '-',
                'note' => $perf->note ?? 'Mohon diperbaiki.',
                'url' => $url,
                'i_id' => $perf->i_id
            ]);
        }

        foreach ($mgmtRevised as $mgmt) {
            $url = route('admin.main.management.index', Crypt::encryptString($mgmt->sa_id)) . '#row' . $mgmt->i_id;

            $result->push((object)[
                'id' => $mgmt->id,
                'puskesmas_name' => $mgmt->assessment->admins->name ?? '-',
                'puskesmas_id' => $mgmt->assessment->user_id ?? 0,
                'type_assessment' => 'Manajemen',
                'cluster_type' => 1,
                'cluster_label' => $clusterNames[1],
                'category_name' => $mgmt->indicator->category->name ?? '-',
                'indicator_name' => $mgmt->indicator->name ?? '-',
                'tw' => $mgmt->assessment->type ?? '-',
                'note' => $mgmt->note ?? 'Mohon diperbaiki.',
                'url' => $url,
                'i_id' => $mgmt->i_id
            ]);
        }

        return $result->sortBy(['puskesmas_name', 'cluster_type'])->values();
    }

    public function indexDinkes(Request $request) //dashboard kab/kota
    {
        $listRegion = Region::all();
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $regionId = isset($request->region) ? $request->region : 1;
        } else {
            $regionId = Auth::user()->region_id;
        }
        $region = Region::where('id', $regionId)->first();
        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;

        $activeDb = session('active_epkp_db', config('database.connections.mysql.database', 'dinkes_epkp2026'));
        $dinkesCacheKey = "epkp_dinkes_viewdata_{$activeDb}_{$regionId}_{$year}_{$type}";
        if ($request->has('refresh')) {
            Cache::forget($dinkesCacheKey);
        }

        $viewData = Cache::remember($dinkesCacheKey, 180, function () use ($region, $regionId, $year, $type, $listRegion) {
        if ($type == 5 || $type == 6) {
            $performancePerRegionRaw = PerformancePerRegion::with(['indicator.category', 'indicator.subCategory'])->where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->where('region_id', $regionId)
                ->get();
            $managementPerRegionRaw = ManagementPerRegion::with(['indicator.category', 'indicator.subCategory'])->where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->where('region_id', $regionId)
                ->get();

            $performancePerRegion = $performancePerRegionRaw->groupBy('i_id')->map(function ($items) {
                $first = $items->first();
                $indicator = $first->indicator;
                if ($indicator && $indicator->is_cumulative_numerator == 1) {
                    $latest = $items->sortByDesc('type')->first();
                    $first->total_assessment = $latest->total_assessment;
                    $first->total_assessment_validated = $latest->total_assessment_validated;
                    $first->result_sa_all = $latest->result_sa_all;
                    $first->result_validated_all = $latest->result_validated_all;
                    $first->result_sa_isi = $latest->result_sa_isi;
                    $first->result_validated_isi = $latest->result_validated_isi;
                } else {
                    // Non-kumulatif: rata-rata dari TW yang tersedia
                    $twCount = $items->count();
                    $divisor = $twCount > 0 ? $twCount : 1;
                    $first->total_assessment = ceil($items->sum('total_assessment') / $divisor);
                    $first->total_assessment_validated = ceil($items->sum('total_assessment_validated') / $divisor);
                    $first->result_sa_all = $items->sum('result_sa_all') / $divisor;
                    $first->result_validated_all = $items->sum('result_validated_all') / $divisor;
                    $first->result_sa_isi = $items->sum('result_sa_isi') / $divisor;
                    $first->result_validated_isi = $items->sum('result_validated_isi') / $divisor;
                }
                return $first;
            })->values();

            $managementPerRegion = $managementPerRegionRaw->groupBy('i_id')->map(function ($items) use ($year) {
                $first = $items->first();
                if ($year >= 2026) {
                    // Khusus 2026+: gunakan nilai input capaian Klaster 1 TW terakhir (tidak dirata-rata)
                    $sorted = $items->sortByDesc('type');
                    $latest = $sorted->first(fn($x) => floatval($x->result_validated_all) > 0 || floatval($x->result_sa_all) > 0) ?? $sorted->first();
                    $first->total_assessment = $latest->total_assessment;
                    $first->total_assessment_validated = $latest->total_assessment_validated;
                    $first->result_sa_all = $latest->result_sa_all;
                    $first->result_validated_all = $latest->result_validated_all;
                    $first->result_sa_isi = $latest->result_sa_isi;
                    $first->result_validated_isi = $latest->result_validated_isi;
                } else {
                    // Non-kumulatif (2025): rata-rata dari TW yang tersedia
                    $twCount = $items->count();
                    $divisor = $twCount > 0 ? $twCount : 1;
                    $first->total_assessment = ceil($items->sum('total_assessment') / $divisor);
                    $first->total_assessment_validated = ceil($items->sum('total_assessment_validated') / $divisor);
                    $first->result_sa_all = $items->sum('result_sa_all') / $divisor;
                    $first->result_validated_all = $items->sum('result_validated_all') / $divisor;
                    $first->result_sa_isi = $items->sum('result_sa_isi') / $divisor;
                    $first->result_validated_isi = $items->sum('result_validated_isi') / $divisor;
                }
                return $first;
            })->values();
        } else {
            $performancePerRegion = PerformancePerRegion::with(['indicator.category', 'indicator.subCategory'])->where('year', $year)
                ->where('type', $type)
                ->where('region_id', $regionId)
                ->get();
            $managementPerRegion = ManagementPerRegion::with(['indicator.category', 'indicator.subCategory'])->where('year', $year)
                ->where('type', $type)
                ->where('region_id', $regionId)
                ->get();
        }

        $puskesmasList = Admins::where('region_id', $regionId)->whereHas('ownRole', function ($q) {
            $q->where('role_id', 5);
        })->get();

        $totalPuskesmas = $puskesmasList->count();
        $userIds = $puskesmasList->pluck('id')->toArray();
        $targetTypes = ($type == 5) ? [1, 2, 3, 4] : [$type];
        
        $assessmentIds = Assessment::whereIn('user_id', $userIds)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->pluck('id')
            ->toArray();

        // Fallback to live data if aggregated data is empty
        if ($performancePerRegion->isEmpty()) {
            $performancePerRegion = $this->buildLivePerformancePerRegion($assessmentIds);
        }
        if ($managementPerRegion->isEmpty()) {
            $managementPerRegion = $this->buildLiveManagementPerRegion($assessmentIds);
        }
        $spiderPerformance = $this->spiderPerformanceDinkes($performancePerRegion);
        $spiderPerformanceCluster2 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 2);
        $spiderPerformanceCluster3 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 3);
        $spiderPerformanceCluster4 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 4);
        $spiderPerformanceCluster5 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 5);
        $spiderManagement = $this->spiderManagementDinkes($managementPerRegion);

        // Calculate insight chart for Klaster 1
        $cluster1_table = $spiderManagement['table'] ?? [];
        $max = -INF;
        $min = INF;
        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster1_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderManagement['management_sa'] ?? [];
        $validated_values = $spiderManagement['management_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($total_sa == 0 && $total_validated == 0) {
            $spiderManagement['insight_chart'] = "Data belum cukup untuk dianalisis.";
        } else {
            if ($selisih > 5) {
                $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
            } else {
                $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
            }

            $spiderManagement['insight_chart'] = $kalimat_awal . " Kategori tertinggi: {$maxCategory}. Kategori terendah: {$minCategory}.";
        }

        //hitung analitik — threshold baru: Baik >9.0, Cukup >8.0-9.0, Kurang ≤8.0 (skala 0-10)
        $jmlBaik1   = 0;
        $jmlCukup1  = 0;
        $jmlKurang1 = 0;
        $jmlGap1    = 0;
        $total1     = count($cluster1_table);

        foreach ($cluster1_table as $item) {
            if ($item['validated'] > 9.0) {
                $jmlBaik1++;
            } elseif ($item['validated'] > 8.0) {
                $jmlCukup1++;
            } else {
                $jmlKurang1++;
            }
            if (($item['sa'] - $item['validated']) > 1.0) {
                $jmlGap1++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka dari card)
        if ($jmlKurang1 === 0) {
            $kondisi1 = "baik";
        } elseif ($jmlKurang1 <= ceil($total1 * 0.3)) {
            $kondisi1 = "cukup baik meskipun masih terdapat beberapa celah";
        } elseif ($jmlKurang1 < intdiv($total1, 2)) {
            $kondisi1 = "bervariasi dengan sejumlah kategori yang memerlukan perhatian";
        } else {
            $kondisi1 = "masih perlu peningkatan pada banyak kategori manajemen";
        }

        if ($jmlGap1 === 0 && $jmlKurang1 === 0) {
            $pola1 = "Seluruh kategori menunjukkan konsistensi yang baik antara self assessment dan nilai tervalidasi.";
        } elseif ($jmlGap1 > 0 && $jmlKurang1 === 0) {
            $polaDom1 = $jmlGap1 >= intdiv($total1, 2) ? "Sebagian besar" : "Beberapa";
            $pola1 = "{$polaDom1} kategori menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun kinerja secara umum masih dalam batas yang dapat diterima.";
        } elseif ($jmlKurang1 > 0 && $jmlGap1 === 0) {
            $pola1 = "Sebagian besar kategori sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat kategori yang masih perlu ditingkatkan.";
        } else {
            $pola1 = "Terdapat variasi kinerja yang cukup signifikan antar kategori, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
        }

        $summary_cluster1 = "Kinerja Klaster 1 secara keseluruhan {$kondisi1}. {$pola1}";

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($jmlKurang1 === 0 && $jmlGap1 === 0) {
            $insight_cluster1 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Klaster 1. Pertahankan konsistensi kinerja dan pastikan proses validasi tetap berjalan optimal di setiap siklus penilaian.";
        } elseif ($jmlGap1 > 0 && $jmlKurang1 === 0) {
            $insight_cluster1 = "Gap yang terdeteksi antara self assessment dan nilai tervalidasi mengindikasikan kecenderungan overestimasi dalam pengisian. Kalibrasi penilaian mandiri dan penguatan mekanisme verifikasi perlu menjadi prioritas tindak lanjut.";
        } elseif ($jmlKurang1 > 0 && $jmlGap1 === 0) {
            $insight_cluster1 = "Kategori yang belum memenuhi standar menunjukkan penilaian yang konsisten antara self assessment and validasi, sehingga perbaikan dapat difokuskan langsung pada penguatan implementasi program di kategori tersebut.";
        } else {
            $insight_cluster1 = "Terdapat dua aspek yang memerlukan perhatian khusus: kinerja di bawah standar pada sejumlah kategori sekaligus adanya kesenjangan (gap) antara penilaian mandiri dan hasil validasi. Prioritaskan perbaikan pada kategori yang paling kritikal sambil melakukan kalibrasi proses penilaian mandiri.";
        }

        if ($total_sa == 0 && $total_validated == 0) {
            $spiderManagement['summary_text'] = "Data belum cukup untuk dianalisis.";
            $spiderManagement['insight_text'] = "Pastikan data penilaian telah terisi dan divalidasi oleh Dinas Kesehatan.";
        } else {
            $spiderManagement['summary_text'] = $summary_cluster1;
            $spiderManagement['insight_text'] = $insight_cluster1;
        }

        // Calculate summary_chart for Klaster 2, 3, 4, 5
        foreach ([2, 3, 4, 5] as $clusterNum) {
            $varName = "spiderPerformanceCluster" . $clusterNum;
            $spiderData = &$$varName;

            $clusterTable = $spiderData['table'] ?? [];
            $max = -INF;
            $min = INF;
            $maxCategory = '-';
            $minCategory = '-';

            foreach ($clusterTable as $row) {
                if ($row['validated'] > $max) {
                    $max = $row['validated'];
                    $maxCategory = $row['name'];
                }

                if ($row['validated'] < $min) {
                    $min = $row['validated'];
                    $minCategory = $row['name'];
                }
            }

            $sa_values = $spiderData['performance_sa'] ?? [];
            $validated_values = $spiderData['performance_validated'] ?? [];

            $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
            $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

            $selisih = abs($total_sa - $total_validated);

            if ($total_sa == 0 && $total_validated == 0) {
                $spiderData['summary_chart'] = "Data belum cukup untuk dianalisis.";
            } else {
                if ($selisih > 5) {
                    $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
                } else {
                    $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
                }

                $spiderData['summary_chart'] = $kalimat_awal . " Kategori tertinggi: {$maxCategory}. Kategori terendah: {$minCategory}.";
            }

            // HITUNG ANALITIK KLASTER 2-5 UNTUK KAB/KOTA (NLG RULE-BASED TANPA ANGKA)
            $jmlBaik = 0;
            $jmlCukup = 0;
            $jmlKurang = 0;
            $jmlGap = 0;
            $total = count($clusterTable);

            foreach ($clusterTable as $item) {
                $val = floatval($item['validated']);
                $sa = floatval($item['sa']);
                if ($val > 90.0) {
                    $jmlBaik++;
                } elseif ($val >= 81.0) {
                    $jmlCukup++;
                } else {
                    $jmlKurang++;
                }
                if (($sa - $val) > 10.0) {
                    $jmlGap++;
                }
            }

            // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka)
            $labelKlaster = $clusterNum == 5 ? "lintas klaster" : "Klaster {$clusterNum}";
            
            if ($jmlKurang === 0) {
                $kondisi = "berjalan sangat baik dan melampaui standar minimal";
            } elseif ($jmlKurang <= ceil($total * 0.3)) {
                $kondisi = "cukup baik meskipun masih terdapat beberapa celah yang perlu dioptimalkan";
            } elseif ($jmlKurang < intdiv($total, 2)) {
                $kondisi = "cukup bervariasi dengan sebagian besar kategori telah memenuhi standar minimal dan sebagian lainnya memerlukan pembenahan";
            } else {
                $kondisi = "masih memerlukan perhatian khusus dan peningkatan kinerja pada sebagian besar kategori layanan";
            }

            if ($jmlGap === 0 && $jmlKurang === 0) {
                $pola = "Seluruh kategori menunjukkan capaian kinerja yang konsisten dan selaras dengan hasil validasi di lapangan.";
            } elseif ($jmlGap > 0 && $jmlKurang === 0) {
                $pola = "Terdapat indikasi perbedaan penilaian mandiri (overestimasi) pada beberapa kategori, meskipun nilai validasi riil masih berada dalam kategori aman.";
            } elseif ($jmlKurang > 0 && $jmlGap === 0) {
                $pola = "Penilaian mandiri tergolong realistis dan konsisten dengan hasil validasi, namun fokus perbaikan langsung diarahkan pada kategori dengan capaian yang masih di bawah standar.";
            } else {
                $pola = "Beberapa kategori mencatatkan capaian di bawah standar disertai adanya selisih yang signifikan antara hasil self assessment dengan validasi riil.";
            }

            $summary_text = "Kinerja pada {$labelKlaster} secara keseluruhan {$kondisi}. {$pola}";

            // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka)
            if ($jmlKurang === 0 && $jmlGap === 0) {
                $insight_text = "Pertahankan konsistensi kinerja dan terus lakukan pemantauan berkala agar kualitas layanan di setiap kategori tetap terjaga pada tingkat optimal.";
            } elseif ($jmlGap > 0 && $jmlKurang === 0) {
                $insight_text = "Fokus utama tindak lanjut adalah melakukan kalibrasi dan penyelarasan instrumen penilaian mandiri agar Puskesmas lebih objektif dalam mengukur kinerjanya sebelum divalidasi oleh Dinas Kesehatan.";
            } elseif ($jmlKurang > 0 && $jmlGap === 0) {
                $insight_text = "Prioritaskan pembinaan dan alokasi sumber daya secara intensif ke kategori yang masih di bawah standar untuk mempercepat peningkatan capaian kinerja layanan.";
            } else {
                $insight_text = "Direkomendasikan untuk melakukan pendampingan teknis langsung pada kategori yang berkinerja rendah sekaligus melakukan evaluasi menyeluruh terhadap objektivitas proses pengisian self assessment di Puskesmas.";
            }

            if ($total_sa == 0 && $total_validated == 0) {
                $spiderData['summary_text'] = "Data belum cukup untuk dianalisis.";
                $spiderData['insight_text'] = "Pastikan data penilaian telah terisi dan divalidasi oleh Dinas Kesehatan.";
            } else {
                $spiderData['summary_text'] = trim($summary_text);
                $spiderData['insight_text'] = trim($insight_text);
            }
        }

        $pieType = ($type == 5 || $type == 6) ? 4 : $type; // Untuk laporan tahunan, gunakan status pengisian TW 4
        $statusFilled = $this->pieStatusFilledPerRegion($regionId, $year, $type);
        $nilaiAkhirKabKota = $this->calculateNilaiAkhirKabKota($statusFilled['table']);
        $categoryPerformance = Category::with('indikator')->orderBy('orders', 'ASC')->get();
        $categoryManagement = CategoryManagement::orderBy('orders', 'ASC')->get();

        $scorecard = [
            'total' => $totalPuskesmas * (Indicator::count() + IndicatorManagement::count()),
            'validated' => 0,
            'revised' => 0,
            'unvalidated' => 0
        ];

        // Hitung validated dari data live (performances & managements status=2)
        // karena tabel performance_per_regions tidak selalu ter-update saat validasi dilakukan

        $perfValidatedCount = Performance::whereIn('a_id', $assessmentIds)
            ->where('status', 2)
            ->count();
        $mgmtValidatedCount = Management::whereIn('a_id', $assessmentIds)
            ->where('status', 2)
            ->count();

        $perfRevisedCount = Performance::whereIn('a_id', $assessmentIds)
            ->where('status', 3)
            ->count();
        $mgmtRevisedCount = Management::whereIn('a_id', $assessmentIds)
            ->where('status', 3)
            ->count();
        
        $liveValidated = $perfValidatedCount + $mgmtValidatedCount;
        $liveRevised = $perfRevisedCount + $mgmtRevisedCount;
        if ($type == 5 || $type == 6) {
            $liveValidated = (int) ceil($liveValidated / 4);
            $liveRevised = (int) ceil($liveRevised / 4);
        }

        // Gunakan data live (sudah dibagi 4 untuk mode tahunan); batasi agar tidak melebihi total indikator
        $aggregatedValidated = $performancePerRegion->sum('total_assessment_validated')
            + $managementPerRegion->sum('total_assessment_validated');
        if ($type == 5 || $type == 6) {
            $aggregatedValidated = (int) ceil($aggregatedValidated / 4);
        }
        $scorecard['validated'] = min($scorecard['total'], max($liveValidated, (int) $aggregatedValidated));
        $scorecard['revised'] = min(max(0, $scorecard['total'] - $scorecard['validated']), $liveRevised);
        $scorecard['unvalidated'] = max(0, $scorecard['total'] - $scorecard['validated'] - $scorecard['revised']);

        $revisedIndicators = $this->getRevisedIndicatorsDinkes($assessmentIds);

        // === KAB/KOTA TREND & RANKING CALCULATION ===
        $assessments = Assessment::with([
            'management',
            'subAssessmentPerformance.partSubAssessment'
        ])
        ->whereIn('user_id', $userIds)
        ->where('year', $year)
        ->whereIn('type', [1, 2, 3, 4])
        ->whereNull('deleted_at')
        ->get()
        ->groupBy('user_id');

        $puskesmasTrends = [];
        $puskesmasPerformanceTrends = [];
        $activeTwIndex = ($type <= 4 ? $type : 4) - 1;

        $rankCluster1 = [];
        $rankCluster2 = [];
        $rankCluster3 = [];
        $rankCluster4 = [];
        $rankCluster5 = [];
        $rankOverall  = [];
        $allPuskesmasSummary = [];

        foreach ($puskesmasList as $pusk) {
            $puskAssessments = $assessments->get($pusk->id) ?? collect();
            
            // Tren manajemen & cakupan kegiatan (kinerja) untuk grafik 4 TW
            $scores = [null, null, null, null];
            $perfScores = [null, null, null, null];
            for ($tw = 1; $tw <= 4; $tw++) {
                $as = $puskAssessments->firstWhere('type', $tw);
                if ($as && $as->management) {
                    $scores[$tw - 1] = round(floatval($as->management->sub_total_result), 2);
                }
                if ($as && $as->subAssessmentPerformance) {
                    $valPerf = floatval($as->subAssessmentPerformance->sub_total_result);
                    if ($valPerf <= 0 && $as->subAssessmentPerformance->partSubAssessment) {
                        $pVals = [];
                        foreach ([2, 3, 4, 5] as $cType) {
                            $part = $as->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', $cType);
                            if ($part && $part->sub_total_result !== null && floatval($part->sub_total_result) > 0) {
                                $pVals[] = floatval($part->sub_total_result);
                            }
                        }
                        if (count($pVals) > 0) {
                            $valPerf = array_sum($pVals) / count($pVals);
                        }
                    }
                    if ($valPerf > 0) {
                        $perfScores[$tw - 1] = round($valPerf, 2);
                    }
                }
            }

            $puskesmasTrends[] = [
                'name' => $pusk->name,
                'data' => $scores
            ];

            $puskesmasPerformanceTrends[] = [
                'name' => $pusk->name,
                'data' => $perfScores
            ];

            // Hitung nilai per klaster untuk periode aktif
            if ($type == 5 || $type == 6) {
                // Mode Tahunan: Akumulasi progres triwulan untuk Pelayanan (Klaster 2-5) & Rata-rata untuk Manajemen (Klaster 1)
                $c1Values = [];
                $c1ByTw = [];
                $clusterByTw = [2 => [], 3 => [], 4 => [], 5 => []];

                foreach ($puskAssessments as $asItem) {
                    $tw = $asItem->type;
                    if ($asItem->management && $asItem->management->sub_total_result !== null) {
                        $mVal = floatval($asItem->management->sub_total_result);
                        $c1ByTw[$tw] = $mVal;
                        if ($year < 2026 || $mVal > 0) {
                            $c1Values[] = $mVal;
                        }
                    }
                    if ($asItem->subAssessmentPerformance && $asItem->subAssessmentPerformance->partSubAssessment) {
                        foreach ([2, 3, 4, 5] as $cType) {
                            $part = $asItem->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', $cType);
                            if ($part && $part->sub_total_result !== null) {
                                $clusterByTw[$cType][$tw] = floatval($part->sub_total_result);
                            }
                        }
                    }
                }

                if ($year >= 2026) {
                    // Khusus 2026+: gunakan nilai input capaian Klaster 1 terakhir yang > 0 (tidak dirata-rata)
                    $scoreC1 = 0;
                    $twOrderC1 = ($type == 6) ? [4] : [4, 3, 2, 1];
                    foreach ($twOrderC1 as $twCand) {
                        if (($c1ByTw[$twCand] ?? 0) > 0) {
                            $scoreC1 = round($c1ByTw[$twCand], 2);
                            break;
                        }
                    }
                } else {
                    $scoreC1 = count($c1Values) ? round(array_sum($c1Values) / count($c1Values), 2) : 0;
                }

                $cFinal = [];
                // Deteksi periode kumulatif (2026+) atau puskesmas hanya mengisi TW 4
                $allTwFilled = [];
                foreach ([2, 3, 4, 5] as $cType) {
                    $allTwFilled = array_merge($allTwFilled, array_keys($clusterByTw[$cType]));
                }
                $allTwFilled = array_unique($allTwFilled);
                $isKumulatifYear = ($year >= 2026);
                $useDirectTw = $isKumulatifYear || ($type == 6) || (count($allTwFilled) === 1 && in_array(4, $allTwFilled));

                $targetTwDinkes = 4;
                if ($useDirectTw) {
                    if ($type == 6) {
                        $targetTwDinkes = 4;
                    } else {
                        $targetTwDinkes = null;
                        foreach ([4, 3, 2, 1] as $twCand) {
                            $sumCand = ($clusterByTw[2][$twCand] ?? 0) + ($clusterByTw[3][$twCand] ?? 0) + ($clusterByTw[4][$twCand] ?? 0) + ($clusterByTw[5][$twCand] ?? 0);
                            if ($sumCand > 0) {
                                $targetTwDinkes = $twCand;
                                break;
                            }
                        }
                        if ($targetTwDinkes === null) {
                            $targetTwDinkes = !empty($allTwFilled) ? max($allTwFilled) : 4;
                        }
                    }
                }

                foreach ([2, 3, 4, 5] as $cType) {
                    if ($useDirectTw) {
                        // Untuk 2026+ (indikator kumulatif) atau fallback TW 4: gunakan capaian penuh (skala 0 - 100%)
                        $val = $clusterByTw[$cType][$targetTwDinkes] ?? 0;
                        $cFinal[$cType] = min(100, round(floatval($val), 2));
                    } else {
                        // Mode Standar (2025 ke bawah): Akumulasi progres 4 triwulan (sum min(TW, 25))
                        $sum = 0;
                        for ($tw = 1; $tw <= 4; $tw++) {
                            $val = $clusterByTw[$cType][$tw] ?? 0;
                            $sum += min(max(0, $val), 25);
                        }
                        $cFinal[$cType] = min(100, round($sum, 2));
                    }
                }

                $scoreC2 = $cFinal[2];
                $scoreC3 = $cFinal[3];
                $scoreC4 = $cFinal[4];
                $scoreC5 = $cFinal[5];
                $scorePerf = round(array_sum($cFinal) / 4, 2);
            } else {
                // Mode Triwulan Tertentu (1, 2, 3, 4)
                $activeAs = $puskAssessments->firstWhere('type', $type);
                $scoreC1 = ($activeAs && $activeAs->management) ? round(floatval($activeAs->management->sub_total_result), 2) : 0;
                
                $scoreC2 = 0; $scoreC3 = 0; $scoreC4 = 0; $scoreC5 = 0; $scorePerf = 0;
                if ($activeAs && $activeAs->subAssessmentPerformance) {
                    $scorePerf = round(floatval($activeAs->subAssessmentPerformance->sub_total_result), 2);
                    if ($activeAs->subAssessmentPerformance->partSubAssessment) {
                        $p2 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 2);
                        if ($p2) $scoreC2 = round(floatval($p2->sub_total_result), 2);
                        $p3 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 3);
                        if ($p3) $scoreC3 = round(floatval($p3->sub_total_result), 2);
                        $p4 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 4);
                        if ($p4) $scoreC4 = round(floatval($p4->sub_total_result), 2);
                        $p5 = $activeAs->subAssessmentPerformance->partSubAssessment->firstWhere('cluster_type', 5);
                        if ($p5) $scoreC5 = round(floatval($p5->sub_total_result), 2);
                    }
                }
            }

            // Fallback: jika scorePerf 0 tapi klaster 2-5 ada nilai
            if ($scorePerf <= 0) {
                $clusterParts = array_filter([$scoreC2, $scoreC3, $scoreC4, $scoreC5], fn($v) => $v > 0);
                if (count($clusterParts) > 0) {
                    $scorePerf = round(array_sum($clusterParts) / count($clusterParts), 2);
                }
            }

            $rankCluster1[] = [
                'name' => $pusk->name,
                'score' => $scoreC1,
                'unit' => '',
                'max' => 10
            ];

            $rankCluster2[] = [
                'name' => $pusk->name,
                'score' => $scoreC2,
                'unit' => '%',
                'max' => 100
            ];

            $rankCluster3[] = [
                'name' => $pusk->name,
                'score' => $scoreC3,
                'unit' => '%',
                'max' => 100
            ];

            $rankCluster4[] = [
                'name' => $pusk->name,
                'score' => $scoreC4,
                'unit' => '%',
                'max' => 100
            ];

            $rankCluster5[] = [
                'name' => $pusk->name,
                'score' => $scoreC5,
                'unit' => '%',
                'max' => 100
            ];

            // Hitung status / kategori kelompok puskesmas
            $mgmtScoreRank = ($scoreC1 >= 8.5) ? 3 : (($scoreC1 >= 5.5) ? 2 : (($scoreC1 > 0) ? 1 : 0));
            $perfScoreRank = ($scorePerf >= 90.0) ? 3 : (($scorePerf >= 80.0) ? 2 : (($scorePerf > 0) ? 1 : 0));
            $minScoreRank  = ($mgmtScoreRank > 0 && $perfScoreRank > 0) ? min($mgmtScoreRank, $perfScoreRank) : 0;
            $kategoriPusk  = ($minScoreRank == 3) ? 'Baik' : (($minScoreRank == 2) ? 'Cukup' : (($minScoreRank == 1) ? 'Kurang' : '-'));

            // Rekap Keseluruhan Klaster
            $rankOverall[] = [
                'name' => $pusk->name,
                'score' => $scorePerf,
                'mgmt_score' => $scoreC1,
                'c2_score' => $scoreC2,
                'c3_score' => $scoreC3,
                'c4_score' => $scoreC4,
                'c5_score' => $scoreC5,
                'tier' => $minScoreRank,
                'kategori' => $kategoriPusk,
                'unit' => '%',
                'max' => 100
            ];

            $allPuskesmasSummary[] = [
                'name' => $pusk->name,
                'c1' => $scoreC1,
                'c2' => $scoreC2,
                'c3' => $scoreC3,
                'c4' => $scoreC4,
                'c5' => $scoreC5,
                'overall' => $scorePerf,
                'tier' => $minScoreRank,
                'kategori' => $kategoriPusk,
            ];
        }

        // Helper Sort Descending
        $sortDesc = function(&$arr, $key = 'score') {
            usort($arr, function($a, $b) use ($key) {
                if ($b[$key] == $a[$key]) {
                    // Tie-breaker untuk Rekap Keseluruhan: prioritaskan nilai manajemen (Klaster 1)
                    if (isset($a['mgmt_score']) && isset($b['mgmt_score']) && $b['mgmt_score'] != $a['mgmt_score']) {
                        return $b['mgmt_score'] <=> $a['mgmt_score'];
                    }
                    return strcmp($a['name'], $b['name']);
                }
                return $b[$key] <=> $a[$key];
            });
        };

        $sortDesc($rankCluster1);
        $sortDesc($rankCluster2);
        $sortDesc($rankCluster3);
        $sortDesc($rankCluster4);
        $sortDesc($rankCluster5);
        $sortDesc($rankOverall);

        usort($allPuskesmasSummary, function($a, $b) {
            if ($b['overall'] == $a['overall']) {
                $mgmtA = $a['c1'] ?? 0;
                $mgmtB = $b['c1'] ?? 0;
                if ($mgmtB != $mgmtA) {
                    return $mgmtB <=> $mgmtA;
                }
                return strcmp($a['name'], $b['name']);
            }
            return $b['overall'] <=> $a['overall'];
        });

        // Tampilkan seluruh klasemen puskesmas di Dashboard Kab/Kota (urut peringkat #1 s/d terakhir)
        $top10Rank     = $rankCluster1;
        $top10Cluster1 = $rankCluster1;
        $top10Cluster2 = $rankCluster2;
        $top10Cluster3 = $rankCluster3;
        $top10Cluster4 = $rankCluster4;
        $top10Cluster5 = $rankCluster5;
        $top10Overall  = $rankOverall;

        // HITUNG ANALITIK KLASTER 1 PER INDIKATOR (NLG RULE-BASED)
        $totalPusk = $totalPuskesmas ?: 1;
        $avg_participation = $managementPerRegion->count() ? ($managementPerRegion->avg('total_assessment') / $totalPusk) * 100 : 0;
        $avg_validation = $managementPerRegion->count() ? ($managementPerRegion->avg('total_assessment_validated') / $totalPusk) * 100 : 0;
        $avg_score = $managementPerRegion->count() ? $managementPerRegion->avg('result_validated_all') : 0;

        $bestIndicatorName = '-';
        $bestIndicatorScore = 0;
        $worstIndicatorName = '-';
        $worstIndicatorScore = 10;

        if ($managementPerRegion->count()) {
            $bestItem = $managementPerRegion->sortByDesc('result_validated_all')->first();
            $bestIndicatorName = $bestItem->indicator->name ?? '-';
            $bestIndicatorScore = $bestItem->result_validated_all;

            $worstItem = $managementPerRegion->sortBy('result_validated_all')->first();
            $worstIndicatorName = $worstItem->indicator->name ?? '-';
            $worstIndicatorScore = $worstItem->result_validated_all;
        }

        $summary_text = "Dari total {$totalPusk} Puskesmas di kabupaten ini, rata-rata tingkat partisipasi pengisian mandiri (Self Assessment) indikator Klaster 1 mencapai " . round($avg_participation, 2) . "%. Sementara progres validasi penilaian oleh tim Dinkes saat ini rata-rata berada pada angka " . round($avg_validation, 2) . "%.";

        $insight_text = "Rata-rata skor manajemen tervalidasi se-kabupaten adalah " . round($avg_score, 2) . " dari skala 10. Capaian tertinggi dicapai pada indikator '{$bestIndicatorName}' dengan rata-rata skor " . round($bestIndicatorScore, 2) . ". Di sisi lain, capaian terendah dicatat oleh indikator '{$worstIndicatorName}' dengan rata-rata skor " . round($worstIndicatorScore, 2) . ".";

        $managementIndikatorSummary = [
            'summary_text' => $summary_text,
            'insight_text' => $insight_text,
            'avg_participation' => $avg_participation,
            'avg_validation' => $avg_validation,
            'avg_score' => $avg_score
        ];

        // HITUNG ANALITIK KLASTER 2 PER INDIKATOR (NLG KINERJA & TARGET)
        $cluster2Performance = $performancePerRegion->filter(fn($i) => optional($i->indicator)->cluster == 2);
        $totalIndicatorsCluster2 = $cluster2Performance->count();
        
        $passedCount = 0;
        $bestIndicatorName = '-';
        $worstIndicatorName = '-';
        
        $bestDiff = -INF;
        $worstDiff = INF;
        
        $totalParticipationSum = 0;
        $totalValidationSum = 0;
        
        foreach ($cluster2Performance as $item) {
            $val = floatval($item->result_validated_all);
            $target = floatval($item->indicator->target);
            
            $totalParticipationSum += $item->total_assessment;
            $totalValidationSum += $item->total_assessment_validated;
            
            // Hitung selisih relatif terhadap target:
            // Jika target_type == 1 (positif), diff = val - target
            // Jika target_type != 1 (negatif), diff = target - val
            if ($item->indicator->target_type == 1) {
                $diff = $val - $target;
                $isPassed = $val >= $target;
            } else {
                $diff = $target - $val;
                $isPassed = $val < $target;
            }
            
            if ($isPassed) {
                $passedCount++;
            }
            
            if ($diff > $bestDiff) {
                $bestDiff = $diff;
                $bestIndicatorName = $item->indicator->name;
            }
            
            if ($diff < $worstDiff) {
                $worstDiff = $diff;
                $worstIndicatorName = $item->indicator->name;
            }
        }
        
        $totalPusk = $totalPuskesmas ?: 1;
        $avgParticipationCluster2 = $totalIndicatorsCluster2 > 0 ? ($totalParticipationSum / ($totalIndicatorsCluster2 * $totalPusk)) * 100 : 0;
        $avgValidationCluster2 = $totalIndicatorsCluster2 > 0 ? ($totalValidationSum / ($totalIndicatorsCluster2 * $totalPusk)) * 100 : 0;
        $targetAchievementRate = $totalIndicatorsCluster2 > 0 ? ($passedCount / $totalIndicatorsCluster2) * 100 : 0;
        
        $summary_text_c2 = "Dari total {$totalIndicatorsCluster2} indikator di Klaster 2, sebanyak {$passedCount} indikator (" . round($targetAchievementRate, 1) . "%) telah berhasil mencapai target yang ditentukan se-kabupaten. Rata-rata tingkat partisipasi pengisian mandiri Puskesmas untuk klaster ini adalah " . round($avgParticipationCluster2, 1) . "%, dengan progres validasi oleh tim Dinkes mencapai " . round($avgValidationCluster2, 1) . "%.";
        
        if ($worstDiff >= 0) {
            $insight_text_c2 = "Seluruh indikator di Klaster 2 telah berhasil mencapai target. Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName}' dengan surplus sebesar " . round($bestDiff, 2) . "% di atas target.";
        } else {
            $insight_text_c2 = "Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName}' dengan selisih " . ($bestDiff >= 0 ? "surplus " . round($bestDiff, 2) . "% di atas" : "kesenjangan " . round(abs($bestDiff), 2) . "% di bawah") . " target. Sementara itu, indikator '{$worstIndicatorName}' mencatat performa terendah dengan kesenjangan sebesar " . round(abs($worstDiff), 2) . "% di bawah target, sehingga memerlukan prioritas perhatian dan pembinaan.";
        }
        
        $klaster2IndikatorSummary = [
            'summary_text' => $summary_text_c2,
            'insight_text' => $insight_text_c2,
            'avg_participation' => $avgParticipationCluster2,
            'avg_validation' => $avgValidationCluster2,
            'target_achievement_rate' => $targetAchievementRate
        ];

        // HITUNG ANALITIK KLASTER 3 PER INDIKATOR (NLG KINERJA & TARGET)
        $cluster3Performance = $performancePerRegion->filter(fn($i) => optional($i->indicator)->cluster == 3);
        $totalIndicatorsCluster3 = $cluster3Performance->count();
        
        $passedCount3 = 0;
        $bestIndicatorName3 = '-';
        $worstIndicatorName3 = '-';
        
        $bestDiff3 = -INF;
        $worstDiff3 = INF;
        
        $totalParticipationSum3 = 0;
        $totalValidationSum3 = 0;
        
        foreach ($cluster3Performance as $item) {
            $val = floatval($item->result_validated_all);
            $target = floatval($item->indicator->target);
            
            $totalParticipationSum3 += $item->total_assessment;
            $totalValidationSum3 += $item->total_assessment_validated;
            
            if ($item->indicator->target_type == 1) {
                $diff = $val - $target;
                $isPassed = $val >= $target;
            } else {
                $diff = $target - $val;
                $isPassed = $val < $target;
            }
            
            if ($isPassed) {
                $passedCount3++;
            }
            
            if ($diff > $bestDiff3) {
                $bestDiff3 = $diff;
                $bestIndicatorName3 = $item->indicator->name;
            }
            
            if ($diff < $worstDiff3) {
                $worstDiff3 = $diff;
                $worstIndicatorName3 = $item->indicator->name;
            }
        }
        
        $avgParticipationCluster3 = $totalIndicatorsCluster3 > 0 ? ($totalParticipationSum3 / ($totalIndicatorsCluster3 * $totalPusk)) * 100 : 0;
        $avgValidationCluster3 = $totalIndicatorsCluster3 > 0 ? ($totalValidationSum3 / ($totalIndicatorsCluster3 * $totalPusk)) * 100 : 0;
        $targetAchievementRate3 = $totalIndicatorsCluster3 > 0 ? ($passedCount3 / $totalIndicatorsCluster3) * 100 : 0;
        
        $summary_text_c3 = "Dari total {$totalIndicatorsCluster3} indikator di Klaster 3, sebanyak {$passedCount3} indikator (" . round($targetAchievementRate3, 1) . "%) telah berhasil mencapai target yang ditentukan se-kabupaten. Rata-rata tingkat partisipasi pengisian mandiri Puskesmas untuk klaster ini adalah " . round($avgParticipationCluster3, 1) . "%, dengan progres validasi oleh tim Dinkes mencapai " . round($avgValidationCluster3, 1) . "%.";
        
        if ($worstDiff3 >= 0) {
            $insight_text_c3 = "Seluruh indikator di Klaster 3 telah berhasil mencapai target. Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName3}' dengan surplus sebesar " . round($bestDiff3, 2) . "% di atas target.";
        } else {
            $insight_text_c3 = "Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName3}' dengan selisih " . ($bestDiff3 >= 0 ? "surplus " . round($bestDiff3, 2) . "% di atas" : "kesenjangan " . round(abs($bestDiff3), 2) . "% di bawah") . " target. Sementara itu, indikator '{$worstIndicatorName3}' mencatat performa terendah dengan kesenjangan sebesar " . round(abs($worstDiff3), 2) . "% di bawah target, sehingga memerlukan prioritas perhatian dan pembinaan.";
        }
        
        $klaster3IndikatorSummary = [
            'summary_text' => $summary_text_c3,
            'insight_text' => $insight_text_c3,
            'avg_participation' => $avgParticipationCluster3,
            'avg_validation' => $avgValidationCluster3,
            'target_achievement_rate' => $targetAchievementRate3
        ];

        // HITUNG ANALITIK KLASTER 4 PER INDIKATOR (NLG KINERJA & TARGET)
        $cluster4Performance = $performancePerRegion->filter(fn($i) => optional($i->indicator)->cluster == 4);
        $totalIndicatorsCluster4 = $cluster4Performance->count();
        
        $passedCount4 = 0;
        $bestIndicatorName4 = '-';
        $worstIndicatorName4 = '-';
        
        $bestDiff4 = -INF;
        $worstDiff4 = INF;
        
        $totalParticipationSum4 = 0;
        $totalValidationSum4 = 0;
        
        foreach ($cluster4Performance as $item) {
            $val = floatval($item->result_validated_all);
            $target = floatval($item->indicator->target);
            
            $totalParticipationSum4 += $item->total_assessment;
            $totalValidationSum4 += $item->total_assessment_validated;
            
            if ($item->indicator->target_type == 1) {
                $diff = $val - $target;
                $isPassed = $val >= $target;
            } else {
                $diff = $target - $val;
                $isPassed = $val < $target;
            }
            
            if ($isPassed) {
                $passedCount4++;
            }
            
            if ($diff > $bestDiff4) {
                $bestDiff4 = $diff;
                $bestIndicatorName4 = $item->indicator->name;
            }
            
            if ($diff < $worstDiff4) {
                $worstDiff4 = $diff;
                $worstIndicatorName4 = $item->indicator->name;
            }
        }
        
        $avgParticipationCluster4 = $totalIndicatorsCluster4 > 0 ? ($totalParticipationSum4 / ($totalIndicatorsCluster4 * $totalPusk)) * 100 : 0;
        $avgValidationCluster4 = $totalIndicatorsCluster4 > 0 ? ($totalValidationSum4 / ($totalIndicatorsCluster4 * $totalPusk)) * 100 : 0;
        $targetAchievementRate4 = $totalIndicatorsCluster4 > 0 ? ($passedCount4 / $totalIndicatorsCluster4) * 100 : 0;
        
        $summary_text_c4 = "Dari total {$totalIndicatorsCluster4} indikator di Klaster 4, sebanyak {$passedCount4} indikator (" . round($targetAchievementRate4, 1) . "%) telah berhasil mencapai target yang ditentukan se-kabupaten. Rata-rata tingkat partisipasi pengisian mandiri Puskesmas untuk klaster ini adalah " . round($avgParticipationCluster4, 1) . "%, dengan progres validasi oleh tim Dinkes mencapai " . round($avgValidationCluster4, 1) . "%.";
        
        if ($worstDiff4 >= 0) {
            $insight_text_c4 = "Seluruh indikator di Klaster 4 telah berhasil mencapai target. Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName4}' dengan surplus sebesar " . round($bestDiff4, 2) . "% di atas target.";
        } else {
            $insight_text_c4 = "Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName4}' dengan selisih " . ($bestDiff4 >= 0 ? "surplus " . round($bestDiff4, 2) . "% di atas" : "kesenjangan " . round(abs($bestDiff4), 2) . "% di bawah") . " target. Sementara itu, indikator '{$worstIndicatorName4}' mencatat performa terendah dengan kesenjangan sebesar " . round(abs($worstDiff4), 2) . "% di bawah target, sehingga memerlukan prioritas perhatian dan pembinaan.";
        }
        
        $klaster4IndikatorSummary = [
            'summary_text' => $summary_text_c4,
            'insight_text' => $insight_text_c4,
            'avg_participation' => $avgParticipationCluster4,
            'avg_validation' => $avgValidationCluster4,
            'target_achievement_rate' => $targetAchievementRate4
        ];

        // HITUNG ANALITIK LINTAS KLASTER (KLASTER 5) PER INDIKATOR (NLG KINERJA & TARGET)
        $cluster5Performance = $performancePerRegion->filter(fn($i) => optional($i->indicator)->cluster == 5);
        $totalIndicatorsCluster5 = $cluster5Performance->count();
        
        $passedCount5 = 0;
        $bestIndicatorName5 = '-';
        $worstIndicatorName5 = '-';
        
        $bestDiff5 = -INF;
        $worstDiff5 = INF;
        
        $totalParticipationSum5 = 0;
        $totalValidationSum5 = 0;
        
        foreach ($cluster5Performance as $item) {
            $val = floatval($item->result_validated_all);
            $target = floatval($item->indicator->target);
            
            $totalParticipationSum5 += $item->total_assessment;
            $totalValidationSum5 += $item->total_assessment_validated;
            
            if ($item->indicator->target_type == 1) {
                $diff = $val - $target;
                $isPassed = $val >= $target;
            } else {
                $diff = $target - $val;
                $isPassed = $val < $target;
            }
            
            if ($isPassed) {
                $passedCount5++;
            }
            
            if ($diff > $bestDiff5) {
                $bestDiff5 = $diff;
                $bestIndicatorName5 = $item->indicator->name;
            }
            
            if ($diff < $worstDiff5) {
                $worstDiff5 = $diff;
                $worstIndicatorName5 = $item->indicator->name;
            }
        }
        
        $avgParticipationCluster5 = $totalIndicatorsCluster5 > 0 ? ($totalParticipationSum5 / ($totalIndicatorsCluster5 * $totalPusk)) * 100 : 0;
        $avgValidationCluster5 = $totalIndicatorsCluster5 > 0 ? ($totalValidationSum5 / ($totalIndicatorsCluster5 * $totalPusk)) * 100 : 0;
        $targetAchievementRate5 = $totalIndicatorsCluster5 > 0 ? ($passedCount5 / $totalIndicatorsCluster5) * 100 : 0;
        
        $summary_text_c5 = "Dari total {$totalIndicatorsCluster5} indikator di Lintas Klaster, sebanyak {$passedCount5} indikator (" . round($targetAchievementRate5, 1) . "%) telah berhasil mencapai target yang ditentukan se-kabupaten. Rata-rata tingkat partisipasi pengisian mandiri Puskesmas untuk klaster ini adalah " . round($avgParticipationCluster5, 1) . "%, dengan progres validasi oleh tim Dinkes mencapai " . round($avgValidationCluster5, 1) . "%.";
        
        if ($worstDiff5 >= 0) {
            $insight_text_c5 = "Seluruh indikator di Lintas Klaster telah berhasil mencapai target. Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName5}' dengan surplus sebesar " . round($bestDiff5, 2) . "% di atas target.";
        } else {
            $insight_text_c5 = "Capaian terbaik dicatatkan oleh indikator '{$bestIndicatorName5}' dengan selisih " . ($bestDiff5 >= 0 ? "surplus " . round($bestDiff5, 2) . "% di atas" : "kesenjangan " . round(abs($bestDiff5), 2) . "% di bawah") . " target. Sementara itu, indikator '{$worstIndicatorName5}' mencatat performa terendah dengan kesenjangan sebesar " . round(abs($worstDiff5), 2) . "% di bawah target, sehingga memerlukan prioritas perhatian dan pembinaan.";
        }
        
        $klaster5IndikatorSummary = [
            'summary_text' => $summary_text_c5,
            'insight_text' => $insight_text_c5,
            'avg_participation' => $avgParticipationCluster5,
            'avg_validation' => $avgValidationCluster5,
            'target_achievement_rate' => $targetAchievementRate5
        ];

        $title = $this->title;
        return compact(
                'title',
                'year',
                'type',
                'region',
                'regionId',
                'spiderPerformance',
                'spiderPerformanceCluster2',
                'spiderPerformanceCluster3',
                'spiderPerformanceCluster4',
                'spiderPerformanceCluster5',
                'spiderManagement',
                'statusFilled',
                'performancePerRegion',
                'managementPerRegion',
                'categoryPerformance',
                'categoryManagement',
                'listRegion',
                'scorecard',
                'totalPuskesmas',
                'top10Rank',
                'top10Cluster1',
                'top10Cluster2',
                'top10Cluster3',
                'top10Cluster4',
                'top10Cluster5',
                'top10Overall',
                'puskesmasTrends',
                'puskesmasPerformanceTrends',
                'managementIndikatorSummary',
                'klaster2IndikatorSummary',
                'klaster3IndikatorSummary',
                'klaster4IndikatorSummary',
                'klaster5IndikatorSummary',
                'nilaiAkhirKabKota',
                'revisedIndicators'
            );
        });

        return view('admin.dinkes.dashboard.dashboard-dinkes', $viewData);
    }

    //batas akhir dashboard kab/kota

    private function resolveDashboardPuskesmasContext(Request $request): array
    {
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $listAdmin = Admins::whereHas(
                'ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                }
            )->orderBy('name', 'ASC')->get();
        } else {
            $listAdmin = Admins::where('region_id', Auth::user()->region_id)->whereHas(
                'ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                }
            )->orderBy('name', 'ASC')->get();
        }

        if (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
            $requestedId = $request->input('puskesmas');
            $allowedIds = $listAdmin->pluck('id')->map(function ($id) {
                return (int) $id;
            })->all();

            if ($requestedId !== null && $requestedId !== '' && in_array((int) $requestedId, $allowedIds, true)) {
                $userId = (int) $requestedId;
            } else {
                $firstAdmin = $listAdmin->first();
                $userId = $firstAdmin ? (int) $firstAdmin->id : Auth::user()->id;
            }
        } else {
            $userId = Auth::user()->id;
        }

        $admin = Admins::where('id', $userId)->with('region')->first();

        return [$listAdmin, $userId, $admin];
    }

    public function index(Request $request)
    {
        [$listAdmin, $userId, $admin] = $this->resolveDashboardPuskesmasContext($request);
        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;
        if ($type == 5 || $type == 6) {
            $assessment = (object) [
                'id' => '-',
                'type' => $type,
                'year' => $year,
                'user_id' => $userId,
                'performance' => (object) ['id' => 0],
                'management' => (object) ['id' => 0]
            ];
            $spiderManagement = $this->spiderManagementPuskesmasTahunan($userId, $year);
        } else {
            $assessment = Assessment::with('performance', 'management')->where('user_id', $userId)
                ->where('year', $year)
                ->where('type', $type)->first();
            $spiderManagement = $this->spiderManagementPuskesmas($assessment);
        }
        $categoryManagement = CategoryManagement::orderBy('orders', 'ASC')->get();

        $cluster1_values = $spiderManagement['management_sa'];
        $cluster1_table = $spiderManagement['table'];

        // insight chart 
        $max = -INF;
        $min = INF;

        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster1_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderManagement['management_sa'] ?? [];
        $validated_values = $spiderManagement['management_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($selisih > 5) {
            $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
        } else {
            $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
        }

        $insight_chart_cluster1 = $kalimat_awal . " "
            . "Kategori tertinggi: {$maxCategory}. "
            . "Kategori terendah: {$minCategory}.";

        $spiderManagement['insight_chart'] = $insight_chart_cluster1;

        //hitung analitik — threshold baru: Baik ≥ 8.5, Cukup 5.5 - < 8.5, Kurang < 5.5 (skala 0-10)
        $jmlBaik1   = 0;
        $jmlCukup1  = 0;
        $jmlKurang1 = 0;
        $jmlGap1    = 0;
        $total1     = count($cluster1_table);

        foreach ($cluster1_table as $item) {
            if ($item['validated'] >= 8.5) {
                $jmlBaik1++;
            } elseif ($item['validated'] >= 5.5) {
                $jmlCukup1++;
            } else {
                $jmlKurang1++;
            }
            if (($item['sa'] - $item['validated']) > 1.0) {
                $jmlGap1++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka dari card)
        if ($jmlKurang1 === 0) {
            $kondisi1 = "baik";
        } elseif ($jmlKurang1 <= ceil($total1 * 0.3)) {
            $kondisi1 = "cukup baik meskipun masih terdapat beberapa celah";
        } elseif ($jmlKurang1 < intdiv($total1, 2)) {
            $kondisi1 = "bervariasi dengan sejumlah kategori yang memerlukan perhatian";
        } else {
            $kondisi1 = "masih perlu peningkatan pada banyak kategori manajemen";
        }

        if ($jmlGap1 === 0 && $jmlKurang1 === 0) {
            $pola1 = "Seluruh kategori menunjukkan konsistensi yang baik antara self assessment dan nilai tervalidasi.";
        } elseif ($jmlGap1 > 0 && $jmlKurang1 === 0) {
            $polaDom1 = $jmlGap1 >= intdiv($total1, 2) ? "Sebagian besar" : "Beberapa";
            $pola1 = "{$polaDom1} kategori menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun kinerja secara umum masih dalam batas yang dapat diterima.";
        } elseif ($jmlKurang1 > 0 && $jmlGap1 === 0) {
            $pola1 = "Sebagian besar kategori sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat kategori yang masih perlu ditingkatkan.";
        } else {
            $pola1 = "Terdapat variasi kinerja yang cukup signifikan antar kategori, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
        }

        $summary_cluster1 = "Kinerja Klaster 1 secara keseluruhan {$kondisi1}. {$pola1}";

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($jmlKurang1 === 0 && $jmlGap1 === 0) {
            $insight_cluster1 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Klaster 1. Pertahankan konsistensi kinerja dan pastikan proses validasi tetap berjalan optimal di setiap siklus penilaian.";
        } elseif ($jmlGap1 > 0 && $jmlKurang1 === 0) {
            $insight_cluster1 = "Gap yang terdeteksi antara self assessment dan nilai tervalidasi mengindikasikan kecenderungan overestimasi dalam pengisian. Kalibrasi penilaian mandiri dan penguatan mekanisme verifikasi perlu menjadi prioritas tindak lanjut.";
        } elseif ($jmlKurang1 > 0 && $jmlGap1 === 0) {
            $insight_cluster1 = "Kategori yang belum memenuhi standar menunjukkan penilaian yang konsisten antara self assessment dan validasi, sehingga perbaikan dapat difokuskan langsung pada penguatan implementasi program di kategori tersebut.";
        } else {
            $insight_cluster1 = "Terdapat dua aspek yang memerlukan perhatian khusus: kinerja di bawah standar pada sejumlah kategori sekaligus adanya kesenjangan (gap) antara penilaian mandiri dan hasil validasi. Prioritaskan perbaikan pada kategori yang paling kritikal sambil melakukan kalibrasi proses penilaian mandiri.";
        }

        $spiderManagement['summary_text'] = $summary_cluster1;
        $spiderManagement['insight_text'] = $insight_cluster1;

        //CLUSTER 2
        $spiderPerformanceCluster2 = in_array($type, [5, 6])
            ? $this->spiderPerformancePuskesmasTahunan($userId, $year, 2)
            : $this->spiderPerformancePuskesmas($assessment, 2);
        $cluster2_table = $spiderPerformanceCluster2['table'] ?? [];
        $categoryPerformanceCluster2 = Category::orderBy('orders', 'ASC')->where('cluster', 2)->get();

        $cluster2_values = collect($spiderPerformanceCluster2['table'])->pluck('sa')->toArray();
        //insight chart
        $max = -INF;
        $min = INF;

        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster2_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderPerformanceCluster2['performance_sa'] ?? [];
        $validated_values = $spiderPerformanceCluster2['performance_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($selisih > 5) {
            $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
        } else {
            $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
        }

        $summary_cluster2_chart = $kalimat_awal . " "
            . "Kategori tertinggi: {$maxCategory}. "
            . "Kategori terendah: {$minCategory}.";

        $spiderPerformanceCluster2['summary_chart'] = $summary_cluster2_chart;

        //HITUNG ANALITIK
        $avg_cluster2 = count($cluster2_values) ? array_sum($cluster2_values) / count($cluster2_values) : 0;
        $max_cluster2 = count($cluster2_values) ? max($cluster2_values) : 0;
        $min_cluster2 = count($cluster2_values) ? min($cluster2_values) : 0;

        //AMBIL INDIKATOR
        $low_indicators_cluster2 = [];
        $high_indicators_cluster2 = [];

        foreach ($spiderPerformanceCluster2['table'] as $item) {
            if ($item['sa'] < 60) {
                $low_indicators_cluster2[] = $item['name'];
            }

            if ($item['sa'] >= 90) {
                $high_indicators_cluster2[] = $item['name'];
            }
        }

        //hitung analitik — skema 25%: Baik ≥22.5, Cukup ≥20.0, Kurang <20.0
        $jmlBaik2   = 0;
        $jmlCukup2  = 0;
        $jmlKurang2 = 0;
        $jmlGap2    = 0;
        $total2     = count($cluster2_table);

        foreach ($cluster2_table as $item) {
            $conv = ($item['validated'] / 100) * 25;
            if ($conv >= 22.5) {
                $jmlBaik2++;
            } elseif ($conv >= 20.0) {
                $jmlCukup2++;
            } else {
                $jmlKurang2++;
            }
            if (($item['sa'] - $item['validated']) > 10.0) {
                $jmlGap2++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka)
        if ($total2 === 0) {
            $summary_cluster2 = "Data kinerja Klaster 2 belum tersedia.";
        } else {
            if ($jmlKurang2 === 0) {
                $kondisi2 = "baik";
            } elseif ($jmlKurang2 <= ceil($total2 * 0.3)) {
                $kondisi2 = "cukup baik meskipun masih terdapat beberapa celah";
            } elseif ($jmlKurang2 < intdiv($total2, 2)) {
                $kondisi2 = "bervariasi dengan sejumlah pelayanan yang memerlukan perhatian";
            } else {
                $kondisi2 = "masih perlu peningkatan pada banyak kategori pelayanan";
            }

            if ($jmlGap2 === 0 && $jmlKurang2 === 0) {
                $pola2 = "Seluruh kategori pelayanan menunjukkan konsistensi yang baik antara penilaian mandiri dan hasil validasi.";
            } elseif ($jmlGap2 > 0 && $jmlKurang2 === 0) {
                $polaDom2 = $jmlGap2 >= intdiv($total2, 2) ? "Sebagian besar" : "Beberapa";
                $pola2 = "{$polaDom2} kategori pelayanan menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun capaian secara umum masih dalam batas yang baik.";
            } elseif ($jmlKurang2 > 0 && $jmlGap2 === 0) {
                $pola2 = "Sebagian besar kategori pelayanan sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat aspek pelayanan yang masih perlu ditingkatkan.";
            } else {
                $pola2 = "Terdapat variasi kinerja yang cukup signifikan antar pelayanan, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
            }

            $summary_cluster2 = "Kinerja Klaster 2 secara keseluruhan {$kondisi2}. {$pola2}";
        }

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($total2 === 0) {
            $insight_cluster2 = "Belum ada data untuk dianalisis.";
        } else {
            if ($jmlKurang2 === 0 && $jmlGap2 === 0) {
                $insight_cluster2 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Klaster 2. Pertahankan kualitas pelayanan dan pastikan konsistensi pencatatan tetap berjalan optimal.";
            } elseif ($jmlGap2 > 0 && $jmlKurang2 === 0) {
                $insight_cluster2 = "Adanya gap antara self assessment dan nilai validasi mengindikasikan perlunya kalibrasi dalam penilaian mandiri pelayanan. Penguatan mekanisme verifikasi data program harus diutamakan.";
            } elseif ($jmlKurang2 > 0 && $jmlGap2 === 0) {
                $insight_cluster2 = "Kategori pelayanan yang belum memenuhi target menunjukkan pencatatan yang konsisten, sehingga intervensi dapat diarahkan langsung pada peningkatan mutu pelayanan di lapangan.";
            } else {
                $insight_cluster2 = "Terdapat dua aspek yang memerlukan perhatian khusus: capaian pelayanan yang masih kurang di beberapa kategori serta adanya kesenjangan (gap) hasil validasi. Fokuskan pembinaan pada program prioritas dan kalibrasi penilaian.";
            }
        }



        //CLUSTER 3
        $spiderPerformanceCluster3 = in_array($type, [5, 6])
            ? $this->spiderPerformancePuskesmasTahunan($userId, $year, 3)
            : $this->spiderPerformancePuskesmas($assessment, 3);
        $categoryPerformanceCluster3 = Category::orderBy('orders', 'ASC')->where('cluster', 3)->get();
        $cluster3_values = $spiderPerformanceCluster3['performance_sa'];
        $cluster3_table = $spiderPerformanceCluster3['table'];

        //insight chart
        $max = -INF;
        $min = INF;

        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster2_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderPerformanceCluster3['performance_sa'] ?? [];
        $validated_values = $spiderPerformanceCluster3['performance_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($selisih > 5) {
            $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
        } else {
            $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
        }

        $summary_cluster3_chart = $kalimat_awal . " "
            . "Kategori tertinggi: {$maxCategory}. "
            . "Kategori terendah: {$minCategory}.";

        $spiderPerformanceCluster3['summary_chart'] = $summary_cluster3_chart;

        //HITUNG ANALITIK
        $avg_cluster3 = count($cluster3_values) ? array_sum($cluster3_values) / count($cluster3_values) : 0;
        $max_cluster3 = count($cluster3_values) ? max($cluster3_values) : 0;
        $min_cluster3 = count($cluster3_values) ? min($cluster3_values) : 0;

        //AMBIL INDIKATOR
        $low_indicators_cluster3 = [];
        $high_indicators_cluster3 = [];

        foreach ($spiderPerformanceCluster3['table'] as $item) {
            if ($item['sa'] < 60) {
                $low_indicators_cluster3[] = $item['name'];
            }

            if ($item['sa'] >= 90) {
                $high_indicators_cluster3[] = $item['name'];
            }
        }

        //hitung analitik — skema 25%: Baik ≥22.5, Cukup ≥20.0, Kurang <20.0
        $jmlBaik3   = 0;
        $jmlCukup3  = 0;
        $jmlKurang3 = 0;
        $jmlGap3    = 0;
        $total3     = count($cluster3_table);

        foreach ($cluster3_table as $item) {
            $conv = ($item['validated'] / 100) * 25;
            if ($conv >= 22.5) {
                $jmlBaik3++;
            } elseif ($conv >= 20.0) {
                $jmlCukup3++;
            } else {
                $jmlKurang3++;
            }
            if (($item['sa'] - $item['validated']) > 10.0) {
                $jmlGap3++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka)
        if ($total3 === 0) {
            $summary_cluster3 = "Data kinerja Klaster 3 belum tersedia.";
        } else {
            if ($jmlKurang3 === 0) {
                $kondisi3 = "baik";
            } elseif ($jmlKurang3 <= ceil($total3 * 0.3)) {
                $kondisi3 = "cukup baik meskipun masih terdapat beberapa celah";
            } elseif ($jmlKurang3 < intdiv($total3, 2)) {
                $kondisi3 = "bervariasi dengan sejumlah pelayanan yang memerlukan perhatian";
            } else {
                $kondisi3 = "masih perlu peningkatan pada banyak kategori pelayanan";
            }

            if ($jmlGap3 === 0 && $jmlKurang3 === 0) {
                $pola3 = "Seluruh kategori pelayanan menunjukkan konsistensi yang baik antara penilaian mandiri dan hasil validasi.";
            } elseif ($jmlGap3 > 0 && $jmlKurang3 === 0) {
                $polaDom3 = $jmlGap3 >= intdiv($total3, 2) ? "Sebagian besar" : "Beberapa";
                $pola3 = "{$polaDom3} kategori pelayanan menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun capaian secara umum masih dalam batas yang baik.";
            } elseif ($jmlKurang3 > 0 && $jmlGap3 === 0) {
                $pola3 = "Sebagian besar kategori pelayanan sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat aspek pelayanan yang masih perlu ditingkatkan.";
            } else {
                $pola3 = "Terdapat variasi kinerja yang cukup signifikan antar pelayanan, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
            }

            $summary_cluster3 = "Kinerja Klaster 3 secara keseluruhan {$kondisi3}. {$pola3}";
        }

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($total3 === 0) {
            $insight_cluster3 = "Belum ada data untuk dianalisis.";
        } else {
            if ($jmlKurang3 === 0 && $jmlGap3 === 0) {
                $insight_cluster3 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Klaster 3. Pertahankan kualitas pelayanan dan pastikan konsistensi pencatatan tetap berjalan optimal.";
            } elseif ($jmlGap3 > 0 && $jmlKurang3 === 0) {
                $insight_cluster3 = "Adanya gap antara self assessment dan nilai validasi mengindikasikan perlunya kalibrasi dalam penilaian mandiri pelayanan. Penguatan mekanisme verifikasi data program harus diutamakan.";
            } elseif ($jmlKurang3 > 0 && $jmlGap3 === 0) {
                $insight_cluster3 = "Kategori pelayanan yang belum memenuhi target menunjukkan pencatatan yang konsisten, sehingga intervensi dapat diarahkan langsung pada peningkatan mutu pelayanan di lapangan.";
            } else {
                $insight_cluster3 = "Terdapat dua aspek yang memerlukan perhatian khusus: capaian pelayanan yang masih kurang di beberapa kategori serta adanya kesenjangan (gap) hasil validasi. Fokuskan pembinaan pada program prioritas dan kalibrasi penilaian.";
            }
        }



        //CLUSTER 4
        $spiderPerformanceCluster4 = in_array($type, [5, 6])
            ? $this->spiderPerformancePuskesmasTahunan($userId, $year, 4)
            : $this->spiderPerformancePuskesmas($assessment, 4);
        $categoryPerformanceCluster4 = Category::orderBy('orders', 'ASC')->where('cluster', 4)->get();

        $cluster4_values = $spiderPerformanceCluster4['performance_sa'];
        $cluster4_table = $spiderPerformanceCluster4['table'];

        //insight chart
        $max = -INF;
        $min = INF;

        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster2_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderPerformanceCluster4['performance_sa'] ?? [];
        $validated_values = $spiderPerformanceCluster4['performance_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($selisih > 5) {
            $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
        } else {
            $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
        }

        $summary_cluster4_chart = $kalimat_awal . " "
            . "Kategori tertinggi: {$maxCategory}. "
            . "Kategori terendah: {$minCategory}.";

        $spiderPerformanceCluster4['summary_chart'] = $summary_cluster4_chart;

        // HITUNG ANALITIK
        $avg_cluster4 = count($cluster4_values) ? array_sum($cluster4_values) / count($cluster4_values) : 0;
        $max_cluster4 = count($cluster4_values) ? max($cluster4_values) : 0;
        $min_cluster4 = count($cluster4_values) ? min($cluster4_values) : 0;

        // AMBIL INDIKATOR
        $low_indicators_cluster4 = [];
        $high_indicators_cluster4 = [];

        foreach ($cluster4_table as $item) {
            if ($item['sa'] < 60) {
                $low_indicators_cluster4[] = $item['name'];
            }

            if ($item['sa'] >= 90) {
                $high_indicators_cluster4[] = $item['name'];
            }
        }

        //hitung analitik — skema 25%: Baik ≥22.5, Cukup ≥20.0, Kurang <20.0
        $jmlBaik4   = 0;
        $jmlCukup4  = 0;
        $jmlKurang4 = 0;
        $jmlGap4    = 0;
        $total4     = count($cluster4_table);

        foreach ($cluster4_table as $item) {
            $conv = ($item['validated'] / 100) * 25;
            if ($conv >= 22.5) {
                $jmlBaik4++;
            } elseif ($conv >= 20.0) {
                $jmlCukup4++;
            } else {
                $jmlKurang4++;
            }
            if (($item['sa'] - $item['validated']) > 10.0) {
                $jmlGap4++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka)
        if ($total4 === 0) {
            $summary_cluster4 = "Data kinerja Klaster 4 belum tersedia.";
        } else {
            if ($jmlKurang4 === 0) {
                $kondisi4 = "baik";
            } elseif ($jmlKurang4 <= ceil($total4 * 0.3)) {
                $kondisi4 = "cukup baik meskipun masih terdapat beberapa celah";
            } elseif ($jmlKurang4 < intdiv($total4, 2)) {
                $kondisi4 = "bervariasi dengan sejumlah pelayanan yang memerlukan perhatian";
            } else {
                $kondisi4 = "masih perlu peningkatan pada banyak kategori pelayanan";
            }

            if ($jmlGap4 === 0 && $jmlKurang4 === 0) {
                $pola4 = "Seluruh kategori pelayanan menunjukkan konsistensi yang baik antara penilaian mandiri dan hasil validasi.";
            } elseif ($jmlGap4 > 0 && $jmlKurang4 === 0) {
                $polaDom4 = $jmlGap4 >= intdiv($total4, 2) ? "Sebagian besar" : "Beberapa";
                $pola4 = "{$polaDom4} kategori pelayanan menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun capaian secara umum masih dalam batas yang baik.";
            } elseif ($jmlKurang4 > 0 && $jmlGap4 === 0) {
                $pola4 = "Sebagian besar kategori pelayanan sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat aspek pelayanan yang masih perlu ditingkatkan.";
            } else {
                $pola4 = "Terdapat variasi kinerja yang cukup signifikan antar pelayanan, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
            }

            $summary_cluster4 = "Kinerja Klaster 4 secara keseluruhan {$kondisi4}. {$pola4}";
        }

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($total4 === 0) {
            $insight_cluster4 = "Belum ada data untuk dianalisis.";
        } else {
            if ($jmlKurang4 === 0 && $jmlGap4 === 0) {
                $insight_cluster4 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Klaster 4. Pertahankan kualitas pelayanan dan pastikan konsistensi pencatatan tetap berjalan optimal.";
            } elseif ($jmlGap4 > 0 && $jmlKurang4 === 0) {
                $insight_cluster4 = "Adanya gap antara self assessment dan nilai validasi mengindikasikan perlunya kalibrasi dalam penilaian mandiri pelayanan. Penguatan mekanisme verifikasi data program harus diutamakan.";
            } elseif ($jmlKurang4 > 0 && $jmlGap4 === 0) {
                $insight_cluster4 = "Kategori pelayanan yang belum memenuhi target menunjukkan pencatatan yang konsisten, sehingga intervensi dapat diarahkan langsung pada peningkatan mutu pelayanan di lapangan.";
            } else {
                $insight_cluster4 = "Terdapat dua aspek yang memerlukan perhatian khusus: capaian pelayanan yang masih kurang di beberapa kategori serta adanya kesenjangan (gap) hasil validasi. Fokuskan pembinaan pada program prioritas dan kalibrasi penilaian.";
            }
        }



        //CLUSTER 5
        $spiderPerformanceCluster5 = in_array($type, [5, 6])
            ? $this->spiderPerformancePuskesmasTahunan($userId, $year, 5)
            : $this->spiderPerformancePuskesmas($assessment, 5);
        $categoryPerformanceCluster5 = Category::orderBy('orders', 'ASC')->where('cluster', 5)->get();
        $cluster5_values = $spiderPerformanceCluster5['performance_sa'];
        $cluster5_table = $spiderPerformanceCluster5['table'];

        //insight chart
        $max = -INF;
        $min = INF;

        $maxCategory = '-';
        $minCategory = '-';

        foreach ($cluster2_table as $row) {
            if ($row['validated'] > $max) {
                $max = $row['validated'];
                $maxCategory = $row['name'];
            }

            if ($row['validated'] < $min) {
                $min = $row['validated'];
                $minCategory = $row['name'];
            }
        }

        $sa_values = $spiderPerformanceCluster5['performance_sa'] ?? [];
        $validated_values = $spiderPerformanceCluster5['performance_validated'] ?? [];

        $total_sa = count($sa_values) ? array_sum($sa_values) : 0;
        $total_validated = count($validated_values) ? array_sum($validated_values) : 0;

        $selisih = abs($total_sa - $total_validated);

        if ($selisih > 5) {
            $kalimat_awal = "Terdapat perbedaan antara hasil self assessment dan hasil tervalidasi.";
        } else {
            $kalimat_awal = "Capaian kinerja relatif stabil dengan kesesuaian antara self assessment dan tervalidasi.";
        }

        $summary_cluster5_chart = $kalimat_awal . " "
            . "Kategori tertinggi: {$maxCategory}. "
            . "Kategori terendah: {$minCategory}.";

        $spiderPerformanceCluster5['summary_chart'] = $summary_cluster5_chart;

        //hitung analitik
        $avg_cluster5 = count($cluster5_values) ? array_sum($cluster5_values) / count($cluster5_values) : 0;
        $max_cluster5 = count($cluster5_values) ? max($cluster5_values) : 0;
        $min_cluster5 = count($cluster5_values) ? min($cluster5_values) : 0;

        $gap_cluster5 = $max_cluster5 - $min_cluster5;

        //AMBIL INDIKATOR
        $low_indicators_cluster5 = [];
        $high_indicators_cluster5 = [];

        foreach ($cluster5_table as $item) {
            if ($item['sa'] < 80) {
                $low_indicators_cluster5[] = $item['name'];
            }

            if ($item['sa'] >= 95) {
                $high_indicators_cluster5[] = $item['name'];
            }
        }

        //hitung analitik — skema 25%: Baik ≥22.5, Cukup ≥20.0, Kurang <20.0
        $jmlBaik5   = 0;
        $jmlCukup5  = 0;
        $jmlKurang5 = 0;
        $jmlGap5    = 0;
        $total5     = count($cluster5_table);

        foreach ($cluster5_table as $item) {
            $conv = ($item['validated'] / 100) * 25;
            if ($conv >= 22.5) {
                $jmlBaik5++;
            } elseif ($conv >= 20.0) {
                $jmlCukup5++;
            } else {
                $jmlKurang5++;
            }
            if (($item['sa'] - $item['validated']) > 10.0) {
                $jmlGap5++;
            }
        }

        // RINGKASAN — kondisi keseluruhan + pola dominan (tanpa menyebut angka)
        if ($total5 === 0) {
            $summary_cluster5 = "Data kinerja lintas klaster belum tersedia.";
        } else {
            if ($jmlKurang5 === 0) {
                $kondisi5 = "baik";
            } elseif ($jmlKurang5 <= ceil($total5 * 0.3)) {
                $kondisi5 = "cukup baik meskipun masih terdapat beberapa celah";
            } elseif ($jmlKurang5 < intdiv($total5, 2)) {
                $kondisi5 = "bervariasi dengan sejumlah pelayanan yang memerlukan perhatian";
            } else {
                $kondisi5 = "masih perlu peningkatan pada banyak kategori pelayanan";
            }

            if ($jmlGap5 === 0 && $jmlKurang5 === 0) {
                $pola5 = "Seluruh kategori pelayanan menunjukkan konsistensi yang baik antara penilaian mandiri dan hasil validasi.";
            } elseif ($jmlGap5 > 0 && $jmlKurang5 === 0) {
                $polaDom5 = $jmlGap5 >= intdiv($total5, 2) ? "Sebagian besar" : "Beberapa";
                $pola5 = "{$polaDom5} kategori pelayanan menunjukkan adanya gap antara penilaian mandiri dan hasil validasi, meskipun capaian secara umum masih dalam batas yang baik.";
            } elseif ($jmlKurang5 > 0 && $jmlGap5 === 0) {
                $pola5 = "Sebagian besar kategori pelayanan sudah memenuhi standar dengan penilaian yang konsisten, namun terdapat aspek pelayanan yang masih perlu ditingkatkan.";
            } else {
                $pola5 = "Terdapat variasi kinerja yang cukup signifikan antar pelayanan, baik dari sisi capaian maupun konsistensi penilaian mandiri.";
            }

            $summary_cluster5 = "Kinerja lintas klaster secara keseluruhan {$kondisi5}. {$pola5}";
        }

        // INSIGHT — temuan/kendala + arah tindak lanjut (tanpa angka, tidak mengulang ringkasan)
        if ($total5 === 0) {
            $insight_cluster5 = "Belum ada data untuk dianalisis.";
        } else {
            if ($jmlKurang5 === 0 && $jmlGap5 === 0) {
                $insight_cluster5 = "Tidak ditemukan kendala atau kesenjangan signifikan pada Lintas Klaster. Pertahankan kualitas pelayanan dan pastikan konsistensi pencatatan tetap berjalan optimal.";
            } elseif ($jmlGap5 > 0 && $jmlKurang5 === 0) {
                $insight_cluster5 = "Adanya gap antara self assessment dan nilai validasi mengindikasikan perlunya kalibrasi dalam penilaian mandiri pelayanan. Penguatan mekanisme verifikasi data program harus diutamakan.";
            } elseif ($jmlKurang5 > 0 && $jmlGap5 === 0) {
                $insight_cluster5 = "Kategori pelayanan yang belum memenuhi target menunjukkan pencatatan yang konsisten, sehingga intervensi dapat diarahkan langsung pada peningkatan mutu pelayanan di lapangan.";
            } else {
                $insight_cluster5 = "Terdapat dua aspek yang memerlukan perhatian khusus: capaian pelayanan yang masih kurang di beberapa kategori serta adanya kesenjangan (gap) hasil validasi. Fokuskan pembinaan pada program prioritas dan kalibrasi penilaian.";
            }
        }



        $data = null;
        $data2 = null;
        if ($type == 5) {
            $assessmentsQ14 = Assessment::with('performance', 'management')
                ->where('user_id', $userId)
                ->where('year', $year)
                ->whereIn('type', [1, 2, 3, 4])
                ->get();
            $perfSaIds = $assessmentsQ14->pluck('performance.id')->filter()->toArray();
            $mgmSaIds  = $assessmentsQ14->pluck('management.id')->filter()->toArray();

            $allPerfs = Performance::whereIn('sa_id', $perfSaIds)->get()->groupBy('i_id');
            $allMgms  = Management::whereIn('sa_id', $mgmSaIds)->get()->groupBy('i_id');

            $data = Indicator::orderBy('orders', 'asc')->get()->map(function ($item) use ($allPerfs) {
                $perfs = $allPerfs->get($item->id, collect());
                if ($perfs->isNotEmpty()) {
                    $first = $perfs->first();
                    if ($item->is_cumulative_numerator == 1) {
                        // Untuk kumulatif: ambil nilai TW terakhir yang tersedia
                        $latestPerf = $perfs->sortByDesc('id')->first();
                        $avgResult = $latestPerf ? (float)$latestPerf->result : 0;
                    } else {
                        // Untuk non-kumulatif: rata-rata dari TW yang tersedia (bukan selalu /4)
                        $twCount = $perfs->count();
                        $avgResult = $twCount > 0 ? round($perfs->sum('result') / $twCount, 2) : 0;
                    }
                    $status = $perfs->where('status', 2)->count() > 0 ? 2 : $first->status;
                    $item->setRelation('performance', (object) [
                        'result' => $avgResult,
                        'status' => $status,
                        'is_nonactive' => $first->is_nonactive ?? 0,
                        'note' => $first->note ?? ''
                    ]);
                } else {
                    $item->setRelation('performance', null);
                }
                return $item;
            });

            $data2 = IndicatorManagement::orderBy('orders', 'asc')->get()->map(function ($item) use ($allMgms) {
                $mgms = $allMgms->get($item->id, collect());
                if ($mgms->isNotEmpty()) {
                    $first = $mgms->first();
                    // Rata-rata dari TW yang tersedia (bukan selalu /4)
                    $twCount = $mgms->count();
                    $avgValue = $twCount > 0 ? round($mgms->sum('value') / $twCount, 2) : 0;
                    $status = $mgms->where('status', 2)->count() > 0 ? 2 : $first->status;
                    $item->setRelation('management', (object) [
                        'value' => $avgValue,
                        'status' => $status,
                        'is_nonactive' => $first->is_nonactive ?? 0,
                        'note' => $first->note ?? ''
                    ]);
                } else {
                    $item->setRelation('management', null);
                }
                return $item;
            });
        } elseif ($assessment && isset($assessment->performance) && isset($assessment->management)) {
            $id = $assessment->performance->id;
            $data = Indicator::with([
                'category',
                'subCategory',
                'performance' => function ($query) use ($id) {
                    $query->where('sa_id', $id);
                }
            ])->orderBy('orders', 'asc')->get();
            $id = $assessment->management->id;
            $data2 = IndicatorManagement::with([
                'category',
                'subCategory',
                'management' => function ($query) use ($id) {
                    $query->where('sa_id', $id);
                }
            ])->orderBy('orders', 'asc')->get();
        }

        $scorecard = [
            'total' => Indicator::count() + IndicatorManagement::count(),
            'validated' => 0,
            'revised' => 0,
            'unvalidated' => 0
        ];
        if ($type == 5 || $type == 6) {
            // Untuk Tahunan: hitung dari loop $data yang sudah menggabungkan TW1-TW4
            // Jika salah satu TW sudah validated (status=2), indikator dihitung sebagai validated
            $perf_validated = 0;
            $mgm_validated = 0;
            $perf_revised = 0;
            $mgm_revised = 0;
            if ($data) {
                foreach ($data as $ind) {
                    if ($ind->performance) {
                        if ($ind->performance->status == 2) {
                            $perf_validated++;
                        } elseif ($ind->performance->status == 3) {
                            $perf_revised++;
                        }
                    }
                }
            }
            if ($data2) {
                foreach ($data2 as $ind) {
                    if ($ind->management) {
                        if ($ind->management->status == 2) {
                            $mgm_validated++;
                        } elseif ($ind->management->status == 3) {
                            $mgm_revised++;
                        }
                    }
                }
            }
            // Terapkan batas max agar tidak melebihi total
            $scorecard['validated'] = min($scorecard['total'], $perf_validated + $mgm_validated);
            $scorecard['revised'] = $perf_revised + $mgm_revised;
        } elseif ($assessment && isset($assessment->performance) && isset($assessment->management)) {
            // Untuk TW biasa: hitung langsung dari database dengan distinct i_id
            $perf_validated = 0;
            $mgm_validated = 0;
            $perf_revised = 0;
            $mgm_revised = 0;
            if ($assessment->performance && $assessment->performance->id) {
                $perf_validated = Performance::where('sa_id', $assessment->performance->id)
                    ->where('status', 2)
                    ->distinct('i_id')
                    ->count('i_id');
                $perf_revised = Performance::where('sa_id', $assessment->performance->id)
                    ->where('status', 3)
                    ->distinct('i_id')
                    ->count('i_id');
            }
            if ($assessment->management && $assessment->management->id) {
                $mgm_validated = Management::where('sa_id', $assessment->management->id)
                    ->where('status', 2)
                    ->distinct('i_id')
                    ->count('i_id');
                $mgm_revised = Management::where('sa_id', $assessment->management->id)
                    ->where('status', 3)
                    ->distinct('i_id')
                    ->count('i_id');
            }
            // Terapkan batas max agar tidak melebihi total
            $scorecard['validated'] = min($scorecard['total'], $perf_validated + $mgm_validated);
            $scorecard['revised'] = $perf_revised + $mgm_revised;
        }
        $scorecard['unvalidated'] = max(0, $scorecard['total'] - $scorecard['validated'] - $scorecard['revised']);

        // === TREND DATA (TW1-TW4) ===
        $totalIndicators = $scorecard['total'];
        $trendData = [
            'labels'     => ['TW 1', 'TW 2', 'TW 3', 'TW 4'],
            'validated'  => [],
            'has_data'   => [],
        ];
        for ($tw = 1; $tw <= 4; $tw++) {
            $twAssessment = Assessment::with('performance', 'management')
                ->where('user_id', $userId)
                ->where('year', $year)
                ->where('type', $tw)
                ->first();
            $twValidated = 0;
            $hasData = false;
            if ($twAssessment) {
                $hasData = true;
                if ($twAssessment->performance) {
                    $twValidated += Performance::where('sa_id', $twAssessment->performance->id)
                        ->where('status', 2)
                        ->distinct('i_id')
                        ->count('i_id');
                }
                if ($twAssessment->management) {
                    $twValidated += Management::where('sa_id', $twAssessment->management->id)
                        ->where('status', 2)
                        ->distinct('i_id')
                        ->count('i_id');
                }
            }
            $trendData['validated'][] = $totalIndicators > 0 ? min(100, round(($twValidated / $totalIndicators) * 100, 1)) : 0;
            $trendData['has_data'][]  = $hasData;
        }

        $title = $this->title;

        // ====================================================
        // NILAI AKHIR PUSKESMAS — ambil dari SubAssessment
        // (sumber data SAMA dengan yang dipakai tabel di
        //  dashboard Kab/Kota agar angka konsisten)
        // ====================================================
        $nilaiAkhirPuskesmas = $this->calculateNilaiAkhirPuskesmasFromSubAssessment(
            $userId, $year, $type
        );

        // Indikator yang harus direvisi (status=3 / ditolak Dinkes)
        $revisedIndicatorsPuskesmas = $this->getRevisedIndicatorsPuskesmas($userId, $year, $type);

        return view(
            'admin.dinkes.dashboard.dashboard',
            compact(
                'title',
                'year',
                'type',
                'spiderManagement',
                'admin',
                'assessment',
                'scorecard',
                'trendData',
                'data',
                'categoryManagement',
                'data2',
                'listAdmin'
                ,
                'spiderPerformanceCluster2',
                'categoryPerformanceCluster2'
                ,
                'spiderPerformanceCluster3',
                'categoryPerformanceCluster3'
                ,
                'spiderPerformanceCluster4',
                'categoryPerformanceCluster4'
                ,
                'spiderPerformanceCluster5',
                'categoryPerformanceCluster5'
                , // summary, insight
                'summary_cluster1',
                'insight_cluster1',
                'summary_cluster2',
                'insight_cluster2'
                ,
                'summary_cluster3'
                ,
                'insight_cluster3'
                ,
                'summary_cluster4',
                'insight_cluster4'
                ,
                'summary_cluster5',
                'insight_cluster5',
                'nilaiAkhirPuskesmas',
                'revisedIndicatorsPuskesmas'
            )
        );
    }

    public function exportDashboardPuskesmas(Request $request)
    {
        [$listAdmin, $userId, $admin] = $this->resolveDashboardPuskesmasContext($request);
        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;

        if ($type == 5 || $type == 6) {
            $assessment = (object) [
                'id' => '-',
                'type' => $type,
                'year' => $year,
                'user_id' => $userId,
                'performance' => (object) ['id' => 0],
                'management' => (object) ['id' => 0]
            ];
            $spiderManagement = $this->spiderManagementPuskesmasTahunan($userId, $year);
            $spiderPerformanceCluster2 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 2);
            $spiderPerformanceCluster3 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 3);
            $spiderPerformanceCluster4 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 4);
            $spiderPerformanceCluster5 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 5);

            $filename = 'Dashboard_' . ($admin ? $admin->name : 'Puskesmas') . '_Tahunan_' . $year . '.xlsx';
        } else {
            $assessment = Assessment::where('user_id', $userId)
                ->where('year', $year)
                ->where('type', $type)
                ->where('deleted_at', null)
                ->first();

            $spiderManagement = $this->spiderManagementPuskesmas($assessment);
            $spiderPerformanceCluster2 = $this->spiderPerformancePuskesmas($assessment, 2);
            $spiderPerformanceCluster3 = $this->spiderPerformancePuskesmas($assessment, 3);
            $spiderPerformanceCluster4 = $this->spiderPerformancePuskesmas($assessment, 4);
            $spiderPerformanceCluster5 = $this->spiderPerformancePuskesmas($assessment, 5);

            $filename = 'Dashboard_' . ($admin ? $admin->name : 'Puskesmas') . '_TW' . $type . '_' . $year . '.xlsx';
        }

        $nilaiAkhirPuskesmas = $this->calculateNilaiAkhirPuskesmasFromSubAssessment(
            $userId, $year, $type
        );

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DashboardPuskesmasExport(
                $admin,
                $year,
                $type,
                $spiderManagement,
                $spiderPerformanceCluster2,
                $spiderPerformanceCluster3,
                $spiderPerformanceCluster4,
                $spiderPerformanceCluster5,
                $nilaiAkhirPuskesmas
            ),
            $filename
        );
    }

    public function exportDashboardDinkes(Request $request)
    {
        if (Auth::user()->hasPermissionTo('assessment-admin')) {
            $regionId = isset($request->region) ? $request->region : 1;
        } else {
            $regionId = Auth::user()->region_id;
        }
        $region = Region::where('id', $regionId)->first();
        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;

        if ($type == 5 || $type == 6) {
            $performancePerRegionRaw = PerformancePerRegion::with('indicator')
                ->where('year', $year)->whereIn('type', [1, 2, 3, 4])
                ->where('region_id', $regionId)->get();
            $managementPerRegionRaw = ManagementPerRegion::with('indicator')
                ->where('year', $year)->whereIn('type', [1, 2, 3, 4])
                ->where('region_id', $regionId)->get();

            $performancePerRegion = $performancePerRegionRaw->groupBy('i_id')->map(function ($items) {
                $first = $items->first();
                $indicator = $first->indicator;
                if ($indicator && $indicator->is_cumulative_numerator == 1) {
                    // Kumulatif: ambil nilai TW terakhir
                    $latest = $items->sortByDesc('type')->first();
                    $first->result_sa_all = $latest->result_sa_all;
                    $first->result_validated_all = $latest->result_validated_all;
                } else {
                    // Non-kumulatif: rata-rata dari TW yang tersedia
                    $twCount = $items->count();
                    $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                    $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                }
                return $first;
            })->values();
            $managementPerRegion = $managementPerRegionRaw->groupBy('i_id')->map(function ($items) {
                $first = $items->first();
                // Non-kumulatif: rata-rata dari TW yang tersedia
                $twCount = $items->count();
                $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                return $first;
            })->values();
        } else {
            $performancePerRegion = PerformancePerRegion::with('indicator')
                ->where('year', $year)->where('type', $type)
                ->where('region_id', $regionId)->get();
            $managementPerRegion = ManagementPerRegion::with('indicator')
                ->where('year', $year)->where('type', $type)
                ->where('region_id', $regionId)->get();
        }

        $pieType = in_array($type, [5, 6]) ? 4 : $type;
        $statusFilled = $this->pieStatusFilledPerRegion($regionId, $year, $type);
        $nilaiAkhirKabKota = $this->calculateNilaiAkhirKabKota($statusFilled['table']);
        $spiderManagement = $this->spiderManagementDinkes($managementPerRegion);
        $spiderPerformanceCluster2 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 2);
        $spiderPerformanceCluster3 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 3);
        $spiderPerformanceCluster4 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 4);
        $spiderPerformanceCluster5 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 5);

        $regionName = $region ? $region->name : 'Kab-Kota';
        $periode = in_array($type, [5, 6]) ? ($type == 6 ? 'Tahunan_TW4' : 'Tahunan') : 'TW' . $type;
        $filename = 'Dashboard_Dinkes_' . $regionName . '_' . $periode . '_' . $year . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DashboardDinkesExport(
                $region,
                $year,
                $type,
                $statusFilled,
                $spiderManagement,
                $spiderPerformanceCluster2,
                $spiderPerformanceCluster3,
                $spiderPerformanceCluster4,
                $spiderPerformanceCluster5,
                $nilaiAkhirKabKota
            ),
            $filename
        );
    }

    public function exportDashboardProv(Request $request)
    {
        try {
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', '-1');

            $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
            $type = isset($request->type_filter) ? $request->type_filter : $this->type;
            $listRegion = Region::all();

            $performanceAll = $this->performanceIndicatorAll($listRegion, $year, $type);
            $managementAll = $this->managementIndicatorAll($listRegion, $year, $type);
            $spiderPerformance = $this->performanceAll($listRegion, $year, $type);
            $spiderManagement = $this->managementAll($listRegion, $year, $type);
            $statusFilled = $this->pieStatusFilledAll($listRegion, $year, $type);

            $periode = in_array($type, [5, 6]) ? ($type == 6 ? 'Tahunan_TW4' : 'Tahunan') : 'TW' . $type;
            $filename = 'Dashboard_Provinsi_Jawa_Barat_' . $periode . '_' . $year . '.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\DashboardProvExport(
                    $year,
                    $type,
                    $statusFilled,
                    $spiderPerformance,
                    $spiderManagement,
                    $performanceAll,
                    $managementAll
                ),
                $filename
            );
        } catch (\Throwable $e) {
            \Log::error('[exportDashboardProv] ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            alert()->error('Gagal mengekspor data Dashboard Provinsi. Silakan coba lagi.', 'Opps!');
            return redirect()->back();
        }
    }

    public function exportDashboardConsolidated(Request $request)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '-1');

        $year = isset($request->year_filter) ? $request->year_filter : $this->getActiveYear();
        $type = isset($request->type_filter) ? $request->type_filter : $this->type;

        $scope = $request->input('scope');
        if (! in_array($scope, ['prov', 'dinkes', 'puskesmas'], true)) {
            if (Auth::user()->hasPermissionTo('assessment-admin')) {
                $scope = $request->filled('puskesmas') ? 'puskesmas' : ($request->filled('region') ? 'dinkes' : 'prov');
            } elseif (Auth::user()->hasPermissionTo('assessment-kabupaten')) {
                $scope = $request->filled('puskesmas') ? 'puskesmas' : 'dinkes';
            } else {
                $scope = 'puskesmas';
            }
        }

        $periode = in_array($type, [5, 6]) ? ($type == 6 ? 'Tahunan_TW4' : 'Tahunan') : 'TW' . $type;

        $admin = null;
        $regionName = 'Jawa Barat';
        $scorecardProv = [];
        $nilaiAkhirProv = [];
        $provRegionSummary = [];
        $scorecardDinkes = [];
        $totalPuskesmasRegion = 0;
        $nilaiAkhirKabKota = [];
        $statusFilled = ['table' => []];
        $scorecardPuskesmas = [];
        $nilaiAkhirPuskesmas = [];
        $spiderManagement = ['table' => []];
        $spiderPerformance = ['table' => []];
        $spiderPerformanceCluster2 = ['table' => []];
        $spiderPerformanceCluster3 = ['table' => []];
        $spiderPerformanceCluster4 = ['table' => []];
        $spiderPerformanceCluster5 = ['table' => []];
        $trendCharts = [];
        $spiderCharts = [];
        $indicatorLists = [];

        if ($scope === 'prov') {
            $listRegion = Region::all();
            $spiderPerformance = $this->performanceAll($listRegion, $year, $type);
            $spiderManagement = $this->managementAll($listRegion, $year, $type);

            $totalPuskAll = 0;
            $puskValAll = 0;
            $regionFilledCount = 0;
            $sumMgmtVal = 0; $cntMgmtVal = 0;
            $sumPerfVal = 0; $cntPerfVal = 0;
            $sumMgmtSa = 0;  $cntMgmtSa = 0;
            $sumPerfSa = 0;  $cntPerfSa = 0;

            foreach ($listRegion as $reg) {
                $st = $this->pieStatusFilledPerRegion($reg->id, $year, $type);
                $nak = $this->calculateNilaiAkhirKabKota($st['table'] ?? []);
                $regPuskCount = count($st['table'] ?? []);
                $totalPuskAll += $regPuskCount;
                $puskValAll += (int) ($nak['pusk_validated_count'] ?? 0);
                if (($nak['management_validated'] ?? 0) > 0 || ($nak['performance_validated'] ?? 0) > 0 || ($nak['management_sa'] ?? 0) > 0 || ($nak['performance_sa'] ?? 0) > 0) {
                    $regionFilledCount++;
                }
                if (($nak['management_validated'] ?? 0) > 0) { $sumMgmtVal += $nak['management_validated']; $cntMgmtVal++; }
                if (($nak['performance_validated'] ?? 0) > 0) { $sumPerfVal += $nak['performance_validated']; $cntPerfVal++; }
                if (($nak['management_sa'] ?? 0) > 0) { $sumMgmtSa += $nak['management_sa']; $cntMgmtSa++; }
                if (($nak['performance_sa'] ?? 0) > 0) { $sumPerfSa += $nak['performance_sa']; $cntPerfSa++; }

                $provRegionSummary[] = [
                    'region_name' => $reg->name,
                    'total_puskesmas' => $regPuskCount,
                    'perf_sa' => $nak['performance_sa'] ?? 0,
                    'mgmt_sa' => $nak['management_sa'] ?? 0,
                    'perf_val' => $nak['performance_validated'] ?? 0,
                    'mgmt_val' => $nak['management_validated'] ?? 0,
                ];
            }

            $avgMgmtVal = $cntMgmtVal > 0 ? round($sumMgmtVal / $cntMgmtVal, 2) : 0;
            $avgPerfVal = $cntPerfVal > 0 ? round($sumPerfVal / $cntPerfVal, 2) : 0;
            $avgMgmtSa = $cntMgmtSa > 0 ? round($sumMgmtSa / $cntMgmtSa, 2) : 0;
            $avgPerfSa = $cntPerfSa > 0 ? round($sumPerfSa / $cntPerfSa, 2) : 0;

            $mScore = $avgMgmtVal >= 8.5 ? 3 : ($avgMgmtVal >= 5.5 ? 2 : ($avgMgmtVal > 0 ? 1 : 0));
            $mStatus = $mScore === 3 ? 'Baik' : ($mScore === 2 ? 'Cukup' : ($mScore === 1 ? 'Kurang' : 'Belum Ada Data'));
            $pScore = $avgPerfVal >= 90 ? 3 : ($avgPerfVal >= 80 ? 2 : ($avgPerfVal > 0 ? 1 : 0));
            $pStatus = $pScore === 3 ? 'Baik' : ($pScore === 2 ? 'Cukup' : ($pScore === 1 ? 'Kurang' : 'Belum Ada Data'));
            $kelText = ($mScore === 0 || $pScore === 0)
                ? 'Belum Selesai'
                : (min($mScore, $pScore) === 3 ? 'Kelompok 1 (Baik)' : (min($mScore, $pScore) === 2 ? 'Kelompok 2 (Cukup)' : 'Kelompok 3 (Kurang)'));

            $scorecardProv = [
                'total_region' => $listRegion->count(),
                'region_filled' => $regionFilledCount,
                'total_puskesmas' => $totalPuskAll,
                'puskesmas_validated' => $puskValAll,
            ];
            $nilaiAkhirProv = [
                'management_validated' => $avgMgmtVal,
                'management_sa' => $avgMgmtSa,
                'management_status' => $mStatus,
                'performance_validated' => $avgPerfVal,
                'performance_sa' => $avgPerfSa,
                'performance_status' => $pStatus,
                'kelompok_text' => $kelText,
            ];
            $filename = 'Laporan_Dashboard_Provinsi_Jawa_Barat_' . $periode . '_' . $year . '.pdf';

            // Diagram Chart Tren Provinsi (TW 1 - TW 4)
            $twLabels = ['TW 1', 'TW 2', 'TW 3', 'TW 4'];
            $mgmtTrendVal = []; $mgmtTrendSa = [];
            $perfTrendVal = []; $perfTrendSa = [];
            foreach ([1, 2, 3, 4] as $tw) {
                $twPuskPerf = \App\Dinkes\SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')
                    ->whereHas('assessment', fn($q) => $q->where('year', $year)->where('type', $tw)->whereNull('deleted_at'))
                    ->selectRaw('AVG(CASE WHEN sub_total_result > 0 THEN sub_total_result END) as avg_val, AVG(CASE WHEN sub_total_sa > 0 THEN sub_total_sa END) as avg_sa')
                    ->first();
                $twPuskMgmt = \App\Dinkes\SubAssessment::where('name', 'MANAGEMENT')
                    ->whereHas('assessment', fn($q) => $q->where('year', $year)->where('type', $tw)->whereNull('deleted_at'))
                    ->selectRaw('AVG(CASE WHEN sub_total_result > 0 THEN sub_total_result END) as avg_val, AVG(CASE WHEN sub_total_sa > 0 THEN sub_total_sa END) as avg_sa')
                    ->first();
                $mgmtTrendVal[] = round((float) ($twPuskMgmt->avg_val ?? 0), 2);
                $mgmtTrendSa[]  = round((float) ($twPuskMgmt->avg_sa ?? 0), 2);
                $perfTrendVal[] = round((float) ($twPuskPerf->avg_val ?? 0), 2);
                $perfTrendSa[]  = round((float) ($twPuskPerf->avg_sa ?? 0), 2);
            }
            $trendCharts['mgmt'] = \App\Support\DashboardPdfChartHelper::trendLineChartDataUri(
                $twLabels,
                [
                    ['name' => 'Self Assessment (SA)', 'color' => '#0284c7', 'data' => $mgmtTrendSa],
                    ['name' => 'Tervalidasi', 'color' => '#059669', 'data' => $mgmtTrendVal],
                ],
                10.0,
                '',
                'Tren Manajemen Provinsi Jawa Barat (TW 1 - TW 4 ' . $year . ')'
            );
            $trendCharts['perf'] = \App\Support\DashboardPdfChartHelper::trendLineChartDataUri(
                $twLabels,
                [
                    ['name' => 'Self Assessment (SA)', 'color' => '#0284c7', 'data' => $perfTrendSa],
                    ['name' => 'Tervalidasi', 'color' => '#059669', 'data' => $perfTrendVal],
                ],
                100.0,
                '%',
                'Tren Cakupan Kegiatan Provinsi Jawa Barat (TW 1 - TW 4 ' . $year . ')'
            );

            // Diagram Spider Provinsi
            if (!empty($spiderManagement['table'])) {
                $spiderCharts['mgmt'] = \App\Support\DashboardPdfChartHelper::spiderChartDataUri(
                    array_column($spiderManagement['table'], 'name'),
                    array_column($spiderManagement['table'], 'sa'),
                    array_column($spiderManagement['table'], 'validated'),
                    10.0,
                    '',
                    'Diagram Spider Klaster 1 - Manajemen Provinsi'
                );
            }
            if (!empty($spiderPerformance['table'])) {
                $spiderCharts['perf'] = \App\Support\DashboardPdfChartHelper::spiderChartDataUri(
                    array_column($spiderPerformance['table'], 'name'),
                    array_column($spiderPerformance['table'], 'sa'),
                    array_column($spiderPerformance['table'], 'validated'),
                    100.0,
                    '%',
                    'Diagram Spider Cakupan Kegiatan Provinsi'
                );
            }

            // Daftar Indikator Provinsi (ringkasan rata-rata per indikator)
            $mgmtAllInd = $this->managementIndicatorAll($listRegion, $year, $type);
            $perfAllInd = $this->performanceIndicatorAll($listRegion, $year, $type);
            $indicatorLists['mgmt'] = collect($mgmtAllInd['table'] ?? [])->map(fn($r) => [
                'name' => $r['name'] ?? '-',
                'target' => '-',
                'sa' => round((float) ($r['sa'] ?? 0), 2),
                'validated' => round((float) ($r['validated'] ?? 0), 2),
                'unit' => '',
            ])->values()->all();
            $indicatorLists['perf'] = collect($perfAllInd['table'] ?? [])->map(fn($r) => [
                'name' => $r['name'] ?? '-',
                'target' => isset($r['target']) ? $r['target'] . '%' : '-',
                'sa' => round((float) ($r['sa'] ?? 0), 2),
                'validated' => round((float) ($r['validated'] ?? 0), 2),
                'unit' => '%',
            ])->values()->all();
        } elseif ($scope === 'dinkes') {
            $regionId = Auth::user()->hasPermissionTo('assessment-admin')
                ? ($request->filled('region') ? (int) $request->region : 1)
                : Auth::user()->region_id;
            $region = Region::where('id', $regionId)->first();
            $regionName = $region ? $region->name : 'Kabupaten/Kota';

            if ($type == 5 || $type == 6) {
                $performancePerRegionRaw = PerformancePerRegion::with('indicator')
                    ->where('year', $year)->whereIn('type', [1, 2, 3, 4])
                    ->where('region_id', $regionId)->get();
                $managementPerRegionRaw = ManagementPerRegion::with('indicator')
                    ->where('year', $year)->whereIn('type', [1, 2, 3, 4])
                    ->where('region_id', $regionId)->get();

                $performancePerRegion = $performancePerRegionRaw->groupBy('i_id')->map(function ($items) {
                    $first = $items->first();
                    $indicator = $first->indicator;
                    if ($indicator && $indicator->is_cumulative_numerator == 1) {
                        $latest = $items->sortByDesc('type')->first();
                        $first->result_sa_all = $latest->result_sa_all;
                        $first->result_validated_all = $latest->result_validated_all;
                    } else {
                        $twCount = $items->count();
                        $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                        $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                    }
                    return $first;
                })->values();
                $managementPerRegion = $managementPerRegionRaw->groupBy('i_id')->map(function ($items) {
                    $first = $items->first();
                    $twCount = $items->count();
                    $first->result_sa_all = $twCount > 0 ? $items->sum('result_sa_all') / $twCount : 0;
                    $first->result_validated_all = $twCount > 0 ? $items->sum('result_validated_all') / $twCount : 0;
                    return $first;
                })->values();
            } else {
                $performancePerRegion = PerformancePerRegion::with('indicator')
                    ->where('year', $year)->where('type', $type)
                    ->where('region_id', $regionId)->get();
                $managementPerRegion = ManagementPerRegion::with('indicator')
                    ->where('year', $year)->where('type', $type)
                    ->where('region_id', $regionId)->get();
            }

            $statusFilled = $this->pieStatusFilledPerRegion($regionId, $year, $type);
            $nilaiAkhirKabKota = $this->calculateNilaiAkhirKabKota($statusFilled['table'] ?? []);
            $spiderManagement = $this->spiderManagementDinkes($managementPerRegion);
            $spiderPerformanceCluster2 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 2);
            $spiderPerformanceCluster3 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 3);
            $spiderPerformanceCluster4 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 4);
            $spiderPerformanceCluster5 = $this->spiderPerformanceDinkesCluster($performancePerRegion, 5);

            $totalPuskesmasRegion = count($statusFilled['table'] ?? []);
            $totalIndikatorCount = Indicator::count() + IndicatorManagement::count();
            $scTotal = $totalPuskesmasRegion * $totalIndikatorCount;
            $scType = in_array($type, [5, 6]) ? [1, 2, 3, 4] : [$type];
            $puskIds = Admins::where('region_id', $regionId)->whereHas('ownRole', fn($q) => $q->where('role_id', 5))->pluck('id');
            $assIds = Assessment::whereIn('user_id', $puskIds)->where('year', $year)->whereIn('type', $scType)->whereNull('deleted_at')->pluck('id');
            $scValidated = Performance::whereIn('a_id', $assIds)->where('status', 2)->count() + Management::whereIn('a_id', $assIds)->where('status', 2)->count();
            $scRevised = Performance::whereIn('a_id', $assIds)->where('status', 3)->count() + Management::whereIn('a_id', $assIds)->where('status', 3)->count();
            $scUnvalidated = max(0, $scTotal - $scValidated - $scRevised);

            $scorecardDinkes = [
                'total' => $scTotal,
                'validated' => $scValidated,
                'revised' => $scRevised,
                'unvalidated' => $scUnvalidated,
            ];

            $safeRegion = preg_replace('/[^A-Za-z0-9_\-]/', '_', $regionName);
            $filename = 'Laporan_Dashboard_' . $safeRegion . '_' . $periode . '_' . $year . '.pdf';

            // Diagram Chart Tren Kab/Kota (TW 1 - TW 4)
            $twLabels = ['TW 1', 'TW 2', 'TW 3', 'TW 4'];
            $mgmtTrendVal = []; $mgmtTrendSa = [];
            $perfTrendVal = []; $perfTrendSa = [];
            foreach ([1, 2, 3, 4] as $tw) {
                $twSt = $this->pieStatusFilledPerRegion($regionId, $year, $tw);
                $twNak = $this->calculateNilaiAkhirKabKota($twSt['table'] ?? []);
                $mgmtTrendVal[] = round((float) ($twNak['management_validated'] ?? 0), 2);
                $mgmtTrendSa[]  = round((float) ($twNak['management_sa'] ?? 0), 2);
                $perfTrendVal[] = round((float) ($twNak['performance_validated'] ?? 0), 2);
                $perfTrendSa[]  = round((float) ($twNak['performance_sa'] ?? 0), 2);
            }
            $trendCharts['mgmt'] = \App\Support\DashboardPdfChartHelper::trendLineChartDataUri(
                $twLabels,
                [
                    ['name' => 'Self Assessment (SA)', 'color' => '#0284c7', 'data' => $mgmtTrendSa],
                    ['name' => 'Tervalidasi', 'color' => '#059669', 'data' => $mgmtTrendVal],
                ],
                10.0,
                '',
                'Tren Nilai Manajemen ' . $regionName . ' (TW 1 - TW 4 ' . $year . ')'
            );
            $trendCharts['perf'] = \App\Support\DashboardPdfChartHelper::trendLineChartDataUri(
                $twLabels,
                [
                    ['name' => 'Self Assessment (SA)', 'color' => '#0284c7', 'data' => $perfTrendSa],
                    ['name' => 'Tervalidasi', 'color' => '#059669', 'data' => $perfTrendVal],
                ],
                100.0,
                '%',
                'Tren Cakupan Kegiatan ' . $regionName . ' (TW 1 - TW 4 ' . $year . ')'
            );

            // Diagram Spider Kab/Kota per Klaster
            foreach ([
                'mgmt' => ['src' => $spiderManagement, 'max' => 10.0, 'unit' => '', 'title' => 'Spider Klaster 1 - Manajemen'],
                'c2' => ['src' => $spiderPerformanceCluster2, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 2 - Ibu & Anak'],
                'c3' => ['src' => $spiderPerformanceCluster3, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 3 - Usia Produktif & Lansia'],
                'c4' => ['src' => $spiderPerformanceCluster4, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 4 - Penyakit Menular'],
                'c5' => ['src' => $spiderPerformanceCluster5, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Lintas Klaster'],
            ] as $ck => $cfg) {
                $tbl = $cfg['src']['table'] ?? [];
                if (!empty($tbl)) {
                    $spiderCharts[$ck] = \App\Support\DashboardPdfChartHelper::spiderChartDataUri(
                        array_column($tbl, 'name'),
                        array_column($tbl, 'sa'),
                        array_column($tbl, 'validated'),
                        $cfg['max'],
                        $cfg['unit'],
                        $cfg['title']
                    );
                }
            }

            // Daftar Indikator Kab/Kota per Klaster
            $indicatorLists['mgmt'] = $managementPerRegion->map(fn($it) => [
                'name' => optional($it->indicator)->name ?? '-',
                'target' => '-',
                'sa' => round((float) ($it->result_sa_all ?? 0), 2),
                'validated' => round((float) ($it->result_validated_all ?? 0), 2),
                'unit' => '',
            ])->values()->all();
            foreach ([2 => 'c2', 3 => 'c3', 4 => 'c4', 5 => 'c5'] as $cNum => $ck) {
                $indicatorLists[$ck] = $performancePerRegion
                    ->filter(fn($it) => (int) optional($it->indicator)->cluster === $cNum)
                    ->map(fn($it) => [
                        'name' => optional($it->indicator)->name ?? '-',
                        'target' => optional($it->indicator)->target ? $it->indicator->target . '%' : '-',
                        'sa' => round((float) ($it->result_sa_all ?? 0), 2),
                        'validated' => round((float) ($it->result_validated_all ?? 0), 2),
                        'unit' => '%',
                    ])->values()->all();
            }
        } else {
            [$listAdmin, $userId, $admin] = $this->resolveDashboardPuskesmasContext($request);
            $regionName = optional($admin?->region)->name ?? 'Kabupaten/Kota';

            if ($type == 5 || $type == 6) {
                $spiderManagement = $this->spiderManagementPuskesmasTahunan($userId, $year);
                $spiderPerformanceCluster2 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 2);
                $spiderPerformanceCluster3 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 3);
                $spiderPerformanceCluster4 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 4);
                $spiderPerformanceCluster5 = $this->spiderPerformancePuskesmasTahunan($userId, $year, 5);
            } else {
                $assessment = Assessment::where('user_id', $userId)
                    ->where('year', $year)
                    ->where('type', $type)
                    ->whereNull('deleted_at')
                    ->first();
                $spiderManagement = $this->spiderManagementPuskesmas($assessment);
                $spiderPerformanceCluster2 = $this->spiderPerformancePuskesmas($assessment, 2);
                $spiderPerformanceCluster3 = $this->spiderPerformancePuskesmas($assessment, 3);
                $spiderPerformanceCluster4 = $this->spiderPerformancePuskesmas($assessment, 4);
                $spiderPerformanceCluster5 = $this->spiderPerformancePuskesmas($assessment, 5);
            }

            $nilaiAkhirPuskesmas = $this->calculateNilaiAkhirPuskesmasFromSubAssessment($userId, $year, $type);

            $totalInd = 0; $valInd = 0; $revInd = 0;
            foreach ([$spiderManagement, $spiderPerformanceCluster2, $spiderPerformanceCluster3, $spiderPerformanceCluster4, $spiderPerformanceCluster5] as $sp) {
                $s = $sp['summary'] ?? [];
                $totalInd += (int) ($s['total_indicators'] ?? 0);
                $valInd += (int) ($s['approved'] ?? 0);
                $revInd += (int) ($s['rejected'] ?? 0);
            }
            $scorecardPuskesmas = [
                'total' => $totalInd,
                'validated' => $valInd,
                'revised' => $revInd,
                'unvalidated' => max(0, $totalInd - $valInd - $revInd),
            ];

            $safePusk = preg_replace('/[^A-Za-z0-9_\-]/', '_', $admin ? $admin->name : 'Puskesmas');
            $filename = 'Laporan_Dashboard_' . $safePusk . '_' . $periode . '_' . $year . '.pdf';

            // Diagram Chart Tren Validasi Puskesmas (TW 1 - TW 4)
            $twLabels = ['TW 1', 'TW 2', 'TW 3', 'TW 4'];
            $twValPct = [];
            $totalIndAll = Indicator::count() + IndicatorManagement::count();
            foreach ([1, 2, 3, 4] as $tw) {
                $twAss = Assessment::with(['performance', 'management'])
                    ->where('user_id', $userId)->where('year', $year)->where('type', $tw)->whereNull('deleted_at')->first();
                $twVal = 0;
                if ($twAss) {
                    if ($twAss->performance) {
                        $twVal += Performance::where('sa_id', $twAss->performance->id)->where('status', 2)->distinct('i_id')->count('i_id');
                    }
                    if ($twAss->management) {
                        $twVal += Management::where('sa_id', $twAss->management->id)->where('status', 2)->distinct('i_id')->count('i_id');
                    }
                }
                $twValPct[] = $totalIndAll > 0 ? min(100, round(($twVal / $totalIndAll) * 100, 1)) : 0;
            }
            $trendCharts['validasi'] = \App\Support\DashboardPdfChartHelper::trendLineChartDataUri(
                $twLabels,
                [['name' => '% Indikator Tervalidasi', 'color' => '#059669', 'data' => $twValPct]],
                100.0,
                '%',
                'Tren Analisis Validasi Indikator (TW 1 - TW 4 ' . $year . ')'
            );

            // Diagram Spider Puskesmas per Klaster
            foreach ([
                'mgmt' => ['src' => $spiderManagement, 'max' => 10.0, 'unit' => '', 'title' => 'Spider Klaster 1 - Manajemen'],
                'c2' => ['src' => $spiderPerformanceCluster2, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 2 - Ibu & Anak'],
                'c3' => ['src' => $spiderPerformanceCluster3, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 3 - Usia Produktif & Lansia'],
                'c4' => ['src' => $spiderPerformanceCluster4, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Klaster 4 - Penyakit Menular'],
                'c5' => ['src' => $spiderPerformanceCluster5, 'max' => 100.0, 'unit' => '%', 'title' => 'Spider Lintas Klaster'],
            ] as $ck => $cfg) {
                $tbl = $cfg['src']['table'] ?? [];
                if (!empty($tbl)) {
                    $spiderCharts[$ck] = \App\Support\DashboardPdfChartHelper::spiderChartDataUri(
                        array_column($tbl, 'name'),
                        array_column($tbl, 'sa'),
                        array_column($tbl, 'validated'),
                        $cfg['max'],
                        $cfg['unit'],
                        $cfg['title']
                    );
                }
            }

            // Daftar Indikator Lengkap Puskesmas per Klaster
            $assIdsPusk = Assessment::where('user_id', $userId)
                ->where('year', $year)
                ->when(in_array($type, [5, 6]), fn($q) => $q->whereIn('type', [1, 2, 3, 4]), fn($q) => $q->where('type', $type))
                ->whereNull('deleted_at')->pluck('id');
            $indicatorLists['mgmt'] = Management::with('indicator')
                ->whereIn('a_id', $assIdsPusk)->get()->groupBy('i_id')->map(function ($rows) {
                    $first = $rows->first();
                    $valRows = $rows->where('status', 2);
                    return [
                        'name' => optional($first->indicator)->name ?? '-',
                        'target' => '-',
                        'sa' => round((float) $rows->avg('value'), 2),
                        'validated' => round((float) ($valRows->isNotEmpty() ? $valRows->avg('value') : 0), 2),
                        'unit' => '',
                    ];
                })->values()->all();
            $perfRowsPusk = Performance::with('indicator')->whereIn('a_id', $assIdsPusk)->get();
            foreach ([2 => 'c2', 3 => 'c3', 4 => 'c4', 5 => 'c5'] as $cNum => $ck) {
                $indicatorLists[$ck] = $perfRowsPusk
                    ->filter(fn($r) => (int) optional($r->indicator)->cluster === $cNum)
                    ->groupBy('i_id')->map(function ($rows) {
                        $first = $rows->first();
                        $valRows = $rows->where('status', 2);
                        return [
                            'name' => optional($first->indicator)->name ?? '-',
                            'target' => optional($first->indicator)->target ? $first->indicator->target . '%' : '-',
                            'sa' => round((float) $rows->avg('result'), 2),
                            'validated' => round((float) ($valRows->isNotEmpty() ? $valRows->avg('result') : 0), 2),
                            'unit' => '%',
                        ];
                    })->values()->all();
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.dinkes.export.dashboard_consolidated_pdf', compact(
            'scope',
            'year',
            'type',
            'admin',
            'regionName',
            'scorecardProv',
            'nilaiAkhirProv',
            'provRegionSummary',
            'scorecardDinkes',
            'totalPuskesmasRegion',
            'nilaiAkhirKabKota',
            'statusFilled',
            'scorecardPuskesmas',
            'nilaiAkhirPuskesmas',
            'spiderManagement',
            'spiderPerformance',
            'spiderPerformanceCluster2',
            'spiderPerformanceCluster3',
            'spiderPerformanceCluster4',
            'spiderPerformanceCluster5',
            'trendCharts',
            'spiderCharts',
            'indicatorLists'
        ))->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }

    public function spiderManagementPuskesmas($assessment)
    {
        $sa = [];
        $validated = [];
        $table = [];
        $category = CategoryManagement::orderBy('orders', 'asc')->get();

        $total_sub_indikator = 0;
        $nonactive_count = 0;
        $status_counts = [
            'approved' => 0,
            'pending' => 0,
            'rejected' => 0,
        ];

        // Hitung total indikator default
        $total_indicators = 0;
        foreach ($category as $cat) {
            $total_indicators += IndicatorManagement::where('c_id', $cat->id)->count();
        }

        $summary = [
            'total_indicators' => $total_indicators,
            'total_sub_indikator' => 0,
            'approved' => 0,
            'pending' => 0,
            'rejected' => 0,
            'not_inputed' => $total_indicators,
            'nonactive' => 0,
        ];

        if ($assessment && $assessment->management) {
            foreach ($category as $key => $cat) {
                $indicatorCount = IndicatorManagement::where('c_id', $cat->id)->count();
                $management = Management::with('indicator')
                    ->whereHas('indicator', function ($q) use ($cat) {
                        $q->where('c_id', $cat->id);
                    })
                    ->where('sa_id', $assessment->management->id)
                    ->get();
                $sum_sa = 0;
                $sum_validated = 0;
                foreach ($management as $item) {
                    // HITUNG TOTAL SUB INDIKATOR
                    $total_sub_indikator++;

                    $sum_sa += $item->value;

                    //HITUNG STATUS
                    if ($item->status == 2) {
                        $sum_validated += $item->value;
                        $status_counts['approved']++;
                    } elseif ($item->status == 1) {
                        $status_counts['pending']++;
                    } elseif ($item->status == 0) {
                        $status_counts['rejected']++;
                    }

                    // HITUNG NONAKTIF
                    if ($item->is_nonactive == 1) {
                        $nonactive_count++;
                    }
                }

                $sa_cal = $indicatorCount ? $sum_sa / $indicatorCount : 0;
                $validated_cal = $indicatorCount ? $sum_validated / $indicatorCount : 0;

                $table[$key]['name'] = $cat->name;
                $table[$key]['sa'] = $sa_cal;
                $table[$key]['validated'] = $validated_cal;

                $sa[$key] = $sa_cal;
                $validated[$key] = $validated_cal;
            }

            //rapihin format
            $summary = [
                'total_indicators' => $total_indicators,
                'total_sub_indikator' => $total_sub_indikator,
                'approved' => $status_counts['approved'],
                'pending' => $status_counts['pending'],
                'rejected' => $status_counts['rejected'],
                'not_inputed' => $total_indicators - $total_sub_indikator,
                'nonactive' => $nonactive_count,
            ];
        }

        if ($category instanceof \Illuminate\Support\Collection) {
            $category = $category->pluck('name')->toArray();
        }

        $result['category'] = $category;
        $result['management_sa'] = $sa;
        $result['management_validated'] = $validated;
        $result['table'] = $table;
        $result['summary'] = $summary;

        return $result;
    }

    public function spiderPerformancePuskesmas($assessment, $cluster)
    {
        $sa = [];
        $validated = [];
        $table = [];

        $category = Category::orderBy('orders', 'asc')->where('cluster', $cluster)->get();

        $approved_achieved = 0;
        $approved_not_achieved = 0;
        $rejected_achieved = 0;
        $rejected = 0;
        $category_achieved = [];
        $category_not_achieved = [];

        if ($assessment && $assessment->performance) {
            foreach ($category as $key => $cat) {
                $category_achieved[$cat->name] = 0;
                $category_not_achieved[$cat->name] = 0;
                $indicatorCount = Indicator::where('c_id', $cat->id)->count();
                $performance = Performance::with('indicator')->whereHas(
                    'indicator',
                    function ($q) use ($cat) {
                        $q->where('c_id', $cat->id);
                    }
                )->where('sa_id', $assessment->performance->id)->get();
                $sum_sa = 0;
                $sum_validated = 0;
                foreach ($performance as $per) {
                    $sum_sa += $per->result;
                    if ($per->status == 2) {
                        $sum_validated += $per->result;
                    }
                    $nilai = floatval($per->result);
                    $target = floatval($per->indicator->target);
                    $type = $per->indicator->target_type;

                    if ($type == 1) {
                        $isAchieved = $nilai >= $target;
                    } else {
                        $isAchieved = $nilai < $target;
                    }

                    if ($per->status == 2) {
                        if ($isAchieved) {
                            $approved_achieved++;
                            $category_achieved[$cat->name]++;
                        } else {
                            $approved_not_achieved++;
                            $category_not_achieved[$cat->name]++;
                        }
                    } elseif ($per->status == 0) {
                        if ($isAchieved) {
                            $rejected_achieved++;
                        } else {
                            $rejected++;
                        }
                    }
                }

                $sa_cal = $indicatorCount ? $sum_sa / $indicatorCount : 0;
                $validated_cal = $indicatorCount ? $sum_validated / $indicatorCount : 0;
                $table[$key]['name'] = $cat->name;
                $table[$key]['sa'] = $sa_cal;
                $table[$key]['validated'] = $validated_cal;
                $sa[$key] = $sa_cal;
                $validated[$key] = $validated_cal;
            }
        }

        if ($category instanceof \Illuminate\Support\Collection) {
            $category = $category->pluck('name')->toArray();
        }

        $top_achieved_category = !empty($category_achieved)
            ? array_keys($category_achieved, max($category_achieved))
            : ['-'];

        $top_not_achieved_category = !empty($category_not_achieved)
            ? array_keys($category_not_achieved, max($category_not_achieved))
            : ['-'];

        $top_achieved_value = !empty($category_achieved)
            ? max($category_achieved)
            : 0;

        $top_not_achieved_value = !empty($category_not_achieved)
            ? max($category_not_achieved)
            : 0;

        $result['category'] = $category;
        $result['performance_sa'] = $sa;
        $result['performance_validated'] = $validated;
        $result['table'] = $table;
        $result['summary'] = [
            'approved_achieved' => $approved_achieved,
            'approved_not_achieved' => $approved_not_achieved,
            'rejected_achieved' => $rejected_achieved,
            'rejected' => $rejected,

            'top_achieved_category' => $top_achieved_category[0] ?? '-',
            'top_achieved_value' => $top_achieved_value ?? 0,

            'top_not_achieved_category' => $top_not_achieved_category[0] ?? '-',
            'top_not_achieved_value' => $top_not_achieved_value ?? 0,
        ];

        return $result;
    }

    public function spiderManagementPuskesmasTahunan($userId, $year)
    {
        $category = CategoryManagement::orderBy('orders', 'asc')->get();
        $sa = [];
        $validated = [];
        $table = [];
        // Lacak berapa TW yang memiliki data per key kategori
        $twDataCount = [];

        $total_sub_indikator = 0;
        $nonactive_count = 0;
        $status_counts = [
            'approved' => 0,
            'pending' => 0,
            'rejected' => 0,
        ];
        $status_tw_count = 0; // jumlah TW yang punya data untuk summary

        foreach ($category as $key => $cat) {
            $sa[$key] = 0;
            $validated[$key] = 0;
            $table[$key] = ['name' => $cat->name, 'sa' => 0, 'validated' => 0];
            $twDataCount[$key] = 0;
        }

        for ($tw = 1; $tw <= 4; $tw++) {
            $assessment = Assessment::with('management')
                ->where('user_id', $userId)
                ->where('year', $year)
                ->where('type', $tw)
                ->first();
            $twResult = $this->spiderManagementPuskesmas($assessment);
            $hasTwData = $assessment && $assessment->management;
            if (!empty($twResult['table'])) {
                foreach ($twResult['table'] as $key => $row) {
                    if (isset($row['sa']) && $row['sa'] > 0 || isset($row['validated']) && $row['validated'] > 0) {
                        $sa[$key] += ($row['sa'] ?? 0);
                        $validated[$key] += ($row['validated'] ?? 0);
                        $twDataCount[$key]++;
                    }
                }
            }
            if ($hasTwData && !empty($twResult['summary'])) {
                $status_counts['approved'] += ($twResult['summary']['approved'] ?? 0);
                $status_counts['pending'] += ($twResult['summary']['pending'] ?? 0);
                $status_counts['rejected'] += ($twResult['summary']['rejected'] ?? 0);
                $total_sub_indikator = max($total_sub_indikator, $twResult['summary']['total_sub_indikator'] ?? 0);
                $nonactive_count = max($nonactive_count, $twResult['summary']['nonactive'] ?? 0);
                $status_tw_count++;
            }
        }

        // Hitung rata-rata berdasarkan jumlah TW yang tersedia
        foreach ($category as $key => $cat) {
            $divisor = $twDataCount[$key] > 0 ? $twDataCount[$key] : 1;
            $table[$key]['sa'] = round($sa[$key] / $divisor, 2);
            $table[$key]['validated'] = round($validated[$key] / $divisor, 2);
            $sa[$key] = round($sa[$key] / $divisor, 2);
            $validated[$key] = round($validated[$key] / $divisor, 2);
        }

        // Hitung status rata-rata dari TW yang tersedia
        $statusDivisor = $status_tw_count > 0 ? $status_tw_count : 1;

        $total_indicators = 0;
        foreach ($category as $cat) {
            $total_indicators += IndicatorManagement::where('c_id', $cat->id)->count();
        }

        $summary = [
            'total_indicators' => $total_indicators,
            'total_sub_indikator' => round($total_sub_indikator),
            'approved' => round($status_counts['approved'] / $statusDivisor),
            'pending' => round($status_counts['pending'] / $statusDivisor),
            'rejected' => round($status_counts['rejected'] / $statusDivisor),
            'not_inputed' => $total_indicators - round($total_sub_indikator),
            'nonactive' => round($nonactive_count),
        ];

        return [
            'category' => $category->pluck('name')->toArray(),
            'management_sa' => $sa,
            'management_validated' => $validated,
            'table' => $table,
            'summary' => $summary,
        ];
    }

    public function spiderPerformancePuskesmasTahunan($userId, $year, $cluster)
    {
        $category = Category::orderBy('orders', 'asc')->where('cluster', $cluster)->get();
        $sa = [];
        $validated = [];
        $table = [];

        $approved_achieved = 0;
        $approved_not_achieved = 0;
        $rejected_achieved = 0;
        $rejected = 0;
        $category_achieved = [];
        $category_not_achieved = [];
        foreach ($category as $cat) {
            $category_achieved[$cat->name] = 0;
            $category_not_achieved[$cat->name] = 0;
        }

        // Ambil semua performance untuk user & year ini pada cluster yang bersangkutan
        $performances = \Illuminate\Support\Facades\DB::table('performances as p')
            ->join('assessments as a', 'a.id', '=', 'p.a_id')
            ->where('a.user_id', $userId)
            ->where('a.year', $year)
            ->whereIn('a.type', [1, 2, 3, 4])
            ->whereNull('p.deleted_at')
            ->whereNull('a.deleted_at')
            ->select('p.i_id', 'p.result', 'p.status', 'a.type as tw')
            ->get()
            ->groupBy('i_id');

        // Ambil semua indicator di cluster ini beserta category & target
        $indicatorsByCat = Indicator::whereHas('category', function ($q) use ($cluster) {
                $q->where('cluster', $cluster);
            })
            ->with('category')
            ->get()
            ->groupBy(function ($ind) { return $ind->category->id ?? 0; });

        foreach ($category as $key => $cat) {
            $catIndicators = $indicatorsByCat->get($cat->id, collect());
            $indicatorCount = $catIndicators->count();

            $sumCatSa = 0;
            $sumCatValidated = 0;

            foreach ($catIndicators as $ind) {
                $indPerfs = $performances->get($ind->id, collect());
                if ($indPerfs->isEmpty()) {
                    continue;
                }

                if ($ind->is_cumulative_numerator == 1) {
                    // Indikator Kumulatif: Nilai tahunan = nilai TW terakhir yang tersedia
                    $latest = $indPerfs->sortByDesc('tw')->first();
                    $valSa = (float)$latest->result;
                    $valValidated = ($latest->status == 2) ? (float)$latest->result : 0;
                    $perfForTarget = $latest;
                    $evalVal = $valSa;
                } else {
                    // Indikator Non-Kumulatif: Rata-rata dari TW yang tersedia
                    $twCount = $indPerfs->count();
                    $valSa = $twCount > 0 ? (float)$indPerfs->sum('result') / $twCount : 0;
                    $valValidated = $twCount > 0 ? (float)$indPerfs->where('status', 2)->sum('result') / $twCount : 0;
                    $perfForTarget = $indPerfs->sortByDesc('tw')->first();
                    $evalVal = $valSa;
                }

                $sumCatSa += $valSa;
                $sumCatValidated += $valValidated;

                // Status target evaluasi
                if ($perfForTarget) {
                    $target = (float)$ind->target;
                    $type = (int)$ind->target_type;
                    $isAchieved = ($type == 1) ? ($evalVal >= $target) : ($evalVal < $target);

                    if ($perfForTarget->status == 2) {
                        if ($isAchieved) {
                            $approved_achieved++;
                            $category_achieved[$cat->name]++;
                        } else {
                            $approved_not_achieved++;
                            $category_not_achieved[$cat->name]++;
                        }
                    } elseif ($perfForTarget->status == 0) {
                        if ($isAchieved) {
                            $rejected_achieved++;
                        } else {
                            $rejected++;
                        }
                    }
                }
            }

            $catSa = $indicatorCount > 0 ? round($sumCatSa / $indicatorCount, 2) : 0;
            $catValidated = $indicatorCount > 0 ? round($sumCatValidated / $indicatorCount, 2) : 0;

            $sa[$key] = $catSa;
            $validated[$key] = $catValidated;
            $table[$key] = [
                'name' => $cat->name,
                'sa' => $catSa,
                'validated' => $catValidated,
            ];
        }

        $top_achieved_category = !empty($category_achieved)
            ? array_keys($category_achieved, max($category_achieved))
            : ['-'];

        $top_not_achieved_category = !empty($category_not_achieved)
            ? array_keys($category_not_achieved, max($category_not_achieved))
            : ['-'];

        $top_achieved_value = !empty($category_achieved)
            ? max($category_achieved)
            : 0;

        $top_not_achieved_value = !empty($category_not_achieved)
            ? max($category_not_achieved)
            : 0;

        return [
            'category' => $category->pluck('name')->toArray(),
            'performance_sa' => $sa,
            'performance_validated' => $validated,
            'table' => $table,
            'summary' => [
                'approved_achieved' => $approved_achieved,
                'approved_not_achieved' => $approved_not_achieved,
                'rejected_achieved' => $rejected_achieved,
                'rejected' => $rejected,
                'top_achieved_category' => $top_achieved_category[0] ?? '-',
                'top_achieved_value' => $top_achieved_value ?? 0,
                'top_not_achieved_category' => $top_not_achieved_category[0] ?? '-',
                'top_not_achieved_value' => $top_not_achieved_value ?? 0,
            ]
        ];
    }


    public function generatePerformanceDinkesKabKota() // untuk nge refresh dashboard
    {
        ini_set('max_execution_time', 360);
        $regions = Region::all();
        $performanceIndicator = Indicator::with('category')->get();
        $year = 2025;
        $type = 4;
        //        LOOP 27 REGION
        foreach ($regions as $region) {

            //            CHECK IF PERFORMANCE REGION IS EXIST?
            $perRegion = PerformancePerRegion::where('year', $year)->where(
                'type',
                $type
            )->where(
                    'region_id',
                    $region->id
                )->first();
            //            IF NOT EXIST, THEN CREATE FOR ALL INDICATOR
            if (!$perRegion) {
                foreach ($performanceIndicator as $indicator) {
                    PerformancePerRegion::create([
                        'region_id' => $region->id,
                        'i_id' => $indicator->id,
                        'c_id' => $indicator->category ? $indicator->category->id : 0,
                        'year' => $year,
                        'type' => $type,
                        'total_puskesmas' => 0,
                        'total_assessment' => 0,
                        'total_assessment_validated' => 0,
                        'sum_sa' => 0,
                        'sum_validated' => 0,
                        'result_sa_isi' => 0,
                        'result_sa_all' => 0,
                        'result_validated_isi' => 0,
                        'result_validated_all' => 0,
                    ]);
                }
            }

            //            SEARCH PUSKESMAS ON THAT REGION
            $admins = Admins::where('region_id', $region->id)->whereHas(
                'ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                }
            )->with([
                        'subAssessmentsPerformance' => function ($q) use ($type) {
                            $q->whereHas(
                                'assessment',
                                function ($q) use ($type) {
                                    $q->where('year', 2025);
                                    $q->where('type', $type);
                                    $q->where('deleted_at', null);
                                }
                            );
                        }
                    ])->get();
            $arr = [];

            //            GET ALL PERFORMANCE PER REGION ON THAT REGION
            $perRegions = PerformancePerRegion::with('indicator')->where('year', $year)->where(
                'type',
                $type
            )->where(
                    'region_id',
                    $region->id
                )->get();
            //            LOOP PER PERFORMANCE REGION
            foreach ($perRegions as $k => $perRegion) {
                $arr[$k]['name'] = $perRegion->indicator->name;
                $arr[$k]['performance_per_region_id'] = $perRegion->id;
                $temp = [];
                foreach ($admins as $key => $admin) {
                    $temp[$key]['pus'] = $admin->name;
                    $temp[$key]['result'] = 0;
                    $temp[$key]['is_empty'] = 1;
                    $temp[$key]['is_validated'] = 0;
                    if ($admin->subAssessmentsPerformance) {
                        if ($admin->subAssessmentsPerformance->performance) {
                            $result = $admin->subAssessmentsPerformance->performance->where(
                                'i_id',
                                $perRegion->i_id
                            )->first();
                            if ($result) {
                                if ($result->status == 2) {
                                    $temp[$key]['is_validated'] = 1;
                                }
                                $temp[$key]['result'] = $result->result;
                                $temp[$key]['is_empty'] = 0;
                            }
                        }
                    }
                    $arr[$k]['performance'] = $temp;
                }
            }
            //            CALCULATION
            foreach ($arr as $oneData) {
                $sum_sa = 0;
                $sum_validated = 0;
                $count_sa = 0;
                $count_validated = 0;
                $count_puskesmas = 0;
                foreach ($oneData['performance'] as $k => $performance) {
                    $sum_sa += $performance['result'];
                    if ($performance['is_empty'] != 1) {
                        $count_sa++;
                    }
                    if ($performance['is_validated'] != 0) {
                        $count_validated++;
                        $sum_validated += $performance['result'];
                    }
                    $count_puskesmas++;
                }
                $search = PerformancePerRegion::where('id', $oneData['performance_per_region_id'])->first();
                $search->update([
                    'total_puskesmas' => $count_puskesmas,
                    'total_assessment' => $count_sa,
                    'total_assessment_validated' => $count_validated,
                    'sum_sa' => $sum_sa,
                    'sum_validated' => $sum_validated,
                    'result_sa_isi' => $count_sa != 0 ? $sum_sa / $count_sa : 0,
                    'result_sa_all' => $count_puskesmas != 0 ? $sum_sa / $count_puskesmas : 0,
                    'result_validated_isi' => $count_validated != 0 ? $sum_validated / $count_validated : 0,
                    'result_validated_all' => $count_puskesmas != 0 ? $sum_validated / $count_puskesmas : 0,
                ]);
            }
        }
        return response()->json(['status' => 'finished']);
    }

    public function generateManagementDinkesKabKota() // untuk nge refresh dashboard
    {
        ini_set('max_execution_time', 360);
        $regions = Region::all();
        $managementIndicator = IndicatorManagement::with('category')->get();
        $year = 2025;
        $type = 4;
        //        LOOP 27 REGION
        foreach ($regions as $region) {

            //            CHECK IF PERFORMANCE REGION IS EXIST?
            $perRegion = ManagementPerRegion::where('year', $year)->where(
                'type',
                $type
            )->where(
                    'region_id',
                    $region->id
                )->first();
            //            IF NOT EXIST, THEN CREATE FOR ALL INDICATOR
            if (!$perRegion) {
                foreach ($managementIndicator as $indicator) {
                    ManagementPerRegion::create([
                        'region_id' => $region->id,
                        'i_id' => $indicator->id,
                        'c_id' => $indicator->category ? $indicator->category->id : 0,
                        'year' => $year,
                        'type' => $type,
                        'total_puskesmas' => 0,
                        'total_assessment' => 0,
                        'total_assessment_validated' => 0,
                        'sum_sa' => 0,
                        'sum_validated' => 0,
                        'result_sa_isi' => 0,
                        'result_sa_all' => 0,
                        'result_validated_isi' => 0,
                        'result_validated_all' => 0,
                    ]);
                }
            }

            //            SEARCH PUSKESMAS ON THAT REGION
            $admins = Admins::where('region_id', $region->id)->whereHas(
                'ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                }
            )->with([
                        'subAssessmentsManagement' => function ($q) use ($type) {
                            $q->whereHas(
                                'assessment',
                                function ($q) use ($type) {
                                    $q->where('year', 2025);
                                    $q->where('type', $type);
                                    $q->where('deleted_at', null);
                                }
                            );
                        }
                    ])->get();
            $arr = [];

            //            GET ALL PERFORMANCE PER REGION ON THAT REGION
            $perRegions = ManagementPerRegion::with('indicator')->where('year', $year)->where(
                'type',
                $type
            )->where(
                    'region_id',
                    $region->id
                )->get();
            //            LOOP PER PERFORMANCE REGION
            foreach ($perRegions as $k => $perRegion) {
                $arr[$k]['name'] = $perRegion->indicator->name;
                $arr[$k]['management_per_region_id'] = $perRegion->id;
                $temp = [];
                foreach ($admins as $key => $admin) {
                    $temp[$key]['pus'] = $admin->name;
                    $temp[$key]['result'] = 0;
                    $temp[$key]['is_empty'] = 1;
                    $temp[$key]['is_validated'] = 0;
                    if ($admin->subAssessmentsManagement) {
                        if ($admin->subAssessmentsManagement->management) {
                            $result = $admin->subAssessmentsManagement->management->where(
                                'i_id',
                                $perRegion->i_id
                            )->first();
                            if ($result) {
                                if ($result->status == 2) {
                                    $temp[$key]['is_validated'] = 1;
                                }
                                $temp[$key]['result'] = $result->value;
                                $temp[$key]['is_empty'] = 0;
                            }
                        }
                    }
                    $arr[$k]['management'] = $temp;
                }
            }
            //            CALCULATION
            foreach ($arr as $oneData) {
                $sum_sa = 0;
                $sum_validated = 0;
                $count_sa = 0;
                $count_validated = 0;
                $count_puskesmas = 0;
                foreach ($oneData['management'] as $k => $management) {
                    $sum_sa += $management['result'];
                    if ($management['is_empty'] != 1) {
                        $count_sa++;
                    }
                    if ($management['is_validated'] != 0) {
                        $count_validated++;
                        $sum_validated += $management['result'];
                    }
                    $count_puskesmas++;
                }
                $search = ManagementPerRegion::where('id', $oneData['management_per_region_id'])->first();
                $search->update([
                    'total_puskesmas' => $count_puskesmas,
                    'total_assessment' => $count_sa,
                    'total_assessment_validated' => $count_validated,
                    'sum_sa' => $sum_sa,
                    'sum_validated' => $sum_validated,
                    'result_sa_isi' => $count_sa != 0 ? $sum_sa / $count_sa : 0,
                    'result_sa_all' => $count_puskesmas != 0 ? $sum_sa / $count_puskesmas : 0,
                    'result_validated_isi' => $count_validated != 0 ? $sum_validated / $count_validated : 0,
                    'result_validated_all' => $count_puskesmas != 0 ? $sum_validated / $count_puskesmas : 0,
                ]);
            }
        }
        return response()->json(['status' => 'finished']);
    }

    public function generateNewManagementDinkesKabKota()
    {
        DashboardManagement::dispatch()->onQueue('dinkes');
        return response()->json(['status' => 'finished']);
    }


    public function generateNewPerformanceDinkesKabKota()
    {
        DashboardPerformance::dispatch()->onQueue('dinkes');
        return response()->json(['status' => 'finished']);
    }

    /**
     * Get top 10 ranking for consolidated export
     */
    protected function getTop10Ranking($userId, $year, $type)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $perfData = Performance::with(['indicator.category', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $mgmtData = Management::with(['indicator.category', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $ranking = collect();

        foreach ($perfData as $perf) {
            $nilaiAkhir = collect($this->calculateNilaiAkhirPuskesmasFromSubAssessment(
                $userId, $perf->assessment->year, $perf->assessment->type
            ));
            $row = $nilaiAkhir->firstWhere('nama_puskesmas', $perf->i_id) ?? collect();

            $ranking->push((object)[
                'nama_puskesmas' => $perf->indicator->name ?? 'N/A',
                'nilai_kinerja' => $row['nilai_kinerja'] ?? ($perf->value ?? 0),
                'nilai_manajemen' => $row['nilai_manajemen'] ?? 0,
                'nilai_akhir' => $row['nilai_akhir'] ?? 0,
                'kelompok' => $row['kelompok'] ?? $this->determineKelompok(
                    $row['nilai_manajemen'] ?? 0,
                    $row['nilai_kinerja'] ?? ($perf->value ?? 0)
                )
            ]);
        }

        foreach ($mgmtData as $mgmt) {
            $ranking->push((object)[
                'nama_puskesmas' => $mgmt->indicator->name ?? 'N/A',
                'nilai_kinerja' => 0,
                'nilai_manajemen' => $mgmt->value ?? 0,
                'nilai_akhir' => $mgmt->value ?? 0,
                'kelompok' => $this->determineKelompok(
                    $mgmt->value ?? 0,
                    0
                )
            ]);
        }

        return $ranking->sortByDesc('nilai_akhir')->take(10)->values();
    }

    /**
     * Get top 10 by cluster for consolidated export
     */
    protected function getTop10Cluster($userId, $year, $type, $clusterNumber)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $perfData = Performance::with(['indicator.category', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->whereHas('indicator', function ($q) use ($clusterNumber) {
                $q->where('cluster', $clusterNumber);
            })
            ->where('status', 3)
            ->get();

        $ranking = collect();

        foreach ($perfData as $perf) {
            $ranking->push((object)[
                'nama_puskesmas' => $perf->indicator->name ?? 'N/A',
                'nilai' => $perf->value ?? 0,
                'kelompok' => $this->determineKelompokPerformance($perf->value ?? 0)
            ]);
        }

        return $ranking->sortByDesc('nilai')->take(10)->values();
    }

    /**
     * Get top 10 overall for consolidated export
     */
    protected function getTop10Overall($userId, $year, $type)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $perfData = Performance::with(['indicator.category', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $mgmtData = Management::with(['indicator.category', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $combined = collect();

        foreach ($perfData as $perf) {
            $nilaiAkhir = collect($this->calculateNilaiAkhirPuskesmasFromSubAssessment(
                $userId, $perf->assessment->year, $perf->assessment->type
            ));
            $row = $nilaiAkhir->firstWhere('nama_puskesmas', $perf->i_id) ?? collect();

            $combined->push((object)[
                'nama_puskesmas' => $perf->indicator->name ?? 'N/A',
                'nilai_kinerja' => $perf->value ?? 0,
                'nilai_manajemen' => $row['nilai_manajemen'] ?? ($mgmtData->first()?->value ?? 0),
                'nilai_akhir' => $row['nilai_akhir'] ?? ($row['nilai_kinerja'] ?? $perf->value ?? 0),
                'kelompok' => $row['kelompok'] ?? $this->determineKelompok(
                    $row['nilai_manajemen'] ?? ($mgmtData->first()?->value ?? 0),
                    $row['nilai_kinerja'] ?? ($perf->value ?? 0)
                )
            ]);
        }

        foreach ($mgmtData as $mgmt) {
            $combined->push((object)[
                'nama_puskesmas' => $mgmt->indicator->name ?? 'N/A',
                'nilai_kinerja' => 0,
                'nilai_manajemen' => $mgmt->value ?? 0,
                'nilai_akhir' => $mgmt->value ?? 0,
                'kelompok' => $this->determineKelompok($mgmt->value ?? 0, 0)
            ]);
        }

        return $combined->sortByDesc('nilai_akhir')->take(10)->values();
    }

    /**
     * Get puskesmas trends for consolidated export
     */
    protected function getPuskesmasTrends($userId, $year, $type)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $perfData = Performance::with(['indicator', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $trends = collect();

        foreach ($perfData as $perf) {
            $trends->push((object)[
                'puskesmas_id' => $perf->i_id,
                'puskesmas_name' => $perf->indicator->name ?? 'N/A',
                'tahun' => $perf->assessment->year,
                'triwulan' => $perf->assessment->type,
                'nilai_kinerja' => $perf->value ?? 0,
                'status' => $perf->status
            ]);
        }

        return $trends;
    }

    /**
     * Get puskesmas performance trends for consolidated export
     */
    protected function getPuskesmasPerformanceTrends($userId, $year, $type)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $mgmtData = Management::with(['indicator', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $trends = collect();

        foreach ($mgmtData as $mgmt) {
            $trends->push((object)[
                'puskesmas_id' => $mgmt->i_id,
                'puskesmas_name' => $mgmt->indicator->name ?? 'N/A',
                'tahun' => $mgmt->assessment->year,
                'triwulan' => $mgmt->assessment->type,
                'nilai_manajemen' => $mgmt->value ?? 0,
                'status' => $mgmt->status
            ]);
        }

        return $trends;
    }

    /**
     * Get management indicator summary for consolidated export
     */
    protected function getManagementIndikatorSummary($userId, $year, $type)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $mgmtRevised = Management::with(['indicator.category', 'indicator.subCategory', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->where('status', 3)
            ->get();

        $summary = collect();

        foreach ($mgmtRevised as $mgmt) {
            $summary->push((object)[
                'indicator_name' => $mgmt->indicator->name ?? 'N/A',
                'category' => $mgmt->indicator->category->name ?? '-',
                'subcategory' => $mgmt->indicator->subCategory->name ?? null,
                'value' => $mgmt->value ?? 0,
                'tw' => $mgmt->assessment->type ?? '-',
                'status' => $mgmt->status
            ]);
        }

        return $summary;
    }

    /**
     * Get klaster indicator summary for consolidated export
     */
    protected function getKlasterIndikatorSummary($userId, $year, $type, $clusterNumber)
    {
        $targetTypes = ($type == 5 || $type == 6) ? [1, 2, 3, 4] : [$type];
        $assessments = Assessment::where('user_id', $userId)
            ->where('year', $year)
            ->whereIn('type', $targetTypes)
            ->whereNull('deleted_at')
            ->get();

        if ($assessments->isEmpty()) {
            return collect();
        }

        $perfRevised = Performance::with(['indicator.category', 'indicator.subCategory', 'assessment'])
            ->whereIn('a_id', $assessments->pluck('id'))
            ->whereHas('indicator', function ($q) use ($clusterNumber) {
                $q->where('cluster', $clusterNumber);
            })
            ->where('status', 3)
            ->get();

        $summary = collect();

        $clusterNames = [
            1 => 'Klaster 1: Manajemen Puskesmas',
            2 => 'Klaster 2: Pelayanan KIA, KB & Gizi',
            3 => 'Klaster 3: Usia Produktif & Lansia',
            4 => 'Klaster 4: P2P & Kesling',
            5 => 'Klaster 5: Lintas Klaster'
        ];

        foreach ($perfRevised as $perf) {
            $summary->push((object)[
                'indicator_name' => $perf->indicator->name ?? 'N/A',
                'category' => $perf->indicator->category->name ?? '-',
                'subcategory' => $perf->indicator->subCategory->name ?? null,
                'cluster' => $clusterNames[$clusterNumber] ?? 'Klaster ' . $clusterNumber,
                'value' => $perf->value ?? 0,
                'tw' => $perf->assessment->type ?? '-',
                'status' => $perf->status
            ]);
        }

        return $summary;
    }

    /**
     * Get revised indicators for consolidated export
     */
    protected function getRevisedIndicators($userId, $year, $type)
    {
        return $this->getRevisedIndicatorsPuskesmas($userId, $year, $type);
    }

    /**
     * Determine kelompok based on scores
     */
    protected function determineKelompok($nilaiManajemen, $nilaiKinerja)
    {
        $minScore = min($nilaiManajemen, $nilaiKinerja);
        if ($minScore >= 8.5) {
            return 'A';
        } elseif ($minScore >= 5.5) {
            return 'B';
        } else {
            return 'C';
        }
    }

    protected function determineKelompokPerformance($nilai)
    {
        if ($nilai >= 90) {
            return 'Baik';
        } elseif ($nilai >= 80) {
            return 'Cukup';
        } else {
            return 'Kurang';
        }
    }
}
