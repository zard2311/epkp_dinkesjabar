<?php

namespace App\Jobs;

use App\Admins;
use App\Dinkes\Indicator;
use App\Dinkes\PerformancePerRegion;
use App\Dinkes\Region;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class DashboardPerformance implements ShouldQueue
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
        $performanceIndicator = Indicator::with('category')->get();
        $year = 2024;
        $type = 2;
//        LOOP 27 REGION
        foreach ($regions as $region) {

//            CHECK IF PERFORMANCE REGION IS EXIST?
            $perRegion = PerformancePerRegion::where('year', $year)->where('type',
                $type)->where('region_id',
                $region->id)->first();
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
            $admins = Admins::where('region_id', $region->id)->whereHas('ownRole',
                function ($q) {
                    $q->where('role_id', 5);
                })->with([
                'subAssessmentsPerformance' => function ($q) use ($type) {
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
            $perRegions = PerformancePerRegion::with('indicator')->where('year', $year)->where('type',
                $type)->where('region_id',
                $region->id)->get();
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
                            $result = $admin->subAssessmentsPerformance->performance->where('i_id',
                                $perRegion->i_id)->first();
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
    }
}
