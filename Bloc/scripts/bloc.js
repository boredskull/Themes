/**
 * Bloc for SMF 2.1 - light/dark switch.
 * The choice is kept in localStorage; without one, the forum default
 * (data-mode on <html>) or the device setting applies.
 *
 * @package Bloc
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 */
(function ()
{
	var key = 'bloc_mode', root = document.documentElement;

	function currentMode()
	{
		return root.getAttribute('data-mode') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
	}

	// Keep the switch's on/off state right for screen readers.
	function syncSwitch()
	{
		var buttons = document.querySelectorAll('.bloc_mode');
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
		var button = e.target.closest ? e.target.closest('.bloc_mode') : null;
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
})();
