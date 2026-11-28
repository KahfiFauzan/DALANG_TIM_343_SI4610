# Package an existing InfinityFree Laravel build into small ZIP archives.
# The InfinityFree web File Manager "Upload & Unzip" uploads extracted contents.
# Each archive contains paths relative to htdocs (no extra htdocs directory).
# Run in PowerShell from project root:
#   powershell -ExecutionPolicy Bypass -File .\scripts\pack-infinityfree-zips.ps1
# You must run prepare-infinityfree.ps1 and configure the staged .env first.

param(
    [ValidateRange(3, 8)]
    [int]$MaxUncompressedMB = 6
)

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$build = Join-Path $root 'deploy\infinityfree\htdocs'
$destination = Join-Path $root 'deploy\infinityfree\upload-zips'
$productionEnv = Join-Path $build '.env'

foreach ($required in @(
    $productionEnv,
    (Join-Path $build '.htaccess'),
    (Join-Path $build 'public\index.php'),
    (Join-Path $build 'vendor\autoload.php'),
    (Join-Path $build 'public\build\manifest.json')
)) {
    if (-not (Test-Path -LiteralPath $required -PathType Leaf)) {
        throw "File deployment belum ada: $required. Jalankan script prepare-infinityfree.ps1 dulu."
    }
}

$envText = [System.IO.File]::ReadAllText($productionEnv)
foreach ($placeholder in @(
    'MYSQL_HOST_FROM_INFINITYFREE',
    'MYSQL_DATABASE_FROM_INFINITYFREE',
    'MYSQL_USERNAME_FROM_INFINITYFREE',
    'MYSQL_PASSWORD_FROM_INFINITYFREE',
    'GOOGLE_APP_PASSWORD_FROM_USER_ACCOUNT'
)) {
    if ($envText.Contains($placeholder)) {
        throw "File .env staging belum diisi: $placeholder. Edit $productionEnv"
    }
}
if ($envText -notmatch '(?m)^APP_KEY=base64:.+') {
    throw 'APP_KEY production belum dibuat. Jangan upload sebelum APP_KEY tersedia.'
}
if ($envText -match '(?m)^APP_DEBUG=true\s*$') {
    throw 'Jangan upload dengan APP_DEBUG=true.'
}

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

if (Test-Path -LiteralPath $destination) {
    Remove-Item -LiteralPath $destination -Recurse -Force
}
New-Item -Path $destination -ItemType Directory -Force | Out-Null

$files = @(Get-ChildItem -LiteralPath $build -Recurse -File | Sort-Object FullName)
if ($files.Count -eq 0) {
    throw 'Folder staging htdocs kosong.'
}

$maxBatchBytes = $MaxUncompressedMB * 1MB
$batch = 0
$batchBytes = 0
$batchFiles = 0
$totalFiles = 0
$zip = $null

function Start-NewArchive {
    $script:batch += 1
    $script:batchBytes = 0
    $script:batchFiles = 0
    $name = 'dalang-' + $script:batch.ToString('000') + '.zip'
    $path = Join-Path $destination $name
    $script:zip = [System.IO.Compression.ZipFile]::Open(
        $path,
        [System.IO.Compression.ZipArchiveMode]::Create
    )
}

function Close-Archive {
    if ($null -ne $script:zip) {
        $script:zip.Dispose()
        $script:zip = $null
    }
}

try {
    foreach ($file in $files) {
        $relative = $file.FullName.Substring($build.Length).TrimStart('\', '/')
        $relative = $relative.Replace('\', '/')
        $ext = [System.IO.Path]::GetExtension($relative).ToLowerInvariant()

        # InfinityFree limits HTML/PHP/JS files to 1 MB and .htaccess to 10 kB.
        if (($ext -in @('.php', '.html', '.htm', '.js') -and $file.Length -gt 1MB) -or
            ($file.Name -eq '.htaccess' -and $file.Length -gt 10KB) -or
            ($file.Length -gt 9MB)) {
            throw "File terlalu besar untuk InfinityFree: $relative ($($file.Length) bytes)"
        }

        if ($null -eq $zip) {
            Start-NewArchive
        }
        elseif (($batchBytes + $file.Length) -gt $maxBatchBytes -and $batchFiles -gt 0) {
            Close-Archive
            Start-NewArchive
        }

        [void][System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
            $zip,
            $file.FullName,
            $relative,
            [System.IO.Compression.CompressionLevel]::Optimal
        )
        $batchBytes += $file.Length
        $batchFiles += 1
        $totalFiles += 1
    }
}
finally {
    Close-Archive
}

$archives = @(Get-ChildItem -LiteralPath $destination -Filter '*.zip' -File | Sort-Object Name)
foreach ($archive in $archives) {
    if ($archive.Length -ge 10MB) {
        throw "Arsip melewati batas InfinityFree 10 MB: $($archive.Name). Coba -MaxUncompressedMB 4."
    }
}

Write-Host ''
Write-Host 'PAKET ZIP UNTUK UPLOAD SUDAH SIAP!' -ForegroundColor Green
Write-Host "Folder: $destination"
Write-Host "Jumlah ZIP: $($archives.Count)"
Write-Host "Total file: $totalFiles"
Write-Host ''
Write-Host 'Di InfinityFree File Manager, buka /htdocs lalu klik Upload & Unzip.'
Write-Host 'Upload ZIP dalang-001.zip, dalang-002.zip, dan seterusnya ke folder /htdocs.'
Write-Host 'Jangan unzip ZIP dalam subfolder baru. Semua berkas diarahkan relatif ke /htdocs.'
Write-Host 'Jika upload browser gagal atau tidak semua file muncul, gunakan FileZilla FTP.'
Write-Host 'Jangan kirim file ZIP atau .env yang berisi password ke chat atau GitHub.'
