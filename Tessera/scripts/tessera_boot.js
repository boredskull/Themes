/*
 * Tessera 1.0.0 by BoredSkull (https://boredskull.net), ISC licence.
 * Runs in the page head, before the first paint:
 * - marks the page as scripted;
 * - for guests, applies the hue and mode saved in this browser, so there is no flash.
 *   (Members' choices are saved to their profile and drawn by the server.)
 */
(function () {
	var root = document.documentElement;

	root.classList.add('ts_js');

	if (!root.classList.contains('ts_guest'))
		return;

	var hue = null, mode = null;
	try {
		hue = window.localStorage.getItem('tessera_hue');
		mode = window.localStorage.getItem('tessera_mode');
	} catch (e) {}

	if (hue && /^(mono|[0-9]{1,3})$/.test(hue)) {
		if (hue !== 'mono')
			hue = String((Math.round(parseInt(hue, 10) / 10) * 10) % 360);

		root.className = root.className.replace(/\bts_h(?:mono|[0-9]+)\b/g, '') + ' ts_h' + hue;
	}

	if (mode === 'auto' || mode === 'light' || mode === 'dark')
		root.setAttribute('data-ts-mode', mode);
})();
