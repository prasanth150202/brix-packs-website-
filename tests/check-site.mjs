// Checks the website against the BRIX app, then plays the demo in a real browser.
// Run:  node tests/check-site.mjs            (app expected in ../Brix-packs, or set BRIX_APP=/path)
// Sends nothing: the demo form's request is answered here, inside the test, and never reaches the server.
import fs from 'node:fs';
import path from 'node:path';
import http from 'node:http';
import os from 'node:os';
import dns from 'node:dns/promises';
import { createRequire } from 'node:module';
import { fileURLToPath, pathToFileURL } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const APP = path.resolve(process.env.BRIX_APP || path.join(ROOT, '..', 'Brix-packs'));
const LISTING = 'https://apps.shopify.com/brix-bundles';
const PAGES = ['index.html', 'features.html', 'pricing.html'];
let passed = 0; const failed = [];
const check = (name, ok, detail = '', log = console.log) => {
  if (ok) passed++; else failed.push(name);
  log(`${ok ? 'PASS' : 'FAIL'}  ${name}${!ok && detail ? `  (${detail})` : ''}`);
};
const section = (t) => console.log(`\n== ${t}`);

const html = Object.fromEntries(PAGES.map((p) => [p, fs.readFileSync(path.join(ROOT, p), 'utf8')]));
const norm = (s) => s.replace(/<style[\s\S]*?<\/style>/g, ' ').replace(/<svg[\s\S]*?<\/svg>/g, ' ').replace(/<[^>]+>/g, ' ')
  .replace(/&amp;/g, '&').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ');
const text = Object.fromEntries(PAGES.map((p) => [p, norm(html[p])]));

// 1. Plans: every number comes from the app's own file, nothing is typed here.
section('Plans match the app (app/config/plans.js)');
// Loaded as a data URL because the app's package.json decides how Node reads .js files.
const { PLANS, PLAN_KEYS, LEGACY_PLAN_LABELS, COMMISSION, TRIAL_DAYS } = await import(
  'data:text/javascript;base64,' + fs.readFileSync(path.join(APP, 'app/config/plans.js')).toString('base64'));
const rate = `${+(COMMISSION.rate * 100).toFixed(2)}%`;
const { monthly, annual } = PLANS.starter.price;
check('App still sells exactly Free and Starter', PLAN_KEYS.join() === 'free,starter', PLAN_KEYS.join());
for (const p of PAGES) {
  const t = text[p];
  const cards = (html[p].match(/<article class="plan[\s\S]*?<\/article>/g) || []).map(norm);
  check(`${p}: one card per plan`, cards.length === PLAN_KEYS.length, `${cards.length} cards`);
  PLAN_KEYS.forEach((key, i) => {
    const missing = PLANS[key].highlights.filter((h) => !(cards[i] || '').includes(h));
    check(`${p}: ${PLANS[key].label} lists every feature the app lists`, !missing.length, missing.join('; '));
  });
  check(`${p}: Starter is $${monthly} a month and $${annual} a year`, (cards[1] || '').includes(`$${monthly}`) && (cards[1] || '').includes(`$${annual}/year`));
  check(`${p}: Free is ${COMMISSION.freeOrders} orders, then ${rate}, at most $${COMMISSION.capUsd}`,
    [`first ${COMMISSION.freeOrders} orders`, rate, `$${COMMISSION.capUsd} a month`].every((x) => (cards[0] || '').includes(x)));
  check(`${p}: ${TRIAL_DAYS}-day trial`, t.includes(`${TRIAL_DAYS}-day free trial`));
  const rates = [...new Set(t.match(/\d+(\.\d+)?%(?= commission)/g) || [])];
  check(`${p}: no other commission rate`, rates.every((r) => r === rate), rates.join());
  const old = Object.values(LEGACY_PLAN_LABELS).filter((l) => new RegExp(`<h[23]>${l}</h|name: '${l}'|\\b${l} (is \\$|plan)`).test(html[p]));
  check(`${p}: no retired plans`, !old.length && !/per order after|\$0\.0\d/.test(t), old.join());
}

// 2. Product claims.
section('Examples and claims match the live app');
for (const p of ['index.html', 'features.html']) {
  const prompts = [...html[p].matchAll(/data-prompt="([^"]+)"/g)].map((m) => m[1]);
  const bad = prompts.filter((x) => /ship|progress|coupon|discount|%|reward/i.test(x));
  // The live app's prompts write bundles and product pairings only. Remove this check once the BRIX AI chat is released.
  check(`${p}: AI example prompts are bundles or pairings`, prompts.length > 0 && !bad.length, bad.join('; '));
  check(`${p}: says AI drafts are checked first`, /check it before it goes live|review and approve before going live/.test(text[p]));
}
for (const [name, file] of [['bundle builder', 'app/routes/app.bundles.customize.jsx'], ['packs', 'app/routes/app.packs.new.jsx'],
  ['Frequently Bought Together', 'app/routes/app.fbt.jsx'], ['cart upsell, coupons and progress bar', 'app/routes/app.cartdrawer.jsx'],
  ['AI pairing prompts', 'app/services/pairing-assistant.server.js']]) check(`App has ${name}`, fs.existsSync(path.join(APP, file)), file);

// 3. Links, images, text.
section('Links, images and text');
for (const p of PAGES) {
  const hrefs = [...html[p].matchAll(/href="([^"]+)"/g)].map((m) => m[1]);
  const dead = [...new Set(hrefs.filter((h) => !/^(https?:|mailto:)/.test(h) && !h.startsWith('#i-') && !h.startsWith('#p-') && !h.includes("'")).filter((h) => {
    const [file, hash] = h.split('#');
    // Clean addresses: "./" is Home, "features" is features.html (the hosting's .htaccess does the same).
    const target = !file ? p : file === './' || file === '/' ? 'index.html' : path.extname(file) ? file : `${file}.html`;
    if (!fs.existsSync(path.join(ROOT, target))) return true;
    return hash && !fs.readFileSync(path.join(ROOT, target), 'utf8').includes(`id="${hash}"`);
  }))];
  check(`${p}: no dead links`, !dead.length, dead.join(', '));
  const withExt = [...new Set([...hrefs, ...[...html[p].matchAll(/\.href = '([^']+)'/g)].map((m) => m[1])].filter((h) => /^[^:]*\.html(#|$)/.test(h)))];
  check(`${p}: links have no .html in the address`, !withExt.length, withExt.join(', '));
  const wrong = hrefs.filter((h) => h.includes('apps.shopify.com/') && ![LISTING, 'https://apps.shopify.com/brix-tryon'].includes(h));
  check(`${p}: install buttons open the right app`, !wrong.length && hrefs.includes(LISTING), wrong.join(', '));
  const imgs = [...html[p].matchAll(/([\w-]+\.(?:jpg|png))/g)].map((m) => m[1]);
  const broken = [...new Set(imgs)].filter((i) => {
    const f = [path.join(ROOT, 'assets', i), path.join(ROOT, 'assets/products', i)].find((x) => fs.existsSync(x));
    if (!f) return true;
    const b = fs.readFileSync(f); return !((b[0] === 0xff && b[1] === 0xd8) || (b[0] === 0x89 && b[1] === 0x50));
  });
  check(`${p}: every image is a real image`, !broken.length, broken.join(', '));
  check(`${p}: no garbled characters`, !/[\u00c2\u00c3\u00e2\ufffd]/.test(html[p]));
}

// 4. The demo, in a browser.
for (const p of ['index.html', 'features.html']) check(`${p}: demo form saves to the Google Sheet`, /demoSheetUrl: 'https:\/\/script\.google\.com\/macros\/s\/[\w-]+\/exec'/.test(html[p]) && fs.existsSync(path.join(ROOT, 'google-sheet/demo-form.gs')));
check('The database password file is kept out of GitHub', /^api\/config\.php$/m.test(fs.readFileSync(path.join(ROOT, '.gitignore'), 'utf8')));

section('Demo in a real browser');
const record = check;
let chromium;
try { ({ chromium } = createRequire(pathToFileURL(path.join(APP, 'package.json')))('@playwright/test')); } catch { /* reported below */ }
check('Playwright found in the app folder', Boolean(chromium), 'run npm install in the app folder');
if (chromium) {
  const types = { '.html': 'text/html; charset=utf-8', '.png': 'image/png', '.jpg': 'image/jpeg' };
  const server = http.createServer((q, r) => {
    const f = path.join(ROOT, decodeURIComponent(new URL(q.url, 'http://x').pathname));
    if (!f.startsWith(ROOT + path.sep) || !fs.existsSync(f) || fs.statSync(f).isDirectory()) { r.writeHead(404); return r.end(); }
    const body = fs.readFileSync(f);
    r.writeHead(200, { 'Content-Type': types[path.extname(f)] || 'application/octet-stream' }); r.end(body);
  });
  await new Promise((r) => server.listen(0, '127.0.0.1', r));
  const base = `http://127.0.0.1:${server.address().port}/`;
  // Playwright's own browser, else an older Playwright browser already on this Mac, else installed Chrome.
  const cache = path.join(os.homedir(), 'Library/Caches/ms-playwright');
  const older = (fs.existsSync(cache) ? fs.readdirSync(cache) : []).filter((d) => d.startsWith('chromium_headless_shell-')).sort().reverse()
    .map((d) => path.join(cache, d, 'chrome-headless-shell-mac-arm64/chrome-headless-shell')).find((x) => fs.existsSync(x));
  const browser = await chromium.launch().catch(() => chromium.launch(older ? { executablePath: older } : { channel: 'chrome' }));
  try {
    const jobs = [320, 375, 768, 1280].flatMap((width) => PAGES.map((p) => ({ width, p })));
    const play = async ({ width, p }) => {
      const lines = [];
      const check = (name, ok, detail) => record(name, ok, detail, (l) => lines.push(l));
      const page = await browser.newPage({ viewport: { width, height: 850 } });
      page.setDefaultTimeout(5000);
      const errors = []; page.on('pageerror', (e) => errors.push(e.message));
      const at = `${p} at ${width}px`;
      const posts = []; let reply = 500; const server200 = () => { reply = 200; };
      // Every request that leaves this computer is stopped here, except the fonts.
      // The demo form posts to the Google Sheet without reading the answer, so only a lost connection counts as failed.
      await page.route((u) => (u.hostname !== '127.0.0.1' || u.pathname === '/api/lead.php') && !u.hostname.endsWith('googleapis.com') && !u.hostname.endsWith('gstatic.com'), async (route) => {
        if (route.request().method() !== 'POST') return route.abort();
        posts.push(route.request().postData());
        await new Promise((r) => setTimeout(r, 150));
        if (reply !== 200) return route.abort('failed');
        return route.fulfill({ status: reply, contentType: 'application/json', headers: { 'Access-Control-Allow-Origin': '*' }, body: JSON.stringify({ ok: reply === 200 }) });
      });
      try {
        await page.goto(base + p);
        const over = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
        check(`${at}: nothing cut off sideways`, over <= 0, `${over}px too wide`);
        if (p !== 'pricing.html') {
          // Real clicks: Playwright refuses buttons that are hidden, disabled or covered.
          const click = (s) => page.locator(s).first().click();
          for (const id of ['cap', 'mug', 'socks']) await click(`[data-up="${id}"]`);
          await click('[data-apply="BIG15"]'); await click('#payBtn');
          const total = await page.locator('#sumTot').innerText();
          check(`${at}: cart total is right (108 less 15%)`, total === '$91.80', total);
          for (const i of [0, 1, 2]) await click(`.opt[data-step="${i}"]`);
          await click('#comboAdd');
          await click('[data-mode="qty"]'); await click('[data-mode="weight"]'); await click('.pack[data-i="2"]'); await click('#packAdd');
          await click('.tile[data-i="0"]'); await click('.tile[data-i="2"]');
          await page.locator('#viewName', { hasText: 'Face wash' }).waitFor();
          await click('.tile[data-i="1"]'); await click('.tile[data-i="3"]'); await click('#fbtAdd');
          await click('#aiChips button'); await click('#chat .draft .btn');
          const plan = async (orders, wm) => {
            for (const v of [orders, wm, 'food']) await click(`#bossQ [data-v="${v}"]`);
            return page.locator('#bossPlan').innerText();
          };
          const first = await plan('new', 'ok');
          await page.locator('#legend[open]').waitFor(); await click('#legendClose');
          await click('#bossReplay'); const second = await plan('more', 'ok');
          await click('#bossReplay'); const third = await plan('new', 'remove');
          check(`${at}: plan finder picks Free, Starter, Starter`, /^Free/.test(first) && [second, third].every((x) => x.startsWith('Starter') && x.includes(`$${monthly}`)), [first, second, third].join(' | '));
          check(`${at}: all 6 levels can be finished`, await page.locator('.level.is-done').count() === 6);
        }
        if (p === 'index.html') {
          // Every "Book a demo" link opens the pop-up; this one is in the hero.
          const modal = page.locator('#demoModal');
          await page.locator('a[data-cta="hero-demo"]').click();
          await page.locator('#demoModal[open]').waitFor();
          check(`${at}: Book a demo opens the form pop-up`, await page.locator('#mName').evaluate((x) => x === document.activeElement));
          const submit = () => modal.locator('[type="submit"]').click();
          await submit();
          const errs = await modal.locator('.err').allInnerTexts();
          check(`${at}: empty demo form asks for the 3 required answers`, errs.filter(Boolean).length === 3, errs.join('|'));
          await page.fill('#mName', 'Test Person'); await page.fill('#mPhone', '+91 98765 43210'); await page.fill('#mEmail', 'test@example.com');
          await page.fill('#mSite', 'not a store');
          await submit();
          check(`${at}: a wrong website is caught before sending`, !posts.length && (await page.textContent('#emSite')).includes('valid website'));
          await page.fill('#mSite', 'teststore.myshopify.com');
          await submit();
          await page.locator('#emSend', { hasText: 'try again' }).waitFor();
          check(`${at}: a failed request says so and keeps the answers`, !(await modal.locator('.success').isVisible()) && await page.inputValue('#mEmail') === 'test@example.com');
          server200();
          await modal.locator('[type="submit"]').dblclick();
          await modal.locator('.success').waitFor();
          const sent = posts.map((x) => Object.fromEntries(new URLSearchParams(x)));
          const last = sent.at(-1);
          check(`${at}: a double click sends one request`, sent.length === 2, `${sent.length - 1} sent`);
          check(`${at}: the retry reuses the same id, so it is one lead`, sent[0].id === last.id && last.id.length >= 16);
          check(`${at}: the lead is filled in correctly`, last.name === 'Test Person' && last.phone === '+91 98765 43210' && last.email === 'test@example.com' && last.site === 'teststore.myshopify.com' && last.bot_check === '', JSON.stringify(last));
          await modal.locator('.success [data-close]').click();
          check(`${at}: closing after sending empties the pop-up`, !(await page.locator('#demoModal[open]').count()) && await page.inputValue('#mName') === '');
        }
        check(`${at}: no script errors`, !errors.length, errors.join('; '));
      } catch (e) { check(`${at}: played through`, false, e.message.split('\n')[0]); }
      await page.close();
      return lines;
    };
    // Six at a time: most of the time is spent waiting for animations.
    const results = [];
    await Promise.all([0, 1, 2, 3, 4, 5].map(async () => { while (jobs.length) { const at = results.length; results.push(null); results[at] = await play(jobs.shift()); } }));
    console.log(results.flat().join('\n'));
  } finally { await browser.close(); server.close(); }
}

// 5. Things only the owner can finish.
section('Ready to go live');
// The online site: SITE_URL=https://your-site node tests/check-site.mjs   (these requests save nothing)
const site = process.env.SITE_URL?.replace(/\/+$/, '');
const status = (u) => fetch(u, { signal: AbortSignal.timeout(15000), redirect: 'follow' }).then((r) => r.status, () => 0);
if (site) {
  check('Online: the lead address runs PHP', await status(`${site}/api/lead.php`) === 405);
  for (const f of ['api/config.php', 'api/database.sql', 'tests/check-site.mjs', '.git/config', 'education/config.php', 'education/app/content.php', 'calculator/.env', 'calculator/config/app.php', 'calculator/includes/leads.php', 'calculator/database/schema.sql', 'top-funnel/config.php', 'top-funnel/includes/content.php', 'offers/config.php', 'offers/includes/content.php']) check(`Online: ${f} cannot be opened`, [403, 404].includes(await status(`${site}/${f}`)));
  for (const p of ['features', 'pricing', 'privacy', 'terms']) check(`Online: /${p} opens without .html`, await status(`${site}/${p}`) === 200);
  // The AOV guide (PHP, in education/): /education moves to /education/ so its own assets/ folder loads.
  check('Online: /education opens the AOV guide', await status(`${site}/education`) === 200);
  // The AOV calculator (PHP + MySQL, in calculator/), the same way. Its lead address answers 405 to a GET when PHP runs it.
  check('Online: /calculator opens the AOV calculator', await status(`${site}/calculator`) === 200);
  check('Online: the calculator lead address runs PHP', await status(`${site}/calculator/api/submit-demo.php`) === 405);
  // The Shopify bundles tutorial (PHP, in top-funnel/). Its checklist address answers 405 to a GET when PHP runs it.
  check('Online: /top-funnel opens the bundles tutorial', await status(`${site}/top-funnel`) === 200);
  check('Online: the tutorial checklist address runs PHP', await status(`${site}/top-funnel/api/checklist.php`) === 405);
  // The feature pages (PHP, in offers/; the website's .htaccess sends each address there). The expert form's address answers 405 to a GET.
  for (const p of ['bundle', 'packs', 'fbt', 'upsell']) check(`Online: /${p} opens its feature page`, await status(`${site}/${p}`) === 200);
  check('Online: the feature pages\' expert form runs PHP', await status(`${site}/offers/api/expert.php`) === 405);
  for (const [from, to] of [['features.html', '/features'], ['index.html', '/']]) {
    const r = await fetch(`${site}/${from}`, { signal: AbortSignal.timeout(15000), redirect: 'manual' }).catch(() => null);
    check(`Online: /${from} moves to ${to}`, r?.status === 301 && new URL(r.headers.get('location'), site).pathname === to, r ? `${r.status} ${r.headers.get('location')}` : 'no answer');
  }
} else check('Online site checked', false, 'run with SITE_URL=https://your-site once it is on the hosting');
const domains = [...new Set(PAGES.flatMap((p) => [...html[p].matchAll(/mailto:[^"'@\s]+@([\w.-]+)/g)].map((m) => m[1])))];
for (const d of domains) check(`Support email can receive mail (${d})`, await dns.resolveMx(d).then((x) => x.length > 0, () => false), 'no mail server for this domain');
for (const p of PAGES) check(`${p}: visible to Google`, !/name="robots"[^>]*noindex/.test(html[p]), 'still has noindex');
check('Terms page is linked', /href="[^"]*terms[^"]*"/i.test(html['index.html']), 'no Terms page yet');

console.log(`\n${passed} passed, ${failed.length} failed`);
if (failed.length) console.log(failed.map((f) => ` - ${f}`).join('\n'));
process.exit(failed.length ? 1 : 0);
