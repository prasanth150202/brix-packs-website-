# BRIX AOV Revenue Growth Calculator

A lead-generation landing page for BRIX. Visitors enter their store numbers, move
growth sliders, and see their results **blurred**. The results unlock only after they
book a demo (name, email, phone and website URL), and the lead is saved in MySQL first.

**Layout** (follows the original AOV calculator page): black top bar, hero with the copy on
the left and the calculator card on the right (three result tiles, the monthly one black),
features list, the AOV formula and "how it works" next to the FAQ, a black call-to-action
panel and a black footer. Black and white are the BRIX brand colours.

**Type:** Inter Tight for headings and big numbers, Instrument Serif italic for the slanted
words in headings, Inter for body text, labels, inputs and buttons, JetBrains Mono for small
uppercase labels, and Caveat for the two handwritten notes in the hero. All five are
self-hosted in `assets/fonts` (Latin subsets, SIL Open Font License), because the Content
Security Policy only allows fonts from this site.

**Motion** is light: the hero fades in and the handwritten arrows draw themselves, sections
fade up as they scroll into view, buttons and feature rows react on hover, and the results
pop when they unlock. All motion is off when the visitor's device asks for reduced motion.

Core PHP 8.2+, MySQL, vanilla HTML/CSS/JS. No framework, Composer or build step.

---

## 1. Setup (local, XAMPP on Windows)

1. **Start MySQL** from the XAMPP Control Panel.
2. **Create the config file.** Copy `.env.example` to `.env`, then set a secret:
   ```
   php -r "echo bin2hex(random_bytes(32));"
   ```
   Paste the output after `APP_SECRET=`. The XAMPP defaults (`root`, no password) are already in the file.
3. **Create the database and table**, using either of these:
   ```
   C:\xampp\php\php.exe database\setup.php
   ```
   or import `database/schema.sql` in phpMyAdmin.
4. **Run the site** from this folder:
   ```
   C:\xampp\php\php.exe -S localhost:8000 router.php
   ```
   Then open http://localhost:8000.

### Apache instead of the built-in server
Point a virtual host (or copy the folder into `htdocs`) at this folder. `.htaccess`
already blocks `config/`, `includes/`, `database/`, `tests/`, dotfiles and docs. The
site uses relative URLs, so it also works from a sub-folder such as
`http://localhost/bundles_calculator_website/`.

### Settings (`.env`)
| Key | Purpose |
|---|---|
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL connection (read only on the server) |
| `APP_SECRET` | Hashes visitor IPs for rate limiting (raw IPs are never stored) |
| `INSTALL_URL` | "Install free" links (default `https://apps.shopify.com/comboforge`) |
| `EXPLORE_URL` | "Know More About BRIX" buttons. Default `#features` scrolls to the features section |
| `DEMO_SCHEDULER_URL` | Optional Calendly/HubSpot link, shown as "Pick a demo time" after booking |
| `PRIVACY_URL` | Optional link under the form |
| `SHEET_URL` | Google Sheet web app (ends in `/exec`). Every saved lead is also added there, with Source "AOV calculator". Empty: MySQL only |
| `PHONE_REQUIRED` | `true` (default) makes phone a required field. Keep it on when `SHEET_URL` is set: the sheet needs a phone |
| `BLOCK_FREE_EMAIL` | `true` rejects Gmail/Outlook and similar addresses (off by default) |
| `MIN_FILL_SECONDS` | Spam trap: minimum seconds between page load and submit (default 3) |
| `MAX_LEADS_PER_IP_HOUR` | Rate limit per IP (default 5) |
| `DUPLICATE_WINDOW_HOURS` | Repeat bookings from one email inside this window update the same row (default 24) |

Real environment variables override `.env`, so a host can inject credentials directly.

---

## 2. File structure

```
index.php                     Page: loads sections, builds the boot data for JS
api/submit-demo.php           Validates the lead + inputs, saves the lead, then returns results
api/reveal-results.php        Recalculates for a session that has already booked (403 otherwise)
config/env.php                .env loader
config/app.php                Site settings
config/database.php           PDO connection (prepared statements, utf8mb4, UTC)
includes/bootstrap.php        Config, session, security headers
includes/security.php         CSRF, origin check, session throttle, CSP, IP hashing
includes/calculator.php       Input rules, validation and the ONLY copy of the formulas
includes/leads.php            Lead validation, duplicate handling, insert/update
includes/content.php          Feature and FAQ copy (FAQ also feeds FAQPage JSON-LD)
includes/header.php, footer.php
includes/sections/            hero (holds the calculator card), calculator, features, learn (formula + FAQ), final-cta
includes/partials/            demo-modal, unlock-bar, icons (SVG sprite)
assets/css/style.css          All styles, mobile-first
assets/js/calculator.js       Step 1, sliders, blurred results, modal, AJAX submit, reveal
assets/fonts, assets/img      Inter, Inter Tight, Instrument Serif italic, JetBrains Mono, Caveat; BRIX logos
database/schema.sql           brix_aov_leads table
database/setup.php            CLI: creates the database and table from .env
tests/run.php                 CLI unit checks (no database needed)
router.php                    Router for `php -S` that mirrors .htaccess
```

---

## 3. How the results stay locked

- **No formulas in the browser.** `calculator.js` only works out the Step 1 AOV
  (revenue ÷ orders), which is shown to the visitor anyway. New AOV, extra monthly and
  extra yearly revenue are calculated only in `includes/calculator.php`.
- **No results in the page.** While locked, the result labels are readable but the
  values are **random placeholder digits shown blurred**, and they change on every slider
  move. Removing the blur in DevTools shows nothing real. The boot JSON holds inputs and
  slider ranges only.
- **The demo form** asks for four things only: name, email, phone and website URL. All
  four are checked in the browser and again on the server. The modal opens over the page,
  which is blurred behind it.
- **Results only after a saved lead.** `api/submit-demo.php` returns results only after
  the row is written. Validation errors, spam blocks, rate limits and database errors
  all return `ok: false` with no `results`.
- **Session unlock.** A successful booking stores the lead id in the PHP session
  (and regenerates the session id). `api/reveal-results.php` answers `403` to any
  session without one. After unlocking, sliders keep updating through that endpoint,
  and a page reload shows the results again.
- **Request protection.** CSRF token (header `X-CSRF-Token`), same-origin check,
  JSON-only POST, `HttpOnly` + `SameSite=Lax` session cookie, Content Security Policy
  with a nonce, `X-Frame-Options: DENY`.
- **Spam and duplicates.** Hidden honeypot field, minimum fill time, 10 attempts per
  session per 10 minutes, 5 leads per IP per hour, a double-click guard in the browser,
  and same-email re-bookings within 24 hours update one row (`submission_count + 1`).

## 4. Calculation (server)

```
Current AOV              = total revenue ÷ number of orders            (Step 1, seeds the slider)
Estimated new AOV        = current AOV × (1 + increase % ÷ 100)
Estimated monthly orders = monthly visitors × conversion rate ÷ 100
Extra monthly revenue    = monthly orders × (new AOV − current AOV)    (rounded to whole units)
Extra yearly revenue     = extra monthly revenue × 12
```
**Assumptions shown on the page:** Step 1 numbers should cover the same period (ideally
the last 30 days). Step 1 only sets the starting AOV. Monthly orders come from Step 2
visitors × conversion rate. Traffic and conversion rate are assumed to stay the same,
and the uplift applies to every order. The results are estimates, not guarantees.

---

## 5. Testing checklist

### Automated
- [ ] `php tests/run.php` → all checks pass (calculation, including the original page's
      example: 63,000 visitors × 2.5% × $58 × 5% = **$4,568/month**, plus validation).

### Page
- [ ] Hero headline reads "AOV calculator: find your average order value — and discover the revenue potential hidden in every order", with "revenue potential" in serif italic. Buttons: "Calculate My Growth Potential" and "Know More About BRIX".
- [ ] The handwritten notes ("it's free!", "try it with your numbers") appear and their arrows draw in; the second arrow points at the card (sideways on desktop, down on phones and tablets).
- [ ] Sections below the fold fade up as you scroll, and nothing stays hidden.

### Calculator
- [ ] Revenue 25,000 and orders 500 show an AOV card of **$50.00**, and the Step 2 AOV slider moves to $50.00.
- [ ] Orders `0` → "Orders must be at least 1." Orders `-5` → "can't be negative". Orders `abc` → "Use whole numbers only". Orders `2.5` → "whole number". Empty field + leave it → "Enter your number of orders."
- [ ] Revenue `-100` / `abc` / empty each show an inline error, and the AOV card shows "–".
- [ ] Every slider updates its value live, and arrow keys move them.
- [ ] A high AOV (for example 120,000 ÷ 100 = $1,200) widens the AOV slider range.

### Locked results
- [ ] Only the three Step 3 values are blurred. Their labels (with a small lock icon) and Steps 1–2 stay sharp and usable.
- [ ] Moving a slider reshuffles the blurred digits.
- [ ] View source / DevTools: no real result values anywhere, and the blurred digits are random.
- [ ] `POST api/reveal-results.php` before booking → `403`, no results.

### Demo form
- [ ] "Unlock My Revenue Results", header "Book a demo", the final CTA and the mobile bar all open the modal.
- [ ] The modal shows exactly four fields: Name, Email, Phone, Website URL. The page behind it is blurred.
- [ ] The modal traps focus, Esc and the × button close it, a backdrop click closes it, focus returns to the button, and the page behind doesn't scroll.
- [ ] Empty submit → errors on name, email, phone and website URL (phone is optional when `PHONE_REQUIRED=false`).
- [ ] Bad email / `localhost` as website / short phone → inline errors. **Results stay blurred.**
- [ ] Valid submit → button shows "Booking your demo…", then "Results unlocked". The modal closes.
- [ ] Double-clicking submit saves **one** row.
- [ ] Stop MySQL and submit → "We couldn't save your request…", still locked.

### Reveal
- [ ] The lock icons go, the blur clears, the numbers count up and the monthly card is highlighted.
- [ ] The personalised message names the person and store host. "Know More About BRIX" scrolls to features.
- [ ] Moving sliders after unlocking updates the real numbers (fetched from the server).
- [ ] Reload → still unlocked. "Book a demo" now shows "You're booked in, {name}".
- [ ] New row in `brix_aov_leads` with the inputs, results, UTM tags (try `?utm_source=test`) and a hashed IP.

### Responsive (1440, 1024, 768, 430, 375)
- [ ] No horizontal scrolling at any width.
- [ ] 1440/1024: hero copy left, calculator card right; result tiles in a row. Features and the formula/FAQ section in two columns.
- [ ] 768: hero copy above the card, result tiles still in a row, other sections stacked.
- [ ] 430/375: single column, full-width hero buttons, result tiles stacked, the modal fits the screen, sliders are easy to drag.
- [ ] Phones and tablets: the sticky "Your results are ready · Unlock" bar shows over Steps 1–2, hides when the card's own Unlock button is on screen, while the modal is open, and after unlocking.
- [ ] With "reduce motion" turned on, there are no fades, counting or hover animations, and everything is visible.

---

## 6. Notes

- Booking a demo stores the lead in MySQL and, when `SHEET_URL` is set, adds it to the BRIX
  Google Sheet too (`lead_send_to_sheet()` in `includes/leads.php`). If Google is slow or down,
  the lead is still saved and the results still unlock; the miss is written to the PHP error log.
  No email is sent yet. Set `DEMO_SCHEDULER_URL` for an instant booking link.
- Nothing has been deployed. Before going live: set `APP_ENV=production`, use a strong
  `APP_SECRET` and a dedicated MySQL user with only `SELECT, INSERT, UPDATE` on
  `brix_aov_leads`, serve over HTTPS (the cookie becomes `Secure` automatically), and
  upload only the app files (not `tests/` or the design PDF).
