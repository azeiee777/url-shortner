# Session persistence and inactivity sign-out

Implemented on production, 13 October 2026 (IST).

## Policy

- Regular users: 30 minutes without activity.
- Admin accounts: 15 minutes without activity, including their workspace pages.
- A compact warning appears during the final two minutes. Stay signed in renews the deadline.
- Real interaction sends a throttled heartbeat; unattended/background tabs do not automatically renew authentication. Tabs share deadline updates through a random, session-scoped BroadcastChannel.
- The server enforces expiry before protected mutations/CSRF processing. Status and premature expiry checks do not extend the deadline. Client timestamps cannot override the server clock.
- Existing authenticated sessions without an idle timestamp receive an initial grace period instead of a forced sign-out.
- Long-lived remember-me reauthentication is rejected so it cannot resurrect expired authentication. New logins no longer issue remember-me cookies. A previously expired session may therefore require one new sign-in.
- Manual logout, bans and password-related security invalidation still apply. This is not a promise to keep users signed in indefinitely.

There is no single universal standard timeout; these risk-based settings follow OWASP's guidance on server-enforced inactivity limits: https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html

## Deployment contract

Production retains its existing file session driver, PHP serialization, session directory, cookie name/domain/path/options, APP_KEY and 120-minute storage lifetime. Storage lifetime is separate from the shorter authentication inactivity deadlines. No .env or cached configuration changes were made; the new idle defaults work with the existing configuration cache.

Do not run key:generate on an existing installation, clear session files, replace the persistent session directory, or change cookie identity when deploying a new build. Existing deployment operations did not conclusively identify the cause of previously reported sign-outs; preservation safeguards have now been added.

`scripts/session-deploy-guard.php capture <private-path>` saves only a compatibility profile and an exact synthetic file probe. `verify <private-path>` checks key/cookie/store compatibility and persistence, then removes only its own probe. No user session identifiers, credentials or customer records are printed. Keep the profile outside the publicly served directory.

The local GitHub deployment workflow and staging deployment script now capture before updating code and verify before reopening the app. The staging package includes the guard. These repository changes still need to be committed/pushed to activate them in remote CI; they have not been pushed by this task. Any other deployment process must use the same contract.

For future versioned release directories, use a shared session directory and preserve existing files before changing SESSION_FILES. Simply pointing a new release to an empty store will log users out.

## Release and verification

- Scoped 15-file production install, with baseline hashes, PHP/Blade lint, atomic per-file replacement and rollback backup.
- Backup: `/home/<hosting-user>/.codex-deploy/session-before-20261012-212906` (UTC timestamp).
- Encryption/cookie/store compatibility and synthetic session persistence verified across deployment; production cached configuration hash unchanged. No database migration or user/entitlement updates.
- Full test suite: 168 tests, 1,946 assertions. Nine focused session tests cover existing-session grace, user/admin expiry, denied expired mutations, heartbeat/clock abuse, CSRF, unverified-user restrictions and remember-cookie reauthentication.
- Local browser QA uses an isolated demo database and one-minute timeout only in a private, non-deployed router. Mobile warning verified at 390×844; Stay signed in renewed the countdown; unattended expiry navigated to login. Admin layout verified too; no browser errors observed.
- Private production verification: dashboard/admin/status render successfully, admin deadline 900 seconds, regular policy 30 minutes, no-store response, mandatory OTP/email verification still enabled.
- The existing Chrome production tab reached sign-in during final inspection. This does not establish a build-related session reset; that session's prior validity was not measured. No credentials were collected or authentication bypassed.

Unrelated local RecordSecurityVisit middleware registration was excluded from the scoped production Kernel update; deployed security behavior otherwise remains unchanged.
