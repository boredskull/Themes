<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1.3
 */

/**
 * Raytrace for SMF 2.1
 *
 * A BoredSkull theme styled as a technical drawing: a drafting grid, crop
 * marks, a lettered ruler, a live X/Y readout and a crosshair that follows
 * the cursor. Built on the Lattice engine: page transitions, a live Display
 * panel saved to the member's account, topic peek and a reading progress bar.
 * Three accent colours (theme variants), each in light and dark.
 *
 * @package Raytrace
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */

/*	This template is, perhaps, the most important template in the theme. It
	contains the main template layer that displays the header and footer of
	the forum, namely with main_above and main_below. It also contains the
	menu sub template, which appropriately displays the menu; the init sub
	template, which is there to set the theme up; (init can be missing.) and
	the linktree sub template, which sorts out the link tree.

	The init sub template should load any data and set any hardcoded options.

	The main_above sub template is what is shown above the main content, and
	should contain anything that should be shown up there.

	The main_below sub template, conversely, is shown after the main content.
	It should probably contain the copyright statement and some other things.

	The linktree sub template should display the link tree, using the data
	in the $context['linktree'] variable.

	The menu sub template should display all the relevant buttons the user
	wants and or needs.

	For more information on the templating system, please see the site at:
	https://www.simplemachines.org/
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
	$settings['require_theme_strings'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = true;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// Raytrace ships only its own thumbnails, so SMF's templates keep the default icon set.
	if (!empty($settings['default_images_url']))
		$settings['images_url'] = $settings['default_images_url'];

	// The accent colours. Each one is css/index_{variant}.css.
	$settings['theme_variants'] = array('cyan', 'signal', 'phosphor');

	// The browser bar colour for each accent.
	$settings['rt_theme_colours'] = array('cyan' => '#0a7ea4', 'signal' => '#d4521a', 'phosphor' => '#2a8a4c');

	// Raytrace loads right after index.css, so mods (3000) can still style their own parts.
	// SMF loads the accent (index_{variant}.css) at 300. The phone rules load after SMF's responsive.css (9000).
	loadCSSFile('raytrace.css', array('minimize' => true, 'order_pos' => 2), 'smf_raytrace');
	loadCSSFile('raytrace_responsive.css', array('minimize' => true, 'order_pos' => 9001), 'smf_raytrace_responsive');

	// Not deferred: it sets the colour mode before the page paints and catches page transitions.
	loadJavaScriptFile('raytrace.js', array('minimize' => true, 'defer' => false), 'smf_raytrace');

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

	// Allow css/js files to be disabled for this specific theme.
	// Add the identifier as an array key. IE array('smf_script'); Some external files might not add identifiers, on those cases SMF uses its filename as reference.
	if (!isset($settings['disable_files']))
		$settings['disable_files'] = array();
}

/**
 * A number padded to a fixed width, like a drawing's sheet and item numbers: 07.
 *
 * @param int $number
 * @param int $width
 * @return string
 */
function raytrace_item($number, $width = 3)
{
	return str_pad((string) (int) $number, $width, '0', STR_PAD_LEFT);
}

/**
 * The length class (rt_w0 to rt_w10) of a dimension line, relative to the largest value beside it.
 * Lengths are classes rather than inline styles, so the theme adds no inline CSS.
 *
 * @param int $value
 * @param int $max
 * @return string
 */
function raytrace_scale($value, $max)
{
	if ($max <= 0 || $value <= 0)
		return 'rt_w0';

	return 'rt_w' . max(1, min(10, (int) round(10 * $value / $max)));
}

/**
 * Date and time as a drawing's revision stamp (2026-11-29 20:41), in the visitor's time zone.
 *
 * @param int $timestamp
 * @return string
 */
function raytrace_stamp($timestamp)
{
	global $user_info;

	$timestamp = (int) $timestamp;
	if ($timestamp <= 0)
		return '';

	try
	{
		$tz = new DateTimeZone(!empty($user_info['timezone']) ? $user_info['timezone'] : date_default_timezone_get());
	}
	catch (Exception $e)
	{
		$tz = new DateTimeZone('UTC');
	}

	$date = new DateTime('@' . $timestamp);
	$date->setTimezone($tz);

	return $date->format('Y-m-d H:i');
}

/**
 * Returns one of the Raytrace display options for the current visitor.
 * Members' own choices come first, then the defaults set in Admin > Member Options.
 *
 * @param string $key mode, density, layout, motion, fonts or peek
 * @return string One of the allowed values; the first one if nothing valid is set
 */
function raytrace_option($key)
{
	global $options;

	$allowed = raytrace_option_values();

	if (!isset($allowed[$key]))
		return '';

	$value = isset($options['rt_' . $key]) ? (string) $options['rt_' . $key] : '';

	return in_array($value, $allowed[$key], true) ? $value : $allowed[$key][0];
}

/**
 * The allowed values of every Raytrace display option. The first value is the default.
 *
 * @return array
 */
function raytrace_option_values()
{
	return array(
		'mode' => array('auto', 'light', 'dark'),
		'density' => array('comfy', 'compact'),
		'layout' => array('bento', 'list'),
		'motion' => array('full', 'reduced'),
		'fonts' => array('theme', 'system'),
		'peek' => array('on', 'off'),
	);
}

/**
 * The main sub template above the content.
 */
function template_html_above()
{
	global $context, $scripturl, $txt, $modSettings;

	// Show right to left, the language code, and the character set for ease of translating.
	global $settings, $options;

	$rt_attrs = '';
	foreach (array_keys(raytrace_option_values()) as $rt_key)
		$rt_attrs .= ' data-rt-' . $rt_key . '="' . raytrace_option($rt_key) . '"';

	echo '<!DOCTYPE html>
<html class="raytrace"', $rt_attrs, ' data-rt-guest="', $context['user']['is_guest'] ? '1' : '0', '" data-rt-theme="', (int) $settings['theme_id'], '"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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
	<meta name="viewport" content="width=device-width, initial-scale=1">';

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
	$rt_variant = !empty($context['theme_variant']) ? substr($context['theme_variant'], 1) : 'cyan';
	echo '
	<meta name="theme-color" content="', isset($settings['rt_theme_colours'][$rt_variant]) ? $settings['rt_theme_colours'][$rt_variant] : $settings['rt_theme_colours']['cyan'], '">';

	// Raytrace's own fonts, preloaded so the first paint already uses them.
	if (raytrace_option('fonts') === 'theme')
		echo '
	<link rel="preload" href="', $settings['theme_url'], '/fonts/InterTight-Variable.woff2" as="font" type="font/woff2" crossorigin>
	<link rel="preload" href="', $settings['theme_url'], '/fonts/JetBrainsMono-Variable.woff2" as="font" type="font/woff2" crossorigin>';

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
<div id="footerfix">';
}

/**
 * The upper part of the main template layer. This is the stuff that shows above the main forum content.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings, $maintenance;

	echo '
	<a class="rt_skip" href="#main_content_section">', $txt['rt_skip'], '</a>';

	// The reading progress bar on topic pages (drawn by CSS as the page scrolls).
	if (!empty($context['current_topic']))
		echo '
	<div id="rt_progress" aria-hidden="true"></div>';

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// The command bar: forum name, main menu, search and the member's menus. It stays at the top.
	echo '
	<header id="top_section" class="rt_bar">
		<div class="inner_wrap">
			<h1 class="forumtitle">
				<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? '<span class="rt_mark" aria-hidden="true"></span><span class="rt_name">' . $context['forum_name_html_safe'] . '</span>' : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
			</h1>
			<nav id="main_menu" aria-label="', $txt['mobile_user_menu'], '">
				<div id="mobile_user_menu" class="popup_container">
					<div class="popup_window description">
						<div class="popup_heading">', $txt['mobile_user_menu'], '
							<a href="javascript:void(0);" class="main_icons hide_popup"></a>
						</div>
						', template_menu(), '
					</div>
				</div>
			</nav>
			<div class="rt_tools">';

	if ($context['allow_search'])
	{
		echo '
				<form id="search_form" class="rt_search" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '">
					<span class="main_icons search" aria-hidden="true"></span>
					<input type="search" name="search" value="" placeholder="', $txt['rt_search_placeholder'], '" aria-label="', $txt['search'], '">';

		// Using the quick search dropdown?
		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
					<select name="search_selection" aria-label="', $txt['search'], '">
						<option value="all"', ($selected == 'all' ? ' selected' : ''), '>', $txt['search_entireforum'], ' </option>';

		// Can't limit it to a specific topic if we are not in one
		if (!empty($context['current_topic']))
			echo '
						<option value="topic"', ($selected == 'current_topic' ? ' selected' : ''), '>', $txt['search_thistopic'], '</option>';

		// Can't limit it to a specific board if we are not in one
		if (!empty($context['current_board']))
			echo '
						<option value="board"', ($selected == 'current_board' ? ' selected' : ''), '>', $txt['search_thisboard'], '</option>';

		// Can't search for members if we can't see the memberlist
		if (!empty($context['allow_memberlist']))
			echo '
						<option value="members"', ($selected == 'members' ? ' selected' : ''), '>', $txt['search_members'], ' </option>';

		echo '
					</select>';

		// Search within current topic?
		if (!empty($context['current_topic']))
			echo '
					<input type="hidden" name="sd_topic" value="', $context['current_topic'], '">';

		// If we're on a certain board, limit it to this board ;).
		elseif (!empty($context['current_board']))
			echo '
					<input type="hidden" name="sd_brd" value="', $context['current_board'], '">';

		echo '
					<input type="submit" name="search2" value="', $txt['search'], '" class="button">
					<input type="hidden" name="advanced" value="0">
				</form>';
	}

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
				<form id="languages_form" method="get">
					<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['rt_language'], '">';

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

	// If the user is logged in, display some things that might be useful.
	if ($context['user']['is_logged'])
	{
		echo '
				<ul id="top_info">';

		// Firstly, PMs if we're doing them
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

		// Secondly, alerts
		echo '
					<li>
						<a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '"', !empty($context['self_alerts']) ? ' class="active"' : '', ' id="alerts_menu_top" title="', $txt['alerts'], '">
							<span class="main_icons alerts"></span>
							<span class="textmenu">', $txt['alerts'], '</span>', !empty($context['user']['alerts']) ? '
							<span class="amt">' . $context['user']['alerts'] . '</span>' : '', '
						</a>
						<div id="alerts_menu" class="top_menu scrollable"></div>
					</li>';

		// Thirdly, the user's menu
		echo '
					<li>
						<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']))
			echo $context['user']['avatar']['image'];

		echo '<span class="textmenu">', $context['user']['name'], '</span></a>
						<div id="profile_menu" class="top_menu"></div>
					</li>';

		// A logout link for people without JavaScript (raytrace.js hides it).
		if (empty($settings['login_main_menu']))
			echo '
					<li id="nojs_logout" class="rt_nojs">
						<a href="', $scripturl, '?action=logout;', $context['session_var'], '=', $context['session_id'], '">', $txt['logout'], '</a>
					</li>';

		echo '
				</ul>';
	}
	// Otherwise they're a guest. Ask them to either register or login.
	elseif (empty($maintenance))
	{
		if (empty($settings['login_main_menu']))
		{
			echo '
				<ul id="top_info" class="rt_guest">
					<li class="button_login">
						<a href="', $scripturl, '?action=login" class="', $context['current_action'] == 'login' ? 'active' : 'open','" onclick="return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');">
							<span class="main_icons login"></span>
							<span class="textmenu">', $txt['login'], '</span>
						</a>
					</li>';

			if ($context['can_register'])
				echo '
					<li class="button_signup">
						<a href="', $scripturl, '?action=signup" class="', $context['current_action'] == 'signup' ? 'active' : 'open','">
							<span class="main_icons regcenter"></span>
							<span class="textmenu">', $txt['register'], '</span>
						</a>
					</li>';

			echo '
				</ul>';
		}
	}
	else
		// In maintenance mode, only login is allowed and don't show OverlayDiv
		echo '
				<ul id="top_info" class="rt_guest">
					<li class="welcome">', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</li>
				</ul>';

	// The Display button opens the live display panel.
	$rt_panel = $context['user']['is_logged'] || empty($settings['rt_hide_guest_panel']);

	if ($rt_panel)
		echo '
				<button type="button" class="rt_display_btn" popovertarget="rt_display" title="', $txt['rt_display_title'], '">
					<span class="rt_icon rt_icon_display" aria-hidden="true"></span>
					<span class="textmenu">', $txt['rt_display'], '</span>
				</button>';

	echo '
				<a class="mobile_user_menu" href="javascript:void(0);">
					<span class="menu_icon"></span>
					<span class="text_menu">', $txt['mobile_user_menu'], '</span>
				</a>
				<p class="rt_coords" aria-hidden="true"><span>X</span><output id="rt_x">0000</output><span>Y</span><output id="rt_y">0000</output></p>
			</div><!-- .rt_tools -->
		</div><!-- .inner_wrap -->
	</header><!-- #top_section -->
	<div class="rt_ruler" aria-hidden="true">';

	// Grid references along the top of the sheet, A to L, like a technical drawing's border.
	for ($i = 0; $i < 12; $i++)
		echo '<span>', chr(65 + $i), '</span>';

	echo '</div>';

	if ($rt_panel)
		template_raytrace_display_panel();

	// The welcome banner: only on the board index.
	$rt_hero = empty($context['current_action']) && empty($context['current_board']) && empty($context['current_topic']) && empty($settings['rt_hide_hero']);

	echo '
	<div id="header"', $rt_hero ? ' class="rt_hero"' : '', '>';

	if ($rt_hero)
	{
		echo '
		<div class="rt_hero_inner">
			<p class="rt_hero_title">', $context['forum_name_html_safe'], '</p>', !empty($settings['site_slogan']) ? '
			<div id="siteslogan">' . $settings['site_slogan'] . '</div>' : '';

		if ($context['user']['is_guest'] && empty($maintenance))
			echo '
			<p class="rt_hero_welcome">', sprintf($txt['welcome_to_forum'], $context['forum_name_html_safe']), '</p>';

		echo '
		</div>';
	}

	echo '
	</div><!-- #header -->
	<div id="wrapper">
		<div id="upper_section">
			<div id="inner_section">
				<div id="inner_wrap"', !$context['user']['is_logged'] ? ' class="hide_720"' : '', '>
					<div class="user">
						<time datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time>';

	if ($context['user']['is_logged'])
		echo '
						<ul class="unread_links">
							<li>
								<a href="', $scripturl, '?action=unread" title="', $txt['unread_since_visit'], '">', $txt['view_unread_category'], '</a>
							</li>
							<li>
								<a href="', $scripturl, '?action=unreadreplies" title="', $txt['show_unread_replies'], '">', $txt['unread_replies'], '</a>
							</li>
						</ul>';

	echo '
					</div>';

	// Show a random news item? (or you could pick one from news_lines...)
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
					<div class="news">
						<h2>', $txt['news'], ': </h2>
						<p>', $context['random_news_line'], '</p>
					</div>';

	echo '
				</div>';

	theme_linktree();

	echo '
			</div><!-- #inner_section -->
		</div><!-- #upper_section -->';

	// The main content should go here.
	echo '
		<div id="content_section">
			<div id="main_content_section">';
}

/**
 * The Display panel: a popover with the visitor's display options. raytrace.js applies and saves them.
 */
function template_raytrace_display_panel()
{
	global $context, $txt, $scripturl;

	$groups = array(
		'mode' => array('auto' => 'rt_mode_auto', 'light' => 'rt_mode_light', 'dark' => 'rt_mode_dark'),
		'density' => array('comfy' => 'rt_density_comfy', 'compact' => 'rt_density_compact'),
		'layout' => array('bento' => 'rt_layout_bento', 'list' => 'rt_layout_list'),
		'motion' => array('full' => 'rt_motion_full', 'reduced' => 'rt_motion_reduced'),
		'fonts' => array('theme' => 'rt_fonts_theme', 'system' => 'rt_fonts_system'),
		'peek' => array('on' => 'rt_peek_on', 'off' => 'rt_peek_off'),
	);

	echo '
	<div id="rt_display" class="rt_panel" popover>
		<div class="rt_panel_head">
			<strong class="rt_panel_title">', $txt['rt_display_title'], '</strong>
			<button type="button" class="rt_panel_close" popovertarget="rt_display" popovertargetaction="hide" title="', $txt['rt_close'], '"><span class="rt_icon rt_icon_close" aria-hidden="true"></span></button>
		</div>
		<form class="rt_panel_form" action="#" method="get">';

	foreach ($groups as $key => $values)
	{
		$current = raytrace_option($key);

		echo '
			<fieldset class="rt_seg rt_seg_', count($values), '" data-rt-option="', $key, '">
				<legend>', $txt['rt_' . $key], '</legend>
				<div class="rt_seg_track">';

		foreach ($values as $value => $label)
			echo '
					<label><input type="radio" name="rt_', $key, '" value="', $value, '"', $current === $value ? ' checked' : '', '><span>', $txt[$label], '</span></label>';

		echo '
				</div>
			</fieldset>';
	}

	echo '
		</form>
		<p class="rt_panel_note">', $context['user']['is_logged'] ? $txt['rt_display_member'] : $txt['rt_display_guest'], '</p>', $context['user']['is_logged'] ? '
		<a class="rt_panel_more" href="' . $scripturl . '?action=profile;area=theme">' . $txt['rt_display_more'] . '</a>' : '', '
	</div>';
}

/**
 * The stuff shown immediately below the main content, including the footer
 */
function template_body_below()
{
	global $context, $txt, $scripturl, $modSettings;

	echo '
			</div><!-- #main_content_section -->
		</div><!-- #content_section -->
	</div><!-- #wrapper -->
</div><!-- #footerfix -->';

	// Show the footer with copyright, terms and help links.
	echo '
	<footer id="footer">
		<div class="inner_wrap">
			<ul>
				<li class="floatright rt_footer_links"><a href="', $scripturl, '?action=help">', $txt['help'], '</a>', (!empty($modSettings['requireAgreement'])) ? '<a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', '<a href="#top_section" class="rt_go_up">', $txt['go_up'], '</a></li>
				<li class="copyright">', theme_copyright(), '</li>
				<li class="rt_credit">', sprintf($txt['rt_theme_by'], '<a href="https://boredskull.net" target="_blank" rel="noopener">BoredSkull</a>'), '</li>
			</ul>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
			<p>', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</footer><!-- #footer -->';

	// The topic peek sheet on topic lists, filled in by raytrace.js. All of its text is here, so the script holds none.
	// It is always there, so turning peek on in the Display panel works without a reload.
	if (!empty($context['current_board']) && empty($context['current_topic']) && empty($context['current_action']))
		echo '
	<dialog id="rt_peek" class="rt_peek" aria-labelledby="rt_peek_subject" data-rt-label="', $txt['rt_peek_btn'], '" data-rt-title="', $txt['rt_peek_btn_title'], '">
		<div class="rt_peek_head">
			<p id="rt_peek_subject" class="rt_peek_subject"></p>
			<button type="button" class="rt_peek_close" title="', $txt['rt_close'], '"><span class="rt_icon rt_icon_close" aria-hidden="true"></span></button>
		</div>
		<div class="rt_peek_author" hidden></div>
		<p class="rt_peek_loading">', $txt['rt_peek_loading'], '</p>
		<p class="rt_peek_error" hidden>', $txt['rt_peek_error'], '</p>
		<div class="rt_peek_body inner" hidden></div>
		<div class="rt_peek_foot">
			<a class="button rt_peek_open" href="#">', $txt['rt_peek_open'], '</a>
			<a class="button rt_peek_latest" href="#" hidden>', $txt['rt_peek_latest'], '</a>
		</div>
	</dialog>';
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
	global $context, $shown_linktree, $scripturl, $txt;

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
		// Better here. Always points to the next level when the linktree breaks to a second line.
		// Picked a better looking HTML entity, and added support for RTL plus a span for styling.
		if ($link_num != 0)
			echo '
							<span class="dividers">', $context['right_to_left'] ? ' &#9668; ' : ' &#9658; ', '</span>';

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
 * Show the menu up top. Something like [home] [help] [profile] [logout]...
 */
function template_menu()
{
	global $context;

	echo '
					<ul class="dropmenu menu_nav">';

	// Note: Menu markup has been cleaned up to remove unnecessary spans and classes.
	foreach ($context['menu_buttons'] as $act => $button)
	{
		echo '
						<li class="button_', $act, '', !empty($button['sub_buttons']) ? ' subsections"' : '"', '>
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