/* BRIX AOV playbook landing page. Install links and their UTM tags come from config.php. */
{
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
const money = (n, d = 0) => '$' + n.toLocaleString('en-US', { minimumFractionDigits: d, maximumFractionDigits: d });
const cents = n => Number.isInteger(Math.round(n * 100) / 100) ? 0 : 2;
const sleep = ms => new Promise(r => setTimeout(r, ms));

/* CTA click tracking: pushes to dataLayer when Google Tag Manager is on the page */
document.addEventListener('click', e => {
  const a = e.target.closest('[data-cta]');
  if (a) (window.dataLayer = window.dataLayer || []).push({ event: 'cta_click', cta_id: a.dataset.cta, cta_text: a.textContent.trim() });
});

/* number tick */
function tick(el, to, { dur = 900, fmt = v => money(v) } = {}) {
  const from = el._v ?? 0; el._v = to;
  cancelAnimationFrame(el._raf);
  if (RM || dur === 0) { el.textContent = fmt(to); return; }
  const t0 = performance.now();
  const step = t => {
    const p = Math.min(1, Math.max(0, (t - t0) / dur)), e = 1 - (1 - p) ** 3;
    el.textContent = fmt(p < 1 ? from + (to - from) * e : to);
    if (p < 1) el._raf = requestAnimationFrame(step);
  };
  el._raf = requestAnimationFrame(step);
}
function whenVisible(el, on, off, threshold = 0.25) {
  const obs = new IntersectionObserver(es => es.forEach(e => e.isIntersecting ? on() : off && off()), { threshold });
  obs.observe(el);
}

/* reveal on scroll */
const rvEls = $$('.rv');
if (RM || !('IntersectionObserver' in window)) rvEls.forEach(el => el.classList.add('in'));
else {
  const revealObs = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); revealObs.unobserve(e.target); }
  }), { rootMargin: '0px 0px -6% 0px', threshold: 0.06 });
  rvEls.forEach(el => revealObs.observe(el));
}

/* reading progress */
const prog = $('#prog'), pct = $('#readpct'), railBar = $('#railBar'), railPct = $('#railPct');
let scrollRaf = 0;
function onScroll() {
  if (scrollRaf) return;
  scrollRaf = requestAnimationFrame(() => {
    scrollRaf = 0;
    const h = document.documentElement.scrollHeight - innerHeight;
    const p = h > 0 ? Math.min(1, Math.max(0, scrollY / h)) : 0;
    const n = Math.round(p * 100);
    if (prog) prog.style.transform = `scaleX(${p})`;
    if (pct) pct.textContent = n + '% read';
    if (railBar) railBar.style.transform = `scaleX(${p})`;
    if (railPct) railPct.textContent = n + '%';
  });
}
addEventListener('scroll', onScroll, { passive: true });
onScroll();

/* chapter scrollspy: phone chips + desktop rail (earlier chapters get a tick) */
const chips = $('#chips'), chipLinks = $$('#chips a'), railLinks = $$('.r-list a');
const order = railLinks.map(a => a.hash);
function mark(id) {
  const idx = order.indexOf('#' + id);
  railLinks.forEach((a, i) => {
    a.classList.toggle('on', i === idx);
    a.classList.toggle('done', idx > -1 && i < idx);
    if (i === idx) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
  });
  chipLinks.forEach(a => {
    const on = a.hash === '#' + id;
    a.classList.toggle('on', on);
    if (on) {
      a.setAttribute('aria-current', 'true');
      if (chips && chips.offsetParent) chips.scrollTo({ left: a.offsetLeft - chips.clientWidth / 2 + a.offsetWidth / 2, behavior: RM ? 'auto' : 'smooth' });
    } else a.removeAttribute('aria-current');
  });
}
const spyObs = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) mark(e.target.id); }),
  { rootMargin: '-40% 0px -55% 0px' });
[...new Set([...chipLinks, ...railLinks].map(a => a.hash))].forEach(h => { const s = $(h); if (s) spyObs.observe(s); });

/* hero: shopper A vs shopper B */
const split = $('#split');
if (split) {
  const nums = $$('.tot b', split), cnts = $$('.cnt', split);
  let timers = [], playing = false;
  const at = (ms, fn) => timers.push(setTimeout(fn, ms));
  const stop = () => { timers.forEach(clearTimeout); timers = []; };
  function run() {
    stop();
    split.classList.remove('s1', 's2', 's3');
    nums.forEach(n => { n._v = 0; n.textContent = '$0'; });
    cnts.forEach(c => c.textContent = '0');
    at(700, () => split.classList.add('s1'));
    at(1900, () => { split.classList.add('s2'); cnts.forEach(c => c.textContent = c.dataset.n); });
    at(2600, () => { split.classList.add('s3'); nums.forEach(n => tick(n, +n.dataset.to, { dur: 1300 })); });
    at(8200, run);
  }
  if (RM) split.classList.add('s1', 's2', 's3');
  else whenVisible(split, () => { if (!playing) { playing = true; run(); } }, () => { playing = false; stop(); }, 0.3);
}

/* AOV formula */
const fRev = $('#fRev'), fOrd = $('#fOrd'), fAov = $('#fAov');
function formula() {
  const r = parseFloat(fRev.value), o = parseFloat(fOrd.value);
  if (!(r >= 0) || !(o > 0)) { fAov.textContent = '—'; return; }
  const v = r / o; fAov.textContent = money(v, cents(v));
}
[fRev, fOrd].forEach(i => i.addEventListener('input', formula));

/* experiment */
const exp = $('#exp');
if (exp) {
  const cards = $$('.mc', exp);
  const routine = i => [0, 1, 3].includes(i % 5); // 15 of 25 orders at Merchant B pick the routine
  cards.forEach(c => {
    const isB = c.classList.contains('b');
    $('.og', c).innerHTML = Array.from({ length: 25 }, (_, i) => `<i class="f${isB && routine(i) ? ' r' : ''}"></i>`).join('');
  });
  let runTimers = [];
  function runExp() {
    runTimers.forEach(clearTimeout); runTimers = [];
    cards.forEach(c => {
      const isB = c.classList.contains('b'), dots = $$('.og i', c);
      const ord = $('[data-k=ord]', c), aov = $('[data-k=aov]', c), rev = $('[data-k=rev]', c), up = $('.up', c);
      dots.forEach(d => d.className = '');
      ord.textContent = '0'; aov.textContent = '—'; rev.textContent = '$0';
      if (up) up.classList.add('hid');
      let sum = 0;
      dots.forEach((d, i) => runTimers.push(setTimeout(() => {
        const r = isB && routine(i);
        sum += r ? 70 : 30;
        d.className = 'f' + (r ? ' r' : '');
        ord.textContent = i + 1;
        rev.textContent = money(sum);
        if (i === 24) { aov.textContent = money(sum / 25); if (up) up.classList.remove('hid'); }
      }, 400 + i * 110)));
    });
  }
  // the three-screen flows
  const flows = $$('.flow', exp);
  let fi = 0, flowTimer = null;
  function flowTo(n) {
    fi = n;
    flows.forEach(f => {
      $$('.fsteps li', f).forEach((li, i) => li.classList.toggle('on', i === fi));
      $$('.scr', f).forEach((s, i) => s.classList.toggle('on', i === fi));
    });
  }
  let ran = false;
  if (!RM) whenVisible(exp, () => {
    if (!ran) { ran = true; runExp(); }
    if (!flowTimer) flowTimer = setInterval(() => flowTo((fi + 1) % 3), 1900);
  }, () => { clearInterval(flowTimer); flowTimer = null; }, 0.2);
  $('#expRun').addEventListener('click', () => { flowTo(0); runExp(); });
}

/* who it's for: bundle idea finder */
const cats = $$('.cat'), ideas = $$('.idea'), ideaBox = $('#ideaBox');
cats.forEach(c => c.addEventListener('click', () => {
  cats.forEach(x => x.setAttribute('aria-pressed', String(x === c)));
  ideas.forEach(i => i.hidden = i.dataset.k !== c.dataset.k);
  const r = ideaBox.getBoundingClientRect();
  if (r.bottom > innerHeight) ideaBox.scrollIntoView({ behavior: RM ? 'auto' : 'smooth', block: 'nearest' });
}));

/* 6 levers: before / after demos */
const demos = $$('.demo');
demos.forEach(d => {
  const btns = $$('.ba button', d);
  d._set = v => { d.classList.toggle('af', v); btns.forEach((b, i) => b.setAttribute('aria-pressed', String(i === (v ? 1 : 0)))); };
  btns.forEach((b, i) => b.addEventListener('click', () => {
    d._manual = true; clearTimeout(d._mt); d._mt = setTimeout(() => d._manual = false, 12000);
    d._set(i === 1);
  }));
  d.addEventListener('pointerenter', () => d._hover = true);
  d.addEventListener('pointerleave', () => d._hover = false);
});
if (RM) demos.forEach(d => d._set(true));
else {
  const visible = new Set();
  const demoObs = new IntersectionObserver(es => es.forEach(e => e.isIntersecting ? visible.add(e.target) : visible.delete(e.target)), { threshold: 0.4 });
  demos.forEach(d => demoObs.observe(d));
  setInterval(() => {
    let k = 0;
    visible.forEach(d => { if (!d._manual && !d._hover) setTimeout(() => d._set(!d.classList.contains('af')), (k++) * 220); });
  }, 3200);
}

/* 5 steps walkthrough */
const walk = $('#walk');
if (walk) {
  const rows = $$('.wr', walk), segs = $$('.wprog i', walk), lis = $$('#stepList li'), playBtn = $('#walkPlay');
  const DUR = 3400;
  let s = 0, wt = null, paused = false, vis = false;
  walk.style.setProperty('--dur', DUR + 'ms');
  function schedule() {
    clearTimeout(wt);
    if (paused || !vis || RM) return;
    wt = setTimeout(() => show((s + 1) % rows.length), s === rows.length - 1 ? DUR + 1600 : DUR);
  }
  function show(n) {
    s = n;
    rows.forEach((r, i) => { r.classList.toggle('act', i <= n); r.classList.toggle('cur', i === n); });
    lis.forEach((l, i) => { l.classList.toggle('on', i === n); l.classList.toggle('dn', i < n); });
    segs.forEach((g, i) => g.className = i < n ? 'dn' : '');
    if (segs[n]) { void segs[n].offsetWidth; segs[n].className = 'cur'; }
    schedule();
  }
  lis.forEach((l, i) => $('button', l).addEventListener('click', () => show(i)));
  playBtn.addEventListener('click', () => {
    paused = !paused;
    walk.classList.toggle('paused', paused);
    playBtn.setAttribute('aria-pressed', String(paused));
    $('use', playBtn).setAttribute('href', paused ? '#i-play' : '#i-pause');
    $('span', playBtn).textContent = paused ? 'Play' : 'Pause';
    paused ? clearTimeout(wt) : show(s);
  });
  if (RM) { show(rows.length - 1); playBtn.hidden = true; }
  else {
    show(0);
    whenVisible(walk, () => { if (!vis) { vis = true; show(s); } }, () => { vis = false; clearTimeout(wt); }, 0.3);
  }
}

/* calculator */
const ids = ['cVis', 'cConv', 'cAov', 'cLift'];
const inp = Object.fromEntries(ids.map(i => [i, $('#' + i)]));
function calc(dur) {
  ids.forEach(i => { const el = inp[i]; el.style.setProperty('--p', ((el.value - el.min) / (el.max - el.min) * 100) + '%'); });
  const vis = +inp.cVis.value, conv = +inp.cConv.value, aov = +inp.cAov.value, lift = +inp.cLift.value;
  $('#vVis').textContent = vis.toLocaleString('en-US');
  $('#vConv').textContent = conv.toFixed(1) + '%';
  $('#vAov').textContent = money(aov);
  $('#vLift').textContent = lift + '%';
  const orders = vis * conv / 100, newAov = aov * (1 + lift / 100);
  const now = orders * aov, after = orders * newAov, mon = after - now, yr = mon * 12;
  const d = cents(newAov);
  tick($('#oAov'), newAov, { dur, fmt: v => money(v, d) });
  tick($('#oOrd'), orders, { dur, fmt: v => Math.round(v).toLocaleString('en-US') });
  tick($('#oMon'), mon, { dur, fmt: v => '+' + money(v) });
  tick($('#oYr'), yr, { dur, fmt: v => '+' + money(v) });
  $('#tNow').textContent = money(now);
  $('#tNew').textContent = money(after);
  $('#bNow').style.width = (after > 0 ? now / after * 100 : 0) + '%';
}
ids.forEach(i => inp[i].addEventListener('input', () => calc(250)));
calc(0);
let calcSeen = false;
if (!RM) whenVisible($('#calculator .calc-card'), () => {
  if (calcSeen) return; calcSeen = true;
  ['#oAov', '#oOrd', '#oMon', '#oYr'].forEach(s => $(s)._v = 0);
  calc(1100);
}, null, 0.4);

/* quiz */
const qs = $$('.q'), qRes = $('#qRes');
let answered = 0, score = 0;
function quizUpdate() {
  $('#qCount').textContent = `${answered} of ${qs.length} answered` + (answered ? ` · ${score} correct` : '');
  $('#qBar').style.width = (answered / qs.length * 100) + '%';
  if (answered < qs.length) { qRes.hidden = true; return; }
  $('#qScore').textContent = `${score}/${qs.length}`;
  const [t, m] = score === qs.length
    ? ['Perfect score.', 'You know the playbook. Now run it on your store.']
    : score >= 2 ? ['Nice work.', 'Review the lever you missed, then try one bundle on your store.']
    : ['Worth a second read.', 'Start with the Merchant A vs B experiment, then retake the quiz.'];
  $('#qTitle').textContent = t; $('#qMsg').textContent = m;
  qRes.hidden = false;
}
qs.forEach(q => {
  const btns = $$('.opts button', q), ans = +q.dataset.ans, ex = $('.ex', q);
  btns.forEach((b, i) => b.addEventListener('click', () => {
    if (q.dataset.done) return;
    q.dataset.done = '1'; answered++;
    const ok = i === ans; if (ok) score++;
    b.classList.add(ok ? 'ok' : 'no');
    if (!ok) btns[ans].classList.add('ok');
    btns.forEach(x => x.disabled = true);
    $('.vd', ex).textContent = ok ? 'Correct.' : 'Not quite.';
    ex.hidden = false;
    quizUpdate();
  }));
});
$('#qReset').addEventListener('click', () => {
  answered = 0; score = 0;
  qs.forEach(q => { delete q.dataset.done; $$('.opts button', q).forEach(b => { b.disabled = false; b.className = ''; }); $('.ex', q).hidden = true; });
  quizUpdate();
  $('#quiz').scrollIntoView({ behavior: RM ? 'auto' : 'smooth' });
});

/* Brix AI prompt demo */
const ai = $('#ai');
if (ai && !RM) {
  const prompts = [
    'Create a 3-step skincare routine bundle with my serum, save 10%',
    'Add buy 2 and buy 3 packs to my best-seller, mark buy 2 as most popular',
    'Show a free-shipping progress bar in the cart with a $50 goal'
  ];
  const txt = $('#aiTxt'), st = $('#aiSt'), outs = $$('.ao', ai);
  let idx = 0, token = 0;
  async function play() {
    const my = ++token, alive = () => my === token;
    while (alive()) {
      const p = prompts[idx];
      outs.forEach(o => o.classList.remove('on'));
      ai.classList.remove('busy'); st.textContent = 'Describe the offer you want';
      for (let k = 0; k <= p.length; k++) { if (!alive()) return; txt.textContent = p.slice(0, k); await sleep(34); }
      await sleep(450); if (!alive()) return;
      ai.classList.add('busy'); st.textContent = 'Brix AI is building your offer…';
      await sleep(1200); if (!alive()) return;
      ai.classList.remove('busy'); st.textContent = 'Ready to publish';
      outs[idx].classList.add('on');
      await sleep(3600); if (!alive()) return;
      for (let k = p.length; k >= 0; k -= 3) { if (!alive()) return; txt.textContent = p.slice(0, Math.max(0, k)); await sleep(14); }
      idx = (idx + 1) % prompts.length;
    }
  }
  let aiOn = false;
  whenVisible(ai, () => { if (!aiOn) { aiOn = true; play(); } }, () => { aiOn = false; token++; }, 0.3);
}

/* sticky install bar */
const stick = $('#stick');
let heroGone = false, endSeen = new Map(), closed = false;
try { closed = sessionStorage.getItem('brixStickClosed') === '1'; } catch (e) {}
function stickUpdate() {
  const endIn = [...endSeen.values()].some(Boolean);
  const on = heroGone && !endIn && !closed;
  stick.classList.toggle('on', on);
  stick.inert = !on;
  stick.setAttribute('aria-hidden', String(!on));
}
new IntersectionObserver(([e]) => { heroGone = !e.isIntersecting && e.boundingClientRect.top < 0; stickUpdate(); }).observe($('#heroCtas'));
const endObs = new IntersectionObserver(es => { es.forEach(e => endSeen.set(e.target, e.isIntersecting)); stickUpdate(); });
[$('#install'), $('.foot')].forEach(el => endObs.observe(el));
$('#stickX').addEventListener('click', () => {
  closed = true;
  try { sessionStorage.setItem('brixStickClosed', '1'); } catch (e) {}
  stickUpdate();
});
}
