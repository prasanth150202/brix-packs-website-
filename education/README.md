# BRIX AOV playbook landing page (PHP)

Educational landing page: "How to increase average order value on Shopify". Plain PHP 8, no database or framework.

## Run it

- **XAMPP / Apache:** copy this folder into `htdocs` and open `http://localhost/<folder>/`.
- **PHP built-in server:** `php -S localhost:8000` in this folder, then open `http://localhost:8000/`.

## Where to change things

| What | File |
|---|---|
| Install link, UTM tags, new-tab setting, page URL, SEO title and description | `config.php` |
| Chapters, levers, steps, mistakes, quiz, FAQ, bundle ideas, footer links | `app/content.php` |
| Page sections and their order | `index.php` (list) and `views/sections/*.php` |
| The 6 before/after lever mock-ups | `views/demos/*.php` |
| Styles / animations and interactions | `assets/css/style.css`, `assets/js/main.js` |

Every install button gets `utm_content` set to its CTA id (for example `hero-install`), and each click pushes a `cta_click` event to `dataLayer` when Google Tag Manager is on the page.

`.htaccess` files stop Apache from serving `config.php`, `app/` and `views/` directly.
