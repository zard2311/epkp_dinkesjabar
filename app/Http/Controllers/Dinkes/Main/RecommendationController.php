<?php

namespace App\Http\Controllers\Dinkes\Main;

use App\Dinkes\Assessment;
use App\Dinkes\Management;
use App\Dinkes\Performance;
use App\Http\Controllers\Controller;
use App\Services\Recommendation\VerifierLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RecommendationController
 *
 * HTTP layer untuk simpan rekomendasi verifikator (Path C).
 *
 * Endpoint:
 *   POST /recommendation/save — Simpan rekomendasi + audit rec_verifier_log
 */
class RecommendationController extends Controller
{
    /**
     * POST /recommendation/save
     *
     * Simpan rekomendasi yang dipilih/diedit verifikator.
     * Menghitung quality_score secara otomatis di backend.
     * Mencatat audit ke rec_verifier_log.
     */
    public function save(Request $request)
    {
        try {
            $blocked = $this->blockedIfAssessmentClosedResponse($request);
            if ($blocked) {
                return $blocked;
            }

            $text = trim((string)$request->input('final_recommendation', ''));

            if ($text === '') {
                $text = trim((string)$request->input('recomendation', ''));
            }

            $allowEmpty = config('epkp.governance.allow_empty_save', true);
            if ($text === '' && !$allowEmpty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rekomendasi kosong',
                ]);
            }

            $performanceId = $request->input('performance_id');
            $cluster       = (int)$request->input('cluster', 0);
            $i_id          = null;
            $sa_id         = null;
            $a_id          = null;

            if ($performanceId) {
                $performanceId = (int)$performanceId;
                $record = Performance::find($performanceId);

                if (!$record) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Performance record not found',
                    ]);
                }

                $i_id  = (int)$record->i_id;
                $sa_id = (int)$record->sa_id;
                $a_id  = (int)$record->a_id;

                if ($cluster === 0) {
                    $cluster = 2;
                }
            } else {
                $encIId  = $request->input('i_id');
                $encSaId = $request->input('sa_id');
                $encAId  = $request->input('a_id');

                if (empty($encIId) || empty($encSaId) || empty($encAId)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Missing required parameters (performance_id or i_id/sa_id/a_id)',
                    ]);
                }

                $i_id  = (int)Crypt::decryptString($encIId);
                $sa_id = (int)Crypt::decryptString($encSaId);
                $a_id  = (int)Crypt::decryptString($encAId);

                if (!in_array($cluster, [1, 2, 3, 4, 5], true)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid cluster',
                    ]);
                }
            }

            if ($cluster === 1) {
                $record = Management::where('i_id', $i_id)
                    ->where('sa_id', $sa_id)
                    ->where('a_id', $a_id)
                    ->first();

                if (!$record) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Management record not found',
                    ]);
                }

                if (!Schema::hasColumn('managements', 'recomendation')) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kolom recomendation belum ada pada tabel managements',
                    ]);
                }

                $performanceId = (int) $record->id;
            } else {
                if ($performanceId) {
                    $record = Performance::find($performanceId);
                } else {
                    $record = Performance::where('i_id', $i_id)
                        ->where('sa_id', $sa_id)
                        ->where('a_id', $a_id)
                        ->first();
                }

                if (!$record) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Performance record not found',
                    ]);
                }

                $performanceId = (int) $record->id;
            }

            $previousText = trim((string) ($record->recomendation ?? ''));
            if ($previousText !== $text) {
                $record->recomendation = $text;
                $record->save();
            }

            $qualityScore = $this->calculateQualityScore($text);

            $verifierLogId = null;
            if ($cluster === 1) {
                $mgmtSvc = app(\App\Services\Recommendation\RekomendMgmtService::class);
                $selectedRecId = $request->input('selected_rec_id');
                $selectedRecId = $selectedRecId !== null && $selectedRecId !== '' ? (int) $selectedRecId : null;
                $originalCardText = (string) $request->input('original_card_text', '');
                $skor = (int) ($record->value ?? 0);

                $action = 'MANUAL_EDIT';
                if ($selectedRecId && $originalCardText !== '' && trim($text) === trim($originalCardText)) {
                    $action = 'AI_SUGGEST';
                } elseif ($selectedRecId && $originalCardText !== '' && trim($text) !== trim($originalCardText)) {
                    $action = 'MANUAL_EDIT';
                } elseif (trim($text) === '') {
                    $action = 'REJECT';
                }

                $log = $mgmtSvc->logVerifierAction(
                    (int) $record->id,
                    $skor,
                    $selectedRecId,
                    $text,
                    $action
                );
                $verifierLogId = (int) $log->id;
            } elseif ($cluster !== 1 && $performanceId) {
                $logSvc = app(VerifierLogService::class);
                $selectedRecId = $request->input('selected_rec_id');
                $originalCardText = $request->input('original_card_text');
                $action = $logSvc->detectAction($selectedRecId, $text, $originalCardText);

                $puskesmasAdminId = $request->input('puskesmas_id');
                if (!$puskesmasAdminId && $sa_id) {
                    $puskesmasAdminId = (int) DB::table('sub_assessments')
                        ->where('id', $sa_id)
                        ->value('user_id');
                }

                $urgencyLevel = $request->input('urgency_snapshot', 'RENDAH');
                if (!in_array($urgencyLevel, ['TINGGI', 'SEDANG', 'RENDAH'], true)) {
                    $urgencyLevel = 'RENDAH';
                }

                $verifierLogId = $logSvc->log([
                    'performance_id' => $performanceId,
                    'puskesmas_admin_id' => $puskesmasAdminId,
                    'urgency_level' => $urgencyLevel,
                    'selected_rec_id' => $selectedRecId,
                    'rendered_text' => $text,
                    'action' => $action,
                ]);
            }

            return response()->json([
                'success'       => true,
                'log_id'        => $verifierLogId,
                'quality_score' => $qualityScore,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function blockedIfAssessmentClosedResponse(Request $request)
    {
        $aId = $this->resolveAssessmentIdFromRequest($request);
        if ($aId === null) {
            return null;
        }

        $assessment = Assessment::find($aId);
        if ($assessment && $assessment->isInputOpen()) {
            return null;
        }

        return response()->json([
            'success' => false,
            'message' => 'Penilaian sudah ditutup (CLOSED). Rekomendasi tidak dapat diubah.',
        ], 403);
    }

    private function resolveAssessmentIdFromRequest(Request $request)
    {
        $performanceId = $request->input('performance_id');
        if ($performanceId) {
            $record = Performance::find((int) $performanceId);
            return $record ? (int) $record->a_id : null;
        }

        $encAId = $request->input('a_id');
        if ($encAId === null || $encAId === '') {
            return null;
        }

        try {
            return (int) Crypt::decryptString($encAId);
        } catch (\Throwable $e) {
            return is_numeric($encAId) ? (int) $encAId : null;
        }
    }

    private function calculateQualityScore($text)
    {
        if (trim($text) === '') {
            return 0.0;
        }

        $lower = strtolower($text);
        $score = 0;

        if (preg_match('/\b(lakukan|tingkatkan|optimalkan|koordinasi|sosialisasi|pastikan|laksanakan|perkuat|dorong|percepat)\b/i', $lower)) {
            $score += 1;
        }

        if (preg_match('/\b(target|capaian|persen)\b|%/i', $lower)) {
            $score += 1;
        }

        if (preg_match('/\b(monitor|evaluasi|laporan|triwulan|berkala)\b/i', $lower)) {
            $score += 1;
        }

        if (preg_match('/\b(kader|lintas\s+sektor|jejaring|koordinasi|puskesmas)\b/i', $lower)) {
            $score += 1;
        }

        $wordCount = count(preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY));
        if ($wordCount < 15) {
            $score -= 1;
        }

        $genericPatterns = [
            '/^pertahankan\s+capaian\.?$/i',
            '/^tingkatkan\s+kinerja\.?$/i',
            '/^lakukan\s+evaluasi\.?$/i',
            '/^segera\s+tindak\s+lanjuti\.?$/i',
            '/^perlu\s+ditingkatkan\.?$/i',
        ];

        $trimmed = trim($lower);
        foreach ($genericPatterns as $pattern) {
            if (preg_match($pattern, $trimmed)) {
                $score -= 1;
                break;
            }
        }

        return (float)max($score, 0);
    }
}
