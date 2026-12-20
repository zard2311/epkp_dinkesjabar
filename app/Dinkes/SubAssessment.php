<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubAssessment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'a_id',
        'user_id',
        'name',
        'total_filled',
        'total_verified',
        'sub_total_result',
        'sub_total_not_verified',
        'sub_total_sa',
        'status'
    ];

    public function admins()
    {
        return $this->belongsTo('App\Admins', 'user_id', 'id')->with('ownRole');
    }

    public function assessment()
    {
        return $this->belongsTo('App\Dinkes\Assessment', 'a_id', 'id');
    }

    public function performance()
    {
        // §5: whereNull eksplisit agar soft-deleted rows tidak muncul ganda di laporan
        return $this->hasMany('App\Dinkes\Performance', 'sa_id', 'id')
            ->whereNull('performances.deleted_at')
            ->with('indicator');
    }

    public function management()
    {
        // §5: whereNull eksplisit agar soft-deleted rows tidak muncul ganda di laporan
        return $this->hasMany('App\Dinkes\Management', 'sa_id', 'id')
            ->whereNull('managements.deleted_at')
            ->with('indicator');
    }

    public function isPerformanceHasRecommendation()
    {
        return $this->hasOne('App\Dinkes\Performance', 'sa_id', 'id')->where('recomendation', '!=', null);
    }

    public function isManagementHasRecommendation()
    {
        return $this->hasOne('App\Dinkes\Management', 'sa_id', 'id')->where('recomendation', '!=', null);
    }

    public function partSubAssessment()
    {
        return $this->hasMany('App\Dinkes\PartSubAssessment', 'sa_id', 'id');
    }
}
