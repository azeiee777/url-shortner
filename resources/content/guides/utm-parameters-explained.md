---
title: UTM parameters explained, with a naming plan to copy
short: UTM parameters
topic: Campaigns
order: 7
summary: What the five UTM tags do, how to name them, and how to keep your reports clean.
description: UTM parameters tell analytics where a visit came from. See what each tag means, copy a simple naming plan, and avoid the mistakes that split your data.
updated: 2026-12-16
cta: Tag a link now
cta_route: tools.utm-builder
cta_label: Open the UTM builder
cta_note: Free, and it works in your browser.
faq: Where do I see UTM data in Google Analytics 4? | Open Reports, then Acquisition, then Traffic acquisition. Change the table’s main column to Session source / medium or Session campaign.
faq: Do UTM tags contain personal data? | They should not. Never put a name, email address or phone number in a tag, because it ends up in your analytics and in other people’s logs.
---
Post the same link on Instagram, in an email and on a poster, and your analytics will shrug. UTM parameters fix that. They are short labels added to the end of a link, and your analytics tool reads them when the page opens.

`https://example.com/sale?utm_source=instagram&utm_medium=social&utm_campaign=diwali-sale`

## The five tags

- **utm_source** is where the visit came from: `instagram`, `newsletter`, `shop-poster`.
- **utm_medium** is the kind of channel: `social`, `email`, `print`, `cpc`.
- **utm_campaign** is the push it belongs to: `diwali-sale`.
- **utm_term** is a keyword or audience, mostly for paid search.
- **utm_content** separates two versions: `story-1` and `story-2`.

Use the first three every time. Add the others only when you will act on them.

## A naming plan to copy

| Placement | Source | Medium |
| --- | --- | --- |
| Instagram bio or story | instagram | social |
| WhatsApp broadcast | whatsapp | messaging |
| Monthly email | newsletter | email |
| Google Ads | google | cpc |
| Printed QR code | poster | print |
| Partner’s website | partner-name | referral |

Write it down where the whole team can see it. Most messy reports come from three people inventing three spellings.

## Rules that keep reports clean

1. **Lower case only.** `Email` and `email` are two different things to an analytics tool.
2. **Hyphens, not spaces.** A space turns into `%20`.
3. **Never tag links inside your own website.** It restarts the visit and hides the real source.
4. **Keep old names.** Renaming a campaign halfway through splits it in two.

## Hide the mess

A tagged link is long and looks suspicious in a message. Shorten it after tagging. The tags still reach your website, and people see a tidy address.
