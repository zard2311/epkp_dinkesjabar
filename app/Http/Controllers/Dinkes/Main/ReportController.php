<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Admins;
use App\Dinkes\Assessment;
use App\Dinkes\Indicator;
use App\Dinkes\Management;
use App\Dinkes\Performance;
use App\Dinkes\Region;
use App\Dinkes\SubAssessment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index()
    {
        $admin = Admins::with('ownRole', 'region', 'assessments')->whereHas('ownRole', function ($q) {
            $q->where('role_id', 5);
        })->get();
        return view('admin.dinkes.report.report-all', compact('admin'));
    }

    public function validated()
    {
//        $admin = Admins::with('ownRole', 'region', 'assessments')->whereHas('ownRole', function ($q) {
//            $q->where('role_id', 5);
//        })->get();
        $region = Region::all();
        $year = 2024;
        $type = 2;
        $dashboard = new DashboardController();
        $statusAllRegion = [];
        foreach ($region as $r) {
            $statusAllRegion[] = $dashboard->pieStatusFilledPerRegion($r->id, $year, $type);
        }

        return view('admin.dinkes.report.report-validate', compact('statusAllRegion'));
    }

    public function convertScore()
    {
        $indicatorCount = Indicator::count();
        $listSA = SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')
//            ->whereHas('admins', function ($q) {
//                $q->where('region_id', '!=', 24);
//            })
            ->whereHas('admins.ownRole', function ($q) {
                $q->where('role_id', 5);
            })->get();
//        dd($listSA);
        foreach ($listSA as $sa) {
            $sa_id = $sa->id;
            $performance = Performance::with('indicator')->where('sa_id', $sa_id)->get();
            $sa = 0;
            $validated = 0;
            foreach ($performance as $item) {
                if ($item->indicator) {
                    if ($item->numerator == 0 and $item->denominator == 0) {
                        $resultOld = 100;
                    } else {
                        if ($item->indicator->is_times == 1) {
                            $resultOld = $item->numerator / $item->denominator * 100;
                        } else {
                            $resultOld = $item->numerator / $item->denominator;
                        }
                    }
                    $old_value = $resultOld;

                    if ($item->indicator->target_type == 1) {
                        if ($old_value >= $item->indicator->target) {
                            $item->update(['result' => 100]);
                            $result = 100;
                        } else {
                            $numerator = $item->numerator;
                            $denominator = $item->denominator;
                            if ($numerator == 0 and $denominator == 0) {
                                $result = 100;
                            } else {
                                if ($denominator == 0) {
                                    $result = 0;
                                } else {
                                    if ($item->indicator->is_times == 1) {
                                        $result = $numerator / ($denominator * $item->indicator->target / 100) * 100;
                                    } else {
                                        $result = $numerator / ($denominator * $item->indicator->target / 100);
                                    }

                                }
                            }
                            if ($result < 0) {
                                $result = 0;
                            }
                            $item->update(['result' => $result]);
                        }
                    } else {
                        if ($old_value < $item->indicator->target) {
                            $item->update(['result' => 100]);
                            $result = 100;
                        } else {
                            $numerator = $item->numerator;
                            $denominator = $item->denominator;
                            $oldResult = $item->result_old;
                            if ($numerator == 0 and $denominator == 0) {
                                $result = 100;
                            } else {
                                if ($denominator == 0) {
                                    $result = 0;
                                } else {
                                    $result = 100 - ((($oldResult - $item->indicator->target) / (100 - $item->indicator->target)) * 100);
                                }
                            }
                            if ($result < 0) {
                                $result = 0;
                            }
                            $item->update(['result' => $result]);
                        }
                    }
                    if ($item->status == 2) {
                        $validated += $result;
                    }
                    $sa += $result;
                }
            }
            $resultValidated = $validated / $indicatorCount;
            $resultSA = $sa / $indicatorCount;
            $subAssessment = SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')->where('id',
                $sa_id)->firstOrFail();
            $subAssessment->update(['sub_total_result' => $resultValidated, 'sub_total_sa' => $resultSA]);
        }

        return response()->json(['status' => 'finished']);
    }

    public function convertScoreCustom()
    {
        $indicatorCount = Indicator::count();
        $listSA = SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')
            ->whereHas('admins', function ($q) {
                $q->where('region_id', '=', 24);
            })
            ->whereHas('admins.ownRole', function ($q) {
                $q->where('role_id', 5);
            })->get();
//        $listSA = SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')
//            ->whereHas('admins', function ($q) {
//                $q->where('region_id', '=', 24);
//            })
//            ->whereHas('admins.ownRole', function ($q) {
//                $q->where('role_id', 5);
//            })->where('id', 17207)->get();
        foreach ($listSA as $sa) {
            $sa_id = $sa->id;
            $performance = Performance::with('indicator')->where('sa_id', $sa_id)->get();
            $sa = 0;
            $validated = 0;
            foreach ($performance as $item) {
                if ($item->indicator) {
                    if ($item->numerator == 0 and $item->denominator == 0) {
                        $resultOld = 100;
                    } else {
                        if ($item->indicator->is_times == 1) {
                            $resultOld = $item->numerator / $item->denominator * 100;
                        } else {
                            $resultOld = $item->numerator / $item->denominator;
                        }
                    }
                    $old_value = $resultOld;

                    if ($item->indicator->target_type == 1) {
                        $indicatorList = [45, 46, 47, 48, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64];
                        if (in_array($item->i_id, $indicatorList)) {
                            if ($old_value >= 100) {
                                $result = 100;
                            } else {
                                $result = $old_value;
                            }
                        } else {
                            if ($old_value >= $item->indicator->target) {
                                $item->update(['result' => 100]);
                                $result = 100;
                            } else {
                                $numerator = $item->numerator;
                                $denominator = $item->denominator;
                                if ($numerator == 0 and $denominator == 0) {
                                    $result = 100;
                                } else {
                                    if ($denominator == 0) {
                                        $result = 0;
                                    } else {
                                        if ($item->indicator->is_times == 1) {
                                            $result = $numerator / ($denominator * $item->indicator->target / 100) * 100;
                                        } else {
                                            $result = $numerator / ($denominator * $item->indicator->target / 100);
                                        }
                                    }
                                }
                                if ($result < 0) {
                                    $result = 0;
                                }
                            }
                        }
                        $item->update(['result' => $result]);
                    } else {
                        $indicatorList = [45, 46, 47, 48, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64];
                        if (in_array($item->i_id, $indicatorList)) {
                            if ($old_value >= 100) {
                                $result = 100;
                            } else {
                                $result = $old_value;
                            }
                        } else {
                            if ($old_value < $item->indicator->target) {
                                $item->update(['result' => 100]);
                                $result = 100;
                            } else {
                                $numerator = $item->numerator;
                                $denominator = $item->denominator;
                                $oldResult = $item->result_old;
                                if ($numerator == 0 and $denominator == 0) {
                                    $result = 100;
                                } else {
                                    if ($denominator == 0) {
                                        $result = 0;
                                    } else {
                                        $result = 100 - ((($oldResult - $item->indicator->target) / (100 - $item->indicator->target)) * 100);
                                    }
                                }
                                if ($result < 0) {
                                    $result = 0;
                                }
                            }
                        }
                        $item->update(['result' => $result]);
                    }
                    if ($item->status == 2) {
                        $validated += $result;
                    }
                    $sa += $result;
                }
            }
            $resultValidated = $validated / $indicatorCount;
            $resultSA = $sa / $indicatorCount;
            $subAssessment = SubAssessment::where('name', 'CAKUPAN PENILAIAN KEGIATAN')->where('id',
                $sa_id)->firstOrFail();
            $subAssessment->update(['sub_total_result' => $resultValidated, 'sub_total_sa' => $resultSA]);
        }

        return response()->json(['status' => 'finished']);
    }

    public function kabCirebonAllValid()
    {
        $listSA = SubAssessment::select('sub_assessments.*', 'assessments.year',
            'assessments.type')->join('assessments', 'assessments.id',
            'sub_assessments.a_id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')
            ->whereHas('admins', function ($q) {
                $q->where('region_id', '=', 7);
            })
            ->whereHas('admins.ownRole', function ($q) {
                $q->where('role_id', 5);
            })->where('year', 2024)->where('type', 2)->get();

        foreach ($listSA as $sa) {
            $sa_id = $sa->id;
            $performance = Performance::with('indicator')->where('sa_id', $sa_id)->get();
            foreach ($performance as $item) {
                $item->update(['status' => 2]);
            }
        }

        foreach ($listSA as $sa) {
            $sa->update([
                'total_verified' => $sa->total_filled, 'sub_total_result' => $sa->sub_total_sa,
                'status' => $sa->status_sa
            ]);
        }

        $listSA = SubAssessment::select('sub_assessments.*', 'assessments.year',
            'assessments.type')->join('assessments', 'assessments.id',
            'sub_assessments.a_id')->where('name',
            'MANAGEMENT')
            ->whereHas('admins', function ($q) {
                $q->where('region_id', '=', 7);
            })
            ->whereHas('admins.ownRole', function ($q) {
                $q->where('role_id', 5);
            })->where('year', 2024)->where('type', 2)->get();

        foreach ($listSA as $sa) {
            $sa_id = $sa->id;
            $management = Management::with('indicator')->where('sa_id', $sa_id)->get();
            foreach ($management as $item) {
                $item->update(['status' => 2]);
            }
        }

        foreach ($listSA as $sa) {
            $sa->update([
                'total_verified' => $sa->total_filled, 'sub_total_result' => $sa->sub_total_sa,
                'status' => $sa->status_sa
            ]);
        }
        return response()->json(['status' => 'finished']);
    }

    public function statusOpen()
    {
        ini_set('max_execution_time', 360);
        $listAssessments = Assessment::where('year', 2024)->where('type', 2)->get();
        foreach ($listAssessments as $sa) {
            $sa->update(['is_open' => 0]);
        }
        return response()->json(['status' => 'finished']);

    }

    public function rekapitulasi()
    {
        $admin = Admins::with('ownRole', 'region', 'assessmentsYearOnly')->whereHas('ownRole', function ($q) {
            $q->where('role_id', 5);
        })->orderBy('region_id')->get();
        return view('admin.dinkes.report.rekapitulasi', compact('admin'));
    }
}
