/*
 * Loomis 1.0.0 by BoredSkull (https://boredskull.net), ISC licence.
 * Runs in the page head, before the first paint:
 * - applies the saved light/dark/auto mode, so there is no flash;
 * - on Back, morphs the heading we left back into its board card or topic row.
 */
(function () {
	var mode = 'auto';

	try {
		mode = window.localStorage.getItem('loomis_mode') || 'auto';
	} catch (e) {}

	if (mode !== 'light' && mode !== 'dark')
		mode = 'auto';

	document.documentElement.setAttribute('data-l-mode', mode);

	window.addEventListener('pagereveal', function (e) {
		if (!e.viewTransition)
			return;

		var saved = null;
		try {
			saved = JSON.parse(window.sessionStorage.getItem('loomis_glide') || 'null');
		} catch (err) {}

		var type = window.navigation && window.navigation.activation ? window.navigation.activation.navigationType : '';
		if (!saved || type !== 'traverse' || saved.url !== window.location.href)
			return;

		var target = document.querySelector(saved.sel);
		if (!target)
			return;

		// A spotlight stage that was left must be the one in view again.
		var row = target.closest ? target.closest('.l_spot > .l_row') : null;
		if (row && !row.classList.contains('l_on')) {
			var was = row.parentNode.querySelector('.l_row.l_on');
			if (was)
				was.classList.remove('l_on');
			row.classList.add('l_on');
		}

		var hero = document.querySelector('.l_hero .display_title');
		if (hero)
			hero.style.viewTransitionName = 'none';
		target.style.viewTransitionName = 'l-hero';

		e.viewTransition.finished.then(function () {
			target.style.viewTransitionName = '';
			if (hero)
				hero.style.viewTransitionName = '';
		});

		try {
			window.sessionStorage.removeItem('loomis_glide');
		} catch (err) {}
	});
})();
