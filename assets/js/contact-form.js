/* ==========================================================================
   UNILOOM · contact-form.js  (loaded with defer on pages with the form)
   Checks fields as you go and sends the form in the background.
   Without JavaScript the form still posts normally.
   ========================================================================== */
(function () {
  'use strict';
  var form = document.getElementById('cf');
  if (!form || !window.fetch || !window.FormData) return;

  var status = document.getElementById('cf-status');
  var thanks = document.getElementById('cf-ok');
  var btn = form.querySelector('button.send');
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  var fields = [
    ['cf-name', 'Please enter your name.', function (v) { return v.trim().length > 0; }],
    ['cf-email', 'Please enter a valid email address.', function (v) { return emailRe.test(v.trim()); }],
    ['cf-msg', 'Please enter a message.', function (v) { return v.trim().length > 0; }]
  ];
  var serverKey = { name: 'cf-name', email: 'cf-email', message: 'cf-msg' };

  function showError(id, msg) {
    var input = document.getElementById(id), err = document.getElementById(id + '-e');
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (err) err.textContent = msg || '';
  }
  function check(f) {
    var good = f[2](document.getElementById(f[0]).value);
    showError(f[0], good ? '' : f[1]);
    return good;
  }
  fields.forEach(function (f) {
    var input = document.getElementById(f[0]);
    input.addEventListener('input', function () { if (input.getAttribute('aria-invalid') === 'true') check(f); });
    input.addEventListener('blur', function () { if (input.value) check(f); });
  });
  function say(msg, bad) {
    status.textContent = msg;
    status.classList.toggle('bad', !!bad);
  }

  var retried = false;
  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    say('');
    var first = null;
    fields.forEach(function (f) { if (!check(f) && !first) first = f[0]; });
    if (first) { document.getElementById(first).focus(); return; }

    btn.disabled = true;
    say('Sending...');
    var ctl = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (ctl) ctl.abort(); }, 15000);

    fetch(form.action, {
      method: 'POST',
      headers: { 'Accept': 'application/json' },
      body: new FormData(form),
      credentials: 'same-origin',
      signal: ctl ? ctl.signal : undefined
    }).then(function (r) {
      return r.json().catch(function () { return { ok: false }; });
    }).then(function (d) {
      clearTimeout(timer);
      if (d && d.ok) {
        form.hidden = true;
        thanks.hidden = false;
        thanks.focus();
        return;
      }
      if (d && d.token && !retried) {
        // The page was open a long time: take the fresh token and send again once.
        retried = true;
        form.elements.token.value = d.token;
        btn.disabled = false;
        form.requestSubmit ? form.requestSubmit() : form.dispatchEvent(new Event('submit', { cancelable: true }));
        return;
      }
      if (d && d.fields) {
        Object.keys(d.fields).forEach(function (k) { if (serverKey[k]) showError(serverKey[k], d.fields[k]); });
      }
      say((d && d.message) || 'Sorry, your message could not be sent. Please try again in a moment.', true);
      btn.disabled = false;
    }).catch(function () {
      clearTimeout(timer);
      say('Sorry, your message could not be sent. Please try again in a moment.', true);
      btn.disabled = false;
    });
  });
})();
