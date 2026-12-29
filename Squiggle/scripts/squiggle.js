/*
 * Squiggle - the pencil case, a menu that stays on one row, and doodling on the page.
 * Copyright (c) 2026 BoredSkull (https://boredskull.net) - ISC, see LICENSE.txt
 */
(function () {
	'use strict';

	var root = document.documentElement;

	/* ---- The pencil case ---- */
	function setupCase() {
		var toggle = document.getElementById('sq_case_toggle'), panel = document.getElementById('sq_case_panel');
		if (!toggle || !panel)
			return;

		function show(open) {
			panel.hidden = !open;
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}

		toggle.addEventListener('click', function () { show(panel.hidden); });
		document.addEventListener('click', function (e) {
			if (!panel.hidden && !e.target.closest('#sq_case'))
				show(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !panel.hidden) {
				show(false);
				toggle.focus();
			}
		});

		panel.addEventListener('change', function (e) {
			var name = e.target.name || '';
			if (name.indexOf('squiggle_') !== 0)
				return;

			root.setAttribute('data-sq-' + name.slice(9), e.target.value);

			// Members keep their choice with their account, guests in a cookie.
			if (window.smf_member_id > 0)
				smf_setThemeOption(name, e.target.value, null, smf_session_id, smf_session_var);
			else
				document.cookie = name + '=' + e.target.value + ';path=/;max-age=31536000;samesite=lax';
		});

		document.getElementById('sq_draw_start').addEventListener('click', function () {
			show(false);
			pad.start();
		});
	}

	/* ---- One row of menu: whatever does not fit moves under "More" ---- */
	function setupMenu() {
		var menu = document.querySelector('#main_menu .menu_nav');
		if (!menu)
			return;

		var items = Array.prototype.slice.call(menu.children), more = document.createElement('li'), link = document.createElement('a'), text = document.createElement('span'), list = document.createElement('ul');
		more.className = 'subsections sq_more';
		link.href = '#';
		text.className = 'textmenu';
		text.textContent = menu.getAttribute('data-more');
		link.appendChild(text);
		link.addEventListener('click', function (e) { e.preventDefault(); });
		more.appendChild(link);
		more.appendChild(list);

		function fit() {
			items.forEach(function (li) { menu.appendChild(li); });
			if (more.parentNode)
				menu.removeChild(more);
			if (window.innerWidth <= 720 || !items.length)
				return;

			var room = document.getElementById('main_menu').clientWidth, gap = 8;
			var widths = items.map(function (li) { return li.offsetWidth + gap; });
			var total = widths.reduce(function (a, b) { return a + b; }, 0);
			if (total <= room)
				return;

			menu.appendChild(more);
			room -= more.offsetWidth + gap;
			var i = items.length;
			while (i > 1 && total > room)
				total -= widths[--i];
			items.slice(i).forEach(function (li) { list.appendChild(li); });
		}

		var wait;
		window.addEventListener('resize', function () {
			clearTimeout(wait);
			wait = setTimeout(fit, 120);
		});
		fit();
		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(fit);
	}

	/* ---- Doodling on the page ---- */
	var pad = (function () {
		var NS = 'http://www.w3.org/2000/svg', INDEX = 'squiggle:pages', MAX_PAGES = 30, MAX_STROKES = 300;
		var svg, tools, strokes = [], tip = 1, rubbing = false, current = null, drawing = false;

		// One sheet per page: the address without the session, so a link always finds its doodles.
		var page = 'squiggle:' + location.pathname + location.search.replace(/PHPSESSID=[^&;]+/, '').replace(/[;&]?\b[0-9a-f]{7,12}=[0-9a-f]{32}\b/, '').replace(/\.(msg\d+|new|from\d+)/, '');

		function load() {
			try {
				var saved = JSON.parse(localStorage.getItem(page) || '[]');
				return Array.isArray(saved) ? saved.filter(function (s) { return s && Array.isArray(s.p) && s.c >= 1 && s.c <= 6; }) : [];
			}
			catch (e) { return []; }
		}

		function save() {
			try {
				var pages = JSON.parse(localStorage.getItem(INDEX) || '[]').filter(function (p) { return p !== page; });
				if (strokes.length) {
					pages.push(page);
					localStorage.setItem(page, JSON.stringify(strokes));
				}
				else
					localStorage.removeItem(page);
				while (pages.length > MAX_PAGES)
					localStorage.removeItem(pages.shift());
				localStorage.setItem(INDEX, JSON.stringify(pages));
			}
			catch (e) { /* Private browsing or a full store: the doodles last until the page closes. */ }
		}

		// Points are kept relative to the middle of the page, which is what the layout is centred on.
		function middle() { return Math.round(root.clientWidth / 2); }

		function path(points) {
			var m = middle(), d = 'M' + (points[0] + m) + ' ' + points[1], i;
			if (points.length < 4)
				return d + 'h.1';
			for (i = 2; i < points.length - 2; i += 2)
				d += 'Q' + (points[i] + m) + ' ' + points[i + 1] + ' ' + ((points[i] + points[i + 2]) / 2 + m) + ' ' + ((points[i + 1] + points[i + 3]) / 2);
			return d + 'L' + (points[i] + m) + ' ' + points[i + 1];
		}

		function add(stroke) {
			var el = document.createElementNS(NS, 'path');
			el.setAttribute('class', 'c' + stroke.c);
			el.setAttribute('d', path(stroke.p));
			svg.appendChild(el);
			return el;
		}

		function size() {
			svg.setAttribute('height', 0);
			svg.setAttribute('height', document.body.scrollHeight);
		}

		function render() {
			while (svg.firstChild)
				svg.removeChild(svg.firstChild);
			strokes.forEach(add);
			size();
		}

		function ready() {
			if (svg)
				return;
			svg = document.createElementNS(NS, 'svg');
			svg.id = 'sq_pad';
			svg.setAttribute('aria-hidden', 'true');
			document.body.appendChild(svg);
			render();
			window.addEventListener('resize', render);
			svg.addEventListener('pointerdown', down);
			svg.addEventListener('pointermove', move);
			svg.addEventListener('pointerup', up);
			svg.addEventListener('pointercancel', up);
		}

		function point(e) { return [Math.round(e.pageX - middle()), Math.round(e.pageY)]; }

		function rub(e) {
			var p = point(e), before = strokes.length;
			strokes = strokes.filter(function (s) {
				for (var i = 0; i < s.p.length; i += 2)
					if (Math.abs(s.p[i] - p[0]) < 14 && Math.abs(s.p[i + 1] - p[1]) < 14)
						return false;
				return true;
			});
			if (strokes.length !== before)
				render();
		}

		function down(e) {
			if (!drawing || e.button)
				return;
			e.preventDefault();
			svg.setPointerCapture(e.pointerId);
			if (rubbing) {
				current = { rub: true };
				return rub(e);
			}
			current = { c: tip, p: point(e) };
			current.el = add(current);
		}

		function move(e) {
			if (!current)
				return;
			if (current.rub)
				return rub(e);
			var p = point(e), n = current.p.length;
			if (Math.abs(p[0] - current.p[n - 2]) + Math.abs(p[1] - current.p[n - 1]) < 4)
				return;
			current.p.push(p[0], p[1]);
			current.el.setAttribute('d', path(current.p));
		}

		function up() {
			if (!current)
				return;
			if (!current.rub) {
				strokes.push({ c: current.c, p: current.p });
				if (strokes.length > MAX_STROKES) {
					strokes.shift();
					render();
				}
			}
			current = null;
			save();
		}

		function press() {
			tools.querySelectorAll('[aria-pressed]').forEach(function (b) {
				var on = rubbing ? b.getAttribute('data-tool') === 'rubber' : b.getAttribute('data-tip') === String(tip);
				b.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
		}

		function stop() {
			drawing = false;
			tools.hidden = true;
			root.classList.remove('sq_drawing');
			document.getElementById('sq_case_toggle').focus();
		}

		return {
			init: function () {
				tools = document.getElementById('sq_tools');
				if (!tools)
					return;
				strokes = load();
				if (strokes.length)
					ready();

				tools.addEventListener('click', function (e) {
					var b = e.target.closest('button');
					if (!b)
						return;
					var tool = b.getAttribute('data-tool');
					if (b.hasAttribute('data-tip')) {
						tip = parseInt(b.getAttribute('data-tip'), 10);
						rubbing = false;
					}
					else if (tool === 'rubber')
						rubbing = !rubbing;
					else if (tool === 'undo') {
						strokes.pop();
						render();
						save();
					}
					else if (tool === 'clear' && strokes.length && window.confirm(b.getAttribute('data-confirm'))) {
						strokes = [];
						render();
						save();
					}
					else if (tool === 'done')
						return stop();
					press();
				});
				document.addEventListener('keydown', function (e) {
					if (drawing && e.key === 'Escape')
						stop();
				});
			},
			start: function () {
				ready();
				size();
				drawing = true;
				tools.hidden = false;
				root.classList.add('sq_drawing');
				tools.querySelector('button').focus();
			}
		};
	})();

	function go() {
		setupCase();
		setupMenu();
		pad.init();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', go);
	else
		go();
})();
