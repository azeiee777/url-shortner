# TinyUrls

URL shortening, QR tools and plan-aware link management built with Laravel 13 and PHP 8.3+.

## Plans

| Plan | Price | Included |
| --- | --- | --- |
| Free | $0 forever | Unlimited manual links, aliases, QR codes, 30-day analytics; ad-supported |
| Pro Monthly founding offer | $2/month for the first 100 confirmed monthly customers | Ad-free while signed in, editable destinations, passwords, expiry, UTM builder, campaigns, 100-link batches, API access, CSV, 730-day analytics |
| Pro Lifetime founding offer | $10 one time for the first 10 confirmed lifetime customers (limits are set in Admin → Launch offer) | The same Pro features for the lifetime of the account, without renewal |

Pricing will be revised after these founding spots are filled. No future price has been announced. Public remaining-spot counts come from verified provider purchases; in-progress checkout sessions reserve capacity separately and are never reported as completed purchases.

Prices are USD; applicable checkout taxes may apply. The authoritative catalog is `config/plans.php`. Existing links and accounts are preserved; upgrades are optional. Revenue is not guaranteed.

## Development and verification

Requirements: PHP 8.3+, Composer 2, SQLite for tests, and the PHP extensions required by Composer. Production database compatibility must be verified on staging.

```sh
composer install
php vendor/bin/phpunit
composer audit
php artisan view:cache
php artisan view:clear
```

**Back up `APP_KEY` and never change it.** Names, emails and IP addresses are encrypted with it; without it they cannot be recovered. See [the December 2026 release notes](docs/V3-RELEASE-2026-12-16.md).

Tests force an in-memory SQLite database, regardless of the local environment database.

For visual QA without touching your configured database:

```sh
php scripts/preview.php seed
php -S 127.0.0.1:8098 -t public scripts/preview.php
```

Open http://127.0.0.1:8098. Synthetic accounts: `free@preview.test`, `pro@preview.test`; password: `preview-only-password`. The preview uses its own SQLite file, disables payments and external ads, and must never be used as a production server.

## Payments, advertising and release

Read [the launch checklist](docs/LAUNCH.md) before deployment and [the isolated Hostinger staging guide](docs/STAGING.md) for staging.tinyurls.in. Checkout remains unavailable until explicit Dodo product mappings and keys are configured. A verified webhook or account-bound provider reconciliation, never a success-page visit, grants paid access.

TinyUrls is a product of **Zehn Technology**, Sector 132, Noida, Uttar Pradesh, India. Public support: zehntechnology@gmail.com. Brand details are centralized in `config/brand.php`. See [the SEO audit and search launch checklist](docs/SEO.md); rankings are not guaranteed.

Free users receive one contextual inline home placement, and approved ads can appear after workspace/tool content. About, Contact and the navbar/hero area have no ads. House promotions appear only on the home and public tool pages until real units are configured. Paid signed-in users receive no ad inventory or ad-provider script.

CI runs tests and a dependency audit. Production deployment requires a manual workflow dispatch, backup confirmation and the GitHub production environment approval. Do not bypass staging for the framework upgrade.

Billing recovery uses `php artisan billing:reconcile` (scheduled every ten minutes)
and a customer-facing refresh action. Configure the Laravel scheduler in hosting
cron. Production releases require `saas:check --billing --verify-products`;
staging uses `saas:check --staging` and sandbox-only billing.
