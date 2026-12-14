/* ==========================================================================
   UNILOOM · weave-compare.js
   Weaves the second photograph over the first, one weft row at a time,
   following the scroll. The slider and the two names do the same by hand.
   ========================================================================== */
(function () {
  'use strict';
  var track = document.querySelector('.wv-track');
  if (!track) return;

  var stick = track.querySelector('.wv-stick');
  var stage = track.querySelector('.wv-stage');
  var after = track.querySelector('.wv-after');
  var shuttle = track.querySelector('.wv-shuttle');
  var range = track.querySelector('.wv-range');
  var names = Array.prototype.slice.call(track.querySelectorAll('.wv-name'));
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ROWS = 12, progress = 0, waiting = false;

  /* p: 0 = traditional loom, 1 = UNILOOM */
  function weave(p) {
    progress = p;
    var w = stage.clientWidth, h = stage.clientHeight, rh = h / ROWS, path = '', active = -1, edge = 0;
    for (var i = 0; i < ROWS; i++) {
      // several rows are in flight at once, so the two pictures interlace
      var f = Math.min(1, Math.max(0, (p * (ROWS + 3) - i) / 4));
      if (f <= 0) continue;
      var len = f * w, x = i % 2 ? w - len : 0;
      path += 'M' + x.toFixed(1) + ' ' + (i * rh).toFixed(1) + 'h' + len.toFixed(1) + 'v' + (rh + 0.6).toFixed(1) + 'h' + (-len).toFixed(1) + 'Z';
      if (f < 1) { active = i; edge = i % 2 ? x : len; }
    }
    after.style.clipPath = 'path("' + (path || 'M0 0Z') + '")';
    shuttle.style.display = active < 0 ? 'none' : 'block';
    if (active >= 0) shuttle.style.transform = 'translate(' + edge + 'px,' + ((active + 0.5) * rh) + 'px)';
    range.value = Math.round(p * 100);
    names[0].classList.toggle('on', p < 0.5);
    names[1].classList.toggle('on', p >= 0.5);
  }

  /* How far the sticky photograph has travelled through its track. The first
     and last tenth are rests, so each photograph is seen whole. */
  function span() { return track.offsetHeight - stick.offsetHeight; }
  function fromScroll() {
    waiting = false;
    if (still || span() <= 0) return;
    var top = parseFloat(getComputedStyle(stick).top) || 0;
    var t = (top - track.getBoundingClientRect().top) / span();
    weave(Math.min(1, Math.max(0, (t - 0.1) / 0.8)));
  }
  function scrollFor(p) {
    var top = parseFloat(getComputedStyle(stick).top) || 0;
    return window.scrollY + track.getBoundingClientRect().top - top + (0.1 + 0.8 * p) * span();
  }
  function go(p, smooth) {
    if (still || span() <= 0) { weave(p); return; }
    window.scrollTo({ top: scrollFor(p), behavior: smooth ? 'smooth' : 'instant' });
  }

  range.addEventListener('input', function () { go(range.value / 100, false); });
  names.forEach(function (b) { b.addEventListener('click', function () { go(+b.getAttribute('data-to'), true); }); });
  window.addEventListener('scroll', function () {
    if (!waiting) { waiting = true; requestAnimationFrame(fromScroll); }
  }, { passive: true });
  window.addEventListener('resize', function () { weave(progress); fromScroll(); });
  weave(0);
  fromScroll();
})();
