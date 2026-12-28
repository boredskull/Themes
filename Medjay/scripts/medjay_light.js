/*!
 * Medjay, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see license.txt.
 * Picks daylight or the tomb before the page is painted: the member's choice, or the hour on their own clock.
 */
(function (root) {
	'use strict';

	function chosen() {
		var choice = root.getAttribute('data-light') || 'auto';

		// Guests have no profile to keep it in, so their browser remembers it.
		if (choice === 'auto') {
			try {
				choice = window.localStorage.getItem('mj_light') || 'auto';
			} catch (e) {}
		}

		return choice === 'day' || choice === 'night' ? choice : 'auto';
	}

	window.medjayLight = {
		choice: chosen(),
		apply: function (choice) {
			var hour = new Date().getHours(), night = choice === 'night' || (choice !== 'day' && (hour < 6 || hour >= 18));

			root.classList.toggle('mj_night', night);
			root.classList.toggle('mj_day', !night);
			this.choice = choice;
		}
	};
	window.medjayLight.apply(window.medjayLight.choice);
})(document.documentElement);
