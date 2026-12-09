# Copia offline. Detener servidor, workers y cualquier proceso que use SQLite.
param([Parameter(Mandatory=$true)][string]$Destino, [switch]$ProcesosDetenidos)
$ErrorActionPreference = 'Stop'
if (-not $ProcesosDetenidos) { throw 'Confirme que todos los procesos SQLite estan detenidos con -ProcesosDetenidos.' }
$root = (Resolve-Path (Join-Path $PSScriptRoot '../..')).Path
$dest = [IO.Path]::GetFullPath($Destino)
if ($dest.TrimEnd('\','/') -eq $root -or $dest.StartsWith($root + [IO.Path]::DirectorySeparatorChar, [StringComparison]::OrdinalIgnoreCase)) { throw 'El respaldo debe quedar fuera del proyecto.' }
$src = Join-Path $root 'database/database.sqlite'
if (-not (Test-Path -LiteralPath $src -PathType Leaf)) { throw 'No existe database/database.sqlite. Revise la ruta real de SQLite.' }
$folder = Join-Path $dest ('neurolab-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '-' + [guid]::NewGuid().ToString('N').Substring(0,8))
New-Item -ItemType Directory -Path $folder -Force | Out-Null
$hashes = @()
foreach ($suffix in @('', '-wal', '-shm', '-journal')) {
    $source = $src + $suffix
    if (Test-Path -LiteralPath $source) {
        $target = Join-Path $folder ('database.sqlite' + $suffix)
        Copy-Item -LiteralPath $source -Destination $target
        $a = (Get-FileHash -LiteralPath $source -Algorithm SHA256).Hash
        $b = (Get-FileHash -LiteralPath $target -Algorithm SHA256).Hash
        if ($a -ne $b) { throw 'Copia inconsistente. No utilizar este respaldo.' }
        $hashes += "$b  database.sqlite$suffix"
    }
}
$hashes | Set-Content -LiteralPath (Join-Path $folder 'SHA256.txt') -Encoding ASCII
Write-Host "Respaldo copiado y hashes comprobados: $folder"
Write-Host 'No esta cifrado. Proteja el destino y pruebe la restauracion en una copia aislada.'
