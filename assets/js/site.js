/**
 * Site script.
 */



/* --------------------------------------------------------------------------
   Scroll reveal
   -------------------------------------------------------------------------- */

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


/* --------------------------------------------------------------------------
   Back to top
   -------------------------------------------------------------------------- */

(function () {
  var btn = document.querySelector('.to-top');
  if (!btn) return;

  var CEILING = 1.5;

  var TRIGGER = 0.33;

  var MINIMUM = 0.5;

  var shown = false;
  var raf = null;

  var max = 0;

  function measure() {
    var doc = document.documentElement;
    var height = Math.max(
      doc.scrollHeight,
      document.body ? document.body.scrollHeight : 0
    );
    max = Math.max(0, height - window.innerHeight);
  }

  function remeasure() {
    measure();
    schedule();
  }

  function check() {
    raf = null;

    var top = window.scrollY || document.documentElement.scrollTop || 0;

    var trigger = Math.min(
      window.innerHeight * CEILING,
      max * TRIGGER
    );

    var past = max > window.innerHeight * MINIMUM && top > trigger;

    if (past === shown) return;

    shown = past;
    btn.classList.toggle('in', past);
  }

  function schedule() {
    if (raf === null) raf = window.requestAnimationFrame(check);
  }

  window.addEventListener('scroll', schedule, { passive: true });

  window.addEventListener('resize', remeasure, { passive: true });
  window.addEventListener('load', remeasure);

  btn.addEventListener('click', function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    var first = document.querySelector('.skip-link, .topbar a, .topbar');
    if (first && first.focus) first.focus({ preventScroll: true });
  });

  measure();
  check();
})();


/* --------------------------------------------------------------------------
   Search: pretty URLs and the overlay
   -------------------------------------------------------------------------- */

(function () {
  var forms = document.querySelectorAll('form[data-search-pattern]');
  if (!forms.length) return;

  Array.prototype.forEach.call(forms, function (form) {
    form.addEventListener('submit', function (event) {
      var field = form.querySelector('input[name="s"]');
      if (!field) return;

      var term = field.value.trim();
      if (term === '') return;

      var pattern = form.getAttribute('data-search-pattern');
      if (!pattern || pattern.indexOf('__WP_SHOWOFF_TERM__') === -1) return;

      event.preventDefault();
      window.location.href = pattern.replace(
        '__WP_SHOWOFF_TERM__',
        encodeURIComponent(term)
      );
    });
  });
})();

/**
 * Search overlay.
 */
(function () {
  var toggle = document.querySelector('.search-toggle');
  var box = document.querySelector('.search-overlay');

  if (!toggle || !box) return;

  var field = box.querySelector('input[type="search"]');
  var closeBtn = box.querySelector('.search-overlay-close');
  var open = false;

  function focusable() {
    return box.querySelectorAll('input, button, a[href]');
  }

  function show(event) {
    event.preventDefault();

    box.hidden = false;

    window.requestAnimationFrame(function () {
      box.classList.add('open');
    });

    open = true;
    if (field) field.focus();
  }

  function hide() {
    if (!open) return;

    box.classList.remove('open');
    open = false;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.setTimeout(function () {
      box.hidden = true;
    }, reduce ? 0 : 200);

    toggle.focus();
  }

  function trap(event) {
    if (!open || event.key !== 'Tab') return;

    var items = focusable();
    if (!items.length) return;

    var first = items[0];
    var last = items[items.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }

  toggle.addEventListener('click', show);

  if (closeBtn) closeBtn.addEventListener('click', hide);

  box.addEventListener('click', function (event) {
    if (event.target === box) hide();
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') hide();
    trap(event);
  });

  var form = box.querySelector('form');

  if (form) {
    form.addEventListener('submit', function (event) {
      if (field && field.value.trim() === '') {
        event.preventDefault();
        field.focus();
      }
    });
  }
})();
