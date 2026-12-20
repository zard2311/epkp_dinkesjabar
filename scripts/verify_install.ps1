# Install Verify — Path C Laravel Batch 1
# Run from project root: C:\laragon\www\sistem.rekomendasi\dinkes
Write-Host "" -ForegroundColor Cyan
Write-Host "==== Path C Install Verify ====" -ForegroundColor Cyan
Write-Host ""

$root = Get-Location
$expected = @(
    "app\Services\Recommendation\FuzzyUrgencyEngine.php",
    "app\Services\Recommendation\RotationHelper.php",
    "app\Services\Recommendation\RecommendationService.php",
    "app\Http\Controllers\RecommendationController.php",
    "routes\recommendation_routes.php",
    "resources\views\recommendations\show.blade.php",
    "resources\views\recommendations\puskesmas.blade.php",
    "resources\views\recommendations\_narrative_card.blade.php",
    "tests\Feature\RecommendationServiceTest.php"
)

$missing = @()
foreach ($f in $expected) {
    $p = Join-Path $root $f
    if (Test-Path $p) {
        Write-Host "  [OK]      $f" -ForegroundColor Green
    } else {
        Write-Host "  [MISSING] $f" -ForegroundColor Red
        $missing += $f
    }
}

if ($missing.Count -gt 0) {
    Write-Host ""
    Write-Host "FAIL: $($missing.Count) file hilang. Pastikan zip ter-extract ke root project." -ForegroundColor Red
    Write-Host ""
    exit 1
}

Write-Host ""
Write-Host "==== Composer dump-autoload ====" -ForegroundColor Cyan
composer dump-autoload -o

Write-Host ""
Write-Host "==== Verify class autoload ====" -ForegroundColor Cyan
$classes = @(
    "App\Services\Recommendation\FuzzyUrgencyEngine",
    "App\Services\Recommendation\RotationHelper",
    "App\Services\Recommendation\RecommendationService"
)
foreach ($c in $classes) {
    $check = php -r "require 'vendor/autoload.php'; echo class_exists('$c') ? 'YES' : 'NO';"
    if ($check -eq "YES") {
        Write-Host "  [OK] $c" -ForegroundColor Green
    } else {
        Write-Host "  [FAIL] $c (autoload missed)" -ForegroundColor Red
    }
}

Write-Host ""
Write-Host "==== Verify routes registered ====" -ForegroundColor Cyan
php artisan route:list 2>&1 | Select-String "recommendation" | ForEach-Object { Write-Host "  $_" -ForegroundColor Gray }

Write-Host ""
Write-Host "==== Run unit tests (pure, no DB) ====" -ForegroundColor Cyan
# Laravel 5.2 — use vendor/bin/phpunit directly
.\vendor\bin\phpunit --filter "test_fuzzy|test_rotation|test_combinations" tests/Feature/RecommendationServiceTest.php

Write-Host ""
Write-Host "==== DONE ====" -ForegroundColor Cyan
Write-Host "Kalau 11 unit tests PASS, deployment Path C berhasil." -ForegroundColor Green
Write-Host "DB-dependent tests akan jalan saat full suite (php artisan test atau phpunit)." -ForegroundColor Yellow
