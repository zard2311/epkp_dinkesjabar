<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryManagement extends Model
{
    use SoftDeletes;

    protected $table = "category_managements";

    public function indikator(){
        return $this->hasMany('App\Dinkes\IndicatorManagement', 'c_id', 'id');
    }
    public function indikatorWhere($id){
        return $this->hasMany('App\Dinkes\IndicatorManagement', 'c_id', 'id')->where('indicator_managements.c_id',$id);
    }
    public function subCategoryWhere($id){
        return $this->hasMany('App\Dinkes\SubCategoryManagement', 'c_id', 'id')->where('sub_category_managements.c_id',$id);
    }
}
