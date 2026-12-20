<?php

namespace App\Exports;

use App\Dinkes\Performance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use DB;

class PerformancePerPuskesmasExport implements FromView
{
    use Exportable;

    /**
     * @return \Illuminate\Support\Collection
     */

    public function __construct($id, $data, $category, $subAssessment, $partAssessment)
    {
        $headings = [
            'ID - TH Lembar Kerja',
            'PUSKESMAS - KAB/KOTA',
            'NO INDIKATOR',
            'KATEGORI',
            'NAMA - SUB KATEGORI',
            'DESKRIPSI',
            'CARA PERHITUNGAN',
            'DESKRIPSI NUMERATOR',
            'DESKRIPSI DENOMINATOR',
            'TARGET',
            'INPUT NUMERATOR PUSKESMAS',
            'INPUT DENOMINATOR PUSKESMAS',
            'NILAI (%)',
            'DOKUMEN',
            'STATUS',
            'NOTE/CATATAN',
        ];
        $this->headings = $headings;
        $this->id = $id;
        $this->data = $data;
        $this->category = $category;
        $this->subAssessment = $subAssessment;
        $this->partAssessment = $partAssessment;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.performance_per_puskesmas', [
            'data' => $this->data,
            'category' => $this->category,
            'subAssessment' => $this->subAssessment,
            'partAssessment' => $this->partAssessment,
        ]);
    }
}
