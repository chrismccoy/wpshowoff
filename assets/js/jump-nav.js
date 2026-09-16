/**
 * In page jumps.
 */
(function () {
  var links = document.querySelectorAll('[data-scroll-to]');
  if (!links.length) return;

  function jump(event) {
    var id = this.getAttribute('data-scroll-to');
    var target = document.getElementById(id);

    if (!target) return;

    event.preventDefault();

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    target.scrollIntoView({
      behavior: reduce ? 'auto' : 'smooth',
      block: 'start'
    });

    if (!target.hasAttribute('tabindex')) {
      target.setAttribute('tabindex', '-1');
    }

    target.focus({ preventScroll: true });
  }

  Array.prototype.forEach.call(links, function (link) {
    link.addEventListener('click', jump);
  });
})();
