# Lead form (/lead-form)

A one-screen page: the heading "BRIX: bundles, packs and upsells that raise your Shopify order value", one line,
and a form that asks for name, phone number, email and store website (all four required). PHP, no database.

| File | What it holds |
|---|---|
| `includes/content.php` | Every word on the page, the error messages and the thank-you text. |
| `config.php` | The website's address (for the canonical link), the Shopify App Store link shown after sending, and the Google Sheet address. |
| `index.php` | The page. |
| `api/submit.php` | Checks the details and adds them to the Google Sheet. |
| `includes/bootstrap.php` | Shared helpers, including `lead_problem()`, the checks for each field. `assets/js/main.js` checks the same way first. |
| `assets/` | Styles, script, fonts (self-hosted) and favicon. |

**Leads** go to the BRIX Google Sheet, through the same `google-sheet/demo-form.gs` web app as the website's other forms,
with Source "Lead form". The sheet script needs no change for this page.
Without JavaScript the form still works: the page comes back with the thank-you message or the field to fix.

**Spam checks**, as on the feature pages: a security token, a hidden field bots fill in, a 2-second minimum before sending,
and at most 5 tries per visitor in 10 minutes.

To make the store website optional, remove `$site === '' ||` from `lead_problem()` in `includes/bootstrap.php`,
let `site` in `assets/js/main.js` accept an empty value, drop `required` for that field in `index.php`, and mark it "(optional)" in `includes/content.php`.

`config.php`, `README.md` and `includes/` are blocked from the web (this folder's `.htaccess`,
`includes/.htaccess` and the website's own `.htaccess`).
