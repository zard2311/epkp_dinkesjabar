<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class DashboardDinkesExport implements FromView
{
    use Exportable;

    public function __construct(
        $region,
        $year,
        $type,
        $statusFilled,
        $spiderManagement,
        $spiderPerformanceCluster2,
        $spiderPerformanceCluster3,
        $spiderPerformanceCluster4,
        $spiderPerformanceCluster5,
        $nilaiAkhirKabKota = null
    ) {
        $this->region = $region;
        $this->year = $year;
        $this->type = $type;
        $this->statusFilled = $statusFilled;
        $this->spiderManagement = $spiderManagement;
        $this->spiderPerformanceCluster2 = $spiderPerformanceCluster2;
        $this->spiderPerformanceCluster3 = $spiderPerformanceCluster3;
        $this->spiderPerformanceCluster4 = $spiderPerformanceCluster4;
        $this->spiderPerformanceCluster5 = $spiderPerformanceCluster5;
        $this->nilaiAkhirKabKota = $nilaiAkhirKabKota;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.dashboard_dinkes', [
            'region'                     => $this->region,
            'year'                       => $this->year,
            'type'                       => $this->type,
            'statusFilled'               => $this->statusFilled,
            'spiderManagement'           => $this->spiderManagement,
            'spiderPerformanceCluster2'  => $this->spiderPerformanceCluster2,
            'spiderPerformanceCluster3'  => $this->spiderPerformanceCluster3,
            'spiderPerformanceCluster4'  => $this->spiderPerformanceCluster4,
            'spiderPerformanceCluster5'  => $this->spiderPerformanceCluster5,
            'nilaiAkhirKabKota'          => $this->nilaiAkhirKabKota,
        ]);
    }
}
