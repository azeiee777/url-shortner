# Mandatory account verification and incident records — 9 October 2026

Later production update: link-specific creation, preview-click and outbound audit records are now LIVE; see [LINK-SAFETY-2026-10-09.md](LINK-SAFETY-2026-10-09.md). General all-request visitor auditing remains off. Public short links now require a destination preview and apply mandatory GeneralApp/APK blocks. The earlier rollout notes below describe the OTP release before this later change; SMTP setup is superseded by the approved and tested existing Gmail API connection.

Status: mandatory email verification and OTP are now LIVE on 9 October. User approved the existing Gmail API instead of SMTP. Gmail API was already enabled; the existing refresh grant and matching sender were validated. No new Google keys, OAuth scopes, mailbox read access or SMTP credentials were created. One delivery test went to the existing verified site owner; Google accepted submission and the user confirmed receipt. Guest creation remains blocked and protected app routes now reject unverified accounts. Correct-email, resend-code, confirmation, logout and recovery remain accessible. Existing public redirects and already-verified accounts are preserved. Expanded visitor auditing remains inactive pending retention policy; this mail rollout does not claim new incident logging is live.

OTP deployment: baseline-checked scoped code changes, full private database/env/cached-config backup `/home/<hosting-user>/.codex-deploy/otp-before-20261009-105053`, additive security-record migration (unused audit table is not populated), Gmail OTP enabled first with gate off, then mandatory gate activated after human receipt confirmation. Only `account_security` cached configuration changed; payment and existing mail connection settings were preserved. 146 local tests passed / 1,724 assertions, including Free non-admin Gmail OTP send and confirmation. Production checks passed: OTP/Gmail live, schema present, pending account denied, verified owner allowed, app routes covered, public redirects preserved, compiled Blade syntax valid. A real guest HTTP tool request ended at `/login` with a login form.

Production release: scoped two-file patch, baseline checks and private recoverable backup at `/home/<hosting-user>/.codex-deploy/guest-gate-before-20261009-104208`. No database mutations or payment/configuration changes. Production route/view caches cleared and deployed PHP lint passed. Homepage returned 200 with sign-in CTA and no guest creation form. Public redirect route remains outside authentication middleware. Local suite after the guest gate: 145 tests passed / 1,719 assertions. Adjusted destination-validation test to authenticate, preserving validation coverage under the new policy.

Validation: full local suite passed, 144 tests / 1,706 assertions. Eight new security tests cover access gates, OTP binding/expiry/attempt limits/single use, email changes, old signed-link rejection, SMTP rollback, creator attribution, spoofed forwarding headers and admin-only record access. Real SMTP inbox delivery and production rollout remain untested.

## Read-only production check

Private CLI readiness check reports current mailer `gmail` (Gmail API), Gmail SMTP host false, matching SMTP username false, SMTP password absent, config cached. No credentials or customer records were printed. A queue worker is not needed for the proposed synchronous OTP delivery.

## Candidate changes

- `ACCOUNT_REQUIRE_VERIFIED`: protected app routes reject guests and unverified accounts, including paid/admin users. Public marketing/legal pages and existing public link redirects remain accessible. Tools that previously ran client-side are gated at their page route.
- `EMAIL_VERIFICATION_OTP`: six-digit cryptographically random code, stored hashed and bound to the current account/email, ten-minute expiry, five attempts, single-use under a row lock. Account resend cooldown plus endpoint/IP throttles. SMTP failure rolls back replacement challenge. Old signed links cannot verify an account in OTP mode.
- Correcting email requires the current password, invalidates the previous challenge and API tokens, and does not extend the unverified cleanup deadline.
- Sender fixed to `zehntechnology@gmail.com`, name Zehn Technology, SMTP transport only for OTP. Password reset and other mail are not silently switched.
- `SECURITY_AUDIT_ENABLED`: server-observed IP, UTC timestamp, bounded browser signature, account/link IDs and approximate location for application web requests and authenticated link API requests. No request bodies, query strings, cookies, credentials or OTPs. Link creation and its evidence commit atomically. Audit persistence failures stop new creation but do not break public redirects; visit logging failures produce redacted operational errors.
- Admin-only paginated security records with IP, account, link and event filters; private/no-store responses. Creator records remain after account/link deletion because identifiers are not cascading foreign keys.
- Geo lookup failures no longer discard click IP records. Referrers on future clicks are reduced to hosts to avoid retaining query secrets.

## Activation checklist / blockers

1. Securely configure Gmail SMTP (smtp.gmail.com, authenticated mailbox matching sender, encrypted transport, Google App Password where supported). Do not put secrets in chat, Git or public paths. Existing Gmail API OAuth connection is not an SMTP password.
2. Agree on bounded security-log retention and incident preservation/export procedures before enabling visit auditing. No automatic evidence deletion has been added. These logs are not tamper-proof and must not be presented as proof of a person's identity.
3. Backup production DB and scoped source/config privately. Deploy only scoped files; run only `2026_10_09_000001_create_account_security_records.php`. Preserve cached billing credentials; do not blindly rebuild production configuration.
4. Test real SMTP receipt and OTP confirmation using an approved owner-controlled non-admin test account, including resend and change-email. Automated tests mock mail and do not prove inbox delivery.
5. Enable verification lifecycle plus both account flags together after successful delivery. Confirm existing verified owner/admin access, pending account gate, API denial, public redirects and entitlements. Enable auditing only after retention decision. Review Hostinger proxy topology before trusting any forwarded IP header; arbitrary X-Forwarded-For is never accepted as evidence.
6. Roll back scoped code/flags if regressions occur; additive tables may remain, but do not drop collected evidence.

## Explicit limits

Historical missing IP/location cannot be reconstructed. Geo IP may show a VPN/provider location and is not exact physical location. Static asset requests and requests rejected before Laravel are not captured by application middleware; server access logs require a separate retention/access review. This change is not a complete penetration test, malware scanner, identity check or guarantee against fraud. Past abusive links need concrete aliases/destinations to investigate and disable without guessing or mass-blocking legitimate APK links.
