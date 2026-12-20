<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class DashboardPuskesmasExport implements FromView
{
    use Exportable;

    public function __construct(
        $admin,
        $year,
        $type,
        $spiderManagement,
        $spiderPerformanceCluster2,
        $spiderPerformanceCluster3,
        $spiderPerformanceCluster4,
        $spiderPerformanceCluster5,
        $nilaiAkhirPuskesmas = null
    ) {
        $this->admin = $admin;
        $this->year = $year;
        $this->type = $type;
        $this->spiderManagement = $spiderManagement;
        $this->spiderPerformanceCluster2 = $spiderPerformanceCluster2;
        $this->spiderPerformanceCluster3 = $spiderPerformanceCluster3;
        $this->spiderPerformanceCluster4 = $spiderPerformanceCluster4;
        $this->spiderPerformanceCluster5 = $spiderPerformanceCluster5;
        $this->nilaiAkhirPuskesmas = $nilaiAkhirPuskesmas;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.dashboard_puskesmas', [
            'admin'                    => $this->admin,
            'year'                     => $this->year,
            'type'                     => $this->type,
            'spiderManagement'         => $this->spiderManagement,
            'spiderPerformanceCluster2' => $this->spiderPerformanceCluster2,
            'spiderPerformanceCluster3' => $this->spiderPerformanceCluster3,
            'spiderPerformanceCluster4' => $this->spiderPerformanceCluster4,
            'spiderPerformanceCluster5' => $this->spiderPerformanceCluster5,
            'nilaiAkhirPuskesmas'      => $this->nilaiAkhirPuskesmas,
        ]);
    }
}
