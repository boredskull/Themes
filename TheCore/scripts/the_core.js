/*!
 * The Core for SMF 2.1 - appearance panel, welcome panel, board search and back to top button
 *
 * @package TheCore
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const byId = id => document.getElementById(id);

	const appearance = () => {
		const prefs = window.TheCore;
		const panel = byId('tc_panel');
		const opener = byId('tc_appearance');
		if (!prefs || !panel?.showModal || !opener) return;

		const swatches = [...panel.querySelectorAll('[data-tc-swatch]')];
		const inputs = [...panel.querySelectorAll('select, input')];
		const sync = () => {
			const state = prefs.state;
			for (const input of inputs) {
				if (input.type === 'checkbox') input.checked = state[input.name] === '1';
				else input.value = state[input.name];
			}
			for (const swatch of swatches) swatch.setAttribute('aria-pressed', swatch.dataset.tcSwatch === state.colour);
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
			if (event.target === panel || button?.id === 'tc_close') panel.close();
			else if (button?.id === 'tc_reset') {
				prefs.reset();
				sync();
			}
			else if (button?.dataset.tcSwatch) {
				prefs.update({ colour: button.dataset.tcSwatch });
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

	const welcomePanel = () => {
		const button = byId('core_shrink');
		if (!button) return;

		const data = document.documentElement.dataset;
		const sync = () => button.setAttribute('aria-expanded', !('tcFolded' in data));
		button.addEventListener('click', () => {
			const fold = !('tcFolded' in data);
			if (fold) data.tcFolded = '';
			else delete data.tcFolded;
			sync();
			try {
				if (fold) localStorage.setItem(data.tcKey + '_folded', '1');
				else localStorage.removeItem(data.tcKey + '_folded');
			} catch (e) {}
		});
		sync();
		button.hidden = false;
	};

	const boardSearch = () => {
		const index = byId('boardindex_table');
		const template = byId('tc_board_tools');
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
		const empty = tools.querySelector('.tc_filter_empty');
		const filter = () => {
			const query = search.value.trim().toLocaleLowerCase();
			const unreadOnly = !!unread?.checked;
			let found = false;
			for (const group of groups) {
				let shown = false;
				for (const board of group.boards) {
					const match = board.text.includes(query) && (!unreadOnly || board.unread);
					board.row.toggleAttribute('data-tc-filtered', !match);
					shown ||= match;
				}
				group.category.toggleAttribute('data-tc-filtered', !shown);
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
		const button = byId('tc_top');
		const start = byId('upper_section');
		if (!button || !start) return;

		// Shown once the menu has scrolled well out of view. The header itself can be sticky.
		new IntersectionObserver(([entry]) => { button.hidden = entry.isIntersecting; }, { rootMargin: '250px 0px 0px' }).observe(start);
		button.addEventListener('click', () => {
			const still = document.documentElement.dataset.tcMotion === '1' || matchMedia('(prefers-reduced-motion: reduce)').matches;
			scrollTo({ top: 0, behavior: still ? 'auto' : 'smooth' });
			byId('top')?.focus({ preventScroll: true });
		});
	};

	const init = () => {
		appearance();
		welcomePanel();
		boardSearch();
		backToTop();
	};
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
	else init();
})();
