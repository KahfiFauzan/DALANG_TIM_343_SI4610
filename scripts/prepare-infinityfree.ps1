# Build a Laravel 11 deployment folder for InfinityFree (Windows PowerShell).
# Run from VS Code: powershell -ExecutionPolicy Bypass -File .\scripts\prepare-infinityfree.ps1
# Does not upload files and never modifies the local database or local .env.

param(
    [switch]$SkipNpmInstall
)

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$output = Join-Path $root 'deploy\infinityfree'
$stage = Join-Path $output 'htdocs'
$stagedEnvPath = Join-Path $stage '.env'
$templatePath = Join-Path $root '.env.infinityfree.example'

foreach ($commandName in @('php', 'composer', 'npm', 'robocopy')) {
    if (-not (Get-Command $commandName -ErrorAction SilentlyContinue)) {
        throw "Perintah $commandName tidak tersedia. Periksa instalasi PHP, Composer, Node.js dan PATH."
    }
}

if (-not (Test-Path -LiteralPath $templatePath)) {
    throw 'Template .env.infinityfree.example belum tersedia. Jalankan git pull origin main.'
}

# Keep deployment credentials and APP_KEY across rebuilds. Never use the local .env.
$previousProductionEnv = $null
if (Test-Path -LiteralPath $stagedEnvPath) {
    $previousProductionEnv = [System.IO.File]::ReadAllText($stagedEnvPath)
    Write-Host 'Mempertahankan konfigurasi dan APP_KEY deployment yang sudah ada.'
}

Write-Host 'Membangun aset frontend DALANG...' -ForegroundColor Cyan
Push-Location $root
try {
    if (-not $SkipNpmInstall) {
        & npm ci
        if ($LASTEXITCODE -ne 0) { throw 'npm ci gagal' }
    }

    & npm run build
    if ($LASTEXITCODE -ne 0) { throw 'npm run build gagal' }
}
finally {
    Pop-Location
}

# Rebuild only generated files; original Laravel project and database remain intact.
if (Test-Path -LiteralPath $output) {
    Remove-Item -LiteralPath $output -Recurse -Force
}
New-Item -Path $stage -ItemType Directory -Force | Out-Null

if ($null -ne $previousProductionEnv) {
    $productionEnv = $previousProductionEnv
}
else {
    $productionEnv = [System.IO.File]::ReadAllText($templatePath)
    $rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    $bytes = New-Object byte[] 32
    try {
        $rng.GetBytes($bytes)
    }
    finally {
        $rng.Dispose()
    }
    $appKey = 'base64:' + [Convert]::ToBase64String($bytes)
    $productionEnv = [regex]::Replace($productionEnv, '(?m)^APP_KEY=.*$', 'APP_KEY=' + $appKey)
}
# Immediately restore the .env before any later operation can fail.
[System.IO.File]::WriteAllText($stagedEnvPath, $productionEnv, (New-Object System.Text.UTF8Encoding($false)))

$excludedDirectories = @(
    (Join-Path $root '.git'),
    (Join-Path $root 'node_modules'),
    (Join-Path $root 'vendor'),
    (Join-Path $root 'tests'),
    (Join-Path $root 'docs'),
    (Join-Path $root 'scripts'),
    (Join-Path $root 'deploy'),
    (Join-Path $root 'bootstrap\cache'),
    (Join-Path $root 'storage\logs'),
    (Join-Path $root 'storage\app\private'),
    (Join-Path $root 'storage\framework\cache'),
    (Join-Path $root 'storage\framework\sessions'),
    (Join-Path $root 'storage\framework\views'),
    (Join-Path $root 'public\storage')
)

Write-Host 'Menyalin file Laravel ke staging...' -ForegroundColor Cyan
& robocopy $root $stage /E /XJ /R:2 /W:1 /XD $excludedDirectories /XF '.env*' '*.sql' '*.sqlite' '*.sqlite3' '*.zip' '*.bak' '*.log' 'phpunit.xml' 'phpunit.dusk.xml' 'README.md' 'hot' /NFL /NDL /NJH /NJS /NP | Out-Null
$copyExitCode = $LASTEXITCODE
if ($copyExitCode -ge 8) {
    throw "Penyalinan file gagal (robocopy exit code $copyExitCode)"
}

foreach ($relativePath in @(
    'storage\logs',
    'storage\app\public',
    'storage\framework\cache\data',
    'storage\framework\sessions',
    'storage\framework\views',
    'bootstrap\cache'
)) {
    New-Item -Path (Join-Path $stage $relativePath) -ItemType Directory -Force | Out-Null
}

Write-Host 'Memasang dependency Composer khusus production...' -ForegroundColor Cyan
Push-Location $stage
try {
    & composer config optimize-autoloader false
    if ($LASTEXITCODE -ne 0) { throw 'composer config gagal' }

    & composer install --no-dev --prefer-dist --no-interaction --no-progress
    if ($LASTEXITCODE -ne 0) { throw 'composer install gagal' }

    & php artisan optimize:clear
    if ($LASTEXITCODE -ne 0) { throw 'php artisan optimize:clear gagal' }
}
finally {
    Pop-Location
}

$largePhpFiles = @(Get-ChildItem -Path $stage -Recurse -File -Filter '*.php' | Where-Object { $_.Length -gt 1MB })
if ($largePhpFiles.Count -gt 0) {
    Write-Warning 'InfinityFree dapat menolak file PHP berukuran di atas 1 MB:'
    $largePhpFiles | ForEach-Object { Write-Warning $_.FullName }
}

Write-Host ''
Write-Host 'BUILD BERHASIL. Folder untuk upload FTP:' -ForegroundColor Green
Write-Host "  $stage"
Write-Host ''
Write-Host 'Berikutnya: isi kredensial database dan Gmail App Password di .env staging.'
Write-Host 'Lalu import SQL menggunakan phpMyAdmin hosting.'
Write-Host 'Terakhir upload ISI folder staging ke /htdocs melalui FileZilla.'
Write-Host 'Saat redeploy jangan menimpa .env hosting dan data gambar pengguna.'
