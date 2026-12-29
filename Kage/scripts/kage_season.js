/*!
 * Kage, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see LICENSE.txt.
 * Sets the season and the light before the page is painted: the member's choice, or the calendar and the device.
 */
(function (root) {
	'use strict';

	var seasons = ['spring', 'summer', 'autumn', 'winter'], dark = window.matchMedia('(prefers-color-scheme: dark)');

	function stored(what, known) {
		var choice = root.getAttribute('data-' + what) || 'auto';

		// Guests have no profile to keep it in, so their browser remembers it.
		if (choice === 'auto') {
			try {
				choice = window.localStorage.getItem('kg_' + what) || 'auto';
			} catch (e) {}
		}

		return known.indexOf(choice) > -1 ? choice : 'auto';
	}

	function byCalendar() {
		var month = new Date().getMonth(), zone = '';

		try {
			zone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
		} catch (e) {}
		// South of the equator the year is the other way round.
		if (/^(Australia|Antarctica)\/|^Pacific\/(Auckland|Chatham|Fiji|Tongatapu|Noumea|Norfolk)|^America\/(Argentina|Sao_Paulo|Santiago|Montevideo|Asuncion|La_Paz|Lima|Punta_Arenas|Campo_Grande|Cuiaba)|^Africa\/(Johannesburg|Harare|Maputo|Windhoek|Gaborone|Lusaka|Maseru|Mbabane)|^Indian\/(Mauritius|Reunion|Antananarivo)/.test(zone))
			month += 6;

		return seasons[Math.floor(((month + 10) % 12) / 3)];
	}

	window.kage = {
		season: stored('season', seasons),
		light: stored('light', ['light', 'dark']),
		apply: function () {
			var now = this.season === 'auto' ? byCalendar() : this.season;

			seasons.forEach(function (name) {
				root.classList.toggle('kg_' + name, name === now);
			});
			root.classList.toggle('kg_dark', this.light === 'dark' || (this.light === 'auto' && dark.matches));
		}
	};
	window.kage.apply();
	if (dark.addEventListener)
		dark.addEventListener('change', function () {
			window.kage.apply();
		});
})(document.documentElement);
