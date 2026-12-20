# verify_routes.ps1 \u2014 ensures recommendation_routes.php is loaded by web.php

$ErrorActionPreference = 'Stop'
$root = (Get-Location).Path
$webFile = Join-Path $root 'routes\web.php'
$routesFile = Join-Path $root 'routes\recommendation_routes.php'

Write-Host '=== verify_routes.ps1 ==='
Write-Host "web.php:    $webFile"
Write-Host "routes:     $routesFile"

if (-not (Test-Path $webFile)) { Write-Error "web.php not found"; exit 1 }
if (-not (Test-Path $routesFile)) { Write-Error "recommendation_routes.php not found"; exit 1 }

$webContent = Get-Content $webFile -Raw
$needle = "recommendation_routes.php"

if ($webContent -match [regex]::Escape($needle)) {
    Write-Host "[OK] web.php already includes recommendation_routes.php" -ForegroundColor Green
} else {
    Write-Host "[ADD] appending require to web.php" -ForegroundColor Yellow
    Copy-Item $webFile ($webFile + '.bak') -Force
    $append = "`r`n`r`n// Path C \u2014 Recommendation routes`r`nrequire __DIR__.'/recommendation_routes.php';`r`n"
    Add-Content -Path $webFile -Value $append
    Write-Host "[OK] appended" -ForegroundColor Green
}

Write-Host ''
Write-Host '--- Clearing caches ---'
php artisan route:clear 2>$null
php artisan config:clear 2>$null
php artisan view:clear 2>$null

Write-Host ''
Write-Host '--- Routes registered ---'
$out = php artisan route:list 2>&1 | Out-String
$lines = $out -split "`r?`n" | Where-Object { $_ -match 'recommendations' }
if ($lines.Count -eq 0) {
    Write-Host "[FAIL] No recommendation routes registered" -ForegroundColor Red
    Write-Host "Run: php artisan route:list" -ForegroundColor Yellow
    exit 2
}
$lines | ForEach-Object { Write-Host $_ -ForegroundColor Cyan }
Write-Host ''
Write-Host "[OK] $($lines.Count) recommendation routes registered" -ForegroundColor Green
