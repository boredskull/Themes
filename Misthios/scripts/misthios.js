/**
 * Misthios — an SMF 2.1 theme by BoredSkull (boredskull.net)
 * The HUD, the dock and its hotkeys, the ability wheel, the drachma's cutscene,
 * the objective tracker and the quest log.
 *
 * ISC License. See license.txt.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	function onScroll(fn) {
		var waiting = false;
		window.addEventListener('scroll', function () {
			if (waiting)
				return;
			waiting = true;
			window.requestAnimationFrame(function () {
				waiting = false;
				fn();
			});
		}, { passive: true });
	}

	function typing(target) {
		if (!target)
			return false;
		var tag = target.tagName;
		return target.isContentEditable || tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT';
	}

	function format(text) {
		var args = Array.prototype.slice.call(arguments, 1);
		return String(text || '').replace(/%(\d)\$d/g, function (m, n) {
			return args[n - 1] !== undefined ? args[n - 1] : m;
		}).replace(/%%/g, '%');
	}

	/* ------------------------------------------------ The dock: "More" when it is full */
	function setupDock() {
		var dock = document.getElementById('ms_dock');
		var menu = document.querySelector('#main_menu .dropmenu');
		var holder = document.getElementById('main_menu');
		if (!dock || !menu || !holder)
			return;
		var inner = dock.querySelector('.ms_dock_inner') || dock;

		var more = document.createElement('li');
		more.className = 'subsections ms_more';
		var moreLink = document.createElement('a');
		moreLink.href = '#';
		moreLink.setAttribute('aria-haspopup', 'true');
		var moreText = document.createElement('span');
		moreText.className = 'textmenu';
		moreText.textContent = dock.getAttribute('data-more-label') || '';
		moreLink.appendChild(moreText);
		moreLink.addEventListener('click', function (e) {
			e.preventDefault();
		});
		var list = document.createElement('ul');
		more.appendChild(moreLink);
		more.appendChild(list);

		function widthOfSlots() {
			var total = 0;
			var gap = parseFloat(window.getComputedStyle(menu).columnGap) || 0;
			for (var i = 0; i < menu.children.length; i++)
				total += menu.children[i].getBoundingClientRect().width + (i ? gap : 0);
			return total;
		}

		function fit() {
			while (list.firstChild)
				menu.appendChild(list.firstChild);
			if (more.parentNode)
				menu.removeChild(more);
			moreLink.classList.remove('active');

			// On phones SMF's own popup menu shows everything.
			if (window.innerWidth <= 560)
				return;

			// The room the menu has is what the dock may be, less its other pieces.
			var others = inner.getBoundingClientRect().width - holder.getBoundingClientRect().width;
			var room = window.innerWidth - 28 - others - 2;
			if (widthOfSlots() <= room)
				return;

			menu.appendChild(more);
			var slots = [];
			for (var i = 0; i < menu.children.length; i++)
				if (menu.children[i] !== more)
					slots.push(menu.children[i]);

			while (widthOfSlots() > room && slots.length > 1)
				list.insertBefore(slots.pop(), list.firstChild);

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

	/* ------------------------------------------------ Hotkeys: 1–9, Q and E, W */
	function slotLinks() {
		var links = [];
		var items = document.querySelectorAll('#main_menu .dropmenu li[data-slot]');
		for (var i = 0; i < items.length; i++) {
			var a = items[i].querySelector(':scope > a');
			if (a)
				links.push(a);
		}
		return links;
	}

	function setupHotkeys(openWheel) {
		document.addEventListener('keydown', function (e) {
			if (e.ctrlKey || e.metaKey || e.altKey || typing(e.target))
				return;
			if (document.querySelector('.ms_wheel:not([hidden])'))
				return;

			var key = e.key;
			if (/^[1-9]$/.test(key)) {
				var item = document.querySelector('#main_menu .dropmenu li[data-slot="' + key + '"] > a');
				if (item) {
					e.preventDefault();
					item.focus();
					window.location.href = item.href;
				}
				return;
			}

			if (key === 'q' || key === 'Q' || key === 'e' || key === 'E') {
				var links = slotLinks().filter(function (a) {
					return a.offsetParent !== null;
				});
				if (!links.length)
					return;
				var at = links.indexOf(document.activeElement);
				var step = (key === 'e' || key === 'E') ? 1 : -1;
				var next = at < 0 ? (step > 0 ? 0 : links.length - 1) : (at + step + links.length) % links.length;
				e.preventDefault();
				links[next].focus();
				return;
			}

			if ((key === 'w' || key === 'W') && openWheel) {
				e.preventDefault();
				openWheel();
			}
		});
	}

	/* ------------------------------------------------ The ability wheel */
	function setupWheel() {
		var wheel = document.getElementById('ms_wheel');
		var button = document.getElementById('ms_wheel_button');
		if (!wheel || !button)
			return null;

		var ring = wheel.querySelector('.ms_wheel_ring');
		var core = wheel.querySelector('.ms_wheel_core');
		var coreName = wheel.querySelector('.ms_wheel_core_name');
		var items = [];
		var selected = 0;
		var opener = null;

		function build() {
			var old = ring.querySelectorAll('.ms_wheel_item');
			for (var i = 0; i < old.length; i++)
				ring.removeChild(old[i]);
			items = [];

			var links = slotLinks();
			var n = links.length;
			ring.style.setProperty('--n', String(Math.max(n, 1)));

			for (var j = 0; j < n; j++) {
				var src = links[j];
				var a = document.createElement('a');
				a.className = 'ms_wheel_item';
				a.href = src.href;
				a.setAttribute('role', 'menuitem');
				a.style.setProperty('--a', (360 / n * j) + 'deg');

				var icon = src.querySelector('.main_icons');
				if (icon)
					a.appendChild(icon.cloneNode(true));
				var label = document.createElement('span');
				var text = src.querySelector('.textmenu');
				var amt = text ? text.querySelector('.amt') : null;
				label.textContent = text ? (text.firstChild && text.firstChild.nodeType === 3 ? text.firstChild.nodeValue.trim() : text.textContent.trim()) : src.textContent.trim();
				a.appendChild(label);
				if (amt)
					a.appendChild(amt.cloneNode(true));
				a.addEventListener('mouseenter', select.bind(null, j));
				a.addEventListener('focus', select.bind(null, j));
				ring.appendChild(a);
				items.push({ el: a, name: label.textContent });
			}
		}

		function select(i) {
			if (!items.length)
				return;
			selected = (i + items.length) % items.length;
			for (var k = 0; k < items.length; k++)
				items[k].el.classList.toggle('ms_wheel_sel', k === selected);
			ring.style.setProperty('--sel', (360 / items.length * selected) + 'deg');
			if (coreName)
				coreName.textContent = items[selected].name;
		}

		function open() {
			if (!wheel.hidden)
				return;
			opener = document.activeElement;
			build();
			wheel.hidden = false;
			button.setAttribute('aria-expanded', 'true');
			var current = 0;
			for (var i = 0; i < items.length; i++) {
				var active = document.querySelector('#main_menu .dropmenu a.active[href="' + items[i].el.getAttribute('href') + '"]');
				if (active) {
					current = i;
					break;
				}
			}
			select(current);
			if (items.length)
				items[selected].el.focus({ preventScroll: true });
		}

		function close() {
			if (wheel.hidden)
				return;
			wheel.hidden = true;
			button.setAttribute('aria-expanded', 'false');
			if (opener && opener.focus)
				opener.focus({ preventScroll: true });
		}

		button.setAttribute('aria-expanded', 'false');
		button.addEventListener('click', open);
		core.addEventListener('click', close);
		wheel.addEventListener('click', function (e) {
			if (e.target === wheel)
				close();
		});

		// The mouse chooses by angle, as a stick would.
		wheel.addEventListener('mousemove', function (e) {
			if (!items.length)
				return;
			var box = ring.getBoundingClientRect();
			var dx = e.clientX - (box.left + box.width / 2);
			var dy = e.clientY - (box.top + box.height / 2);
			if (Math.sqrt(dx * dx + dy * dy) < box.width * 0.17)
				return;
			var angle = (Math.atan2(dx, -dy) * 180 / Math.PI + 360) % 360;
			var i = Math.round(angle / (360 / items.length)) % items.length;
			if (i !== selected) {
				select(i);
				items[i].el.focus({ preventScroll: true });
			}
		});

		wheel.addEventListener('keydown', function (e) {
			var k = e.key;
			if (k === 'Escape' || k === 'w' || k === 'W') {
				e.preventDefault();
				close();
			}
			else if (k === 'ArrowRight' || k === 'ArrowDown' || k === 'e' || k === 'E') {
				e.preventDefault();
				select(selected + 1);
				items[selected].el.focus({ preventScroll: true });
			}
			else if (k === 'ArrowLeft' || k === 'ArrowUp' || k === 'q' || k === 'Q') {
				e.preventDefault();
				select(selected - 1);
				items[selected].el.focus({ preventScroll: true });
			}
			else if (/^[1-9]$/.test(k) && items[k - 1]) {
				e.preventDefault();
				window.location.href = items[k - 1].el.href;
			}
			else if (k === 'Tab') {
				e.preventDefault();
				select(selected + (e.shiftKey ? -1 : 1));
				items[selected].el.focus({ preventScroll: true });
			}
		});

		return open;
	}

	/* ------------------------------------------------ The drachma: the memory shifts */
	function setupCoin() {
		var coin = document.getElementById('ms_coin');
		var sync = document.getElementById('ms_sync');
		if (!coin)
			return;
		var busy = false;

		function current() {
			return root.classList.contains('ms_alexios') ? 'alexios' : 'kassandra';
		}

		function apply(sibling) {
			var other = sibling === 'alexios' ? 'kassandra' : 'alexios';
			root.classList.remove('ms_' + other);
			root.classList.add('ms_' + sibling);
			coin.setAttribute('data-sibling', sibling);
			coin.setAttribute('data-other', other);
			coin.title = coin.getAttribute('data-title-' + sibling) || coin.title;
			var label = coin.querySelector('.ms_coin_label');
			if (label)
				label.textContent = coin.getAttribute('data-name-' + sibling) || label.textContent;
			var brow = document.querySelector('.ms_eyebrow');
			if (brow && brow.getAttribute('data-' + sibling))
				brow.textContent = brow.getAttribute('data-' + sibling);
			var meta = document.querySelector('meta[name="theme-color"]');
			if (meta)
				meta.setAttribute('content', sibling === 'alexios' ? '#120403' : '#1d4f72');

			// SMF keeps the variant's own stylesheet in step too.
			var links = document.querySelectorAll('link[rel="stylesheet"][href*="index_' + other + '"]');
			for (var i = 0; i < links.length; i++)
				links[i].href = links[i].href.replace('index_' + other, 'index_' + sibling);
		}

		function remember(sibling) {
			if (typeof smf_scripturl === 'undefined' || !window.fetch)
				return;
			// One quiet request: ?variant moves the session to the other sibling for
			// everyone, and jsoption saves a member's choice to their profile.
			var url = smf_scripturl + '?action=jsoption;var=theme_variant;val=' + sibling + ';variant=' + sibling;
			if (coin.getAttribute('data-save') === '1' && typeof smf_session_var !== 'undefined' && typeof smf_session_id !== 'undefined')
				url += ';' + smf_session_var + '=' + smf_session_id;
			fetch(url, { credentials: 'same-origin' }).catch(function () {});
		}

		coin.addEventListener('click', function () {
			if (busy)
				return;
			var next = current() === 'alexios' ? 'kassandra' : 'alexios';
			remember(next);

			if (reduceMotion || !sync) {
				apply(next);
				return;
			}

			busy = true;
			coin.classList.add('ms_flipping');

			// Shatter the screen into shards, as a desynchronised memory does.
			var cols = Math.max(6, Math.round(window.innerWidth / 130));
			var rows = Math.max(4, Math.round(window.innerHeight / 130));
			sync.style.setProperty('--cols', String(cols));
			sync.style.setProperty('--rows', String(rows));
			sync.className = 'ms_sync ms_sync_' + next;
			var old = sync.querySelectorAll('.ms_shard');
			for (var i = 0; i < old.length; i++)
				sync.removeChild(old[i]);
			var box = coin.getBoundingClientRect();
			var cx = (box.left + box.width / 2) / window.innerWidth * cols;
			var cy = (box.top + box.height / 2) / window.innerHeight * rows;
			var first = sync.firstChild;
			for (var r = 0; r < rows; r++) {
				for (var c = 0; c < cols; c++) {
					var shard = document.createElement('span');
					shard.className = 'ms_shard';
					var d = Math.sqrt((c - cx) * (c - cx) + (r - cy) * (r - cy));
					shard.style.setProperty('--d', (d * 0.035).toFixed(3) + 's');
					sync.insertBefore(shard, first);
				}
			}
			var name = sync.querySelector('.ms_sync_name');
			if (name) {
				var show = name.getAttribute('data-' + next) || '';
				name.textContent = show;
				name.setAttribute('data-show', show);
			}
			sync.hidden = false;

			// Behind the shards, the world changes hands.
			window.setTimeout(function () {
				apply(next);
			}, 900);

			window.setTimeout(function () {
				var shards = sync.querySelectorAll('.ms_shard');
				for (var s = 0; s < shards.length; s++)
					shards[s].animate([{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'perspective(600px) rotateY(-80deg) scale(.6)' }], {
						duration: 420,
						delay: Math.random() * 260,
						easing: 'cubic-bezier(.6,0,.8,.2)',
						fill: 'forwards'
					});
				var fade = [name, sync.querySelector('.ms_sync_sub')];
				for (var f = 0; f < fade.length; f++)
					if (fade[f])
						fade[f].animate([{ opacity: 1 }, { opacity: 0 }], { duration: 300, fill: 'forwards' });
				window.setTimeout(function () {
					sync.hidden = true;
					coin.classList.remove('ms_flipping');
					busy = false;
				}, 760);
			}, 2100);

		});
	}

	/* ------------------------------------------------ The objective tracker */
	function setupObjective() {
		var box = document.getElementById('ms_objective');
		if (!box)
			return;
		var text = box.querySelector('.ms_objective_text');
		var fill = box.querySelector('.ms_objective_fill');

		function show(fraction, line, done) {
			box.hidden = false;
			box.classList.toggle('ms_objective_done', !!done);
			text.textContent = line;
			if (fill)
				fill.style.setProperty('--ms-progress', Math.max(0, Math.min(1, fraction)).toFixed(3));
		}

		// The board index: how many quests are cleared?
		var world = document.querySelector('#boardindex_table.ms_world');
		var loggedIn = document.querySelector('#top_info #profile_menu_top');
		if (world && loggedIn) {
			var quests = world.querySelectorAll('.ms_quest');
			var total = 0, read = 0;
			for (var i = 0; i < quests.length; i++) {
				if (quests[i].classList.contains('ms_quest_redirect'))
					continue;
				total++;
				if (quests[i].classList.contains('ms_quest_off'))
					read++;
			}
			if (!total)
				return;
			var done = read === total;
			var line = done ? box.getAttribute('data-boards-done') : format(box.getAttribute('data-boards'), read, total);
			show(0, line, done);
			window.setTimeout(function () { show(read / total, line, done); }, reduceMotion ? 0 : 900);
			return;
		}

		// A topic: follow the reading.
		var posts = document.getElementById('forumposts');
		if (!posts)
			return;
		var bar = document.createElement('div');
		bar.className = 'ms_read_line';
		bar.setAttribute('aria-hidden', 'true');
		document.body.appendChild(bar);

		function measure() {
			var r = posts.getBoundingClientRect();
			var span = r.height - window.innerHeight * 0.6;
			var part = span > 0 ? (window.innerHeight * 0.4 - r.top) / span : 1;
			part = Math.max(0, Math.min(1, part));
			bar.style.setProperty('--ms-read', part.toFixed(3));
			var pct = Math.round(part * 100);
			show(part, pct >= 100 ? box.getAttribute('data-topic-done') : format(box.getAttribute('data-topic'), pct), pct >= 100);
		}
		onScroll(measure);
		window.addEventListener('resize', measure);
		measure();
	}

	/* ------------------------------------------------ The compass drifts as you travel */
	function setupCompass() {
		var compass = document.querySelector('.ms_compass');
		if (!compass || reduceMotion)
			return;
		var band = compass.querySelector('.ms_compass_band');
		var markers = compass.querySelectorAll('.ms_marker');
		var mouse = 0;

		function turn() {
			var y = window.scrollY || window.pageYOffset || 0;
			var half = band ? band.scrollWidth / 2 : 560;
			// The band holds two turns of the compass, so it loops without a seam.
			var heading = -((y * 0.35 + mouse) % half + half) % half;
			compass.style.setProperty('--ms-heading', heading.toFixed(1) + 'px');
			// The markers hold their bearing and only sway a little with the pointer.
			for (var m = 0; m < markers.length; m++)
				markers[m].style.translate = (mouse * 0.12).toFixed(1) + 'px 0';
		}

		onScroll(turn);
		if (finePointer) {
			var waiting = false;
			window.addEventListener('mousemove', function (e) {
				if (waiting)
					return;
				waiting = true;
				window.requestAnimationFrame(function () {
					waiting = false;
					mouse = (e.clientX / window.innerWidth - 0.5) * 140;
					turn();
				});
			}, { passive: true });
		}
		turn();
	}

	/* ------------------------------------------------ The quest log */
	function setupQuests() {
		var logs = document.querySelectorAll('.ms_qlog');
		for (var l = 0; l < logs.length; l++)
			(function (log) {
				var quests = log.querySelectorAll('.ms_quest');
				if (!quests.length)
					return;

				function pin(q) {
					for (var i = 0; i < quests.length; i++)
						quests[i].classList.toggle('ms_pinned', quests[i] === q);
				}

				// Show the quest that needs you first: unread before read.
				var first = log.querySelector('.ms_quest_on') || quests[0];
				pin(first);

				for (var i = 0; i < quests.length; i++)
					(function (q) {
						q.addEventListener('mouseenter', function () { pin(q); });
						q.addEventListener('focusin', function () { pin(q); });

						var card = q.querySelector('.ms_qcard');
						if (!card || reduceMotion || !finePointer)
							return;
						card.addEventListener('mousemove', function (e) {
							var r = card.getBoundingClientRect();
							var x = (e.clientX - r.left) / r.width - 0.5;
							var y = (e.clientY - r.top) / r.height - 0.5;
							card.style.setProperty('--ry', (x * 8).toFixed(2) + 'deg');
							card.style.setProperty('--rx', (-y * 6).toFixed(2) + 'deg');
							card.classList.add('ms_tilt');
						});
						card.addEventListener('mouseleave', function () {
							card.style.setProperty('--ry', '0deg');
							card.style.setProperty('--rx', '0deg');
							card.classList.remove('ms_tilt');
						});
					})(quests[i]);
			})(logs[l]);
	}

	/* ------------------------------------------------ Loading-screen tips */
	function setupTips() {
		var list = document.querySelector('.ms_tips');
		if (!list)
			return;
		var tips = list.querySelectorAll('li');
		if (tips.length < 2)
			return;
		var at = Math.floor(Math.random() * tips.length);
		list.classList.add('ms_tips_ready');

		function show() {
			for (var i = 0; i < tips.length; i++)
				tips[i].classList.toggle('ms_tip_on', i === at);
		}
		show();
		if (!reduceMotion)
			window.setInterval(function () {
				at = (at + 1) % tips.length;
				show();
			}, 9000);
	}

	/* ------------------------------------------------ Depth in the scene */
	function setupDepth() {
		if (reduceMotion)
			return;
		var header = document.getElementById('header');
		if (!header)
			return;
		var layers = [
			{ el: header.querySelector('.ms_sun'), depth: 0.06 },
			{ el: header.querySelector('.ms_far'), depth: 0.1 },
			{ el: header.querySelector('.ms_ikaros'), depth: 0.16 },
			{ el: header.querySelector('.ms_mid'), depth: 0.2 },
			{ el: header.querySelector('.ms_titlecard'), depth: 0.32 }
		];
		onScroll(function () {
			var y = window.scrollY || window.pageYOffset || 0;
			if (y > header.offsetTop + header.offsetHeight)
				return;
			for (var i = 0; i < layers.length; i++)
				if (layers[i].el)
					layers[i].el.style.translate = '0 ' + (y * layers[i].depth).toFixed(1) + 'px';
		});
	}

	function start() {
		setupDock();
		setupHotkeys(setupWheel());
		setupCoin();
		setupObjective();
		setupCompass();
		setupQuests();
		setupTips();
		setupDepth();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
