/*
 * 8bit 1.1.0 by BoredSkull (https://boredskull.net), ISC licence.
 * Applies the saved day / night / auto mode before the page paints, so there is no flash.
 */
(function () {
	var mode = 'auto';

	try {
		mode = window.localStorage.getItem('eightbit_mode') || 'auto';
	} catch (e) {}

	if (mode !== 'light' && mode !== 'dark')
		mode = 'auto';

	document.documentElement.setAttribute('data-bit-mode', mode);
})();
