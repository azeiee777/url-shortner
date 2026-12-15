# Admin layout regression — 3 October 2026

Root cause: the shared verification reminder used `access@if(...)` inline. Blade did not recognize that opening directive at the word boundary, while the closing directive affected the outer conditional. When the reminder was hidden, stray text and closing tags were emitted, closing the admin content containers early and moving cards/tables into the flex body. This also explains why verified accounts could have broken layout despite not needing a reminder.

Changed the reminder to explicit multiline Blade directives, so hidden reminders emit an empty string. Kept the requested non-blocking verification behavior and existing deadlines. Moved the admin child `styles` slot outside the base style element to avoid future nested HTML/styles. No authentication, account, billing, configuration or database changes.

Added structural tests for empty hidden-reminder output and fourteen rendered cases across dashboard, users, links, analytics, growth, blocked URLs and user creation (verified/unverified). Tests check content remains in `admin-main > main#admin-content`, no raw Blade directives are visible, and reminders appear only when appropriate. Full suite: 127 tests passed, 1,564 assertions.

Deployed only the two changed Blade views. Private backup: `/home/<hosting-user>/.codex-deploy/tinyurls-mail/admin-layout-before-fix-20261003.tar.gz`. Cleared compiled views without changing cached configuration.

Verified live dashboard appearance and container hierarchy after the owner signed in. Live users, links, analytics, growth and blocked-URL pages all retain `admin-content` inside `admin-main`, with no raw Blade directives or tables directly under body. Checks reported only structural metadata, not customer records. Preview checks at width 375px covered dashboard, users, links, analytics and blocked URLs; document width was no larger than the viewport. Restored normal viewport and left the live dashboard open.
