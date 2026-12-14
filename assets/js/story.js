/* ==========================================================================
   UNILOOM · story.js  (The Story page only, loaded with defer)
   Marks the current chapter in the chapter bar and fills the progress wheel.
   ========================================================================== */
(function () {
  'use strict';
  var chaps = Array.prototype.slice.call(document.querySelectorAll('.chap'));
  var chips = Array.prototype.slice.call(document.querySelectorAll('.chip'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.wheel .dt'));
  var arc = document.getElementById('st-arc');
  var bar = document.querySelector('.chapters');
  var row = document.querySelector('.chips');
  if (!chaps.length || !bar) return;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var C = 100.53, cur = -1, ticking = false;

  function frame() {
    ticking = false;
    var vh = window.innerHeight, y = window.scrollY;
    var max = document.documentElement.scrollHeight - vh;
    var line = bar.getBoundingClientRect().bottom + vh * 0.25;
    var act = -1;
    chaps.forEach(function (c, i) { if (c.getBoundingClientRect().top <= line) act = i; });
    if (max - y < 4) act = chaps.length - 1;
    if (act === cur) return;
    cur = act;
    chips.forEach(function (m, i) {
      if (i === act) m.setAttribute('aria-current', 'step'); else m.removeAttribute('aria-current');
    });
    dots.forEach(function (d, i) { d.classList.toggle('on', i === act); d.classList.toggle('done', i < act); });
    if (arc) arc.style.strokeDashoffset = C * (1 - (act + 1) / chaps.length);
    var m = chips[act];
    if (m && row.scrollWidth > row.clientWidth) {
      row.scrollTo({ left: m.parentNode.offsetLeft - row.clientWidth / 2 + m.offsetWidth / 2, behavior: reduce ? 'auto' : 'smooth' });
    }
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }, { passive: true });
  window.addEventListener('resize', frame);
  frame();

  // Move keyboard focus to the chapter heading after jumping to it.
  chips.forEach(function (m) {
    m.addEventListener('click', function () {
      var target = document.getElementById(m.getAttribute('href').slice(1));
      if (!target) return;
      var h = target.querySelector('h2');
      setTimeout(function () { if (h) h.focus({ preventScroll: true }); }, reduce ? 0 : 700);
    });
  });
})();
