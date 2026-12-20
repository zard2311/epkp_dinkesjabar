<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartSubAssessment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'a_id',
        'sa_id',
        'user_id',
        'cluster_type',
        'cluster_name',
        'total_filled',
        'total_verified',
        'sub_total_result',
        'sub_total_sa',
        'status',
        'status_sa'
    ];
}
