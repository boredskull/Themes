/**
 * YuleLog for SMF 2.1
 *
 * Keeps the main menu on one row, and saves a member's sky to their profile.
 * Everything here is an enhancement: without JavaScript the forum works as
 * SMF's own templates do, and the sky swatches are plain links.
 *
 * @package YuleLog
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
	var data = window.yl_data || { txt: {} };
	var txt = data.txt || {};

	root.classList.add('yl_js');

	function el(tag, className, text) {
		var node = doc.createElement(tag);
		if (className)
			node.className = className;
		if (text)
			node.textContent = text;
		return node;
	}

	/* ------------------------------------------------------------------
	   The main menu stays on one row: what does not fit goes under More.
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
			more = el('li', 'yl_more subsections');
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
	   Variants: members' choices are saved to their profile; guests keep
	   theirs for the visit. Either way the current page reloads.
	   ------------------------------------------------------------------ */
	function pickVariant(variant) {
		var here = window.location.href.replace(/[;&?]variant=[a-z]+/, '');
		var withVariant = here + (here.indexOf('?') > -1 ? ';' : '?') + 'variant=' + encodeURIComponent(variant);

		if (!data.member || typeof smf_scripturl === 'undefined' || typeof smf_session_id === 'undefined') {
			window.location.href = withVariant;
			return;
		}

		// SMF keeps a sky picked earlier in the visit above the saved one, so tell it about the new one too.
		var go = function () {
			window.location.href = withVariant;
		};
		var ping = new Image();
		ping.onload = go;
		ping.onerror = go;
		ping.src = smf_prepareScriptUrl(smf_scripturl) + 'action=jsoption;var=theme_variant;val=' + encodeURIComponent(variant) +
			';' + smf_session_var + '=' + smf_session_id + (data.theme ? ';th=' + data.theme : '') + ';time=' + Date.now();
	}

	doc.addEventListener('click', function (e) {
		var swatch = e.target.closest ? e.target.closest('[data-yl-variant]') : null;
		if (!swatch)
			return;
		e.preventDefault();
		pickVariant(swatch.getAttribute('data-yl-variant'));
	});
})();
