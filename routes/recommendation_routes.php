<?php

/**
 * RECOMMENDATION ROUTES — Laravel 5.x / 6.x compatible
 * =====================================================
 * Removed whereNumber() (Laravel 7+ only). Pakai where() dengan regex.
 */

use App\Http\Controllers\RecommendationController;
use Illuminate\Support\Facades\Route;

// ---- WEB routes (HTML) ----
Route::middleware(['auth:admin'])->group(function () {
    // Single indicator detail
    Route::get('/recommendations/puskesmas/{puskesmasId}/indicator/{indicatorId}',
        [RecommendationController::class, 'showIndicator'])
        ->name('recommendations.indicator')
        ->where(['puskesmasId' => '[0-9]+', 'indicatorId' => '[0-9]+']);

    // Full puskesmas dashboard
    Route::get('/recommendations/puskesmas/{puskesmasId}',
        [RecommendationController::class, 'showPuskesmas'])
        ->name('recommendations.puskesmas')
        ->where('puskesmasId', '[0-9]+');
});

// ---- API routes (JSON) ----
Route::prefix('api')->middleware(['auth:admin'])->group(function () {
    Route::get('/recommendations/{puskesmasId}/{indicatorId}',
        [RecommendationController::class, 'apiShow'])
        ->name('api.recommendations.show')
        ->where(['puskesmasId' => '[0-9]+', 'indicatorId' => '[0-9]+']);

    Route::get('/management/{managementId}/recommendations',
        [\App\Http\Controllers\ManagementRecommendationController::class, 'show'])
        ->name('api.management.recommendations.show')
        ->where('managementId', '[0-9]+');
});
