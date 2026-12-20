<?php

namespace App\Jobs;

use App\Admins;
use App\Dinkes\IndicatorManagement;
use App\Dinkes\ManagementPerRegion;
use App\Dinkes\Region;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class DashboardManagement implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $regions = Region::all();
        $managementIndicator = IndicatorManagement::with('category')->get();
        $year = 2024;
        $type = 2;
//        LOOP 27 REGION
        foreach ($regions as $region) {

//            CHECK IF PERFORMANCE REGION IS EXIST?
            $perRegion = ManagementPerRegion::where('year', $year)->where('type',
                $type)->where('region_id',
                $region->id)->first();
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
            $admins = Admins::where('region_id', $region->id)->whereHas('ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                })->with([
                'subAssessmentsManagement' => function ($q) use ($type) {
                    $q->whereHas('assessment',
                        function ($q) use ($type) {
                            $q->where('year', 2024);
                            $q->where('type', $type);
                            $q->where('deleted_at', null);
                        });
                }
            ])->get();
            $arr = [];

//            GET ALL PERFORMANCE PER REGION ON THAT REGION
            $perRegions = ManagementPerRegion::with('indicator')->where('year', $year)->where('type',
                $type)->where('region_id',
                $region->id)->get();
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
                            $result = $admin->subAssessmentsManagement->management->where('i_id',
                                $perRegion->i_id)->first();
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
    }
}
