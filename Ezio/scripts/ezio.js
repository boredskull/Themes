/**
 * Ezio — an SMF 2.1 theme by BoredSkull (https://boredskull.net)
 * Copyright (c) 2026 BoredSkull. ISC licence, see license.txt.
 *
 * - Carnevale: Venice by night, with everything new lit by lanterns. Remembered in this browser,
 *   and greeted with a little confetti.
 * - Feathers: on the board index, how many boards you have read; in a topic, how far you have read,
 *   with a line of ink across the top of the page.
 * - The drawing of Florence drifts a little as you scroll.
 * - The wax seal in the corner takes you back up to the rooftops.
 * - The arcade stays on one row: tabs that do not fit move into a final "More" arch.
 *
 * Every word shown comes from the theme's language file, through data attributes.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var storageKey = 'ezio_carnevale';

	function store(on) {
		try {
			if (on)
				localStorage.setItem(storageKey, '1');
			else
				localStorage.removeItem(storageKey);
		} catch (e) {}
	}

	function onScroll(fn) {
		var ticking = false;
		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(function () {
					ticking = false;
					fn();
				});
			}
		}, { passive: true });
	}

	/* ------------------------------------------------ The arcade on one row */
	function setupArcade() {
		var nav = document.querySelector('.ez_loggia');
		var menu = document.querySelector('#main_menu .dropmenu');
		if (!nav || !menu)
			return;

		var more = document.createElement('li');
		more.className = 'subsections ez_more';
		var moreLink = document.createElement('a');
		moreLink.href = '#';
		moreLink.setAttribute('aria-haspopup', 'true');
		var moreText = document.createElement('span');
		moreText.className = 'textmenu';
		moreText.textContent = nav.getAttribute('data-more-label') || '';
		moreLink.appendChild(moreText);
		moreLink.addEventListener('click', function (e) {
			e.preventDefault();
		});
		var list = document.createElement('ul');
		more.appendChild(moreLink);
		more.appendChild(list);

		function widthOfTabs() {
			var total = 0;
			for (var i = 0; i < menu.children.length; i++)
				total += menu.children[i].getBoundingClientRect().width;
			return total;
		}

		function fit() {
			// Put every tab back where it was, in order.
			while (list.firstChild)
				menu.appendChild(list.firstChild);
			if (more.parentNode)
				menu.removeChild(more);
			moreLink.classList.remove('active');

			// On phones SMF's popup menu shows everything.
			if (window.innerWidth <= 560)
				return;

			var room = menu.clientWidth - 2;
			if (widthOfTabs() <= room)
				return;

			menu.appendChild(more);
			var tabs = [];
			for (var i = 0; i < menu.children.length; i++)
				if (menu.children[i] !== more)
					tabs.push(menu.children[i]);

			// Move tabs from the end into "More" until the row fits. The first tab always stays.
			while (widthOfTabs() > room && tabs.length > 1)
				list.insertBefore(tabs.pop(), list.firstChild);

			if (list.querySelector('a.active'))
				moreLink.classList.add('active');
		}

		var timer = null;
		window.addEventListener('resize', function () {
			window.clearTimeout(timer);
			timer = window.setTimeout(fit, 120);
		});
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(fit);
		fit();
	}

	/* ------------------------------------------------ Carnevale */
	function confetti(fromX) {
		var box = document.getElementById('ez_confetti');
		if (!box || reduceMotion)
			return;

		var colours = ['#e2b552', '#c43b2f', '#ffe2a0', '#5fa3c7', '#f4ead6', '#8e1b1b'];
		for (var i = 0; i < 46; i++) {
			var bit = document.createElement('span');
			bit.className = 'ez_bit';
			bit.style.left = (fromX + (Math.random() - 0.5) * 420) + 'px';
			bit.style.background = colours[i % colours.length];
			bit.style.setProperty('--ez-dx', ((Math.random() - 0.5) * 260).toFixed(0) + 'px');
			bit.style.setProperty('--ez-r', (360 + Math.random() * 720).toFixed(0) + 'deg');
			bit.style.setProperty('--ez-t', (1.8 + Math.random() * 1.6).toFixed(2) + 's');
			bit.style.animationDelay = (Math.random() * 0.35).toFixed(2) + 's';
			if (i % 3 === 0)
				bit.style.borderRadius = '50%';
			box.appendChild(bit);
		}
		window.setTimeout(function () {
			box.textContent = '';
		}, 4200);
	}

	function setupCarnevale() {
		var button = document.getElementById('ez_night_toggle');
		if (!button)
			return;

		function reflect() {
			var on = root.classList.contains('ez_night');
			button.setAttribute('aria-pressed', on ? 'true' : 'false');
			button.title = button.getAttribute(on ? 'data-label-on' : 'data-label-off') || '';
		}

		button.addEventListener('click', function () {
			var on = !root.classList.contains('ez_night');
			root.classList.toggle('ez_night', on);
			store(on);
			reflect();
			if (on) {
				var box = button.getBoundingClientRect();
				confetti(box.left + box.width / 2);
			}
		});

		reflect();
	}

	/* ------------------------------------------------ Feathers */
	function setupFeathers() {
		var tag = document.getElementById('ez_feathers');
		if (!tag)
			return;

		var value = tag.querySelector('.ez_feathers_value');
		var detail = tag.querySelector('.ez_feathers_detail');

		function show(text, note, full) {
			tag.hidden = false;
			value.textContent = text;
			if (detail)
				detail.textContent = note;
			tag.classList.toggle('ez_feathers_full', !!full);
		}

		// The board index: one feather for every board read.
		var codex = document.querySelector('.ez_codex');
		if (codex) {
			var icons = codex.querySelectorAll('.board_icon a');
			var total = 0, read = 0;

			for (var i = 0; i < icons.length; i++) {
				if (icons[i].classList.contains('board_redirect'))
					continue;
				total++;
				if (icons[i].classList.contains('board_off'))
					read++;
			}

			if (total > 0 && document.querySelector('#top_info #profile_menu_top'))
				show(read + ' / ' + total, tag.getAttribute('data-label-boards') || '', read === total);
			return;
		}

		// A topic: follow the reading with a line of ink.
		var posts = document.getElementById('forumposts');
		if (!posts)
			return;

		var ink = document.createElement('div');
		ink.className = 'ez_ink_line';
		ink.setAttribute('aria-hidden', 'true');
		document.body.appendChild(ink);

		var label = tag.getAttribute('data-label-topic') || '';

		function measure() {
			var box = posts.getBoundingClientRect();
			var span = box.height - window.innerHeight * 0.6;
			var done = span > 0 ? (window.innerHeight * 0.4 - box.top) / span : 1;
			done = Math.max(0, Math.min(1, done));
			ink.style.setProperty('--ez-read', done.toFixed(3));
			show(Math.round(done * 100) + '%', label, done >= 0.999);
		}

		onScroll(measure);
		window.addEventListener('resize', measure);
		measure();
	}

	/* ------------------------------------------------ The drawing drifts */
	function setupDrift() {
		if (reduceMotion)
			return;

		var header = document.getElementById('header');
		var drawing = header ? header.querySelector('.ez_florence') : null;
		var sun = header ? header.querySelector('.ez_sun') : null;
		if (!drawing)
			return;

		onScroll(function () {
			var y = window.scrollY || window.pageYOffset || 0;
			if (y > header.offsetTop + header.offsetHeight)
				return;
			drawing.style.transform = 'translate3d(0,' + (y * 0.22).toFixed(1) + 'px,0)';
			if (sun)
				sun.style.transform = 'translate3d(0,' + (y * 0.08).toFixed(1) + 'px,0)';
		});
	}

	/* ------------------------------------------------ Back to the rooftops */
	function setupUp() {
		var up = document.querySelector('.ez_up');
		if (!up)
			return;

		function check() {
			up.classList.toggle('ez_up_on', (window.scrollY || window.pageYOffset || 0) > 700);
		}

		onScroll(check);
		up.addEventListener('click', function (e) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
			var target = document.getElementById('top');
			if (target)
				window.setTimeout(function () { target.focus({ preventScroll: true }); }, reduceMotion ? 0 : 600);
		});
		check();
	}

	function start() {
		setupArcade();
		setupCarnevale();
		setupFeathers();
		setupDrift();
		setupUp();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
