# Recoverable deletion and workspace guide

Live release, 13 October 2026 (IST).

## Anchored tour refinement — live

The centered popup is replaced by six compact anchored steps: destination URL, custom key, Links/QR tabs, date filters, analytics and billing. A spotlight highlights the exact control; the page scrolls smoothly to it and a 320px-max card sits beside/above/below it with a pointer. Card position updates on scroll/resize. Short screens use a contained scrollable card. Reduced-motion preferences disable scrolling/card animation. Native modal semantics preserve keyboard containment and background inertness; Next/Back/Skip/Close, account-scoped completion and replay remain intact. No saved completion flags were reset.

All six steps checked in an isolated 390×844 mobile viewport: card inside viewport, no overlap with highlighted control. Desktop and 600×390 landscape checked, short-screen constraint confirmed; Finish closes tour and saves successfully. Temporary viewport reset. Full suite: 159 tests passed (1,893 assertions in this run).

Four-file, source-only deployment passed baseline hashes, Blade lint, source backup and post-install hashes. Backup: `/home/<hosting-user>/.codex-deploy/anchored-tour-before-20261012-211335`. Production dashboard/all recovery views HTTP 200 and existing transactional restore audit smoke passed. Database/configuration unchanged. Preview image locally in `.deploy/anchored-tour-proof-20261013.jpg`.

## Deletion behavior

- Users, links, QR codes, moderation attempts and celebration records use Eloquent soft deletion. All current interactive deletion paths retain their rows. Permanent model deletion is disabled for these models.
- Admin → Deleted records lists deleted records by type, with search, 20-row pagination, timestamps, history and icon-only restore controls. Access requires authentication, verified email and admin role. Restore is CSRF protected and rate limited.
- Deleted links are excluded from ordinary listings, creation counts and public preview resolution. Their aliases remain reserved. Click and security evidence remains available to admins through the analytics icon in Deleted records.
- Deleting an account disables login and revokes API/remember tokens but preserves ownership, billing records and existing public links. Deleting a link separately disables its public address. Restoring preserves bans, verification, expiry/password controls and subscription state; it never restores revoked tokens or bypasses destination checks.
- The previous admin deletion code orphaned links/QR codes. This release stops doing that. Previously orphaned ownership cannot be inferred or reconstructed automatically.
- New instance deletion/restoration events retain record type/ID, actor ID, UTC timestamp and supplied reason in `record_deletion_events`. Legacy deleted accounts remain visible even without earlier audit events. Bulk Eloquent query deletes retain deleted_at but do not trigger instance audit events; current interactive flows operate on instances.
- Financial/click/security records have no deletion UI and remain retained. Revoked API credentials, replaced/expired OTP challenges and password-reset tokens are intentionally removed rather than restored for security. Previously hard-deleted data is not automatically recoverable.

## Onboarding

- Four-step native modal: welcome, create/custom key, manage/measure, safety and account access.
- Next/Back, Skip, Close/Escape, progress indicators, keyboard focus containment, mobile layout and a replay button.
- Completion stored per account in nullable `users.onboarding_completed_at`; request cannot mark a different account complete.
- Skip/Finish persist; Close/Escape dismisses for that visit only. Save failure is visible and retryable. All onboarding endpoints retain mandatory verification.

## Validation and deployment

- Full suite: 159 tests / 1,894 assertions passed before release. Targeted recovery suite: 5 tests / 49 assertions passed after migration idempotence refinement.
- Isolated SQLite browser QA: Next/Back state, Skip persistence across refresh, desktop/modal and mobile 390×844, long URL wrapping and contained table scroll; page scroll width equals client width. Temporary viewport reset.
- Source-only production baseline reviewed against the candidate. 19 scoped files installed with candidate lint, source hash preconditions and atomic replacement.
- Additive migration adds deleted_at to four tables, onboarding completion to users, and deletion event table. Does not rewrite existing account/link/entitlement rows. Schema rollback deliberately refuses to remove recovery columns and silently resurrect deleted records; any rollback needs explicit data-preserving handling.
- Private source and affected-record backups: `/home/<hosting-user>/.codex-deploy/recovery-before-20261012-210254` (UTC timestamp; IST release date is 13 October). Includes private JSONL snapshots retained on the server, never output in chat.
- Production smoke: dashboard and all five deleted-record types HTTP 200; transactionally created/deleted/restored fixture and audit validated, then rolled back. Restore middleware includes auth, account.verified, admin and throttle. Mandatory verification and OTP both remain enabled. Cached configuration unchanged; no mail/payment settings changed.
- Installer and verification scripts retained locally in ignored `.deploy/` and privately on server. No customer records deleted or restored during verification.
