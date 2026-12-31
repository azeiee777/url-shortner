# Greeting cards

`/cards` lets anyone make a New Year (or birthday, thank-you, congratulations, just-because) card and send it by link.

## Releasing it

1. Run the database migrations. `2026_12_31_000001_create_greeting_cards` adds three tables and changes none.
2. PHP needs the `gd` extension with FreeType, for link previews with names on them and for photos. Without it, previews fall back to plain artwork and photo uploads are refused with a message. `exif` keeps phone photos upright.
3. Photos and voice notes are stored in `storage/app/cards`. Include that folder in backups. It is not public: files are served only through the card's own address, and never while a card is sealed.
4. `/cards` is now a page. A short link that already used the alias `cards` would stop working, so check for one first:
   `SELECT id FROM links WHERE shortened_url = 'cards';`

## How it behaves

- Visitors need no account. Their cards last 60 days. Signing up in the same browser keeps them for good.
- Photos and voice notes need a verified account.
- Names, messages and replies are encrypted in the database. Card pages are never indexed.
- A sealed card's page does not contain the message. The server gives it out only after the opening time.
- Web links are refused in every text field, so cards cannot carry phishing links.
- "Report this card" raises a security alert. Staff review and block cards at `/admin/cards`.
- Limits are in `config/cards.php`.

## Changing the art or the music

- Scenes are drawn in `public/js/cards-scenes.js`. Still pictures in `public/images/cards` are screenshots of `resources/brand/card-covers.html`; its first comment lists the options. `story-1` to `story-4` are screenshots of a real card.
- Songs are written in `resources/music/compose.py` (Python with numpy) and turned into MP3 by `resources/music/encode.js` (Node with lamejs). If a song's timing changes, change its `drop` and `loop` in `config/cards.php`, because the countdown ends on `drop`.
- "Auld Lang Syne" is a traditional tune in the public domain. The other five were written for this site.
