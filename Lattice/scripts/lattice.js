/**
 * Lattice for SMF 2.1 - display options, topic peek and page transitions.
 *
 * Every visible word comes from the page (the language files), so this file holds no text.
 *
 * @package Lattice
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */
(function () {
	'use strict';

	var root = document.documentElement,
		storeKey = 'lattice_display',
		allowed = {
			mode: ['auto', 'light', 'dark'],
			density: ['comfy', 'compact'],
			layout: ['bento', 'list'],
			motion: ['full', 'reduced'],
			fonts: ['theme', 'system'],
			peek: ['on', 'off']
		},
		isGuest = root.getAttribute('data-lt-guest') === '1';

	root.classList.add('lt_js');

	function readStore() {
		try {
			var v = JSON.parse(window.localStorage.getItem(storeKey));
			return v && typeof v === 'object' ? v : {};
		} catch (e) {
			return {};
		}
	}

	function writeStore(key, value) {
		var v = readStore();
		v[key] = value;
		try { window.localStorage.setItem(storeKey, JSON.stringify(v)); } catch (e) {}
	}

	function valid(key, value) {
		return allowed.hasOwnProperty(key) && allowed[key].indexOf(value) !== -1;
	}

	// Guests keep their choices in this browser; apply them before the page paints.
	if (isGuest) {
		var saved = readStore();
		for (var k in saved)
			if (saved.hasOwnProperty(k) && valid(k, saved[k]))
				root.setAttribute('data-lt-' + k, saved[k]);
	}

	function motionAllowed() {
		return root.getAttribute('data-lt-motion') !== 'reduced' &&
			!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
	}

	/* ---------- Page transitions (cross-document View Transitions) ---------- */

	// The clicked board or topic name morphs into the heading of the next page.
	var heroLinks = '.boardindex_table .info a.subject, #topic_container .message_index_title a, .lt_peek_open';

	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a') : null;
		if (!a || !a.matches(heroLinks) || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0)
			return;
		if (a.classList.contains('lt_peek_open')) {
			var subject = document.getElementById('lt_peek_subject');
			if (subject)
				subject.classList.add('lt_vt_hero');
		}
		else
			a.classList.add('lt_vt_hero');
		try { window.sessionStorage.setItem('lattice_vt', '1'); } catch (err) {}
	}, true);

	window.addEventListener('pageswap', function (e) {
		if (e.viewTransition && !motionAllowed())
			e.viewTransition.skipTransition();
	});

	window.addEventListener('pagereveal', function (e) {
		var flag = null;
		try {
			flag = window.sessionStorage.getItem('lattice_vt');
			window.sessionStorage.removeItem('lattice_vt');
		} catch (err) {}

		if (!e.viewTransition)
			return;
		if (!motionAllowed()) {
			e.viewTransition.skipTransition();
			return;
		}
		if (!flag)
			return;

		var heading = document.querySelector('#display_head .display_title');
		if (!heading)
			return;
		heading.classList.add('lt_vt_hero');
		e.viewTransition.finished.then(function () {
			heading.classList.remove('lt_vt_hero');
		});
	});

	// Coming back from the browser's cache: forget the old morph.
	window.addEventListener('pageshow', function () {
		var old = document.querySelectorAll('.lt_vt_hero');
		for (var i = 0; i < old.length; i++)
			old[i].classList.remove('lt_vt_hero');
	});

	/* ---------- The Display panel ---------- */

	function initPanel() {
		var form = document.querySelector('#lt_display .lt_panel_form');
		if (!form)
			return;

		// Guests' saved choices may differ from what the server ticked.
		var sets = form.querySelectorAll('fieldset[data-lt-option]');
		for (var i = 0; i < sets.length; i++) {
			var key = sets[i].getAttribute('data-lt-option'),
				current = root.getAttribute('data-lt-' + key),
				radio = sets[i].querySelector('input[value="' + current + '"]');
			if (radio)
				radio.checked = true;
		}

		form.addEventListener('submit', function (e) { e.preventDefault(); });

		form.addEventListener('change', function (e) {
			var input = e.target,
				set = input.closest('fieldset[data-lt-option]');
			if (!set || !input.checked)
				return;

			var key = set.getAttribute('data-lt-option'),
				value = input.value;
			if (!valid(key, value))
				return;

			var apply = function () {
				root.setAttribute('data-lt-' + key, value);
			};

			// Animate the change itself where the browser can.
			if (document.startViewTransition && motionAllowed() && (key === 'mode' || key === 'layout' || key === 'density'))
				document.startViewTransition(apply);
			else
				apply();

			if (isGuest)
				writeStore(key, value);
			else if (typeof smf_setThemeOption === 'function')
				smf_setThemeOption('lt_' + key, value, root.getAttribute('data-lt-theme'), window.smf_session_id, window.smf_session_var);
		});
	}

	/* ---------- Topic peek ---------- */

	var peekReady = false;

	function initPeek() {
		var dialog = document.getElementById('lt_peek'),
			list = document.getElementById('topic_container');

		if (!dialog || !list || peekReady)
			return;
		peekReady = true;

		var label = dialog.getAttribute('data-lt-label'),
			title = dialog.getAttribute('data-lt-title'),
			links = list.querySelectorAll('.message_index_title span[id^="msg_"] > a');

		for (var i = 0; i < links.length; i++) {
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'lt_peek_btn';
			btn.setAttribute('aria-haspopup', 'dialog');
			btn.title = title;
			btn.textContent = label;
			btn.lattice_link = links[i];
			(links[i].closest('.message_index_title') || links[i].parentNode).appendChild(btn);
		}

		list.addEventListener('click', function (e) {
			var btn = e.target.closest ? e.target.closest('.lt_peek_btn') : null;
			if (!btn || root.getAttribute('data-lt-peek') !== 'on')
				return;
			e.preventDefault();
			openPeek(dialog, btn.lattice_link, btn.closest('#topic_container > div'));
		});

		dialog.querySelector('.lt_peek_close').addEventListener('click', function () { dialog.close(); });

		// A click on the backdrop closes it.
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog)
				dialog.close();
		});
	}

	var peekRequest = 0;

	function openPeek(dialog, link, row) {
		var subject = dialog.querySelector('.lt_peek_subject'),
			author = dialog.querySelector('.lt_peek_author'),
			body = dialog.querySelector('.lt_peek_body'),
			loading = dialog.querySelector('.lt_peek_loading'),
			error = dialog.querySelector('.lt_peek_error'),
			open = dialog.querySelector('.lt_peek_open'),
			latest = dialog.querySelector('.lt_peek_latest'),
			last = row ? row.querySelector('.lastpost a[href*="topic="], .lastpost a[href*="topic,"]') : null,
			request = ++peekRequest;

		subject.textContent = link.textContent;
		open.href = link.href;
		latest.hidden = !last;
		if (last)
			latest.href = last.href;
		author.hidden = true;
		body.hidden = true;
		error.hidden = true;
		loading.hidden = false;
		author.textContent = '';
		body.textContent = '';

		if (!dialog.open)
			dialog.showModal();

		fetch(link.href, { credentials: 'same-origin' })
			.then(function (r) {
				if (!r.ok)
					throw new Error(r.status);
				return r.text();
			})
			.then(function (html) {
				if (request !== peekRequest)
					return;

				var doc = new DOMParser().parseFromString(html, 'text/html'),
					post = doc.querySelector('#forumposts .post_wrapper'),
					inner = post ? post.querySelector('.postarea .inner') : null;

				if (!inner)
					throw new Error('no post');

				var poster = post.querySelector('.poster h4'),
					avatar = post.querySelector('.poster img.avatar'),
					when = post.querySelector('.keyinfo .postinfo .smalltext');

				if (avatar)
					author.appendChild(clean(avatar));
				if (poster) {
					var name = document.createElement('strong');
					name.textContent = poster.textContent.trim();
					author.appendChild(name);
				}
				if (when) {
					var time = document.createElement('span');
					time.textContent = when.textContent.trim();
					author.appendChild(time);
				}

				body.appendChild(clean(inner));
				loading.hidden = true;
				author.hidden = !author.firstChild;
				body.hidden = false;
				body.scrollTop = 0;
			})
			.catch(function () {
				if (request !== peekRequest)
					return;
				loading.hidden = true;
				error.hidden = false;
			});
	}

	// Copies a node from the fetched page without scripts, inline handlers or ids.
	function clean(node) {
		var copy = document.importNode(node, true),
			bad = copy.querySelectorAll('script, noscript, form, input, button, textarea, select');
		for (var i = 0; i < bad.length; i++)
			bad[i].parentNode.removeChild(bad[i]);

		var all = [copy].concat(Array.prototype.slice.call(copy.querySelectorAll('*')));
		for (var j = 0; j < all.length; j++) {
			all[j].removeAttribute('id');
			for (var a = all[j].attributes.length - 1; a >= 0; a--) {
				var n = all[j].attributes[a].name;
				if (n.indexOf('on') === 0 || ((n === 'href' || n === 'src') && /^\s*javascript:/i.test(all[j].attributes[a].value)))
					all[j].removeAttribute(n);
			}
		}
		return copy;
	}

	document.addEventListener('DOMContentLoaded', function () {
		initPanel();
		initPeek();
	});
})();
