<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Indicator extends Model
{
    use SoftDeletes;

    protected $table = "indicators";

    protected $fillable = [
        'c_id',
        'sc_id',
        'name',
        'desc',
        'target',
        'target_type',
        'desc_numerator',
        'desc_denominator',
        'unit',
        'orders',
        'document_need',
        'is_times',
        'is_cumulative_numerator',
        'cluster',
        'exclude_conversion'
    ];

    public function category()
    {
        return $this->belongsTo('App\Dinkes\Category', 'c_id', 'id');
    }

    public function subCategory()
    {
        return $this->belongsTo('App\Dinkes\SubCategory', 'sc_id', 'id');
    }

    public function performance()
    {
        return $this->hasOne('App\Dinkes\Performance', 'i_id', 'id');
    }

}
