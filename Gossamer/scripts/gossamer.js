/**
 * Gossamer for SMF 2.1
 *
 * Keeps the menus on one row, runs the Loom, folds board details and lowers
 * the skull on its thread. Without JavaScript the forum works as SMF's own
 * templates do.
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

	var doc = document;
	var root = doc.documentElement;
	var data = window.gs_data || {};

	function save(key, value) {
		try {
			window.localStorage.setItem('gs_' + key, value);
		} catch (e) {}
	}

	// Members' choices are saved to their profile, through SMF's own jsoption action.
	function saveOption(name, value, done) {
		var ping = new Image();
		ping.onload = ping.onerror = done || null;
		ping.src = smf_prepareScriptUrl(smf_scripturl) + 'action=jsoption;var=' + name + ';val=' + value +
			';' + smf_session_var + '=' + smf_session_id + (data.theme ? ';th=' + data.theme : '') + ';time=' + Date.now();
	}

	// The page is all here now, so the browser's bar can be matched.
	if (window.gs_tone)
		window.gs_tone();

	// After a change of silk, tidy the address, so a copied link doesn't change it for someone else.
	if (window.history.replaceState && /[?;&]variant=/.test(window.location.search)) {
		var tidy = window.location.search.replace(/([?;&])variant=[a-z]+[;&]?/, '$1').replace(/[?;&]+$/, '');
		window.history.replaceState(null, '', window.location.pathname + tidy + window.location.hash);
	}

	/* ------------------------------------------------------------------
	   The main menu and the top links each stay on one row: what does
	   not fit goes under More.
	   ------------------------------------------------------------------ */
	function oneRow(list, stackBelow, after) {
		if (!list)
			return;

		var items = Array.prototype.slice.call(list.children);
		var more = doc.createElement('li');
		var button = doc.createElement('a');
		var inner = doc.createElement('ul');

		more.className = 'gs_more subsections';
		button.href = '#';
		button.textContent = data.more || '';
		button.setAttribute('aria-haspopup', 'true');
		button.addEventListener('click', function (e) {
			e.preventDefault();
		});
		more.appendChild(button);
		more.appendChild(inner);

		function layout() {
			items.forEach(function (item) {
				list.appendChild(item);
			});
			if (more.parentNode)
				list.removeChild(more);

			if (window.innerWidth > stackBelow && list.scrollWidth > list.clientWidth + 1) {
				list.appendChild(more);
				for (var i = items.length - 1; i > 0 && list.scrollWidth > list.clientWidth + 1; i--)
					inner.insertBefore(items[i], inner.firstChild);
			}

			if (after)
				after();
		}

		var timer = null;
		layout();
		window.addEventListener('resize', function () {
			clearTimeout(timer);
			timer = setTimeout(layout, 120);
		});
		if (doc.fonts && doc.fonts.ready)
			doc.fonts.ready.then(layout);
	}

	// The bird sits on the line, so it needs to know how far the line hangs there.
	function settleBird() {
		var bar = doc.querySelector('.gs_bar');
		var item = doc.querySelector('#main_menu .menu_nav > li > a.active');

		if (!bar || !item)
			return;

		var line = bar.getBoundingClientRect();
		var place = item.getBoundingClientRect();
		var along = Math.max(0, Math.min(1, ((root.dir === 'rtl' ? place.left : place.right) - 5 - line.left - 24) / (line.width - 48)));

		item.style.setProperty('--gs-wire', (46 * along * (1 - along)).toFixed(1) + 'px');
	}

	oneRow(doc.querySelector('#main_menu .menu_nav'), 720, settleBird);
	oneRow(doc.querySelector('.gs_top_links'), 0);

	/* ------------------------------------------------------------------
	   The Loom
	   ------------------------------------------------------------------ */
	var loom = doc.querySelector('.gs_loom');

	// Lift the panel if it would run off the bottom of the window.
	if (loom)
		loom.addEventListener('toggle', function () {
			var panel = loom.querySelector('.gs_loom_panel');

			panel.style.removeProperty('--gs-lift');
			if (loom.open && window.innerWidth > 720) {
				var over = panel.getBoundingClientRect().bottom - window.innerHeight + 12;
				if (over > 0)
					panel.style.setProperty('--gs-lift', -Math.ceil(over) + 'px');
			}
		});

	function showChoices() {
		Array.prototype.forEach.call(doc.querySelectorAll('[data-gs-set]'), function (button) {
			button.setAttribute('aria-pressed', String(root.getAttribute('data-gs-' + button.getAttribute('data-gs-set')) === button.getAttribute('data-gs-value')));
		});
	}
	showChoices();

	doc.addEventListener('click', function (e) {
		var button = e.target.closest('[data-gs-set]');
		var silk = e.target.closest('[data-gs-variant]');

		if (button) {
			var key = button.getAttribute('data-gs-set');
			var value = button.getAttribute('data-gs-value');

			root.setAttribute('data-gs-' + key, value);
			window.gs_tone();
			showChoices();

			if (data.member)
				saveOption('gs_' + key, value);
			else
				save(key, value);
		}
		else if (silk) {
			e.preventDefault();

			var variant = silk.getAttribute('data-gs-variant');
			var here = window.location.href.split('#')[0].replace(/([;&?])variant=[a-z]+/, '$1').replace(/[;&?]+$/, '');
			var there = here + (here.indexOf('?') > -1 ? ';' : '?') + 'variant=' + variant;

			// SMF remembers a silk from the address for the whole visit, over the one saved in the profile.
			// Members' silks are only ever saved, and the extra word clears one remembered from before.
			if (data.member)
				saveOption('theme_variant', variant + ';variant=saved', function () {
					window.location.href = here;
				});
			else
				window.location.href = there;
		}
		else if (loom && loom.open && !loom.contains(e.target))
			loom.open = false;
	});

	doc.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && loom && loom.open) {
			loom.open = false;
			loom.querySelector('summary').focus();
		}
	});

	/* ------------------------------------------------------------------
	   Board details: last posts, numbers and sub-boards
	   ------------------------------------------------------------------ */
	var toggle = doc.getElementById('gs_details_toggle');

	if (toggle) {
		var showToggle = function () {
			toggle.setAttribute('aria-pressed', String(root.getAttribute('data-gs-details') !== 'folded'));
		};
		showToggle();

		toggle.addEventListener('click', function () {
			var state = root.getAttribute('data-gs-details') === 'folded' ? 'open' : 'folded';
			root.setAttribute('data-gs-details', state);
			save('details', state);
			showToggle();
		});
	}

	/* ------------------------------------------------------------------
	   The skull on its thread: how far down it hangs is how far you have read
	   ------------------------------------------------------------------ */
	var skull = doc.querySelector('.gs_dangler');

	if (skull) {
		var waiting = false;
		var hang = function () {
			var room = root.scrollHeight - window.innerHeight;
			var read = room > 0 ? Math.min(1, window.pageYOffset / room) : 0;

			waiting = false;
			skull.style.setProperty('--gs-read', read.toFixed(4));
			skull.classList.toggle('gs_out', window.pageYOffset > 160);
			skull.classList.toggle('gs_awake', read > 0.985);
		};
		var ask = function () {
			if (!waiting) {
				waiting = true;
				window.requestAnimationFrame(hang);
			}
		};

		window.addEventListener('scroll', ask, { passive: true });
		window.addEventListener('resize', ask);
		hang();

		skull.addEventListener('click', function (e) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
		});
	}
})();
