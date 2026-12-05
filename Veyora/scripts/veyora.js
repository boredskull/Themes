/**
 * Veyora - a twilight theme for SMF 2.1
 * Adds a faint edge under the top bar once the page has scrolled. Holds no text.
 *
 * @package Veyora
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var ticking = false;

	function update()
	{
		root.classList.toggle('vy_scrolled', window.scrollY > 8);
		ticking = false;
	}

	window.addEventListener('scroll', function () {
		if (!ticking)
		{
			ticking = true;
			window.requestAnimationFrame(update);
		}
	}, { passive: true });

	update();
})();
