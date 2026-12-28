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
 * Misthios, an SMF 2.1 theme by BoredSkull (https://boredskull.net).
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 * Misthios's own changes: ISC licence, see LICENSE.txt.
 *
 * The forum as a game: a HUD with a compass across the top, an ability dock
 * along the bottom, a radial ability wheel, a quest log for the board index,
 * contracts for topics and dialogue for posts. Kassandra and Alexios are the
 * theme's two variants, chosen from the profile or by flipping the drachma.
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

	// The two siblings. Members choose one in their profile, or flip the drachma in the HUD.
	$settings['theme_variants'] = array('kassandra', 'alexios');

	// Set the following variable to true if this theme requires the optional theme strings file to be loaded.
	$settings['require_theme_strings'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = true;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// Misthios ships only its own artwork, so the icons come from SMF's default theme.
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
<html class="ms_', ms_sibling(), '"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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

	// Misthios's own stylesheet and script. The stylesheet loads after responsive.css so it can shape the small-screen layout too.
	loadCSSFile('misthios.css', array('minimize' => true, 'order_pos' => 9500), 'misthios_css');
	loadJavaScriptFile('misthios.js', array('defer' => true, 'minimize' => true), 'misthios_js');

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
	<meta name="theme-color" content="', ms_sibling() == 'alexios' ? '#120403' : '#1d4f72', '">';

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
<body id="', $context['browser_body_id'], '" class="misthios action_', !empty($context['current_action']) ? $context['current_action'] : (!empty($context['current_board']) ?
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', '">
<div id="footerfix">';
}

/**
 * The upper part of the main template layer. This is the stuff that shows above the main forum content.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings, $maintenance, $user_info;

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// Misthios: a skip link, then the HUD. SMF's own user menu, messages and alerts sit on the left,
	// the compass in the middle, and search with the drachma on the right.
	echo '
	<a class="ms_skip" href="#main_content_section">', $txt['misthios_skip'], '</a>
	<div id="top_section" class="ms_hud">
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

		// Misthios: your own level beside your name, as on the game's HUD.
		list ($ms_level, $ms_xp) = ms_level(isset($user_info['posts']) ? $user_info['posts'] : 0);
		echo '<span class="textmenu">', $context['user']['name'], '</span><span class="ms_hud_level ms_xp_', $ms_xp, '" title="', sprintf($txt['misthios_level_title'], $ms_level), '">', $ms_level, '</span></a>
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

	// The compass: markers for what is new, as in the game's HUD.
	template_ms_compass();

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

	// The drachma: flip it to change who walks the forum, unless the admin has settled that for everyone.
	if (empty($settings['disable_user_variant']) || allowedTo('admin_forum'))
		template_ms_coin();

	echo '
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->';

	// The hero: a cinematic view of the Aegean, letterboxed, with the forum's name as a title card
	// and an objective tracker that the script fills in.
	echo '
	<div id="header" class="ms_hero">
		<div class="ms_scene" aria-hidden="true">
			<span class="ms_sky"></span>
			<span class="ms_rays"></span>
			<span class="ms_sun"></span>
			<span class="ms_embers"></span>
			<span class="ms_far"></span>
			<span class="ms_ikaros"></span>
			<span class="ms_mid"></span>
			<span class="ms_sea ms_sea_back"></span>
			<span class="ms_ship"></span>
			<span class="ms_sea ms_sea_front"></span>
			<span class="ms_letterbox ms_letterbox_top"></span>
			<span class="ms_letterbox ms_letterbox_bottom"></span>
		</div>
		<div class="ms_titlecard">
			<span class="ms_eyebrow" data-kassandra="', $txt['misthios_eyebrow_kassandra'], '" data-alexios="', $txt['misthios_eyebrow_alexios'], '">', $txt['misthios_eyebrow_' . ms_sibling()], '</span>
			<h1 class="forumtitle">
				<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
			</h1>
			', empty($settings['site_slogan']) ? '' : '<div id="siteslogan">' . $settings['site_slogan'] . '</div>', '
		</div>
		<div id="ms_objective" class="ms_objective" hidden data-boards="', $txt['misthios_objective_boards'], '" data-boards-done="', $txt['misthios_objective_boards_done'], '" data-topic="', $txt['misthios_objective_topic'], '" data-topic-done="', $txt['misthios_objective_topic_done'], '">
			<span class="ms_objective_label">', $txt['misthios_objective'], '</span>
			<span class="ms_objective_text"></span>
			<span class="ms_objective_bar" aria-hidden="true"><span class="ms_objective_fill"></span></span>
		</div>
	</div>';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// The dock: SMF's menu as a hotbar of abilities along the bottom of the screen.
	echo '
	<nav class="ms_dock" id="ms_dock" aria-label="', $txt['misthios_menu'], '" data-more-label="', $txt['misthios_more'], '">
		<div class="ms_dock_inner">
			<span class="ms_shoulder ms_shoulder_q" aria-hidden="true" title="', $txt['misthios_key_prev'], '">Q</span>
			<a class="mobile_user_menu">
				<span class="menu_icon"></span>
				<span class="text_menu">', $txt['mobile_user_menu'], '</span>
			</a>
			<div id="main_menu">
				<div id="mobile_user_menu" class="popup_container">
					<div class="popup_window description">
						<div class="popup_heading">', $txt['mobile_user_menu'], '
							<a href="javascript:void(0);" class="main_icons hide_popup"></a>
						</div>
						', template_menu(), '
					</div>
				</div>
			</div>
			<button type="button" class="ms_wheel_button" id="ms_wheel_button" aria-haspopup="dialog" aria-controls="ms_wheel" title="', $txt['misthios_wheel_title'], '">
				<span class="ms_wheel_icon" aria-hidden="true"></span>
				<span class="ms_wheel_word">', $txt['misthios_wheel'], '</span>
			</button>
			<span class="ms_shoulder ms_shoulder_e" aria-hidden="true" title="', $txt['misthios_key_next'], '">E</span>
		</div>
	</nav>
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
	// The footer: a black-figure vase, and a tip as on a loading screen.
	echo '
	<div id="footer">
		<div class="ms_pottery" aria-hidden="true">
			<span class="ms_key ms_key_top"></span>
			<span class="ms_waves"></span>
			<span class="ms_dolphin ms_d1"></span>
			<span class="ms_dolphin ms_d2"></span>
			<span class="ms_dolphin ms_d3"></span>
			<span class="ms_dolphin ms_d4"></span>
			<span class="ms_amphora"></span>
			<span class="ms_key ms_key_bottom"></span>
		</div>
		<div class="inner_wrap">
			<div class="ms_tipcard">
				<span class="ms_tip_label">', $txt['misthios_tip'], '</span>
				<ul class="ms_tips">';

	foreach ($txt['misthios_tips'] as $tip)
		echo '
					<li>', $tip, '</li>';

	echo '
				</ul>
			</div>
			<div class="ms_dedication">
				<span class="ms_dedication_name">', $txt['misthios_footer_title'], '</span>
				<p>', $txt['misthios_footer_line'], '</p>
			</div>';

	// There is now a global "Go to top" link at the right.
	echo '
			<ul class="ms_footer_links">
				<li class="floatright"><a href="', $scripturl, '?action=help">', $txt['help'], '</a> ', (!empty($modSettings['requireAgreement'])) ? '| <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' | <a href="#top_section">', $txt['go_up'], ' &#9650;</a></li>
				<li class="copyright">', theme_copyright(), '</li>
				<li class="ms_credit">', $txt['misthios_credit'], '</li>
			</ul>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
			<p>', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</div><!-- #footer -->';

	// The ability wheel and the cutscene that plays when the siblings change places. The script fills both.
	echo '
	<div id="ms_wheel" class="ms_wheel" role="dialog" aria-modal="true" aria-label="', $txt['misthios_wheel'], '" hidden>
		<div class="ms_wheel_ring">
			<div class="ms_wheel_core">
				<span class="ms_wheel_core_label">', $txt['misthios_wheel'], '</span>
				<strong class="ms_wheel_core_name"></strong>
				<span class="ms_wheel_core_hint">', $txt['misthios_wheel_hint'], '</span>
			</div>
		</div>
	</div>
	<div id="ms_sync" class="ms_sync" aria-hidden="true" hidden>
		<span class="ms_sync_name" data-kassandra="', $txt['misthios_kassandra'], '" data-alexios="', $txt['misthios_alexios'], '"></span>
		<span class="ms_sync_sub">', $txt['misthios_sync'], '</span>
	</div>';
}

/**
 * Which sibling walks the forum: the theme variant, without its leading underscore.
 *
 * @return string kassandra or alexios
 */
function ms_sibling()
{
	global $context;

	$variant = !empty($context['theme_variant']) ? ltrim($context['theme_variant'], '_') : 'kassandra';

	return in_array($variant, array('kassandra', 'alexios')) ? $variant : 'kassandra';
}

/**
 * A misthios's level, worked out from their posts. Returns the level and how far they are
 * towards the next one, in tenths (for the XP ring).
 *
 * @param int $posts The number of posts
 * @return array The level and the progress class
 */
function ms_level($posts)
{
	$posts = max(0, (int) $posts);
	$level = max(1, min(99, (int) floor(sqrt($posts) * 2.2)));
	$this_level = pow($level / 2.2, 2);
	$next_level = pow(($level + 1) / 2.2, 2);
	$progress = $level >= 99 ? 10 : (int) floor(max(0, min(0.999, ($posts - $this_level) / max(1, $next_level - $this_level))) * 10);

	return array($level, $progress);
}

/**
 * The compass across the HUD, with markers for what is new.
 */
function template_ms_compass()
{
	global $context, $txt, $scripturl;

	echo '
			<div class="ms_compass">
				<div class="ms_compass_band" aria-hidden="true">';

	// Two turns of the compass so the band can drift without a seam.
	for ($turn = 0; $turn < 2; $turn++)
		foreach (explode(',', $txt['misthios_compass_points']) as $point)
			echo '<span class="ms_point', strlen($point) == 1 ? ' ms_point_main' : '', '">', $point, '</span>';

	echo '
				</div>';

	if ($context['user']['is_logged'])
		echo '
				<a class="ms_marker ms_marker_unread" href="', $scripturl, '?action=unread" title="', $txt['unread_since_visit'], '"><span class="ms_marker_icon" aria-hidden="true"></span><span class="ms_marker_label">', $txt['view_unread_category'], '</span></a>
				<a class="ms_marker ms_marker_replies" href="', $scripturl, '?action=unreadreplies" title="', $txt['show_unread_replies'], '"><span class="ms_marker_icon" aria-hidden="true"></span><span class="ms_marker_label">', $txt['unread_replies'], '</span></a>';

	echo '
				<span class="ms_compass_needle" aria-hidden="true"></span>
			</div>';
}

/**
 * The drachma: Kappa on one face, Alpha on the other.
 */
function template_ms_coin()
{
	global $context, $txt;

	$sibling = ms_sibling();
	$other = $sibling == 'kassandra' ? 'alexios' : 'kassandra';

	echo '
			<button type="button" id="ms_coin" class="ms_coin" data-sibling="', $sibling, '" data-other="', $other, '" data-save="', $context['user']['is_logged'] ? '1' : '0', '" data-title-kassandra="', $txt['misthios_coin_title_kassandra'], '" data-title-alexios="', $txt['misthios_coin_title_alexios'], '" data-name-kassandra="', $txt['misthios_kassandra'], '" data-name-alexios="', $txt['misthios_alexios'], '" title="', $txt['misthios_coin_title_' . $sibling], '">
				<span class="ms_coin_disc" aria-hidden="true">
					<span class="ms_face ms_face_k">', $txt['misthios_coin_k'], '</span>
					<span class="ms_face ms_face_a">', $txt['misthios_coin_a'], '</span>
				</span>
				<span class="ms_coin_label">', $txt['misthios_' . $sibling], '</span>
			</button>';
}

/**
 * One quest in the quest log: a row to choose it, and the details shown beside the list.
 * Used by the board index and by the child boards on the message index.
 *
 * @param array $board The board
 * @param int $busiest The post count of the busiest board on the page
 */
function template_ms_quest($board, $busiest)
{
	global $context, $txt, $scripturl;

	// Rarity follows activity, as gear does in the game.
	$share = $busiest > 0 ? $board['posts'] / $busiest : 0;
	$tier = $board['type'] == 'redirect' ? 'common' : ($share >= 0.6 ? 'legendary' : ($share >= 0.3 ? 'epic' : ($share >= 0.12 ? 'rare' : 'common')));
	$activity = (int) round(min(1, $share) * 10);
	$href = $board['type'] == 'redirect' || $context['user']['is_guest'] || empty($board['new']) && empty($board['children_new']) ? $board['href'] : $scripturl . '?action=unread;board=' . $board['id'] . '.0;children';

	echo '
				<div id="board_', $board['id'], '" class="up_contain ms_quest ms_quest_', $board['board_class'], ' ms_tier_', $tier, (!empty($board['css_class']) ? ' ' . $board['css_class'] : ''), '">
					<a class="ms_qrow" href="', $board['href'], '" id="b', $board['id'], '">
						<span class="ms_qmark" aria-hidden="true"></span>
						<span class="ms_qname">', $board['name'], '</span>
						<span class="ms_qtier">', $txt['misthios_tier_' . $tier], '</span>
						<span class="ms_qmeter ms_act_', $activity, '" aria-hidden="true"></span>
						<span class="ms_qcount"><strong>', comma_format($board['posts']), '</strong> ', $board['type'] == 'redirect' ? $txt['redirects'] : $txt['posts'], '</span>
					</a>
					<div class="ms_qdetail">
						<div class="ms_qcard">
							<div class="ms_qbanner" aria-hidden="true">
								<span class="ms_qbanner_sea"></span>
								<span class="ms_qbanner_temple"></span>
								<span class="ms_qbanner_shield"></span>
							</div>
							<span class="ms_qcard_tier">', $txt['misthios_tier_' . $tier], ' &middot; ', $txt['misthios_quest_' . $board['board_class']], '</span>
							<h4 class="ms_qcard_title"><a href="', $board['href'], '">', $board['name'], '</a></h4>';

	if ($board['type'] != 'redirect' && $board['can_approve_posts'] && ($board['unapproved_posts'] || $board['unapproved_topics']))
		echo '
							<a href="', $scripturl, '?action=moderate;area=postmod;sa=', ($board['unapproved_topics'] > 0 ? 'topics' : 'posts'), ';brd=', $board['id'], ';', $context['session_var'], '=', $context['session_id'], '" title="', sprintf($txt['unapproved_posts'], $board['unapproved_topics'], $board['unapproved_posts']), '" class="moderation_link amt">!</a>';

	if (!empty($board['description']))
		echo '
							<div class="board_description">', $board['description'], '</div>';

	if (!empty($board['link_moderators']))
		echo '
							<p class="ms_qgiver"><span>', $txt['misthios_quest_giver'], '</span> ', implode(', ', $board['link_moderators']), '</p>';

	echo '
							<div class="ms_rewards">
								<span class="ms_rewards_label">', $txt['misthios_rewards'], '</span>
								<span class="ms_reward ms_reward_posts"><strong>', comma_format($board['posts']), '</strong> ', $board['type'] == 'redirect' ? $txt['redirects'] : $txt['posts'], '</span>';

	if ($board['type'] != 'redirect')
		echo '
								<span class="ms_reward ms_reward_topics"><strong>', comma_format($board['topics']), '</strong> ', $txt['board_topics'], '</span>';

	echo '
							</div>';

	if (!empty($board['last_post']['id']))
		echo '
							<div class="ms_qlatest">', !empty($board['last_post']['member']['avatar']['image']) ? '
								<span class="ms_qlatest_avatar">' . $board['last_post']['member']['avatar']['image'] . '</span>' : '', '
								<p>
									<span class="ms_qlatest_label">', $txt['last_post'], '</span>
									<span class="ms_qlatest_topic">', $board['last_post']['link'], '</span>
									<span class="ms_qlatest_by">', $txt['by'], ' ', $board['last_post']['member']['link'], ' &middot; ', !empty($board['last_post']['timestamp']) ? timeformat($board['last_post']['timestamp']) : $txt['not_applicable'], '</span>
								</p>
							</div>';

	// Sub-boards, through SMF's own (or a mod's) function so nothing is lost.
	if (function_exists('template_bi_' . $board['type'] . '_children'))
		call_user_func('template_bi_' . $board['type'] . '_children', $board);
	elseif (function_exists('template_bi_board_children'))
		template_bi_board_children($board);

	echo '
							<div class="ms_qactions">
								<a class="button active" href="', $board['href'], '">', $board['type'] == 'redirect' ? $txt['misthios_travel'] : $txt['misthios_enter'], '</a>', $href != $board['href'] ? '
								<a class="button" href="' . $href . '">' . $txt['misthios_track'] . '</a>' : '', '
							</div>
						</div>
					</div>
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
	$ms_slot = 0;
	foreach ($context['menu_buttons'] as $act => $button)
	{
		$ms_slot++;
		echo '
						<li class="button_', $act, '', !empty($button['sub_buttons']) ? ' subsections"' : '"', ' data-slot="', $ms_slot <= 9 ? $ms_slot : '', '">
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
