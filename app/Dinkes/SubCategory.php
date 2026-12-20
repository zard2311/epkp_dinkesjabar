<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubCategory extends Model
{
    use SoftDeletes;

    public function category(){
        return $this->belongsTo('App\Dinkes\Category', 'c_id' ,'id')->withTrashed();
    }

    public function indikatorWhere($id){
        return $this->hasMany('App\Dinkes\Indicator', 'sc_id', 'id')->where('indicators.sc_id',$id);
    }
}
