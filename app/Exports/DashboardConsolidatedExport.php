<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class DashboardConsolidatedExport implements FromView
{
    use Exportable;

    public $year;
    public $type;
    public $admin;
    public $region;
    public $statusFilled;
    public $spiderPerformance;
    public $spiderManagement;
    public $performanceAll;
    public $managementAll;
    public $nilaiAkhirKabKota;
    public $nilaiAkhirPuskesmas;
    public $spiderPerformanceCluster2;
    public $spiderPerformanceCluster3;
    public $spiderPerformanceCluster4;
    public $spiderPerformanceCluster5;
    public $top10Rank;
    public $top10Cluster1;
    public $top10Cluster2;
    public $top10Cluster3;
    public $top10Cluster4;
    public $top10Cluster5;
    public $top10Overall;
    public $puskesmasTrends;
    public $puskesmasPerformanceTrends;
    public $managementIndikatorSummary;
    public $klaster2IndikatorSummary;
    public $klaster3IndikatorSummary;
    public $klaster4IndikatorSummary;
    public $klaster5IndikatorSummary;
    public $revisedIndicators;

    public function __construct(
        $year,
        $type,
        $admin,
        $region,
        $statusFilled,
        $spiderPerformance,
        $spiderManagement,
        $performanceAll,
        $managementAll,
        $nilaiAkhirKabKota,
        $nilaiAkhirPuskesmas,
        $spiderPerformanceCluster2,
        $spiderPerformanceCluster3,
        $spiderPerformanceCluster4,
        $spiderPerformanceCluster5,
        $top10Rank,
        $top10Cluster1,
        $top10Cluster2,
        $top10Cluster3,
        $top10Cluster4,
        $top10Cluster5,
        $top10Overall,
        $puskesmasTrends,
        $puskesmasPerformanceTrends,
        $managementIndikatorSummary,
        $klaster2IndikatorSummary,
        $klaster3IndikatorSummary,
        $klaster4IndikatorSummary,
        $klaster5IndikatorSummary,
        $revisedIndicators
    ) {
        $this->year = $year;
        $this->type = $type;
        $this->admin = $admin;
        $this->region = $region;
        $this->statusFilled = $statusFilled;
        $this->spiderPerformance = $spiderPerformance;
        $this->spiderManagement = $spiderManagement;
        $this->performanceAll = $performanceAll;
        $this->managementAll = $managementAll;
        $this->nilaiAkhirKabKota = $nilaiAkhirKabKota;
        $this->nilaiAkhirPuskesmas = $nilaiAkhirPuskesmas;
        $this->spiderPerformanceCluster2 = $spiderPerformanceCluster2;
        $this->spiderPerformanceCluster3 = $spiderPerformanceCluster3;
        $this->spiderPerformanceCluster4 = $spiderPerformanceCluster4;
        $this->spiderPerformanceCluster5 = $spiderPerformanceCluster5;
        $this->top10Rank = $top10Rank;
        $this->top10Cluster1 = $top10Cluster1;
        $this->top10Cluster2 = $top10Cluster2;
        $this->top10Cluster3 = $top10Cluster3;
        $this->top10Cluster4 = $top10Cluster4;
        $this->top10Cluster5 = $top10Cluster5;
        $this->top10Overall = $top10Overall;
        $this->puskesmasTrends = $puskesmasTrends;
        $this->puskesmasPerformanceTrends = $puskesmasPerformanceTrends;
        $this->managementIndikatorSummary = $managementIndikatorSummary;
        $this->klaster2IndikatorSummary = $klaster2IndikatorSummary;
        $this->klaster3IndikatorSummary = $klaster3IndikatorSummary;
        $this->klaster4IndikatorSummary = $klaster4IndikatorSummary;
        $this->klaster5IndikatorSummary = $klaster5IndikatorSummary;
        $this->revisedIndicators = $revisedIndicators;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.dashboard_consolidated', [
            'year'               => $this->year,
            'type'               => $this->type,
            'admin'              => $this->admin,
            'region'             => $this->region,
            'statusFilled'       => $this->statusFilled,
            'spiderPerformance'  => $this->spiderPerformance,
            'spiderManagement'   => $this->spiderManagement,
            'performanceAll'     => $this->performanceAll,
            'managementAll'      => $this->managementAll,
            'nilaiAkhirKabKota'  => $this->nilaiAkhirKabKota,
            'nilaiAkhirPuskesmas'=> $this->nilaiAkhirPuskesmas,
            'spiderPerformanceCluster2'  => $this->spiderPerformanceCluster2,
            'spiderPerformanceCluster3'  => $this->spiderPerformanceCluster3,
            'spiderPerformanceCluster4'  => $this->spiderPerformanceCluster4,
            'spiderPerformanceCluster5'  => $this->spiderPerformanceCluster5,
            'top10Rank'              => $this->top10Rank,
            'top10Cluster1'          => $this->top10Cluster1,
            'top10Cluster2'          => $this->top10Cluster2,
            'top10Cluster3'          => $this->top10Cluster3,
            'top10Cluster4'          => $this->top10Cluster4,
            'top10Cluster5'          => $this->top10Cluster5,
            'top10Overall'           => $this->top10Overall,
            'puskesmasTrends'        => $this->puskesmasTrends,
            'puskesmasPerformanceTrends'=> $this->puskesmasPerformanceTrends,
            'managementIndikatorSummary'=> $this->managementIndikatorSummary,
            'klaster2IndikatorSummary'=> $this->klaster2IndikatorSummary,
            'klaster3IndikatorSummary'=> $this->klaster3IndikatorSummary,
            'klaster4IndikatorSummary'=> $this->klaster4IndikatorSummary,
            'klaster5IndikatorSummary'=> $this->klaster5IndikatorSummary,
            'revisedIndicators'      => $this->revisedIndicators,
        ]);
    }
}