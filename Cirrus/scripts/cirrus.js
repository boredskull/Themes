/*
 * Cirrus 1.0.1 by BoredSkull (https://boredskull.net), ISC licence.
 *
 * - The halo: SMF's main menu as a radial wheel. Open it from the orb in the
 *   capsule, the halo tile on the board index, or the M key. Turn it with the
 *   pointer (by angle), the arrow keys or Tab; the centre shows the chosen
 *   section's own links. 1 to 9 jump straight to an item. Esc closes it.
 * - The mode switch (auto, light, dark), remembered in this browser.
 * - The sky picker: saves the variant to the member's profile, then reloads in it.
 * - The capsule slims once the page scrolls.
 * - A soft light follows the pointer across cards, tiles and topics.
 * - Glide: the board or topic you open morphs into the next page's heading,
 *   using cross-document view transitions where the browser has them.
 * - A reading-line fallback for browsers without scroll-driven animations.
 */
(function () {
	'use strict';

	var root = document.documentElement;

	function typing(el) {
		if (!el)
			return false;
		var tag = el.tagName;
		return tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || el.isContentEditable;
	}

	/* ------------------------------------------------ The halo */
	function setupHalo() {
		var wheel = document.getElementById('c_wheel');
		var orb = document.getElementById('c_orb');
		var menu = document.querySelector('#main_menu .menu_nav');
		if (!wheel || !orb || !menu)
			return;

		var ring = wheel.querySelector('.c_wheel_ring');
		var core = wheel.querySelector('.c_wheel_core');
		var coreName = wheel.querySelector('.c_wheel_name');
		var subs = wheel.querySelector('.c_wheel_subs');
		var closer = wheel.querySelector('.c_wheel_close');
		var items = [];
		var selected = 0;
		var opener = null;
		var lastPointer = 'mouse';

		// Read SMF's menu: the top level becomes the ring, the second level the centre.
		function read() {
			var out = [];
			var lis = menu.children;
			for (var i = 0; i < lis.length; i++) {
				var link = lis[i].querySelector(':scope > a');
				if (!link)
					continue;
				var text = link.querySelector('.textmenu');
				var name = '';
				if (text) {
					for (var t = 0; t < text.childNodes.length; t++)
						if (text.childNodes[t].nodeType === 3)
							name += text.childNodes[t].nodeValue;
				}
				name = (name || link.textContent).trim();

				var children = [];
				var sub = lis[i].querySelectorAll(':scope > ul > li > a');
				for (var s = 0; s < sub.length; s++)
					children.push(sub[s]);

				out.push({
					src: link,
					name: name,
					icon: link.querySelector('.main_icons'),
					amt: text ? text.querySelector('.amt') : null,
					active: link.classList.contains('active'),
					children: children
				});
			}
			return out;
		}

		function build() {
			var old = ring.querySelectorAll('.c_wheel_item');
			for (var i = 0; i < old.length; i++)
				ring.removeChild(old[i]);
			items = [];

			var list = read();
			var n = list.length;
			ring.style.setProperty('--n', String(Math.max(n, 1)));

			list.forEach(function (entry, j) {
				var a = document.createElement('a');
				a.className = 'c_wheel_item';
				a.href = entry.src.getAttribute('href');
				a.setAttribute('role', 'menuitem');
				if (entry.src.target)
					a.target = entry.src.target;
				if (entry.src.hasAttribute('onclick')) {
					// Keep SMF's own behaviour for items that open overlays.
					a.addEventListener('click', function (e) {
						if (entry.src.onclick && entry.src.onclick.call(entry.src, e) === false) {
							e.preventDefault();
							close(true);
						}
					});
				}
				a.style.setProperty('--a', (360 / n * j) + 'deg');
				a.style.setProperty('--i', String(j));
				if (entry.active)
					a.classList.add('c_wheel_here');

				var icon = document.createElement('span');
				icon.className = 'c_wheel_glyph';
				if (entry.icon)
					icon.appendChild(entry.icon.cloneNode(true));
				else
					icon.textContent = entry.name.charAt(0);
				a.appendChild(icon);

				var label = document.createElement('span');
				label.className = 'c_wheel_label';
				label.textContent = entry.name;
				a.appendChild(label);

				if (j < 9) {
					var key = document.createElement('span');
					key.className = 'c_wheel_key';
					key.setAttribute('aria-hidden', 'true');
					key.textContent = String(j + 1);
					a.appendChild(key);
				}

				if (entry.amt) {
					var amt = entry.amt.cloneNode(true);
					a.appendChild(amt);
				}

				a.addEventListener('mouseenter', function () { select(j); });
				a.addEventListener('focus', function () { select(j); });
				a.addEventListener('click', function (e) {
					// On touch, a first tap on a section with its own links shows them in the centre.
					if (lastPointer === 'touch' && entry.children.length && selected !== j) {
						e.preventDefault();
						select(j);
					}
				});

				ring.appendChild(a);
				items.push({ el: a, name: entry.name, children: entry.children });
			});
		}

		function select(i) {
			if (!items.length)
				return;
			selected = (i + items.length) % items.length;
			for (var k = 0; k < items.length; k++) {
				items[k].el.classList.toggle('c_wheel_sel', k === selected);
				items[k].el.setAttribute('aria-current', k === selected ? 'true' : 'false');
			}
			ring.style.setProperty('--sel', (360 / items.length * selected) + 'deg');
			coreName.textContent = items[selected].name;

			// The centre: this section's own links.
			subs.textContent = '';
			items[selected].children.forEach(function (child) {
				var li = document.createElement('li');
				var a = document.createElement('a');
				a.href = child.getAttribute('href');
				if (child.target)
					a.target = child.target;
				a.textContent = child.textContent.trim();
				li.appendChild(a);
				subs.appendChild(li);
			});
			core.classList.toggle('c_has_subs', items[selected].children.length > 0);
		}

		function focusSelected() {
			if (items[selected])
				items[selected].el.focus({ preventScroll: true });
		}

		function open() {
			if (!wheel.hidden)
				return;
			opener = document.activeElement;
			build();
			wheel.hidden = false;
			root.classList.add('c_wheel_open');
			orb.setAttribute('aria-expanded', 'true');

			var current = 0;
			for (var i = 0; i < items.length; i++)
				if (items[i].el.classList.contains('c_wheel_here')) {
					current = i;
					break;
				}
			select(current);
			focusSelected();
		}

		function close(keepFocus) {
			if (wheel.hidden)
				return;
			wheel.classList.add('c_wheel_leaving');
			root.classList.remove('c_wheel_open');
			orb.setAttribute('aria-expanded', 'false');

			var done = function () {
				wheel.classList.remove('c_wheel_leaving');
				wheel.hidden = true;
			};
			if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)
				done();
			else
				window.setTimeout(done, 220);

			if (!keepFocus && opener && opener.focus)
				opener.focus({ preventScroll: true });
		}

		orb.addEventListener('click', function () {
			if (wheel.hidden)
				open();
			else
				close();
		});

		document.addEventListener('click', function (e) {
			var trigger = e.target.closest ? e.target.closest('[data-c-open-wheel]') : null;
			if (trigger) {
				e.preventDefault();
				open();
			}
		});

		closer.addEventListener('click', function () { close(); });

		wheel.addEventListener('pointerdown', function (e) {
			lastPointer = e.pointerType || 'mouse';
		});

		// A click on the open sky around the wheel closes it.
		wheel.addEventListener('click', function (e) {
			if (e.target === wheel || e.target.classList.contains('c_wheel_stage'))
				close();
		});

		// The pointer chooses by angle, as a stick would, outside the centre.
		wheel.addEventListener('pointermove', function (e) {
			if (!items.length || e.pointerType === 'touch')
				return;
			var box = ring.getBoundingClientRect();
			var dx = e.clientX - (box.left + box.width / 2);
			var dy = e.clientY - (box.top + box.height / 2);
			var dist = Math.sqrt(dx * dx + dy * dy);
			if (dist < box.width * 0.25 || dist > box.width * 0.75)
				return;
			if (root.getAttribute('dir') === 'rtl')
				dx = -dx;
			var angle = (Math.atan2(dx, -dy) * 180 / Math.PI + 360) % 360;
			var i = Math.round(angle / (360 / items.length)) % items.length;
			if (i !== selected) {
				select(i);
				focusSelected();
			}
		});

		wheel.addEventListener('keydown', function (e) {
			var k = e.key;
			var inCore = core.contains(document.activeElement);

			if (k === 'Escape' || ((k === 'm' || k === 'M') && !e.ctrlKey && !e.metaKey && !e.altKey)) {
				e.preventDefault();
				close();
			}
			else if (!inCore && (k === 'ArrowRight' || k === 'ArrowDown')) {
				e.preventDefault();
				select(selected + 1);
				focusSelected();
			}
			else if (!inCore && (k === 'ArrowLeft' || k === 'ArrowUp')) {
				e.preventDefault();
				select(selected - 1);
				focusSelected();
			}
			else if (k === 'Home' || k === 'End') {
				e.preventDefault();
				select(k === 'Home' ? 0 : items.length - 1);
				focusSelected();
			}
			else if (/^[1-9]$/.test(k) && items[k - 1] && !e.ctrlKey && !e.metaKey && !e.altKey) {
				e.preventDefault();
				items[k - 1].el.click();
			}
			else if (inCore && (k === 'ArrowDown' || k === 'ArrowUp')) {
				// Up and down move through the centre's links.
				e.preventDefault();
				var links = subs.querySelectorAll('a');
				var at = Array.prototype.indexOf.call(links, document.activeElement);
				var next = links[at + (k === 'ArrowDown' ? 1 : -1)];
				if (next)
					next.focus();
				else
					focusSelected();
			}
			else if (k === 'Tab') {
				// Tab goes from the chosen item into its links, then on round the ring.
				var order = [items[selected].el].concat(Array.prototype.slice.call(subs.querySelectorAll('a')), [closer]);
				var pos = order.indexOf(document.activeElement);
				e.preventDefault();
				if (e.shiftKey) {
					if (pos <= 0) {
						select(selected - 1);
						focusSelected();
					}
					else
						order[pos - 1].focus();
				}
				else if (pos === -1 || pos >= order.length - 1) {
					select(selected + 1);
					focusSelected();
				}
				else
					order[pos + 1].focus();
			}
		});

		// M anywhere opens the halo (but not while typing).
		document.addEventListener('keydown', function (e) {
			if (!wheel.hidden || e.ctrlKey || e.metaKey || e.altKey || typing(e.target))
				return;
			if (e.key === 'm' || e.key === 'M') {
				e.preventDefault();
				open();
			}
		});

		// The orb's ring shows one notch per menu item.
		orb.style.setProperty('--n', String(Math.max(menu.children.length, 1)));
		root.classList.add('c_halo_ready');
	}

	/* ------------------------------------------------ Mode switch */
	function setupMode() {
		var button = document.getElementById('c_mode');
		if (!button)
			return;

		var order = ['auto', 'light', 'dark'];
		var label = button.querySelector('.c_mode_label');

		function show(mode) {
			root.setAttribute('data-c-mode', mode);
			button.setAttribute('data-current', mode);
			var text = button.getAttribute('data-mode-' + mode) || mode;
			if (label)
				label.textContent = text;
			button.setAttribute('aria-label', button.getAttribute('title') + ': ' + text);
		}

		show(root.getAttribute('data-c-mode') || 'light');

		button.addEventListener('click', function () {
			var next = order[(order.indexOf(root.getAttribute('data-c-mode') || 'light') + 1) % order.length];
			root.classList.add('c_mode_shift');
			show(next);
			try { window.localStorage.setItem('cirrus_mode', next); } catch (e) {}
			window.setTimeout(function () { root.classList.remove('c_mode_shift'); }, 450);
		});
	}

	/* ------------------------------------------------ Sky picker */
	function setupSkies() {
		var group = document.querySelector('.c_skies');
		if (!group)
			return;

		group.addEventListener('click', function (e) {
			var swatch = e.target.closest('.c_swatch');
			if (!swatch || e.metaKey || e.ctrlKey || e.shiftKey)
				return;

			e.preventDefault();
			var variant = swatch.getAttribute('data-variant');

			group.querySelectorAll('.c_swatch').forEach(function (el) {
				el.classList.toggle('c_swatch_on', el === swatch);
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
			root.classList.toggle('c_scrolled', window.scrollY > 24);
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		update();
	}

	/* ------------------------------------------------ Pointer light */
	function setupLight() {
		if (!window.matchMedia || !window.matchMedia('(hover: hover)').matches)
			return;

		document.addEventListener('pointermove', function (e) {
			var card = e.target.closest ? e.target.closest('.c_card, .c_topic, .c_tile') : null;
			if (!card)
				return;

			var box = card.getBoundingClientRect();
			card.style.setProperty('--c-x', Math.round(e.clientX - box.left) + 'px');
			card.style.setProperty('--c-y', Math.round(e.clientY - box.top) + 'px');
		}, { passive: true });
	}

	/* ------------------------------------------------ Glide (view transitions) */
	var pending = null;

	// The link inside a board card or topic row that we morph from.
	function glideSource(link) {
		var card = link.closest('.c_card');
		if (card && link.matches('.info .subject') && link.id)
			return { el: link, sel: '#' + link.id };

		var topic = link.closest('.c_topic');
		if (topic && link.closest('.message_index_title')) {
			var holder = link.closest('[id^="msg_"]');
			return holder ? { el: holder, sel: '#' + holder.id } : null;
		}

		return null;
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

			var head = document.querySelector('.c_head .display_title');
			if (head)
				head.style.viewTransitionName = 'none';

			pending.el.style.viewTransitionName = 'c-glide';
			try {
				window.sessionStorage.setItem('cirrus_glide', JSON.stringify({ url: window.location.href, sel: pending.sel }));
			} catch (err) {}
		});

		// Coming back from the browser's page cache: clear any names left from leaving.
		window.addEventListener('pageshow', function (e) {
			if (!e.persisted)
				return;

			var named = document.querySelectorAll('[style*="view-transition-name"]');
			for (var i = 0; i < named.length; i++)
				named[i].style.viewTransitionName = '';
		});
	}

	/* ------------------------------------------------ Reading line fallback */
	function setupProgress() {
		if (!document.getElementById('c_progress') || !document.getElementById('forumposts'))
			return;

		root.classList.add('c_reading');

		if (window.CSS && CSS.supports && CSS.supports('animation-timeline', 'scroll()'))
			return;

		root.classList.add('c_progress_js');

		var ticking = false;
		function update() {
			ticking = false;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			root.style.setProperty('--c-progress', max > 0 ? Math.min(1, window.scrollY / max).toFixed(4) : '0');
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
		setupHalo();
		setupMode();
		setupSkies();
		setupCapsule();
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
