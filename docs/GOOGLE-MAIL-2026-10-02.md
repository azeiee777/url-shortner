# TinyUrls Google mail setup — 2 October 2026

## Current state

- Google account: zehntechnology@gmail.com; dedicated TinyUrls Email project `<google-project-id>`, project number `<google-project-number>` in zehntechnology-org.
- Gmail API enabled. Google API Services User Data Policy accepted with explicit owner approval.
- OAuth Web client: TinyUrls Production Mail; callback `https://tinyurls.in/admin/mail/google/callback`; no JavaScript origins.
- Exposed initial client secret disabled and permanently deleted with explicit approval. Intermediate unused secret disabled. Fresh replacement downloaded, metadata validated, transferred with verified SHA-256 integrity, and the exact temporary local file removed with owner approval. No secrets recorded in this document/source code.
- Credential is `/home/<hosting-user>/.codex-deploy/tinyurls-mail/client.json`, mode 0600 in a 0700 directory outside public_html. The encrypted mail token will be stored alongside it. Keep the application key protected; it encrypts the token file.
- Explicitly approved and saved scopes: gmail.send, userinfo.email, openid. No profile, mailbox read, mailbox delete, full mail, or unrelated Cloud scopes selected. Homepage, privacy, terms and tinyurls.in domain saved in Google branding.
- On 2 October, resumed the owner's explicitly approved publishing action and confirmed Google displays **In production**. Google separately reports branding and sensitive data access are not yet verified; publishing is not Google review approval. Verification centre says branding must be verified/published before data-access review can be requested. Owner completed Google's authorization flow; production displays Sender connected, and the encrypted token file has mode 0600. Unattended email readiness still requires refresh validation and delivery confirmation.

## Deployed independently of email-verification enforcement

Owner-only setup: https://tinyurls.in/admin/mail/google

The private deploy installer added only seven mail integration files and precise route/provider insertion points. Production configuration cache was extended only with Gmail setup settings, preserving every preexisting cached entry. Mail default remains SMTP. No database migration/mutation ran, user/link counts were checked unchanged, and billing credentials/configuration were preserved. Anonymous setup requests redirect to login; homepage remains HTTP 200.

Private backup: `/home/<hosting-user>/.codex-deploy/tinyurls-mail/backup-20261001-225105` (server UTC timestamp).

Protection: configured owner ID 1 must still be an admin; other admins cannot access setup. Starting authorization requires the current TinyUrls password. Authorization state is owner-bound, random, single-use and expires in ten minutes. PKCE protects the code exchange. Google identity must match the configured verified Zehn email; a wrong account or excessive scopes cannot replace the connection. Codes/tokens/credentials never appear on the setup page or in error messages. Tokens are encrypted, atomically saved with mode 0600; refresh uses a file lock. API transport enforces the sender, preserves blind recipients and does not automatically retry ambiguous submissions.

Delivery test sends only to the configured Zehn mailbox, is rate-limited, and does not itself activate verification. Owner confirmed inbox receipt. A separate private refresh-grant/verified-sender check passed; no token or credential was printed. Gmail became the default mailer during the isolated verification rollout. Verification and recoverable cleanup were subsequently enabled; see `EMAIL-VERIFICATION-2026-10-01.md` for backups, preservation checks and rollout results.

After connection, the first agent test received HTTP 429. Laravel's numeric throttle counters were shared across connect/callback/test for the same owner. Added separate counter prefixes, preserving limits of 3/10/1 requests per minute respectively. A regression test exercises connect → callback → successful test → throttled repeat and verifies the connection counter remains independent. Eleven Gmail tests passed (53 assertions). Backed up production routes at `/home/<hosting-user>/.codex-deploy/tinyurls-mail/gmail-routes-before-throttle-20261002.php`, deployed only `routes/gmail.php`, passed production PHP lint, cleared route cache and verified all four routes. No configuration or account changes. One subsequent bounded delivery test succeeded: Google accepted submission to zehntechnology@gmail.com. Owner inbox confirmation remains pending; do not send repeated tests to infer delivery.

## Verification and remaining steps

122 local tests passed, 1,445 assertions. Ten Google mail tests cover owner access, password confirmation, PKCE/scopes, invalid/expired/replayed state, sender mismatch, missing/excessive scopes, encrypted tokens and refresh, MIME/Bcc delivery, redacted errors and fixed test recipient. An existing verification test's wall-clock flakiness was fixed by freezing time.

1. Publishing completed with the previous specific owner approval. Address Google's outstanding branding/data-access review requirements as needed; do not confuse Production status with verified sensitive scopes. The integration serves only the owner's sending mailbox; TinyUrls customers do not authorize Google access.
2. Owner signed in, confirmed the TinyUrls password and completed Google authorization. Do not reset passwords, fabricate sessions, or bypass password-confirmation flows.
3. Owner handled Google's unverified-app warning personally; agent did not bypass it. The callback accepted only the expected verified Zehn identity and allowed sending/identity scopes.
4. Encrypted token storage, owner inbox receipt and refresh-grant validation confirmed. Google review remains outstanding.
5. Separate lifecycle migration/code rollout completed with 124 passing tests and private code/config/database backup. Verification and recoverable cleanup are enabled. Existing unverified users received a full month at activation; zero accounts were overdue/removed at launch. A real signed verification email was submitted to the owner's account; owner link click and production verified-workspace return remain to be confirmed.

References: [Google OAuth clients and one-time secret downloads](https://support.google.com/cloud/answer/15549257), [Google server OAuth and refresh-token expiration](https://developers.google.com/identity/protocols/oauth2/web-server), [Gmail scopes](https://developers.google.com/workspace/gmail/api/auth/scopes).
