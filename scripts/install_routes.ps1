# Auto-include recommendation_routes.php di routes/web.php
Write-Host ""
Write-Host "==== Install Path C Routes ke web.php ====" -ForegroundColor Cyan
Write-Host ""

$webRoutes = "routes\web.php"
if (-not (Test-Path $webRoutes)) {
    Write-Host "[FAIL] $webRoutes tidak ada" -ForegroundColor Red
    exit 1
}

$content = Get-Content $webRoutes -Raw

if ($content -match "recommendation_routes\.php") {
    Write-Host "[OK] routes/web.php sudah include recommendation_routes.php" -ForegroundColor Green
} else {
    # Backup
    $backup = "$webRoutes.bak." + (Get-Date -Format "yyyyMMddHHmmss")
    Copy-Item $webRoutes $backup
    Write-Host "[INFO] Backup ke: $backup" -ForegroundColor Gray

    # Append include directive
    $append = "`n`n// ==== Path C Recommendation Routes (v11) ====`nrequire __DIR__.'/recommendation_routes.php';`n"
    Add-Content $webRoutes $append
    Write-Host "[OK] Appended require statement ke $webRoutes" -ForegroundColor Green
}

Write-Host ""
Write-Host "==== Clear caches + verify routes ====" -ForegroundColor Cyan
php artisan route:clear | Out-Null
php artisan config:clear | Out-Null

Write-Host ""
Write-Host "Routes Path C yang terdaftar:" -ForegroundColor Yellow
$out = php artisan route:list 2>&1
$pathCRoutes = $out | Select-String -Pattern "recommendations/puskesmas|api/recommendations"
if ($pathCRoutes) {
    foreach ($r in $pathCRoutes) { Write-Host "  $($r.Line)" -ForegroundColor Green }
} else {
    Write-Host "  [FAIL] Routes Path C tidak terdaftar setelah include" -ForegroundColor Red
    Write-Host "  Cek isi routes/recommendation_routes.php manual" -ForegroundColor Yellow
}
