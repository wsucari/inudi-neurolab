$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$raw = php (Join-Path $PSScriptRoot 'atlas331-download.php')
if ($LASTEXITCODE -ne 0) { throw 'Manifiesto no disponible.' }
$c = $raw | ConvertFrom-Json
$dir = Join-Path $root 'public/neurolab/atlas331/data'
New-Item -ItemType Directory -Path $dir -Force | Out-Null
foreach ($entry in $c.files.PSObject.Properties) {
 $dest = Join-Path $dir $entry.Name; $f = $entry.Value
 if ((Test-Path $dest) -and ((Get-Item $dest).Length -eq $f[1]) -and ((Get-FileHash $dest -Algorithm SHA256).Hash -eq $f[2])) { Write-Host "[OK] $($entry.Name)"; continue }
 $tmp = "$dest.part"
 try {
   curl.exe --fail --location --connect-timeout 20 --max-time 180 --output $tmp ($c.base + $f[0])
   if ($LASTEXITCODE -ne 0) { throw "Descarga fallida: $($entry.Name)" }
   if ((Get-Item $tmp).Length -ne $f[1] -or (Get-FileHash $tmp -Algorithm SHA256).Hash -ne $f[2]) { throw "Integridad incorrecta: $($entry.Name)" }
   Move-Item -LiteralPath $tmp -Destination $dest -Force
   Write-Host "[VERIFICADO] $($entry.Name)" -ForegroundColor Green
 } finally { if (Test-Path $tmp) { Remove-Item -LiteralPath $tmp -Force } }
}
