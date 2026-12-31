# Feature pages: /bundle, /packs, /fbt and /upsell

Four landing pages, one per BRIX offer, built from the document "Features landing page packs, bundles, upsells + lead finder".
Every page opens with its own offer section (its heading is the page's h1). Then come the same free setup plan and the BRIX overview (the former hero, now third) on every page. There is no row of buttons to switch to the other pages, and no links to them below the offer or in the footer.
Each page's offer section, BRIX AI band, first FAQ questions and closing line are its own. Pricing, the last FAQ questions and the expert form are the same on every page.

The website's `.htaccess` sends `/bundle`, `/packs`, `/fbt` and `/upsell` to `offers/index.php` here, with `?offer=bundle` and so on.
`/offers/` on its own moves to `/bundle`. The server needs PHP 8.1 or later with the curl extension.

| File | What it holds |
|---|---|
| `includes/content.php` | All the words. Each page's own sections are under `offers`. Also: the free setup plan's questions, its offers and the points each answer gives them. |
| `config.php` | The website's address (for canonical links), the Install BRIX link and the Google Sheet web app address. |
| `includes/page.php` | The layout. |
| `includes/demos/` | The animations that replace the document's video and GIF placeholders: the hero tour and one per offer, plus the BRIX AI one. |
| `api/expert.php` | Takes "Talk to a BRIX expert" and saves it in the BRIX Google Sheet. |
| `assets/` | Stylesheet, script, fonts and product photos. |

## The Google Sheet

"Talk to a BRIX expert" adds a row to the same sheet as the website's Book a demo form, through `google-sheet/demo-form.gs`.
- **Source:** says which page the row came from, such as `Feature page /packs`.
- **Setup plan:** when the visitor answered the free setup plan, this column holds their answers and top 3 offers.

The Source and Setup plan columns only fill in once the latest `google-sheet/demo-form.gs` is deployed (see the steps at the top of that file).
Until then, the name, phone, email and website still arrive.

## The free setup plan

Each answer gives points to some offers (`scores` in `includes/content.php`). The three offers with the most points are shown, and at most two of them come from the same page.
The page's script (`assets/js/main.js`) and the server (`plan_top()` in `includes/bootstrap.php`) use the same rules: the script shows the result straight away, and the server works it out again for the sheet.
To change which offers are recommended, change the points in `scores`.

## Pricing

The pages say the first 20 BRIX orders are free (the BRIX team confirmed 20; the document said 200 in two places).
