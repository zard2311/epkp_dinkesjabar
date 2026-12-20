<?php

namespace App\Services\Recommendation;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * VerifierLogService (Patch 5).
 *
 * Writes audit rows into rec_verifier_log when verifikator submits the
 * recommendation form. Schema confirmed from DESCRIBE:
 *
 *   rec_verifier_log:
 *     id, performance_id, verifier_admin_id, puskesmas_admin_id,
 *     urgency_level, selected_rec_id, rendered_text,
 *     action enum('AI_SUGGEST','MANUAL_EDIT','REJECT'), created_at
 *
 * Action mapping (UX ↔ DB):
 *   - User clicks "✅ Gunakan Ini" (uses card as-is)        → AI_SUGGEST
 *   - User clicks "Gunakan Ini" then edits the textarea     → MANUAL_EDIT
 *   - User clicks "❌ Lewati semua" (types from scratch)     → REJECT
 *   - User skips load button entirely (manual entry)        → REJECT (no card used)
 */
class VerifierLogService
{
    const ACTION_AI_SUGGEST = 'AI_SUGGEST';
    const ACTION_MANUAL_EDIT = 'MANUAL_EDIT';
    const ACTION_REJECT = 'REJECT';

    /**
     * Record one verifier action.
     *
     * @param  array  $data {
     *   performance_id: int,
     *   puskesmas_admin_id: int,
     *   urgency_level: 'TINGGI'|'SEDANG'|'RENDAH',
     *   selected_rec_id?: int|null,
     *   rendered_text: string,
     *   action: 'AI_SUGGEST'|'MANUAL_EDIT'|'REJECT'
     * }
     * @return int inserted log id
     */
    public function log(array $data)
    {
        $verifierId = Auth::check() ? (int)Auth::id() : null;

        $id = DB::table('rec_verifier_log')->insertGetId([
            'performance_id' => (int)$data['performance_id'],
            'verifier_admin_id' => $verifierId,
            'puskesmas_admin_id' => isset($data['puskesmas_admin_id']) ? (int)$data['puskesmas_admin_id'] : null,
            'urgency_level' => $data['urgency_level'],
            'selected_rec_id' => isset($data['selected_rec_id']) && $data['selected_rec_id'] ? (int)$data['selected_rec_id'] : null,
            'rendered_text' => (string)$data['rendered_text'],
            'action' => $data['action'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return (int)$id;
    }

    /**
     * Helper: detect action automatically.
     *
     * @param  int|null  $selectedRecId  rec_recommendations.id if a card was clicked
     * @param  string  $finalText  textarea final value
     * @param  string|null  $originalCardText  the card's rendered text (before edit)
     */
    public function detectAction($selectedRecId, $finalText, $originalCardText = null)
    {
        if ($selectedRecId === null || (int)$selectedRecId <= 0) {
            return self::ACTION_REJECT;
        }
        if ($originalCardText !== null && trim($finalText) !== trim($originalCardText)) {
            return self::ACTION_MANUAL_EDIT;
        }
        return self::ACTION_AI_SUGGEST;
    }

    /**
     * Analytics helper: adoption stats per period.
     */
    public function getAdoptionStats($yearStart = null, $yearEnd = null)
    {
        $q = DB::table('rec_verifier_log')
            ->select('action', DB::raw('COUNT(*) as cnt'))
            ->groupBy('action');

        if ($yearStart) {
            $q->where('created_at', '>=', $yearStart . '-01-01 00:00:00');
        }
        if ($yearEnd) {
            $q->where('created_at', '<=', $yearEnd . '-12-31 23:59:59');
        }

        $rows = $q->get();
        $out = ['AI_SUGGEST' => 0, 'MANUAL_EDIT' => 0, 'REJECT' => 0, 'total' => 0];
        foreach ($rows as $r) {
            $out[$r->action] = (int)$r->cnt;
            $out['total'] += (int)$r->cnt;
        }
        $out['adoption_rate'] = $out['total'] > 0
            ? ($out['AI_SUGGEST'] + $out['MANUAL_EDIT']) / $out['total']
            : 0.0;
        return $out;
    }
}
