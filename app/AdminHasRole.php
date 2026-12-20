<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AdminHasRole extends Model
{
    protected $table = "model_has_roles";


    public function role(){
        return $this->belongsTo('App\Role', 'role_id' ,'id');
    }

}
