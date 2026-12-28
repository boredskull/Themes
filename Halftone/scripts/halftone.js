/**
 * Halftone for SMF 2.1 - light/dark switch and ticker speed.
 * The choice is kept in localStorage; without one, the forum default
 * (data-mode on <html>) or the device setting applies.
 *
 * @package Halftone
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 */
(function ()
{
	var key = 'halftone_mode', root = document.documentElement;

	try
	{
		var saved = window.localStorage.getItem(key);
		if (saved === 'light' || saved === 'dark')
			root.setAttribute('data-mode', saved);
	}
	catch (e) {}

	// Long news should not race past: scroll at a steady 60 pixels per second.
	document.addEventListener('DOMContentLoaded', function ()
	{
		var track = document.querySelector('.ht_ticker_track');
		if (track)
			track.style.animationDuration = Math.max(12, Math.round(track.offsetWidth / 60)) + 's';
	});

	document.addEventListener('click', function (e)
	{
		var button = e.target.closest ? e.target.closest('.ht_mode') : null;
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
