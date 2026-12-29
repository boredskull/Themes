/*!
 * Bessemer for SMF 2.1 - appearance panel, board search and back to top button
 *
 * @package Bessemer
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const byId = id => document.getElementById(id);

	const appearance = () => {
		const prefs = window.Bessemer;
		const panel = byId('bm_panel');
		const opener = byId('bm_appearance');
		if (!prefs || !panel?.showModal || !opener) return;

		const swatches = [...panel.querySelectorAll('[data-bm-swatch]')];
		const inputs = [...panel.querySelectorAll('select, input')];
		const sync = () => {
			const state = prefs.state;
			for (const input of inputs) {
				if (input.type === 'checkbox') input.checked = state[input.name] === '1';
				else input.value = state[input.name];
			}
			for (const swatch of swatches) swatch.setAttribute('aria-pressed', swatch.dataset.bmSwatch === state.colour);
		};
		const read = input => ({ [input.name]: input.type === 'checkbox' ? String(+input.checked) : input.value });

		// Preview while a colour is being dragged, but only save the one that is kept.
		panel.addEventListener('input', event => {
			if (event.target.type === 'color') prefs.update(read(event.target));
		});
		panel.addEventListener('change', event => {
			prefs.update(read(event.target));
			prefs.save();
			sync();
		});
		panel.addEventListener('click', event => {
			const button = event.target.closest('button');
			// A click on the dialog itself, not its contents, is a click on the backdrop.
			if (event.target === panel || button?.id === 'bm_close') panel.close();
			else if (button?.id === 'bm_reset') {
				prefs.reset();
				sync();
			}
			else if (button?.dataset.bmSwatch) {
				prefs.update({ colour: button.dataset.bmSwatch });
				prefs.save();
				sync();
			}
		});
		opener.addEventListener('click', () => {
			sync();
			panel.showModal();
		});
		opener.hidden = false;
	};

	const boardSearch = () => {
		const index = byId('boardindex_table');
		const template = byId('bm_board_tools');
		if (!index || !template) return;

		const groups = [...index.querySelectorAll('.main_container')].map(category => ({
			category,
			boards: [...category.querySelectorAll('.up_contain')].map(row => ({
				row,
				text: [...row.querySelectorAll('.info, .children')].map(part => part.textContent).join(' ').toLocaleLowerCase(),
				unread: !!row.querySelector('.board_on, .board_on2')
			}))
		})).filter(group => group.boards.length);
		if (!groups.length) return;

		const tools = template.content.cloneNode(true);
		const search = tools.querySelector('[type="search"]');
		const unread = tools.querySelector('[type="checkbox"]');
		const clear = tools.querySelector('button');
		const empty = tools.querySelector('.bm_filter_empty');
		const filter = () => {
			const query = search.value.trim().toLocaleLowerCase();
			const unreadOnly = !!unread?.checked;
			let found = false;
			for (const group of groups) {
				let shown = false;
				for (const board of group.boards) {
					const match = board.text.includes(query) && (!unreadOnly || board.unread);
					board.row.toggleAttribute('data-bm-filtered', !match);
					shown ||= match;
				}
				group.category.toggleAttribute('data-bm-filtered', !shown);
				found ||= shown;
			}
			empty.hidden = found;
			clear.disabled = !query && !unreadOnly;
		};
		search.addEventListener('input', filter);
		unread?.addEventListener('change', filter);
		clear.addEventListener('click', () => {
			search.value = '';
			if (unread) unread.checked = false;
			filter();
			search.focus();
		});
		index.before(tools);
		// Browsers can put back what was typed before a reload.
		filter();
	};

	const backToTop = () => {
		const button = byId('bm_top');
		const header = byId('header');
		if (!button || !header) return;

		// Shown once the header is well out of view, without listening to every scroll.
		new IntersectionObserver(([entry]) => { button.hidden = entry.isIntersecting; }, { rootMargin: '250px 0px 0px' }).observe(header);
		button.addEventListener('click', () => {
			const still = document.documentElement.dataset.bmMotion === '1' || matchMedia('(prefers-reduced-motion: reduce)').matches;
			scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' });
			byId('top')?.focus({ preventScroll: true });
		});
	};

	const init = () => {
		appearance();
		boardSearch();
		backToTop();
	};
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
	else init();
})();
