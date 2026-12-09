# Ejecuta solo pruebas independientes entregadas con los modulos. No ejecuta PHPUnit.
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$manifest = Get-Content (Join-Path $PSScriptRoot 'manifest.json') -Raw | ConvertFrom-Json
$failed = 0
Push-Location $root
try {
    foreach ($test in $manifest.tests) {
        Write-Host "`n=== $test ==="
        if (-not (Test-Path -LiteralPath $test)) { Write-Warning 'Archivo ausente'; $failed++; continue }
        $runner = if ($test.EndsWith('.php')) { 'php' } else { 'node' }
        if (-not (Get-Command $runner -ErrorAction SilentlyContinue)) { Write-Warning "Falta $runner"; $failed++; continue }
        & $runner $test
        if ($LASTEXITCODE -ne 0) { $failed++ }
    }
} finally { Pop-Location }
Write-Host "`nPruebas con fallo o ausentes: $failed / $($manifest.tests.Count)"
if ($failed -gt 0) { exit 1 }
