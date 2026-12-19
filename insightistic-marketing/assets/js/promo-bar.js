/**
 * Persist optional dismissal without changing marketplace availability.
 */
(function () {
	'use strict';

	var DISMISS_KEY = 'ins_promo_dismissed';

	function init() {
		var bar = document.getElementById('ins-promo-bar');
		if (!bar) {
			return;
		}

		try {
			if (window.localStorage.getItem(DISMISS_KEY) === '1') {
				bar.hidden = true;
				return;
			}
		} catch (e) {
			/* Display normally when storage is unavailable. */
		}

		var close = bar.querySelector('[data-promo-dismiss]');
		if (close) {
			close.hidden = false;
			close.addEventListener('click', function () {
				bar.hidden = true;
				try {
					window.localStorage.setItem(DISMISS_KEY, '1');
				} catch (e) {
					/* Dismiss just this view when storage is unavailable. */
				}
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
