/* Lead form (/lead-form): checked here first, then saved by api/submit.php.
   Without this script the form posts normally and the page comes back with the result. */
(() => {
  const form = document.getElementById('leadForm');
  if (!form) return;
  const $ = (sel) => form.querySelector(sel);
  const messages = JSON.parse(form.dataset.errors);
  const fields = { name: $('#lfName'), phone: $('#lfPhone'), email: $('#lfEmail'), site: $('#lfSite') };
  const err = $('#lfErr');
  const btn = $('#lfSend');
  const label = btn.textContent;
  let busy = false;

  // The same checks as lead_problem() in includes/bootstrap.php.
  const checks = {
    name: (v) => v.length > 0 && v.length <= 100,
    phone: (v) => /^[+()\d\s.\-]{6,30}$/.test(v) && v.replace(/\D/g, '').length >= 6,
    email: (v) => v.length <= 150 && /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(v),
    site: (v) => v.length <= 200 && /^(https?:\/\/)?[^\s/.]+(\.[^\s/.]+)+(\/\S*)?$/i.test(v),
  };
  const mark = (name, msg) => {
    const input = fields[name];
    $('#' + input.id + 'Err').textContent = msg || '';
    if (msg) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
  };
  const setBusy = (on) => {
    busy = on;
    if (on) form.setAttribute('aria-busy', 'true'); else form.removeAttribute('aria-busy');
    Object.values(fields).forEach((i) => { i.readOnly = on; });
    btn.disabled = on;
    if (on) {
      btn.textContent = '';
      const spin = document.createElement('span');
      spin.className = 'spin';
      spin.setAttribute('aria-hidden', 'true');
      btn.append(spin, form.dataset.sending);
    } else {
      btn.textContent = label;
    }
  };

  Object.entries(fields).forEach(([name, input]) => input.addEventListener('input', () => { mark(name, ''); err.textContent = ''; }));

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    if (busy) return;
    let first = null;
    Object.entries(fields).forEach(([name, input]) => {
      const ok = checks[name](input.value.trim().replace(/\s+/g, ' '));
      mark(name, ok ? '' : messages[name]);
      if (!ok && !first) first = input;
    });
    if (first) { first.focus(); return; }

    err.textContent = '';
    setBusy(true);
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
        (window.dataLayer = window.dataLayer || []).push({ event: 'brix_demo_request', form: 'lead-form' });
        $('.fields').hidden = true;
        $('.done').hidden = false;
        $('.done h2').focus();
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
      setBusy(false);
    }
  });
})();
