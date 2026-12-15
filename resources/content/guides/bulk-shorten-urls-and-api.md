---
title: How to shorten URLs in bulk, or with an API
short: Bulk links and the API
topic: Short links
order: 6
summary: Two ways to make many short links at once, and how to pick the right one.
description: Shorten up to 100 URLs at once by pasting a list, or create links from your own software with a simple API. Includes a working example.
updated: 2026-12-16
cta: Make 100 links at once
cta_route: pricing
cta_label: See Pro
cta_note: Bulk creation and the API are part of Pro.
faq: Is there a limit? | You can paste up to 100 addresses at a time, and create 1,000 links a month through the API.
faq: What happens if one address in the list is wrong? | The others are still created. The result shows which rows failed and why, so you only retry those.
faq: Is it safe to put an API key in my website’s code? | No. Anyone can read code that runs in a browser. Keep keys on your server.
---
Making one short link takes seconds. Making two hundred for a product catalogue is a lost afternoon, unless you do them together.

## Paste a list when it is a one-off

Use bulk creation when you have a spreadsheet and a deadline.

1. Copy the column of web addresses from your sheet.
2. Open **Bulk create** in your workspace and paste them, one per line.
3. Add a campaign label so you can find them later.
4. Choose **Create links**, then export the results as a CSV.

Each address goes through the same safety checks as a link made by hand.

## Use the API when it keeps happening

If your shop software, CRM or a script needs a link for every order, let it ask for one:

```
curl --request POST 'https://tinyurls.in/api/v1/links' \
  --header 'Authorization: Bearer YOUR_API_KEY' \
  --header 'Content-Type: application/json' \
  --data '{"url":"https://example.com/order/8812","campaign":"Orders"}'
```

The reply contains `short_url`, ready to drop into a message. You can also read and update links, which makes it possible to change a destination automatically.

## Three habits that prevent trouble

- **Store the short link next to the record it belongs to.** Do not create a new one each time you need it.
- **Check before you retry.** If a request times out, look at your list of links first, or you may create duplicates.
- **Give each system its own key.** If one leaks, you can revoke it without breaking the others.
