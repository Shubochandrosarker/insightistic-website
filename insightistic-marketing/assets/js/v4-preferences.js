/* The standalone V4 homepage uses the same preferences on this origin. */
(function () {
  'use strict';

  var root = document.documentElement;
  if (!root.classList.contains('ins-v4')) { return; }

  function read(key) {
    try { return window.localStorage.getItem(key); } catch (error) { return null; }
  }

  function save(key, value) {
    try { window.localStorage.setItem(key, value); } catch (error) { /* This page still updates. */ }
  }

  var themeKey = 'insightistic_v4_theme';
  var motionKey = 'insightistic_v4_motion';
  var theme = read(themeKey) === 'ink' ? 'ink' : 'paper';
  var motion = read(motionKey) === 'off' ? 'off' : 'on';
  root.dataset.theme = theme;
  root.dataset.motion = motion;

  document.addEventListener('DOMContentLoaded', function () {
    var dialog = document.getElementById('ins-v4-preferences');
    var trigger = document.querySelector('[data-ins-v4-preferences]');
    if (dialog && trigger && typeof dialog.showModal === 'function') {
      dialog.querySelector('[name="ins-v4-theme"][value="' + theme + '"]').checked = true;
      dialog.querySelector('[name="ins-v4-motion"]').checked = motion === 'off';
      trigger.hidden = false;

      trigger.addEventListener('click', function () {
        dialog.showModal();
        root.classList.add('ins-v4-dialog-open');
      });
      dialog.addEventListener('close', function () {
        root.classList.remove('ins-v4-dialog-open');
        trigger.focus();
      });
      // Require both ends of a pointer gesture to land on the backdrop.
      var pressedBackdrop = false;
      dialog.addEventListener('pointerdown', function (event) { pressedBackdrop = event.target === dialog; });
      dialog.addEventListener('click', function (event) {
        if (pressedBackdrop && event.target === dialog) { dialog.close(); }
        pressedBackdrop = false;
      });
      dialog.addEventListener('change', function (event) {
        if (event.target.name === 'ins-v4-theme') {
          root.dataset.theme = event.target.value === 'ink' ? 'ink' : 'paper';
          save(themeKey, root.dataset.theme);
        } else if (event.target.name === 'ins-v4-motion') {
          root.dataset.motion = event.target.checked ? 'off' : 'on';
          save(motionKey, root.dataset.motion);
        }
      });
    }

    var progress = document.querySelector('.ins-v4-progress');
    if (progress) {
      var scheduled = false;
      function renderProgress() {
        scheduled = false;
        var scrollable = root.scrollHeight - window.innerHeight;
        var fraction = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 0;
        progress.style.setProperty('--v4-scroll', fraction);
      }
      function scheduleProgress() {
        if (scheduled || root.dataset.motion === 'off' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
        scheduled = true;
        window.requestAnimationFrame(renderProgress);
      }
      window.addEventListener('scroll', scheduleProgress, { passive: true });
      window.addEventListener('resize', scheduleProgress);
      scheduleProgress();
    }
  });
})();
