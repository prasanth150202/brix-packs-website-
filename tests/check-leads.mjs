// Tests api/lead.php with real PHP and a real, throwaway MySQL server in a temporary folder.
// Run:  node tests/check-leads.mjs      Needs php and mysqld (or mariadbd) on this computer. Touches no other database.
import fs from 'node:fs';
import net from 'node:net';
import path from 'node:path';
import { spawn, spawnSync } from 'node:child_process';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';

const API = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../api');
const tmp = fs.mkdtempSync(path.join('/tmp', 'brix-leads-'));
const freePort = () => new Promise((r) => { const s = net.createServer().listen(0, '127.0.0.1', () => { const { port } = s.address(); s.close(() => r(port)); }); });
const wait = async (what, fn) => { for (let i = 0; i < 80; i++) { if (await fn()) return; await new Promise((r) => setTimeout(r, 250)); } throw new Error(`${what} did not start`); };
let failed = 0;
const check = (name, ok, detail = '') => { if (!ok) failed++; console.log(`${ok ? 'PASS' : 'FAIL'}  ${name}${ok ? '' : `  (${detail})`}`); };
const running = [];
let browser;
const start = (cmd, args, opts) => { const p = spawn(cmd, args, { stdio: 'ignore', ...opts }); running.push(p); return p; };

try {
  // A MySQL server of our own.
  const [dbPort, webPort] = [await freePort(), await freePort()];
  const data = path.join(tmp, 'db'), sock = path.join(tmp, 's');
  const maria = /mariadb/i.test(spawnSync('mysqld', ['--version'], { encoding: 'utf8' }).stdout || '');
  const init = maria ? spawnSync('mariadb-install-db', ['--no-defaults', `--datadir=${data}`, '--auth-root-authentication-method=normal'])
    : spawnSync('mysqld', ['--no-defaults', '--initialize-insecure', `--datadir=${data}`]);
  if (init.status !== 0) throw new Error(`could not create a test database: ${init.stderr}`);
  start('mysqld', ['--no-defaults', `--datadir=${data}`, `--socket=${sock}`, `--port=${dbPort}`, '--bind-address=127.0.0.1', ...(maria ? [] : ['--mysqlx=OFF'])]);
  const sql = (q, db = '') => { const r = spawnSync('mysql', ['--no-defaults', '--default-character-set=utf8mb4', `-S${sock}`, '-uroot', '-N', '-B', '-e', q, ...(db ? [db] : [])], { encoding: 'utf8' }); if (r.status) throw new Error(r.stderr); return r.stdout.trim(); };
  await wait('MySQL', () => { try { sql('SELECT 1'); return true; } catch { return false; } });
  sql("CREATE DATABASE site CHARACTER SET utf8mb4; CREATE USER 'web'@'localhost' IDENTIFIED BY 'pw'; GRANT ALL ON site.* TO 'web'@'localhost'; CREATE USER 'web'@'127.0.0.1' IDENTIFIED BY 'pw'; GRANT ALL ON site.* TO 'web'@'127.0.0.1';");

  // The website's PHP, as a copy with test settings. mail() is caught by a small script that writes to a file.
  const web = path.join(tmp, 'web'); fs.mkdirSync(web); fs.cpSync(API, path.join(web, 'api'), { recursive: true, filter: (f) => path.basename(f) !== 'config.php' });
  const config = path.join(web, 'api/config.php'), mails = path.join(tmp, 'mail.txt'), log = path.join(tmp, 'php.log');
  const settings = (pass) => fs.writeFileSync(config, `<?php return ['db_host'=>'127.0.0.1;port=${dbPort}','db_name'=>'site','db_user'=>'web','db_pass'=>'${pass}','notify_email'=>'team@example.com','from_email'=>'site@example.com'];`);
  start('php', ['-d', 'opcache.enable=0', '-d', `sendmail_path=cat >> ${mails}`, '-d', 'log_errors=1', '-d', `error_log=${log}`, '-S', `127.0.0.1:${webPort}`, '-t', web]);
  const url = `http://127.0.0.1:${webPort}/api/lead.php`;
  await wait('PHP', () => fetch(url).then(() => true, () => false));

  const soon = new Date(Date.now() + 86400000).toISOString().slice(0, 10);
  let n = 0; const newId = () => `test-lead-${String(++n).padStart(8, '0')}`;
  const good = (over = {}) => ({ id: newId(), name: "Zoë O'Brien 😀", email: 'asha@example.com', store: 'my-store.myshopify.com', features: ['AI Bundles', 'BRIX AI'], day: soon, time: 'Morning', timezone: 'Asia/Calcutta', planPick: 'Starter', website: '', ...over });
  const post = async (body, ip = '10.0.0.1') => { const r = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'text/plain', 'CF-Connecting-IP': ip }, body: typeof body === 'string' ? body : JSON.stringify(body) }); return { status: r.status, text: await r.text() }; };
  const rows = () => Number(sql('SELECT COUNT(*) FROM website_leads', 'site'));

  let r = await post(good());
  check('without config.php the visitor gets a plain error', r.status === 500 && !/config|php/i.test(r.text), r.text);
  settings('wrong'); r = await post(good());
  check('a wrong database password is never shown to the visitor', r.status === 500 && !/access denied|web|pw/i.test(r.text), r.text);
  settings('pw');
  check('opening the address in a browser saves nothing (405)', (await fetch(url)).status === 405);
  const first = good(); r = await post(first);
  check('first lead: the table is created and the lead saved', r.status === 200 && rows() === 1, r.text + (fs.existsSync(log) ? fs.readFileSync(log, 'utf8').slice(-300) : ''));
  const stored = sql("SELECT CONCAT_WS('|',name,email,store,features,demo_day,demo_time,timezone,plan_pick) FROM website_leads", 'site');
  check('every answer is stored as typed', stored === `Zoë O'Brien 😀|asha@example.com|my-store.myshopify.com|AI Bundles, BRIX AI|${soon}|Morning|Asia/Calcutta|Starter`, stored);
  check('the IP address itself is not stored', !sql('SELECT visitor_hash FROM website_leads', 'site').includes('10.0.0.1'));
  r = await post(first);
  check('sending it again stays one lead', r.status === 200 && rows() === 1);
  const mailText = fs.existsSync(mails) ? fs.readFileSync(mails, 'utf8') : '';
  check('one email goes to the team, with a reply address', mailText.split('New demo request from').length === 2 && /Reply-To: asha@example.com/.test(mailText), mailText.slice(0, 200));

  const bad = { name: { name: ' ' }, 'name as a list': { name: ['x'] }, email: { email: 'nope' }, 'email with extra headers': { email: 'a@b.co\r\nBcc: x@y.co' }, 'impossible day': { day: '2026-02-31' }, 'far-off day': { day: '2039-01-01' }, time: { time: 'Midnight' }, id: { id: "x' OR 1=1" } };
  for (const [name, over] of Object.entries(bad)) { r = await post(good(over)); check(`refused: ${name}`, r.status === 422 && rows() === 1, `${r.status} ${r.text}`); }
  for (const [name, raw, code] of [['broken data', '{', 400], ['too much data', 'x'.repeat(20000), 413]]) { r = await post(raw); check(`refused: ${name}`, r.status === code, r.status); }
  r = await post(good({ website: 'http://spam' }));
  check('a bot filling the hidden field leaves nothing', r.status === 200 && rows() === 1);
  await post(good({ name: "'); DROP TABLE website_leads; --", store: 'x'.repeat(3000) }), '10.0.0.2');
  check('SQL in an answer is just text, long text is cut to fit', rows() === 2 && sql('SELECT MAX(CHAR_LENGTH(store)) FROM website_leads', 'site') === '255');
  const codes = []; for (let i = 0; i < 9; i++) codes.push((await post(good(), '10.0.0.3')).status);
  check('one visitor can send 8 an hour, the 9th is refused', codes.slice(0, 8).every((c) => c === 200) && codes[8] === 429, codes.join());
  check('another visitor can still send', (await post(good(), '10.0.0.4')).status === 200);

  // The real form in a real browser, reached from Home and from the Features page's Book a demo link: first with the database refusing us, then working.
  for (const f of ['index.html', 'features.html', 'assets']) fs.cpSync(path.join(API, '..', f), path.join(web, f), { recursive: true });
  const { chromium } = createRequire(path.join(API, '../../Brix-packs/package.json'))('@playwright/test');
  const cache = path.join(process.env.HOME, 'Library/Caches/ms-playwright');
  const shell = (fs.existsSync(cache) ? fs.readdirSync(cache) : []).filter((d) => d.startsWith('chromium_headless_shell-')).sort().reverse()
    .flatMap((d) => fs.readdirSync(path.join(cache, d)).map((x) => path.join(cache, d, x, 'chrome-headless-shell'))).find((x) => fs.existsSync(x));
  browser = await chromium.launch().catch(() => chromium.launch(shell ? { executablePath: shell } : { channel: 'chrome' }));
  for (const [i, file] of ['index.html', 'features.html'].entries()) {
    const page = await browser.newPage({ viewport: { width: 375, height: 800 }, extraHTTPHeaders: { 'CF-Connecting-IP': `10.0.1.${i}` } });
    page.setDefaultTimeout(8000);
    await page.goto(`http://127.0.0.1:${webPort}/${file}`, { waitUntil: 'domcontentloaded' });
    if (file === 'features.html') { await page.click('[data-cta="l1-demo"]'); await page.waitForURL(/index\.html#demo$/); }
    const before = rows(), email = `form${i}@example.com`;
    await page.fill('#dName', 'Form Test'); await page.fill('#dEmail', email);
    for (const g of ['#dFeat', '#dDays', '#dTime']) await page.locator(`${g} button`).first().click();
    settings('wrong'); await page.click('#demoSubmit'); await page.locator('#eSend', { hasText: 'try again' }).waitFor();
    check(`${file}: database down shows an error and keeps the answers`, rows() === before && await page.inputValue('#dEmail') === email && !await page.isVisible('#demoSuccess'));
    settings('pw'); await page.click('#demoSubmit'); await page.locator('#demoSuccess').waitFor();
    check(`${file}: the form saves one lead in MySQL`, rows() === before + 1 && sql(`SELECT COUNT(*) FROM website_leads WHERE email='${email}'`, 'site') === '1');
    await page.close();
  }
} catch (e) { check('test ran to the end', false, e.message); } finally {
  await browser?.close();
  for (const p of running) p.kill();
  await Promise.all(running.map((p) => p.exitCode !== null || p.signalCode ? null : new Promise((r) => { p.once('exit', r); setTimeout(r, 8000); })));
  fs.rmSync(tmp, { recursive: true, force: true });
}
console.log(failed ? `\n${failed} failed` : '\nAll lead checks passed');
process.exit(failed ? 1 : 0);
