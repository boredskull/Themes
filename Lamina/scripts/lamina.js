/**
 * Lamina for SMF 2.1
 *
 * The command centre (Ctrl + K), the one-row main menu, the perspective switch,
 * and the reading aids on topics. Everything here is an enhancement: without
 * JavaScript the forum works as SMF's own templates do.
 *
 * @package Lamina
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var data = window.lm_cmd || { items: [], search: '', txt: {} };
	var txt = data.txt || {};

	root.classList.add('lm_js');

	function el(tag, className, text) {
		var node = doc.createElement(tag);
		if (className)
			node.className = className;
		if (text != null)
			node.textContent = text;
		return node;
	}

	/* ------------------------------------------------------------------
	   The command centre
	   ------------------------------------------------------------------ */
	var cmd = null, cmdInput = null, cmdList = null, cmdResults = [], cmdIndex = 0, cmdReturn = null;

	function buildCommand() {
		cmd = el('div', 'lm_cmd');
		cmd.hidden = true;
		cmd.setAttribute('role', 'dialog');
		cmd.setAttribute('aria-modal', 'true');
		cmd.setAttribute('aria-label', txt.title || '');

		var panel = el('div', 'lm_cmd_panel');
		var field = el('div', 'lm_cmd_field');
		var icon = el('span', 'lm_icon lm_i_search');
		icon.setAttribute('aria-hidden', 'true');

		cmdInput = el('input');
		cmdInput.type = 'text';
		cmdInput.setAttribute('placeholder', txt.placeholder || '');
		cmdInput.setAttribute('aria-label', txt.title || '');
		cmdInput.setAttribute('role', 'combobox');
		cmdInput.setAttribute('aria-expanded', 'true');
		cmdInput.setAttribute('aria-controls', 'lm_cmd_list');
		cmdInput.setAttribute('autocomplete', 'off');

		cmdList = el('ul', 'lm_cmd_list');
		cmdList.id = 'lm_cmd_list';
		cmdList.setAttribute('role', 'listbox');

		field.appendChild(icon);
		field.appendChild(cmdInput);
		panel.appendChild(field);
		panel.appendChild(cmdList);
		panel.appendChild(el('div', 'lm_cmd_hint', txt.hint || ''));
		cmd.appendChild(panel);
		doc.body.appendChild(cmd);

		cmd.addEventListener('mousedown', function (e) {
			if (e.target === cmd)
				closeCommand();
		});
		cmdInput.addEventListener('input', function () {
			cmdIndex = 0;
			renderCommand();
		});
		cmdInput.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				if (cmdResults.length) {
					cmdIndex = (cmdIndex + (e.key === 'ArrowDown' ? 1 : -1) + cmdResults.length) % cmdResults.length;
					markCommand();
				}
			}
			else if (e.key === 'Enter') {
				e.preventDefault();
				runCommand(cmdResults[cmdIndex]);
			}
			else if (e.key === 'Escape') {
				e.preventDefault();
				closeCommand();
			}
			else if (e.key === 'Tab') {
				e.preventDefault();
			}
		});
	}

	function matchCommand(query) {
		var items = data.items || [];
		if (!query)
			return items.slice(0, 12);

		var q = query.toLowerCase(), starts = [], contains = [];
		for (var i = 0; i < items.length; i++) {
			var title = items[i].t.toLowerCase();
			if (title.indexOf(q) === 0)
				starts.push(items[i]);
			else if (title.indexOf(q) > -1 || (items[i].g || '').toLowerCase().indexOf(q) > -1)
				contains.push(items[i]);
		}
		return starts.concat(contains).slice(0, 12);
	}

	function renderCommand() {
		var query = cmdInput.value.trim();
		cmdResults = matchCommand(query);

		if (query && data.search)
			cmdResults.push({ t: (txt.search_for || '%1$s').replace('%1$s', query), u: '', g: '', search: query });

		cmdList.textContent = '';

		if (!cmdResults.length) {
			cmdList.appendChild(el('li', 'lm_cmd_empty', txt.none || ''));
			return;
		}

		cmdResults.forEach(function (item, index) {
			var li = el('li', 'lm_cmd_item');
			li.id = 'lm_cmd_' + index;
			li.setAttribute('role', 'option');
			li.appendChild(el('span', 'lm_cmd_title', item.t));
			if (item.g)
				li.appendChild(el('span', 'lm_cmd_group', item.g));
			li.addEventListener('mousemove', function () {
				if (cmdIndex !== index) {
					cmdIndex = index;
					markCommand();
				}
			});
			li.addEventListener('click', function () {
				runCommand(item);
			});
			cmdList.appendChild(li);
		});
		markCommand();
	}

	function markCommand() {
		var options = cmdList.querySelectorAll('.lm_cmd_item');
		for (var i = 0; i < options.length; i++)
			options[i].setAttribute('aria-selected', i === cmdIndex ? 'true' : 'false');
		if (options[cmdIndex]) {
			cmdInput.setAttribute('aria-activedescendant', options[cmdIndex].id);
			options[cmdIndex].scrollIntoView({ block: 'nearest' });
		}
	}

	function runCommand(item) {
		if (!item) {
			var query = cmdInput.value.trim();
			if (query && data.search)
				item = { search: query };
			else
				return;
		}

		if (item.search != null)
			window.location.href = data.search + ';search=' + encodeURIComponent(item.search);
		else if (item.v)
			pickVariant(item.v);
		else if (item.u)
			window.location.href = item.u;
	}

	function openCommand() {
		if (!cmd)
			buildCommand();
		cmdReturn = doc.activeElement;
		cmd.hidden = false;
		root.classList.add('lm_cmd_open');
		cmdInput.value = '';
		cmdIndex = 0;
		renderCommand();
		cmdInput.focus();
	}

	function closeCommand() {
		if (!cmd || cmd.hidden)
			return;
		cmd.hidden = true;
		root.classList.remove('lm_cmd_open');
		if (cmdReturn && cmdReturn.focus)
			cmdReturn.focus();
	}

	doc.addEventListener('keydown', function (e) {
		if ((e.ctrlKey || e.metaKey) && !e.altKey && (e.key === 'k' || e.key === 'K')) {
			e.preventDefault();
			if (cmd && !cmd.hidden)
				closeCommand();
			else
				openCommand();
		}
	});

	var dockButton = doc.querySelector('.lm_dock [data-lm-command]');
	if (dockButton && data.items) {
		dockButton.hidden = false;
		dockButton.addEventListener('click', openCommand);
	}

	/* ------------------------------------------------------------------
	   The main menu stays on one row: what does not fit goes into More
	   ------------------------------------------------------------------ */
	var nav = doc.querySelector('#main_menu .dropmenu.menu_nav');
	var navItems = nav ? Array.prototype.slice.call(nav.children) : [];
	var more = null, moreList = null;

	function layoutMenu() {
		if (!nav)
			return;

		navItems.forEach(function (item) {
			nav.appendChild(item);
		});
		if (more && more.parentNode)
			more.parentNode.removeChild(more);

		if (window.innerWidth <= 560 || nav.scrollWidth <= nav.clientWidth + 1)
			return;

		if (!more) {
			more = el('li', 'lm_more subsections');
			var link = el('a', '', txt.more || '');
			link.href = '#';
			link.setAttribute('aria-haspopup', 'true');
			link.addEventListener('click', function (e) {
				e.preventDefault();
			});
			moreList = el('ul');
			more.appendChild(link);
			more.appendChild(moreList);
		}
		moreList.textContent = '';
		nav.appendChild(more);

		var visible = navItems.slice();
		while (visible.length > 1 && nav.scrollWidth > nav.clientWidth + 1) {
			var last = visible.pop();
			moreList.insertBefore(last, moreList.firstChild);
		}
	}

	if (nav) {
		layoutMenu();
		var menuTimer = null;
		window.addEventListener('resize', function () {
			clearTimeout(menuTimer);
			menuTimer = setTimeout(layoutMenu, 120);
		});
		if (doc.fonts && doc.fonts.ready)
			doc.fonts.ready.then(layoutMenu);
	}

	/* ------------------------------------------------------------------
	   The perspective switch on the board index
	   ------------------------------------------------------------------ */
	Array.prototype.forEach.call(doc.querySelectorAll('[data-lm-option]'), function (link) {
		link.addEventListener('click', function (e) {
			if (typeof smf_scripturl === 'undefined' || typeof smf_session_id === 'undefined')
				return;

			e.preventDefault();

			var url = smf_prepareScriptUrl(smf_scripturl) + 'action=jsoption;var=' + encodeURIComponent(link.getAttribute('data-lm-option')) +
				';val=' + encodeURIComponent(link.getAttribute('data-lm-value')) + ';' + smf_session_var + '=' + smf_session_id +
				(data.theme ? ';th=' + data.theme : '') + ';time=' + Date.now();
			var done = function () {
				window.location.reload();
			};
			var ping = new Image();
			ping.onload = done;
			ping.onerror = done;
			ping.src = url;
		});
	});

	/* ------------------------------------------------------------------
	   Variants: members' choices are saved to their profile; guests keep
	   theirs for the visit. Either way the current page reloads.
	   ------------------------------------------------------------------ */
	function pickVariant(variant) {
		// The address of this page, without a variant or a #post.
		var here = window.location.href.split('#')[0].replace(/([?;&])variant=[a-z]*[;&]?/, '$1').replace(/[?;&]$/, '');

		if (!data.member || typeof smf_scripturl === 'undefined' || typeof smf_session_id === 'undefined') {
			window.location.href = here + (here.indexOf('?') > -1 ? ';' : '?') + 'variant=' + encodeURIComponent(variant);
			return;
		}

		var go = function () {
			if (here === window.location.href.split('#')[0])
				window.location.reload();
			else
				window.location.href = here;
		};
		// "variant=saved" clears any choice SMF remembers for the visit, which would win over the saved one.
		var ping = new Image();
		ping.onload = go;
		ping.onerror = go;
		ping.src = smf_prepareScriptUrl(smf_scripturl) + 'action=jsoption;var=theme_variant;val=' + encodeURIComponent(variant) +
			';' + smf_session_var + '=' + smf_session_id + (data.theme ? ';th=' + data.theme : '') + ';variant=saved;time=' + Date.now();
	}

	doc.addEventListener('click', function (e) {
		var swatch = e.target.closest ? e.target.closest('[data-lm-variant]') : null;
		if (!swatch)
			return;
		e.preventDefault();
		pickVariant(swatch.getAttribute('data-lm-variant'));
	});

	/* ------------------------------------------------------------------
	   The visual editor is a page of its own, with SMF's black text. In the
	   dark variants it gets the variant's colours.
	   ------------------------------------------------------------------ */
	function darkEditor() {
		Array.prototype.forEach.call(doc.querySelectorAll('.sceditor-container iframe'), function (frame) {
			var page = null;
			try {
				page = frame.contentDocument;
			}
			catch (e) {}
			if (!page || !page.head)
				return;
			var look = getComputedStyle(doc.documentElement);
			var style = page.createElement('style');
			style.textContent = 'html, body { background: ' + look.getPropertyValue('--lm-surface') + '; color-scheme: dark; }' +
				'html, body, p, li, table, code::before { color: #f3f2ed; } a { color: ' + look.getPropertyValue('--lm-accent-ink') + '; }' +
				'blockquote, code { background: ' + look.getPropertyValue('--lm-surface-2') + ' !important; color: #f3f2ed !important; border-color: #4a5160 !important; }';
			page.head.appendChild(style);
			frame.style.colorScheme = 'dark'; // or the browser paints white round the page
		});
	}
	// SMF builds the editor once the page has loaded, so wait for it to appear.
	if (/lm_v_(graphite|obsidian)/.test(doc.body.className) && doc.querySelector('textarea') && 'MutationObserver' in window)
		new MutationObserver(function (changes, observer) {
			if (doc.querySelector('.sceditor-container iframe')) {
				observer.disconnect();
				darkEditor();
			}
		}).observe(doc.body, { childList: true, subtree: true });

	/* ------------------------------------------------------------------
	   Topics: reading progress, author details, long quotes
	   ------------------------------------------------------------------ */
	var posts = doc.getElementById('forumposts');

	if (posts) {
		var bar = el('div', 'lm_progress');
		bar.setAttribute('role', 'progressbar');
		bar.setAttribute('aria-label', txt.progress || '');
		bar.setAttribute('aria-valuemin', '0');
		bar.setAttribute('aria-valuemax', '100');
		doc.body.appendChild(bar);

		var ticking = false;
		var updateProgress = function () {
			var box = posts.getBoundingClientRect();
			var total = box.height - window.innerHeight * 0.6;
			var done = total > 0 ? Math.min(1, Math.max(0, -box.top / total)) : 1;
			bar.style.transform = 'scaleX(' + done.toFixed(3) + ')';
			bar.setAttribute('aria-valuenow', Math.round(done * 100));
			ticking = false;
		};
		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateProgress);
			}
		}, { passive: true });
		updateProgress();

		if (doc.body.classList.contains('lm_posts_timeline')) {
			Array.prototype.forEach.call(posts.querySelectorAll('.poster'), function (poster, index) {
				var info = poster.querySelector('ul.user_info');
				if (!info)
					return;
				var toggle = el('button', 'lm_details_toggle', txt.details || '');
				toggle.type = 'button';
				toggle.setAttribute('aria-expanded', 'false');
				if (!info.id)
					info.id = 'lm_user_info_' + index;
				toggle.setAttribute('aria-controls', info.id);
				toggle.addEventListener('click', function () {
					var open = poster.classList.toggle('lm_details_open');
					toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				});
				poster.appendChild(toggle);
			});
		}

		var topic = data.topic;
		var postList = Array.prototype.slice.call(posts.querySelectorAll('.windowbg[id^="msg"]'));

		// The opening post reads as the lead.
		if (topic && topic.op_here && topic.op) {
			var op = doc.getElementById('msg' + topic.op);
			if (op)
				op.classList.add('lm_op');
		}

		// The topic bar: the title, how far you are, and Reply.
		var head = doc.getElementById('display_head');
		if (topic && head && 'IntersectionObserver' in window) {
			var topicbar = el('div', 'lm_topicbar');
			topicbar.setAttribute('aria-hidden', 'true');
			topicbar.appendChild(el('span', 'lm_topicbar_title', topic.subject || ''));
			var meter = el('span', 'lm_topicbar_meter');
			var meterFill = el('i');
			meter.appendChild(meterFill);
			topicbar.appendChild(meter);
			if (topic.reply) {
				var replyLink = el('a', 'button lm_primary', txt.reply || '');
				replyLink.href = topic.reply;
				replyLink.tabIndex = -1;
				topicbar.appendChild(replyLink);
			}
			doc.body.appendChild(topicbar);

			new IntersectionObserver(function (entries) {
				var gone = !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
				topicbar.classList.toggle('lm_show', gone);
			}, { rootMargin: '-90px 0px 0px 0px' }).observe(head);

			window.addEventListener('scroll', function () {
				var box = posts.getBoundingClientRect();
				var total = box.height - window.innerHeight * 0.6;
				var done = total > 0 ? Math.min(1, Math.max(0, -box.top / total)) : 1;
				meterFill.style.transform = 'scaleX(' + done.toFixed(3) + ')';
			}, { passive: true });
		}

		// The navigator: every post on this page, and where you are.
		if (postList.length > 1 && 'IntersectionObserver' in window) {
			var navBox = el('nav', 'lm_navigator');
			navBox.setAttribute('aria-label', txt.navigator || '');
			navBox.appendChild(el('p', 'lm_nav_title', txt.navigator || ''));
			var list = el('ol', 'lm_nav_list');
			var links = {};

			postList.forEach(function (post) {
				var nameNode = post.querySelector('.poster h4 a') || post.querySelector('.poster h4');
				var numNode = post.querySelector('.page_number');
				var li = el('li');
				var a = el('a');
				a.href = '#' + post.id;
				a.appendChild(el('span', 'lm_nav_name', nameNode ? nameNode.textContent.trim() : ''));
				a.appendChild(el('span', 'lm_nav_num', numNode ? numNode.textContent.trim() : ''));
				li.appendChild(a);
				list.appendChild(li);
				links[post.id] = a;
			});
			navBox.appendChild(list);

			var foot = el('div', 'lm_nav_links');
			var toTop = el('a', '', txt.nav_top || '');
			toTop.href = '#top';
			foot.appendChild(toTop);
			var toLast = el('a', '', txt.nav_bottom || '');
			toLast.href = '#' + postList[postList.length - 1].id;
			foot.appendChild(toLast);
			var pages = doc.querySelector('.pagesection .pagelinks');
			if (pages && pages.querySelector('.nav_page'))
				foot.appendChild(pages.cloneNode(true));
			navBox.appendChild(foot);

			posts.appendChild(navBox);
			doc.body.classList.add('lm_has_nav');

			var current = null;
			var watch = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						if (current)
							current.classList.remove('active');
						current = links[entry.target.id];
						if (current) {
							current.classList.add('active');
							current.setAttribute('aria-current', 'true');
						}
					}
					else if (links[entry.target.id])
						links[entry.target.id].removeAttribute('aria-current');
				});
			}, { rootMargin: '-35% 0px -60% 0px' });
			postList.forEach(function (post) {
				watch.observe(post);
			});
		}

		Array.prototype.forEach.call(posts.querySelectorAll('.inner > blockquote, .inner > .bbc_standard_quote, .inner > .bbc_alternate_quote'), function (quote) {
			if (quote.scrollHeight < 260)
				return;
			quote.classList.add('lm_quote_clip');
			var button = el('button', 'lm_quote_toggle', txt.quote_more || '');
			button.type = 'button';
			button.setAttribute('aria-expanded', 'false');
			button.addEventListener('click', function () {
				var clipped = quote.classList.toggle('lm_quote_clip');
				button.textContent = clipped ? (txt.quote_more || '') : (txt.quote_less || '');
				button.setAttribute('aria-expanded', clipped ? 'false' : 'true');
			});
			quote.parentNode.insertBefore(button, quote.nextSibling);
		});
	}
})();
