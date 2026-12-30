# Shopify bundles tutorial (/top-funnel)

A top-of-funnel page built from "Brix Bundles top-funnel AOV landing page": what bundles, packs and
upsells are, why they work, four lessons with animated examples, pricing, a comparison, FAQ and an
email form. Black and white, with the same fonts as the rest of the site. PHP, no database.

| File | What it holds |
|---|---|
| `includes/content.php` | Every word on the page. In headings, `<em>…</em>` sets words in the slanted serif. |
| `config.php` | Links (Install, Know more), the Google Sheet address, and the video tutorials. |
| `includes/page.php` | The layout. `includes/demos/` holds the four lesson animations. |
| `api/checklist.php` | "Send me the checklist": checks the email and adds it to the Google Sheet. |
| `assets/` | Styles, script, fonts (self-hosted) and the photos used in the animations. |

**Checklist emails** go to the BRIX Google Sheet with Source "Top-funnel checklist". The sheet's
script must be the current `google-sheet/demo-form.gs` (it accepts an email without a name or phone).
Nobody is emailed automatically: the team sends the checklist to the addresses in the sheet.

**Video tutorials** stay hidden until at least one video in `config.php` has a YouTube id.
Add `youtube_url` there to show the "Watch on YouTube" button.

`config.php`, `README.md` and `includes/` are blocked from the web (this folder's `.htaccess`,
`includes/.htaccess` and the website's own `.htaccess`).
