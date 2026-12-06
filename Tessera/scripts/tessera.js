/*
 * Tessera 1.0.0 by BoredSkull (https://boredskull.net), ISC licence.
 *
 * - The menu row: whatever does not fit folds into "More", so the menu stays on one row.
 * - Your colours: the hue slider, graphite and light/dark/auto, saved to the member's profile
 *   (SMF's own jsoption action) or, for guests, to this browser.
 * - The home screen: arrange the board index (drag, arrows, sizes), pin boards, reset.
 * - The conversation: the reply pill, and SMF's ignored-post links.
 * - Popovers for browsers without the Popover API.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var isMember = root.classList.contains('ts_member');
	var themeId = root.getAttribute('data-ts-theme') || '';
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var popoverSupport = typeof HTMLElement !== 'undefined' && HTMLElement.prototype.hasOwnProperty('popover');

	/* ------------------------------------------------ Helpers */
	function $(sel, ctx) {
		return (ctx || document).querySelector(sel);
	}

	function $$(sel, ctx) {
		return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
	}

	function announce(text) {
		var live = document.getElementById('ts_live');
		if (!live || !text)
			return;

		live.textContent = '';
		window.setTimeout(function () { live.textContent = text; }, 40);
	}

	function stored(name) {
		try {
			return window.localStorage.getItem('tessera_' + name);
		} catch (e) {
			return null;
		}
	}

	/**
	 * Save a theme option: members through SMF's jsoption action (it lands in their profile,
	 * for this theme), guests in this browser. Resolves true when it is saved.
	 */
	function save(name, value) {
		if (!isMember || typeof smf_scripturl === 'undefined' || !window.fetch) {
			try {
				if (value === '')
					window.localStorage.removeItem('tessera_' + name);
				else
					window.localStorage.setItem('tessera_' + name, value);
			} catch (e) {}

			return Promise.resolve(true);
		}

		var url = smf_scripturl + (smf_scripturl.indexOf('?') === -1 ? '?' : ';') + 'action=jsoption;var=' + encodeURIComponent(name) + ';val=' + encodeURIComponent(value) + (themeId ? ';th=' + encodeURIComponent(themeId) : '') + ';' + smf_session_var + '=' + smf_session_id + ';time=' + Date.now();

		return fetch(url, { credentials: 'same-origin' }).then(function (r) {
			return r.ok;
		}, function () {
			return false;
		});
	}

	var timers = {};
	function saveLater(name, getValue, done) {
		window.clearTimeout(timers[name]);
		timers[name] = window.setTimeout(function () {
			save(name, getValue()).then(function (ok) {
				if (done)
					done(ok);
			});
		}, 450);
	}

	/**
	 * Animate elements from where they were to where a change puts them (FLIP).
	 */
	function flip(els, mutate, skip) {
		var first = new Map();
		els.forEach(function (el) {
			first.set(el, el.getBoundingClientRect());
		});

		mutate();

		if (reduce || !Element.prototype.animate)
			return;

		els.forEach(function (el) {
			if (el === skip)
				return;

			var a = first.get(el);
			var b = el.getBoundingClientRect();
			var dx = a.left - b.left;
			var dy = a.top - b.top;

			if (Math.abs(dx) < 1 && Math.abs(dy) < 1)
				return;

			el.animate([
				{ transform: 'translate(' + dx + 'px, ' + dy + 'px)' },
				{ transform: 'none' }
			], { duration: 340, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)' });
		});
	}

	/* ------------------------------------------------ The menu row */
	function setupMenu() {
		var menu = document.getElementById('ts_menu');
		if (!menu)
			return;

		var more = $('.ts_more', menu);
		var list = more ? $('.ts_more_list', more) : null;
		if (!more || !list)
			return;

		var narrow = window.matchMedia('(max-width: 900px)');
		var order = $$(':scope > li', menu).filter(function (li) { return li !== more; });

		$('.ts_more_link', more).addEventListener('click', function (e) {
			e.preventDefault();
		});

		function restore() {
			order.forEach(function (li) {
				li.classList.remove('ts_moved');
				menu.insertBefore(li, more);
			});
			more.hidden = true;
		}

		function fits() {
			return menu.scrollWidth <= menu.clientWidth + 1;
		}

		function fit() {
			restore();

			if (narrow.matches || fits())
				return;

			more.hidden = false;
			for (var i = order.length - 1; i >= 0 && !fits(); i--) {
				order[i].classList.add('ts_moved');
				list.insertBefore(order[i], list.firstChild);
			}

			// The section you are in shows on "More" too.
			more.classList.toggle('ts_more_active', !!$('a.active', list));
		}

		var queued = false;
		function queue() {
			if (queued)
				return;
			queued = true;
			window.requestAnimationFrame(function () {
				queued = false;
				fit();
			});
		}

		fit();
		if (window.ResizeObserver)
			new ResizeObserver(queue).observe(menu.parentNode);
		else
			window.addEventListener('resize', queue);

		if (document.fonts && document.fonts.ready)
			document.fonts.ready.then(queue);
	}

	/* ------------------------------------------------ Your colours */
	function setupPersonal() {
		var panel = document.getElementById('ts_personal');
		if (!panel)
			return;

		var range = document.getElementById('ts_hue_range');
		var out = document.getElementById('ts_hue_out');
		var mono = document.getElementById('ts_mono_btn');
		var reset = document.getElementById('ts_hue_reset');
		var names = (panel.getAttribute('data-hue-names') || '').split(',');
		var format = panel.getAttribute('data-hue-format') || '%2$s (%1$d°)';
		var monoName = panel.getAttribute('data-mono') || 'Mono';
		var forumHue = root.getAttribute('data-ts-default-hue') || '250';
		// Members keep these as theme options (the server reads ts_hue and ts_mode); guests in this browser.
		var hueKey = isMember ? 'ts_hue' : 'hue';
		var modeKey = isMember ? 'ts_mode' : 'mode';

		function currentHue() {
			var m = root.className.match(/\bts_h(mono|[0-9]+)\b/);
			return m ? m[1] : forumHue;
		}

		function label(hue) {
			if (hue === 'mono')
				return monoName;

			var h = parseInt(hue, 10);
			return format.replace('%2$s', names[Math.round(h / 30) % 12] || '').replace('%1$d', h);
		}

		function apply(hue) {
			root.className = root.className.replace(/\bts_h(?:mono|[0-9]+)\b/g, '').replace(/\s+/g, ' ').trim() + ' ts_h' + hue;
			show();
		}

		function show() {
			var hue = currentHue();
			if (hue !== 'mono')
				range.value = hue;
			range.classList.toggle('ts_range_mono', hue === 'mono');
			out.textContent = label(hue);
			mono.setAttribute('aria-pressed', hue === 'mono' ? 'true' : 'false');

			var mode = root.getAttribute('data-ts-mode');
			$$('[data-ts-mode]', panel).forEach(function (b) {
				b.setAttribute('aria-checked', b.getAttribute('data-ts-mode') === mode ? 'true' : 'false');
			});
		}

		range.addEventListener('input', function () {
			apply(String(range.value));
			saveLater(hueKey, function () { return currentHue(); });
		});

		mono.addEventListener('click', function () {
			apply(currentHue() === 'mono' ? String(range.value) : 'mono');
			saveLater(hueKey, function () { return currentHue(); });
		});

		reset.addEventListener('click', function () {
			apply(forumHue);
			saveLater(hueKey, function () { return ''; });
		});

		$$('[data-ts-mode]', panel).forEach(function (b) {
			b.addEventListener('click', function () {
				var mode = b.getAttribute('data-ts-mode');
				root.classList.add('ts_mode_shift');
				root.setAttribute('data-ts-mode', mode);
				window.setTimeout(function () { root.classList.remove('ts_mode_shift'); }, 400);
				show();
				saveLater(modeKey, function () { return mode; });
			});
		});

		show();
	}

	/* ------------------------------------------------ Popovers without the Popover API */
	function setupPopoverFallback() {
		if (popoverSupport)
			return;

		document.addEventListener('click', function (e) {
			var opener = e.target.closest('[popovertarget]');
			var open = $$('.ts_open');

			if (opener) {
				e.preventDefault();
				var target = document.getElementById(opener.getAttribute('popovertarget'));
				var wasOpen = target && target.classList.contains('ts_open');
				open.forEach(function (el) { el.classList.remove('ts_open'); });
				if (target && !wasOpen && opener.getAttribute('popovertargetaction') !== 'hide')
					target.classList.add('ts_open');
				return;
			}

			open.forEach(function (el) {
				if (!el.contains(e.target))
					el.classList.remove('ts_open');
			});
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape')
				$$('.ts_open').forEach(function (el) { el.classList.remove('ts_open'); });
		});
	}

	/* ------------------------------------------------ The home screen */
	function setupHome() {
		var home = document.getElementById('ts_home');
		var grid = document.getElementById('boardindex_table');
		if (!home || !grid)
			return;

		var canArrange = home.hasAttribute('data-can-arrange');
		var arrangeBtn = document.getElementById('ts_arrange');
		var resetBtn = document.getElementById('ts_reset');
		var pinsBox = document.getElementById('ts_pins');
		var pinList = document.getElementById('ts_pin_list');
		var defaultSize = home.getAttribute('data-default-size') || 'm';
		var t = function (key) { return home.getAttribute('data-t-' + key) || ''; };

		function widgets() {
			return $$(':scope > .ts_widget', grid);
		}

		function sizeOf(w) {
			var m = w.className.match(/\bts_size_([sml])\b/);
			return m ? m[1] : defaultSize;
		}

		function nameOf(w) {
			var h = $('.catbg', w);
			return h ? h.textContent.trim() : '';
		}

		function isDefault() {
			return widgets().every(function (w, i) {
				return parseInt(w.getAttribute('data-default'), 10) === i && sizeOf(w) === defaultSize;
			});
		}

		function layoutValue() {
			if (isDefault())
				return '';

			return widgets().map(function (w) {
				return w.getAttribute('data-cat') + sizeOf(w);
			}).join(',');
		}

		function pinsValue() {
			return $$('.ts_pin_tile', pinList).map(function (li) {
				return li.getAttribute('data-board');
			}).join(',');
		}

		function saved(ok) {
			if (!ok)
				announce(t('failed'));
		}

		function saveLayout() {
			home.classList.toggle('ts_custom', !isDefault());
			saveLater(isMember ? 'ts_layout' : 'layout', layoutValue, saved);
		}

		function savePins() {
			saveLater(isMember ? 'ts_pins' : 'pins', pinsValue, saved);
		}

		function setSize(w, size, quiet) {
			var all = widgets();
			flip(all, function () {
				w.className = w.className.replace(/\bts_size_[sml]\b/, '') + ' ts_size_' + size;
				$$('[data-ts-size]', w).forEach(function (b) {
					b.setAttribute('aria-pressed', b.getAttribute('data-ts-size') === size ? 'true' : 'false');
				});
			});

			if (!quiet) {
				announce(t('resized').replace('%1$s', nameOf(w)).replace('%2$s', t(size)));
				saveLayout();
			}
		}

		function move(w, step) {
			var all = widgets();
			var i = all.indexOf(w);
			var j = Math.max(0, Math.min(all.length - 1, i + step));
			if (i === j)
				return;

			flip(all, function () {
				if (step < 0)
					grid.insertBefore(w, all[j]);
				else
					grid.insertBefore(w, all[j].nextSibling);
			});

			announce(t('moved').replace('%1$s', nameOf(w)).replace('%2$d', widgets().indexOf(w) + 1));
			saveLayout();
		}

		/* Pins */
		function boardOf(id) {
			return document.getElementById('board_' + id);
		}

		function pinTile(id) {
			var board = boardOf(id);
			if (!board)
				return null;

			var link = $('.info a.subject', board) || $('a.ts_art', board);
			var art = $('.ts_art', board);
			var li = document.createElement('li');
			li.className = 'ts_pin_tile' + (board.classList.contains('ts_unread') ? ' ts_unread' : '');
			li.setAttribute('data-board', id);

			var a = document.createElement('a');
			a.href = link.href;

			var tile = document.createElement('span');
			tile.className = art.className.replace(/\bts_art\b/, '').trim() + ' ts_art';
			tile.setAttribute('aria-hidden', 'true');
			tile.innerHTML = art.innerHTML;

			var name = document.createElement('span');
			name.className = 'ts_pin_name';
			name.textContent = link.textContent.trim();

			a.appendChild(tile);
			a.appendChild(name);

			if (board.classList.contains('ts_unread')) {
				var dot = document.createElement('span');
				dot.className = 'ts_newdot';
				a.appendChild(dot);
			}

			li.appendChild(a);
			return li;
		}

		function syncPins() {
			var ids = pinsValue().split(',').filter(Boolean);
			$$('[data-ts-pin]').forEach(function (b) {
				b.setAttribute('aria-pressed', ids.indexOf(b.getAttribute('data-ts-pin')) !== -1 ? 'true' : 'false');
			});
			pinsBox.classList.toggle('ts_pins_empty', ids.length === 0);
		}

		function togglePin(id) {
			var existing = $('.ts_pin_tile[data-board="' + id + '"]', pinList);
			var tiles = $$('.ts_pin_tile', pinList);

			if (existing) {
				flip(tiles, function () { existing.remove(); }, existing);
				announce(t('unpinned'));
			}
			else {
				if (tiles.length >= 12)
					return;
				var li = pinTile(id);
				if (!li)
					return;
				pinList.appendChild(li);
				if (!reduce && li.animate)
					li.animate([{ opacity: 0, transform: 'scale(0.8)' }, { opacity: 1, transform: 'none' }], { duration: 300, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)' });
				announce(t('pinned'));
			}

			syncPins();
			savePins();
		}

		/* Guests: apply the layout and pins kept in this browser. */
		function applyStored() {
			if (isMember)
				return;

			var layout = stored('layout');
			if (layout) {
				var order = [];
				layout.replace(/(\d+)([sml])/g, function (m, cat, size) {
					var w = document.getElementById('ts_cat_' + cat);
					if (w && order.indexOf(w) === -1) {
						order.push(w);
						w.className = w.className.replace(/\bts_size_[sml]\b/, '') + ' ts_size_' + size;
						$$('[data-ts-size]', w).forEach(function (b) {
							b.setAttribute('aria-pressed', b.getAttribute('data-ts-size') === size ? 'true' : 'false');
						});
					}
					return m;
				});

				// Categories the guest has not placed keep the forum's order, after theirs.
				widgets().forEach(function (w) {
					if (order.indexOf(w) === -1)
						order.push(w);
				});
				order.forEach(function (w) { grid.appendChild(w); });
				home.classList.toggle('ts_custom', !isDefault());
			}

			var pins = stored('pins');
			if (pins) {
				pins.split(',').forEach(function (id) {
					if (/^\d+$/.test(id) && !$('.ts_pin_tile[data-board="' + id + '"]', pinList)) {
						var li = pinTile(id);
						if (li)
							pinList.appendChild(li);
					}
				});
			}
		}

		applyStored();
		syncPins();

		if (!canArrange)
			return;

		/* Arrange mode */
		arrangeBtn.hidden = false;
		$$('[data-ts-pin]').forEach(function (b) { b.hidden = false; });

		function setArranging(on) {
			home.classList.toggle('ts_arranging', on);
			root.classList.toggle('ts_is_arranging', on);
			arrangeBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
			resetBtn.hidden = !on;

			if (!on)
				announce(t('saved'));
		}

		arrangeBtn.addEventListener('click', function () {
			setArranging(!home.classList.contains('ts_arranging'));
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && home.classList.contains('ts_arranging') && !document.querySelector('.ts_dragging'))
				setArranging(false);
		});

		resetBtn.addEventListener('click', function () {
			var all = widgets();
			flip(all, function () {
				all.slice().sort(function (a, b) {
					return parseInt(a.getAttribute('data-default'), 10) - parseInt(b.getAttribute('data-default'), 10);
				}).forEach(function (w) {
					grid.appendChild(w);
				});
			});
			all.forEach(function (w) { setSize(w, defaultSize, true); });
			announce(t('reset'));
			saveLayout();
		});

		grid.addEventListener('click', function (e) {
			var sizeBtn = e.target.closest('[data-ts-size]');
			if (sizeBtn) {
				setSize(sizeBtn.closest('.ts_widget'), sizeBtn.getAttribute('data-ts-size'));
				return;
			}

			var moveBtn = e.target.closest('[data-ts-move]');
			if (moveBtn) {
				var w = moveBtn.closest('.ts_widget');
				move(w, parseInt(moveBtn.getAttribute('data-ts-move'), 10));
				moveBtn.focus();
				return;
			}

			var pinBtn = e.target.closest('[data-ts-pin]');
			if (pinBtn) {
				e.preventDefault();
				togglePin(pinBtn.getAttribute('data-ts-pin'));
			}
		});

		// The handle: arrows move the section; the pointer drags it.
		grid.addEventListener('keydown', function (e) {
			var handle = e.target.closest('.ts_handle');
			if (!handle || !home.classList.contains('ts_arranging'))
				return;

			var step = { ArrowUp: -1, ArrowLeft: -1, ArrowDown: 1, ArrowRight: 1 }[e.key];
			if (!step)
				return;

			e.preventDefault();
			move(handle.closest('.ts_widget'), step);
			handle.focus();
		});

		grid.addEventListener('pointerdown', function (e) {
			var handle = e.target.closest('.ts_handle');
			if (!handle || !home.classList.contains('ts_arranging') || (e.pointerType === 'mouse' && e.button !== 0))
				return;

			e.preventDefault();
			drag(handle.closest('.ts_widget'), handle, e);
		});

		function drag(w, handle, start) {
			var rect = w.getBoundingClientRect();
			var grab = { x: start.clientX - rect.left, y: start.clientY - rect.top };
			var tx = 0, ty = 0, lastX = start.clientX, lastY = start.clientY;
			var scrollTimer = null;
			var cool = 0;

			// Listen on the window, not the handle: moving the section in the page would drop pointer capture.
			w.classList.add('ts_dragging');
			home.classList.add('ts_drag_on');

			function follow() {
				var r = w.getBoundingClientRect();
				var baseX = r.left - tx;
				var baseY = r.top - ty;
				tx = lastX - grab.x - baseX;
				ty = lastY - grab.y - baseY;
				w.style.transform = 'translate(' + tx + 'px, ' + ty + 'px)';
			}

			function reorder() {
				// Let the last swap settle before the next, so sections do not trade back and forth.
				if (Date.now() < cool)
					return;

				var target = null;
				var stack = document.elementsFromPoint ? document.elementsFromPoint(lastX, lastY) : [];
				for (var k = 0; k < stack.length && !target; k++) {
					var hit = stack[k].closest ? stack[k].closest('.ts_widget') : null;
					if (hit && hit !== w && hit.parentNode === grid)
						target = hit;
				}
				if (!target)
					return;

				var all = widgets();
				var from = all.indexOf(w);
				var to = all.indexOf(target);

				flip(all, function () {
					if (from < to)
						grid.insertBefore(w, target.nextSibling);
					else
						grid.insertBefore(w, target);
				}, w);
				cool = Date.now() + 260;
			}

			function edgeScroll() {
				var edge = 70;
				var dy = lastY < edge ? -12 : (lastY > window.innerHeight - edge ? 12 : 0);
				if (dy) {
					window.scrollBy(0, dy);
					follow();
					reorder();
				}
			}

			function onMove(e) {
				lastX = e.clientX;
				lastY = e.clientY;
				follow();
				reorder();
				follow();
			}

			function onEnd() {
				window.removeEventListener('pointermove', onMove);
				window.removeEventListener('pointerup', onEnd);
				window.removeEventListener('pointercancel', onEnd);
				window.clearInterval(scrollTimer);

				var from = 'translate(' + tx + 'px, ' + ty + 'px)';
				w.style.transform = '';
				w.classList.remove('ts_dragging');
				home.classList.remove('ts_drag_on');

				if (!reduce && w.animate)
					w.animate([{ transform: from }, { transform: 'none' }], { duration: 280, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)' });

				announce(t('moved').replace('%1$s', nameOf(w)).replace('%2$d', widgets().indexOf(w) + 1));
				saveLayout();
			}

			window.addEventListener('pointermove', onMove);
			window.addEventListener('pointerup', onEnd);
			window.addEventListener('pointercancel', onEnd);
			scrollTimer = window.setInterval(edgeScroll, 30);
		}
	}

	/* ------------------------------------------------ The conversation */
	function setupConversation() {
		// SMF reveals the "show this post" link of an ignored member by its display style;
		// Tessera hides it with the hidden attribute instead, so lift that here.
		$$('.ts_js_reveal').forEach(function (a) { a.hidden = false; });

		var pill = document.getElementById('ts_reply_pill');
		var reply = document.getElementById('quickreply');
		if (!pill || !reply)
			return;

		var replyVisible = true;

		function docked() {
			// A composer mod that docks the reply box itself (Skull Composer) needs no pill.
			return reply.classList.contains('skc-docked') || !!reply.closest('.skc-docked');
		}

		function update() {
			pill.hidden = docked() || replyVisible || window.scrollY < 300;
		}

		if (window.IntersectionObserver) {
			new IntersectionObserver(function (entries) {
				replyVisible = entries[0].isIntersecting;
				update();
			}, { rootMargin: '0px 0px -80px 0px' }).observe(reply);
		}

		var ticking = false;
		window.addEventListener('scroll', function () {
			if (ticking)
				return;
			ticking = true;
			window.requestAnimationFrame(function () {
				ticking = false;
				update();
			});
		}, { passive: true });

		pill.addEventListener('click', function (e) {
			e.preventDefault();
			reply.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });

			window.setTimeout(function () {
				var box = typeof oEditorID !== 'undefined' ? document.getElementById(oEditorID) : null;
				try {
					if (box && window.sceditor && sceditor.instance(box))
						sceditor.instance(box).focus();
					else if (box)
						box.focus();
				} catch (err) {}
			}, reduce ? 0 : 450);
		});

		update();
	}

	/* ------------------------------------------------ The bar: a softer edge once scrolled */
	function setupBar() {
		var ticking = false;
		function update() {
			ticking = false;
			root.classList.toggle('ts_scrolled', window.scrollY > 8);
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
		setupMenu();
		setupPersonal();
		setupPopoverFallback();
		setupHome();
		setupConversation();
		setupBar();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', start);
	else
		start();
})();
