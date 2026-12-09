# Descargar geometria documentada; nunca sustituirla por un archivo sin validar.
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$dir = Join-Path $root 'public/neurolab/models'
New-Item -ItemType Directory -Path $dir -Force | Out-Null
$dest = Join-Path $dir 'brain_atlas.glb'
$sha = 'ce761741d866e32d7a5b7638f4cacd5ec03e2b582e72c8218aba483ac28125e8'
if ((Test-Path $dest) -and ((Get-FileHash $dest -Algorithm SHA256).Hash -eq $sha)) { Write-Host 'Modelo ya verificado.'; exit 0 }
$tmp = Join-Path $dir ('atlas-' + [guid]::NewGuid().ToString('N') + '.tmp')
try {
    Invoke-WebRequest -UseBasicParsing -Uri 'https://raw.githubusercontent.com/StarKnightt/brain-explorer/master/public/models/brain-atlas.glb' -OutFile $tmp
    if ((Get-Item $tmp).Length -ne 10692408 -or (Get-FileHash $tmp -Algorithm SHA256).Hash -ne $sha) { throw 'El modelo no coincide con la version documentada. No se instalara.' }
    Move-Item -LiteralPath $tmp -Destination $dest -Force
    Write-Host 'Modelo anatomico descargado y SHA256 verificado.' -ForegroundColor Green
} finally { if (Test-Path $tmp) { Remove-Item -LiteralPath $tmp -Force } }
