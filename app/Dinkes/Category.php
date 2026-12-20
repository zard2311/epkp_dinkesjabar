<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    public function indikator(){
        return $this->hasMany('App\Dinkes\Indicator', 'c_id', 'id');
    }
    public function indikatorWhere($id){
        return $this->hasMany('App\Dinkes\Indicator', 'c_id', 'id')->where('indicators.c_id',$id);
    }
    public function subCategoryWhere($id){
        return $this->hasMany('App\Dinkes\SubCategory', 'c_id', 'id')->where('sub_categories.c_id',$id);
    }
}
