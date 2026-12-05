# Full user dashboard redesign — 1 October 2026

Replaced the tall sidebar layout with a full-width link/QR workspace. Added a compact dark link composer with mint action button, adjacent QR creation, compact plan access in the header, tighter summary metrics, simplified tool navigation and expandable date filters. Removed redundant analytics tab and routed the list's New Link action to the dashboard composer. Existing forms, authorization and entitlement checks preserved; account menu continues providing account/logout access.

Verification: 34 relevant dashboard, date-filter, SaaS and security tests passed (643 assertions). Desktop and 390px mobile browser inspection completed; mobile document and scroll widths matched at 375px. Expandable date filters visually confirmed. Production admin, user, QR tab and custom-date pages returned HTTP 200. No migrations, database mutations or payment changes.

Private backup: `.deploy/workspace-full-before-20261001.tar.gz`. Release: `.deploy/workspace-full-release-20261001.tar.gz`. Only dashboard template, composer partial and dashboard CSS deployed; compiled views cleared.
