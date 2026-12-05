# URL moderation repair — 1 October 2026

Removed blanket TLD and keyword matching that incorrectly blocked legitimate URLs. Recognized official Google sharing/content domains and Google Maps/Photos product links. Local brand impersonation detection now requires a protected brand token together with an authentication/support lure in the hostname; URL structure restrictions, generic shortener chaining checks, and configured Google Safe Browsing checks remain.

Approving an exact destination restores one short link per original user or guest owner, without duplicating existing destinations for that owner. Repeated attempts share approval, but differently cased paths are not approved accidentally. Approved attempts leave the active blocked queue and remain in approval history. Generated aliases are new because blocked-attempt records do not retain requested aliases. Guest links remain guest-owned and accessible through the admin links list.

Moderation cells wrap long destinations, reasons and IPv6 addresses. Actions use accessible icon buttons with hover labels; URL opening appears only in Actions. Admin link deletion and dashboard QR row actions follow the same compact icon pattern. Destructive confirmation controls and primary form/navigation buttons retain their text labels.

Production: deployed six backed-up files, cleared compiled views only, and verified HTTP 200 for blocked queue, approval history, admin links, and dashboard. Restored eight links from eight previously approved attempts; zero structurally invalid records skipped. No migrations, account, entitlement or payment changes. Private code backup: `.deploy/moderation-before-20261001.tar.gz`; a private server-side snapshot of approved attempts and prior link IDs was saved before restoration. No unreviewed blocked attempts were automatically approved.

Verification: 94 automated tests passed, including exact-URL approval, valid-domain false positives, owner/guest restoration, deduplication, Google threat results, authorization and structural restrictions. Desktop moderation layout visually inspected with long URL and IPv6 fixtures.
