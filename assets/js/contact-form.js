/**
 * Contact form.
 */
(function () {
  var config = window.wpShowoffContact;
  var form = document.querySelector('.form');

  if (!config || !form) return;

  var button = form.querySelector('button[type="submit"]');
  var buttonLabel = button ? button.textContent : '';

  function showNotice(type, heading, message) {
    var existing = document.querySelector('.notice');
    if (existing) existing.remove();

    var notice = document.createElement('div');
    notice.className = type === 'error' ? 'notice notice-error' : 'notice';
    notice.setAttribute('role', type === 'error' ? 'alert' : 'status');
    notice.setAttribute('tabindex', '-1');

    var paragraph = document.createElement('p');
    var strong = document.createElement('b');

    strong.textContent = heading;
    paragraph.appendChild(strong);
    paragraph.appendChild(document.createTextNode(message));
    notice.appendChild(paragraph);

    form.parentNode.insertBefore(notice, form);
    notice.focus();
  }

  function setBusy(busy) {
    if (!button) return;
    button.disabled = busy;
    button.setAttribute('aria-busy', busy ? 'true' : 'false');
    button.textContent = busy ? config.sending : (buttonLabel || config.send);
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();

    var data = new FormData(form);
    var payload = {};

    data.forEach(function (value, key) {
      payload[key] = value;
    });

    setBusy(true);

    fetch(config.endpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'X-WP-Nonce': config.nonce
      },
      body: JSON.stringify(payload)
    })
      .then(function (response) {
        return response.json().then(function (body) {
          return { ok: response.ok, body: body };
        });
      })
      .then(function (result) {
        setBusy(false);

        if (result.ok && result.body && result.body.sent) {
          showNotice('success', result.body.heading, result.body.message);
          form.reset();
          return;
        }

        var message = (result.body && result.body.message) ? result.body.message : config.network;
        showNotice('error', config.failed, message);
      })
      .catch(function () {
        setBusy(false);
        showNotice('error', config.failed, config.network);
      });
  });
})();
