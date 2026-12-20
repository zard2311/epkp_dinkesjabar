<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class RecModelVersion extends Model
{
    protected $table = 'rec_model_versions';

    public $timestamps = false;

    protected $fillable = [
        'cluster_scope',
        'version_label',
        'pipeline_config',
        'kb_master_hash',
        'total_scenarios',
        'total_vocabulary',
        'threshold_value',
        'is_active',
        'activated_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'threshold_value' => 'float',
        'activated_at' => 'datetime',
    ];

    public function scopeCluster1($query)
    {
        return $query->where('cluster_scope', '1');
    }

    public function scopeCluster25($query)
    {
        return $query->where('cluster_scope', '2-5');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function mgmtRecommendations()
    {
        return $this->hasMany(RecMgmtRecommendation::class, 'version_id');
    }
}
