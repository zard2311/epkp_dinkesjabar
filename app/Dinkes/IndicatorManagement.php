<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IndicatorManagement extends Model
{
    use SoftDeletes;

    protected $table = "indicator_managements";

    protected $fillable = [
        'c_id',
        'sc_id',
        'name',
        'orders',
        'value0',
        'value4',
        'value7',
        'value10',
        'document_need'
    ];

    public function category(){
        return $this->belongsTo('App\Dinkes\CategoryManagement', 'c_id' ,'id');
    }

    public function subCategory(){
        return $this->belongsTo('App\Dinkes\SubCategoryManagement', 'sc_id' ,'id');
    }

    public function management(){
        return $this->hasOne('App\Dinkes\Management', 'i_id', 'id');
    }

    public function mgmtKbStrategies()
    {
        return $this->hasMany(RecMgmtKbStrategy::class, 'indicator_mgmt_id', 'id');
    }

    public function mgmtRecommendations()
    {
        return $this->hasMany(RecMgmtRecommendation::class, 'indicator_mgmt_id', 'id');
    }
}
