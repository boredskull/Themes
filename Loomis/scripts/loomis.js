/*
 * Loomis 1.0.0 by BoredSkull (https://boredskull.net), ISC licence.
 *
 * - The mode switch (auto, light, dark), remembered in this browser.
 * - The accent picker: saves the variant to the member's profile, then reloads in it.
 * - The capsule header condenses once the page scrolls.
 * - The board index spotlight: the stage follows the board you point at or tab to.
 * - A soft light follows the pointer across board cards and topics.
 * - Glide: the board or topic you open morphs into the next page's heading,
 *   and back again, using cross-document view transitions where the browser has them.
 * - A reading-progress fallback for browsers without scroll-driven animations.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var store = {
		set: function (key, value) { try { window.sessionStorage.setItem(key, value); } catch (e) {} }
	};

	/* ------------------------------------------------ Mode switch */
	function setupMode() {
		var button = document.getElementById('l_mode');
		if (!button)
			return;

		var order = ['auto', 'light', 'dark'];
		var label = button.querySelector('.l_mode_label');

		function show(mode) {
			root.setAttribute('data-l-mode', mode);
			button.setAttribute('data-current', mode);
			if (label)
				label.textContent = button.getAttribute('data-mode-' + mode) || mode;
		}

		show(root.getAttribute('data-l-mode') || 'auto');

		button.addEventListener('click', function () {
			var next = order[(order.indexOf(root.getAttribute('data-l-mode') || 'auto') + 1) % order.length];
			root.classList.add('l_mode_shift');
			show(next);
			try { window.localStorage.setItem('loomis_mode', next); } catch (e) {}
			window.setTimeout(function () { root.classList.remove('l_mode_shift'); }, 450);
		});
	}

	/* ------------------------------------------------ Accent picker */
	function setupAccents() {
		var group = document.querySelector('.l_accents');
		if (!group)
			return;

		group.addEventListener('click', function (e) {
			var swatch = e.target.closest('.l_accent');
			if (!swatch || e.metaKey || e.ctrlKey || e.shiftKey)
				return;

			e.preventDefault();
			var variant = swatch.getAttribute('data-variant');

			group.querySelectorAll('.l_accent').forEach(function (el) {
				el.classList.toggle('l_accent_on', el === swatch);
			});

			// This page, with SMF's variant parameter (applies for this visit straight away).
			var url = window.location.href.split('#')[0].replace(/[;&?]variant=[^;&]*/g, '');
			url += (url.indexOf('?') === -1 ? '?' : ';') + 'variant=' + encodeURIComponent(variant);

			function go() {
				window.location.href = url;
			}

			// Members: save it as their theme option too, the same way SMF's own scripts do.
			if (typeof smf_member_id !== 'undefined' && smf_member_id > 0 && typeof smf_scripturl !== 'undefined' && window.fetch) {
				var save = smf_scripturl + (smf_scripturl.indexOf('?') === -1 ? '?' : ';') + 'action=jsoption;var=theme_variant;val=' + encodeURIComponent(variant) + ';' + smf_session_var + '=' + smf_session_id + ';time=' + Date.now();
				fetch(save, { credentials: 'same-origin' }).then(go, go);
			}
			else
				go();
		});
	}

	/* ------------------------------------------------ Capsule */
	function setupCapsule() {
		var ticking = false;

		function update() {
			ticking = false;
			root.classList.toggle('l_scrolled', window.scrollY > 24);
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		update();
	}

	/* ------------------------------------------------ Spotlight */
	function setupSpotlight() {
		var spots = document.querySelectorAll('.l_spot');

		function activate(row) {
			if (!row || row.classList.contains('l_on'))
				return;

			var spot = row.parentNode;
			var current = spot.querySelector(':scope > .l_row.l_on');
			if (current)
				current.classList.remove('l_on');
			row.classList.add('l_on');
			place(spot, row);
		}

		// Move the highlight to the row, and size the panel to fit the stage's content.
		function place(spot, row) {
			spot.style.setProperty('--l-spot-y', row.offsetTop + 'px');
			spot.style.setProperty('--l-spot-h', row.offsetHeight + 'px');

			var stage = row.querySelector('.l_stage');
			if (stage && stage.lastElementChild) {
				var style = window.getComputedStyle(stage);
				var end = stage.lastElementChild.offsetTop + stage.lastElementChild.offsetHeight + parseFloat(style.paddingBottom || 0) + 2;
				spot.style.setProperty('--l-stage-h', Math.ceil(end) + 'px');
			}
		}

		Array.prototype.forEach.call(spots, function (spot) {
			var on = spot.querySelector(':scope > .l_row.l_on');
			if (on)
				place(spot, on);
			spot.classList.add('l_spot_live');

			spot.addEventListener('pointerover', function (e) {
				if (e.pointerType === 'mouse' || e.pointerType === 'pen')
					activate(e.target.closest('.l_spot > .l_row'));
			});
			spot.addEventListener('focusin', function (e) {
				activate(e.target.closest('.l_spot > .l_row'));
			});
			// A tap on the row (not on a link) brings it into the spotlight.
			spot.addEventListener('click', function (e) {
				if (!e.target.closest('a'))
					activate(e.target.closest('.l_spot > .l_row'));
			});
		});

		function replace() {
			Array.prototype.forEach.call(document.querySelectorAll('.l_spot > .l_row.l_on'), function (row) {
				place(row.parentNode, row);
			});
		}

		// Fonts arriving can change heights.
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(replace);

		window.addEventListener('resize', function () {
			Array.prototype.forEach.call(document.querySelectorAll('.l_spot > .l_row.l_on'), function (row) {
				place(row.parentNode, row);
			});
		});
	}

	/* ------------------------------------------------ Pointer light */
	function setupLight() {
		if (!window.matchMedia || !window.matchMedia('(hover: hover)').matches)
			return;

		document.addEventListener('pointermove', function (e) {
			var card = e.target.closest ? e.target.closest('.l_card, .l_topic') : null;
			if (!card)
				return;

			var box = card.getBoundingClientRect();
			card.style.setProperty('--l-x', Math.round(e.clientX - box.left) + 'px');
			card.style.setProperty('--l-y', Math.round(e.clientY - box.top) + 'px');
		}, { passive: true });
	}

	/* ------------------------------------------------ Glide (view transitions) */
	var pending = null;

	// The link inside a board card or topic row that we morph from.
	function glideSource(link) {
		var card = link.closest('.l_card, .l_row');
		if (card && link.matches('.info .subject'))
			return { el: link, sel: '#' + link.id };

		// From the spotlight stage, the big title glides into the board heading.
		var stage = link.closest('.l_stage');
		if (stage) {
			var title = stage.querySelector('.l_stage_title a');
			return title ? { el: title, sel: '#' + title.id } : null;
		}

		var topic = link.closest('.l_topic');
		if (topic && link.closest('.message_index_title')) {
			var holder = link.closest('[id^="msg_"]');
			return holder ? { el: holder, sel: '#' + holder.id } : null;
		}

		return null;
	}

	function hero() {
		return document.querySelector('.l_hero .display_title');
	}

	function setupGlide() {
		document.addEventListener('click', function (e) {
			var link = e.target.closest ? e.target.closest('a[href]') : null;
			pending = null;

			if (!link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey)
				return;

			pending = glideSource(link);
		});

		// Leaving this page: name the thing that was clicked, so it morphs into the next heading.
		window.addEventListener('pageswap', function (e) {
			if (!e.viewTransition || !pending)
				return;

			var h = hero();
			if (h)
				h.style.viewTransitionName = 'none';

			pending.el.style.viewTransitionName = 'l-hero';
			store.set('loomis_glide', JSON.stringify({ url: window.location.href, sel: pending.sel }));
		});

		// Arriving back on a list is handled in loomis_mode.js, which runs before the first paint.

		// Coming back from the browser's page cache: clear any names left from leaving.
		window.addEventListener('pageshow', function (e) {
			if (!e.persisted)
				return;

			var named = document.querySelectorAll('[style*="view-transition-name"]');
			for (var i = 0; i < named.length; i++)
				named[i].style.viewTransitionName = '';
		});
	}

	/* ------------------------------------------------ Reading progress fallback */
	function setupProgress() {
		if (!document.getElementById('l_progress') || !document.getElementById('forumposts'))
			return;

		if (window.CSS && CSS.supports && CSS.supports('animation-timeline', 'scroll()'))
			return;

		root.classList.add('l_progress_js');

		var ticking = false;
		function update() {
			ticking = false;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			root.style.setProperty('--l-progress', max > 0 ? Math.min(1, window.scrollY / max).toFixed(4) : '0');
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
		setupAccents();
		setupCapsule();
		setupSpotlight();
		setupLight();
		setupProgress();
	}

	// Glide listens for pageswap, so it is set up straight away.
	setupGlide();

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
