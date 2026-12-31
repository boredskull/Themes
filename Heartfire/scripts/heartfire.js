/*!
 * Heartfire for SMF 2.1 - the menu, the heart's panel and the way back up
 *
 * @package Heartfire
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const byId = id => document.getElementById(id);
	const data = document.documentElement.dataset;
	const attribute = name => 'hf' + name[0].toUpperCase() + name.slice(1);

	// Members' choices go to their account, using SMF's own function. Guests' stay in the browser.
	const save = (name, value) => {
		if (!data.hfKey) {
			smf_setThemeOption('heartfire_' + name, value, null, smf_session_id, smf_session_var);
			return;
		}
		try {
			const saved = JSON.parse(localStorage.getItem(data.hfKey)) ?? {};
			if (value) saved[name] = value;
			else delete saved[name];
			localStorage.setItem(data.hfKey, JSON.stringify(saved));
		} catch {}
	};

	// Keeps each half of the menu on one line. Whatever doesn't fit moves into a "More" button.
	const menu = () => {
		const bar = byId('hf_bar');
		const wide = matchMedia('(min-width: 821px)');
		const halves = [...bar.querySelectorAll('.menu_nav')].map(list => {
			const more = document.createElement('li');
			more.className = 'subsections hf_more';
			more.innerHTML = '<a href="#"><span class="textmenu"></span></a><ul></ul>';
			more.querySelector('span').textContent = bar.dataset.more;
			more.firstChild.addEventListener('click', event => event.preventDefault());
			more.hidden = true;
			list.append(more);
			return { list, more, extra: more.lastChild };
		});
		const fit = () => {
			for (const { list, more, extra } of halves) {
				more.before(...extra.children);
				more.hidden = true;
				if (!wide.matches) continue;
				const items = [...list.children].filter(item => item !== more);
				// The left half overflows at its start, which scrollWidth doesn't count.
				const over = () => [...list.children].reduce((sum, item) => sum + item.getBoundingClientRect().width, 0) > list.clientWidth + 1;
				if (!over()) continue;
				more.hidden = false;
				while (over() && items.length > 1) extra.prepend(items.pop());
			}
		};
		let width = 0;
		new ResizeObserver(([entry]) => {
			const now = Math.round(entry.contentRect.width);
			if (now === width) return;
			width = now;
			fit();
		}).observe(bar);
		document.fonts?.ready.then(fit);
	};

	const appearance = () => {
		const panel = byId('hf_panel');
		if (!panel?.showModal) return;

		const groups = [...panel.querySelectorAll('.hf_choice')];
		const sync = () => {
			for (const input of panel.querySelectorAll('input')) input.checked = input.value === data[attribute(input.name)];
		};
		panel.addEventListener('change', ({ target }) => {
			data[attribute(target.name)] = target.value;
			save(target.name, target.value);
		});
		// A click on the dialog itself, not its contents, is a click on the backdrop.
		panel.addEventListener('click', event => {
			if (event.target === panel) panel.close();
		});
		byId('hf_reset').addEventListener('click', () => {
			for (const group of groups) {
				const { name } = group.querySelector('input');
				if (data[attribute(name)] !== group.dataset.default || data.hfKey) save(name, '');
				data[attribute(name)] = group.dataset.default;
			}
			sync();
		});
		byId('hf_heart').addEventListener('click', () => {
			sync();
			panel.showModal();
		});
	};

	const goUp = () => {
		const button = byId('hf_top');
		new IntersectionObserver(([entry]) => {
			button.hidden = entry.isIntersecting;
			// The heart rises above the bar, so it has to shrink once the bar is at the top of the window.
			byId('hf_bar').classList.toggle('hf_stuck', !entry.isIntersecting);
		}).observe(byId('header'));
		button.addEventListener('click', () => {
			scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
			byId('top').focus({ preventScroll: true });
		});
	};

	const init = () => [menu, appearance, goUp].forEach(start => start());
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
	else init();
})();
