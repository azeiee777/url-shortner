# Direct redirect links — 5 December 2026

Status: implemented and tested locally. Not committed, pushed or deployed.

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
