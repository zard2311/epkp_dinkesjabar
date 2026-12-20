<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManagementPerRegion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'i_id',
        'c_id',
        'region_id',
        'year',
        'type',
        'total_puskesmas',
        'total_assessment',
        'total_assessment_validated',
        'sum_sa',
        'sum_validated',
        'result_sa_isi',
        'result_sa_all',
        'result_validated_isi',
        'result_validated_all',
    ];

    public function indicator()
    {
        return $this->belongsTo('App\Dinkes\IndicatorManagement', 'i_id', 'id')->with('category', 'subCategory');
    }

    public function region()
    {
        return $this->belongsTo('App\Dinkes\Region', 'region_id', 'id');
    }
}
