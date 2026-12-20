<?php

namespace App\Dinkes;

use Illuminate\Database\Eloquent\Model;

class RecMgmtVerifierLog extends Model
{
    protected $table = 'rec_mgmt_verifier_log';

    public $timestamps = false;

    protected $fillable = [
        'management_id',
        'verifier_admin_id',
        'puskesmas_admin_id',
        'skor_value',
        'urgency_level',
        'selected_rec_id',
        'rendered_text',
        'action',
    ];

    public function management()
    {
        return $this->belongsTo(Management::class, 'management_id');
    }

    public function recommendation()
    {
        return $this->belongsTo(RecMgmtRecommendation::class, 'selected_rec_id');
    }
}
