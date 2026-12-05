# Admin analytics redesign — 30 September 2026

Deployed to `https://tinyurls.in/admin/analytics` and admin individual-user analytics.

## Changes

- Shared responsive analytics layout with aligned filters, four summary metrics, daily chart and accessible daily-data table.
- Complete country explorer with search, sorting, eight-row pagination, traffic shares and country drill-down.
- Self-hosted SVG country flags from MIT-licensed flag-icons 7.5.0 (license and metadata included). Unknown values use a globe instead of a broken image.
- Device/browser/operating-system tabs, searchable traffic sources (explicitly limited to the top 100), and compact pagination.
- Calendar-aligned query windows match chart totals; missing/empty referrers grouped as direct/unreported traffic.
- Escaped visitor-controlled labels and preserved admin authorization and user scoping.

## Verification

- Full automated suite: 92 tests, 1195 assertions passed before final MariaDB adjustment; focused analytics tests passed after adjustment. Final full-suite result recorded in task output.
- Desktop and 390px mobile browser checks: pagination, country search, empty search state, sorting, technology tabs, SVG image loading. Mobile document overflow corrected (375px content / 375px scroll width).
- Production initially rejected normalized referrer grouping under ONLY_FULL_GROUP_BY. Immediately restored previous analytics views/controller. Corrected with a derived table; private read-only production preflight confirmed query totals before redeployment.
- Final production renders: system, direct-source filter, India filter and personal analytics all HTTP 200 with new markup.
- Public CSS, JavaScript, India and US SVG assets all HTTP 200 with correct content types.

## Release safety

- Only analytics controller/views/new partials, support class, CSS/JS and flag assets deployed. Existing users, links, subscriptions and payment/ad configuration unchanged. No migrations.
- Existing live controller compared with local candidate; differences confined to analytics methods.
- Backup: private Hostinger `.codex-deploy/admin-analytics-before-20260929.tar.gz`; downloaded copy retained in local `.deploy/`.
- Release: `.deploy/admin-analytics-release-20260930.tar.gz`.
- Private CLI check: `.deploy/analytics-smoke-20260930.php`; not web-accessible.
- Only compiled views cleared. Application cache and checkout holds untouched.
