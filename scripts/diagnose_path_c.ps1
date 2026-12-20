# ===== Path C Diagnostic =====
# Diagnose mengapa RecommendationService tidak ter-autoload
# Run dari root project: powershell -File scripts\diagnose_path_c.ps1

Write-Host ""
Write-Host "==== DIAGNOSE: RecommendationService autoload ====" -ForegroundColor Cyan
Write-Host ""

# 1. Find ALL RecommendationService.php in project (exclude vendor + node_modules)
Write-Host "[1] Cari semua file RecommendationService.php di project:" -ForegroundColor Yellow
$files = Get-ChildItem -Recurse -Filter "RecommendationService.php" -ErrorAction SilentlyContinue |
    Where-Object { $_.FullName -notmatch '\\vendor\\' -and $_.FullName -notmatch '\\node_modules\\' }

if ($files.Count -eq 0) {
    Write-Host "  [FAIL] Tidak ada file RecommendationService.php di project!" -ForegroundColor Red
} elseif ($files.Count -eq 1) {
    Write-Host "  [OK] Hanya 1 file (no collision):" -ForegroundColor Green
    Write-Host "    $($files[0].FullName)" -ForegroundColor Gray
} else {
    Write-Host "  [WARN] Ada $($files.Count) file -- potential collision:" -ForegroundColor Red
    foreach ($f in $files) {
        Write-Host "    - $($f.FullName)" -ForegroundColor Red
    }
    Write-Host "  ACTION: Cek namespace tiap file. Hapus duplicate kalau perlu." -ForegroundColor Yellow
}
Write-Host ""

# 2. Show namespace + class declaration of Path C file
Write-Host "[2] Namespace + class declaration di file Path C:" -ForegroundColor Yellow
$pathCFile = "app\Services\Recommendation\RecommendationService.php"
if (Test-Path $pathCFile) {
    $content = Get-Content $pathCFile -Raw
    # Check BOM
    $bytes = [System.IO.File]::ReadAllBytes($pathCFile) | Select-Object -First 3
    if ($bytes[0] -eq 0xEF -and $bytes[1] -eq 0xBB -and $bytes[2] -eq 0xBF) {
        Write-Host "  [WARN] File punya UTF-8 BOM -- bisa block autoload!" -ForegroundColor Red
        Write-Host "  ACTION: Save ulang as UTF-8 (no BOM)" -ForegroundColor Yellow
    } else {
        Write-Host "  [OK] No BOM" -ForegroundColor Green
    }
    Get-Content $pathCFile | Select-Object -First 6 | ForEach-Object { Write-Host "    $_" -ForegroundColor Gray }
} else {
    Write-Host "  [FAIL] $pathCFile tidak ada" -ForegroundColor Red
}
Write-Host ""

# 3. Check composer classmap
Write-Host "[3] Cek composer classmap entry:" -ForegroundColor Yellow
$classmap = "vendor\composer\autoload_classmap.php"
if (Test-Path $classmap) {
    $hits = Get-Content $classmap | Select-String -Pattern "RecommendationService"
    if ($hits) {
        foreach ($h in $hits) { Write-Host "    $($h.Line.Trim())" -ForegroundColor Gray }
    } else {
        Write-Host "  [INFO] RecommendationService tidak ada di classmap (normal kalau PSR-4 only)" -ForegroundColor Gray
    }
} else {
    Write-Host "  [FAIL] $classmap tidak ada -- run: composer dump-autoload" -ForegroundColor Red
}
Write-Host ""

# 4. Check PSR-4 mapping
Write-Host "[4] Cek PSR-4 mapping di composer.json:" -ForegroundColor Yellow
if (Test-Path "composer.json") {
    $composer = Get-Content composer.json | Out-String | ConvertFrom-Json
    if ($composer.autoload.'psr-4') {
        foreach ($k in $composer.autoload.'psr-4'.PSObject.Properties) {
            Write-Host "    $($k.Name) => $($k.Value)" -ForegroundColor Gray
        }
    }
}
Write-Host ""

# 5. Verbose autoload test
Write-Host "[5] Run PHP autoload debug:" -ForegroundColor Yellow
$phpScript = @'
require 'vendor/autoload.php';
$class = 'App\\Services\\Recommendation\\RecommendationService';
echo "class_exists: " . (class_exists($class) ? 'YES' : 'NO') . PHP_EOL;
$loaders = spl_autoload_functions();
echo "Registered autoloaders: " . count($loaders) . PHP_EOL;
try {
    $r = new ReflectionClass($class);
    echo "File: " . $r->getFileName() . PHP_EOL;
} catch (\Throwable $e) {
    echo "Reflection error: " . $e->getMessage() . PHP_EOL;
    // Try to manually require and see error
    @include 'app/Services/Recommendation/RecommendationService.php';
    echo "Manual require attempted. class_exists now: " . (class_exists($class) ? 'YES' : 'NO') . PHP_EOL;
}
'@
$tmpFile = [System.IO.Path]::GetTempFileName() + ".php"
Set-Content $tmpFile $phpScript
php $tmpFile
Remove-Item $tmpFile
Write-Host ""

Write-Host "==== DONE ====" -ForegroundColor Cyan
