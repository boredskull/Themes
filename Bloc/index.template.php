<?php
/**
 * Bloc for SMF 2.1
 *
 * A BoredSkull theme inspired by the work of Bloc, the classic SMF theme
 * designer and creator of TinyPortal: glossy gel "pods", a graphite pill
 * menu, a TinyPortal-style sidebar of blocks, a boxed linktree and an
 * optional topbar. Six colours named after his classic themes (theme
 * variants), each with a light and a dark mode. An original design built in
 * CSS - no graphics or code from his themes are used.
 *
 * @package Bloc
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 *
 * Based on index.template.php from the SMF 2.1 default theme:
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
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

	// The colours, named after Bloc's classic themes. Each one is css/index_{variant}.css.
	// (Keep this on one line: SMF reads it straight out of this file for the theme picker.)
	$settings['theme_variants'] = array('neptune', 'helios', 'juno', 'apollo', 'themis', 'mercury');

	// Set the following variable to true if this theme requires the optional theme strings file to be loaded.
	$settings['require_theme_strings'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = false;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = false;

	// Login and register live in the header pod, not the main menu.
	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// This theme ships no icon images of its own: use the default theme's.
	// (Our own images folder only holds the theme picker thumbnails.) Leave actual_images_url
	// alone: the Theme Settings page saves that one back to the database.
	if (!empty($settings['default_images_url']))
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

	// Layout and both colour modes sit straight after the default index.css (order 1);
	// SMF loads the colour (index_{variant}.css) at 300, mods come later (3000).
	loadCSSFile('bloc.css', array('minimize' => true, 'order_pos' => 2), 'smf_bloc');

	// Small-screen tweaks go after the default responsive.css (9000).
	loadCSSFile('bloc_responsive.css', array('minimize' => true, 'order_pos' => 9100), 'smf_bloc_responsive');

	// The light/dark switch. Loaded in the head (not deferred) so the saved mode
	// is applied before the page paints.
	loadJavaScriptFile('bloc.js', array('minimize' => true, 'defer' => false), 'smf_bloc');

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

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($settings['bloc_default_mode']) && in_array($settings['bloc_default_mode'], array('light', 'dark')) ? ' data-mode="' . $settings['bloc_default_mode'] . '"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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
	// (Bloc uses the main tone of the current colour.)
	$bloc_colours = array('helios' => '#e8a317', 'neptune' => '#1e88c7', 'juno' => '#d94f8a', 'apollo' => '#3fa34d', 'themis' => '#7e57c2', 'mercury' => '#a7b2bd');
	$bloc_colour = ltrim(isset($context['theme_variant']) ? $context['theme_variant'] : '', '_');
	echo '
	<meta name="theme-color" content="', isset($bloc_colours[$bloc_colour]) ? $bloc_colours[$bloc_colour] : $bloc_colours['neptune'], '">';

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
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', (bloc_show_sidebar() ? ' bloc_has_sidebar' : '') . (!empty($settings['bloc_sidebar_left']) ? ' bloc_sidebar_left' : ''), '">
<div id="footerfix">';
}

/**
 * Whether the sidebar of blocks shows on this page.
 * "forum" (the default): board index, boards and topics. "all": everywhere. "none": never.
 *
 * @return bool
 */
function bloc_show_sidebar()
{
	global $context, $settings;

	$where = !empty($settings['bloc_sidebar']) ? $settings['bloc_sidebar'] : 'forum';

	if ($where == 'none')
		return false;

	if ($where == 'all')
		return true;

	return empty($context['current_action']);
}

/**
 * The upper part of the main template layer: topbar, header pod, gel menu, linktree.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt;

	echo '
	<div id="bloc_page">';

	// The optional topbar (admin-supplied HTML, as in Bloc's classic themes).
	if (!empty($settings['bloc_topbar']))
		echo '
		<div class="bloc_topbar">', $settings['bloc_topbar'], '</div>';

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// The header pod: gel logo + forum name, member chips and the mode switch.
	echo '
		<header id="header" class="bloc_pod">
			<h1 class="forumtitle bloc_brand">
				<a id="top" href="', $scripturl, '">';

	if (empty($context['header_logo_url_html_safe']))
		echo '
					<span class="bloc_logo" aria-hidden="true">', bloc_initial($context['forum_name_html_safe']), '</span>
					<span class="bloc_titles">
						<span class="bloc_name">', $context['forum_name_html_safe'], '</span>', empty($settings['site_slogan']) ? '' : '
						<span id="siteslogan">' . $settings['site_slogan'] . '</span>', '
					</span>';
	else
		echo '
					<img class="bloc_logo_img" src="', $context['header_logo_url_html_safe'], '" alt="', $context['forum_name_html_safe'], '">';

	echo '
				</a>
			</h1>
			<div class="bloc_user">';

	template_bloc_useractions();

	echo '
				<button type="button" class="bloc_mode" role="switch" aria-checked="', !empty($settings['bloc_default_mode']) && $settings['bloc_default_mode'] == 'dark' ? 'true' : 'false', '" aria-label="', $txt['bloc_mode_toggle'], '" title="', $txt['bloc_mode_toggle'], '">
					<span class="bloc_mode_track" aria-hidden="true"><span class="bloc_mode_knob"></span></span>
				</button>
			</div>
		</header><!-- #header -->';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// Load mobile menu here
	// The gel menu strip with the search pill.
	echo '
		<div id="bloc_nav">
			<a class="mobile_user_menu">
				<span class="menu_icon"></span>
				<span class="text_menu">', $txt['mobile_user_menu'], '</span>
			</a>
			<nav id="main_menu" aria-labelledby="bloc_nav_title">
				<h2 id="bloc_nav_title" class="bloc_hidden">', $txt['bloc_main_nav'], '</h2>
				<div id="mobile_user_menu" class="popup_container">
					<div class="popup_window description">
						<div class="popup_heading">', $txt['mobile_user_menu'], '
							<a href="javascript:void(0);" class="main_icons hide_popup"></a>
						</div>
						', template_menu(), '
					</div>
				</div>
			</nav>';

	template_bloc_search();

	echo '
		</div><!-- #bloc_nav -->';

	// Show a random news item? (or you could pick one from news_lines...)
	// Without the sidebar, the news line gets its own strip.
	if (!bloc_show_sidebar() && !empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
		<div class="bloc_newsstrip bloc_pod">
			<h2>', $txt['news'], '</h2>
			<p>', $context['random_news_line'], '</p>
		</div>';

	// Content and (optionally) the sidebar of blocks.
	echo '
		<div id="bloc_body">
			<div id="wrapper">
				<div id="upper_section">';

	theme_linktree();

	// The main content should go here.
	echo '
				</div><!-- #upper_section -->
				<div id="content_section">
					<div id="main_content_section">';
}

/**
 * Profile / PM / alerts chips (or login / sign up) in the header pod.
 */
function template_bloc_useractions()
{
	global $context, $settings, $scripturl, $txt, $maintenance;

	// If the user is logged in, display some things that might be useful.
	if ($context['user']['is_logged'])
	{
		// Firstly, the user's menu
		echo '
				<ul id="top_info">
					<li>
						<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']['href']) && basename($context['user']['avatar']['href']) != 'default.png')
			echo '<img class="bloc_avatar_sm" src="', $context['user']['avatar']['href'], '" alt="">';
		else
			echo '<span class="bloc_avatar_sm bloc_initial" aria-hidden="true">', bloc_initial($context['user']['name']), '</span>';

		echo '
							<span class="textmenu">', $context['user']['name'], '</span>
						</a>
						<div id="profile_menu" class="top_menu"></div>
					</li>';

		// Secondly, PMs if we're doing them
		if ($context['allow_pm'])
			echo '
					<li>
						<a href="', $scripturl, '?action=pm"', !empty($context['self_pm']) ? ' class="active"' : '', ' id="pm_menu_top">
							<span class="main_icons inbox"></span>
							<span class="textmenu">', $txt['pm_short'], '</span>', !empty($context['user']['unread_messages']) ? '
							<span class="amt">' . $context['user']['unread_messages'] . '</span>' : '', '
						</a>
						<div id="pm_menu" class="top_menu scrollable"></div>
					</li>';

		// Thirdly, alerts
		echo '
					<li>
						<a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '"', !empty($context['self_alerts']) ? ' class="active"' : '', ' id="alerts_menu_top">
							<span class="main_icons alerts"></span>
							<span class="textmenu">', $txt['alerts'], '</span>', !empty($context['user']['alerts']) ? '
							<span class="amt">' . $context['user']['alerts'] . '</span>' : '', '
						</a>
						<div id="alerts_menu" class="top_menu scrollable"></div>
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
				<ul id="top_info" class="bloc_guestbuttons">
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
}

/**
 * First letter of a (possibly HTML-escaped) name, for the CSS logo and avatar badges.
 *
 * @param string $name The name
 * @return string An escaped single character
 */
function bloc_initial($name)
{
	$name = trim(html_entity_decode($name, ENT_QUOTES, 'UTF-8'));

	if ($name === '')
		return '';

	$first = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);

	return htmlspecialchars($first, ENT_QUOTES, 'UTF-8');
}

/**
 * The search pill on the right of the menu strip (and the language picker).
 */
function template_bloc_search()
{
	global $context, $scripturl, $txt, $modSettings;

	if ($context['allow_search'])
	{
		echo '
			<form id="search_form" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
				<input type="search" name="search" value="" placeholder="', $txt['bloc_search_placeholder'], '" aria-label="', $txt['search'], '">';

		// Using the quick search dropdown?
		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
				<select name="search_selection" aria-label="', $txt['bloc_search_where'], '">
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
				<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['bloc_language'], '">';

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
 * The sidebar of blocks: account, news, forum stats and an optional custom block.
 */
function template_bloc_sidebar()
{
	global $context, $settings, $scripturl, $txt, $maintenance;

	echo '
			<aside id="bloc_sidebar" aria-label="', $txt['bloc_sidebar_label'], '">';

	// Account block
	echo '
				<section class="bloc_block bloc_block_account">
					<h2 class="bloc_block_title">', $context['user']['is_logged'] ? $context['user']['name'] : $txt['bloc_block_guest'], '</h2>
					<div class="bloc_block_body">';

	if ($context['user']['is_logged'])
	{
		echo '
						<a class="bloc_avatar" href="', $scripturl, '?action=profile">';

		if (!empty($context['user']['avatar']['href']) && basename($context['user']['avatar']['href']) != 'default.png')
			echo '<img src="', $context['user']['avatar']['href'], '" alt="">';
		else
			echo '<span class="bloc_initial" aria-hidden="true">', bloc_initial($context['user']['name']), '</span>';

		echo '</a>
						<ul class="bloc_list">
							<li><a href="', $scripturl, '?action=unread" title="', $txt['unread_since_visit'], '">', $txt['view_unread_category'], '</a></li>
							<li><a href="', $scripturl, '?action=unreadreplies" title="', $txt['show_unread_replies'], '">', $txt['unread_replies'], '</a></li>
						</ul>';
	}
	elseif (empty($maintenance))
		echo '
						<p>', sprintf($txt['welcome_to_forum'], $context['forum_name_html_safe']), '</p>';

	echo '
						<time datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time>
					</div>
				</section>';

	// News block
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
				<section class="bloc_block bloc_block_news">
					<h2 class="bloc_block_title">', $txt['news'], '</h2>
					<div class="bloc_block_body">
						<p>', $context['random_news_line'], '</p>
					</div>
				</section>';

	// Stats block
	if (!empty($context['common_stats']))
	{
		echo '
				<section class="bloc_block bloc_block_stats">
					<h2 class="bloc_block_title">', $txt['forum_stats'], '</h2>
					<div class="bloc_block_body">
						<dl class="bloc_stats">
							<dt>', $txt['posts'], '</dt><dd>', $context['common_stats']['total_posts'], '</dd>
							<dt>', $txt['topics'], '</dt><dd>', $context['common_stats']['total_topics'], '</dd>
							<dt>', $txt['members'], '</dt><dd>', $context['common_stats']['total_members'], '</dd>
						</dl>';

		if (!empty($context['common_stats']['latest_member']['id']))
			echo '
						<p class="bloc_latest">', $txt['latest_member'], ': <strong>', $context['common_stats']['latest_member']['link'], '</strong></p>';

		echo '
					</div>
				</section>';
	}

	// The admin's own block (HTML from Theme Settings).
	if (!empty($settings['bloc_block_html']))
		echo '
				<section class="bloc_block bloc_block_custom">
					<h2 class="bloc_block_title">', !empty($settings['bloc_block_title']) ? $settings['bloc_block_title'] : $txt['bloc_block_custom'], '</h2>
					<div class="bloc_block_body">', $settings['bloc_block_html'], '</div>
				</section>';

	echo '
			</aside><!-- #bloc_sidebar -->';
}

/**
 * The stuff shown immediately below the main content: sidebar and footer pod.
 */
function template_body_below()
{
	global $context, $txt, $scripturl, $modSettings;

	echo '
					</div><!-- #main_content_section -->
				</div><!-- #content_section -->
			</div><!-- #wrapper -->';

	if (bloc_show_sidebar())
		template_bloc_sidebar();

	echo '
		</div><!-- #bloc_body -->';

	// Show the footer with copyright, terms and help links.
	// There is now a global "Go to top" link at the right.
	echo '
		<footer id="footer">
			<div class="inner_wrap">
				<ul>
					<li class="copyright">', theme_copyright(), '</li>
					<li class="bloc_footlinks">
						<a href="', $scripturl, '?action=help">', $txt['help'], '</a>', (!empty($modSettings['requireAgreement'])) ? '
						<a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', '
						<a href="#top" class="bloc_goup">', $txt['go_up'], '</a>
					</li>
				</ul>
				<p class="bloc_credit">', $txt['bloc_credit'], '</p>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
				<p class="bloc_loadtime">', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
			</div>
		</footer><!-- #footer -->
	</div><!-- #bloc_page -->
</div><!-- #footerfix -->';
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

		// The divider is drawn by CSS as a chevron; the entity stays for screen readers / no-CSS.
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
	global $context, $settings, $txt;

	$menu_buttons = $context['menu_buttons'];

	// The optional Home tab (a theme setting): a link to the main website goes first, and the forum's own Home tab becomes "Forum".
	if (!empty($settings['bloc_home_url']) && isset($menu_buttons['home']))
	{
		$site_tab = array(
			'title' => $txt['bloc_site_home'],
			'href' => htmlspecialchars($settings['bloc_home_url'], ENT_QUOTES, 'UTF-8', false),
			'icon' => $menu_buttons['home']['icon'],
			'active_button' => false,
		);
		$menu_buttons['home']['title'] = $txt['bloc_forum'];
		$menu_buttons = array('bloc_site' => $site_tab) + $menu_buttons;
	}

	echo '
					<ul class="dropmenu menu_nav">';

	// Note: Menu markup has been cleaned up to remove unnecessary spans and classes.
	foreach ($menu_buttons as $act => $button)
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
				<a class="button button_strip_' . $key . (!empty($value['active']) ? ' active' : '') . (isset($value['class']) ? ' ' . $value['class'] : '') . '" ' . (!empty($value['url']) ? 'href="' . $value['url'] . '"' : '') . ' ' . (isset($value['custom']) ? ' ' . $value['custom'] : '') . '>' . (!empty($value['icon']) ? '<span class="main_icons ' . $value['icon'] . '"></span>' : '') . '' . $txt[$value['text']] . '</a>';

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