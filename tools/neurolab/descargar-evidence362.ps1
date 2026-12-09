# Descarga originales; no modifica colores ni recorta imagenes.
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$dir = Join-Path $root 'public/neurolab/evidence362'
$catalog = Get-Content (Join-Path $dir 'catalog.json') -Raw -Encoding UTF8 | ConvertFrom-Json
$failed = 0
foreach ($item in $catalog) {
    $dest = Join-Path $dir ($item.id + '.jpg')
    $temp = $dest + '.part'
    try {
        Invoke-WebRequest -Uri $item.url -UseBasicParsing -UserAgent 'INUDI-NeuroLab/1.0 (educational image collection)' -TimeoutSec 60 -OutFile $temp
        & php (Join-Path $root 'tools/neurolab/verificar-evidence362.php') $temp
        if ($LASTEXITCODE -ne 0) { throw 'Archivo no es un JPEG valido.' }
        Move-Item -LiteralPath $temp -Destination $dest -Force
        $hash = (Get-FileHash -LiteralPath $dest -Algorithm SHA256).Hash
        Write-Host "[OK] $($item.id) SHA256: $hash" -ForegroundColor Green
    } catch {
        $failed++
        Remove-Item -LiteralPath $temp -ErrorAction SilentlyContinue
        Write-Warning "No se pudo descargar $($item.id). Consulte $($item.source) y guarde el JPEG original como $dest"
    }
}
if ($failed -gt 0) { exit 1 }
