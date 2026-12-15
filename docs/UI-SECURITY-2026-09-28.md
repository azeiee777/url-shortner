# UI and security maintenance — 28 September 2026

Deployed to https://tinyurls.in. No database migrations, customer edits, session
purges, subscription changes, payment configuration changes, or AdSense account
changes were performed.

## UI fixes

- Replaced the unavailable `fa-sparkles` icon on the homepage and registration page.
- Public and admin layouts now share self-hosted Font Awesome Free 6.5.1, including
  its original license and font files. No external icon CDN dependency remains.
- Improved landing-page mobile type sizes, feature-card alignment, badge contrast,
  icon colours, and visible keyboard focus.
- Improved admin filter alignment, dark-hero button contrast, long-name wrapping,
  sidebar icon contrast, and mobile header alignment.
- Added a mobile navigation backdrop, explicit close button, Escape handling,
  focus containment/restoration, inert background and a skip-to-content link.
- Link deletion dialogs now have labels, keyboard focus handling, safe default
  focus on Cancel, Escape dismissal and a bounded reason field.

## Security fixes

- Password recovery now uses the same public response for known, unknown and
  throttled accounts. Mail failures are logged without credentials or addresses.
- Password-reset links use the configured application origin. Trusted-host
  middleware is enabled outside local/test environments.
- Enabled authenticated-session password fingerprints; seeded new login and
  registration sessions. Password changes invalidate previously fingerprinted
  sessions. Admin password changes also rotate remember-me tokens.
- Preserved sessions that predate this rollout: they acquire a fingerprint on
  their next authenticated request. Consequently, an untouched legacy session
  cannot be retrospectively invalidated by comparing an unrecorded old hash.
  No blanket sign-out was performed.
- Banned users cannot complete login or access `/api/user` with existing tokens.
- Sensitive/authentication responses use private no-store caching. Recovery
  pages use `no-referrer`. Added base-URI, object and framing restrictions without
  blocking the existing scripts required by checkout, analytics or advertising.
- Hostinger replaced the PHP CSP with its own header; additive rules in both
  `.htaccess` files now provide the merged policy including HTTPS upgrading.
- New/edited short links reject embedded credentials, private/local hostname
  forms, IPv6 literals and alternate numeric IP forms. Trailing-dot hostnames
  cannot bypass existing domain/shortener blocklists. Existing redirects are
  unchanged; there is no new destination-fetching service.
- Removed raw safety-provider exception/response details from operational logs.
- Removed user-controlled alias interpolation from executable admin handlers;
  escaped data attributes and `textContent` are used instead.

## Verification

- PHPUnit: **81 tests, 1,024 assertions passing**, including compatibility,
  subscription entitlements, signed webhooks, CSRF and the new security tests.
- Composer production lock-file audit: no reported advisories. The deployed lock
  file matches the audited local file. No dependencies were upgraded.
- Browser QA: mobile homepage, pricing, admin users and analytics have no page
  overflow at the tested 390px viewport. Desktop admin, delete-dialog cancellation,
  menu open/close and background inert state verified. No customer data deleted.
- Live browser: shared icon stylesheet loaded, no missing icon pseudo-elements
  on the homepage; a real free-page ad rendered without interaction.
- Live HTTP: homepage, pricing, about, contact, login, registration, recovery and
  QR tool return 200. Icon CSS/fonts and admin JavaScript return 200 with suitable
  content types. Pricing/auth pages remain ad-free; eligible free pages keep ads.
- Live negative checks: tokenless shortening POST returns 419; unsigned billing
  webhook returns 401. Reset pages return `no-store` and `no-referrer`, and the
  merged CSP is present. No valid purchase or shortening request was submitted.
- Read-only production rendering: admin dashboard/users/links/analytics/blocked
  URLs, user dashboard/analytics and billing management all return 200.
- Production preflight confirmed debug off, HTTPS app URL, secure session cookies,
  compatible PHP session serialization, SMTP transport and fingerprint support.
- Before deployment, tested `.env`, `.git/HEAD`, log, Composer-source and preview
  script paths did not expose source/configuration (403 or 404).

## Release and rollback

Private remote artifacts are under `/home/<hosting-user>/.codex-deploy/`:

- `security-ui-before-20260928.tar.gz`: original 19 application/view/style files.
- `security-ui-20260928.tar.gz`: reviewed release; SHA-256
  `0e9556c7fd12aa77856e89e391870af32128a60b6d04d16bf486130ec72598e4`.
- `security-headers-before-20260928.tar.gz`: original two web-server rule files.
- `security-headers-20260928.tar.gz`: additive hosting-header fix.
- Before/after checksums verified; only compiled route/view caches were cleared.
  No application-data cache or sessions were cleared.

Rollback should restore the two before archives into the verified live root,
then clear compiled routes/views. The added assets may remain inert on disk.
Do not roll back the database or overwrite `.env`.

## Boundaries

This is a targeted code/security review, not a comprehensive penetration test.
No real payment was charged and no password-reset email was sent to a customer.
Configured SMTP is not proof of inbox delivery. Google safety checks still degrade
to existing local checks on provider failure; they cannot guarantee a safe link.
AdSense Auto Ads and its running experiment remain unchanged. A strict script
allowlist CSP and a complete abuse/consent review need separate compatibility work.
