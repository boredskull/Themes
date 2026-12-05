/*
 * 8bit 1.1.0 by BoredSkull (https://boredskull.net), ISC licence.
 *
 * - The day / night / auto switch, remembered in this browser.
 * - The XP bar: reading progress along the top of a topic, for browsers
 *   without scroll-driven animations (others draw it in CSS alone).
 */
(function () {
	'use strict';

	var root = document.documentElement;

	function setupMode() {
		var button = document.getElementById('bit_mode');
		if (!button)
			return;

		var order = ['auto', 'light', 'dark'];
		var label = button.querySelector('.bit-mode-label');

		function show(mode) {
			root.setAttribute('data-bit-mode', mode);
			button.setAttribute('data-current', mode);
			if (label)
				label.textContent = button.getAttribute('data-mode-' + mode) || mode;
		}

		show(root.getAttribute('data-bit-mode') || 'auto');

		button.addEventListener('click', function () {
			var next = order[(order.indexOf(root.getAttribute('data-bit-mode') || 'auto') + 1) % order.length];
			show(next);
			try {
				window.localStorage.setItem('eightbit_mode', next);
			} catch (e) {}
		});
	}

	function setupXp() {
		if (!document.getElementById('bit_xp') || !document.getElementById('forumposts'))
			return;

		if (window.CSS && CSS.supports && CSS.supports('animation-timeline', 'scroll()'))
			return;

		root.classList.add('bit_xp_js');

		var ticking = false;
		function update() {
			ticking = false;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			// Whole steps only, so the bar fills a block at a time.
			var steps = max > 0 ? Math.round(Math.min(1, window.scrollY / max) * 40) / 40 : 0;
			root.style.setProperty('--bit-xp', steps.toFixed(3));
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		update();
	}

	function start() {
		setupMode();
		setupXp();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
