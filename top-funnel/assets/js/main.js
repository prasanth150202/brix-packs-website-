/* Shopify bundles tutorial (/top-funnel): pack picker, lesson animations, video player and the checklist form. */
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

  /* Hero: the example product page. Picking a pack updates the price on the button. */
  const price = $('#heroPrice');
  const add = $('#heroAdd');
  $$('input[name="hero-tier"]').forEach((r) => r.addEventListener('change', () => { price.textContent = r.dataset.price; }));
  if (add) {
    let timer = 0;
    add.addEventListener('click', () => {
      const tier = $('input[name="hero-tier"]:checked');
      add.querySelector('.ok').textContent = 'Added to cart · ' + (tier ? tier.closest('.tier').querySelector('b').textContent : '');
      add.classList.add('added');
      clearTimeout(timer);
      timer = setTimeout(() => add.classList.remove('added'), 1800);
    });
  }

  /* Lesson animations: each one loops through its steps while it is on screen.
     data-seq holds how long each step lasts (ms). Step k also sets classes s1..sk, so CSS can
     style "from step k on". With reduced motion, the last step is shown and nothing moves. */
  const setStep = (d, k) => {
    d.dataset.step = String(k);
    for (let i = 1; i <= 6; i++) d.classList.toggle('s' + i, i <= k);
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
        if (k === 0) {
          // Back to the start without playing the steps in reverse.
          d.classList.add('rs');
          setStep(d, 0);
          requestAnimationFrame(() => requestAnimationFrame(() => d.classList.remove('rs')));
        } else {
          setStep(d, k);
        }
        next();
      }, seq[k]);
    };
    new IntersectionObserver(([e]) => {
      if (e.isIntersecting && !running) {
        running = true;
        k = 0;
        d.classList.add('rs');
        setStep(d, 0);
        requestAnimationFrame(() => requestAnimationFrame(() => d.classList.remove('rs')));
        next();
      } else if (!e.isIntersecting && running) {
        running = false;
        clearTimeout(timer);
      }
    }, { threshold: 0.35 }).observe(d);
  });

  /* Video tutorials (shown once config.php has YouTube ids): the player loads only when asked. */
  const player = $('#player');
  if (player) {
    const play = (id) => {
      player.innerHTML = '';
      const f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
      f.title = 'BRIX video tutorial';
      f.allow = 'autoplay; encrypted-media; picture-in-picture';
      f.allowFullscreen = true;
      player.appendChild(f);
    };
    const poster = $('.poster', player);
    if (poster) poster.addEventListener('click', () => play(player.dataset.video));
    $$('.vbtn').forEach((b) => b.addEventListener('click', () => {
      $$('.vbtn').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      player.dataset.video = b.dataset.video;
      play(b.dataset.video);
    }));
  }

  /* "Send me the checklist": checked here first, then saved by api/checklist.php. Without the
     script, the form posts normally and the page comes back with the result. */
  const form = $('#guideForm');
  if (form) {
    const email = $('#gEmail');
    const err = $('#gErr');
    const btn = $('#gSend');
    const label = btn.innerHTML;
    let busy = false;
    const fail = (msg) => {
      err.textContent = msg;
      email.setAttribute('aria-invalid', 'true');
      email.focus();
    };
    email.addEventListener('input', () => { err.textContent = ''; email.removeAttribute('aria-invalid'); });
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      if (busy) return;
      const value = email.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) { fail('Please enter a valid email, like you@yourstore.com.'); return; }
      busy = true;
      err.textContent = '';
      form.setAttribute('aria-busy', 'true');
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
          (window.dataLayer = window.dataLayer || []).push({ event: 'brix_checklist_request', form: 'top-funnel-checklist' });
          $('#gDone').textContent = form.dataset.done.replace('%s', value);
          $('.guide-fields', form).hidden = true;
          $('.guide-done', form).hidden = false;
        } else {
          fail(data.message || form.dataset.error);
        }
      } catch (e) {
        fail(form.dataset.error);
      } finally {
        clearTimeout(stop);
        busy = false;
        form.removeAttribute('aria-busy');
        btn.disabled = false;
        btn.innerHTML = label;
      }
    });
  }
})();
