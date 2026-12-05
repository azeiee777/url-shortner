# Dashboard UI release — 1 October 2026

Published shared mobile date-filter alignment and user workspace redesign on tinyurls.in.

- Shared date filters use a responsive grid with aligned From/To fields and equally sized Apply/Reset buttons. Range selector spans the mobile row; fields have bounded widths and consistent heights.
- User dashboard has a light lavender theme, clear heading and creation shortcut, aligned summary cards, tool navigation, refreshed search and panels, and readable mobile link cards with wrapped destinations and compact actions.
- Existing authorization, plan gates, forms, search, QR functionality, date semantics, data and subscriptions preserved. No migrations or configuration changes.
- Prior verification: 92 tests / 1195 assertions passed. Desktop and 390px browser checks passed for both dashboards; document width matched scroll width (375px). Mobile link action layout visually checked.
- Release compared against exact live baseline. Existing template hashes matched the saved backup before publication.
- Final production read-only checks returned HTTP 200 with new markup for admin, admin monthly filtering, user dashboard, QR tab, and custom date filtering.
- Cleared compiled views only.

Private backup: `.deploy/workspace-ui-before-20260930.tar.gz` locally and Hostinger private `.codex-deploy/` directory. Release: `.deploy/workspace-ui-release-20261001.tar.gz`. Private verification script: `.deploy/workspace-smoke-20261001.php`.
