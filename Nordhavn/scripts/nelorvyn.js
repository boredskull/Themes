/**
 * Nordhavn - a Nordic folk theme for SMF 2.1
 *
 * Light, dark or follow the device. The choice is kept in the visitor's
 * browser. Loaded in the head so the right mode is set before the page
 * paints. Holds no text: the button's words come from the template.
 *
 * @package Nordhavn
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var modes = ['auto', 'light', 'dark'];
	var key = 'Nordhavn_mode';

	function stored()
	{
		try
		{
			var value = window.localStorage.getItem(key);
			return modes.indexOf(value) > -1 ? value : null;
		}
		catch (e)
		{
			return null;
		}
	}

	function apply(mode)
	{
		root.setAttribute('data-nv-mode', mode);

		var button = document.getElementById('nv_mode');
		if (!button)
			return;

		var label = button.getAttribute('data-label-' + mode);
		if (label)
		{
			button.setAttribute('aria-label', label);
			button.setAttribute('title', label);
		}
	}

	var saved = stored();
	if (saved)
		apply(saved);

	document.addEventListener('DOMContentLoaded', function () {
		var button = document.getElementById('nv_mode');
		if (!button)
			return;

		apply(root.getAttribute('data-nv-mode') || 'auto');

		button.addEventListener('click', function () {
			var current = modes.indexOf(root.getAttribute('data-nv-mode'));
			var next = modes[(current + 1) % modes.length];

			apply(next);

			try
			{
				window.localStorage.setItem(key, next);
			}
			catch (e)
			{
			}
		});
	});
})();
