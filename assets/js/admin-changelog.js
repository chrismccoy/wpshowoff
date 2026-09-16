/**
 * Changelog repeater.
 */
(function () {
  var rows = document.getElementById('wp-showoff-changelog-rows');
  var addButton = document.getElementById('wp-showoff-changelog-add');
  var template = document.getElementById('wp-showoff-changelog-template');

  if (!rows || !addButton || !template) return;

  var nextIndex = rows.querySelectorAll('.wp-showoff-changelog-row').length;

  addButton.addEventListener('click', function () {
    var markup = template.innerHTML.replace(/__INDEX__/g, String(nextIndex));
    var holder = document.createElement('div');
    holder.innerHTML = markup;

    var row = holder.firstElementChild;
    if (!row) return;

    rows.appendChild(row);
    nextIndex += 1;

    var firstInput = row.querySelector('input, textarea');
    if (firstInput) firstInput.focus();
  });

  rows.addEventListener('click', function (event) {
    var button = event.target.closest('.wp-showoff-changelog-remove');
    if (!button) return;

    var row = button.closest('.wp-showoff-changelog-row');
    if (!row) return;

    if (rows.querySelectorAll('.wp-showoff-changelog-row').length > 1) {
      row.remove();
      return;
    }

    Array.prototype.forEach.call(row.querySelectorAll('input, textarea'), function (field) {
      field.value = '';
    });
  });
})();
