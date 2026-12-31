<?php

namespace App\Http\Controllers;

use App\Services\Recommendation\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * RecommendationController
 * ========================
 * HTTP endpoints untuk rendering & retrieval narasi rekomendasi.
 *
 * Endpoints:
 *   GET  /recommendations/puskesmas/{puskesmasId}/indicator/{indicatorId}
 *        — Single indicator detail page (HTML / JSON)
 *   GET  /recommendations/puskesmas/{puskesmasId}
 *        — Full puskesmas dashboard (all non-manajemen indicators)
 *   GET  /api/recommendations/{puskesmasId}/{indicatorId}
 *        — JSON API for AJAX/SPA consumption
 */
class RecommendationController extends Controller
{
    protected RecommendationService $service;

    public function __construct(RecommendationService $service)
    {
        $this->service = $service;
    }

    /**
     * Single indicator detail page.
     * Route: GET /recommendations/puskesmas/{puskesmasId}/indicator/{indicatorId}
     */
    public function showIndicator(Request $request, int $puskesmasId, int $indicatorId)
    {
        $this->authorizePuskesmasAccess($puskesmasId);

        $year = (int) $request->input('year', date('Y'));
        $triwulan = (int) $request->input('triwulan', $this->currentTriwulan());
        $versionLabel = $request->input('version', 'v2_2026q2');

        $result = $this->service->getRecommendations(
            $puskesmasId, $indicatorId, $year, $triwulan, $versionLabel
        );

        // Add puskesmas info for header
        $puskesmas = DB::table('admins')
            ->where('id', $puskesmasId)
            ->first(['id', 'name']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'puskesmas' => $puskesmas,
                'year' => $year,
                'triwulan' => $triwulan,
                'version' => $versionLabel,
                'recommendation' => $result,
            ]);
        }

        return view('recommendations.show', [
            'puskesmas' => $puskesmas,
            'year' => $year,
            'triwulan' => $triwulan,
            'versionLabel' => $versionLabel,
            'result' => $result,
        ]);
    }

    /**
     * Full puskesmas dashboard.
     * Route: GET /recommendations/puskesmas/{puskesmasId}
     */
    public function showPuskesmas(Request $request, int $puskesmasId)
    {
        $this->authorizePuskesmasAccess($puskesmasId);

        $year = (int) $request->input('year', date('Y'));
        $triwulan = (int) $request->input('triwulan', $this->currentTriwulan());
        $clusterFilter = $request->input('cluster'); // optional: 2|3|4|5
        $versionLabel = $request->input('version', 'v2_2026q2');

        $puskesmas = DB::table('admins')
            ->where('id', $puskesmasId)
            ->first(['id', 'name']);

        if (!$puskesmas) {
            abort(404, 'Puskesmas tidak ditemukan');
        }

        // Get all non-manajemen indicators (optionally filtered by cluster)
        $indicatorsQuery = DB::table('indicators')
            ->select('id', 'name', 'cluster', 'target', 'target_type', 'orders')
            ->whereNull('deleted_at')
            ->where('cluster', '!=', 1);
        if ($clusterFilter !== null && $clusterFilter !== '') {
            $indicatorsQuery->where('cluster', (int) $clusterFilter);
        }
        $indicators = $indicatorsQuery->orderBy('cluster')->orderBy('orders')->orderBy('id')->get();

        // Compose recommendations per indicator
        $recommendations = [];
        $stats = ['total' => 0, 'with_narrative' => 0, 'skipped' => 0, 'by_urgency' => ['TINGGI' => 0, 'SEDANG' => 0, 'RENDAH' => 0]];
        foreach ($indicators as $ind) {
            $r = $this->service->getRecommendations(
                $puskesmasId, (int) $ind->id, $year, $triwulan, $versionLabel
            );
            $recommendations[$ind->id] = $r;
            $stats['total']++;
            if ($r['skipped']) {
                $stats['skipped']++;
            } else {
                $stats['with_narrative']++;
                $stats['by_urgency'][$r['urgency']] = ($stats['by_urgency'][$r['urgency']] ?? 0) + 1;
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'puskesmas' => $puskesmas, 'year' => $year, 'triwulan' => $triwulan,
                'cluster_filter' => $clusterFilter, 'stats' => $stats,
                'recommendations' => $recommendations,
            ]);
        }

        return view('recommendations.puskesmas', compact(
            'puskesmas', 'year', 'triwulan', 'versionLabel', 'clusterFilter',
            'indicators', 'recommendations', 'stats'
        ));
    }

    /**
     * JSON-only API endpoint for SPA/AJAX consumption.
     */
    public function apiShow(int $puskesmasId, int $indicatorId, Request $request)
    {
        $this->authorizePuskesmasAccess($puskesmasId);

        $year = (int) $request->input('year', date('Y'));
        $triwulan = (int) $request->input('triwulan', $this->currentTriwulan());
        $versionLabel = $request->input('version', 'v2_2026q2');

        return response()->json(
            $this->service->getRecommendations(
                $puskesmasId, $indicatorId, $year, $triwulan, $versionLabel
            )
        );
    }

    private function authorizePuskesmasAccess(int $puskesmasId): void
    {
        $user = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        if ($user->hasPermissionTo('assessment-admin')) {
            return;
        }

        $target = DB::table('admins')->where('id', $puskesmasId)->first(['id', 'region_id']);
        if (!$target) {
            abort(404, 'Puskesmas tidak ditemukan.');
        }

        if ($user->hasPermissionTo('assessment-kabupaten')) {
            if ((int) $target->region_id !== (int) $user->region_id) {
                abort(403, 'Anda tidak memiliki akses ke rekomendasi wilayah lain.');
            }
            return;
        }

        if ((int) $target->id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses ke rekomendasi Puskesmas lain.');
        }
    }

    /**
     * Compute current triwulan from current month.
     * Q1 = Jan-Mar, Q2 = Apr-Jun, Q3 = Jul-Sep, Q4 = Oct-Dec.
     */
    private function currentTriwulan(): int
    {
        $m = (int) date('n');
        return (int) ceil($m / 3);
    }
}
