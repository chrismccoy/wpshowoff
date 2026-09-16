/**
 * scroll reveal and back-to-top.
 * Anything marked .reveal is shown immediately when motion is reduced.
 */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var items = document.querySelectorAll('.reveal');

  if (reduce || !('IntersectionObserver' in window)) {
    Array.prototype.forEach.call(items, function (el) { el.classList.add('in'); });
    return;
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      var i = Array.prototype.indexOf.call(e.target.parentNode.children, e.target);
      e.target.style.transitionDelay = Math.min(i, 5) * 60 + 'ms';
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px -10% 0px', threshold: 0.1 });

  Array.prototype.forEach.call(items, function (el) { io.observe(el); });
})();

/**
 * Gallery lightbox: opens the clicked screenshot at full width.
 * Escape or a click outside closes it and focus returns to the tile.
 */
(function () {
  var box = document.querySelector('.lightbox');
  var tiles = document.querySelectorAll('.tile');
  if (!box || !tiles.length) return;

  var stage = box.querySelector('.lightbox-inner');
  var closeBtn = box.querySelector('.lightbox-close');
  var opener = null;

  function open(tile) {
    var figure = tile.querySelector('figure');
    if (!figure) return;
    var clone = figure.cloneNode(true);
    var num = clone.querySelector('.num');
    if (num) num.remove();

    var caption = clone.querySelector('figcaption');
    if (caption) {
      var label = document.createElement('span');
      label.textContent = tile.getAttribute('data-index') || '';
      caption.appendChild(label);
    }

    stage.querySelectorAll('figure').forEach(function (el) { el.remove(); });
    stage.insertBefore(clone, closeBtn.parentNode);
    box.classList.add('open');
    opener = tile;
    closeBtn.focus();
  }

  function close() {
    box.classList.remove('open');
    if (opener) { opener.focus(); opener = null; }
  }

  Array.prototype.forEach.call(tiles, function (tile) {
    tile.addEventListener('click', function () { open(tile); });
  });

  closeBtn.addEventListener('click', close);
  box.addEventListener('click', function (e) {
    if (e.target === box) close();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && box.classList.contains('open')) close();
  });
})();

/**
 * Back to top: appears once the reader is a screen and a half down.
 * Scroll behaviour comes from CSS, which already honours reduced motion.
 */
(function () {
  var btn = document.querySelector('.to-top');
  if (!btn) return;

  var shown = false;
  var raf = null;

  function check() {
    raf = null;
    var past = window.scrollY > window.innerHeight * 1.5;
    if (past === shown) return;
    shown = past;
    btn.classList.toggle('in', past);
  }

  window.addEventListener('scroll', function () {
    if (raf === null) raf = window.requestAnimationFrame(check);
  }, { passive: true });

  btn.addEventListener('click', function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    var first = document.querySelector('.topbar a, .topbar');
    if (first && first.focus) first.focus({ preventScroll: true });
  });

  check();
})();
