# Run unit tests Path C dengan PowerShell-safe filter
Write-Host ""
Write-Host "==== Run Unit Tests (pure, no DB) ====" -ForegroundColor Cyan
Write-Host ""

# Gunakan call operator & dan array args untuk avoid PowerShell pipe parsing
$phpunit = ".\vendor\bin\phpunit"
if (-not (Test-Path $phpunit)) {
    $phpunit = ".\vendor\bin\phpunit.bat"
}

if (-not (Test-Path $phpunit)) {
    Write-Host "[FAIL] phpunit tidak ditemukan di vendor/bin/" -ForegroundColor Red
    Write-Host "Run: composer install" -ForegroundColor Yellow
    exit 1
}

# Fuzzy tests — pakai nama prefix saja, no pipe
Write-Host "--- Fuzzy tests (7 tests) ---" -ForegroundColor Yellow
& $phpunit --filter 'fuzzy' tests\Feature\RecommendationServiceTest.php

Write-Host ""
Write-Host "--- Rotation + combinations tests (4 tests) ---" -ForegroundColor Yellow
& $phpunit --filter 'rotation' tests\Feature\RecommendationServiceTest.php
& $phpunit --filter 'combinations' tests\Feature\RecommendationServiceTest.php

Write-Host ""
Write-Host "--- Full suite (with DB tests) ---" -ForegroundColor Yellow
& $phpunit tests\Feature\RecommendationServiceTest.php
