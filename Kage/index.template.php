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
 *
 * Kage, an SMF 2.1 theme by BoredSkull (https://boredskull.net).
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 * Kage's own changes: ISC licence, see LICENSE.txt.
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

	// SMF's own icons are used from the default theme, so they are not shipped, or downloaded, twice.
	$settings['images_url'] = $settings['default_images_url'];

	// The shadows on the paper screen come from SMF's own list of who is viewing a board or topic.
	// The admin's choice about printing that list as text is kept, and still followed.
	// SMF runs this twice on the Theme Settings page, so only the first look counts.
	if (!isset($settings['kg_print_viewing']))
		$settings['kg_print_viewing'] = !empty($settings['display_who_viewing']) ? $settings['display_who_viewing'] : 0;
	if (empty($settings['kg_hide_company']))
		$settings['display_who_viewing'] = max(1, $settings['kg_print_viewing']);

	// Set the following variable to true if this theme requires the optional theme strings file to be loaded.
	$settings['require_theme_strings'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = false;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = false;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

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
 * The main sub template above the content.
 */
function template_html_above()
{
	global $context, $scripturl, $txt, $modSettings;

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html class="kg_', kg_choice('season') == 'auto' ? 'spring' : kg_choice('season'), kg_choice('light') == 'dark' ? ' kg_dark' : '', '" data-season="', kg_choice('season'), '" data-light="', kg_choice('light'), '"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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

	// Kage's own stylesheet loads after responsive.css, so it can shape the small-screen layout too.
	loadCSSFile('kage.css', array('minimize' => true, 'order_pos' => 9500), 'kage_css');

	// The season and the light are chosen before the page is painted, so nothing flashes.
	loadJavaScriptFile('kage_season.js', array('minimize' => false), 'kage_season');
	loadJavaScriptFile('kage.js', array('defer' => true, 'minimize' => true), 'kage_js');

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
	echo '
	<meta name="theme-color" content="#2f241e">';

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
<body id="', $context['browser_body_id'], '" class="kage action_', !empty($context['current_action']) ? $context['current_action'] : (!empty($context['current_board']) ?
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', '">
<div id="footerfix">';
}

/**
 * The upper part of the main template layer. This is the stuff that shows above the main forum content.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings, $maintenance;

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	echo '
	<a class="kg_skip" href="#main_content_section">', $txt['kage_skip'], '</a>
	<div id="top_section">
		<div class="inner_wrap">';

	// If the user is logged in, display some things that might be useful.
	if ($context['user']['is_logged'])
	{
		// Firstly, the user's menu
		echo '
			<ul class="floatleft" id="top_info">
				<li>
					<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']))
			echo $context['user']['avatar']['image'];

		echo '<span class="textmenu">', $context['user']['name'], '</span></a>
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
		// Some people like to do things the old-fashioned way.
		if (!empty($settings['login_main_menu']))
		{
			echo '
			<ul class="floatleft">
				<li class="welcome">', sprintf($txt[$context['can_register'] ? 'welcome_guest_register' : 'welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');', $scripturl . '?action=signup'), '</li>
			</ul>';
		}
		else
		{
			echo '
			<ul class="floatleft" id="top_info">
				<li class="welcome">
					', sprintf($txt['welcome_to_forum'], $context['forum_name_html_safe']), '
				</li>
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
			<ul class="floatleft welcome">
				<li>', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</li>
			</ul>';

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
			<form id="languages_form" method="get" class="floatright">
				<select id="language_select" name="language" onchange="this.form.submit()">';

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

	if ($context['allow_search'])
	{
		echo '
			<form id="search_form" class="floatright" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '">
				<input type="search" name="search" value="">&nbsp;';

		// Using the quick search dropdown?
		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
				<select name="search_selection">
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

	// The season in the garden, and the light in the house.
	template_kg_seasons();

	echo '
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->';

	// The front of the house: a plain wall with the forum's name, and the screens drawn back from the garden.
	$kg_home = empty($context['current_action']) && empty($context['current_board']) && empty($context['current_topic']);
	echo '
	<div class="kg_front ', $kg_home ? 'kg_front_full' : 'kg_front_low', '">
	<div id="header" class="kg_house">
		<div class="kg_garden" aria-hidden="true">
			<span class="kg_moon"></span>
			<span class="kg_hills"></span>
			<span class="kg_ground"></span>
			<span class="kg_pond"><span class="kg_koi kg_koi_1"></span><span class="kg_koi kg_koi_2"></span></span>
			<span class="kg_bridge"></span>
			<span class="kg_bamboo"></span>
			<span class="kg_rocks"></span>
			<span class="kg_lantern"></span>
			<span class="kg_tree"></span>
			<span class="kg_falling">', str_repeat('<i></i>', 14), '</span>
		</div>
		<span class="kg_screen kg_screen_left" aria-hidden="true"></span>
		<span class="kg_screen kg_screen_right" aria-hidden="true"></span>
		<span class="kg_step" aria-hidden="true"></span>
		<div class="kg_title">
			<span class="kg_kanji" aria-hidden="true"></span>
			<h1 class="forumtitle">
				<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
			</h1>
			', empty($settings['site_slogan']) ? '' : '<div id="siteslogan">' . $settings['site_slogan'] . '</div>', '
		</div>
	</div>';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// Load mobile menu here
	echo '
	<div class="kg_noren" id="kg_noren" data-more="', $txt['kage_more'], '">
		<a class="mobile_user_menu">
			<span class="menu_icon"></span>
			<span class="text_menu">', $txt['mobile_user_menu'], '</span>
		</a>
		<nav id="main_menu" aria-label="', $txt['kage_menu'], '">
			<div id="mobile_user_menu" class="popup_container">
				<div class="popup_window description">
					<div class="popup_heading">', $txt['mobile_user_menu'], '
						<a href="javascript:void(0);" class="main_icons hide_popup"></a>
					</div>
					', template_menu(), '
				</div>
			</div>
		</nav>';

	echo '
	</div><!-- #kg_noren -->
	</div><!-- .kg_front -->
	<div id="wrapper">
		<span class="kg_shade" aria-hidden="true"></span>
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
	// The raked garden behind the house.
	echo '
	<div id="footer" class="kg_sand">
		<span class="kg_stones" aria-hidden="true"></span>
		<div class="inner_wrap">';

	// There is now a global "Go to top" link at the right.
	echo '
			<ul>
				<li class="kg_links"><a href="', $scripturl, '?action=help">', $txt['help'], '</a>', (!empty($modSettings['requireAgreement'])) ? ' <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' <a href="#top_section">', $txt['go_up'], '</a></li>
				<li class="copyright">', theme_copyright(), '</li>
				<li class="kg_credit">', $txt['kage_credit'], '</li>
			</ul>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
			<p>', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</div><!-- #footer -->';
}

/**
 * What this member has chosen: the season in the garden or the light in the house.
 *
 * @param string $what season or light
 * @return string The choice, or auto
 */
function kg_choice($what)
{
	global $options;

	$known = $what == 'season' ? array('spring', 'summer', 'autumn', 'winter') : array('light', 'dark');

	return !empty($options['kg_' . $what]) && in_array($options['kg_' . $what], $known) ? $options['kg_' . $what] : 'auto';
}

/**
 * Which of the eight crests a board has. It stays the same wherever the board is shown.
 *
 * @param int $board The board's id
 * @return int 1 to 8
 */
function kg_mon($board)
{
	return ((int) $board - 1) % 8 + 1;
}

/**
 * How to lay a floor: tatami go down in sets of one to four mats, and a mat is never left over on its own.
 *
 * @param int $count The number of boards
 * @return array The size of each set
 */
function kg_sets($count)
{
	$sets = array();

	while ($count > 0)
	{
		$set = $count == 5 || $count == 6 && empty($sets) ? 3 : min(4, $count);
		$sets[] = $set;
		$count -= $set;
	}

	return $sets;
}

/**
 * How far round a topic's circle has been drawn, in tenths. It starts quickly and closes at fifty replies.
 *
 * @param int|string $replies The number of replies
 * @return int 0 to 10
 */
function kg_circle($replies)
{
	$replies = (int) preg_replace('~[^0-9]~', '', (string) $replies);

	return $replies == 0 ? 0 : min(10, max(1, (int) floor(10 * log(1 + $replies) / log(51))));
}

/**
 * A member's seal, cut with the first two letters of their name.
 *
 * @param string $name The member's name
 * @return string The HTML
 */
function kg_seal($name)
{
	global $smcFunc;

	$plain = trim(un_htmlspecialchars(strip_tags((string) $name)));

	return $plain === '' ? '' : '<span class="kg_seal" aria-hidden="true">' . $smcFunc['htmlspecialchars']($smcFunc['substr']($plain, 0, 2)) . '</span>';
}

/**
 * A member's shadow. It is worked out from their id, so it is theirs wherever it falls.
 *
 * @param int $member The member's id
 * @return string The classes that draw it
 */
function kg_shadow($member)
{
	$member = (int) $member;

	return 'kg_pose_' . ($member * 5 % 8 + 1) . ' kg_head_' . ($member * 7 % 24 % 3 + 1);
}

/**
 * Who is behind the paper: the members on this page, and guests as cats.
 * It uses what SMF has already looked up, and never shows a member who is hiding their presence.
 *
 * @param array $members The members, as SMF lists them
 * @param int $guests The number of guests
 */
function template_kg_company($members, $guests)
{
	global $context, $scripturl, $settings, $txt;

	if (!empty($settings['kg_hide_company']))
		return;

	$here = array();
	foreach ((array) $members as $member)
		if (!empty($member['id']) && empty($member['hidden']) && $member['id'] != $context['user']['id'])
			$here[$member['id']] = $member;

	$more = max(0, count($here) - 12);
	$cats = min(5, max(0, (int) $guests - ($context['user']['is_guest'] ? 1 : 0)));

	echo '
	<div class="kg_company" id="kg_company" role="group" aria-label="', $txt['kage_company'], '">
		<ul>';

	foreach (array_slice($here, 0, 12) as $member)
		echo '
			<li class="kg_guest" data-member="', $member['id'], '"><a href="', $member['href'], '"><span class="kg_figure_shadow ', kg_shadow($member['id']), '"></span><span class="kg_name">', $member['name'], '</span></a></li>';

	for ($i = 0; $i < $cats; $i++)
		echo '
			<li class="kg_cat kg_cat_', $i % 3 + 1, '"', $i == 0 ? '' : ' aria-hidden="true"', '><span class="kg_figure_shadow"></span>', $i == 0 ? '<span class="kg_name">' . sprintf($txt[$guests - ($context['user']['is_guest'] ? 1 : 0) == 1 ? 'kage_guest' : 'kage_guests'], comma_format($guests - ($context['user']['is_guest'] ? 1 : 0))) . '</span>' : '', '</li>';

	// You are here too, whether or not anyone else can see you.
	echo '
			<li class="kg_you', $context['user']['is_guest'] ? ' kg_cat kg_cat_1' : '', '" id="kg_you"><span class="kg_figure_shadow', $context['user']['is_guest'] ? '' : ' ' . kg_shadow($context['user']['id']), '"></span><span class="kg_name">', $txt['kage_you'], '</span></li>
		</ul>';

	if ($more > 0)
		echo '
		<a class="kg_more_company" href="', $scripturl, '?action=who">', sprintf($txt['kage_more_company'], comma_format($more)), '</a>';
	elseif (empty($here) && empty($cats))
		echo '
		<span class="kg_alone">', $txt['kage_alone'], '</span>';

	echo '
	</div>';
}

/**
 * The season and the light, each automatic unless the visitor chooses.
 */
function template_kg_seasons()
{
	global $context, $txt;

	echo '
			<div class="kg_seasons floatright" id="kg_seasons" data-save="', $context['user']['is_logged'] ? 1 : 0, '">
				<button type="button" class="kg_seasons_button" aria-haspopup="true" aria-expanded="false" aria-controls="kg_choices" title="', $txt['kage_seasons_title'], '">
					<span class="kg_seasons_icon" aria-hidden="true"></span>
					<span class="kg_seasons_text">';

	foreach ($txt['kage_seasons'] as $season => $label)
		if ($season != 'auto')
			echo '<span class="kg_is_', $season, '">', $label, '</span>';

	echo '</span>
				</button>
				<div class="kg_choices" id="kg_choices" hidden>';

	foreach (array('season' => $txt['kage_seasons'], 'light' => $txt['kage_lights']) as $what => $choices)
	{
		echo '
					<div role="group" aria-label="', $txt['kage_choose_' . $what], '">
						<span class="kg_choices_label">', $txt['kage_choose_' . $what], '</span>';

		foreach ($choices as $choice => $label)
			echo '
						<button type="button" data-what="', $what, '" data-set="', $choice, '" aria-pressed="', $choice == kg_choice($what) ? 'true' : 'false', '">', $label, '</button>';

		echo '
					</div>';
	}

	echo '
				</div>
			</div>';
}

/**
 * The floor of a room: boards as tatami, laid in sets so that no four corners meet.
 *
 * @param array $boards The boards
 */
function template_kg_floor($boards)
{
	$boards = array_values($boards);
	$next = 0;

	foreach (kg_sets(count($boards)) as $row => $size)
	{
		echo '
				<div class="kg_set kg_set_', $size, $row % 2 ? ' kg_set_turned' : '', '">';

		for ($i = 0; $i < $size; $i++)
			template_kg_board($boards[$next++]);

		echo '
				</div>';
	}
}

/**
 * One board, as a mat. SMF's own functions fill in the details, so mods that change them still work.
 *
 * @param array $board The board
 */
function template_kg_board($board)
{
	$part = function ($name) use ($board)
	{
		$own = 'template_bi_' . $board['type'] . '_' . $name;
		call_user_func(function_exists($own) ? $own : 'template_bi_board_' . $name, $board);
	};

	echo '
				<div id="board_', $board['id'], '" class="up_contain kg_mat kg_mat_', $board['board_class'], (!empty($board['css_class']) ? ' ' . $board['css_class'] : ''), '">
					<div class="board_icon kg_mon_', kg_mon($board['id']), '">';
	$part('icon');
	echo '
					</div>
					<div class="info">';
	$part('info');
	echo '
					</div><!-- .info -->
					<div class="board_stats">';
	$part('stats');
	echo '
					</div>
					<div class="lastpost">';
	$part('lastpost');
	echo '
					</div>';

	// Won't somebody think of the children!
	$part('children');

	echo '
				</div><!-- #board_[id] -->';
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
