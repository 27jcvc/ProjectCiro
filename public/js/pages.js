/**
 * pages.js - Comportaments compartits de les pàgines (admin i client)
 *
 * Actualitza l'etiqueta dels interruptors de visibilitat
 * (<input data-switch data-on="Disponible" data-off="No disponible">).
 */
(function () {
  'use strict';

  function syncSwitchLabel(input) {
    var label = input.closest('.jd-detail') || input.closest('label');
    var target = label ? label.querySelector('[data-switch-label]') : null;
    if (!target) {
      return;
    }
    target.textContent = input.checked
      ? (input.dataset.on || 'Disponible')
      : (input.dataset.off || 'No disponible');
  }

  function initSwitches(root) {
    (root || document).querySelectorAll('[data-switch]').forEach(syncSwitchLabel);
  }

  document.addEventListener('change', function (event) {
    var input = event.target.closest('[data-switch]');
    if (input) {
      syncSwitchLabel(input);
      
      // Enviar AJAX si está en admin y tiene data-id y data-field
      if (input.dataset.id && input.dataset.field && new URLSearchParams(window.location.search).get('action') === 'admin') {
        var articleId = input.dataset.id;
        input.disabled = true;
        var available = input.checked;
        
        fetch('index.php?action=ajax&ajax_action=product_toggle_available', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new URLSearchParams({ csrf_token: document.querySelector('meta[name="csrf-token"]').content, article_id: articleId, available: available ? '1' : '0' })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (!data.success) {
            // Revertir el switch si falla
            input.checked = !available;
            syncSwitchLabel(input);
            console.error('Error:', data.message);
          }
        })
        .catch(function(err) {
          input.checked = !available;
          syncSwitchLabel(input);
          console.error('Error:', err);
        }).finally(function() { input.disabled = false; });
      }
    }
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initSwitches(document);
    });
  } else {
    initSwitches(document);
  }
})();

(function () {
  const dialog = document.getElementById('jd-delete');
  if (dialog && dialog.showModal) {
    dialog.close();
    dialog.showModal();
    dialog.addEventListener('cancel', event => {
      event.preventDefault();
      location.replace(dialog.querySelector('a').href);
    });
  }

  const photo = document.getElementById('jd-photo');
  if (!photo) return;
  photo.addEventListener('error', () => photo.hidden = true);
  photo.addEventListener('load', () => photo.hidden = false);
  if (photo.complete && !photo.naturalWidth) photo.hidden = true;
  const buttons = document.querySelectorAll('.jd-thumbs button');
  buttons.forEach(button => button.addEventListener('click', () => {
    photo.src = button.querySelector('img').src;
    buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
  }));
})();
