#!/usr/bin/env bash
set -euo pipefail

# Invoke only after the remote paths, separate database/user, backup and document
# root have been inspected. This never creates a database or changes the live site.
if [ "$#" -lt 1 ] || [ "$#" -gt 2 ]; then
    echo 'Usage: bash scripts/deploy-staging.sh /absolute/staging.tinyurls.in/app [--billing]'
    exit 1
fi
release_path=$(cd -- "$1" && pwd -P)
case "$release_path" in
    */staging.tinyurls.in/app|*/staging.tinyurls.in/releases/*) ;;
    *) echo 'Refusing a path outside the dedicated staging app/release directory.'; exit 1 ;;
esac
cd -- "$release_path"
test -f artisan
test -f .env
test ! -L .env
php_binary=${STAGING_PHP_BIN:-php}
"$php_binary" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);'
checks=(--staging)
if [ "${2:-}" = '--billing' ]; then
    checks+=(--billing --verify-products)
elif [ -n "${2:-}" ]; then
    echo 'Unknown option.'; exit 1
fi

# No application code or database migrations run during dependency installation.
mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
composer_binary=${STAGING_COMPOSER_BIN:-$(command -v composer2 || command -v composer)}
"$php_binary" "$composer_binary" install --no-dev --no-scripts --optimize-autoloader --no-interaction --prefer-dist
"$php_binary" "$composer_binary" check-platform-reqs --no-dev
"$php_binary" artisan config:clear
"$php_binary" artisan saas:check --preflight "${checks[@]}"
"$php_binary" artisan package:discover
"$php_binary" artisan down --retry=30 --refresh=10
session_profile=$(mktemp /tmp/tinyurls-staging-session.XXXXXX)
"$php_binary" scripts/session-deploy-guard.php capture "$session_profile"
# On failure, remain in maintenance; never run destructive rollback commands.
"$php_binary" artisan migrate --force
"$php_binary" artisan config:cache
"$php_binary" artisan route:cache
"$php_binary" artisan view:cache
"$php_binary" artisan saas:check "${checks[@]}"
"$php_binary" scripts/session-deploy-guard.php verify "$session_profile"
"$php_binary" artisan up
echo 'Staging app checks passed. Verify HTTPS, document root, cron, and browser flows before accepting the release.'
