/* Feature pages (/bundle, /packs, /fbt, /upsell): animations, the free setup plan and the expert form. */
(() => {
  'use strict';
  document.documentElement.classList.add('js');
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => [...root.querySelectorAll(s)];
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canWatch = 'IntersectionObserver' in window;

  /* Sections fade up as they scroll into view. */
  const rv = $$('.rv');
  if (canWatch && !reduce) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    rv.forEach((el) => io.observe(el));
  } else {
    rv.forEach((el) => el.classList.add('in'));
  }

  /* Animations: each one loops through its steps while it is on screen.
     data-seq holds how long each step lasts (ms). Step k also sets classes s1..sk, so CSS can
     style "from step k on". With reduced motion, the last step is shown and nothing moves. */
  const setStep = (d, k) => {
    d.dataset.step = String(k);
    for (let i = 1; i <= 6; i++) d.classList.toggle('s' + i, i <= k);
  };
  const restart = (d) => {
    // Back to the start without playing the steps in reverse.
    d.classList.add('rs');
    setStep(d, 0);
    requestAnimationFrame(() => requestAnimationFrame(() => d.classList.remove('rs')));
  };
  $$('.demo[data-seq]').forEach((d) => {
    const seq = d.dataset.seq.split(',').map(Number);
    if (reduce || !canWatch) { setStep(d, seq.length - 1); return; }
    let k = 0;
    let timer = 0;
    let running = false;
    const next = () => {
      timer = setTimeout(() => {
        k = (k + 1) % seq.length;
        if (k === 0) restart(d); else setStep(d, k);
        next();
      }, seq[k]);
    };
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !running) {
        running = true;
        k = 0;
        restart(d);
        next();
      } else if (!e.isIntersecting && running) {
        running = false;
        clearTimeout(timer);
      }
    }, { threshold: 0.35 }).observe(d);
  });

  /* Free setup plan: the top 3 offers update as answers are picked. The same rules as plan_top() in
     includes/bootstrap.php, which works it out again when the expert form is sent. */
  const planForm = $('#planForm');
  const dataEl = $('#planData');
  let unlockPlan = () => {}; // Set below; the expert form calls it once it is sent.
  if (planForm && dataEl) {
    const data = JSON.parse(dataEl.textContent);
    const keys = Object.keys(data.catalog);
    const list = $('.picks');
    const empty = $('.res-empty');
    const talk = $('#planTalk');
    const res = $('#planResult');
    const lock = $('#planLock');
    // The top 3 offers show blurred until the "Talk to a BRIX expert" form is sent.
    let unlocked = !!data.unlocked;
    const applyLock = () => {
      const locked = !list.hidden && !unlocked;
      res.classList.toggle('locked', locked);
      list.inert = locked;
      if (locked) list.setAttribute('aria-hidden', 'true'); else list.removeAttribute('aria-hidden');
      lock.hidden = !locked;
      talk.hidden = !locked;
      const see = $('#xSeePlan');
      if (see) see.hidden = list.hidden;
    };
    unlockPlan = () => { unlocked = true; applyLock(); };
    const answers = () => ({
      types: $$('input[name="types[]"]:checked', planForm).map((i) => i.value),
      buy: ($('input[name="buy"]:checked', planForm) || {}).value || '',
      goal: ($('input[name="goal"]:checked', planForm) || {}).value || '',
    });
    const top = (a) => {
      const score = Object.fromEntries(keys.map((k) => [k, 0]));
      const add = (points) => Object.entries(points || {}).forEach(([k, v]) => { if (k in score) score[k] += v; });
      a.types.forEach((t) => add(data.scores.types[t]));
      add(data.scores.buy[a.buy]);
      add(data.scores.goal[a.goal]);
      const sorted = [...keys].sort((x, y) => (score[y] - score[x]) || (keys.indexOf(x) - keys.indexOf(y)));
      const picked = [];
      const perPage = {};
      for (const k of sorted) {
        const page = data.catalog[k][2];
        if ((perPage[page] || 0) >= 2) continue;
        perPage[page] = (perPage[page] || 0) + 1;
        picked.push(k);
        if (picked.length === 3) break;
      }
      return picked;
    };
    const el = (tag, cls, text) => {
      const n = document.createElement(tag);
      if (cls) n.className = cls;
      if (text != null) n.textContent = text;
      return n;
    };
    const arrow = () => {
      const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('class', 'i');
      svg.setAttribute('aria-hidden', 'true');
      const use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
      use.setAttribute('href', '#i-arrow');
      svg.appendChild(use);
      return svg;
    };
    let last = '';
    const render = () => {
      const a = answers();
      // The expert form sends the answers too, so the expert sees the plan.
      $('#xTypes').value = a.types.join(',');
      $('#xBuy').value = a.buy;
      $('#xGoal').value = a.goal;
      const done = a.types.length && a.buy && a.goal;
      $('#xPlan').hidden = !done;
      empty.hidden = !!done;
      list.hidden = !done;
      applyLock();
      if (!done) { last = ''; return; }
      const picks = top(a);
      if (picks.join() === last) return;
      last = picks.join();
      list.replaceChildren(...picks.map((k, i) => {
        const [name, text, page] = data.catalog[k];
        const li = el('li', 'pick');
        const body = el('div');
        const link = el('a', '', page === data.current ? data.here : data.see);
        link.href = data.pages[page];
        link.appendChild(arrow());
        body.append(el('b', '', name), el('p', '', text), link);
        li.append(el('span', 'n', String(i + 1)), body);
        return li;
      }));
      list.classList.remove('fresh');
      void list.offsetWidth; // Restart the entrance animation.
      list.classList.add('fresh');
    };
    planForm.addEventListener('change', render);
    planForm.addEventListener('submit', (ev) => { ev.preventDefault(); render(); });
    render();
    if (talk) talk.addEventListener('click', () => setTimeout(() => $('#xName')?.focus({ preventScroll: true }), 500));
  }

  /* "Talk to a BRIX expert": checked here first, then saved by api/expert.php. Without the
     script, the form posts normally and the page comes back with the result. */
  const form = $('#talkForm');
  if (form) {
    const messages = JSON.parse(form.dataset.errors);
    const fields = { name: $('#xName'), phone: $('#xPhone'), email: $('#xEmail'), site: $('#xSite') };
    const err = $('#xErr');
    const btn = $('#xSend');
    const label = btn.innerHTML;
    let busy = false;
    const checks = {
      name: (v) => v.length > 0,
      phone: (v) => /^[+()\d\s.\-]{6,30}$/.test(v) && v.replace(/\D/g, '').length >= 6,
      email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v),
      site: (v) => v === '' || /^(https?:\/\/)?[^\s/.]+(\.[^\s/.]+)+(\/\S*)?$/i.test(v),
    };
    const mark = (name, msg) => {
      const input = fields[name];
      $('#' + input.id + 'Err').textContent = msg || '';
      if (msg) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
    };
    Object.entries(fields).forEach(([name, input]) => input.addEventListener('input', () => { mark(name, ''); err.textContent = ''; }));
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      if (busy) return;
      let first = null;
      Object.entries(fields).forEach(([name, input]) => {
        const ok = checks[name](input.value.trim());
        mark(name, ok ? '' : messages[name]);
        if (!ok && !first) first = input;
      });
      if (first) { first.focus(); return; }
      busy = true;
      err.textContent = '';
      form.setAttribute('aria-busy', 'true');
      Object.values(fields).forEach((i) => { i.readOnly = true; });
      btn.disabled = true;
      btn.innerHTML = '<span class="spin" aria-hidden="true"></span>' + form.dataset.sending;
      const ctrl = new AbortController();
      const stop = setTimeout(() => ctrl.abort(), 25000);
      try {
        const res = await fetch(form.action, {
          method: 'POST', body: new FormData(form), credentials: 'same-origin',
          headers: { Accept: 'application/json' }, signal: ctrl.signal,
        });
        const data = await res.json().catch(() => ({}));
        if (data.ok) {
          // Lead count for GA4, through Tag Manager. No personal details are sent.
          (window.dataLayer = window.dataLayer || []).push({ event: 'brix_demo_request', form: 'offers-expert' });
          $('#xDone').textContent = form.dataset.done.replace('%s', fields.email.value.trim());
          $('.x-fields', form).hidden = true;
          $('.x-done', form).hidden = false;
          unlockPlan();
        } else if (fields[data.code]) {
          mark(data.code, data.message);
          fields[data.code].focus();
        } else {
          err.textContent = data.message || form.dataset.error;
        }
      } catch (e) {
        err.textContent = form.dataset.error;
      } finally {
        clearTimeout(stop);
        busy = false;
        form.removeAttribute('aria-busy');
        Object.values(fields).forEach((i) => { i.readOnly = false; });
        btn.disabled = false;
        btn.innerHTML = label;
      }
    });
  }
})();
