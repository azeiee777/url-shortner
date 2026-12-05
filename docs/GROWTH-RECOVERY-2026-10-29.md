# Focused growth recovery candidate — 29 October 2026

Status: prepared, not deployed. Evidence and exact weekly numbers are in GROWTH-MONITOR.md.

## Why this experiment

The homepage accounts for 521 of 540 fewer measured pageviews in the latest complete-week comparison. Direct, search and referral page-referral counts fell; the reports cannot explain causes. Tools intentionally require login and OTP verification, and guest redirects do not count as tool views. Preserve that policy. No fake traffic, automated visits, outreach or paid campaigns.

First priority is obtaining matching Search Console evidence. Check homepage impressions, clicks, queries, indexing and crawl errors for 15–21 versus 22–28 October. Do not infer lost rankings from referral counts. If access is unavailable, request owner sign-in rather than inventing search evidence.

## Small on-site experiment to evaluate after that check

Improve the existing homepage discovery cards, not add duplicate cards or expose interactive tools publicly. Make the verified-account requirement explicit before the CTA, and explain each outcome in plain language. Preserve existing routes, alias ownership, OTP gates, advertisements/entitlements and prices. Avoid new pricing promises or numerical performance claims.

Draft WhatsApp card:

> Make it easier to start a conversation.
> Create a WhatsApp QR code for a poster, counter or business card. Choose an optional message and download the code after signing in and verifying your email. TinyUrls does not send the message for you.
> CTA: Sign in to create a WhatsApp QR

Draft campaign card:

> Give every placement a link worth sharing.
> Create a short link for your newsletter, profile or printed campaign. Sign in and verify your email before creating links. Advanced controls remain subject to your plan.
> CTA: Sign in to create a campaign link

Confirm feature/download and plan wording against the current tools before implementation. Reuse existing homepage typography and card spacing; no additional popups, countdowns or login bypasses. Non-interactive explanation is distinct from making tool functionality public.

## Measurement and release requirements

- Do not claim an uplift without observed evidence. Compare full weeks and account for source mix; before/after comparisons alone cannot prove causality.
- Current public-page aggregates cannot measure discovery clicks, OTP completion or tool success. Any additional measurement must be privacy-reviewed and aggregate-only; do not log email addresses, destinations, phone numbers, OTPs, full referrers or customer identifiers in growth tables.
- Keep session security and existing DNT/GPC/bot/admin exclusions intact; never turn off exclusions to improve numbers.
- Before any release, use a scoped production baseline, source backup, session compatibility guard, relevant growth/security/SEO/entitlement tests and guest/authenticated route verification. Do not alter APP_KEY, payment configuration, cookies or persistent session storage.
- Verify responsive card layout and copy in-browser if implemented. Record release time and wait for complete measurement windows; do not treat monitor visits as acquisition.

Decision needed: owner provides Search Console access/sign-in for the verified TinyUrls property. No external publishing or account-permission changes are authorized by this draft.
