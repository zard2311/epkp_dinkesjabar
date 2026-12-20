<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Performance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'a_id',
        'sa_id',
        'user_id',
        'i_id',
        'numerator',
        'numerator_input',   // nilai murni per-TW yang diinput user (sebelum dikumulatifkan)
        'denominator',
        'result',
        'result_old',
        'recomendation',
        'note',
        'status',
        'is_nonactive',
        'document',
        'document_link',
    ];

    public function admins()
    {
        return $this->belongsTo('App\Admins', 'user_id', 'id');
    }

    public function assessment()
    {
        return $this->belongsTo('App\Dinkes\Assessment', 'a_id', 'id');
    }

    public function indicator()
    {
        return $this->belongsTo('App\Dinkes\Indicator', 'i_id', 'id')->with('category', 'subCategory');
    }

    public function subAssessment()
    {
        return $this->belongsTo('App\Dinkes\SubAssessment', 'sa_id', 'id');
    }
}
