/**
 * Tangent for SMF 2.1 - light/dark mode and the command palette.
 *
 * @package Tangent
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
 */
(function () {
	'use strict';

	var root = document.documentElement,
		modeKey = 'tangent_mode';

	function load(key) {
		try { return window.localStorage.getItem(key); } catch (e) { return null; }
	}

	function save(key, value) {
		try { window.localStorage.setItem(key, value); } catch (e) {}
	}

	function deviceMode() {
		return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
	}

	// The member's own choice wins, then the admin's default, then the device.
	function chosenMode() {
		var mode = load(modeKey) || root.getAttribute('data-tg-default') || 'auto';
		return mode === 'light' || mode === 'dark' ? mode : deviceMode();
	}

	function applyMode(mode) {
		var button = document.getElementById('tg_mode');
		root.setAttribute('data-tg-mode', mode);
		if (button)
			button.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
	}

	function toggleMode() {
		var mode = root.getAttribute('data-tg-mode') === 'dark' ? 'light' : 'dark';
		save(modeKey, mode);
		applyMode(mode);
	}

	// Runs in the head, before the page paints.
	root.classList.add('tg_js');
	applyMode(chosenMode());

	if (window.matchMedia)
	{
		var query = window.matchMedia('(prefers-color-scheme: dark)');
		var follow = function () { if (!load(modeKey) && (root.getAttribute('data-tg-default') || 'auto') === 'auto') applyMode(deviceMode()); };
		if (query.addEventListener)
			query.addEventListener('change', follow);
	}

	/* ---------- Command palette ---------- */

	var dialog, input, list, form, items = [], shown = [], active = -1, boardsKey;

	function text(el) {
		return (el.textContent || '').replace(/\s+/g, ' ').trim();
	}

	function usable(a) {
		var href = a.getAttribute('href') || '';
		return href !== '' && href.charAt(0) !== '#' && href.indexOf('javascript:') !== 0;
	}

	function add(found, seen, group, label, href, hint) {
		if (!label || !href || seen[href])
			return;
		seen[href] = true;
		found.push({group: group, label: label, href: href, hint: hint || '', key: label.toLowerCase()});
	}

	// Remember the boards seen on the board index so the palette knows them on every page.
	function rememberBoards() {
		var links = document.querySelectorAll('#boardindex_table .info a.subject'), boards = [];
		if (!links.length)
			return;
		for (var i = 0; i < links.length && boards.length < 300; i++)
		{
			var lane = links[i].closest('.main_container'),
				cat = lane ? lane.querySelector('.catbg a, .catbg') : null;
			boards.push({n: text(links[i]), h: links[i].href, c: cat ? text(cat).replace(/\s*\d+$/, '') : ''});
		}
		save(boardsKey, JSON.stringify(boards));
	}

	function collect() {
		var found = [], seen = {}, i, links;

		// The main menu, with each sub-item labelled by its parent.
		links = document.querySelectorAll('#main_menu a[href], #top_info a[href]');
		for (i = 0; i < links.length; i++)
		{
			if (!usable(links[i]))
				continue;
			var parent = links[i].parentNode.closest('ul ul') ? links[i].parentNode.parentNode.closest('li') : null,
				parentLink = parent ? parent.querySelector('a') : null,
				label = text(links[i].querySelector('.textmenu') || links[i]);
			add(found, seen, dialog.dataset.menu, label, links[i].href, parentLink ? text(parentLink.querySelector('.textmenu') || parentLink) : '');
		}

		// Boards, from this page or from the last board index visit.
		var boards = [];
		try { boards = JSON.parse(load(boardsKey) || '[]'); } catch (e) {}
		for (i = 0; i < boards.length; i++)
			add(found, seen, dialog.dataset.boards, boards[i].n, boards[i].h, boards[i].c);

		// Links on the current page: the navigation tree and topic titles.
		links = document.querySelectorAll('.navigate_section a[href], #topic_container .message_index_title a[href], .tg_last_topic a[href]');
		for (i = 0; i < links.length && i < 80; i++)
			if (usable(links[i]))
				add(found, seen, dialog.dataset.page, text(links[i]), links[i].href, '');

		return found;
	}

	function score(item, words) {
		var best = 0;
		for (var i = 0; i < words.length; i++)
		{
			var at = item.key.indexOf(words[i]);
			if (at < 0)
				return -1;
			best += at === 0 ? 3 : (item.key.charAt(at - 1) === ' ' ? 2 : 1);
		}
		return best;
	}

	function render() {
		var q = input.value.trim(), words = q.toLowerCase().split(/\s+/).filter(Boolean), groups = {}, order = [];

		shown = [];
		list.textContent = '';

		if (q !== '' && dialog.dataset.search)
			shown.push({group: '', label: dialog.dataset.search.replace('%1$s', q), search: true});

		var matches = items.map(function (item) {
			return {item: item, s: words.length ? score(item, words) : 0};
		}).filter(function (m) { return m.s >= 0; });
		matches.sort(function (a, b) { return b.s - a.s; });

		matches.forEach(function (m) {
			if (!groups[m.item.group])
			{
				groups[m.item.group] = [];
				order.push(m.item.group);
			}
			if (groups[m.item.group].length < (words.length ? 8 : 6))
				groups[m.item.group].push(m.item);
		});

		// The mode switch is always on offer.
		var dark = root.getAttribute('data-tg-mode') === 'dark';
		var action = {group: dialog.dataset.actions, label: dark ? dialog.dataset.light : dialog.dataset.dark, run: toggleMode, key: ''};
		action.key = action.label.toLowerCase();
		if (!words.length || score(action, words) >= 0)
		{
			if (!groups[action.group])
				order.push(action.group), groups[action.group] = [];
			groups[action.group].push(action);
		}

		order.forEach(function (g) { shown = shown.concat(groups[g]); });

		var lastGroup = null;
		shown.forEach(function (item, n) {
			if (item.group && item.group !== lastGroup)
			{
				var head = document.createElement('li');
				head.className = 'tg_group';
				head.setAttribute('role', 'presentation');
				head.textContent = item.group;
				list.appendChild(head);
				lastGroup = item.group;
			}
			var li = document.createElement('li'), label = document.createElement('span');
			li.id = 'tg_opt_' + n;
			li.className = 'tg_opt' + (item.search ? ' tg_opt_search' : '');
			li.setAttribute('role', 'option');
			li.dataset.n = n;
			label.className = 'tg_opt_label';
			label.textContent = item.label;
			li.appendChild(label);
			if (item.hint)
			{
				var hint = document.createElement('span');
				hint.className = 'tg_opt_hint';
				hint.textContent = item.hint;
				li.appendChild(hint);
			}
			list.appendChild(li);
		});

		if (!shown.length)
		{
			var empty = document.createElement('li');
			empty.className = 'tg_empty';
			empty.setAttribute('role', 'presentation');
			empty.textContent = dialog.dataset.empty;
			list.appendChild(empty);
		}

		highlight(shown.length ? 0 : -1);
	}

	function highlight(n) {
		var old = list.querySelector('.tg_opt.active');
		if (old)
		{
			old.classList.remove('active');
			old.setAttribute('aria-selected', 'false');
		}
		active = n;
		if (n < 0)
		{
			input.removeAttribute('aria-activedescendant');
			return;
		}
		var el = document.getElementById('tg_opt_' + n);
		el.classList.add('active');
		el.setAttribute('aria-selected', 'true');
		input.setAttribute('aria-activedescendant', el.id);
		el.scrollIntoView({block: 'nearest'});
	}

	function choose(n) {
		var item = shown[n];
		if (!item)
			return;
		if (item.search)
			form.submit();
		else if (item.run)
		{
			item.run();
			dialog.close();
		}
		else
			window.location.href = item.href;
	}

	function open() {
		if (dialog.open)
			return;
		items = collect();
		input.value = '';
		render();
		dialog.showModal();
		input.focus();
	}

	function typing(el) {
		return el && (el.isContentEditable || /^(input|textarea|select)$/i.test(el.tagName));
	}

	function initPalette() {
		dialog = document.getElementById('tg_palette');
		if (!dialog || typeof dialog.showModal !== 'function')
			return;

		root.classList.add('tg_palette_ready');
		input = document.getElementById('tg_palette_input');
		list = document.getElementById('tg_palette_list');
		form = dialog.querySelector('form');
		boardsKey = 'tangent_boards_' + dialog.dataset.forum;
		rememberBoards();

		// Show the right shortcut on Macs.
		var keys = document.querySelector('.tg_keys');
		if (keys && /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent))
			keys.textContent = keys.getAttribute('data-mac');

		var opener = document.getElementById('tg_palette_open');
		if (opener)
			opener.addEventListener('click', function (e) {
				e.preventDefault();
				open();
			});

		document.addEventListener('keydown', function (e) {
			if ((e.ctrlKey || e.metaKey) && !e.altKey && e.key && e.key.toLowerCase() === 'k')
			{
				e.preventDefault();
				dialog.open ? dialog.close() : open();
			}
			else if (e.key === '/' && !e.ctrlKey && !e.metaKey && !typing(document.activeElement) && !dialog.open)
			{
				e.preventDefault();
				open();
			}
		});

		input.addEventListener('input', render);
		input.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp')
			{
				e.preventDefault();
				if (shown.length)
					highlight((active + (e.key === 'ArrowDown' ? 1 : -1) + shown.length) % shown.length);
			}
			else if (e.key === 'Enter')
			{
				e.preventDefault();
				if (active >= 0)
					choose(active);
			}
		});

		list.addEventListener('mousemove', function (e) {
			var li = e.target.closest('.tg_opt');
			if (li && +li.dataset.n !== active)
				highlight(+li.dataset.n);
		});
		list.addEventListener('click', function (e) {
			var li = e.target.closest('.tg_opt');
			if (li)
				choose(+li.dataset.n);
		});

		// A click on the backdrop closes it.
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog)
				dialog.close();
		});
	}

	function init() {
		var button = document.getElementById('tg_mode');
		applyMode(root.getAttribute('data-tg-mode'));
		if (button)
			button.addEventListener('click', toggleMode);
		initPalette();
	}

	if (document.readyState === 'loading')
		document.addEventListener('DOMContentLoaded', init);
	else
		init();
})();
