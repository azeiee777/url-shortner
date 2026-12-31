# Per-link analytics — 12 October 2026

## Premium UI refinement — later on 12 October

LIVE: link-table action now matches Users page exactly (`admin-icon-action analytics`, `fa-chart-pie`). The report stylesheet is scoped to `.link-report` and gives five accessible, clearly bordered sections: Link overview, Creation evidence, Report filters, Country breakdown and Click history. Section headers have restrained icon treatments and dividers; metadata uses bordered sub-cards; creation evidence has its own grouping; metric cards and table column/row rules create clearer hierarchy. Measurement caveats remain available in an expandable disclosure rather than an uninterrupted paragraph. All original report fields, queries, percentages, filters, pagination and access controls remain unchanged.

Desktop/mobile Chrome checks used isolated preview data. At a 390px viewport, the document stayed at its 375px content width with no horizontal overflow; metadata/filter fields stack and section labels wrap onto their own row. Full suite passed: 154 tests / 1,840 assertions. Updated tests verify pie icon treatment in every admin link-table entry point and separately named section landmarks.

Scoped deployment updated only the report view, shared icon partial and new `public/css/admin-link-report.css`, with cache-busting version `20261012-1`. Private source backup: `/home/<hosting-user>/.codex-deploy/premium-report-before-20261012-170306`. Exact baselines, compiled Blade lint, candidate hashes and cached-config preservation verified. Production report/custom-date/table/workspace checks return 200 and remain auth/admin/verification protected; stylesheet returns 200 with border and mobile rules. No database, account, payment or security configuration changes.

## Original report release

Live release: analytics icons added to admin All Links, per-user Links, dashboard Recent Links and Top Clicked Links. Admins using their personal workspace analytics icon now reach the admin link report. Regular customers retain their existing ownership-scoped aggregate analytics; individual visitor IPs and creation evidence are not exposed to them.

New admin route: `/admin/links/{id}/analytics`, behind authentication, verified-email and administrator middleware, with private/no-store and no-referrer responses.

Report includes lifetime stored click counter, recorded requests in the selected range, distinct recorded IPs (not people), captured outbound actions, bot count, current destination, owner, creation UTC time, password-protection status (not password), expiry/campaign, earliest captured creation IP/location/actor/request details, all-country counts/percentages with local flags, and paginated click history with timestamps, viewer ID where recorded, IP, country/city, device/browser/OS, referrer host, expandable browser signature and destination snapshot. Related security records link keeps the link ID filter.

Preset/custom date ranges scope aggregate and history data. Country/IP filters narrow the click ledger only, explicitly labelled. Country shares include null/empty locations as Unknown in the denominator. Independent country (15 rows) and click (25 rows) pagination retains filters. Strict MySQL aggregation uses a derived normalized country column.

Historical missing IPs, creator evidence and snapshots are marked unavailable rather than reconstructed. The earliest recorded actor may be an administrator restoring an older link, not necessarily the original creator. Lifetime counters and retained click-row totals can differ; nothing is rewritten to make them agree. Clicks include preview/blocked/repeat/bot requests; outbound actions are not proof of destination loading. IP geography is approximate.

UI follows existing admin cards, filters and tables, with wrapped long strings and table-contained horizontal scrolling. Isolated desktop/mobile Chrome verification confirmed the analytics icon opens the report, country flags load, metadata stacks on narrow screens and the document does not overflow at 390px viewport.

Validation: 154 automated tests passed / 1,810 assertions. New tests cover link scoping, unknown-country shares, creation IP, output escaping, filtered pagination, access control, owner IP privacy, custom dates, missing history and icons in admin tables.

Deployment: exact source baseline checks, compiled Blade/PHP lint, private scoped backup `/home/<hosting-user>/.codex-deploy/link-report-before-20261012-165011`, atomic scoped file writes, route/view cache clearing and candidate hash checks. No database migrations or payment/configuration/user/link changes. Existing mandatory OTP verification retained. Rollback restores the five backed-up files and clears route/view caches; the three new files can remain unused when their route is removed.
