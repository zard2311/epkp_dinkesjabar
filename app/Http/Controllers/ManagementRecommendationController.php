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
        $result = $this->service->getRecommendationsForManagement($managementId);

        return response()->json([
            'management_id' => $managementId,
            'recommendation' => $result,
        ]);
    }
}
