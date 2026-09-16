/**
 * Gallery lightbox.
 */
(function () {
  var box = document.querySelector('.lightbox');
  var tiles = document.querySelectorAll('.tile');
  if (!box || !tiles.length) return;

  var stage = box.querySelector('.lightbox-inner');
  var bar = box.querySelector('.lightbox-bar');
  var closeBtn = box.querySelector('.lightbox-close');
  var steps = box.querySelector('.lightbox-steps');
  var prevBtn = box.querySelector('.lightbox-prev');
  var nextBtn = box.querySelector('.lightbox-next');
  var count = box.querySelector('.lightbox-count');
  var opener = null;
  var current = -1;

  if (steps && tiles.length > 1) steps.removeAttribute('hidden');

  function show(index) {
    if (index < 0) index = tiles.length - 1;
    if (index >= tiles.length) index = 0;

    var tile = tiles[index];
    var figure = tile.querySelector('figure');
    if (!figure) return;

    var clone = figure.cloneNode(true);
    var num = clone.querySelector('.num');
    if (num) num.remove();

    var image = clone.querySelector('img');

    if (image) {
      image.removeAttribute('loading');

      if (image.getAttribute('srcset')) {
        image.setAttribute('sizes', '(max-width: 40rem) 100vw, 64rem');
      }
    }

    var position = tile.getAttribute('data-index') || '';
    var caption = clone.querySelector('figcaption');

    if (!caption) {
      caption = document.createElement('figcaption');
      clone.appendChild(caption);
    }

    var label = document.createElement('span');
    label.textContent = position;
    caption.appendChild(label);

    Array.prototype.forEach.call(stage.querySelectorAll('figure'), function (el) { el.remove(); });
    stage.insertBefore(clone, bar);

    if (count) count.textContent = position;

    current = index;
  }

  function open(index) {
    show(index);
    box.classList.add('open');
    opener = tiles[current];
    closeBtn.focus();
  }

  function step(by) {
    if (current < 0) return;
    show(current + by);
    opener = tiles[current];
  }

  function close() {
    box.classList.remove('open');
    current = -1;
    if (opener) { opener.focus(); opener = null; }
  }

  document.addEventListener('click', function (e) {
    var tile = e.target.closest ? e.target.closest('.tile') : null;
    if (!tile) return;

    var index = Array.prototype.indexOf.call(tiles, tile);
    if (index < 0) return;

    open(index);
  });

  if (prevBtn) prevBtn.addEventListener('click', function () { step(-1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { step(1); });

  closeBtn.addEventListener('click', close);
  box.addEventListener('click', function (e) {
    if (e.target === box) close();
  });

  document.addEventListener('keydown', function (e) {
    if (!box.classList.contains('open')) return;

    if (e.key === 'Escape') { close(); return; }

    if (e.key === 'Tab') {
      var stops = Array.prototype.filter.call(
        box.querySelectorAll('button'),
        function (btn) { return btn.offsetParent !== null; }
      );

      if (!stops.length) return;

      var edge = e.shiftKey ? stops[0] : stops[stops.length - 1];

      if (document.activeElement === edge || !box.contains(document.activeElement)) {
        e.preventDefault();
        (e.shiftKey ? stops[stops.length - 1] : stops[0]).focus();
      }

      return;
    }

    if (tiles.length < 2) return;

    if (e.key === 'ArrowLeft') { e.preventDefault(); step(-1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); step(1); }
  });
})();
