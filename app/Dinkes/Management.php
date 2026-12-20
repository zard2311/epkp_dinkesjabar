<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Management extends Model
{
    use SoftDeletes;

    protected $table = "managements";

    protected $fillable = [
        'a_id',
        'sa_id',
        'user_id',
        'i_id',
        'value',
        'document',
        'status',
        'is_nonactive',
        'document_link',
        'note'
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
        return $this->belongsTo('App\Dinkes\IndicatorManagement', 'i_id', 'id')->with('category', 'subCategory');
    }

    public function subAssessment()
    {
        return $this->belongsTo('App\Dinkes\SubAssessment', 'sa_id', 'id');
    }

    public function mgmtVerifierLogs()
    {
        return $this->hasMany(RecMgmtVerifierLog::class, 'management_id');
    }
}
