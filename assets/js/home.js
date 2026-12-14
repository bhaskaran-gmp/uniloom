/* ==========================================================================
   UNILOOM · home.js  (home page only, loaded with defer)
   Weave drawn on scroll.
   ========================================================================== */
(function () {
  'use strict';
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- Weave: warp lines, weft rows drawn one by one as you scroll ---- */
  var svg = document.getElementById('weave');
  if (svg) {
    var N = 9, W = 800, cols = 20, h = '', i, r;
    for (i = 0; i <= cols; i++) {
      var x = 20 + i * (W - 40) / cols;
      h += '<line class="wp" x1="' + x + '" y1="10" x2="' + x + '" y2="250"/>';
    }
    for (r = 0; r < N; r++) {
      var y = 26 + r * 26, d = 'M20 ' + y;
      for (i = 0; i < cols; i++) {
        var mx = 20 + (i + 0.5) * (W - 40) / cols, o = ((i + r) % 2 ? -5 : 5);
        d += ' Q' + mx + ' ' + (y + o) + ' ' + (20 + (i + 1) * (W - 40) / cols) + ' ' + y;
      }
      h += '<path class="wf' + (r % 3 === 2 ? ' b' : '') + '" pathLength="1" d="' + d + '"/>';
    }
    svg.innerHTML = h;
    var rows = Array.prototype.slice.call(svg.querySelectorAll('.wf'));
    var ticking = false;
    var draw = function () {
      ticking = false;
      var b = svg.getBoundingClientRect(), vh = window.innerHeight;
      var p = reduce ? 1 : Math.min(1, Math.max(0, (vh - b.top) / (vh * 0.9)));
      rows.forEach(function (row, k) {
        row.style.strokeDashoffset = Math.min(1, Math.max(0, 1 - (p * N * 1.15 - k)));
      });
    };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(draw); } }, { passive: true });
    draw();
  }

})();
