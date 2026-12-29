/*!
 * Bessemer for SMF 2.1 - applies saved appearance choices before the page is drawn
 *
 * @package Bessemer
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const root = document.documentElement;
	const data = root.dataset;
	const key = data.bmKey;
	const allowed = {
		mode: ['light', 'dark', 'auto'],
		density: ['comfortable', 'compact'],
		width: ['standard', 'wide'],
		layout: ['list', 'cards'],
		sticky: ['0', '1'],
		motion: ['0', '1']
	};
	// The forum's defaults, as set by the administrator.
	const defaults = {
		mode: data.bmMode, density: data.bmDensity, width: data.bmWidth, layout: data.bmLayout,
		colour: data.bmColour, sticky: '0', motion: '0'
	};
	let state = { ...defaults };

	// Saved choices can be out of date or edited by hand, so only known values are used.
	const apply = choices => {
		const next = { ...defaults };
		for (const name in allowed) {
			if (allowed[name].includes(choices?.[name])) next[name] = choices[name];
		}
		if (/^#[0-9a-f]{6}$/i.test(choices?.colour)) next.colour = choices.colour.toLowerCase();

		for (const name in next) {
			if (next[name] === state[name]) continue;
			if (name === 'colour') root.style.setProperty('--bm-accent', next.colour);
			else data['bm' + name[0].toUpperCase() + name.slice(1)] = next[name];
		}
		state = next;
	};

	// Browsers can block storage; the choices then last until the next page.
	try { apply(JSON.parse(localStorage.getItem(key))); } catch (e) {}

	window.Bessemer = {
		get state() { return { ...state }; },
		update(patch) { apply({ ...state, ...patch }); },
		save() { try { localStorage.setItem(key, JSON.stringify(state)); } catch (e) {} },
		reset() {
			apply(defaults);
			try { localStorage.removeItem(key); } catch (e) {}
		}
	};
})();
