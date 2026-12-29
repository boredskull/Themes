/*!
 * Medjay, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see LICENSE.txt.
 * The light switch, the torch and the menu's "More".
 */
(function () {
	'use strict';

	var root = document.documentElement, still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Daylight, the tomb, or whichever the hour calls for. */
	function light() {
		var box = document.getElementById('mj_light');
		if (!box)
			return;

		function mark() {
			box.querySelectorAll('button').forEach(function (item) {
				item.setAttribute('aria-pressed', item.getAttribute('data-set') === window.medjayLight.choice ? 'true' : 'false');
			});
		}

		box.addEventListener('click', function (event) {
			var item = event.target.closest('button');
			if (!item)
				return;

			var choice = item.getAttribute('data-set');
			window.medjayLight.apply(choice);
			mark();
			window.dispatchEvent(new Event('mj_light'));

			if (box.getAttribute('data-save') === '1') {
				window.smf_setThemeOption('mj_light', choice, null, window.smf_session_id, window.smf_session_var);
				choice = 'auto';
			}
			try {
				if (choice === 'auto')
					window.localStorage.removeItem('mj_light');
				else
					window.localStorage.setItem('mj_light', choice);
			} catch (e) {}
		});
		mark();
	}

	/* In the tomb the paintings only show where the torch falls. It follows the pointer, or hangs
	   in the middle of the screen where there is no pointer to follow. */
	function torch() {
		var paints = Array.prototype.slice.call(document.querySelectorAll('.mj_paint')),
			glow = document.createElement('span'),
			x = window.innerWidth / 2, y = window.innerHeight * 0.38, waiting = false, seen = new Set();

		glow.className = 'mj_torch';
		glow.setAttribute('aria-hidden', 'true');
		document.body.appendChild(glow);

		function shine() {
			waiting = false;
			if (!root.classList.contains('mj_night'))
				return;

			glow.style.transform = 'translate(' + Math.round(x) + 'px, ' + Math.round(y) + 'px)';
			seen.forEach(function (paint) {
				var box = paint.getBoundingClientRect(), left = x - box.left;
				// The right-hand pylon is the left-hand one, mirrored.
				if (paint.parentNode.classList.contains('mj_pylon_right'))
					left = box.width - left;
				paint.style.setProperty('--x', Math.round(left) + 'px');
				paint.style.setProperty('--y', Math.round(y - box.top) + 'px');
			});
		}
		function ask() {
			if (!waiting) {
				waiting = true;
				window.requestAnimationFrame(shine);
			}
		}

		// Only the paintings on screen need the light worked out.
		if ('IntersectionObserver' in window) {
			var watch = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting)
						seen.add(entry.target);
					else
						seen.delete(entry.target);
				});
				ask();
			}, {rootMargin: '80px'});
			paints.forEach(function (paint) {
				watch.observe(paint);
			});
		} else
			seen = new Set(paints);

		window.addEventListener('pointermove', function (event) {
			if (event.pointerType === 'touch')
				return;
			x = event.clientX;
			y = event.clientY;
			ask();
		}, {passive: true});
		window.addEventListener('scroll', ask, {passive: true});
		window.addEventListener('resize', ask);
		window.addEventListener('mj_light', ask);
		ask();
	}

	/* One row, always: whatever does not fit goes into "More". */
	function menu() {
		var rail = document.getElementById('mj_lintel'),
			list = rail && rail.querySelector('.menu_nav');
		if (!list)
			return;

		var more = document.createElement('li'), link = document.createElement('a'), word = document.createElement('span'), rest = document.createElement('ul');
		more.className = 'subsections mj_more';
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

			var room = rail.clientWidth - 48, items = Array.prototype.slice.call(list.children).filter(function (item) {
				return item !== more;
			}), used = 0;
			items.forEach(function (item) {
				used += item.offsetWidth;
			});
			if (used <= room)
				return;

			more.hidden = false;
			used += more.offsetWidth;
			while (used > room && items.length > 1) {
				var last = items.pop();
				used -= last.offsetWidth;
				rest.insertBefore(last, rest.firstChild);
			}
		}

		fit();
		window.addEventListener('resize', fit);
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(fit);

	}

	/* The roll at the foot of the papyrus turns as the page scrolls. */
	function roll() {
		var rolls = document.querySelectorAll('.mj_roll_foot'), waiting = false;
		if (!rolls.length || still)
			return;

		window.addEventListener('scroll', function () {
			if (waiting)
				return;
			waiting = true;
			window.requestAnimationFrame(function () {
				waiting = false;
				rolls.forEach(function (item) {
					item.style.setProperty('--turn', Math.round(-window.scrollY * 0.7 % 240) + 'px');
				});
			});
		}, {passive: true});
	}

	light();
	torch();
	menu();
	roll();
})();
