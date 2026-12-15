# Link safety and incident records — 9 October 2026

Status: deployed to production and verified. Existing accounts, links and paid entitlements were preserved; no links were deleted and payment settings were not changed.

## Live behavior

- Every existing short link opens a destination preview instead of immediately redirecting. Safe destinations show their host and complete escaped URL. Password-protected destinations remain hidden until unlocked.
- GeneralApp is a mandatory URL-level block, including case, percent-encoded and separator variants. Administrator approvals cannot override it. Matching existing links are blocked too.
- URLs containing `.apk` are blocked outside an HTTPS Google Play app listing on the exact `play.google.com` host and `/store/apps/details` path with a valid package ID. GeneralApp remains blocked even on a Play listing.
- Blocked destinations return HTTP 403, use a red warning, and have no Continue button. HTTP destinations receive a red warning. Expired links and password protection remain enforced.
- Continue uses a CSRF-protected, single-use, ten-minute session token bound to the current link destination and protection settings. Safety is checked again before forwarding. Logging failures stop forwarding rather than silently lose evidence.
- Guests cannot create links, and protected application functionality still requires verified email via the existing Gmail OTP connection.

## Records

Admin records: `https://tinyurls.in/admin/security-events`, accessible only to verified administrators, with pagination and IP/account/link/event filters.

- Initial link requests record server-observed IP, UTC timestamp, link ID, signed-in viewer ID where available, destination snapshot, bounded user agent, browser/device data, referrer host only, and best-effort country/city.
- Link creation and creator evidence commit atomically. Creator evidence includes the actor account, IP, UTC timestamp, destination and approximate country/city.
- Continue actions are separate outbound audit events; they do not increment clicks again. Click counts represent preview requests, including blocked/protected/expired attempts, not confirmed destination landings.
- Link-specific audit logging is enabled. General all-request visitor auditing remains disabled. No automatic evidence deletion was introduced. Privacy copy describes the link-specific records.
- Historical creator IPs cannot be recovered. Existing missing snapshots remain explicitly unavailable. Geo-IP is approximate and may identify a VPN/provider, not a person's physical location. These records are not tamper-proof identity evidence.
- URL checks cannot detect a renamed/hidden APK or a later external redirect whose URL does not expose the filename or keyword. This release is not remote-file inspection or a guarantee against fraud.

## Deployment and verification

- Recoverable private source/database backup: `/home/<hosting-user>/.codex-deploy/link-safety-before-20261009-112400`.
- Exact production baseline checks, PHP lint, additive migration, atomic scoped source replacement and route/view cache clearing completed. Production cached configuration stayed unchanged; link auditing uses the enabled default.
- Migration `2026_10_09_000002_add_link_security_context.php` adds nullable destination snapshots to security events and clicks, plus nullable viewer account ID to clicks.
- Local suite: **150 tests passed, 1,756 assertions**.
- Production scan: **7 GeneralApp links** and **3 other APK-related links** match the mandatory block. No customer-level records or credentials were printed.
- Production HTTP checks: blocked link returns 403 without Continue; safe owner link returns a preview with full URL and no external redirect. Compiled preview/admin/privacy templates pass syntax checks.
- Chrome checks: safe preview renders correctly; admin records page loads with four filters and a paginated 25-row table, without exposing records in diagnostic output.
- Diagnostic preview requests are recorded as smoke-bot clicks, not genuine website visitors. No external fraud destinations were visited.
