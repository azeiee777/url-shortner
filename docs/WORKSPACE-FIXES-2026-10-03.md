# Workspace creation and navigation — 3 October 2026

Deployed to production with a scoped seven-file backup. No database migrations, account edits, payment configuration changes or entitlement changes.

- Workspace composer now exposes optional custom keys using the existing `customLink` request contract, with 3–80 character validation, availability/reserved-key checks, retained input and inline errors.
- Admin create/edit account passwords now require eight characters, consistent with registration, reset and link protection. Confirmation remains required; existing password hashes are unchanged.
- Signed-in homepage visits redirect to the workspace. Unauthorized admin requests from signed-in non-admin users return to the workspace without granting admin access. Guests still see the public homepage; logout remains unchanged.
- Composer layout verified on desktop and at 375px mobile width with no horizontal page overflow.

Verification: 131 tests passed (1,612 assertions). Production owner session confirmed `/` redirects to `/dashboard`, custom-key input renders, and admin creation/confirmation fields both specify `minlength="8"`. No live test accounts or links were created.

Rollback backup (private, outside web root): `/home/<hosting-user>/.codex-deploy/tinyurls-mail/workspace-before-20261003.tar.gz`. Release: `workspace-release-20261003.tar.gz`. PHP syntax checks passed on Hostinger; compiled views cleared after deployment.

This is a focused regression check of creation, password and navigation flows, not a claim that every possible application issue has been eliminated.
