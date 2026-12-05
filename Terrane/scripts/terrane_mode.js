/*
 * Terrane - survey mode (light / dark / auto), applied before the page paints.
 * Copyright 2026 BoredSkull, ISC licence (see LICENSE.txt).
 */
(function () {
	var mode = 'auto';
	try {
		mode = window.localStorage.getItem('terrane_mode') || 'auto';
	} catch (e) {}
	if (mode === 'light' || mode === 'dark')
		document.documentElement.setAttribute('data-mode', mode);
})();
