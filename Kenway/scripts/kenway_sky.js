/*!
 * Kenway, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see license.txt.
 * Picks the sky before the page is painted: the member's choice, or the hour on their own clock.
 */
(function (root) {
	'use strict';

	var skies = ['dawn', 'day', 'dusk', 'night', 'storm'];

	function byClock() {
		var now = new Date(), hour = now.getHours() + now.getMinutes() / 60;

		return hour >= 5 && hour < 8 ? 'dawn' : (hour >= 8 && hour < 17 ? 'day' : (hour >= 17 && hour < 20.5 ? 'dusk' : 'night'));
	}

	function chosen() {
		var choice = root.getAttribute('data-sky') || 'auto';

		// Guests have no profile to keep it in, so their browser remembers it.
		if (choice === 'auto') {
			try {
				choice = window.localStorage.getItem('kw_sky') || 'auto';
			} catch (e) {}
		}

		return skies.indexOf(choice) > -1 ? choice : 'auto';
	}

	function wind() {
		// The wind changes with each watch: calm, a breeze or a fresh wind.
		var now = new Date(), watch = now.getFullYear() * 400 + (now.getMonth() + 1) * 31 + now.getDate() * 6 + Math.floor(now.getHours() / 4);

		return ['calm', 'breeze', 'breeze', 'fresh'][(watch * 7 + 3) % 4];
	}

	window.kenwaySky = {
		choice: chosen(),
		apply: function (choice) {
			var sky = skies.indexOf(choice) > -1 ? choice : byClock();

			skies.forEach(function (name) {
				root.classList.toggle('kw_' + name, name === sky);
			});
			root.classList.remove('kw_calm', 'kw_breeze', 'kw_fresh');
			root.classList.add('kw_' + (sky === 'storm' ? 'fresh' : wind()));
			this.choice = choice;
		}
	};
	window.kenwaySky.apply(window.kenwaySky.choice);
})(document.documentElement);
