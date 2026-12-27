(function () {
  'use strict';
  const bar = document.getElementById('ins-promo-bar');
  if (!bar) return;
  const key = 'ins_promo_dismissed';
  try { if (window.localStorage.getItem(key) || window.localStorage.getItem("ins_v4_appsumo_dismissed") === "1") return; } catch (_) {}
  bar.hidden = false;
  bar.querySelector('[data-promo-dismiss]')?.addEventListener('click', function () {
    bar.hidden = true;
    try { window.localStorage.setItem(key, '1'); window.localStorage.setItem('ins_v4_appsumo_dismissed', '1'); } catch (_) {}
    document.querySelector('.ins-header a')?.focus();
  });
})();
