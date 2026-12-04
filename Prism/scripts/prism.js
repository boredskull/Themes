/**
 * Prism for SMF 2.1 - light/dark switch.
 * The choice is kept in localStorage; without one, the forum default
 * (data-mode on <html>) or the device setting applies.
 *
 * @package Prism
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 */
(function ()
{
	var key = 'prism_mode', root = document.documentElement;

	try
	{
		var saved = window.localStorage.getItem(key);
		if (saved === 'light' || saved === 'dark')
			root.setAttribute('data-mode', saved);
	}
	catch (e) {}

	document.addEventListener('click', function (e)
	{
		var button = e.target.closest ? e.target.closest('.prism_mode') : null;
		if (!button)
			return;

		var current = root.getAttribute('data-mode') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
			next = current === 'dark' ? 'light' : 'dark';

		root.setAttribute('data-mode', next);

		try
		{
			window.localStorage.setItem(key, next);
		}
		catch (e) {}
	});
})();
