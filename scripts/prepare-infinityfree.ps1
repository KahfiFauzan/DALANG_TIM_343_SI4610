# Windows PowerShell: prepare InfinityFree FTP upload directory for DALANG.
# Run: powershell -ExecutionPolicy Bypass -File .\scripts\prepare-infinityfree.ps1
# Re-run will rebuild deploy\infinityfree but preserve its .env and APP_KEY.
param([switch]$SkipNpmInstall)
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$output = Join-Path $root 'deploy\infinityfree'
$stage = Join-Path $output 'htdocs'
foreach ($cmd in @('php', 'composer', 'npm', 'robocopy')) {
    if (-not (Get-Command $cmd -ErrorAction SilentlyContinue)) { throw "Missing command: $cmd" }
}

Write-Host 'Preparing DALANG for InfinityFree...' -ForegroundColor Cyan
Push-Location $root
try {
    if (-not $SkipNpmInstall) {
        & npm ci
        if ($LASTEXITCODE -ne 0) { throw 'npm ci failed' }
    }
    & npm run build
    if ($LASTEXITCODE -ne 0) { throw 'npm run build failed' }
} finally { Pop-Location }

# Keep the existing staged production configuration (including APP_KEY) on rebuild.
# A newly generated APP_KEY would invalidate encrypted Laravel data and user sessions.
$existingProductionEnv = $null
$existingEnvPath = Join-Path $stage '.env'
if (Test-Path -LiteralPath $existingEnvPath) {
    $existingProductionEnv = [System.IO.File]::ReadAllText($existingEnvPath)
    Write-Host 'Keeping existing production .env and APP_KEY in deployment folder.'
}
if (Test-Path -LiteralPath $output) { Remove-Item -LiteralPath $output -Recurse -Force }
New-Item -Path $stage -ItemType Directory -Force | Out-Null
$excluded = @(
    (Join-Path $root '.git'),
    (Join-Path $root 'node_modules'),
    (Join-Path $root 'vendor'),
    (Join-Path $root 'tests'),
    (Join-Path $root 'docs'),
    (Join-Path $root 'scripts'),
    (Join-Path $root 'deploy'),
    (Join-Path $root 'storage\logs'),
    (Join-Path $root 'storage\framework\cache'),
    (Join-Path $root 'storage\framework\sessions'),
    (Join-Path $root 'storage\framework\views'),
    (Join-Path $root 'public\storage')
)
& robocopy $root $stage /E /XJ /R:2 /W:1 /XD $excluded /XF '.env*' '*.sql' '*.zip' '*.bak' '*.log' 'phpunit.xml' 'phpunit.dusk.xml' 'README.md' /NFL /NDL /NJH /NJS /NP | Out-Null
if ($LASTEXITCODE -ge 8) { throw "Robocopy failed: $LASTEXITCODE" }

foreach ($directory in @('storage\logs', 'storage\app\public', 'storage\framework\cache\data', 'storage\framework\sessions', 'storage\framework\views', 'bootstrap\cache')) {
    New-Item -Path (Join-Path $stage $directory) -ItemType Directory -Force | Out-Null
}

# Generate a production APP_KEY only on initial build; preserve on rebuild.
if ($null -ne $existingProductionEnv) {
    $envText = $existingProductionEnv
} else {
    $templatePath = Join-Path $root '.env.infinityfree.example'
    if (-not (Test-Path -LiteralPath $templatePath)) { throw 'Missing .env.infinityfree.example. Run git pull origin main.' }
    $envText = Get-Content -LiteralPath $templatePath -Raw
    $rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    $buffer = New-Object byte[] 32
    try { $rng.GetBytes($buffer) } finally { $rng.Dispose() }
    $key = 'base64:' + [Convert]::ToBase64String($buffer)
    $envText = [regex]::Replace($envText, '(?m)^APP_KEY=.*

# Install production-only Composer packages in staging, not in local source.
# Disable optimized classmap to avoid PHP file-size limits on InfinityFree.
Push-Location $stage
try {
    & composer config optimize-autoloader false
    if ($LASTEXITCODE -ne 0) { throw 'Composer config failed' }
    & composer install --no-dev --prefer-dist --no-interaction --no-progress
    if ($LASTEXITCODE -ne 0) { throw 'Composer install failed' }
    & php artisan optimize:clear
    if ($LASTEXITCODE -ne 0) { throw 'Laravel cache clear failed' }
} finally { Pop-Location }

$oversized = @(Get-ChildItem -Path $stage -Recurse -File -Filter '*.php' | Where-Object { $_.Length -gt 1MB })
if ($oversized.Count -gt 0) {
    Write-Warning 'InfinityFree may reject individual PHP files larger than 1 MB:'
    $oversized | ForEach-Object { Write-Warning $_.FullName }
}
Write-Host 'BUILD FINISHED:' -ForegroundColor Green
Write-Host $stage
Write-Host '1. Edit staged .env with InfinityFree database credentials and Gmail App Password.'
Write-Host '2. Export local MySQL to SQL, import using InfinityFree phpMyAdmin.'
Write-Host '3. Upload the CONTENTS of local htdocs to remote /htdocs using FileZilla FTP.'
Write-Host '4. Do NOT overwrite live .env or uploaded user images on later deployments.'
Write-Host '5. Inspect deploy\infinityfree\htdocs\.env before every upload; never use placeholder credentials.'
, 'APP_KEY=' + $key)
}
[System.IO.File]::WriteAllText((Join-Path $stage '.env'), $envText, (New-Object System.Text.UTF8Encoding($false)))

# Install production-only Composer packages in staging, not in local source.
# Disable optimized classmap to avoid PHP file-size limits on InfinityFree.
Push-Location $stage
try {
    & composer config optimize-autoloader false
    if ($LASTEXITCODE -ne 0) { throw 'Composer config failed' }
    & composer install --no-dev --prefer-dist --no-interaction --no-progress
    if ($LASTEXITCODE -ne 0) { throw 'Composer install failed' }
    & php artisan optimize:clear
    if ($LASTEXITCODE -ne 0) { throw 'Laravel cache clear failed' }
} finally { Pop-Location }

$oversized = @(Get-ChildItem -Path $stage -Recurse -File -Filter '*.php' | Where-Object { $_.Length -gt 1MB })
if ($oversized.Count -gt 0) {
    Write-Warning 'InfinityFree may reject individual PHP files larger than 1 MB:'
    $oversized | ForEach-Object { Write-Warning $_.FullName }
}
Write-Host 'BUILD FINISHED:' -ForegroundColor Green
Write-Host $stage
Write-Host '1. Edit staged .env with InfinityFree database credentials and Gmail App Password.'
Write-Host '2. Export local MySQL to SQL, import using InfinityFree phpMyAdmin.'
Write-Host '3. Upload the CONTENTS of local htdocs to remote /htdocs using FileZilla FTP.'
Write-Host '4. Do NOT overwrite the live .env with a new key on later deployments.'
