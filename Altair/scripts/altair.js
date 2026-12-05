/**
 * Altaïr — an SMF 2.1 theme by BoredSkull (https://boredskull.net)
 * Copyright (c) 2026 BoredSkull. ISC licence, see license.txt.
 *
 * - Eagle Vision: dims the world and lights up everything new. Remembered in this browser.
 * - Synchronisation: on the board index the header ring shows how many boards are read;
 *   in a topic it follows how far down the page you have read.
 * - The viewpoint skyline drifts at different depths as you scroll.
 * - The star in the corner takes you back up to the viewpoint.
 * - The banner stays in view, unless its menu is taller than the window.
 *
 * Every word shown comes from the theme's language file, through data attributes.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var storageKey = 'altair_eagle_vision';

	function store(value) {
		try {
			if (value)
				localStorage.setItem(storageKey, '1');
			else
				localStorage.removeItem(storageKey);
		} catch (e) {}
	}

	/* ------------------------------------------------ Eagle Vision */
	function setupEagleVision() {
		var button = document.getElementById('alt_ev_toggle');
		var wave = document.getElementById('alt_ev_wave');
		if (!button)
			return;

		function reflect() {
			var on = root.classList.contains('alt_ev');
			button.setAttribute('aria-pressed', on ? 'true' : 'false');
			button.title = button.getAttribute(on ? 'data-label-on' : 'data-label-off') || '';
		}

		button.addEventListener('click', function () {
			var on = !root.classList.contains('alt_ev');

			if (wave && !reduceMotion) {
				var box = button.getBoundingClientRect();
				wave.style.setProperty('--alt-wave-x', (box.left + box.width / 2) + 'px');
				wave.style.setProperty('--alt-wave-y', (box.top + box.height / 2) + 'px');
				wave.classList.remove('alt_wave_go');
				void wave.offsetWidth;
				wave.classList.add('alt_wave_go');
			}

			root.classList.toggle('alt_ev', on);
			store(on);
			reflect();
		});

		reflect();
	}

	/* ------------------------------------------------ The banner */
	// The banner stays in view while you scroll, unless its menu is taller than the window.
	function setupBanner() {
		var banner = document.getElementById('alt_banner');
		if (!banner)
			return;

		function fit() {
			banner.classList.remove('alt_banner_tall');
			if (window.innerWidth > 900 && banner.offsetHeight > window.innerHeight + 1)
				banner.classList.add('alt_banner_tall');
		}

		window.addEventListener('resize', fit);
		fit();
	}

	/* ------------------------------------------------ Synchronisation */
	function setupSync() {
		var ring = document.getElementById('alt_sync');
		if (!ring)
			return;

		var value = ring.querySelector('.alt_sync_value');
		var detail = ring.querySelector('.alt_sync_detail');

		function show(fraction, text) {
			fraction = Math.max(0, Math.min(1, fraction));
			ring.hidden = false;
			ring.style.setProperty('--alt-sync', fraction.toFixed(3));
			ring.classList.toggle('alt_sync_full', fraction >= 0.999);
			value.textContent = Math.round(fraction * 100) + '%';
			if (detail)
				detail.textContent = text;
		}

		// The board index: how many viewpoints are synchronised?
		var atlas = document.querySelector('.alt_atlas');
		if (atlas) {
			var icons = atlas.querySelectorAll('.board_icon a');
			var total = 0, read = 0;

			for (var i = 0; i < icons.length; i++) {
				if (icons[i].classList.contains('board_redirect'))
					continue;
				total++;
				if (icons[i].classList.contains('board_off'))
					read++;
			}

			if (total > 0 && document.querySelector('#top_info #profile_menu_top')) {
				// Start empty, then fill, so the ring visibly synchronises.
				show(0, read + ' / ' + total + ' ' + (ring.getAttribute('data-label-boards') || ''));
				var target = read / total;
				var label = read + ' / ' + total + ' ' + (ring.getAttribute('data-label-boards') || '');
				if (reduceMotion)
					show(target, label);
				else
					window.setTimeout(function () { show(target, label); }, 400);
			}
			return;
		}

		// A topic: follow the reading.
		var posts = document.getElementById('forumposts');
		if (!posts)
			return;

		var bar = document.createElement('div');
		bar.className = 'alt_read_bar';
		bar.setAttribute('aria-hidden', 'true');
		document.body.appendChild(bar);

		var topicLabel = ring.getAttribute('data-label-topic') || '';
		var ticking = false;

		function measure() {
			ticking = false;
			var box = posts.getBoundingClientRect();
			var span = box.height - window.innerHeight * 0.6;
			var done = span > 0 ? (window.innerHeight * 0.4 - box.top) / span : 1;
			done = Math.max(0, Math.min(1, done));
			bar.style.setProperty('--alt-read', done.toFixed(3));
			show(done, topicLabel);
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(measure);
			}
		}, { passive: true });
		window.addEventListener('resize', measure);
		measure();
	}

	/* ------------------------------------------------ Skyline depth */
	function setupParallax() {
		if (reduceMotion)
			return;

		var header = document.getElementById('header');
		if (!header)
			return;

		var layers = [
			{ el: header.querySelector('.alt_far'), depth: 0.08 },
			{ el: header.querySelector('.alt_mid'), depth: 0.18 },
			{ el: header.querySelector('.alt_near'), depth: 0.32 },
			{ el: header.querySelector('.alt_sun'), depth: 0.04 }
		];
		var ticking = false;

		function move() {
			ticking = false;
			var y = window.scrollY || window.pageYOffset || 0;
			if (y > header.offsetHeight + header.offsetTop)
				return;
			for (var i = 0; i < layers.length; i++)
				if (layers[i].el)
					layers[i].el.style.transform = 'translate3d(0,' + (y * layers[i].depth).toFixed(1) + 'px,0)';
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(move);
			}
		}, { passive: true });
	}

	/* ------------------------------------------------ Back to the viewpoint */
	function setupLeap() {
		var leap = document.querySelector('.alt_leap');
		if (!leap)
			return;

		var ticking = false;
		function check() {
			ticking = false;
			leap.classList.toggle('alt_leap_on', (window.scrollY || window.pageYOffset || 0) > 700);
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(check);
			}
		}, { passive: true });

		leap.addEventListener('click', function (e) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
			var target = document.getElementById('top');
			if (target)
				window.setTimeout(function () { target.focus({ preventScroll: true }); }, reduceMotion ? 0 : 600);
		});

		check();
	}

	function start() {
		setupBanner();
		setupEagleVision();
		setupSync();
		setupParallax();
		setupLeap();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
