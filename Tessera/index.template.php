<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1
 *
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 * Tessera changes: BoredSkull https://boredskull.net, ISC (see LICENSE.txt).
 *
 * Tessera: the forum, arranged by each member. The board index is a home screen of
 * widgets that members reorder, resize and pin boards from; topics read like a
 * conversation; boards and faceless members get generated artwork; and the whole
 * palette is worked out from one hue each member picks.
 *
 * @package Tessera
 * @version 1.0.1
 */

/**
 * Initialize the template... mainly little settings.
 */
function template_init()
{
	global $settings, $txt;

	/* $context, $options and $txt may be available for use, but may not be fully populated yet. */

	// The version this template/theme is for. This should probably be the version of SMF it was created for.
	$settings['theme_version'] = '2.1';

	// Set the following variable to true if this theme requires the optional theme strings file to be loaded.
	// Tessera keeps all of its own text in languages/ThemeStrings.english.php.
	$settings['require_theme_strings'] = true;

	// Avatars on the board index and the message index (widgets and the topic inbox use them).
	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = true;

	// Log in and sign up live in the bar, not the main menu.
	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// Tessera ships no icon images of its own: use the default theme's.
	// (Our own images folder only holds the theme picker thumbnail.)
	// Only images_url: the Theme Settings page saves actual_images_url back to the database.
	$settings['images_url'] = $settings['default_images_url'];

	// This defines the formatting for the page indexes used throughout the forum.
	$settings['page_index'] = array(
		'extra_before' => '<span class="pages">' . $txt['pages'] . '</span>',
		'previous_page' => '<span class="main_icons previous_page"></span>',
		'current_page' => '<span class="current_page">%1$d</span> ',
		'page' => '<a class="nav_page" href="{URL}">%2$s</a> ',
		'expand_pages' => '<span class="expand_pages" onclick="expandPages(this, {LINK}, {FIRST_PAGE}, {LAST_PAGE}, {PER_PAGE});"> ... </span>',
		'next_page' => '<span class="main_icons next_page"></span>',
		'extra_after' => '',
	);

	// The main sheet loads straight after SMF's index.css (order 1), so mods (3000) can still
	// style their own parts. The small-screen rules load after SMF's responsive.css (9000).
	loadCSSFile('tessera.css', array('minimize' => true, 'order_pos' => 2), 'smf_tessera');
	loadCSSFile('tessera_responsive.css', array('minimize' => true, 'order_pos' => 9100), 'smf_tessera_responsive');

	// Not deferred: it applies a guest's saved hue and mode before the page paints.
	loadJavaScriptFile('tessera_boot.js', array('minimize' => true, 'defer' => false), 'smf_tessera_boot');
	// The menu row, the personalise panel, arranging, pins and the reply pill.
	loadJavaScriptFile('tessera.js', array('minimize' => true, 'defer' => true), 'smf_tessera');

	// Allow css/js files to be disabled for this specific theme.
	if (!isset($settings['disable_files']))
		$settings['disable_files'] = array();
}

/**
 * The hue in use: the member's own choice, then the forum default, then blue.
 * Hues are stored in steps of ten degrees (0 - 350), or "mono" for graphite.
 *
 * @return string A hue such as "250", or "mono".
 */
function tessera_hue()
{
	global $settings, $options, $context;

	$hue = '';

	if (!$context['user']['is_guest'] && isset($options['ts_hue']) && $options['ts_hue'] !== '')
		$hue = (string) $options['ts_hue'];
	elseif (isset($settings['ts_default_hue']) && $settings['ts_default_hue'] !== '')
		$hue = (string) $settings['ts_default_hue'];

	return tessera_clean_hue($hue);
}

/**
 * Keep a hue to one of the 36 steps, or mono.
 *
 * @param string $hue The raw hue
 * @return string
 */
function tessera_clean_hue($hue)
{
	if ($hue === 'mono')
		return 'mono';

	if (!is_numeric($hue))
		return '250';

	$hue = ((int) round(((int) $hue) / 10) * 10) % 360;

	return (string) ($hue < 0 ? $hue + 360 : $hue);
}

/**
 * The colour mode in use: the member's own choice, then the forum default.
 *
 * @return string auto, light or dark
 */
function tessera_mode()
{
	global $settings, $options, $context;

	$modes = array('auto', 'light', 'dark');

	if (!$context['user']['is_guest'] && !empty($options['ts_mode']) && in_array($options['ts_mode'], $modes))
		return $options['ts_mode'];

	if (!empty($settings['ts_default_mode']) && in_array($settings['ts_default_mode'], $modes))
		return $settings['ts_default_mode'];

	return 'auto';
}

/**
 * The generated-art classes for a seed (a board or member id). The pattern, the hue offset
 * and the angle all come from the number, so the same board always gets the same tile.
 *
 * @param int $seed A board or member id
 * @return string Class names
 */
function tessera_gen($seed)
{
	$seed = abs((int) $seed);
	$mix = ($seed * 2654435761) % 4294967296;

	return 'ts_gen ts_g' . ($seed % 8) . ' ts_go' . ($mix % 6) . ' ts_gr' . (($mix >> 4) % 4);
}

/**
 * First letter of a (possibly HTML-escaped) name, for generated tiles and avatars.
 *
 * @param string $name The name
 * @return string An escaped single character
 */
function tessera_initial($name)
{
	$name = trim(strip_tags(html_entity_decode((string) $name, ENT_QUOTES, 'UTF-8')));

	if ($name === '')
		return '?';

	$first = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);
	$first = function_exists('mb_strtoupper') ? mb_strtoupper($first, 'UTF-8') : strtoupper($first);

	return htmlspecialchars($first, ENT_QUOTES, 'UTF-8');
}

/**
 * A board's last post time. SMF 2.1 hands the board index a raw timestamp here
 * (only the forum's newest post arrives already formatted), so format it once.
 *
 * @param array $last_post The last post array
 * @return string
 */
function tessera_post_time($last_post)
{
	if (isset($last_post['timestamp']) && (int) $last_post['timestamp'] > 0)
		return timeformat((int) $last_post['timestamp']);
	if (isset($last_post['time']) && is_numeric($last_post['time']) && (int) $last_post['time'] > 0)
		return timeformat((int) $last_post['time']);
	return isset($last_post['time']) ? $last_post['time'] : '';
}

/**
 * A round avatar for lists: the member's image, or a generated one with their initial.
 *
 * @param array $member A member array with name, id and, optionally, avatar.
 * @param string $extra Extra classes
 * @return string The HTML.
 */
function tessera_avatar($member, $extra = '')
{
	global $modSettings, $options;

	$extra = $extra === '' ? '' : ' ' . $extra;
	$show = !empty($modSettings['show_user_images']) && empty($options['show_no_avatars']);

	if ($show && !empty($member['avatar']['href']) && strpos($member['avatar']['href'], '/default.png') === false)
		return '<span class="ts_avatar' . $extra . '"><img src="' . $member['avatar']['href'] . '" alt="" loading="lazy"></span>';

	$seed = !empty($member['id']) ? (int) $member['id'] : crc32(isset($member['name']) ? (string) $member['name'] : '');

	return '<span class="ts_avatar ' . tessera_gen($seed) . $extra . '" aria-hidden="true"><span class="ts_initial">' . tessera_initial(isset($member['name']) ? $member['name'] : '') . '</span></span>';
}

/**
 * The menu buttons, with the optional "Home" button for the main site in front.
 *
 * @return array The buttons, in order.
 */
function tessera_menu_buttons()
{
	global $context, $settings, $txt;

	$buttons = $context['menu_buttons'];

	// If a site URL is set, it becomes the first item and the forum's own Home is renamed "Forum".
	if (!empty($settings['ts_home_url']) && isset($buttons['home']))
	{
		$buttons['home']['title'] = $txt['tessera_forum'];
		$buttons = array_merge(array(
			'ts_site' => array(
				'title' => $txt['tessera_site_home'],
				'href' => $settings['ts_home_url'],
				'icon' => '<span class="main_icons home"></span>',
				'show' => true,
				'active_button' => false,
				'sub_buttons' => array(),
			),
		), $buttons);
	}

	return $buttons;
}

/**
 * The main sub template above the content.
 */
function template_html_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings;

	$ts_hue = tessera_hue();
	$ts_mode = tessera_mode();

	// The hue is a class (ts_h250, ts_hmono) so no inline style is needed; the stylesheet turns it into a palette.
	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html class="tessera ts_h', $ts_hue, $context['user']['is_guest'] ? ' ts_guest' : ' ts_member', '" data-ts-mode="', $ts_mode, '" data-ts-default-hue="', tessera_clean_hue(isset($settings['ts_default_hue']) ? (string) $settings['ts_default_hue'] : ''), '" data-ts-theme="', (int) $settings['theme_id'], '"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
<head>
	<meta charset="', $context['character_set'], '">';

	/*
		You don't need to manually load index.css, this will be set up for you.
		Note that RTL will also be loaded for you.
		To load other CSS and JS files you should use the functions
		loadCSSFile() and loadJavaScriptFile() respectively.
		This approach will let you take advantage of SMF's automatic CSS
		minimization and other benefits. You can, of course, manually add any
		other files you want after template_css() has been run.

	*	Short example:
			- CSS: loadCSSFile('filename.css', array('minimize' => true));
			- JS:  loadJavaScriptFile('filename.js', array('minimize' => true));
			You can also read more detailed usages of the parameters for these
			functions on the SMF wiki.

	*	Themes:
			The most efficient way of writing multi themes is to use a master
			index.css plus variant.css files. If you've set them up properly
			(through $settings['theme_variants']), the variant files will be loaded
			for you automatically.
			Additionally, tweaking the CSS for the editor requires you to include
			a custom 'jquery.sceditor.theme.css' file in the css folder if you need it.

	*	MODs:
			If you want to load CSS or JS files in here, the best way is to use the
			'integrate_load_theme' hook for adding multiple files, or using
			'integrate_pre_css_output', 'integrate_pre_javascript_output' for a single file.
	*/
	// load in any css from mods or themes so they can overwrite if wanted
	template_css();

	// load in any javascript files from mods and themes
	template_javascript();

	echo '
	<title>', $context['page_title_html_safe'], '</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light dark">';

	// Content related meta tags, like description, keywords, Open Graph stuff, etc...
	foreach ($context['meta_tags'] as $meta_tag)
	{
		echo '
	<meta';

		foreach ($meta_tag as $meta_key => $meta_value)
			echo ' ', $meta_key, '="', $meta_value, '"';

		echo '>';
	}

	/*	What is your Lollipop's color?
		Theme Authors, you can change the color here to make sure your theme's main color gets visible on tab */
	echo '
	<meta name="theme-color" content="#f6f7f9" media="(prefers-color-scheme: light)">
	<meta name="theme-color" content="#16181d" media="(prefers-color-scheme: dark)">';

	// Please don't index these Mr Robot.
	if (!empty($context['robot_no_index']))
		echo '
	<meta name="robots" content="noindex">';

	// Present a canonical url for search engines to prevent duplicate content in their indices.
	if (!empty($context['canonical_url']))
		echo '
	<link rel="canonical" href="', $context['canonical_url'], '">';

	// Show all the relative links, such as help, search, contents, and the like.
	echo '
	<link rel="help" href="', $scripturl, '?action=help">
	<link rel="contents" href="', $scripturl, '">', ($context['allow_search'] ? '
	<link rel="search" href="' . $scripturl . '?action=search">' : '');

	// If RSS feeds are enabled, advertise the presence of one.
	if (!empty($modSettings['xmlnews_enable']) && (!empty($modSettings['allow_guestAccess']) || $context['user']['is_logged']))
		echo '
	<link rel="alternate" type="application/rss+xml" title="', $context['forum_name_html_safe'], ' - ', $txt['rss'], '" href="', $scripturl, '?action=.xml;type=rss2', !empty($context['current_board']) ? ';board=' . $context['current_board'] : '', '">
	<link rel="alternate" type="application/atom+xml" title="', $context['forum_name_html_safe'], ' - ', $txt['atom'], '" href="', $scripturl, '?action=.xml;type=atom', !empty($context['current_board']) ? ';board=' . $context['current_board'] : '', '">';

	// If we're viewing a topic, these should be the previous and next topics, respectively.
	if (!empty($context['links']['next']))
		echo '
	<link rel="next" href="', $context['links']['next'], '">';

	if (!empty($context['links']['prev']))
		echo '
	<link rel="prev" href="', $context['links']['prev'], '">';

	// If we're in a board, or a topic for that matter, the index will be the board's index.
	if (!empty($context['current_board']))
		echo '
	<link rel="index" href="', $scripturl, '?board=', $context['current_board'], '.0">';

	// Output any remaining HTML headers. (from mods, maybe?)
	echo $context['html_headers'];

	echo '
</head>
<body id="', $context['browser_body_id'], '" class="action_', !empty($context['current_action']) ? $context['current_action'] : (!empty($context['current_board']) ?
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', '">
<a class="ts_skip" href="#main_content_section">', $txt['tessera_skip'], '</a>
<div id="footerfix">';
}

/**
 * The upper part of the main template layer: the bar, the news line and the linktree.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt;

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// The bar: the forum name, the main menu on one row, search, the member's chips and the personalise button.
	echo '
	<header id="top_section" class="ts_bar">
		<div class="inner_wrap">
			<div id="header">
				<h1 class="forumtitle">
					<a id="top" href="', $scripturl, '">';

	if (empty($context['header_logo_url_html_safe']))
		echo '<span class="ts_mark ', tessera_gen(7), '" aria-hidden="true"><span class="ts_initial">', tessera_initial($context['forum_name_html_safe']), '</span></span><span class="ts_brand_name">', $context['forum_name_html_safe'], '</span>';
	else
		echo '<img src="', $context['header_logo_url_html_safe'], '" alt="', $context['forum_name_html_safe'], '">';

	echo '</a>
				</h1>
			</div>
			<nav id="ts_nav" class="ts_nav" aria-label="', $txt['tessera_menu'], '">
				', template_menu(), '
			</nav>
			<div class="ts_tools">';

	template_tessera_search();
	template_tessera_useractions();

	// Personalise: the hue, mono and the colour mode.
	echo '
				<button type="button" id="ts_personal_btn" class="ts_personal_btn" popovertarget="ts_personal" aria-controls="ts_personal" title="', $txt['tessera_personal_title'], '">
					<span class="ts_swatch" aria-hidden="true"></span>
					<span class="ts_sr">', $txt['tessera_personal_title'], '</span>
				</button>
			</div>
		</div><!-- .inner_wrap -->
	</header><!-- #top_section -->';

	template_tessera_personal();

	// A quiet news line, everywhere but the board index (which shows it in its welcome).
	// Show a random news item? (or you could pick one from news_lines...)
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
	<div class="ts_newsline">
		<span class="ts_chip">', $txt['news'], '</span>
		<p>', $context['random_news_line'], '</p>
	</div>';

	echo '
	<div id="wrapper">
		<div id="upper_section">
			<div id="inner_section">';

	theme_linktree();

	// The main content should go here.
	echo '
			</div><!-- #inner_section -->
		</div><!-- #upper_section -->
		<div id="content_section">
			<div id="main_content_section">';
}

/**
 * The personalise panel: a popover with the hue slider, mono and the mode.
 * Without JavaScript or popover support it simply never opens; the forum keeps its default colours.
 */
function template_tessera_personal()
{
	global $context, $txt;

	echo '
	<div id="ts_personal" class="ts_personal" popover role="dialog" aria-labelledby="ts_personal_title" data-hue-names="', implode(',', $txt['tessera_hue_names']), '" data-hue-format="', $txt['tessera_hue_option'], '" data-mono="', $txt['tessera_mono'], '">
		<div class="ts_personal_head">
			<h2 id="ts_personal_title">', $txt['tessera_personal_title'], '</h2>
			<p>', $context['user']['is_guest'] ? $txt['tessera_personal_guest'] : $txt['tessera_personal_member'], '</p>
		</div>
		<div class="ts_preview" aria-hidden="true">
			<span class="ts_preview_bubble ts_preview_them">', $txt['tessera_preview_them'], '</span>
			<span class="ts_preview_bubble ts_preview_mine">', $txt['tessera_preview_mine'], '</span>
			<span class="ts_preview_label">', $txt['tessera_preview_art'], '</span>
			<span class="ts_preview_tiles"><span class="', tessera_gen(1), '"></span><span class="', tessera_gen(10), '"></span><span class="', tessera_gen(19), '"></span><span class="', tessera_gen(28), '"></span></span>
		</div>
		<div class="ts_field_label"><label for="ts_hue_range">', $txt['tessera_hue'], '</label> <output id="ts_hue_out" for="ts_hue_range"></output></div>
		<input type="range" id="ts_hue_range" class="ts_hue_range" min="0" max="350" step="10" value="250" aria-describedby="ts_hue_out">
		<div class="ts_row">
			<button type="button" class="ts_chipbtn" id="ts_mono_btn" aria-pressed="false">', $txt['tessera_mono'], '</button>
			<button type="button" class="ts_chipbtn" id="ts_hue_reset">', $txt['tessera_hue_reset'], '</button>
		</div>
		<span class="ts_field_label" id="ts_mode_label">', $txt['tessera_mode'], '</span>
		<div class="ts_segment" role="radiogroup" aria-labelledby="ts_mode_label">
			<button type="button" role="radio" data-ts-mode="auto" aria-checked="false">', $txt['tessera_mode_auto'], '</button>
			<button type="button" role="radio" data-ts-mode="light" aria-checked="false">', $txt['tessera_mode_light'], '</button>
			<button type="button" role="radio" data-ts-mode="dark" aria-checked="false">', $txt['tessera_mode_dark'], '</button>
		</div>
		<button type="button" class="ts_close" popovertarget="ts_personal" popovertargetaction="hide">', $txt['tessera_done'], '</button>
	</div>';
}

/**
 * Profile / PM / alerts chips (or login / sign up) in the bar.
 */
function template_tessera_useractions()
{
	global $context, $settings, $scripturl, $txt, $maintenance;

	// If the user is logged in, display some things that might be useful.
	if ($context['user']['is_logged'])
	{
		echo '
				<ul id="top_info" class="ts_chips">';

		// Secondly, PMs if we're doing them
		if ($context['allow_pm'])
			echo '
					<li>
						<a href="', $scripturl, '?action=pm"', !empty($context['self_pm']) ? ' class="active"' : '', ' id="pm_menu_top" title="', $txt['pm_short'], '">
							<span class="main_icons inbox"></span>
							<span class="textmenu">', $txt['pm_short'], '</span>', !empty($context['user']['unread_messages']) ? '
							<span class="amt">' . $context['user']['unread_messages'] . '</span>' : '', '
						</a>
						<div id="pm_menu" class="top_menu scrollable"></div>
					</li>';

		// Thirdly, alerts
		echo '
					<li>
						<a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '"', !empty($context['self_alerts']) ? ' class="active"' : '', ' id="alerts_menu_top" title="', $txt['alerts'], '">
							<span class="main_icons alerts"></span>
							<span class="textmenu">', $txt['alerts'], '</span>', !empty($context['user']['alerts']) ? '
							<span class="amt">' . $context['user']['alerts'] . '</span>' : '', '
						</a>
						<div id="alerts_menu" class="top_menu scrollable"></div>
					</li>
					<li>
						<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top" title="', $context['user']['name'], '">
							', tessera_avatar(array('id' => $context['user']['id'], 'name' => $context['user']['name'], 'avatar' => isset($context['user']['avatar']) ? $context['user']['avatar'] : array())), '
							<span class="textmenu">', $context['user']['name'], '</span>
						</a>
						<div id="profile_menu" class="top_menu"></div>
					</li>';

		// A logout button for people without JavaScript.
		// A logout link for people without JavaScript (SMF's profile menu has one for everyone else).
		if (empty($settings['login_main_menu']))
			echo '
					<li id="nojs_logout" class="ts_nojs">
						<a href="', $scripturl, '?action=logout;', $context['session_var'], '=', $context['session_id'], '">', $txt['logout'], '</a>
					</li>';

		// And now we're done.
		echo '
				</ul>';
	}
	// Otherwise they're a guest. Ask them to either register or login.
	elseif (empty($maintenance))
	{
		echo '
				<ul id="top_info" class="ts_chips ts_guestchips">
					<li class="button_login">
						<a href="', $scripturl, '?action=login" class="', $context['current_action'] == 'login' ? 'active' : 'open', '" onclick="return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');">
							<span class="main_icons login"></span>
							<span class="textmenu">', $txt['login'], '</span>
						</a>
					</li>';

		if ($context['can_register'])
			echo '
					<li class="button_signup">
						<a href="', $scripturl, '?action=signup" class="', $context['current_action'] == 'signup' ? 'active' : 'open', '">
							<span class="main_icons regcenter"></span>
							<span class="textmenu">', $txt['register'], '</span>
						</a>
					</li>';

		echo '
				</ul>';
	}
	else
		// In maintenance mode, only login is allowed and don't show OverlayDiv
		echo '
				<ul id="top_info" class="ts_chips ts_guestchips">
					<li class="welcome">', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</li>
				</ul>';
}

/**
 * The search pill in the bar (and the language picker).
 */
function template_tessera_search()
{
	global $context, $scripturl, $txt, $modSettings;

	if ($context['allow_search'])
	{
		echo '
				<form id="search_form" class="ts_search" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
					<span class="main_icons search" aria-hidden="true"></span>
					<input type="search" name="search" value="" placeholder="', $txt['tessera_search_placeholder'], '" aria-label="', $txt['search'], '">';

		// Search the topic or board being viewed, otherwise the whole forum.
		if (!empty($context['current_topic']))
			echo '
					<input type="hidden" name="search_selection" value="topic">
					<input type="hidden" name="sd_topic" value="', $context['current_topic'], '">';
		elseif (!empty($context['current_board']))
			echo '
					<input type="hidden" name="search_selection" value="board">
					<input type="hidden" name="sd_brd" value="', $context['current_board'], '">';
		else
			echo '
					<input type="hidden" name="search_selection" value="all">';

		echo '
					<button type="submit" name="search2" class="ts_search_go"><span class="ts_sr">', $txt['search'], '</span></button>
					<input type="hidden" name="advanced" value="0">
				</form>';
	}

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
				<form id="languages_form" method="get">
					<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['tessera_language'], '">';

		foreach ($context['languages'] as $language)
			echo '
						<option value="', $language['filename'], '"', isset($context['user']['language']) && $context['user']['language'] == $language['filename'] ? ' selected="selected"' : '', '>', str_replace('-utf8', '', $language['name']), '</option>';

		echo '
					</select>
					<noscript>
						<input type="submit" value="', $txt['quick_mod_go'], '">
					</noscript>
				</form>';
	}
}

/**
 * The stuff shown immediately below the main content: the footer and the live region.
 */
function template_body_below()
{
	global $context, $settings, $txt, $scripturl, $modSettings;

	echo '
			</div><!-- #main_content_section -->
		</div><!-- #content_section -->
	</div><!-- #wrapper -->
</div><!-- #footerfix -->';

	// Show the footer with copyright, terms and help links.
	echo '
	<footer id="footer">
		<div class="inner_wrap">
			<div class="ts_foot_brand">
				<span class="ts_mark ', tessera_gen(7), '" aria-hidden="true"><span class="ts_initial">', tessera_initial($context['forum_name_html_safe']), '</span></span>
				<span class="ts_foot_name">', $context['forum_name_html_safe'], '</span>
			</div>
			<ul class="ts_foot_links">
				<li><a href="', $scripturl, '?action=help">', $txt['help'], '</a></li>', !empty($modSettings['requireAgreement']) ? '
				<li><a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a></li>' : '', '
				<li><a href="#top_section">', $txt['go_up'], '</a></li>
			</ul>
			<div class="ts_foot_small">
				<span class="copyright">', theme_copyright(), '</span>
				<span class="ts_credit">', $txt['tessera_credit'], '</span>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
				<span class="ts_loadtime">', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</span>';

	echo '
			</div>
		</div>
	</footer><!-- #footer -->
	<div id="ts_live" class="ts_sr" aria-live="polite"></div>';
}

/**
 * This shows any deferred JavaScript and closes out the HTML
 */
function template_html_below()
{
	// Load in any javascipt that could be deferred to the end of the page
	template_javascript(true);

	echo '
</body>
</html>';
}

/**
 * Show a linktree. This is that thing that shows "My Community | General Category | General Discussion"..
 *
 * @param bool $force_show Whether to force showing it even if settings say otherwise
 */
function theme_linktree($force_show = false)
{
	global $context, $shown_linktree;

	// If linktree is empty, just return - also allow an override.
	if (empty($context['linktree']) || (!empty($context['dont_default_linktree']) && !$force_show))
		return;

	echo '
				<div class="navigate_section">
					<ul>';

	// Each tree item has a URL and name. Some may have extra_before and extra_after.
	foreach ($context['linktree'] as $link_num => $tree)
	{
		echo '
						<li', ($link_num == count($context['linktree']) - 1) ? ' class="last"' : '', '>';

		// Don't show a separator for the first one.
		if ($link_num != 0)
			echo '
							<span class="dividers" aria-hidden="true"></span>';

		// Show something before the link?
		if (isset($tree['extra_before']))
			echo $tree['extra_before'], ' ';

		// Show the link, including a URL if it should have one.
		if (isset($tree['url']))
			echo '
							<a href="' . $tree['url'] . '"><span>' . $tree['name'] . '</span></a>';
		else
			echo '
							<span>' . $tree['name'] . '</span>';

		// Show something after the link...?
		if (isset($tree['extra_after']))
			echo ' ', $tree['extra_after'];

		echo '
						</li>';
	}

	echo '
					</ul>
				</div><!-- .navigate_section -->';

	$shown_linktree = true;
}

/**
 * Show the menu: one row. tessera.js folds whatever does not fit into a final "More" item;
 * without JavaScript the row scrolls sideways instead of wrapping.
 */
function template_menu()
{
	global $txt;

	echo '
			<ul class="dropmenu menu_nav" id="ts_menu">';

	// Note: Menu markup has been cleaned up to remove unnecessary spans and classes.
	foreach (tessera_menu_buttons() as $act => $button)
	{
		echo '
				<li class="button_', $act, '', !empty($button['sub_buttons']) ? ' subsections' : '', '">
					<a', $button['active_button'] ? ' class="active" aria-current="page"' : '', ' href="', $button['href'], '"', isset($button['target']) ? ' target="' . $button['target'] . '"' : '', isset($button['onclick']) ? ' onclick="' . $button['onclick'] . '"' : '', '>
						', $button['icon'], '<span class="textmenu">', $button['title'], !empty($button['amt']) ? ' <span class="amt">' . $button['amt'] . '</span>' : '', '</span>
					</a>';

		// 2nd level menus
		if (!empty($button['sub_buttons']))
		{
			echo '
					<ul>';

			foreach ($button['sub_buttons'] as $childbutton)
			{
				echo '
						<li', !empty($childbutton['sub_buttons']) ? ' class="subsections"' : '', '>
							<a href="', $childbutton['href'], '"', isset($childbutton['target']) ? ' target="' . $childbutton['target'] . '"' : '', isset($childbutton['onclick']) ? ' onclick="' . $childbutton['onclick'] . '"' : '', '>
								', $childbutton['title'], !empty($childbutton['amt']) ? ' <span class="amt">' . $childbutton['amt'] . '</span>' : '', '
							</a>';

				// 3rd level menus :)
				if (!empty($childbutton['sub_buttons']))
				{
					echo '
							<ul>';

					foreach ($childbutton['sub_buttons'] as $grandchildbutton)
						echo '
								<li>
									<a href="', $grandchildbutton['href'], '"', isset($grandchildbutton['target']) ? ' target="' . $grandchildbutton['target'] . '"' : '', isset($grandchildbutton['onclick']) ? ' onclick="' . $grandchildbutton['onclick'] . '"' : '', '>
										', $grandchildbutton['title'], !empty($grandchildbutton['amt']) ? ' <span class="amt">' . $grandchildbutton['amt'] . '</span>' : '', '
									</a>
								</li>';

					echo '
							</ul>';
				}

				echo '
						</li>';
			}

			echo '
					</ul>';
		}

		echo '
				</li>';
	}

	// The "More" item tessera.js fills with whatever does not fit. Hidden until needed.
	echo '
				<li class="ts_more subsections" hidden>
					<a href="#" class="ts_more_link" aria-haspopup="true"><span class="ts_dots" aria-hidden="true"></span><span class="textmenu">', $txt['tessera_more'], '</span></a>
					<ul class="ts_more_list"></ul>
				</li>
			</ul><!-- .menu_nav -->';
}
/**
 * Generate a strip of buttons.
 *
 * @param array $button_strip An array with info for displaying the strip
 * @param string $direction The direction
 * @param array $strip_options Options for the button strip
 */
function template_button_strip($button_strip, $direction = '', $strip_options = array())
{
	global $context, $txt;

	if (!is_array($strip_options))
		$strip_options = array();

	// Create the buttons...
	$buttons = array();
	foreach ($button_strip as $key => $value)
	{
		// As of 2.1, the 'test' for each button happens while the array is being generated. The extra 'test' check here is deprecated but kept for backward compatibility (update your mods, folks!)
		if (!isset($value['test']) || !empty($context[$value['test']]))
		{
			if (!isset($value['id']))
				$value['id'] = $key;

			$button = '
				<a class="button button_strip_' . $key . (!empty($value['active']) ? ' active' : '') . (isset($value['class']) ? ' ' . $value['class'] : '') . '" ' . (!empty($value['url']) ? 'href="' . $value['url'] . '"' : '') . ' ' . (isset($value['custom']) ? ' ' . $value['custom'] : '') . '>'.(!empty($value['icon']) ? '<span class="main_icons '.$value['icon'].'"></span>' : '').'' . $txt[$value['text']] . '</a>';

			if (!empty($value['sub_buttons']))
			{
				$button .= '
					<div class="top_menu dropmenu ' . $key . '_dropdown">
						<div class="viewport">
							<div class="overview">';
				foreach ($value['sub_buttons'] as $element)
				{
					if (isset($element['test']) && empty($context[$element['test']]))
						continue;

					$button .= '
								<a href="' . $element['url'] . '"><strong>' . $txt[$element['text']] . '</strong>';
					if (isset($txt[$element['text'] . '_desc']))
						$button .= '<br><span>' . $txt[$element['text'] . '_desc'] . '</span>';
					$button .= '</a>';
				}
				$button .= '
							</div><!-- .overview -->
						</div><!-- .viewport -->
					</div><!-- .top_menu -->';
			}

			$buttons[] = $button;
		}
	}

	// No buttons? No button strip either.
	if (empty($buttons))
		return;

	echo '
		<div class="buttonlist', !empty($direction) ? ' float' . $direction : '', '"', (!empty($strip_options['id']) ? ' id="' . $strip_options['id'] . '"' : ''), '>
			', implode('', $buttons), '
		</div>';
}

/**
 * Generate a list of quickbuttons.
 *
 * @param array $list_items An array with info for displaying the strip
 * @param string $list_class Used for integration hooks and as a class name
 * @param string $output_method The output method. If 'echo', simply displays the buttons, otherwise returns the HTML for them
 * @return void|string Returns nothing unless output_method is something other than 'echo'
 */
function template_quickbuttons($list_items, $list_class = null, $output_method = 'echo')
{
	global $txt;

	// Enable manipulation with hooks
	if (!empty($list_class))
		call_integration_hook('integrate_' . $list_class . '_quickbuttons', array(&$list_items));

	// Make sure the list has at least one shown item
	foreach ($list_items as $key => $li)
	{
		// Is there a sublist, and does it have any shown items
		if ($key == 'more')
		{
			foreach ($li as $subkey => $subli)
				if (isset($subli['show']) && !$subli['show'])
					unset($list_items[$key][$subkey]);

			if (empty($list_items[$key]))
				unset($list_items[$key]);
		}
		// A normal list item
		elseif (isset($li['show']) && !$li['show'])
			unset($list_items[$key]);
	}

	// Now check if there are any items left
	if (empty($list_items))
		return;

	// Print the quickbuttons
	$output = '
		<ul class="quickbuttons' . (!empty($list_class) ? ' quickbuttons_' . $list_class : '') . '">';

	// This is used for a list item or a sublist item
	$list_item_format = function($li)
	{
		$html = '
			<li' . (!empty($li['class']) ? ' class="' . $li['class'] . '"' : '') . (!empty($li['id']) ? ' id="' . $li['id'] . '"' : '') . (!empty($li['custom']) ? ' ' . $li['custom'] : '') . '>';

		if (isset($li['content']))
			$html .= $li['content'];
		else
			$html .= '
				<a href="' . (!empty($li['href']) ? $li['href'] : 'javascript:void(0);') . '"' . (!empty($li['javascript']) ? ' ' . $li['javascript'] : '') . '>
					' . (!empty($li['icon']) ? '<span class="main_icons ' . $li['icon'] . '"></span>' : '') . (!empty($li['label']) ? $li['label'] : '') . '
				</a>';

		$html .= '
			</li>';

		return $html;
	};

	foreach ($list_items as $key => $li)
	{
		// Handle the sublist
		if ($key == 'more')
		{
			$output .= '
			<li class="post_options">
				<a href="javascript:void(0);">' . $txt['post_options'] . '</a>
				<ul>';

			foreach ($li as $subli)
				$output .= $list_item_format($subli);

			$output .= '
				</ul>
			</li>';
		}
		// Ordinary list item
		else
			$output .= $list_item_format($li);
	}

	$output .= '
		</ul><!-- .quickbuttons -->';

	// There are a few spots where the result needs to be returned
	if ($output_method == 'echo')
		echo $output;
	else
		return $output;
}

/**
 * The upper part of the maintenance warning box
 */
function template_maint_warning_above()
{
	global $txt, $context, $scripturl;

	echo '
	<div class="errorbox" id="errors">
		<dl>
			<dt>
				<strong id="error_serious">', $txt['forum_in_maintenance'], '</strong>
			</dt>
			<dd class="error" id="error_list">
				', sprintf($txt['maintenance_page'], $scripturl . '?action=admin;area=serversettings;' . $context['session_var'] . '=' . $context['session_id']), '
			</dd>
		</dl>
	</div>';
}

/**
 * The lower part of the maintenance warning box.
 */
function template_maint_warning_below()
{

}


?>
