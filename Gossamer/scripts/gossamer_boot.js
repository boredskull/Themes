/**
 * Gossamer for SMF 2.1
 *
 * Runs before the page is drawn: applies each guest's saved choices, and
 * works out whether it is day or night for anyone matching their device.
 *
 * @package Gossamer
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var night = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

	root.classList.add('gs_has_js');

	function saved(key) {
		try {
			return window.localStorage.getItem('gs_' + key);
		} catch (e) {
			return null;
		}
	}

	// Members' choices come with the page; only board details are kept per browser for everyone.
	(root.getAttribute('data-gs-member') === '1' ? ['details'] : ['mode', 'density', 'boards', 'details']).forEach(function (key) {
		var value = saved(key);
		if (value)
			root.setAttribute('data-gs-' + key, value);
	});

	window.gs_tone = function () {
		var mode = root.getAttribute('data-gs-mode');
		if (mode === 'dark' || (mode === 'auto' && night && night.matches))
			root.setAttribute('data-gs-tone', 'dark');
		else
			root.removeAttribute('data-gs-tone');

		// The browser's own bar follows too.
		var bar = document.querySelector('meta[name="theme-color"]');
		if (bar)
			bar.setAttribute('content', root.hasAttribute('data-gs-tone') ? '#0f1519' : '#ffffff');
	};
	window.gs_tone();

	if (night && night.addEventListener)
		night.addEventListener('change', window.gs_tone);
})();
