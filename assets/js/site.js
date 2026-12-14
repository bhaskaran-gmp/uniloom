/* ==========================================================================
   UNILOOM · site.js  (every page, loaded with defer)
   Text size, mobile menu, reveal on scroll, scroll progress, pause controls,
   running logo strip, macro lens.
   ========================================================================== */
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('js');

  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- Text size (saved between visits) ---- */
  var scale = 1;
  try { scale = +localStorage.getItem('uniloom-scale') || 1; } catch (e) {}
  function setScale(v) {
    scale = Math.min(1.6, Math.max(0.9, Math.round(v * 100) / 100));
    root.style.setProperty('--s', scale);
    $$('[data-size-out]').forEach(function (o) { o.textContent = Math.round(scale * 100) + '%'; });
    try { localStorage.setItem('uniloom-scale', scale); } catch (e) {}
  }
  setScale(scale);
  $$('[data-size]').forEach(function (b) {
    b.addEventListener('click', function () {
      var d = +b.getAttribute('data-size');
      setScale(d === 0 ? 1 : scale + d);
    });
  });

  /* ---- Mobile / iPad menu ---- */
  var menuBtn = $('.menu-btn');
  if (menuBtn) {
    var closeMenu = function () {
      menuBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('nav-open');
    };
    menuBtn.addEventListener('click', function () {
      if (menuBtn.getAttribute('aria-expanded') === 'true') { closeMenu(); return; }
      menuBtn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('nav-open');
      var first = $('#site-nav a');
      if (first) first.focus();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { closeMenu(); menuBtn.focus(); }
    });
    $$('#site-nav a').forEach(function (a) { a.addEventListener('click', closeMenu); });
  }

  /* ---- Reveal on scroll ---- */
  var revealEls = $$('[data-reveal]');
  if (reduce || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -12% 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  /* ---- Back to top button ---- */
  var up = document.querySelector('.to-top');
  if (up) {
    var waiting = false;
    var sync = function () {
      waiting = false;
      var max = document.documentElement.scrollHeight - window.innerHeight;
      up.classList.toggle('show', window.scrollY > 500);
      up.style.setProperty('--page', max > 0 ? (window.scrollY / max).toFixed(3) : 0);
    };
    up.hidden = false;
    up.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
    window.addEventListener('scroll', function () {
      if (!waiting) { waiting = true; requestAnimationFrame(sync); }
    }, { passive: true });
    sync();
  }

  /* ---- Numbers count up when they come into view ([data-count="180"]) ---- */
  if (!reduce && 'IntersectionObserver' in window) {
    var counter = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        counter.unobserve(en.target);
        var el = en.target, end = +el.getAttribute('data-count'), start = null;
        requestAnimationFrame(function tick(now) {
          if (start === null) start = now;
          var f = Math.min(1, (now - start) / 1600);
          el.textContent = Math.round(end * (1 - Math.pow(1 - f, 3)));
          if (f < 1) requestAnimationFrame(tick);
        });
      });
    }, { threshold: 0.6 });
    $$('[data-count]').forEach(function (el) { counter.observe(el); });
  }

  /* ---- Scroll-linked progress: --p goes 0 to 1 as an element crosses the screen ---- */
  var prog = $$('[data-progress]');
  if (prog.length) {
    var ticking = false;
    var update = function () {
      ticking = false;
      var vh = window.innerHeight;
      prog.forEach(function (el) {
        var b = el.getBoundingClientRect();
        var p = reduce ? 1 : Math.min(1, Math.max(0, (vh - b.top) / (vh + b.height * (+el.getAttribute('data-progress') || 1))));
        el.style.setProperty('--p', p.toFixed(4));
      });
    };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* ---- Pause controls: logo strip (CSS animation) and video ---- */
  $$('[data-pause]').forEach(function (btn) {
    var target = $(btn.getAttribute('data-pause'));
    if (!target) return;
    var video = target.tagName === 'VIDEO' ? target : $('video', target);
    var label = $('.lab', btn);
    var userPaused = false;

    function set(paused) {
      target.classList.toggle('paused', paused);
      btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      if (label) label.textContent = paused ? (btn.getAttribute('data-play') || 'Play') : (btn.getAttribute('data-stop') || 'Pause');
      if (video) {
        if (paused) { video.pause(); }
        else { var pr = video.play(); if (pr && pr.catch) pr.catch(function () {}); }
      }
    }
    if (video && reduce) video.removeAttribute('autoplay');
    set(reduce);
    userPaused = reduce;
    btn.addEventListener('click', function () {
      userPaused = !target.classList.contains('paused');
      set(userPaused);
    });

    // Save battery: pause a video while it is off screen.
    if (video && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (en) {
        if (userPaused) return;
        if (en[0].isIntersecting) { var pr = video.play(); if (pr && pr.catch) pr.catch(function () {}); }
        else video.pause();
      }).observe(video);
    }
  });

  /* ---- Running strip: duplicate the items once for a seamless loop ---- */
  $$('.track').forEach(function (track) {
    Array.prototype.slice.call(track.children).forEach(function (item) {
      var copy = item.cloneNode(true);
      copy.setAttribute('aria-hidden', 'true');
      $$('img', copy).forEach(function (img) { img.alt = ''; });
      $$('a,button', copy).forEach(function (a) { a.tabIndex = -1; });
      track.appendChild(copy);
    });
  });

  /* ---- Macro lens: magnifies the photograph under the pointer ---- */
  var K = 2.5; // magnification
  $$('.macro').forEach(function (frame) {
    var img = $('img', frame);
    if (!img) return;
    var lens = document.createElement('span');
    lens.className = 'lens';
    lens.setAttribute('aria-hidden', 'true');
    frame.appendChild(lens);
    var loaded = false, x = 0, y = 0;

    function load() {
      if (loaded) return;
      loaded = true;
      var src = img.getAttribute('data-zoom-src') || img.currentSrc || img.src;
      lens.style.backgroundImage = 'url("' + src + '")';
    }
    function place() {
      var cw = frame.clientWidth, ch = frame.clientHeight;
      var iw = img.naturalWidth || +img.getAttribute('width'), ih = img.naturalHeight || +img.getAttribute('height');
      var s = Math.max(cw / iw, ch / ih), dw = iw * s, dh = ih * s;
      var ox = (cw - dw) / 2, oy = (ch - dh) / 2, r = lens.offsetWidth / 2;
      lens.style.left = x + 'px';
      lens.style.top = y + 'px';
      lens.style.backgroundSize = (dw * K) + 'px ' + (dh * K) + 'px';
      lens.style.backgroundPosition = (-(x - ox) * K + r) + 'px ' + (-(y - oy) * K + r) + 'px';
    }
    function at(e) { var b = frame.getBoundingClientRect(); x = e.clientX - b.left; y = e.clientY - b.top; }

    frame.addEventListener('pointerenter', load);
    frame.addEventListener('pointermove', function (e) {
      if (e.pointerType === 'touch') return;
      load(); at(e); frame.classList.add('zoom'); place();
    });
    frame.addEventListener('pointerleave', function () { frame.classList.remove('zoom'); });
    frame.addEventListener('pointerdown', function (e) {
      if (e.pointerType !== 'touch') return;
      load(); at(e); frame.classList.toggle('zoom'); place();
    });
    frame.addEventListener('focus', function () {
      load(); x = frame.clientWidth / 2; y = frame.clientHeight / 2; frame.classList.add('zoom'); place();
    });
    frame.addEventListener('blur', function () { frame.classList.remove('zoom'); });
    frame.addEventListener('keydown', function (e) {
      var d = { ArrowLeft: [-16, 0], ArrowRight: [16, 0], ArrowUp: [0, -16], ArrowDown: [0, 16] }[e.key];
      if (!d) { if (e.key === 'Escape') frame.classList.remove('zoom'); return; }
      e.preventDefault();
      x = Math.max(0, Math.min(frame.clientWidth, x + d[0]));
      y = Math.max(0, Math.min(frame.clientHeight, y + d[1]));
      frame.classList.add('zoom'); place();
    });
  });
})();
