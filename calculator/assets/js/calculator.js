/**
 * BRIX AOV calculator: Step 1 AOV, Step 2 sliders, blurred results, demo modal and reveal.
 *
 * Security note: this file never calculates the results. It only works out the
 * Step 1 AOV (revenue ÷ orders), which the visitor sees anyway. The new AOV and
 * extra revenue come from the server, and only after a demo request is saved.
 * While locked, the blurred result values are random placeholder digits.
 */
(() => {
  'use strict';

  const bootEl = document.getElementById('brix-boot');
  if (!bootEl) return;
  const BOOT = JSON.parse(bootEl.textContent || '{}');

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const round2 = (n) => Math.round(n * 100) / 100;
  const clamp = (n, lo, hi) => Math.min(hi, Math.max(lo, n));
  const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

  /* ---------- State ---------- */
  const CALC_KEYS = ['currency', 'total_revenue', 'number_of_orders', 'monthly_visitors', 'conversion_rate', 'current_aov', 'aov_increase_percentage'];
  const state = {
    ...BOOT.inputs,
    currency: 'USD',
    step1Valid: true,
    unlocked: Boolean(BOOT.unlocked),
    lead: BOOT.lead || null,
    results: null,
    csrf: BOOT.csrf,
    shown: { new_aov: 0, extra_monthly: 0, extra_yearly: 0 },
  };
  const SL = BOOT.sliders;

  /* ---------- Formatting ---------- */
  const usd0 = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
  const usd2 = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const money = (n, decimals = 0) => (decimals ? usd2 : usd0).format(n);
  const number = (n, decimals = 0) => new Intl.NumberFormat('en-US', { maximumFractionDigits: decimals }).format(n);
  const pct = (n) => `${Number.isInteger(n) ? n : n.toFixed(1)}%`;

  /* ---------- Elements ---------- */
  const el = {
    revenue: $('#total-revenue'),
    orders: $('#number-of-orders'),
    aovCard: $('[data-aov-card]'),
    aovValue: $('[data-aov-value]'),
    ranges: Object.fromEntries($$('[data-range]').map((r) => [r.dataset.range, r])),
    outs: Object.fromEntries($$('[data-out]').map((o) => [o.dataset.out, o])),
    vault: $('[data-vault]'),
    lock: $('[data-lock]'),
    revealMsg: $('[data-reveal-msg]'),
    revealText: $('[data-reveal-text]'),
    revealNote: $('[data-reveal-note]'),
    modal: $('[data-modal]'),
    form: $('[data-demo-form]'),
    formAlert: $('[data-form-alert]'),
    submit: $('[data-submit]'),
    submitLabel: $('[data-submit-label]'),
    doneTitle: $('[data-done-title]'),
    doneText: $('[data-done-text]'),
    bar: $('[data-unlock-bar]'),
    announce: $('[data-announce]'),
  };
  const valueOf = (key) => $(`[data-result="${key}"] [data-value]`, el.vault);
  const announce = (msg) => { if (el.announce) { el.announce.textContent = ''; setTimeout(() => { el.announce.textContent = msg; }, 50); } };

  /* ------------------------------------------------------------------ */
  /* Step 1: revenue and orders -> current AOV                           */
  /* ------------------------------------------------------------------ */
  const STEP1_RULES = {
    total_revenue: {
      int: false, max: 1e12,
      msg: {
        empty: 'Enter your total revenue.', invalid: 'Use numbers only, like 25000.', negative: "Revenue can't be negative.",
        zero: 'Revenue must be more than 0.', small: 'Revenue must be at least 1.', big: 'That number is too large. Please check it.',
      },
    },
    number_of_orders: {
      int: true, max: 1e8,
      msg: {
        empty: 'Enter your number of orders.', invalid: 'Use whole numbers only, like 500.', negative: "Orders can't be negative.",
        zero: 'Orders must be at least 1.', small: 'Orders must be at least 1.', whole: 'Orders must be a whole number.', big: 'That number is too large. Please check it.',
      },
    },
  };

  function parseStep1(raw, rule) {
    let s = String(raw).trim().replace(/[\s,_\u00A0]/g, '');
    s = s.replace(/^\$/, ''); // allow a pasted "$25,000"
    if (s === '') return { error: 'empty' };
    if (/^-/.test(s)) return { error: /^-\d/.test(s) ? 'negative' : 'invalid' };
    if (!/^\d+(\.\d+)?$/.test(s)) return { error: 'invalid' };
    const n = Number(s);
    if (!Number.isFinite(n)) return { error: 'invalid' };
    if (n === 0) return { error: 'zero' };
    if (rule.int && !Number.isInteger(n)) return { error: 'whole' };
    if (n < 1) return { error: 'small' };
    if (n > rule.max) return { error: 'big' };
    return { value: rule.int ? n : round2(n) };
  }

  function setFieldError(field, message) {
    const wrap = $(`[data-field="${field}"]`);
    const err = $(`[data-error-for="${field}"]`);
    if (!wrap || !err) return;
    const input = $('input', wrap);
    wrap.classList.toggle('has-error', Boolean(message));
    if (input) input.setAttribute('aria-invalid', message ? 'true' : 'false');
    err.textContent = message || '';
    err.hidden = !message;
  }

  /** Read both Step 1 inputs. showEmpty: also report empty fields (on blur). */
  function readStep1({ showEmpty = false } = {}) {
    const fields = { total_revenue: el.revenue, number_of_orders: el.orders };
    let valid = true;
    for (const [key, input] of Object.entries(fields)) {
      const rule = STEP1_RULES[key];
      const r = parseStep1(input.value, rule);
      if (r.error) {
        valid = false;
        setFieldError(key, r.error === 'empty' && !showEmpty && !input.dataset.touched ? '' : rule.msg[r.error]);
      } else {
        setFieldError(key, '');
        state[key] = r.value;
      }
    }
    if (valid) {
      const aov = state.total_revenue / state.number_of_orders;
      if (aov < 1) {
        setFieldError('total_revenue', 'That gives an AOV under $1. Check that both numbers cover the same period.');
        valid = false;
      } else if (aov > 1e6) {
        setFieldError('number_of_orders', 'That gives a very high AOV. Check that both numbers cover the same period.');
        valid = false;
      }
    }
    state.step1Valid = valid;
    return valid;
  }

  function renderAov() {
    el.aovCard.classList.toggle('is-empty', !state.step1Valid);
    const text = state.step1Valid ? money(round2(state.total_revenue / state.number_of_orders), 2) : '–';
    if (el.aovValue.textContent === text) return;
    el.aovValue.textContent = text;
    if (!reduceMotion) { // small "tick" so the change is noticed
      el.aovValue.classList.remove('is-tick');
      void el.aovValue.offsetWidth;
      el.aovValue.classList.add('is-tick');
    }
  }

  /* ------------------------------------------------------------------ */
  /* Step 2: sliders                                                     */
  /* ------------------------------------------------------------------ */
  const V = SL.monthly_visitors;
  const visitorsFromPos = (pos) => {
    const raw = V.min * Math.pow(V.max / V.min, pos / 1000);
    const step = raw < 1000 ? 10 : raw < 10000 ? 100 : raw < 100000 ? 500 : raw < 1000000 ? 1000 : 5000;
    return clamp(Math.round(raw / step) * step, V.min, V.max);
  };
  const posFromVisitors = (v) => Math.round(1000 * Math.log(clamp(v, V.min, V.max) / V.min) / Math.log(V.max / V.min));

  function niceCeil(x) {
    const p = Math.pow(10, Math.floor(Math.log10(x)));
    for (const m of [1, 2, 2.5, 5, 10]) if (m * p >= x) return m * p;
    return 10 * p;
  }

  function setAovScale(aov) {
    const r = el.ranges.current_aov;
    const max = Math.min(1e6, niceCeil(Math.max(SL.current_aov.max, aov * 2)));
    r.max = String(max);
    r.step = max > 5000 ? String(Math.round(max / 1000)) : '1';
  }

  function paintRange(range) {
    const min = Number(range.min), max = Number(range.max), val = Number(range.value);
    range.style.setProperty('--p', `${((val - min) / (max - min || 1)) * 100}%`);
  }

  function renderSliders() {
    const r = el.ranges;
    r.monthly_visitors.value = String(posFromVisitors(state.monthly_visitors));
    r.conversion_rate.value = String(state.conversion_rate);
    r.current_aov.value = String(Math.round(state.current_aov));
    r.aov_increase_percentage.value = String(Math.round(state.aov_increase_percentage));

    el.outs.monthly_visitors.textContent = number(state.monthly_visitors);
    el.outs.conversion_rate.textContent = pct(state.conversion_rate);
    el.outs.current_aov.textContent = money(state.current_aov, 2);
    el.outs.aov_increase_percentage.textContent = `+${pct(state.aov_increase_percentage)}`;

    r.monthly_visitors.setAttribute('aria-valuetext', `${number(state.monthly_visitors)} visitors a month`);
    r.conversion_rate.setAttribute('aria-valuetext', `${state.conversion_rate} percent`);
    r.current_aov.setAttribute('aria-valuetext', money(state.current_aov, 2));
    r.aov_increase_percentage.setAttribute('aria-valuetext', `${state.aov_increase_percentage} percent increase`);
    Object.values(r).forEach(paintRange);
  }

  /* ------------------------------------------------------------------ */
  /* Results                                                              */
  /* ------------------------------------------------------------------ */
  const rnd = (a, b) => Math.floor(a + Math.random() * (b - a + 1));
  function decoy(key) {
    if (key === 'new_aov') return `$${rnd(31, 98)}.${rnd(10, 99)}`;
    if (key === 'extra_monthly') return `+$${rnd(2, 9)},${rnd(100, 999)}`;
    return `+$${rnd(24, 99)},${rnd(100, 999)}`;
  }

  // While locked, the blurred placeholders change as the inputs change (they are never real numbers).
  let lastShuffle = 0;
  function shuffleDecoys() {
    const now = performance.now();
    if (now - lastShuffle < 120) return;
    lastShuffle = now;
    ['new_aov', 'extra_monthly', 'extra_yearly'].forEach((k) => { valueOf(k).textContent = decoy(k); });
  }

  const easeOut = (t) => 1 - Math.pow(1 - t, 3);
  function countTo(node, from, to, format, duration) {
    if (reduceMotion || duration <= 0 || from === to) { node.textContent = format(to); return; }
    const id = String(Math.random());
    node.dataset.animId = id;
    const start = performance.now();
    const tick = (now) => {
      if (node.dataset.animId !== id) return;
      const t = Math.min(1, (now - start) / duration);
      node.textContent = format(from + (to - from) * easeOut(t));
      if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  function renderResults(r, duration) {
    state.results = r;
    const fmt = {
      new_aov: (n) => money(n, 2),
      extra_monthly: (n) => `+${money(Math.round(n), 0)}`,
      extra_yearly: (n) => `+${money(Math.round(n), 0)}`,
    };
    Object.keys(fmt).forEach((k) => {
      countTo(valueOf(k), state.shown[k], r[k], fmt[k], duration);
      state.shown[k] = r[k];
    });
    renderRevealMessage(r);
  }

  /** Personalised message, built with DOM nodes (no HTML strings from user data). */
  function renderRevealMessage(r) {
    const lead = state.lead || {};
    const first = (lead.first_name || '').trim();
    const store = (lead.store_host || '').trim() || 'your store';
    const b = (txt) => { const n = document.createElement('b'); n.textContent = txt; return n; };
    el.revealText.textContent = '';
    el.revealText.append(
      `${first ? `${first}, w` : 'W'}ith a ${pct(r.aov_increase_percentage)} improvement in average order value, ${store} could generate an estimated `,
      b(`${money(r.extra_monthly, 0)} more every month`),
      ' (about ', b(money(r.extra_yearly, 0)), ' a year).'
    );
    el.revealNote.textContent = lead.email
      ? `Demo request received. We'll email ${lead.email} to set a time.`
      : "Demo request received. We'll email you to set a time.";
    el.revealMsg.hidden = false;
  }

  function unlockResults(results, { celebrate }) {
    state.unlocked = true;
    el.vault.classList.remove('is-locked', 'is-loading');
    el.vault.classList.add('is-unlocked');
    $$('.result__lock', el.vault).forEach((n) => n.remove());
    $$('[data-value]', el.vault).forEach((n) => n.removeAttribute('aria-hidden'));
    el.lock.hidden = true;
    state.shown = { new_aov: 0, extra_monthly: 0, extra_yearly: 0 };
    renderResults(results, celebrate ? 1300 : 700);
    if (celebrate) {
      el.vault.classList.add('is-celebrating');
      setTimeout(() => el.vault.classList.remove('is-celebrating'), 2400);
    }
    updateBar();
    announce(`Results unlocked. Additional monthly revenue ${money(results.extra_monthly, 0)}, additional yearly revenue ${money(results.extra_yearly, 0)}, new average order value ${money(results.new_aov, 2)}.`);
  }

  function relockResults() {
    state.unlocked = false;
    state.lead = null;
    el.vault.classList.remove('is-unlocked', 'is-loading');
    el.vault.classList.add('is-locked');
    $$('[data-value]', el.vault).forEach((n) => n.setAttribute('aria-hidden', 'true'));
    el.lock.hidden = false;
    el.revealMsg.hidden = true;
    lastShuffle = 0;
    shuffleDecoys();
    updateBar();
  }

  /* ------------------------------------------------------------------ */
  /* Server calls                                                         */
  /* ------------------------------------------------------------------ */
  function calcPayload() {
    const out = {};
    CALC_KEYS.forEach((k) => { out[k] = state[k]; });
    return out;
  }

  async function postJSON(url, body) {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 15000);
    try {
      const res = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': state.csrf },
        body: JSON.stringify(body),
        signal: ctrl.signal,
      });
      let data = {};
      try { data = await res.json(); } catch (e) { data = {}; }
      return { status: res.status, ok: res.ok, data };
    } finally {
      clearTimeout(timer);
    }
  }

  /** POST with one automatic retry when the CSRF token expired (the server sends a fresh one). */
  async function postWithRetry(url, body) {
    let res = await postJSON(url, body);
    // Matched on the reply's code too: Apache turns PHP's 419 status into a 500.
    if ((res.status === 419 || (res.data && res.data.code === 'csrf')) && res.data && res.data.csrf) {
      state.csrf = res.data.csrf;
      res = await postJSON(url, body);
    }
    return res;
  }

  let revealTimer = 0;
  let revealSeq = 0;
  function scheduleReveal() {
    clearTimeout(revealTimer);
    if (state.step1Valid) revealTimer = setTimeout(fetchReveal, 300);
  }

  async function fetchReveal() {
    const seq = ++revealSeq;
    try {
      const res = await postWithRetry(BOOT.endpoints.reveal, calcPayload());
      if (seq !== revealSeq) return; // a newer request is on its way
      if (res.ok && res.data.ok && res.data.results) {
        if (res.data.lead) state.lead = res.data.lead;
        if (el.vault.classList.contains('is-loading')) unlockResults(res.data.results, { celebrate: false });
        else renderResults(res.data.results, 500);
      } else if (res.status === 403) {
        relockResults();
      }
    } catch (e) { /* network hiccup: the next slider move retries */ }
  }

  /* ------------------------------------------------------------------ */
  /* Input changes                                                        */
  /* ------------------------------------------------------------------ */
  function onInputsChanged() {
    renderSliders();
    if (state.unlocked) scheduleReveal();
    else shuffleDecoys();
  }

  function onStep1Input() {
    if (readStep1()) {
      // Push the Step 1 AOV into the Step 2 slider.
      state.current_aov = clamp(round2(state.total_revenue / state.number_of_orders), 1, 1e6);
      setAovScale(state.current_aov);
    }
    renderAov();
    onInputsChanged();
  }

  [el.revenue, el.orders].forEach((input) => {
    input.addEventListener('input', onStep1Input);
    input.addEventListener('blur', () => {
      input.dataset.touched = '1';
      readStep1({ showEmpty: true });
      renderAov();
      const key = input === el.revenue ? 'total_revenue' : 'number_of_orders';
      const r = parseStep1(input.value, STEP1_RULES[key]);
      if (!r.error) input.value = number(r.value, key === 'total_revenue' ? 2 : 0);
    });
  });

  Object.entries(el.ranges).forEach(([key, range]) => {
    range.addEventListener('input', () => {
      const v = Number(range.value);
      if (key === 'monthly_visitors') state.monthly_visitors = visitorsFromPos(v);
      else if (key === 'conversion_rate') state.conversion_rate = round2(v);
      else if (key === 'current_aov') state.current_aov = v;
      else state.aov_increase_percentage = v;
      onInputsChanged();
    });
  });

  /* ------------------------------------------------------------------ */
  /* Demo modal                                                           */
  /* ------------------------------------------------------------------ */
  const modal = el.modal;
  const supportsDialog = typeof modal.showModal === 'function';
  let lastFocus = null;
  let submitting = false;

  function showView(name) {
    $$('[data-view]', modal).forEach((v) => { v.hidden = v.dataset.view !== name; });
    modal.setAttribute('aria-labelledby', name === 'done' ? 'demo-done-title' : 'demo-title');
  }

  function renderDoneView() {
    const lead = state.lead || {};
    el.doneTitle.textContent = lead.first_name ? `You're booked in, ${lead.first_name}` : "You're booked in";
    el.doneText.textContent = lead.email
      ? `We'll email ${lead.email} to set a time for your demo. Your results are unlocked on this page.`
      : "We'll email you to set a time for your demo. Your results are unlocked on this page.";
  }

  function openModal(trigger) {
    if (modal.open) return;
    lastFocus = trigger || document.activeElement;
    if (state.unlocked) { renderDoneView(); showView('done'); } else { showView('form'); }
    if (supportsDialog) modal.showModal(); else modal.setAttribute('open', '');
    document.documentElement.classList.add('is-modal-open');
    updateBar();
    requestAnimationFrame(() => {
      const target = state.unlocked ? el.doneTitle : el.form.elements.full_name;
      if (target) target.focus({ preventScroll: true });
    });
  }

  function closeModal() {
    if (!modal.open) return Promise.resolve();
    return new Promise((resolve) => {
      let done = false;
      const finish = () => {
        if (done) return;
        done = true;
        modal.classList.remove('is-closing');
        if (supportsDialog) modal.close(); else modal.removeAttribute('open');
        document.documentElement.classList.remove('is-modal-open');
        if (lastFocus && document.contains(lastFocus) && typeof lastFocus.focus === 'function') lastFocus.focus({ preventScroll: true });
        updateBar();
        resolve();
      };
      if (reduceMotion) { finish(); return; }
      modal.classList.add('is-closing');
      modal.addEventListener('animationend', finish, { once: true });
      setTimeout(finish, 260);
    });
  }

  function scrollToResults() {
    const rect = el.vault.getBoundingClientRect();
    if (rect.top < 60 || rect.bottom > window.innerHeight) {
      el.vault.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: rect.height > window.innerHeight ? 'start' : 'center' });
    }
  }

  document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-open-demo]');
    if (opener) { e.preventDefault(); openModal(opener); return; }
    if (e.target.closest('[data-close-modal]')) { closeModal(); return; }
    if (e.target.closest('[data-view-results]')) closeModal().then(scrollToResults);
  });
  modal.addEventListener('cancel', (e) => { e.preventDefault(); closeModal(); }); // Esc
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); }); // backdrop
  if (!supportsDialog) {
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.open) closeModal(); });
  }

  /* ---------- Form validation (the server checks everything again) ---------- */
  function validWebsite(v) {
    let s = v.trim();
    if (!s || /\s/.test(s) || s.length > 255) return false;
    if (!/^[a-z][a-z0-9+.-]*:\/\//i.test(s)) s = `https://${s}`;
    let url;
    try { url = new URL(s); } catch (e) { return false; }
    if (!/^https?:$/.test(url.protocol) || url.username || url.password) return false;
    const host = url.hostname.toLowerCase().replace(/\.$/, '');
    return /^(?=.{4,253}$)([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/.test(host);
  }

  const VALIDATORS = {
    full_name(v) {
      const s = v.trim().replace(/\s+/g, ' ');
      if (!s) return 'Enter your name.';
      if (s.length < 2 || s.length > 120) return 'Your name should be between 2 and 120 characters.';
      if (!/^[\p{L}\p{M}][\p{L}\p{M} .'’-]*$/u.test(s)) return 'Use letters only in your name.';
      return '';
    },
    email(v) {
      const s = v.trim();
      if (!s) return 'Enter your email.';
      if (s.length > 190 || !/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(s)) return 'Enter a valid email address, like you@yourstore.com.';
      return '';
    },
    phone(v) {
      const s = v.trim();
      if (!s) return BOOT.phoneRequired ? 'Enter your phone number.' : '';
      const digits = s.replace(/\D/g, '');
      if (!/^\+?[0-9\s().-]{7,24}$/.test(s) || digits.length < 7 || digits.length > 15) return 'Enter a valid phone number, with country code.';
      return '';
    },
    store_url(v) {
      if (!v.trim()) return 'Enter your website URL.';
      return validWebsite(v) ? '' : 'Enter a valid website URL, like yourstore.com.';
    },
  };
  const FORM_FIELDS = Object.keys(VALIDATORS);

  function showAlert(message) {
    el.formAlert.textContent = message || '';
    el.formAlert.hidden = !message;
  }

  function validateField(name) {
    const msg = VALIDATORS[name](el.form.elements[name].value || '');
    setFieldError(name, msg);
    return msg;
  }

  FORM_FIELDS.forEach((name) => {
    const input = el.form.elements[name];
    input.addEventListener('blur', () => { if (input.value.trim() || input.dataset.touched) { input.dataset.touched = '1'; validateField(name); } });
    input.addEventListener('input', () => { if (input.dataset.touched || input.getAttribute('aria-invalid') === 'true') validateField(name); });
  });

  function setSubmitting(on) {
    submitting = on;
    el.submit.classList.toggle('is-loading', on);
    el.submit.setAttribute('aria-disabled', String(on));
    el.submitLabel.textContent = on ? 'Booking your demo…' : 'Book My Demo & Reveal Results';
  }

  // UTM tags and the referrer from when the visitor landed.
  const params = new URLSearchParams(window.location.search);
  const attribution = {};
  ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach((k) => {
    const v = params.get(k);
    if (v) attribution[k] = v.slice(0, 100);
  });
  try {
    if (document.referrer && new URL(document.referrer).host !== window.location.host) attribution.referrer = document.referrer.slice(0, 255);
  } catch (e) { /* ignore */ }

  el.form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (submitting || state.unlocked) return; // duplicate submission guard

    showAlert('');
    FORM_FIELDS.forEach((name) => { el.form.elements[name].dataset.touched = '1'; });
    const errors = FORM_FIELDS.map((name) => [name, validateField(name)]).filter(([, msg]) => msg);
    if (errors.length) {
      el.form.elements[errors[0][0]].focus();
      return;
    }
    if (!readStep1({ showEmpty: true })) {
      renderAov();
      showAlert('Please fix the numbers in step 1 first.');
      return;
    }

    const f = el.form.elements;
    const payload = {
      full_name: f.full_name.value.trim(),
      email: f.email.value.trim(),
      phone: f.phone.value.trim(),
      store_url: f.store_url.value.trim(),
      website: f.website.value, // spam trap
      ...calcPayload(),
      ...attribution,
    };

    setSubmitting(true);
    let res;
    try {
      res = await postWithRetry(BOOT.endpoints.submit, payload);
    } catch (err) {
      setSubmitting(false);
      showAlert(err && err.name === 'AbortError'
        ? 'The server took too long to answer. Please try again.'
        : "We couldn't reach the server. Check your connection and try again.");
      return;
    }

    const data = res.data || {};
    if (!(res.ok && data.ok && data.results)) {
      setSubmitting(false);
      if (data.errors) {
        Object.entries(data.errors).forEach(([field, msg]) => { if (FORM_FIELDS.includes(field)) setFieldError(field, msg); });
        const firstField = FORM_FIELDS.find((n) => data.errors[n]);
        if (firstField) el.form.elements[firstField].focus();
      }
      showAlert(data.message || 'Something went wrong. Please try again.');
      return; // results stay locked
    }

    // Saved: unlock.
    state.unlocked = true;
    state.lead = data.lead || null;
    // Lead count for GA4, through Tag Manager. No personal details are sent.
    (window.dataLayer = window.dataLayer || []).push({ event: 'brix_demo_request', form: 'calculator-demo' });
    el.submit.classList.remove('is-loading');
    el.submitLabel.textContent = 'Results unlocked';
    await sleep(reduceMotion ? 0 : 500);
    await closeModal();
    showView('done');
    submitting = false;
    scrollToResults();
    await sleep(reduceMotion ? 0 : 350);
    unlockResults(data.results, { celebrate: true });
  });

  /* ------------------------------------------------------------------ */
  /* Sticky unlock bar (phones and tablets)                              */
  /* ------------------------------------------------------------------ */
  const barQuery = window.matchMedia('(max-width: 959px)');
  let calcInView = false;
  let unlockInView = false;
  function updateBar() {
    if (!el.bar) return;
    // Shown while the visitor works on Steps 1-2, hidden once the card's own Unlock button is on screen.
    const show = barQuery.matches && !state.unlocked && calcInView && !unlockInView && !modal.open;
    el.bar.classList.toggle('is-visible', show);
    el.bar.setAttribute('aria-hidden', String(!show));
    const btn = $('button', el.bar);
    if (btn) btn.tabIndex = show ? 0 : -1;
  }
  if ('IntersectionObserver' in window && el.bar) {
    new IntersectionObserver(([entry]) => { calcInView = entry.isIntersecting; updateBar(); }, { rootMargin: '-30% 0px -30% 0px' })
      .observe($('.calc__inputs'));
    new IntersectionObserver(([entry]) => { unlockInView = entry.isIntersecting; updateBar(); }, { threshold: 0.5 })
      .observe($('button', el.lock));
    barQuery.addEventListener('change', updateBar);
  }

  /* ------------------------------------------------------------------ */
  /* Page                                                                 */
  /* ------------------------------------------------------------------ */
  // "Calculate" buttons: if the calculator is already on screen, just put the cursor in the
  // first field; otherwise scroll to it, then focus (mouse users only, to avoid popping a keyboard).
  $$('[data-start-calculator]').forEach((btn) => btn.addEventListener('click', (event) => {
    const r = el.revenue.getBoundingClientRect();
    if (r.top > 72 && r.bottom < window.innerHeight) {
      event.preventDefault();
      el.revenue.focus();
      return;
    }
    if (window.matchMedia('(pointer: fine)').matches) setTimeout(() => el.revenue.focus({ preventScroll: true }), reduceMotion ? 0 : 600);
  }));

  // Light entrance: sections below the fold fade up as they scroll into view.
  // Anything already on screen is left alone, so nothing blinks on load.
  if (!reduceMotion && 'IntersectionObserver' in window) {
    const reveal = new IntersectionObserver((entries) => entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-in');
      reveal.unobserve(entry.target);
    }), { rootMargin: '0px 0px -8% 0px' });
    const groups = [['.split__head'], ['.feature-list > li', true], ['.learn'], ['.faq-col'], ['.final-cta__inner']];
    groups.forEach(([selector, stagger]) => $$(selector).forEach((node, i) => {
      if (node.getBoundingClientRect().top < window.innerHeight) return;
      node.setAttribute('data-anim', '');
      if (stagger && i) node.style.setProperty('--d', `${Math.min(i, 5) * 70}ms`);
      reveal.observe(node);
    }));
    document.documentElement.classList.add('js-anim');
  }

  /* ---------- Start ---------- */
  readStep1();
  setAovScale(state.current_aov);
  renderAov();
  renderSliders();
  if (state.unlocked) {
    renderDoneView();
    fetchReveal();
  }
})();
