<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubCategoryManagement extends Model
{
    use SoftDeletes;
    protected $table = "sub_category_managements";

    public function category(){
        return $this->belongsTo('App\Dinkes\CategoryManagement', 'c_id' ,'id');
    }

    public function indikatorWhere($id){
        return $this->hasMany('App\Dinkes\IndicatorManagement', 'sc_id', 'id')->where('indicator_managements.sc_id',$id);
    }
}
