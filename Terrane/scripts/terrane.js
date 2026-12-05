/*
 * Terrane - a living, layered map theme for SMF 2.1
 * The survey mode switch, the compass, the trail map and tethered quotes.
 * All visible text comes from the templates (and so from the language file).
 *
 * Copyright 2026 BoredSkull, ISC licence (see LICENSE.txt).
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Survey mode switch: auto -> day -> night -> auto. */
	function setupMode() {
		var button = document.getElementById('t_mode');
		if (!button)
			return;

		var order = ['auto', 'light', 'dark'];
		var label = button.querySelector('.t_mode_label');

		function current() {
			var m = root.getAttribute('data-mode');
			return m === 'light' || m === 'dark' ? m : 'auto';
		}

		function show(mode) {
			if (label)
				label.textContent = button.getAttribute('data-mode-' + mode) || mode;
			button.setAttribute('aria-label', button.getAttribute('title') + ': ' + (button.getAttribute('data-mode-' + mode) || mode));
		}

		show(current());

		button.addEventListener('click', function () {
			var next = order[(order.indexOf(current()) + 1) % order.length];

			if (next === 'auto')
				root.removeAttribute('data-mode');
			else
				root.setAttribute('data-mode', next);

			try {
				window.localStorage.setItem('terrane_mode', next);
			} catch (e) {}

			show(next);
		});
	}

	/* Compass: the needle turns to face the pointer. */
	function setupCompass() {
		var compass = document.querySelector('.t_compass');
		if (!compass || reduceMotion || !window.matchMedia('(hover: hover)').matches)
			return;

		var pending = false, x = 0, y = 0, turns = 0, last = 0;

		function update() {
			pending = false;
			var box = compass.getBoundingClientRect();
			var angle = Math.atan2(x - (box.left + box.width / 2), (box.top + box.height / 2) - y) * 180 / Math.PI;

			// Keep turning the short way round, so the needle never spins back through 360.
			var delta = angle - last;
			if (delta > 180)
				turns -= 360;
			else if (delta < -180)
				turns += 360;
			last = angle;

			compass.style.setProperty('--t-heading', (angle + turns).toFixed(1) + 'deg');
		}

		window.addEventListener('pointermove', function (e) {
			x = e.clientX;
			y = e.clientY;
			if (!pending) {
				pending = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });
	}

	/* The trail map: one mark per waypoint, sized by how long the post is. */
	function setupMinimap() {
		var map = document.getElementById('t_minimap');
		if (!map)
			return;

		var list = map.querySelector('.t_minimap_list');
		var posts = document.querySelectorAll('#forumposts .t_waypoint');
		if (!list || posts.length < 2)
			return;

		var links = {};

		Array.prototype.forEach.call(posts, function (post) {
			var body = post.querySelector('.inner');
			var size = body ? body.textContent.length : 0;
			var isHead = post.classList.contains('t_is_trailhead');
			var item = document.createElement('li');
			var link = document.createElement('a');
			var tip = document.createElement('span');

			link.href = '#' + post.id;
			link.className = (size < 400 ? 't_mm_s' : (size < 1400 ? 't_mm_m' : 't_mm_l')) + (isHead ? ' t_mm_th' : '');

			tip.className = 't_mm_tip';
			tip.textContent = (isHead ? map.getAttribute('data-trailhead') : map.getAttribute('data-waypoint') + ' ' + post.getAttribute('data-waypoint')) + ' · ' + (post.getAttribute('data-poster') || '');
			link.setAttribute('aria-label', tip.textContent);

			link.appendChild(tip);
			item.appendChild(link);
			list.appendChild(item);
			links[post.id] = link;
		});

		map.classList.add('t_ready');

		if (!('IntersectionObserver' in window))
			return;

		var here = null;
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting)
					return;
				if (here)
					here.classList.remove('t_mm_here');
				here = links[entry.target.id] || null;
				if (here)
					here.classList.add('t_mm_here');
			});
		}, { rootMargin: '-45% 0px -50% 0px' });

		Array.prototype.forEach.call(posts, function (post) {
			observer.observe(post);
		});
	}

	/* Tethered quotes: a quote from a waypoint on this page is tied back to it. */
	function setupTethers() {
		var map = document.getElementById('t_minimap');
		var label = map ? map.getAttribute('data-from') : '';
		var headLabel = map ? map.getAttribute('data-trailhead') : '';
		var cites = document.querySelectorAll('#forumposts .t_waypoint blockquote > cite > a[href*="#msg"]');

		Array.prototype.forEach.call(cites, function (cite) {
			var match = /#msg(\d+)/.exec(cite.getAttribute('href'));
			var target = match ? document.getElementById('msg' + match[1]) : null;
			if (!target || !target.classList.contains('t_waypoint'))
				return;

			var quote = cite.parentNode.parentNode;
			var tag = document.createElement('a');

			tag.className = 't_tether_tag';
			tag.href = '#' + target.id;
			tag.textContent = target.classList.contains('t_is_trailhead') ? headLabel : label + ' ' + target.getAttribute('data-waypoint');

			quote.classList.add('t_tethered');
			cite.parentNode.insertAdjacentElement('afterend', tag);

			tag.addEventListener('mouseenter', function () {
				target.classList.add('t_wp_focus');
			});
			tag.addEventListener('mouseleave', function () {
				target.classList.remove('t_wp_focus');
			});
		});
	}

	function start() {
		setupMode();
		setupCompass();
		setupMinimap();
		setupTethers();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
