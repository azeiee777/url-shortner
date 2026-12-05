$ErrorActionPreference = 'Stop'
$projectRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
if (-not (Test-Path (Join-Path $projectRoot 'artisan'))) { throw 'Not a TinyUrls checkout.' }
$artifactDirectory = Join-Path $projectRoot '.deploy'
New-Item -ItemType Directory -Force -Path $artifactDirectory | Out-Null
$archivePath = Join-Path $artifactDirectory ('tinyurls-staging-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.tar.gz')

# Explicit source allowlist: no environment secrets, vendor, sessions, logs, caches,
# database dumps, .git metadata, private keys, or local demo data are packaged.
$sourcePaths = @('app', 'bootstrap/app.php', 'config', 'database/migrations',
    'public', 'resources', 'routes', 'artisan', 'composer.json', 'composer.lock',
    '.env.staging.example', 'docs', 'scripts/deploy-staging.sh', 'scripts/smoke-staging.php', 'scripts/session-deploy-guard.php')
& tar -czf $archivePath -C $projectRoot --exclude=public/storage --exclude=public/hot --exclude=*.sqlite --exclude=*.sql --exclude=*.pem --exclude=*.key @sourcePaths
if ($LASTEXITCODE -ne 0) { throw 'Release packaging failed.' }
$entries = & tar -tzf $archivePath
if ($LASTEXITCODE -ne 0) { throw 'Cannot inspect release archive.' }
if ($entries | Where-Object { $_ -match '(^|/)(\.env|\.git|vendor|storage|node_modules)(/|$)|\.(sqlite|sql|pem|key)$' }) {
    throw 'Archive contains a forbidden path. Do not upload it.'
}
Get-FileHash -LiteralPath $archivePath -Algorithm SHA256 | Select-Object Path, Hash
