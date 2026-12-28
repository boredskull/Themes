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
 * Cirrus changes: BoredSkull https://boredskull.net, ISC (see LICENSE.txt).
 *
 * Cirrus: an airy, light theme. A frosted capsule bar, a drifting sky of soft
 * colour, a bento welcome, boards on open shelves, and the halo: the main menu
 * as a radial wheel that opens from the orb in the capsule.
 *
 * @package Cirrus
 * @version 1.0.2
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
	// Cirrus keeps all of its own text in languages/ThemeStrings.english.php.
	$settings['require_theme_strings'] = true;

	// The four skies. SMF loads css/index_{variant}.css for the chosen one.
	// (Keep this on one line: SMF reads it straight out of this file for the theme picker.)
	$settings['theme_variants'] = array('daybreak', 'blossom', 'meadow', 'lilac');

	// Avatars on the board index and the message index (the shelves and topic rows use them).
	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = true;

	// Login and register live in the capsule, not the main menu.
	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// Cirrus ships no icon images of its own: use the default theme's.
	// (Our own images folder only holds the theme picker thumbnails.)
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
	// style their own parts. SMF loads the sky (index_{variant}.css) at 300.
	// The small-screen rules load after SMF's responsive.css (9000).
	loadCSSFile('cirrus.css', array('minimize' => true, 'order_pos' => 2), 'smf_cirrus');
	loadCSSFile('cirrus_responsive.css', array('minimize' => true, 'order_pos' => 9100), 'smf_cirrus_responsive');

	// Not deferred: it applies the saved light, dark or auto mode before the page paints.
	loadJavaScriptFile('cirrus_mode.js', array('minimize' => true, 'defer' => false), 'smf_cirrus_mode');
	// The halo, the capsule, the sky picker, glide and the reading line.
	loadJavaScriptFile('cirrus.js', array('minimize' => true, 'defer' => true), 'smf_cirrus');

	// Allow css/js files to be disabled for this specific theme.
	if (!isset($settings['disable_files']))
		$settings['disable_files'] = array();
}

/**
 * The main sub template above the content.
 */
function template_html_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings;

	// The colour mode the admin chose as the default. cirrus_mode.js swaps in the member's own choice.
	$cirrus_mode = !empty($settings['c_default_mode']) && in_array($settings['c_default_mode'], array('auto', 'light', 'dark')) ? $settings['c_default_mode'] : 'light';

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html class="cirrus', !empty($settings['c_still']) ? ' c_still' : '', '" data-c-mode="', $cirrus_mode, '" data-c-default="', $cirrus_mode, '"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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
	<meta name="color-scheme" content="light dark">
	<meta name="view-transition" content="same-origin">';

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
	// The browser tab colour: the pale sky, matching the capsule.
	echo '
	<meta name="theme-color" content="#f4f8fc" media="(prefers-color-scheme: light)">
	<meta name="theme-color" content="#141b26" media="(prefers-color-scheme: dark)">';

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
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', cirrus_show_hero() ? ' c_has_hero' : '', '">
<div id="c_progress" aria-hidden="true"></div>
<div class="c_sky" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
<div id="footerfix">';
}

/**
 * Whether the bento welcome shows: the board index only, unless switched off.
 *
 * @return bool
 */
function cirrus_show_hero()
{
	global $context, $settings;

	return empty($settings['c_no_hero']) && empty($context['current_action']) && empty($context['current_board']) && empty($context['current_topic']);
}

/**
 * The menu buttons, with the optional "Home" button for the main site in front.
 *
 * @return array The buttons, in order.
 */
function cirrus_menu_buttons()
{
	global $context, $settings, $txt;

	$buttons = $context['menu_buttons'];

	// If a site URL is set, it becomes the first item and the forum's own Home is renamed "Forum".
	if (!empty($settings['c_home_url']) && isset($buttons['home']))
	{
		$buttons['home']['title'] = $txt['cirrus_forum'];
		$buttons = array_merge(array(
			'c_site' => array(
				'title' => $txt['cirrus_site_home'],
				'href' => $settings['c_home_url'],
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
 * The title of the menu item the visitor is in, for the orb. Empty on pages outside the menu.
 *
 * @return string
 */
function cirrus_current_section()
{
	global $txt;

	foreach (cirrus_menu_buttons() as $button)
		if (!empty($button['active_button']))
			return $button['title'];

	return '';
}

/**
 * First letter of a (possibly HTML-escaped) name, for the CSS brand mark and avatar badges.
 *
 * @param string $name The name
 * @return string An escaped single character
 */
function cirrus_initial($name)
{
	$name = trim(html_entity_decode((string) $name, ENT_QUOTES, 'UTF-8'));

	if ($name === '')
		return '?';

	$first = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);
	$first = function_exists('mb_strtoupper') ? mb_strtoupper($first, 'UTF-8') : strtoupper($first);

	return htmlspecialchars($first, ENT_QUOTES, 'UTF-8');
}

/**
 * A board's last post time. SMF 2.1 hands the board index a raw timestamp here
 * (only the forum's newest post arrives already formatted), so format it once.
 */
function cirrus_post_time($last_post)
{
	if (isset($last_post['timestamp']) && (int) $last_post['timestamp'] > 0)
		return timeformat((int) $last_post['timestamp']);
	if (isset($last_post['time']) && is_numeric($last_post['time']) && (int) $last_post['time'] > 0)
		return timeformat((int) $last_post['time']);
	return isset($last_post['time']) ? $last_post['time'] : '';
}

/**
 * A small round avatar for lists, or the member's initial when there is no image.
 * Used by the board index, the message index and the welcome.
 *
 * @param array $member A member array with name and, optionally, avatar.
 * @return string The HTML.
 */
function cirrus_avatar($member)
{
	if (!empty($member['avatar']['image']))
		return '<span class="c_avatar">' . $member['avatar']['image'] . '</span>';

	if (!empty($member['avatar']['href']))
		return '<span class="c_avatar"><img src="' . $member['avatar']['href'] . '" alt="" loading="lazy"></span>';

	return '<span class="c_avatar c_initial" aria-hidden="true">' . cirrus_initial(isset($member['name']) ? $member['name'] : '') . '</span>';
}

/**
 * The upper part of the main template layer: the capsule, the welcome and the linktree.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt;

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// The capsule: the halo orb, the forum name, search, the member's chips and the mode switch.
	echo '
	<header id="top_section" class="c_capsule">
		<div class="inner_wrap">
			<button type="button" id="c_orb" class="c_orb" aria-haspopup="dialog" aria-controls="c_wheel" aria-expanded="false" title="', $txt['cirrus_orb_title'], '">
				<span class="c_orb_ring" aria-hidden="true"><span class="c_orb_dot"></span></span>
				<span class="c_orb_text">
					<span class="c_orb_kicker">', $txt['cirrus_menu'], '</span>
					<span class="c_orb_now">', cirrus_current_section(), '</span>
				</span>
			</button>
			<div id="header">
				<h1 class="forumtitle">
					<a id="top" href="', $scripturl, '">';

	if (empty($context['header_logo_url_html_safe']))
		echo '<span class="c_brand_mark" aria-hidden="true">', cirrus_initial($context['forum_name_html_safe']), '</span><span class="c_brand_name">', $context['forum_name_html_safe'], '</span>';
	else
		echo '<img src="', $context['header_logo_url_html_safe'], '" alt="', $context['forum_name_html_safe'], '">';

	echo '</a>
				</h1>
			</div>
			<div class="c_tools">';

	template_cirrus_search();
	template_cirrus_useractions();

	// The mode switch: auto, light or dark. The labels come from the language file.
	echo '
				<button type="button" id="c_mode" class="c_mode" data-mode-auto="', $txt['cirrus_mode_auto'], '" data-mode-light="', $txt['cirrus_mode_light'], '" data-mode-dark="', $txt['cirrus_mode_dark'], '" title="', $txt['cirrus_mode_title'], '">
					<span class="c_mode_icon" aria-hidden="true"></span>
					<span class="c_sr c_mode_label">', $txt['cirrus_mode_auto'], '</span>
				</button>
			</div>
		</div><!-- .inner_wrap -->
	</header><!-- #top_section -->';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// SMF's own menu. With JavaScript it feeds the halo and stays out of sight;
	// without it, it shows as a plain row of links under the capsule.
	echo '
	<nav id="main_menu" class="c_fallback_menu" aria-label="', $txt['cirrus_menu'], '">
		', template_menu(), '
	</nav>';

	// The welcome: a bento of tiles on the board index.
	if (cirrus_show_hero())
		template_cirrus_hero();
	elseif (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
	<div class="c_newsline">
		<span class="c_chip">', $txt['news'], '</span>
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
 * The welcome bento: the greeting, the news, three figures and the halo hint.
 */
function template_cirrus_hero()
{
	global $context, $settings, $scripturl, $txt;

	echo '
	<section class="c_hero" aria-label="', $txt['cirrus_hero_label'], '">
		<div class="c_tile c_tile_welcome">
			<div class="c_welcome_who">';

	if ($context['user']['is_logged'])
		echo '
				', cirrus_avatar(array('name' => $context['user']['name'], 'avatar' => isset($context['user']['avatar']) ? $context['user']['avatar'] : array())), '
				<p class="c_kicker">', sprintf($txt['cirrus_hello'], $context['user']['name']), '</p>';
	else
		echo '
				<p class="c_kicker">', $txt['cirrus_hello_guest'], '</p>';

	echo '
			</div>
			<h2 class="c_hero_title">', $context['forum_name_html_safe'], '</h2>', empty($settings['site_slogan']) ? '' : '
			<p class="c_slogan">' . $settings['site_slogan'] . '</p>', '
			<div class="c_hero_actions">';

	if ($context['user']['is_logged'])
		echo '
				<a class="button active" href="', $scripturl, '?action=unread">', $txt['view_unread_category'], '</a>
				<a class="button" href="', $scripturl, '?action=unreadreplies">', $txt['unread_replies'], '</a>';
	elseif ($context['can_register'])
		echo '
				<a class="button active" href="', $scripturl, '?action=signup">', $txt['register'], '</a>
				<a class="button" href="', $scripturl, '?action=login" onclick="return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');">', $txt['login'], '</a>';
	else
		echo '
				<a class="button active" href="', $scripturl, '?action=login" onclick="return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');">', $txt['login'], '</a>';

	echo '
			</div>
		</div>';

	// The halo hint: a small wheel that opens the real one.
	echo '
		<button type="button" class="c_tile c_tile_halo" data-c-open-wheel aria-controls="c_wheel">
			<span class="c_mini_wheel" aria-hidden="true"><span></span></span>
			<span class="c_tile_halo_text">
				<strong>', $txt['cirrus_halo_title'], '</strong>
				<span>', $txt['cirrus_halo_desc'], '</span>
			</span>
		</button>';

	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
		<div class="c_tile c_tile_news">
			<span class="c_chip">', $txt['news'], '</span>
			<p>', $context['random_news_line'], '</p>
		</div>';

	if (!empty($context['common_stats']))
		echo '
		<div class="c_tile c_stat">
			<span class="c_stat_num">', $context['common_stats']['total_posts'], '</span>
			<span class="c_stat_label">', $txt['posts'], '</span>
		</div>
		<div class="c_tile c_stat">
			<span class="c_stat_num">', $context['common_stats']['total_topics'], '</span>
			<span class="c_stat_label">', $txt['topics'], '</span>
		</div>
		<div class="c_tile c_stat">
			<span class="c_stat_num">', $context['common_stats']['total_members'], '</span>
			<span class="c_stat_label">', $txt['members'], '</span>
		</div>';

	echo '
	</section>';
}

/**
 * Profile / PM / alerts chips (or login / sign up) in the capsule.
 */
function template_cirrus_useractions()
{
	global $context, $settings, $scripturl, $txt, $maintenance;

	// If the user is logged in, display some things that might be useful.
	if ($context['user']['is_logged'])
	{
		echo '
				<ul id="top_info" class="c_chips">';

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
							', cirrus_avatar(array('name' => $context['user']['name'], 'avatar' => isset($context['user']['avatar']) ? $context['user']['avatar'] : array())), '
							<span class="textmenu">', $context['user']['name'], '</span>
						</a>
						<div id="profile_menu" class="top_menu"></div>
					</li>';

		// A logout button for people without JavaScript.
		if (empty($settings['login_main_menu']))
			echo '
					<li id="nojs_logout">
						<a href="', $scripturl, '?action=logout;', $context['session_var'], '=', $context['session_id'], '">', $txt['logout'], '</a>
						<script>document.getElementById("nojs_logout").style.display = "none";</script>
					</li>';

		// And now we're done.
		echo '
				</ul>';
	}
	// Otherwise they're a guest. Ask them to either register or login.
	elseif (empty($maintenance))
	{
		echo '
				<ul id="top_info" class="c_chips c_guest">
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
				<ul id="top_info" class="c_chips c_guest">
					<li class="welcome">', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</li>
				</ul>';
}

/**
 * The search pill in the capsule (and the language picker).
 */
function template_cirrus_search()
{
	global $context, $scripturl, $txt, $modSettings;

	if ($context['allow_search'])
	{
		echo '
				<form id="search_form" class="c_search" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
					<span class="main_icons search" aria-hidden="true"></span>
					<input type="search" name="search" value="" placeholder="', $txt['cirrus_search_placeholder'], '" aria-label="', $txt['search'], '">';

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
					<button type="submit" name="search2" class="c_search_go"><span class="c_sr">', $txt['search'], '</span></button>
					<input type="hidden" name="advanced" value="0">
				</form>';
	}

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
				<form id="languages_form" method="get">
					<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['cirrus_language'], '">';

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
 * The stuff shown immediately below the main content: the footer and the halo itself.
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
	// The footer: brand and links on one side, the sky picker on the other.
	echo '
	<footer id="footer">
		<div class="inner_wrap">
			<div class="c_foot_brand">
				<span class="c_brand_mark" aria-hidden="true">', cirrus_initial($context['forum_name_html_safe']), '</span>
				<span class="c_foot_name">', $context['forum_name_html_safe'], '</span>
			</div>
			<ul class="c_foot_links">
				<li><a href="', $scripturl, '?action=help">', $txt['help'], '</a></li>', !empty($modSettings['requireAgreement']) ? '
				<li><a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a></li>' : '', '
				<li><a href="#top_section">', $txt['go_up'], '</a></li>
			</ul>';

	// The sky picker: one swatch per variant. It follows SMF's own rule for when members may choose.
	if (!empty($settings['theme_variants']) && count($settings['theme_variants']) > 1 && (empty($settings['disable_user_variant']) || allowedTo('admin_forum')))
	{
		echo '
			<div class="c_skies" role="group" aria-label="', $txt['cirrus_sky_label'], '">
				<span class="c_skies_label" aria-hidden="true">', $txt['cirrus_sky_label'], '</span>';

		foreach ($settings['theme_variants'] as $cirrus_variant)
		{
			$cirrus_name = isset($txt['variant_' . $cirrus_variant]) ? $txt['variant_' . $cirrus_variant] : $cirrus_variant;

			echo '
				<a href="', $scripturl, '?variant=', $cirrus_variant, '" class="c_swatch c_swatch_', $cirrus_variant, $context['theme_variant'] == '_' . $cirrus_variant ? ' c_swatch_on" aria-current="true' : '', '" data-variant="', $cirrus_variant, '" title="', $cirrus_name, '"><span class="c_sr">', $cirrus_name, '</span></a>';
		}

		echo '
			</div>';
	}

	echo '
			<div class="c_foot_small">
				<span class="copyright">', theme_copyright(), '</span>
				<span class="c_credit">', $txt['cirrus_credit'], '</span>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
				<span class="c_loadtime">', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</span>';

	echo '
			</div>
		</div>
	</footer><!-- #footer -->';

	// The halo: the main menu as a wheel. cirrus.js fills the ring from SMF's menu above.
	echo '
	<div id="c_wheel" class="c_wheel" role="dialog" aria-modal="true" aria-label="', $txt['cirrus_menu'], '" hidden>
		<div class="c_wheel_stage">
			<div class="c_wheel_ring" role="menu" aria-label="', $txt['cirrus_menu'], '">
				<div class="c_wheel_core">
					<span class="c_wheel_kicker">', $txt['cirrus_menu'], '</span>
					<strong class="c_wheel_name"></strong>
					<ul class="c_wheel_subs" aria-label="', $txt['cirrus_wheel_subs'], '"></ul>
					<span class="c_wheel_hint">', $txt['cirrus_wheel_hint'], '</span>
				</div>
			</div>
		</div>
		<button type="button" class="c_wheel_close" title="', $txt['cirrus_wheel_close'], '"><span class="c_sr">', $txt['cirrus_wheel_close'], '</span></button>
	</div>';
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
 * Show the menu. Cirrus reads it into the halo; without JavaScript it is a plain row of links.
 */
function template_menu()
{
	echo '
		<ul class="dropmenu menu_nav">';

	// Note: Menu markup has been cleaned up to remove unnecessary spans and classes.
	foreach (cirrus_menu_buttons() as $act => $button)
	{
		echo '
			<li class="button_', $act, '', !empty($button['sub_buttons']) ? ' subsections' : '', '">
				<a', $button['active_button'] ? ' class="active"' : '', ' href="', $button['href'], '"', isset($button['target']) ? ' target="' . $button['target'] . '"' : '', isset($button['onclick']) ? ' onclick="' . $button['onclick'] . '"' : '', '>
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

	echo '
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
		<div class="buttonlist', !empty($direction) ? ' float' . $direction : '', '"', (empty($buttons) ? ' style="display: none;"' : ''), (!empty($strip_options['id']) ? ' id="' . $strip_options['id'] . '"' : ''), '>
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
