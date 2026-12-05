/*
 * Cirrus 1.0.1 by BoredSkull (https://boredskull.net), ISC licence.
 * Runs in the page head, before the first paint:
 * - marks the page as scripted, so the halo replaces the plain menu row;
 * - applies the saved light, dark or auto mode, so there is no flash;
 * - on Back, glides the heading we left back into its card or topic row.
 */
(function () {
	var root = document.documentElement;
	var mode = null;

	root.classList.add('c_js');

	try {
		mode = window.localStorage.getItem('cirrus_mode');
	} catch (e) {}

	if (mode !== 'auto' && mode !== 'light' && mode !== 'dark')
		mode = root.getAttribute('data-c-default') || 'light';

	root.setAttribute('data-c-mode', mode);

	window.addEventListener('pagereveal', function (e) {
		if (!e.viewTransition)
			return;

		var saved = null;
		try {
			saved = JSON.parse(window.sessionStorage.getItem('cirrus_glide') || 'null');
		} catch (err) {}

		var type = window.navigation && window.navigation.activation ? window.navigation.activation.navigationType : '';
		if (!saved || type !== 'traverse' || saved.url !== window.location.href)
			return;

		var target = document.querySelector(saved.sel);
		if (!target)
			return;

		var head = document.querySelector('.c_head .display_title');
		if (head)
			head.style.viewTransitionName = 'none';
		target.style.viewTransitionName = 'c-glide';

		e.viewTransition.finished.then(function () {
			target.style.viewTransitionName = '';
			if (head)
				head.style.viewTransitionName = '';
		});

		try {
			window.sessionStorage.removeItem('cirrus_glide');
		} catch (err) {}
	});
})();
