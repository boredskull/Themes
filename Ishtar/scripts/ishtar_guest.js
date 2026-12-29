/*!
 * Ishtar for SMF 2.1 - applies a guest's saved appearance before the page is drawn
 *
 * @package Ishtar
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const data = document.documentElement.dataset;
	const names = ['palette', 'mode', 'text', 'density', 'width', 'posts'];

	// Storage can be blocked, or hold something unexpected. The forum's defaults stay in place then.
	try {
		const saved = JSON.parse(localStorage.getItem(data.ishKey)) ?? {};
		if (saved.folded) data.ishFolded = '';
		if ('ishLocked' in data) return;
		for (const name of names) {
			if (typeof saved[name] === 'string' && /^[a-z]+$/.test(saved[name])) data['ish' + name[0].toUpperCase() + name.slice(1)] = saved[name];
		}
	} catch {}
})();
