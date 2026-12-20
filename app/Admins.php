<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admins extends Authenticatable
{
    use HasRoles;
    use SoftDeletes;

    /** Nama guard harus sama dengan key di config/auth.php (bukan nama provider). */
    protected $guard = 'admin';
    protected $guard_name = 'admin';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'address', 'password', 'region_id', 'img', 'code'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function region()
    {
        return $this->belongsTo('App\Dinkes\Region', 'region_id', 'id');
    }

    public function ownRole()
    {
        return $this->hasOne('App\AdminHasRole', 'model_id', 'id')->with('role');
    }

    public function assessments()
    {
        return $this->hasMany('App\Dinkes\Assessment', 'user_id', 'id')->where('year', 2024)->with('performance',
            'management');
    }

//    DASHBOARD
    public function subAssessmentsPerformance()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'user_id', 'id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')->orderBy('total_filled',
            'desc')->with('assessment', 'performance');
    }

    public function subAssessmentsManagement()
    {
        return $this->hasOne('App\Dinkes\SubAssessment', 'user_id', 'id')->where('name',
            'MANAGEMENT')->orderBy('total_filled',
            'desc')->with('assessment', 'management');
    }

    public function allSubAssessmentsPerformance() //laporan tahunan di dashboard kab/kota
    {
        return $this->hasMany('App\Dinkes\SubAssessment', 'user_id', 'id')->where('name',
            'CAKUPAN PENILAIAN KEGIATAN')->with('assessment', 'performance');
    }

    public function allSubAssessmentsManagement()
    {
        return $this->hasMany('App\Dinkes\SubAssessment', 'user_id', 'id')->where('name',
            'MANAGEMENT')->with('assessment', 'management');
    }

    public function assessmentsDashboard()
    {
        return $this->hasMany('App\Dinkes\Assessment', 'user_id', 'id')->with('performanceDashboard',
            'managementDashboard');
    }

    public function assessmentsYearOnly()
    {
        return $this->hasOne('App\Dinkes\Assessment', 'user_id', 'id')->where('type', 2)->where('year',
            2025)->with('performance',
            'management');
    }
}
