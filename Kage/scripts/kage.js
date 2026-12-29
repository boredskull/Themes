/*!
 * Kage, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see LICENSE.txt.
 * The season picker, the menu's "More", the paper screens and the incense.
 */
(function () {
	'use strict';

	var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* The garden's season and the light in the house. */
	function seasons() {
		var box = document.getElementById('kg_seasons');
		if (!box)
			return;

		var button = box.querySelector('.kg_seasons_button'), panel = document.getElementById('kg_choices');

		function mark() {
			panel.querySelectorAll('button').forEach(function (item) {
				item.setAttribute('aria-pressed', window.kage[item.getAttribute('data-what')] === item.getAttribute('data-set') ? 'true' : 'false');
			});
		}
		function open(show) {
			panel.hidden = !show;
			button.setAttribute('aria-expanded', show ? 'true' : 'false');
		}

		button.addEventListener('click', function () {
			open(panel.hidden);
		});
		document.addEventListener('click', function (event) {
			if (!box.contains(event.target))
				open(false);
		});
		box.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				open(false);
				button.focus();
			}
		});
		panel.addEventListener('click', function (event) {
			var item = event.target.closest('button');
			if (!item)
				return;

			var what = item.getAttribute('data-what'), choice = item.getAttribute('data-set');
			window.kage[what] = choice;
			window.kage.apply();
			mark();

			if (box.getAttribute('data-save') === '1') {
				window.smf_setThemeOption('kg_' + what, choice, null, window.smf_session_id, window.smf_session_var);
				choice = 'auto';
			}
			try {
				if (choice === 'auto')
					window.localStorage.removeItem('kg_' + what);
				else
					window.localStorage.setItem('kg_' + what, choice);
			} catch (e) {}
		});
		mark();
	}

	/* One row, always: whatever does not fit goes into "More". */
	function menu() {
		var rail = document.getElementById('kg_noren'),
			list = rail && rail.querySelector('.menu_nav');
		if (!list)
			return;

		var more = document.createElement('li'), link = document.createElement('a'), word = document.createElement('span'), rest = document.createElement('ul');
		more.className = 'subsections kg_more';
		link.href = '#';
		link.setAttribute('aria-haspopup', 'true');
		word.className = 'textmenu';
		word.textContent = rail.getAttribute('data-more');
		link.appendChild(word);
		more.appendChild(link);
		more.appendChild(rest);
		// It stays in the list, hidden, because SMF's menu script keeps track of what is there.
		more.hidden = true;
		list.appendChild(more);
		link.addEventListener('click', function (event) {
			event.preventDefault();
		});

		function fit() {
			while (rest.firstElementChild)
				list.insertBefore(rest.firstElementChild, more);
			more.hidden = true;
			if (window.matchMedia('(max-width: 560px)').matches)
				return;

			var look = window.getComputedStyle(list), gap = parseFloat(look.columnGap) || 0,
				room = list.clientWidth - parseFloat(look.paddingLeft) - parseFloat(look.paddingRight) + gap, items = Array.prototype.slice.call(list.children).filter(function (item) {
				return item !== more;
			}), used = 0;
			items.forEach(function (item) {
				used += item.offsetWidth + gap;
			});
			if (used <= room)
				return;

			more.hidden = false;
			used += more.offsetWidth + gap;
			while (used > room && items.length > 1) {
				var last = items.pop();
				used -= last.offsetWidth + gap;
				rest.insertBefore(last, rest.firstChild);
			}
		}

		fit();
		window.addEventListener('resize', fit);
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(fit);

	}

	/* Each room's screens are drawn back the first time it comes into view. */
	function rooms() {
		var floors = document.querySelectorAll('.kg_room .kg_floor');
		if (still || !floors.length || !('IntersectionObserver' in window))
			return;

		var watch = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting)
					return;
				watch.unobserve(entry.target);
				window.setTimeout(function () {
					entry.target.classList.remove('kg_closed');
				}, 260);
			});
		}, {rootMargin: '0px 0px -18% 0px'});

		floors.forEach(function (floor) {
			floor.classList.add('kg_closed');
			// Make sure the closed screens are drawn before they start to move.
			void floor.offsetWidth;
			floor.classList.add('kg_sliding');
			watch.observe(floor);
		});
		// Nobody should have to wait for a door: tabbing into a room opens it at once.
		document.addEventListener('focusin', function (event) {
			var floor = event.target.closest && event.target.closest('.kg_closed');
			if (floor)
				floor.classList.remove('kg_closed');
		});
	}

	/* The shadows on the paper. Yours goes where your pointer goes, and people who have
	   come or gone since you last looked at this page are seen doing it. */
	function company() {
		var paper = document.getElementById('kg_company'), you = document.getElementById('kg_you');
		if (!paper || !you)
			return;

		var last = null, waiting = false, x = 0;
		window.addEventListener('pointermove', function (event) {
			x = event.clientX;
			if (waiting)
				return;
			waiting = true;
			window.requestAnimationFrame(function () {
				waiting = false;
				var box = paper.getBoundingClientRect(), at = Math.min(97, Math.max(3, (x - box.left) / box.width * 100));
				you.style.setProperty('--at', at.toFixed(2) + '%');
				if (last !== null && Math.abs(x - last) > 5)
					you.style.setProperty('--face', x > last ? 1 : -1);
				if (last === null || Math.abs(x - last) > 5)
					last = x;
				you.classList.add('kg_walked');
			});
		}, {passive: true});

		var key = 'kg_here_' + window.location.search.replace(/\.(msg|new)?[0-9]*.*$/, ''), now = {}, before = null, list = you.parentNode;
		paper.querySelectorAll('.kg_guest').forEach(function (item) {
			now[item.getAttribute('data-member')] = item.querySelector('.kg_figure_shadow').className;
		});
		try {
			before = JSON.parse(window.sessionStorage.getItem(key));
			window.sessionStorage.setItem(key, JSON.stringify(now));
		} catch (e) {}
		if (!before || still)
			return;

		paper.querySelectorAll('.kg_guest').forEach(function (item) {
			if (!(item.getAttribute('data-member') in before))
				item.classList.add('kg_arrives');
		});
		Object.keys(before).slice(0, 6).forEach(function (member) {
			if (member in now)
				return;
			var item = document.createElement('li'), shadow = document.createElement('span');
			item.className = 'kg_leaves';
			item.setAttribute('aria-hidden', 'true');
			// Only our own class names go back on the page.
			shadow.className = String(before[member]).replace(/[^a-z0-9_ ]/g, '');
			item.appendChild(shadow);
			list.insertBefore(item, you);
			item.addEventListener('animationend', function (event) {
				if (event.target === item)
					item.remove();
			});
		});
	}

	/* A stick of incense burns down as a topic is read. */
	function incense() {
		var letters = document.querySelector('.kg_letters');
		if (!letters)
			return;

		var stick = document.createElement('span'), waiting = false;
		stick.className = 'kg_incense';
		stick.setAttribute('aria-hidden', 'true');
		stick.innerHTML = '<i class="kg_incense_stick"><i class="kg_incense_smoke"></i></i><i class="kg_incense_bowl"></i>';
		document.body.appendChild(stick);

		function burn() {
			waiting = false;
			var box = letters.getBoundingClientRect(), height = window.innerHeight,
				read = Math.min(1, Math.max(0, (height * 0.6 - box.top) / Math.max(1, box.height - height * 0.3)));
			stick.style.setProperty('--left', (1 - read).toFixed(3));
			stick.classList.toggle('kg_lit', box.top < height * 0.8 && box.bottom > height * 0.2);
			stick.classList.toggle('kg_spent', read > 0.985);
		}
		window.addEventListener('scroll', function () {
			if (!waiting) {
				waiting = true;
				window.requestAnimationFrame(burn);
			}
		}, {passive: true});
		window.addEventListener('resize', burn);
		burn();
	}

	seasons();
	menu();
	company();
	rooms();
	incense();
})();
