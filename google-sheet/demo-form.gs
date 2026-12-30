/**
 * "Book a demo" forms on the BRIX website -> Google Sheet.
 * (The form in the Book a Demo section and the pop-up every "Book a demo" link opens, on the home and features pages,
 * the demo form of the AOV calculator at /calculator, whose server sends each saved lead here too,
 * "Send me the checklist" on the bundles tutorial at /top-funnel, which sends an email only,
 * "Talk to a BRIX expert" on the feature pages /bundle, /packs, /fbt and /upsell,
 * and "Know more about BRIX" on the lead form at /lead-form.)
 * Every time a visitor sends it, one row is added to the first tab of the sheet below (SHEET_ID),
 * each answer under its column: Name, Phone, Email, Website URL, Submitted at, Source, Setup plan.
 * Source says which form it came from: "Book a demo (home page)", "Book a demo (features page)", "AOV calculator",
 * "Top-funnel checklist", "Lead form" or "Feature page /packs" (and so on). A row from a form that sends no Source says "Website".
 * Setup plan holds a feature-page visitor's free setup plan answers and top 3 offers, when they answered it.
 * The columns can be in any order; they are matched by their names in row 1. Missing ones are added at the end.
 *
 * Set it up once (about 5 minutes):
 *  1. Open the sheet (link below). Extensions > Apps Script.
 *  2. Delete what is in Code.gs, paste this whole file, and save.
 *  3. In the toolbar, pick the function "setup" and press Run. Allow access when Google asks.
 *     The sheet gets any column it did not have yet.
 *  4. Deploy > New deployment > type "Web app".
 *       Execute as: Me      Who has access: Anyone
 *     Press Deploy and copy the Web app URL (it ends in /exec).
 *  5. Paste that URL into index.html and features.html, in CONFIG: demoSheetUrl: 'https://script.google.com/macros/s/.../exec'
 *
 * If you change this script later: paste it, save, run "setup" once, then
 * Deploy > Manage deployments > edit (pencil) > Version: New version > Deploy.
 * The URL stays the same, so the website needs no change. (A "New deployment" instead would make a new URL.)
 * To check which copy is live, open the URL in a browser: it shows the VERSION below.
 *
 * The sheet itself does not need to be shared with anyone: the script writes to it as you.
 * Keep its sharing "Restricted", because it holds visitors' names, phones and emails.
 */

// The sheet entries go to: the part of its link between /d/ and /edit.
// https://docs.google.com/spreadsheets/d/1bMsN2s9iMwoo6FZ7vEN0P6NIAjwFRwtveu5ftH_z9Gg/edit
const SHEET_ID = '1bMsN2s9iMwoo6FZ7vEN0P6NIAjwFRwtveu5ftH_z9Gg';

// Shown when the web app's URL is opened in a browser, to check the live copy is this one. Change it with each update.
const VERSION = '2026-12-30';

// Column names in row 1 (matched without caring about capitals). Missing ones are added at the end, in this order.
const COLUMNS = { name: 'Name', phone: 'Phone', email: 'Email', site: 'Website URL', at: 'Submitted at', source: 'Source', plan: 'Setup plan' };

// The same checks as the form on the website, so nothing odd gets in by sending to this address directly.
const EMAIL_OK = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const SITE_OK = /^(https?:\/\/)?[^\s\/.]+(\.[^\s\/.]+)+(\/\S*)?$/i;
const phoneOk = (v) => /^[+()\d\s.\-]{6,30}$/.test(v) && v.replace(/\D/g, '').length >= 6;

function doPost(e) {
  const p = (e && e.parameter) || {};
  // A hidden field people never see. Bots fill it in: pretend all went well and keep nothing.
  if (p.bot_check) return reply({ ok: true });

  const clean = (v, max) => String(v || '').trim().slice(0, max);
  const name = clean(p.name, 100), phone = clean(p.phone, 30), email = clean(p.email, 150), site = clean(p.site, 200);
  // The tutorial's checklist form asks for an email only; every other form needs a name and a phone.
  const checklist = p.kind === 'checklist';
  if (!checklist && !name) return reply({ ok: false, error: 'Please add your name.' });
  if (!checklist && !phoneOk(phone)) return reply({ ok: false, error: 'Please add a valid phone number.' });
  if (checklist && phone && !phoneOk(phone)) return reply({ ok: false, error: 'Please add a valid phone number.' });
  if (!EMAIL_OK.test(email)) return reply({ ok: false, error: 'Please add a valid email.' });
  if (site && !SITE_OK.test(site)) return reply({ ok: false, error: 'Please add a valid website, like yourstore.com.' });
  const id = clean(p.id, 64);
  // The calculator and the feature pages say where they are; the website's own forms send nothing.
  const source = clean(p.source, 40) || (checklist ? 'Top-funnel checklist' : 'Website');
  const plan = clean(p.plan, 400);

  // One row at a time, so two visitors sending together never overwrite each other.
  const lock = LockService.getScriptLock();
  lock.waitLock(10000);
  try {
    // The website sends the same id again when a visitor retries after a slow answer: save it only once.
    const seen = CacheService.getScriptCache();
    if (id && seen.get('demo:' + id)) return reply({ ok: true });

    // A leading ' keeps each answer as plain text: phone numbers keep their + and leading 0,
    // and nothing a visitor types can run as a formula.
    const text = (v) => (v ? "'" + v : '');
    const answers = { name: text(name), phone: text(phone), email: text(email), site: text(site), at: new Date(), source: text(source), plan: text(plan) };
    const { sheet, heads } = getSheet();
    sheet.appendRow(heads.map((h) => {
      const key = Object.keys(COLUMNS).find((k) => COLUMNS[k].toLowerCase() === h.toLowerCase());
      return key ? answers[key] : '';
    }));
    if (id) seen.put('demo:' + id, '1', 21600); // 6 hours
  } finally {
    lock.releaseLock();
  }
  return reply({ ok: true });
}

// Opening the URL in a browser shows this, which is a quick way to check the deployment works.
function doGet() {
  return reply({ ok: true, version: VERSION, info: 'BRIX forms (Book a demo on the website, the AOV calculator, the tutorial checklist, the feature pages and the lead form). Requests sent here are saved in the sheet.' });
}

// Run once from the editor (step 3): asks for access and adds any missing column names.
function setup() {
  getSheet();
}

// The first tab of the sheet, and its column names, after adding any that are missing.
function getSheet() {
  const sheet = SpreadsheetApp.openById(SHEET_ID).getSheets()[0];
  const width = sheet.getLastColumn();
  const heads = width ? sheet.getRange(1, 1, 1, width).getValues()[0].map((h) => String(h).trim()) : [];
  while (heads.length && !heads[heads.length - 1]) heads.pop();
  const missing = Object.values(COLUMNS).filter((c) => !heads.some((h) => h.toLowerCase() === c.toLowerCase()));
  if (missing.length) {
    sheet.getRange(1, heads.length + 1, 1, missing.length).setValues([missing]).setFontWeight('bold');
    sheet.setFrozenRows(1);
    heads.push(...missing);
  }
  return { sheet, heads };
}

function reply(data) {
  return ContentService.createTextOutput(JSON.stringify(data)).setMimeType(ContentService.MimeType.JSON);
}
