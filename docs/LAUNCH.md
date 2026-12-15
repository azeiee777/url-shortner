# Production launch checklist

This release is implemented and locally tested, not a declaration that a live merchant account, production migration, legal obligations or capacity have been verified.

## 1. Preserve existing customers

- Take and test restoration of an encrypted database backup and uploaded files. Record the deployed commit and retain its matching vendor directory/release artifact.
- Use a staging copy of the production database with personal data protected and outgoing mail/payments disabled. Test on the same database engine and version as production, not only SQLite.
- Upgrade the server to PHP 8.3+ with Composer-required extensions before this release. Check `composer check-platform-reqs --no-dev`.
- Keep the existing APP_KEY, database, session driver/store, cookie name/domain and filesystem paths. Never regenerate the production key. PHP session serialization is explicitly preserved for existing sessions.
- Review `php artisan migrate --pretend` on staging. These SaaS migrations add tables/columns and preserve records. Never use `migrate:fresh`, `db:wipe`, a demo seeder or a rollback against production.
- Audit existing custom aliases against new routes (notably pricing and billing) before release; resolve any collision without silently breaking shared links.
- Test old short links, existing password hashes, login, logout, password-reset mail, QR links and analytics. Test banned-account restrictions and admin routes.
- Preserve legacy Dodo product IDs and subscription records. Existing Creator, Growth, weekly, annual and agency records map to Pro locally; existing subscriptions are not repriced at the provider. Review any previously contracted entitlement differences before migration. New subscriptions require a recorded, account-bound checkout; old paid customers missing a subscription record need a verified import before launch, not email-based automatic matching.

## 2. Payment setup

Create two distinct USD products in Dodo:

| Environment variable | Amount in cents | Frequency |
| --- | --- | --- |
| DODO_PRO_MONTHLY_PRODUCT_ID | 200 | Recurring every 1 month |
| DODO_PRO_LIFETIME_PRODUCT_ID | 1000 | One-time payment |

Use zero trial days on the monthly product and keep advertised amounts aligned with `config/plans.php`. Review provider tax, discount and currency settings so checkout does not surprise the customer. The server verifies the product amount, currency and interval/type before creating a checkout.

Founding offers are capped at 100 confirmed $2/month customers and 10 confirmed $10 lifetime customers. Both limits, and an optional end date for lifetime, are set in Admin → Launch offer. `founding_offers` serializes checkout admission; `founding_offer_purchases` records one immutable spot per verified paid customer and interval. Complimentary access and unverified checkouts do not appear in public purchase counts. Hosted Dodo checkout sessions expire after 24 hours by default, so in-progress sessions reserve capacity for 25 hours (including a one-hour settlement/webhook buffer). If all remaining capacity is in progress, checkout pauses without calling the offer sold out. If a delayed payment arrives after a reservation ages out, honor the verified payment and investigate any cap overrun; do not deny features to a charged customer. Do not announce a new price until it is actually configured and tested. Keep existing Dodo product IDs for current customers when future products are added.

Set API and webhook keys via the host's secret manager/environment, never source control. Use `https://test.dodopayments.com` and test-mode keys/products first. Configure the webhook at `https://YOUR_DOMAIN/billing/webhook/dodo` and enable subscription activation, update, renewal, plan change, on-hold, cancellation, failure, expiry, pause and past-due events supported by the provider, plus payment/refund events for lifetime purchases.

Test monthly activation, duplicate webhook delivery, out-of-order events, account binding, cancellation at period end, renewal, failed payment, expiry, portal access and retry delivery. Test lifetime activation and full-refund expiry. Visit the success page without payment and confirm the account remains Free. A return URL is not payment evidence. Configure hosting cron for `artisan schedule:run` each minute; `billing:reconcile` repairs missed subscription events and recent unbound checkouts using verified provider reads. Monitor failures. Customers can also refresh billing status. Do not bypass duplicate-subscription checks when provider verification fails.

Checkouts cannot be freely switched for 30 minutes while an earlier checkout is pending; this guards against accidental double subscriptions. Active subscriptions are managed through the provider portal. Confirm the portal offers the intended cancellation and payment-method controls for your Dodo account.

Full refunds, disputes, manual provider changes and undelivered webhooks need an operational reconciliation process. The app does not automatically adjudicate refunds or chargebacks. Monitor Dodo deliveries, retry failures and reconcile provider state with local entitlements; revoke/refund only after verifying the relevant account and payment. Document your support process before accepting money.

Only after sandbox approval set live keys, live product IDs and `DODO_PAYMENTS_BASE_URL=https://live.dodopayments.com`. Run `php artisan saas:check --billing --verify-products`. This checks configuration and provider product prices, not a live charge or merchant approval. Complete a real merchant-authorized checkout/cancellation verification separately. Use the separate [Hostinger staging guide](STAGING.md); never copy live credentials into staging.

## 3. Free advertising and paid experience

- House promotions are enabled by default. Real third-party ads stay off until explicitly configured.
- Verify ownership of ADSENSE_CLIENT; provide approved numeric INLINE and BOTTOM unit IDs. The legacy TOP placement is no longer displayed. Enable ADS_ENABLED only after provider approval and applicable regional consent/CMP integration. There is no built-in certified consent manager.
- Keep placements clearly labelled and separated from action buttons. Do not enable automatic interstitial/vignette ads, forced clicks or ads that obstruct shortening.
- Check Free has one inline home placement below the feature section and bottom inventory on tools/workspaces. No placements belong above the hero, on About or on Contact. House upgrade cards appear only on home/public tools; workspaces already have plan-specific prompts. Signed-in Pro users must have no ad units, promotions or provider script.
- Authentication, billing, legal, protected-link and redirect routes deliberately have no ads. Shared links redirect directly; paid links never turn into forced ad interstitials after downgrade.
- Test after CDN/page-cache configuration. Never cache an authenticated page publicly or leak a Free response containing ads into a paid session.

## 4. Operations and privacy

- Set APP_ENV=production, APP_DEBUG=false, HTTPS APP_URL and SESSION_SECURE_COOKIE=true. Configure trusted proxies for your actual deployment. Keep secrets out of logs.
- Configure a real mail sender with SPF/DKIM and verify password-reset delivery. The readiness command only checks configuration, not delivery.
- Review Terms, Privacy, Refunds, support email, operator identity and jurisdiction with the business owner. The supplied text is a draft, not legal approval.
- Review Google Analytics, external fonts/CDNs, geolocation and ad processors for consent/privacy requirements. Configure Safe Browsing with a restricted key if using the external layer.
- Define actual analytics retention/deletion and account-deletion procedures. Plan windows limit reports; they do not automatically purge older database records.
- Monitor HTTP errors, redirect latency, mail delivery, payment webhook errors, subscription discrepancies and DB growth. Review rate limits under load; no production load benchmark is claimed.
- Set alerts and an on-call/support owner. Test a restoration, not just creation of a backup.

## 5. Deployment and rollback

CI now runs PHP 8.3 tests, Composer validation/audit and template/route compilation. Pushes do not deploy automatically. Configure required reviewers on the GitHub `production` environment; the workflow cannot create those account settings for you.

After staging and verified backups, dispatch the workflow on master with deploy and backup confirmations. It refuses dirty server checkouts and uses a fast-forward update, never a hard reset. A failed deployment stays in maintenance mode so broken/mixed dependencies are not exposed. An operator must inspect and restore a coherent code/vendor release before reopening.

For a manual release, install the locked dependencies, verify platform requirements, enter maintenance, clear stale config, run only pending additive migrations, rebuild config/routes/views, run `php artisan saas:check` (and `--billing` when enabling sales), then reopen and smoke-test. Keep the prior release ready. Rollback the code/vendor artifact without dropping the new tables or restoring a stale DB over new customer data. Never run Composer update on production.

SQLite feature tests and local browser QA do not replace staging on production MySQL, real delivery tests, accessibility review or capacity testing.

## 6. Commercial follow-through

Sell concrete outcomes: Pro keeps published links editable and measurable, removes signed-in ads, organizes campaigns and automates repeat work. Avoid advertising unimplemented custom domains, teams or SLAs.

Track signup-to-first-link activation, recurring active users, upgrade conversion, payment failure, refunds and cancellations. Interview users before adding higher-priced tiers. As arithmetic only, 5,000 monthly Pro accounts at $2/month generate $10,000/month gross before taxes, processing fees, refunds, hosting and acquisition costs. Lifetime purchases are cash events, not monthly recurring revenue. This is a target scenario, not a forecast or guarantee.
