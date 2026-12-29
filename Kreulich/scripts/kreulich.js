/*!
 * Kreulich 1.0.1 - https://boredskull.net
 * Copyright (c) 2026 BoredSkull. ISC licence, see LICENSE.txt.
 *
 * The cage, the winding wheel, the depth gauge, and a menu that keeps to one row.
 */
(function () {
	'use strict';

	var root = document.documentElement,
		wrapper = document.getElementById('wrapper'),
		cage = document.getElementById('kr_cage'),
		waiting = false;

	// How far down are we? The cage, the wheel and the gauge all follow the same cable.
	function wind() {
		waiting = false;

		var y = window.pageYOffset || 0,
			reach = root.scrollHeight - window.innerHeight,
			depth = reach > 0 ? Math.min(1, Math.max(0, y / reach)) : 0;

		root.style.setProperty('--kr-depth', (-135 + depth * 270) + 'deg');
		root.classList.toggle('kr_at_top', y < 80);
		root.style.setProperty('--kr-turn', (y * 0.6) + 'deg');

		if (cage && wrapper)
			cage.style.transform = 'translateY(' + Math.round(depth * (wrapper.offsetHeight - cage.offsetHeight)) + 'px)';
	}

	function follow() {
		if (!waiting) {
			waiting = true;
			window.requestAnimationFrame(wind);
		}
	}

	window.addEventListener('scroll', follow, {passive: true});
	window.addEventListener('resize', follow);
	window.addEventListener('load', follow);

	// Posts: gather the small print about a member onto one line, under their name.
	// Mods that add lines to .user_info are picked up too.
	function letterheads(scope) {
		[].forEach.call(scope.querySelectorAll('#forumposts .poster .user_info'), function (list) {
			if (list.querySelector('.kr_meta'))
				return;

			var line = document.createElement('li'), inner = document.createElement('ul');
			inner.className = 'kr_meta';
			[].slice.call(list.children).forEach(function (item) {
				if (!item.classList.contains('avatar'))
					inner.appendChild(item);
			});
			line.appendChild(inner);
			list.appendChild(line);
		});
	}

	// After a change of shift, tidy the address, so a copied link doesn't change it again or carry the session.
	if (window.history.replaceState && /[?;&]kr_shift=/.test(window.location.search)) {
		var tidy = window.location.search.replace(/[;&]?kr_shift=.*$/, '');
		window.history.replaceState(null, '', window.location.pathname + (tidy.length > 1 ? tidy : '') + window.location.hash);
	}

	// The main menu: what doesn't fit moves under "More", and comes back when there's room.
	var nav = document.querySelector('#main_menu .menu_nav'),
		more = nav && nav.querySelector('.kr_more'),
		drawer = more && more.querySelector('ul');

	function tidyMenu() {
		if (!more)
			return;

		while (drawer.firstElementChild)
			nav.insertBefore(drawer.firstElementChild, more);
		more.hidden = true;

		if (window.matchMedia('(max-width: 560px)').matches)
			return;

		function tooWide() {
			var last = more.hidden ? more.previousElementSibling : more;
			return last && last.offsetLeft + last.offsetWidth > nav.clientWidth + 1;
		}

		if (!tooWide())
			return;

		more.hidden = false;
		while (tooWide() && more.previousElementSibling)
			drawer.insertBefore(more.previousElementSibling, drawer.firstElementChild);
	}

	if (more) {
		more.firstElementChild.addEventListener('click', function (event) {
			event.preventDefault();
		});
		window.addEventListener('resize', tidyMenu);
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(tidyMenu);
	}

	letterheads(document);
	tidyMenu();
	wind();
})();
