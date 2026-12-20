<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class RecMgmtRecommendation extends Model
{
    protected $table = 'rec_mgmt_recommendations';

    protected $fillable = [
        'indicator_mgmt_id',
        'urgency_level',
        'rec_rank',
        'kb_strategy_id',
        'cosine_score',
        'skor_trigger',
        'recommendation_text_short',
        'recommendation_text_full',
        'version_id',
    ];

    public function kbStrategy()
    {
        return $this->belongsTo(RecMgmtKbStrategy::class, 'kb_strategy_id');
    }

    public function version()
    {
        return $this->belongsTo(RecModelVersion::class, 'version_id');
    }

    public function indicator()
    {
        return $this->belongsTo(IndicatorManagement::class, 'indicator_mgmt_id', 'id');
    }

    public function verifierLogs()
    {
        return $this->hasMany(RecMgmtVerifierLog::class, 'selected_rec_id');
    }
}
