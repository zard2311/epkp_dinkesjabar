<?php

namespace App\Http\Controllers;

use App\Services\Recommendation\RekomendMgmtService;
use Illuminate\Http\Request;

/**
 * API rekomendasi Cluster 1 (Manajemen) — TF-IDF runtime.
 */
class ManagementRecommendationController extends Controller
{
    /** @var RekomendMgmtService */
    protected $service;

    public function __construct(RekomendMgmtService $service)
    {
        $this->middleware('auth:admin');
        $this->service = $service;
    }

    /**
     * GET /api/management/{managementId}/recommendations
     */
    public function show(Request $request, int $managementId)
    {
        $user = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        $mgmt = \App\Dinkes\Management::with('subAssessment.admins')->findOrFail($managementId);
        if (!$user->hasPermissionTo('assessment-admin')) {
            $owner = optional($mgmt->subAssessment)->admins;
            if (!$owner) {
                abort(404, 'Data tidak ditemukan.');
            }
            if ($user->hasPermissionTo('assessment-kabupaten')) {
                if ((int) $owner->region_id !== (int) $user->region_id) {
                    abort(403, 'Anda tidak memiliki akses ke data wilayah lain.');
                }
            } elseif ((int) $owner->id !== (int) $user->id) {
                abort(403, 'Anda tidak memiliki akses ke data Puskesmas lain.');
            }
        }

        $result = $this->service->getRecommendationsForManagement($managementId);

        return response()->json([
            'management_id' => $managementId,
            'recommendation' => $result,
        ]);
    }
}
