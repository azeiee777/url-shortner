# Direct redirect links — 5 December 2026

Status: deployed to production on 5 December 2026 and verified. Not pushed to GitHub.

## Behavior

- New boolean link field `direct` (default `false`). Pro accounts set it through `POST /api/v1/links` and `PATCH /api/v1/links/{id}`; omitting it on update keeps the current value. Free accounts get 403. The API returns `direct` on every link.
- A link redirects straight to its destination (HTTP 302) only when `direct` is true, the destination is HTTPS, it passes `LinkSafety::mandatoryPolicy()` and `LinkSafety::assess()`, it has no password, it is not expired, and its owner is still Pro, not deleted and not banned. Otherwise the existing expired, blocked, unlock or preview page is shown unchanged.
- Direct redirects use the same `private, no-store` / `no-referrer` / `noindex` headers as the preview. The click is recorded as before, and a `link.continued` outbound event is written, so admin outbound counts stay consistent. If that event cannot be written, the visitor gets the normal preview instead.
- Password-protected links never redirect directly, even after unlocking.
- Documented under "Create and update fields" on the dashboard API page.

Example create body:

```json
{"url":"https://example.com/statements/abc123.pdf","campaign":"Statements","expires_at":"2026-12-31T23:59:59+05:30","direct":true}
```

## Deployment notes

- Migration `2026_12_05_000001_add_direct_to_links.php` adds `links.direct` (boolean, default false). It is additive; existing links keep previewing.
- Run the migration before any client sends `direct`, otherwise link creation fails.
- Files: `app/Http/Controllers/LinkController.php`, `app/Http/Controllers/LinkApiController.php`, `app/Services/LinkManagementService.php`, `app/Models/Link.php`, `resources/views/dashboard/api.blade.php`, the migration, and `tests/Feature/DirectLinkRedirectTest.php`.

## Verification

- `tests/Feature/DirectLinkRedirectTest.php`: 9 tests (direct redirect, unflagged links, toggling, expired, mandatory block, assessed unsafe, password, HTTP, Pro-only and plan lapse).
- Full local suite: 178 tests, 0 failures (PHP 8.5 PDO deprecation notices only).

## Production deployment (5 December 2026)

- Production copies of the five changed files matched the previous commit except for the direct-link lines, so the exact committed files were uploaded.
- Private backup of the replaced files: `/home/<hosting-user>/.codex-deploy/direct-links-before-20261205.tar.gz` (local copy in `.deploy/direct-links-baseline-20261205/`). Release: `.deploy/direct-links-release-20261205.tar.gz`, also on the server.
- PHP lint passed on the server. Migration `2026_12_05_000001_add_direct_to_links` ran first (additive), then the files were replaced and compiled views/routes cleared. Cached configuration was left unchanged.
- Checks: home page 200, unknown alias 404. In-process smoke test inside a rolled-back transaction (`.codex-deploy/direct-links-smoke-20261205.php`): direct HTTPS link 302 to its destination with `private, no-store`; unflagged HTTPS and direct HTTP links 200 preview; one click recorded each; row counts unchanged after rollback.
- Rollback: restore the backup tarball and clear views. Leave the `direct` column in place (it defaults to false); do not run a destructive migration rollback.
