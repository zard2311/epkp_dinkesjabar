<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class RecMgmtKbStrategy extends Model
{
    protected $table = 'rec_mgmt_kb_strategies';

    protected $fillable = [
        'kb_row_id',
        'indicator_mgmt_id',
        'scenario_num',
        'root_cause_label',
        'strategy_name',
        'domain',
        'subdomain',
        'intervention_family',
        'care_trigger',
        'operational_flow',
        'cluster',
    ];

    public function indicator()
    {
        return $this->belongsTo(IndicatorManagement::class, 'indicator_mgmt_id', 'id');
    }

    public function recommendations()
    {
        return $this->hasMany(RecMgmtRecommendation::class, 'kb_strategy_id');
    }
}
