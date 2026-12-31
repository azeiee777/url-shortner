# Dashboard filters and security-records UI — 12 October 2026

Status: LIVE. Only two Blade views were deployed: the shared dashboard date filter and admin security records. No database, account, entitlement, payment or cached-configuration changes.

- Date presets, From and To fields stack below 600px on both dashboards. Apply/Reset share a bounded action row. Intermediate widths use two columns; date inputs cannot force their grid wider, and mobile inputs use 16px text.
- Presets still update automatically; custom From/To ranges still require Apply. Existing filter logic, search/campaign preservation and date semantics remain unchanged.
- Security records now use the shared admin hero, labelled filter card, activity header and paginated table styling. Six grouped columns show UTC timestamps, event badges, user/link references, destination snapshots, IP/location and request details.
- Scoped wrapping overrides the admin table's global nowrap rule. URLs, IPv6 addresses and route/browser strings cannot overlap adjacent cells. Long URLs remain scrollable within their cell; browser signatures expand on demand. Mobile horizontal scrolling stays inside the labelled keyboard-focusable table container.
- Data remains escaped. Admin-only access, private/no-store responses, logging, OTP and GeneralApp/APK policies were preserved.

Validation: 152 tests passed / 1,775 assertions. New regression tests cover the shared mobile layout, long/escaped record contents and 25-row filtered pagination. Earlier isolated Chrome checks at 390px confirmed admin and user date fields stack without overlap; security filters stack and the document stays at its viewport width. Production CLI HTTP-kernel render checks return 200 with new layout markers and mobile rules for `/admin`, `/dashboard` and `/admin/security-events`. Production OTP checks confirm Gmail OTP, mandatory verification, pending-account denial, verified-owner access and protected app route coverage.

Recoverable scoped source backup: `/home/<hosting-user>/.codex-deploy/responsive-records-before-20261012-131602`. Installer verified exact production baseline hashes and compiled Blade syntax, atomically replaced the two views, cleared compiled views and confirmed cached config was unchanged. Rollback restores those two backed-up views and clears view cache; no database rollback is needed.

Remaining separate acquisition work: Search Console query/index-coverage evidence is not yet verified. Public informational tool pages are a proposed growth improvement, not part of this UI release; working tools remain protected by mandatory verification.
