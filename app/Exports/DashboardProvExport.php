<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class DashboardProvExport implements FromView
{
    use Exportable;

    public $year;
    public $type;
    public $statusFilled;
    public $spiderPerformance;
    public $spiderManagement;
    public $performanceAll;
    public $managementAll;

    public function __construct(
        $year,
        $type,
        $statusFilled,
        $spiderPerformance,
        $spiderManagement,
        $performanceAll,
        $managementAll
    ) {
        $this->year = $year;
        $this->type = $type;
        $this->statusFilled = $statusFilled;
        $this->spiderPerformance = $spiderPerformance;
        $this->spiderManagement = $spiderManagement;
        $this->performanceAll = $performanceAll;
        $this->managementAll = $managementAll;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.dashboard_prov', [
            'year'               => $this->year,
            'type'               => $this->type,
            'statusFilled'       => $this->statusFilled,
            'spiderPerformance'  => $this->spiderPerformance,
            'spiderManagement'   => $this->spiderManagement,
            'performanceAll'     => $this->performanceAll,
            'managementAll'      => $this->managementAll,
        ]);
    }
}
