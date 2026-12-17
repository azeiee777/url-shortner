# Dashboard date controls — 3 October 2026

Follow-up: date-range presets now submit immediately without Apply filters. Custom Date was removed from selectable dropdown choices; entered From/To dates show a hidden selected-dates state and still require Apply filters. Browser verified automatic preset navigation and no navigation while editing dates. All 135 tests passed (1,651 assertions). Two-file backup: `auto-date-before-20261003.tar.gz` in the same private deployment folder.

Root cause of confusing date edits: the existing backend only used From/To when `period=custom`; editing the date fields did not change the period. The graph query already shared the selected creation-date range, but the controls could leave that range at All Time.

Changes deployed:

- Editing From/To automatically selects Custom Date. Applying filters reloads the graph, summaries and filtered dashboard tables.
- Added Last 7 Days and Last 30 Days inclusive presets to both dashboards; preset date inputs reflect the selected bounds instead of misleading defaults.
- Required custom dates and client end-date bounds complement unchanged server validation. Changed filter submissions reset pagination while preserving workspace search/campaign/tab context.
- Long-range link creation graphs aggregate into at most 90 exact-total intervals. Short ranges include zero days. Interval size, timezone and totals are visible. Axis labels are bounded and graph height is stable.
- UI explicitly distinguishes creation-date filtering from click-date analytics. Top-clicked dashboard links still display lifetime clicks for links created in the chosen range, as labelled.

Validation: 135 tests passed, 1,646 assertions, including inclusive date boundaries, invalid dates, rolling windows, zero activity, bounded aggregation and ownership. Browser verified date edits select Custom Date and reload the matching chart. Live Last 7 Days and custom 28 September–1 October graphs changed to the selected ranges. Production PHP syntax checks passed; compiled views cleared.

Private rollback backup: `/home/<hosting-user>/.codex-deploy/tinyurls-mail/date-filter-before-20261003.tar.gz`. Two new files absent before deployment: `app/Support/LinkCreationChart.php` and `public/js/dashboard-date-filter.js`. No database/configuration/account changes.
