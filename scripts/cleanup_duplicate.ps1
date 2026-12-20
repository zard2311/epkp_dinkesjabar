# Hapus duplicate file di ta_research/app/Services/
# Refresh autoloader setelah cleanup.

Write-Host ""
Write-Host "==== Cleanup Duplicate Path C Files ====" -ForegroundColor Cyan
Write-Host ""

$duplicates = @(
    "ta_research\app\Services\Recommendation\RecommendationService.php",
    "ta_research\app\Services\Recommendation\FuzzyUrgencyEngine.php",
    "ta_research\app\Services\Recommendation\RotationHelper.php",
    "ta_research\app\Http\Controllers\RecommendationController.php",
    "ta_research\routes\recommendation_routes.php",
    "ta_research\resources\views\recommendations\show.blade.php",
    "ta_research\resources\views\recommendations\puskesmas.blade.php",
    "ta_research\resources\views\recommendations\_narrative_card.blade.php",
    "ta_research\tests\Feature\RecommendationServiceTest.php",
    "ta_research\sql\verification_queries.sql",
    "ta_research\README_INTEGRATION.md",
    "ta_research\PATCH_README.md"
)

$removed = 0
foreach ($f in $duplicates) {
    if (Test-Path $f) {
        Remove-Item $f -Force
        Write-Host "  [REMOVED] $f" -ForegroundColor Yellow
        $removed++
    } else {
        Write-Host "  [SKIP]    $f (not present)" -ForegroundColor Gray
    }
}

# Cleanup empty directories in ta_research
foreach ($d in @(
    "ta_research\app\Services\Recommendation",
    "ta_research\app\Services",
    "ta_research\app\Http\Controllers",
    "ta_research\app\Http",
    "ta_research\app",
    "ta_research\resources\views\recommendations",
    "ta_research\resources\views",
    "ta_research\resources",
    "ta_research\routes",
    "ta_research\tests\Feature",
    "ta_research\tests",
    "ta_research\sql"
)) {
    if ((Test-Path $d) -and ((Get-ChildItem $d -Force).Count -eq 0)) {
        Remove-Item $d -Force
        Write-Host "  [RMDIR]   $d" -ForegroundColor Gray
    }
}

Write-Host ""
Write-Host "Removed $removed duplicate file(s)" -ForegroundColor Green

Write-Host ""
Write-Host "==== Refresh autoloader ====" -ForegroundColor Cyan
composer dump-autoload -o

Write-Host ""
Write-Host "==== Verify only ONE RecommendationService.php exists ====" -ForegroundColor Cyan
Get-ChildItem -Recurse -Filter "RecommendationService.php" -ErrorAction SilentlyContinue |
    Where-Object { $_.FullName -notmatch 'vendor' -and $_.FullName -notmatch 'node_modules' } |
    Select-Object FullName
