$ErrorActionPreference = 'Stop'
$root = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
$dir = Join-Path $root 'public/neurolab/anatomia363'
$items = Get-Content (Join-Path $dir 'catalog.json') -Raw -Encoding UTF8 | ConvertFrom-Json
$failed = 0
foreach ($r in $items) {
  $dest = Join-Path $dir ($r.id + '.jpg')
  $tmp = $dest + '.tmp'
  try {
    Invoke-WebRequest -UseBasicParsing -Uri $r.url -UserAgent 'INUDI-NeuroLab/1.0 educational atlas' -OutFile $tmp -TimeoutSec 90
    if ($r.sha1 -and (Get-FileHash $tmp -Algorithm SHA1).Hash.ToLower() -ne $r.sha1) { throw 'SHA1 no coincide' }
    & php (Join-Path $PSScriptRoot 'verificar-anatomia363.php') $tmp $r.width $r.height
    if ($LASTEXITCODE -ne 0) { throw 'Imagen invalida' }
    Move-Item -LiteralPath $tmp -Destination $dest -Force
    Write-Host "[OK] $($r.id)" -ForegroundColor Green
  } catch { $failed++; Write-Warning "Descarga pendiente: $($r.id) - $($_.Exception.Message)" }
  finally { if (Test-Path $tmp) { Remove-Item $tmp -Force } }
}
exit ([int]($failed -gt 0))

