<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'year',
        'is_open'
    ];

    /**
     * Penilaian masih menerima input (capaian & rekomendasi).
     */
    public function isInputOpen(): bool
    {
        return (int) $this->is_open === 1;
    }

    public function admins()
    {
        return $this->belongsTo('App\Admins', 'user_id', 'id')->withTrashed()->with('region');
    }

    public function subAssessment()
    {
        return $this->hasMany('App\Dinkes\SubAssessment', 'a_id', 'id')->with('performance', 'management');
    }

    public function subAssessmentManagement()
    {
        return $this->hasMany('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'MANAGEMENT')->with('management');
    }

    public function subAssessmentPerformance()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')->with('partSubAssessment');
    }

    public function management()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'MANAGEMENT')->with('isManagementHasRecommendation');
    }

    public function performance()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')->with('isPerformanceHasRecommendation');
    }

    public function performanceDashboard()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')->orderBy('total_filled',
            'desc');
    }

    public function managementDashboard()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'a_id', 'id')->where('name',
            'MANAGEMENT')->orderBy('total_filled',
            'desc');
    }
}
