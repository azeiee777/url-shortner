# Staging deployment — 21 September 2026

Status: application deployed at https://staging.tinyurls.in/; payment acceptance
and hosting stability are **not complete**. Production was not deployed or migrated.

Update: pricing has since been simplified to Free, Pro Monthly (USD 2/month)
and Pro Lifetime (USD 10 one-time). Current billing readiness expects only
`DODO_PRO_MONTHLY_PRODUCT_ID` and `DODO_PRO_LIFETIME_PRODUCT_ID`; older
Creator/Growth references below describe the original staging snapshot and are
legacy context, not the current launch configuration.

## Environment

- Independent Hostinger PHP/HTML website; web and application CLI PHP 8.3.33.
- Private app: `/home/<hosting-user>/domains/staging.tinyurls.in/app`.
- `public_html` links to `app/public`, not the repository root.
- Original Hostinger placeholder preserved in `public_html.hostinger-backup-20260921`.
- New database `<hosting-user>_tiny_staging`, new user `<hosting-user>_tiny_stage`.
  Before migrations, verified the database was empty and this user could see only
  its staging database and system schemas. No production data was copied.
- New application key; private `.env` mode 0600. No credentials in this record.
- Base source artifact: `tinyurls-staging-20260921-001352.tar.gz`.
  SHA-256: `A705649469D032F07D3FBEA86F1F9269919791FA571F1B191BBED77A16B517B9`.
  Remote checksum verified before extraction. Subsequent staging updates were the
  PHP-binary-aware deployment script, strict-database analytics fix, metadata
  escaping correction and smoke test.
- Locked production dependencies installed; platform checks, additive migrations,
  config/route/view caches and non-billing readiness checks passed.

## Verification

- Local regression suite: **54 tests, 591 assertions passed**.
- HTTPS synthetic Free, Creator and Growth logins passed. Dashboard, global and
  individual-link analytics (with clicks), billing and API-settings pages rendered.
  CSV access: Creator/Growth allowed, Free redirected. Bulk access: Growth allowed,
  Free/Creator redirected. Paid pages did not contain ad placements/provider scripts.
  Plan resolution and analytics windows were 30/365/730 days. Synthetic accounts,
  subscriptions and links were removed after each test.
- Found and fixed a strict MariaDB/MySQL GROUP BY error in the referrer breakdown.
  A derived-table normalization now preserves direct-traffic grouping, account
  scope and date filtering without weakening SQL mode. Regression coverage added.
- Repeated smoke attempts exposed intermittent TCP MySQL connection failures
  (`Operation not permitted`). Verified that Hostinger's local UNIX socket reaches
  the same isolated database/user, changed only staging's DB_HOST to `localhost`,
  and rebuilt its config cache. A full three-plan HTTPS run then passed, but
  another repeat failed with the same error using `localhost`. **The connection
  change did not resolve the intermittent failure.** Both transports can work;
  the exact host-side cause is not established. Hostinger resource/database
  restrictions need inspection before stability sign-off. Do not treat a single
  passing smoke run as proof of reliability.
- Browser checked the deployed landing page and its contrasting white navigation.
  Corrected double-encoded ampersands in titles/social/schema metadata and added
  a regression test. The public preview's automatic host challenge completed.
- Homepage, pricing, about, contact, login, register, privacy policy, terms, refunds,
  QR tool and celebration pages returned HTTP 200. HTTP redirects to HTTPS.
- Staging robots disallows all crawling; `X-Robots-Tag: noindex, nofollow` confirmed.
  Dedicated `tinyurls_staging_session` cookie is Secure, HttpOnly, SameSite=Lax and
  host-only. `.env` and log requests were denied; composer source was not served.
- Production homepage and login returned HTTP 200. Production files, database,
  application key and PHP version were not modified. No existing production short
  link was used for testing, to avoid adding synthetic customer click data.

## Incomplete acceptance items

1. Dodo sandbox API/webhook keys and the two current Pro product IDs are absent.
   Billing readiness correctly reports action required for Pro monthly and Pro
   lifetime. Checkout remains disabled. Expected founding USD prices: 2/month recurring
   and 10 one-time. No provider payment, activation, renewal, cancellation,
   lifetime refund, portal change or webhook delivery has been verified.
2. Submitted an every-minute custom Hostinger cron job:
   `/opt/alt/php83/usr/bin/php /home/<hosting-user>/domains/staging.tinyurls.in/app/artisan schedule:run`.
   Save was submitted, but the persisted job list could not be verified because
   browser approval verification hit a usage limit. **Check whether it exists
   before creating another job.** CLI schedule listing/run passed; the billing
   reconciler skips work while the Dodo API key is absent.
3. Staging deliberately uses log-only mail and no third-party ads/analytics.
   Production email delivery, ad consent, backup restoration, load testing and
   real merchant payment acceptance remain separate launch requirements.
4. Resolve the intermittent SQLSTATE HY000/2002 `Operation not permitted` error
   described above. Repeated acceptance runs have produced HTTP 500 on an
   authenticated request while successful runs verify the same plan gates.
   It also occurs over the verified local socket, and no SQL mode or security
   protection was disabled. Inspect hosting resource and database restrictions;
   no underlying cause has yet been confirmed.

See [STAGING.md](STAGING.md) for deployment and payment acceptance instructions.
