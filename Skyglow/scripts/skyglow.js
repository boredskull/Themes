/**
 * Skyglow for SMF 2.1 - light/dark switch, and the "More" item in the main menu.
 * The choice is kept in localStorage; without one, the forum default
 * (data-mode on <html>) or the device setting applies.
 *
 * @package Skyglow
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 */
(function ()
{
	var key = 'au_mode', root = document.documentElement;

	function currentMode()
	{
		return root.getAttribute('data-mode') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
	}

	// Keep the switch's on/off state right for screen readers.
	function syncSwitch()
	{
		var buttons = document.querySelectorAll('.au_mode');
		for (var i = 0; i < buttons.length; i++)
			buttons[i].setAttribute('aria-checked', currentMode() === 'dark' ? 'true' : 'false');
	}

	try
	{
		var saved = window.localStorage.getItem(key);
		if (saved === 'light' || saved === 'dark')
			root.setAttribute('data-mode', saved);
	}
	catch (e) {}

	document.addEventListener('DOMContentLoaded', syncSwitch);

	document.addEventListener('click', function (e)
	{
		var button = e.target.closest ? e.target.closest('.au_mode') : null;
		if (!button)
			return;

		var next = currentMode() === 'dark' ? 'light' : 'dark';

		root.setAttribute('data-mode', next);
		syncSwitch();

		try
		{
			window.localStorage.setItem(key, next);
		}
		catch (e) {}
	});

	// The menu stays on one row: whatever doesn't fit moves into "More".
	// Phones have a pop-up menu instead.
	document.addEventListener('DOMContentLoaded', function ()
	{
		var nav = document.getElementById('main_menu'), list = nav && nav.querySelector('.menu_nav');
		if (!list || !window.matchMedia)
			return;

		var wide = window.matchMedia('(min-width: 561px)'),
			more = document.createElement('li'), link = document.createElement('a'), word = document.createElement('span'), rest = document.createElement('ul');

		more.className = 'subsections au_more';
		link.href = '#';
		link.setAttribute('aria-haspopup', 'true');
		word.className = 'textmenu';
		word.textContent = nav.getAttribute('data-more');
		link.appendChild(word);
		more.appendChild(link);
		more.appendChild(rest);
		more.hidden = true;
		list.appendChild(more);
		link.addEventListener('click', function (e)
		{
			e.preventDefault();
		});

		function fit()
		{
			while (rest.firstElementChild)
				list.insertBefore(rest.firstElementChild, more);
			more.hidden = true;
			if (!wide.matches)
				return;

			var gap = parseFloat(window.getComputedStyle(list).columnGap) || 0, room = list.clientWidth + gap, used = 0,
				items = Array.prototype.slice.call(list.children).filter(function (item)
				{
					return item !== more;
				});

			items.forEach(function (item)
			{
				used += item.offsetWidth + gap;
			});
			if (used <= room)
				return;

			more.hidden = false;
			used += more.offsetWidth + gap;
			while (used > room && items.length > 1)
			{
				var last = items.pop();
				used -= last.offsetWidth + gap;
				rest.insertBefore(last, rest.firstChild);
			}
		}

		fit();
		window.addEventListener('resize', fit);
	});
})();
