/*!
 * Kenway, an SMF 2.1 theme by BoredSkull (https://boredskull.net). ISC licence, see LICENSE.txt.
 * The ship's bell, the helm, the menu's "More", the sloop and the log line.
 */
(function () {
	'use strict';

	var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* The ship's bell: the watch, the bells and the choice of sky. */
	function bell() {
		var box = document.getElementById('kw_bell');
		if (!box)
			return;

		var button = box.querySelector('.kw_bell_button'),
			text = box.querySelector('.kw_bell_text'),
			menu = document.getElementById('kw_skies'),
			watches = box.getAttribute('data-watches').split('|');

		function strike() {
			var now = new Date(),
				half = now.getHours() * 2 + (now.getMinutes() >= 30 ? 1 : 0),
				hour = now.getHours(),
				watch = hour < 4 ? 0 : (hour < 8 ? 1 : (hour < 12 ? 2 : (hour < 16 ? 3 : (hour < 18 ? 4 : (hour < 20 ? 5 : 6))))),
				bells = half % 8 || 8;

			// The last dog watch starts again at one bell, but ends on eight.
			if (half > 36 && half < 40)
				bells = half - 36;
			// At the turn of the watch, eight bells belong to the watch that is ending.
			if (half % 8 === 0 || half === 36)
				watch = (watch + 6) % 7;
			if (half === 36)
				bells = 4;

			text.textContent = watches[watch] + ' \u00b7 ' + (bells === 1 ? box.getAttribute('data-one') : box.getAttribute('data-many').replace('%d', bells));
			if (window.kenwaySky.choice === 'auto')
				window.kenwaySky.apply('auto');
		}

		function mark() {
			menu.querySelectorAll('button').forEach(function (item) {
				item.setAttribute('aria-pressed', item.getAttribute('data-set') === window.kenwaySky.choice ? 'true' : 'false');
			});
		}

		function open(show) {
			menu.hidden = !show;
			button.setAttribute('aria-expanded', show ? 'true' : 'false');
		}

		button.addEventListener('click', function () {
			open(menu.hidden);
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
		menu.addEventListener('click', function (event) {
			var item = event.target.closest('button');
			if (!item)
				return;

			var choice = item.getAttribute('data-set');
			window.kenwaySky.apply(choice);
			mark();

			if (box.getAttribute('data-save') === '1') {
				window.smf_setThemeOption('kw_sky', choice, null, window.smf_session_id, window.smf_session_var);
				choice = 'auto';
			}
			try {
				if (choice === 'auto')
					window.localStorage.removeItem('kw_sky');
				else
					window.localStorage.setItem('kw_sky', choice);
			} catch (e) {}
		});

		mark();
		strike();
		window.setInterval(strike, 30000);
	}

	/* One row, always: whatever does not fit goes into "More". */
	function menu() {
		var rail = document.getElementById('kw_rail'),
			list = rail && rail.querySelector('.menu_nav');
		if (!list)
			return;

		var more = document.createElement('li'), link = document.createElement('a'), word = document.createElement('span'), rest = document.createElement('ul');
		more.className = 'subsections kw_more';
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

			var room = rail.clientWidth - 40, items = Array.prototype.slice.call(list.children).filter(function (item) {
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

		/* The helm turns towards whatever you point at. */
		var helm = document.getElementById('kw_helm');
		if (!helm || still)
			return;

		function turn(item) {
			var box = item.getBoundingClientRect(), width = document.documentElement.clientWidth;
			helm.style.setProperty('--kw-turn', Math.round(((box.left + box.width / 2) / width - 0.5) * 220) + 'deg');
		}
		function rest_at() {
			var active = list.querySelector(':scope > li > a.active');
			if (active)
				turn(active);
			else
				helm.style.setProperty('--kw-turn', '0deg');
		}
		['mouseover', 'focusin'].forEach(function (type) {
			list.addEventListener(type, function (event) {
				var item = event.target.closest('.menu_nav > li');
				if (item)
					turn(item);
			});
		});
		list.addEventListener('mouseleave', rest_at);
		rest_at();
	}

	/* The sloop lies off the board with the newest post, and sails to the one you point at. */
	function sloops() {
		document.querySelectorAll('.kw_coast').forEach(function (coast) {
			var sloop = coast.querySelector('.kw_sloop'), calls = coast.querySelectorAll('.kw_call'), at = null, x = 0;
			if (!sloop || !calls.length)
				return;

			function sail(call) {
				var next = call.offsetLeft + call.offsetWidth * 0.1;
				at = call;
				sloop.classList.toggle('kw_east', next > x);
				x = next;
				sloop.style.transform = 'translate(' + Math.round(next) + 'px, ' + call.offsetTop + 'px)';
			}

			sail(coast.querySelector('.kw_call_on') || coast.querySelector('.kw_call_on2') || calls[0]);
			window.setTimeout(function () {
				sloop.classList.add('kw_afloat');
			}, 60);
			calls.forEach(function (call) {
				['mouseenter', 'focusin'].forEach(function (type) {
					call.addEventListener(type, function () {
						if (at !== call)
							sail(call);
					});
				});
			});
			window.addEventListener('resize', function () {
				if (at)
					sail(at);
			});
		});
	}

	/* The log line: a rope down the side with a knot for every post on the page. */
	function line() {
		var log = document.querySelector('.kw_log'), posts = log ? Array.prototype.slice.call(log.querySelectorAll('.windowbg[id^="msg"]')) : [];
		if (posts.length < 2)
			return;

		var nav = document.createElement('nav'), rope = document.createElement('span'), knots;
		nav.className = 'kw_line';
		nav.setAttribute('aria-label', log.getAttribute('data-line'));
		rope.className = 'kw_line_paid';
		nav.appendChild(rope);

		knots = posts.map(function (post) {
			var link = document.createElement('a'), name = post.querySelector('.poster h4'), number = post.querySelector('.page_number'), tip = document.createElement('span');
			link.href = '#' + post.id;
			tip.textContent = (number ? number.textContent.trim() + ' ' : '') + (name ? name.textContent.trim() : '');
			link.appendChild(tip);
			nav.appendChild(link);
			return link;
		});
		document.body.appendChild(nav);

		var waiting = false;
		function pay() {
			waiting = false;
			var eye = window.innerHeight * 0.45, now = -1;
			posts.forEach(function (post, i) {
				if (post.getBoundingClientRect().top < eye)
					now = i;
			});
			// At the foot of the page the last post has been read, however short it is.
			if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4)
				now = posts.length - 1;
			knots.forEach(function (knot, i) {
				knot.classList.toggle('kw_past', i <= now);
				if (i === Math.max(0, now))
					knot.setAttribute('aria-current', 'true');
				else
					knot.removeAttribute('aria-current');
			});
			rope.style.transform = 'scaleY(' + (posts.length > 1 ? Math.max(0, now) / (posts.length - 1) : 0) + ')';
			nav.classList.toggle('kw_shown', log.getBoundingClientRect().top < window.innerHeight * 0.75 && log.getBoundingClientRect().bottom > 120);
		}
		window.addEventListener('scroll', function () {
			if (!waiting) {
				waiting = true;
				window.requestAnimationFrame(pay);
			}
		}, {passive: true});
		window.addEventListener('resize', pay);
		pay();
	}

	bell();
	menu();
	sloops();
	line();
})();
