<?php

namespace App\Exports;

use App\Dinkes\Performance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use DB;

class ManagementPerPuskesmasExport implements FromView
{
    use Exportable;
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($id,$data,$category,$subAssessment)
    {
        $this->id = $id;
        $this->data = $data;
        $this->category = $category;
        $this->subAssessment = $subAssessment;
    }

    public function view(): View
    {
        return view('admin.dinkes.export.management_per_puskesmas', [
            'data' => $this->data,
            'category' => $this->category,
            'subAssessment' => $this->subAssessment,
        ]);
    }
}
