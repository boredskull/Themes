/*
 * Saor Alba - small helpers. The theme works without them.
 * @author BoredSkull https://boredskull.net
 */
(function () {
	'use strict';

	function ready(fn) {
		if (document.readyState !== 'loading')
			fn();
		else
			document.addEventListener('DOMContentLoaded', fn);
	}

	ready(function () {
		// SMF reveals the "show ignored post" link only if it was hidden inline.
		// We hide it with a class instead, so reveal it here once scripts run.
		var links = document.querySelectorAll('a.sa_ignored_link');
		for (var i = 0; i < links.length; i++)
			links[i].classList.remove('sa_js_hidden');
	});
})();
