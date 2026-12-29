/*!
 * Ishtar for SMF 2.1 - header, appearance panel, board tools and topic navigator
 *
 * @package Ishtar
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 * @version 1.0.0
 */
(() => {
	'use strict';
	const byId = id => document.getElementById(id);
	const data = document.documentElement.dataset;
	const attribute = name => 'ish' + name[0].toUpperCase() + name.slice(1);

	// Members' choices go to their account, using SMF's own function. Guests' stay in the browser.
	const save = (option, value) => {
		if (!data.ishKey) {
			const id = option === 'folded' ? 'collapse_header' : 'ishtar_' + option;
			smf_setThemeOption(id, value, null, smf_session_id, smf_session_var);
			return;
		}
		try {
			const saved = JSON.parse(localStorage.getItem(data.ishKey)) ?? {};
			if (value) saved[option] = value;
			else delete saved[option];
			localStorage.setItem(data.ishKey, JSON.stringify(saved));
		} catch {}
	};

	const headerBoxes = () => {
		const button = byId('ish_fold');
		if (!button) return;

		const sync = () => button.setAttribute('aria-expanded', !('ishFolded' in data));
		button.addEventListener('click', () => {
			const fold = !('ishFolded' in data);
			if (fold) data.ishFolded = '';
			else delete data.ishFolded;
			sync();
			save('folded', fold ? '1' : (data.ishKey ? '' : '0'));
		});
		sync();
		button.hidden = false;
	};

	// Keeps the main menu on one line: whatever doesn't fit moves into a "More" button.
	const menu = () => {
		const list = document.querySelector('#main_menu .menu_nav');
		const label = byId('ish_menubar')?.dataset.more;
		if (!list || !label) return;

		const more = document.createElement('li');
		more.className = 'subsections ish_more';
		more.innerHTML = '<a href="#"><span class="textmenu"></span></a><ul></ul>';
		more.querySelector('span').textContent = label;
		more.firstChild.addEventListener('click', event => event.preventDefault());
		const extra = more.lastChild;
		more.hidden = true;
		list.append(more);
		const wide = matchMedia('(min-width: 721px)');
		const fit = () => {
			more.before(...extra.children);
			more.hidden = true;
			if (!wide.matches) return;
			const items = [...list.children].filter(item => item !== more);
			const over = () => list.scrollWidth > list.clientWidth + 1;
			if (!over()) return;
			more.hidden = false;
			while (over() && items.length > 1) extra.prepend(items.pop());
		};
		let width = 0;
		new ResizeObserver(([entry]) => {
			const now = Math.round(entry.contentRect.width);
			if (now === width) return;
			width = now;
			fit();
		}).observe(byId('ish_menubar'));
		document.fonts?.ready.then(fit);
	};

	const appearance = () => {
		const panel = byId('ish_panel');
		const opener = byId('ish_opener');
		if (!panel?.showModal || !opener) return;

		const groups = [...panel.querySelectorAll('.ish_choice')];
		const swatches = [...opener.querySelectorAll('[data-ish-palette]')];
		const choose = (name, value) => {
			data[attribute(name)] = value;
			save(name, value);
			sync();
		};
		const sync = () => {
			for (const group of groups) {
				const inputs = [...group.querySelectorAll('input')];
				const name = inputs[0].name;
				for (const input of inputs) input.checked = input.value === data[attribute(name)];
			}
			for (const swatch of swatches) swatch.setAttribute('aria-pressed', swatch.dataset.ishPalette === data.ishPalette);
		};
		panel.addEventListener('change', ({ target }) => {
			choose(target.name, target.value);
		});
		// A click on the dialog itself, not its contents, is a click on the backdrop.
		panel.addEventListener('click', event => {
			if (event.target === panel) panel.close();
		});
		byId('ish_reset').addEventListener('click', () => {
			for (const group of groups) {
				const { name } = group.querySelector('input');
				if (data[attribute(name)] !== group.dataset.default || data.ishKey) save(name, '');
				data[attribute(name)] = group.dataset.default;
			}
			sync();
		});
		for (const swatch of swatches) swatch.addEventListener('click', () => choose('palette', swatch.dataset.ishPalette));
		byId('ish_dark').addEventListener('click', () => {
			const dark = data.ishMode === 'dark' || (data.ishMode === 'auto' && matchMedia('(prefers-color-scheme: dark)').matches);
			choose('mode', dark ? 'light' : 'dark');
		});
		byId('ish_open').addEventListener('click', () => {
			sync();
			panel.showModal();
		});
		sync();
		opener.hidden = false;
	};

	const boardTools = () => {
		const index = byId('boardindex_table');
		const template = byId('ish_board_tools');
		if (!index || !template) return;

		const groups = [...index.querySelectorAll('.main_container')].map(category => ({
			category,
			boards: [...category.querySelectorAll('.up_contain')].map(row => ({
				row,
				text: [...row.querySelectorAll('.info, .children')].map(part => part.textContent).join(' ').toLocaleLowerCase(),
				unread: !!row.querySelector('.board_on, .board_on2')
			}))
		}));
		const tools = template.content.cloneNode(true);
		const search = tools.querySelector('[type="search"]');
		const unread = tools.querySelector('[type="checkbox"]');
		const status = tools.querySelector('[role="status"]');
		const filter = () => {
			const query = search.value.trim().toLocaleLowerCase();
			const active = !!query || !!unread?.checked;
			let found = 0;
			for (const { category, boards } of groups) {
				let shown = 0;
				for (const { row, text, unread: isUnread } of boards) {
					const match = text.includes(query) && (!unread?.checked || isUnread);
					row.toggleAttribute('data-ish-out', !match);
					shown += match;
				}
				category.toggleAttribute('data-ish-out', active && !shown);
				found += shown;
			}
			status.textContent = active && !found ? status.dataset.empty : '';
		};
		search.addEventListener('input', filter);
		unread?.addEventListener('change', filter);
		index.before(tools);
		// Browsers can put back what was typed before a reload.
		filter();
	};

	const navigator = () => {
		const nav = byId('ish_nav');
		if (!nav) return;

		const posts = [...document.querySelectorAll('#forumposts [id^="msg"]:is(.windowbg, .approvebg)')];
		const place = nav.querySelector('output');
		// The post being read is the last one whose top has passed the upper part of the window.
		const current = () => posts.findLastIndex(post => post.getBoundingClientRect().top < 120);
		const still = matchMedia('(prefers-reduced-motion: reduce)');
		const update = () => {
			nav.hidden = scrollY < 250;
			if (place) place.textContent = `${Math.max(current(), 0) + 1} / ${posts.length}`;
		};
		let waiting = false;
		addEventListener('scroll', () => {
			if (waiting) return;
			waiting = true;
			requestAnimationFrame(() => {
				waiting = false;
				update();
			});
		}, { passive: true });
		nav.addEventListener('click', event => {
			const step = Number(event.target.closest('button')?.dataset.step ?? NaN);
			if (Number.isNaN(step)) return;
			const behavior = still.matches ? 'auto' : 'smooth';
			if (!step) {
				scrollTo({ top: 0, behavior });
				byId('top')?.focus({ preventScroll: true });
				return;
			}
			const at = current();
			// Part of the way down a post, "previous" goes to the start of that post first.
			const back = step < 0 && at >= 0 && posts[at].getBoundingClientRect().top < -20;
			posts[Math.min(Math.max(back ? at : at + step, 0), posts.length - 1)]?.scrollIntoView({ behavior });
		});
		update();
	};

	const init = () => [headerBoxes, menu, appearance, boardTools, navigator].forEach(start => start());
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
	else init();
})();
