# Hostinger staging: staging.tinyurls.in

This is a separate application, not a replacement for tinyurls.in. Do not upload
over production, clone its `.env`, copy real customer data, or regenerate its key.
The source package deliberately excludes credentials, databases, vendor, logs,
sessions, compiled caches and local preview accounts.

## Required access and inspection

Provide the SSH host, port, username and a local private-key file path (never the
private-key contents in chat). Verify the SSH host fingerprint using a trusted
Hostinger source; do not disable host-key checking. Read the actual hosting
layout before choosing paths. SSH does not necessarily include hPanel/DNS or
database-creation permissions; those may require the account owner's hPanel.

Create `staging.tinyurls.in` as an independent PHP/HTML website when possible.
Inspect any existing staging files and back them up before replacing anything.
Use a separate database with `staging` in its name and a user restricted to that
database. Verify its grants and that its database identity differs from production.
The readiness check's isolation flag is an acknowledgement, not proof of isolation.
Use synthetic accounts, not a raw production database copy.

This Hostinger account supports the local MySQL UNIX socket through
`DB_HOST=localhost`. It is used on staging, but intermittent `Operation not
permitted` failures have also occurred with this transport: switching from TCP
was not a complete fix. Verify the selected database/user through that connection
before switching an existing environment. Do not change production connection
settings as part of staging setup. See the deployment record for open host issues.

Use a dedicated private application directory such as the site's `app` directory,
outside its web document root. Only Laravel's `public/` may be web-accessible.
Inspect the Hostinger document-root options; use a supported symlink or configure
the document root rather than exposing the entire Laravel repository. Preserve
the existing live site's document root and PHP version/settings.

## Package and configure

1. Run `php vendor/bin/phpunit`, Composer validation/audit, and `powershell -File scripts/package-staging.ps1` locally.
2. Upload the resulting `.deploy/tinyurls-staging-*.tar.gz` to the verified private staging directory. Compare SHA-256 before extraction into a new release directory.
3. Create staging's own `.env` from `.env.staging.example`; keep permissions private. Set the new database credentials and set `STAGING_DATABASE_ISOLATED=true` only after inspection. Generate a new key for this new staging application only. Never reuse or rotate the production APP_KEY.
4. Verify PHP 8.3+ in both SSH and the subdomain's web runtime, with Composer's required extensions. Do not change the main site's runtime as a side effect.
5. From the uploaded source run `bash scripts/deploy-staging.sh /verified/path/staging.tinyurls.in/app`. Paths outside the dedicated staging application are rejected. This installs locked dependencies and applies only pending additive migrations. No demo seeder runs.

   Hostinger's default CLI PHP can differ from web PHP. On this account use
   `STAGING_PHP_BIN=/opt/alt/php83/usr/bin/php STAGING_COMPOSER_BIN=/usr/local/bin/composer2 bash scripts/deploy-staging.sh /home/<hosting-user>/domains/staging.tinyurls.in/app`.

6. When sandbox Dodo credentials/products are configured, rerun with `--billing`. That also checks both Pro prices through read-only provider requests. Blank payment configuration supports UI-only staging with checkout disabled, not payment sign-off.

## Payments and recovery

Create two sandbox products: Pro USD 2/month as recurring and Pro USD 10
lifetime as one-time. Use zero trial days on monthly. Configure a sandbox webhook
at `https://staging.tinyurls.in/billing/webhook/dodo`. Never configure live keys
or live webhook destinations on staging. The app blocks live provider requests in
staging.

Put the monthly and lifetime products in one Dodo product collection if that is
how the Dodo account organizes checkout options. Disable multiple simultaneous
subscriptions in the merchant settings. Review monthly cancellation and lifetime
refund behavior explicitly.
See [Dodo product collections](https://docs.dodopayments.com/features/product-collections).

Configure Hostinger cron to execute `php /verified/private/app/artisan schedule:run`
each minute with the same PHP version and account. The scheduler runs
`billing:reconcile` every ten minutes, with an overlap lock. Monitor command failures
and logs. It reads known subscriptions and recent unbound checkout sessions from
Dodo; it never creates charges or changes subscriptions at Dodo. Paid access is
restored only after provider/account/product validation. On API failure, access is
not invented and duplicate-subscription protection remains active. A signed-in
customer can also use **Billing → Refresh payment status**.

Full refunds, disputes and ambiguous provider records still require support review.
The recovery path refuses refunded initial payments; it does not implement refund
adjudication. Do not treat the automated local tests as a real merchant checkout.

## Acceptance checks

- Confirm HTTPS, the staging banner, noindex headers/meta, and `/robots.txt` disallows all crawling. Confirm `.env`, composer files, and application source are not reachable over HTTP.
- Verify staging cookies are host-only and named `tinyurls_staging_session`; production sessions remain untouched.
- Use only synthetic users. Confirm Free/Pro route access, paid ad suppression, analytics limits, CSV, passwords/expiry, campaign reports, bulk creation, scoped API and quotas.
- Complete monthly and lifetime sandbox checkout, then verify activation, monthly renewal/cancellation/expiry/failure, lifetime refund expiry, duplicate/out-of-order events and missed-webhook recovery.
- Confirm a return URL alone cannot upgrade an account; check account separation and provider ownership mismatch handling.
- Staging mail defaults to a local log and third-party ads/analytics are blocked. Real deliverability and production ad consent remain separate launch checks.
- Recheck the main site's homepage, login and an existing short link without modifying production data.

`php scripts/smoke-staging.php` runs HTTPS login and route checks for synthetic
Free and Pro accounts against this staging host/database only. It
checks global/per-link analytics with synthetic clicks, CSV/bulk access and paid
ad suppression. It removes only the accounts/subscriptions/links it creates in
`finally` blocks. It does not exercise a payment provider or establish payment
readiness. Failures return a nonzero process exit code.

For strict MariaDB/MySQL, referrers are normalized in a derived table before
aggregation. Keep `ONLY_FULL_GROUP_BY` enabled; do not weaken the database mode
to hide analytics query errors.

Record actual deployment time, artifact checksum, database identity, PHP version and
smoke-test results only after deployment. Keep the prior staging release for rollback;
do not drop new tables or restore an old database over newer records.
