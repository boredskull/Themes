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
 * Ishtar, an SMF 2.1 theme by BoredSkull (https://boredskull.net).
 * Based on SMF's default template above, and on the design of SMF's Babylon theme
 * (see BABYLON-LICENSE.txt). BoredSkull's changes are Copyright (c) 2026 BoredSkull,
 * ISC licence (see LICENSE.txt).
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

	// Ishtar uses the images from SMF's default theme.
	$settings['images_url'] = $settings['default_images_url'];

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = false;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = false;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = true;

	// This defines the formatting for the page indexes used throughout the forum.
	$settings['page_index'] = array(
		'extra_before' => '<span class="pages">' . $txt['pages'] . '</span>',
		'previous_page' => '&#171;',
		'current_page' => '<span class="current_page">%1$d</span> ',
		'page' => '<a class="nav_page" href="{URL}">%2$s</a> ',
		'expand_pages' => '<span class="expand_pages" onclick="expandPages(this, {LINK}, {FIRST_PAGE}, {LAST_PAGE}, {PER_PAGE});"> ... </span>',
		'next_page' => '&#187;',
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

	ishtar_load_assets();

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', ishtar_root_attributes(), '>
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
	echo '
	<meta name="theme-color" content="#44698d">';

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
	global $context, $settings, $options, $scripturl, $txt, $modSettings, $maintenance;

	$logo = isset($settings['ishtar_logo']) ? $settings['ishtar_logo'] : 'right';

	// The same order as Babylon: the forum's name and logo, the header boxes, then the buttons.
	echo '
	<a class="ish_skip" href="#main_content_section">', $txt['ish_skip'], '</a>
	<div id="header">
		<h1 class="forumtitle">
			<a id="top" href="', $scripturl, '">', $logo === 'left' && empty($context['header_logo_url_html_safe']) ? '<img src="' . $settings['theme_url'] . '/images/babylon/smflogo.gif" class="ish_logo" width="250" height="40" alt="' . $context['forum_name_html_safe'] . '">' : (empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">'), '</a>
		</h1>';

	if (!empty($settings['site_slogan']))
		echo '
		<div id="siteslogan">', $settings['site_slogan'], '</div>';

	// The corner is for the appearance controls. Without them, it goes back to being the logo's.
	if (empty($settings['ishtar_no_panel']))
	{
		$appearance = ishtar_appearance();
		$choices = ishtar_choices();

		echo '
		<div id="ish_opener" hidden>
			<div class="ish_swatches" role="group" aria-label="', $txt['ish_palette'], '">';

		foreach ($choices['palette'] as $palette)
			echo '
				<button type="button" data-ish-palette="', $palette, '" title="', $txt['ish_palette_' . $palette], '" aria-label="', $txt['ish_palette_' . $palette], '" aria-pressed="', $appearance['palette'] === $palette ? 'true' : 'false', '"></button>';

		echo '
				<button type="button" id="ish_dark" title="', $txt['ish_switch'], '" aria-label="', $txt['ish_switch'], '"></button>
			</div>
			<button type="button" id="ish_open" aria-haspopup="dialog"><span class="main_icons ish_palette" aria-hidden="true"></span><span class="textmenu">', $txt['ish_appearance'], '</span></button>
		</div>';
	}
	elseif ($logo === 'right' && empty($settings['site_slogan']))
		echo '
		<img id="smflogo" class="ish_logo" src="', $settings['theme_url'], '/images/babylon/smflogo.gif" width="250" height="40" alt="Simple Machines Forum" title="Simple Machines Forum">';

	echo '
	</div><!-- #header -->
	<div id="top_section">
		<div class="inner_wrap">
			<div class="ish_column">
				<section class="ish_box ish_userinfo">
					<h2><span>', $txt['ish_user_info'], '</span></h2>
					<div class="ish_box_body">';

	// If the user is logged in, display stuff like their name, new messages, etc.
	if ($context['user']['is_logged'])
	{
		if (!empty($context['user']['avatar']['image']))
			echo '
						<div class="ish_avatar">', $context['user']['avatar']['image'], '</div>';

		echo '
						<ul class="unread_links">
							<li>', $txt['ish_hello'], ' <strong>', $context['user']['name'], '</strong>';

		// Only tell them about their messages if they can read their messages!
		if ($context['allow_pm'])
		{
			$total = $context['user']['messages'];
			$unread = $context['user']['unread_messages'];

			echo ', ', empty($total) ? $txt['msg_alert_no_messages'] : sprintf($txt[$total == 1 ? 'msg_alert_one_message' : 'msg_alert_many_message'], $scripturl . '?action=pm', $total);

			if (!empty($unread))
				echo ', <strong>', sprintf($txt[$unread == 1 ? 'msg_alert_one_new' : 'msg_alert_many_new'], $unread), '</strong>';
		}

		echo '.</li>';

		// Is the forum in maintenance mode?
		if (!empty($context['in_maintenance']) && $context['user']['is_admin'])
			echo '
							<li><strong>', $txt['forum_in_maintenance'], '</strong></li>';

		// Days and hours only when there are some.
		$time = $context['user']['total_time_logged_in'];

		echo '
							<li>', $txt['ish_time_online'], ' ', !empty($time['days']) ? $time['days'] . $txt['total_time_logged_days'] : '', !empty($time['hours']) ? $time['hours'] . $txt['total_time_logged_hours'] : '', $time['minutes'], $txt['total_time_logged_minutes'], '.</li>
							<li><a href="', $scripturl, '?action=unread">', $txt['unread_since_visit'], '</a></li>
							<li><a href="', $scripturl, '?action=unreadreplies">', $txt['show_unread_replies'], '</a></li>
							<li><time datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time></li>
						</ul>';
	}
	// Otherwise they're a guest - so politely ask them to register or login.
	else
	{
		echo '
						<div class="ish_guest">
							<p class="welcome">', empty($maintenance) ? sprintf($txt[$context['can_register'] ? 'welcome_guest_register' : 'welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');', $scripturl . '?action=signup') : sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</p>
							<time datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time>';

		if (empty($maintenance) && !in_array($context['current_action'], array('login', 'login2', 'logintfa', 'signup', 'signup2', 'reminder', 'activate')))
			template_ishtar_quicklogin();

		echo '
						</div>';
	}

	echo '
					</div>
				</section>';

	if ($context['allow_search'])
	{
		echo '
				<form id="search_form" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '">
					<label for="ish_search"><strong>', $txt['search'], ':</strong></label>
					<input type="search" name="search" id="ish_search" value="">';

		// Like Babylon, this searches the topic or board you are in.
		echo '
					<input type="hidden" name="search_selection" value="', !empty($context['current_topic']) ? 'topic' : (!empty($context['current_board']) ? 'board' : 'all'), '">';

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
					<a href="', $scripturl, '?action=search">', $txt['search_advanced'], '</a>
				</form>';
	}

	echo '
			</div><!-- .ish_column -->
			<div class="ish_column">';

	// Show a random news item? (or you could pick one from news_lines...)
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
				<section class="ish_box ish_news">
					<h2><span>', $txt['ish_news_box'], '</span></h2>
					<div class="ish_box_body news">', $context['random_news_line'], '</div>
				</section>';

	// The "key stats" box.
	if (empty($settings['ishtar_no_stats']))
		echo '
				<section class="ish_box ish_stats">
					<h2><span>', $txt['ish_key_stats'], '</span></h2>
					<div class="ish_box_body">
						<p>', sprintf($txt['boardindex_total_posts'], '<strong>' . $context['common_stats']['total_posts'] . '</strong>', '<strong>' . $context['common_stats']['total_topics'] . '</strong>', '<strong>' . $context['common_stats']['total_members'] . '</strong>'), '</p>
						<p>', $txt['latest_member'], ': <strong>', $context['common_stats']['latest_member']['link'], '</strong></p>
					</div>
				</section>';

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
				<form id="languages_form" method="get">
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

	echo '
			</div><!-- .ish_column -->
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->
	<div id="ish_menubar" data-more="', $txt['ish_more'], '">
		<button type="button" id="ish_fold" aria-controls="top_section" aria-label="', $txt['ish_fold'], '" title="', $txt['ish_fold'], '" hidden></button>';

	// Help had a button of its own.
	if (!isset($context['menu_buttons']['help']))
	{
		$buttons = array();
		foreach ($context['menu_buttons'] as $key => $button)
		{
			$buttons[$key] = $button;
			if ($key === 'home')
				$buttons['help'] = array('title' => $txt['help'], 'href' => $scripturl . '?action=help', 'icon' => '<span class="main_icons help"></span>', 'active_button' => $context['current_action'] === 'help', 'sub_buttons' => array());
		}
		$context['menu_buttons'] = $buttons;
	}

	// Show the menu here, according to the menu sub template.
	// Load mobile menu here
	echo '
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
		</div>';

	// Profile, messages and alerts, with SMF's own pop-ups.
	echo '
		<ul id="top_info">';

	if ($context['user']['is_logged'])
	{
		echo '
			<li>
				<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top" title="', $txt['profile'], '"><span class="main_icons profile"></span><span class="textmenu">', $txt['profile'], '</span></a>
				<div id="profile_menu" class="top_menu"></div>
			</li>';

		if ($context['allow_pm'])
			echo '
			<li>
				<a href="', $scripturl, '?action=pm"', !empty($context['self_pm']) ? ' class="active"' : '', ' id="pm_menu_top" title="', $txt['pm_short'], '"><span class="main_icons inbox"></span><span class="textmenu">', $txt['pm_short'], '</span>', !empty($context['user']['unread_messages']) ? '
					<span class="amt">' . $context['user']['unread_messages'] . '</span>' : '', '</a>
				<div id="pm_menu" class="top_menu scrollable"></div>
			</li>';

		echo '
			<li>
				<a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '"', !empty($context['self_alerts']) ? ' class="active"' : '', ' id="alerts_menu_top" title="', $txt['alerts'], '"><span class="main_icons alerts"></span><span class="textmenu">', $txt['alerts'], '</span>', !empty($context['user']['alerts']) ? '
					<span class="amt">' . $context['user']['alerts'] . '</span>' : '', '</a>
				<div id="alerts_menu" class="top_menu scrollable"></div>
			</li>';
	}

	echo '
		</ul>
	</div><!-- #ish_menubar -->
	<div id="wrapper">
		<div id="upper_section">
			<div id="inner_section">';

	// Show the navigation tree.
	theme_linktree();

	echo '
			</div><!-- #inner_section -->
		</div><!-- #upper_section -->';

	// The main content should go here.
	echo '
		<div id="content_section">
			<div id="main_content_section" tabindex="-1">';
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
	<div id="footer">
		<div class="inner_wrap">';

	echo '
			<ul>
				<li class="copyright">', theme_copyright(), '</li>
				<li class="ish_credit">', sprintf($txt['ish_credit'], 'https://boredskull.net'), '</li>
				<li><a href="', $scripturl, '?action=help">', $txt['help'], '</a>', !empty($modSettings['requireAgreement']) ? ' | <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' | <a href="#header">', $txt['go_up'], '</a></li>
			</ul>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
		<p>', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</div><!-- #footer -->';

	template_ishtar_controls();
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

/**
 * Load the theme's stylesheet and scripts.
 * The stylesheet isn't minified, because SMF's minifier predates some of the CSS it uses.
 */
function ishtar_load_assets()
{
	global $context, $settings;

	loadCSSFile('ishtar.css', array('force_current' => true, 'minimize' => false, 'order_pos' => 9500), 'ishtar');
	loadJavaScriptFile('ishtar.js', array('force_current' => true, 'defer' => true, 'minimize' => false), 'ishtar');

	// Members' choices come from their account. Guests' are in their browser, and have to be read before the page is drawn.
	if ($context['user']['is_guest'])
		loadJavaScriptFile('ishtar_guest.js', array('force_current' => true, 'minimize' => false), 'ishtar_guest');
}

/**
 * Everything that can be chosen for the theme's appearance. The first of each is the default.
 *
 * @return array The choices, with their allowed values
 */
function ishtar_choices()
{
	return array(
		'palette' => array('babylon', 'lapis', 'euphrates', 'gardens', 'terracotta', 'evening'),
		'mode' => array('light', 'dark', 'auto'),
		'text' => array('normal', 'small', 'large'),
		'density' => array('normal', 'compact', 'roomy'),
		'width' => array('fixed', 'full'),
		'posts' => array('side', 'top'),
	);
}

/**
 * Works out the appearance to use: the member's choices if there are any, then the forum's defaults.
 *
 * @param bool $defaults Whether to get the forum's defaults only
 * @return array The value for each choice
 */
function ishtar_appearance($defaults = false)
{
	global $settings, $options, $context;

	$result = array();
	foreach (ishtar_choices() as $name => $allowed)
	{
		$id = 'ishtar_' . $name;
		$result[$name] = isset($settings[$id]) && in_array($settings[$id], $allowed, true) ? $settings[$id] : $allowed[0];

		if (!$defaults && empty($settings['ishtar_no_panel']) && !$context['user']['is_guest'] && isset($options[$id]) && in_array($options[$id], $allowed, true))
			$result[$name] = $options[$id];
	}

	return $result;
}

/**
 * The appearance, as attributes for the html element. The stylesheet and scripts read these.
 *
 * @return string The attributes, starting with a space
 */
function ishtar_root_attributes()
{
	global $settings, $options, $context, $scripturl;

	$attributes = '';
	foreach (ishtar_appearance() as $name => $value)
		$attributes .= ' data-ish-' . $name . '="' . $value . '"';

	if (!empty($settings['ishtar_line_tree']))
		$attributes .= ' data-ish-tree="line"';

	if ($context['user']['is_guest'])
		// Guests' choices are kept apart for each forum and theme on the same domain.
		$attributes .= ' data-ish-key="ishtar_' . substr(md5($scripturl . $settings['theme_id']), 0, 12) . '"' . (!empty($settings['ishtar_no_panel']) ? ' data-ish-locked' : '');
	elseif (!empty($options['collapse_header']))
		$attributes .= ' data-ish-folded';

	return $attributes;
}

/**
 * Whether to use Babylon's own picture for a message icon. Any that a forum has added keep their own.
 *
 * @param string $icon The name of the icon
 * @param string $url The address SMF would use for it
 * @return string The address to use
 */
function ishtar_message_icon($icon, $url)
{
	global $settings;
	static $icons = array('angry', 'cheesy', 'clip', 'exclamation', 'grin', 'lamp', 'moved', 'question', 'recycled', 'sad', 'smiley', 'thumbdown', 'thumbup', 'wink', 'wireless', 'xx');

	return in_array($icon, $icons, true) ? $settings['theme_url'] . '/images/post/' . $icon . '.png' : $url;
}

/**
 * The appearance panel, the board tools and the topic navigator. All of them need JavaScript, which reveals them.
 */
function template_ishtar_controls()
{
	global $settings, $context, $txt;

	if (empty($settings['ishtar_no_panel']))
	{
		$current = ishtar_appearance();
		$defaults = ishtar_appearance(true);

		echo '
	<dialog id="ish_panel" aria-labelledby="ish_panel_title">
		<form method="dialog">
			<div class="cat_bar">
				<h3 class="catbg" id="ish_panel_title">', $txt['ish_appearance'], '</h3>
				<button type="submit" class="ish_close" aria-label="', $txt['ish_close'], '"><span class="ish_x" aria-hidden="true"></span></button>
			</div>';

		foreach (ishtar_choices() as $name => $allowed)
		{
			echo '
			<fieldset class="ish_choice ish_choice_', $name, '" data-default="', $defaults[$name], '">
				<legend>', $txt['ish_' . $name], '</legend>';

			foreach ($allowed as $value)
				echo '
				<label><input type="radio" name="', $name, '" value="', $value, '"', $current[$name] === $value ? ' checked' : '', '><span', $name === 'palette' ? ' data-ish-palette="' . $value . '"' : '', '>', $txt['ish_' . $name . '_' . $value], '</span></label>';

			echo '
			</fieldset>';
		}

		echo '
			<div class="ish_panel_foot">
				<p class="smalltext">', $txt[$context['user']['is_guest'] ? 'ish_saved_guest' : 'ish_saved_member'], '</p>
				<button type="button" class="button" id="ish_reset">', $txt['ish_reset'], '</button>
			</div>
		</form>
	</dialog>';
	}

	// This function only exists when SMF has loaded the board index.
	if (empty($settings['ishtar_no_tools']) && function_exists('template_boardindex_outer_above'))
	{
		echo '
	<template id="ish_board_tools">
		<div class="ish_tools">
			<input type="search" placeholder="', $txt['ish_find_board'], '" aria-label="', $txt['ish_find_board'], '" autocomplete="off">';

		if ($context['user']['is_logged'])
			echo '
			<label><input type="checkbox"> ', $txt['ish_unread_only'], '</label>';

		echo '
			<span role="status" data-empty="', $txt['ish_no_boards'], '"></span>
		</div>
	</template>';
	}

	$in_topic = !empty($context['current_topic']) && empty($context['current_action']);

	if ($in_topic && empty($settings['ishtar_no_progress']))
		echo '
	<div id="ish_progress" aria-hidden="true"></div>';

	echo '
	<nav id="ish_nav" aria-label="', $txt['ish_nav'], '" hidden>';

	if ($in_topic && empty($settings['ishtar_no_nav']))
		echo '
		<button type="button" data-step="-1" title="', $txt['ish_previous_post'], '" aria-label="', $txt['ish_previous_post'], '"><span class="ish_arrow ish_up" aria-hidden="true"></span></button>
		<output title="', $txt['ish_position'], '"></output>
		<button type="button" data-step="1" title="', $txt['ish_next_post'], '" aria-label="', $txt['ish_next_post'], '"><span class="ish_arrow ish_down" aria-hidden="true"></span></button>';

	echo '
		<button type="button" data-step="0" title="', $txt['go_up'], '" aria-label="', $txt['go_up'], '"><span class="ish_arrow ish_top" aria-hidden="true"></span></button>
	</nav>';
}

/**
 * Babylon's login form for guests, using SMF 2.1's own security checks.
 */
function template_ishtar_quicklogin()
{
	global $context, $scripturl, $txt, $modSettings;

	// SMF doesn't keep a session for somebody's very first page view, so the form can only work from their next one.
	if (empty($_COOKIE))
		return;

	if (empty($context['login_token']))
		createToken('login');

	$lengths = array(60 => 'one_hour', 1440 => 'one_day', 10080 => 'one_week', 43200 => 'one_month', 3153600 => 'forever');
	$default = isset($lengths[$modSettings['cookieTime']]) ? $modSettings['cookieTime'] : 3153600;

	echo '
							<form id="guest_form" action="', $scripturl, '?action=login2;quicklogin" method="post" accept-charset="', $context['character_set'], '">
								<input type="text" name="user" placeholder="', $txt['username'], '" aria-label="', $txt['username'], '" autocomplete="username" required>
								<input type="password" name="passwrd" placeholder="', $txt['password'], '" aria-label="', $txt['password'], '" autocomplete="current-password" required>
								<select name="cookielength" aria-label="', $txt['ish_login_length'], '">';

	foreach ($lengths as $minutes => $label)
		echo '
									<option value="', $minutes, '"', $minutes == $default ? ' selected' : '', '>', $txt[$label], '</option>';

	echo '
								</select>
								<input type="submit" value="', $txt['login'], '" class="button">
								<p>', $txt['ish_login_hint'], '</p>
								<input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '">
								<input type="hidden" name="', $context['login_token_var'], '" value="', $context['login_token'], '">
							</form>';
}

?>