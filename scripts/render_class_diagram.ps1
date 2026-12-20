# Render class diagram Mermaid → PNG + SVG
# Usage: .\scripts\render_class_diagram.ps1

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
$input = Join-Path $root "docs\RECOMMENDATION_REPORT_CLASS_DIAGRAM.mmd"
$png = Join-Path $root "docs\Recommendation_Report_Active_Flow.png"
$svg = Join-Path $root "docs\Recommendation_Report_Active_Flow.svg"

$chromePaths = @(
    "${env:ProgramFiles}\Google\Chrome\Application\chrome.exe",
    "${env:ProgramFiles(x86)}\Google\Chrome\Application\chrome.exe",
    "${env:LOCALAPPDATA}\Google\Chrome\Application\chrome.exe"
)
$chrome = $chromePaths | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $chrome) {
    Write-Error "Chrome tidak ditemukan. Install Chrome atau set PUPPETEER_EXECUTABLE_PATH."
}
$env:PUPPETEER_EXECUTABLE_PATH = $chrome

Push-Location $root
try {
    npx --yes @mermaid-js/mermaid-cli@11.4.0 -i $input -o $png -b white -w 2800
    npx --yes @mermaid-js/mermaid-cli@11.4.0 -i $input -o $svg -b transparent
    Write-Host "OK: $png"
    Write-Host "OK: $svg"
}
finally {
    Pop-Location
}
