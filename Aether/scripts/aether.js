/**
 * Aether for Simple Machines Forum 2.1
 *
 * Remembers what was chosen in the Customise panel, keeps the main menu on one row,
 * and closes open panels when you click elsewhere. Everything visual is done in CSS.
 *
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 */
(function () {
	'use strict';

	var controls = document.getElementById('ae_controls');
	if (controls)
		controls.addEventListener('change', function (event) {
			var input = event.target;
			var value = input.type === 'checkbox' ? (input.checked ? '1' : '0') : input.value;

			// The browser's own bar follows the appearance.
			if (input.name === 'ae_mode')
				document.querySelectorAll('meta[name="theme-color"]').forEach(function (bar) {
					var dark = value === 'dark' || (value === 'auto' && bar.media.indexOf('dark') !== -1);
					bar.content = dark ? '#1b1f26' : '#eaf1f8';
				});

			if (window.smf_member_id > 0) {
				smf_setThemeOption('aether_' + input.name.slice(3), value, controls.getAttribute('data-theme'), smf_session_id, smf_session_var);
				return;
			}

			// Guests keep everything in one cookie.
			var all = [];
			controls.querySelectorAll('input').forEach(function (item) {
				if (item.type === 'checkbox')
					all.push(item.name.slice(3) + '-' + (item.checked ? '1' : '0'));
				else if (item.checked)
					all.push(item.name.slice(3) + '-' + item.value);
			});
			document.cookie = 'aether=' + all.join('.') + ';path=/;max-age=31536000;samesite=lax';
		});

	// Panels close when you click outside them or press Escape.
	var panels = document.querySelectorAll('#ae_controls, #ae_search');
	document.addEventListener('click', function (event) {
		panels.forEach(function (panel) {
			if (panel.open && !panel.contains(event.target))
				panel.open = false;
		});
	});
	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape')
			panels.forEach(function (panel) {
				if (panel.open) {
					panel.open = false;
					panel.querySelector('summary').focus();
				}
			});
	});
	var search = document.getElementById('ae_search');
	if (search)
		search.addEventListener('toggle', function () {
			if (search.open)
				search.querySelector('input[type="search"]').focus();
		});

	// Menu entries that don't fit on the row move into a "More" menu, including ones that mods add.
	var menu = document.querySelector('#main_menu .menu_nav');
	if (menu && window.ResizeObserver) {
		var small = window.matchMedia('(max-width: 60rem)');
		var more = document.createElement('li');
		var link = document.createElement('a');
		var list = document.createElement('ul');
		more.className = 'subsections ae_more';
		more.hidden = true;
		link.href = '#';
		link.setAttribute('aria-haspopup', 'true');
		link.textContent = menu.getAttribute('data-more');
		link.addEventListener('click', function (event) {
			event.preventDefault();
		});
		more.append(link, list);
		menu.append(more);

		var fit = function () {
			while (list.firstElementChild)
				menu.insertBefore(list.firstElementChild, more);
			more.hidden = true;
			if (small.matches || menu.scrollWidth <= menu.clientWidth)
				return;
			more.hidden = false;
			while (menu.scrollWidth > menu.clientWidth && more.previousElementSibling)
				list.prepend(more.previousElementSibling);
		};
		var queued = 0;
		new ResizeObserver(function () {
			cancelAnimationFrame(queued);
			queued = requestAnimationFrame(fit);
		}).observe(menu.parentElement);
		if (document.fonts)
			document.fonts.ready.then(fit);
	}

	// The picture beside a post repeats the name's link, so keyboards and screen readers can pass over it.
	document.querySelectorAll('.poster .avatar > a').forEach(function (link) {
		link.tabIndex = -1;
		link.setAttribute('aria-hidden', 'true');
	});
})();
