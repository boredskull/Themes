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
 * Lamina for SMF 2.1 - based on the SMF default index template.
 * SMF's stock comments are kept so that mods can still find them.
 *
 * @package Lamina
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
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

	// Lamina ships only its own thumbnails, so SMF's templates keep the default icon set.
	if (!empty($settings['default_images_url']))
		$settings['images_url'] = $settings['default_images_url'];

	// The five variants. Each one is css/index_{variant}.css; Graphite and Obsidian are the dark ones.
	$settings['theme_variants'] = array('iris', 'glacier', 'solar', 'graphite', 'obsidian');

	// The browser bar colour for each variant.
	$settings['lm_theme_colours'] = array('iris' => '#ffffff', 'glacier' => '#ffffff', 'solar' => '#ffffff', 'graphite' => '#12151c', 'obsidian' => '#000000');

	// Lamina loads right after index.css, so mods can still style their own parts.
	// SMF loads the variant (index_{variant}.css) itself. The phone rules load after SMF's responsive.css.
	loadCSSFile('lamina.css', array('minimize' => true, 'order_pos' => 2), 'smf_lamina');
	loadCSSFile('lamina_responsive.css', array('minimize' => true, 'order_pos' => 9001), 'smf_lamina_responsive');
	loadJavaScriptFile('lamina.js', array('minimize' => true, 'defer' => true), 'smf_lamina');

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
<html class="lamina"', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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

	// Lamina: the command centre's list of pages and actions, taken from the menu SMF has already checked permissions for.
	template_lm_command_data();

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
	<meta name="theme-color" content="', template_lm_theme_colour(), '">';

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
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', ' ', template_lm_body_classes(), '">
<div id="footerfix">';
}

/**
 * The upper part of the main template layer. This is the stuff that shows above the main forum content.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt, $modSettings, $maintenance;

	// Lamina: a skip link for keyboard users.
	echo '
	<a class="lm_skip" href="#main_content_section">', $txt['lm_skip'], '</a>';

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	// Lamina: layer one, the capsule. Forum name, menu, search and the member's tray share one row.
	echo '
	<div id="top_section" class="lm_capsule">
		<div class="inner_wrap">
			<div id="header">
				<h1 class="forumtitle">
					<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? '<span class="lm_mark" aria-hidden="true"><i></i><i></i><i></i></span><span class="lm_forumname">' . $context['forum_name_html_safe'] . '</span>' : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
				</h1>
			</div>';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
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

	if ($context['allow_search'])
	{
		echo '
			<form id="search_form" class="lm_search" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
				<span class="lm_icon lm_i_search" aria-hidden="true"></span>
				<input type="search" name="search" value="" id="lm_search_input" placeholder="', $txt['lm_search_placeholder'], '" aria-label="', $txt['search'], '">
				<kbd class="lm_kbd">', $txt['lm_kbd_command'], '</kbd>';

		// Using the quick search dropdown?
		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
				<select name="search_selection" aria-label="', $txt['lm_search_scope'], '">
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
				<input type="submit" name="search2" value="', $txt['search'], '" class="button lm_search_go">
				<input type="hidden" name="advanced" value="0">
			</form>';
	}

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
			<form id="languages_form" method="get">
				<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['lm_language'], '">';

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
		// Firstly, the user's menu
		echo '
			<ul id="top_info">
				<li>
					<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']))
			echo $context['user']['avatar']['image'];
		else
			echo '<span class="lm_initial" aria-hidden="true">', template_lm_initial($context['user']['name']), '</span>';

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
			<ul class="lm_guest">
				<li class="welcome">', sprintf($txt[$context['can_register'] ? 'welcome_guest_register' : 'welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');', $scripturl . '?action=signup'), '</li>
			</ul>';
		}
		else
		{
			echo '
			<ul id="top_info" class="lm_guest">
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
			<ul class="lm_guest welcome">
				<li>', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</li>
			</ul>';

	echo '
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->';

	// Lamina: layer two, the context bar. Where you are, and what you can do here.
	echo '
	<div id="wrapper">
		<div id="upper_section">
			<div id="inner_section" class="lm_context">';

	theme_linktree();

	template_lm_context_actions();

	echo '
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
				</div>
			</div><!-- #inner_section -->
		</div><!-- #upper_section -->';

	// The main content should go here.
	echo '
		<div id="content_section">
			<div id="main_content_section">';

	// Lamina: the colour bands, on pages without their own masthead.
	template_lm_page_strata();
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

	// Lamina: layer three, the quick-access dock.
	template_lm_dock();

	// Show the footer with copyright, terms and help links.
	echo '
	<div id="footer">
		<div class="inner_wrap">
			<div class="lm_footer_top">
				<div class="lm_footer_strata" aria-hidden="true"><i></i><i></i><i></i><i></i></div>';

	// Lamina: the variant picker, on every page.
	template_lm_variants('lm_footer_variants');

	echo '
			</div>';

	// There is now a global "Go to top" link at the right.
	echo '
		<ul>
			<li class="floatright"><a href="', $scripturl, '?action=help">', $txt['help'], '</a> ', (!empty($modSettings['requireAgreement'])) ? '| <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' | <a href="#top_section">', $txt['go_up'], ' &#9650;</a></li>
			<li class="copyright">', theme_copyright(), '</li>
			<li class="lm_credit">', $txt['lm_credit'], '</li>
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
 * Lamina: reads one of the member's theme options, falling back to a safe value.
 *
 * @param string $key The option name.
 * @param array $allowed The values Lamina understands.
 * @param string $default The value to use when the option is unset or unknown.
 * @return string The option's value.
 */
function template_lm_option($key, $allowed, $default)
{
	global $options;

	return isset($options[$key]) && in_array($options[$key], $allowed, true) ? $options[$key] : $default;
}

/**
 * Lamina: the classes on <body> that switch the member's perspective, density and post layout.
 *
 * @return string A space-separated list of classes.
 */
function template_lm_body_classes()
{
	global $context;

	$classes = array(
		'lm_p_' . template_lm_option('lm_perspective', array('admin', 'classic', 'focus', 'pulse'), 'admin'),
		'lm_d_' . template_lm_option('lm_density', array('comfortable', 'compact', 'expanded'), 'comfortable'),
		'lm_posts_' . template_lm_option('lm_posts', array('timeline', 'traditional'), 'timeline'),
		'lm_v' . (!empty($context['theme_variant']) ? $context['theme_variant'] : '_iris'),
		$context['user']['is_logged'] ? 'lm_member' : 'lm_visitor',
		'lm_page_' . (!empty($context['current_action']) ? 'other' : (!empty($context['current_topic']) ? 'topic' : (!empty($context['current_board']) ? 'board' : 'home'))),
	);

	return implode(' ', $classes);
}

/**
 * Lamina: the browser bar colour for the current variant.
 *
 * @return string A hex colour.
 */
function template_lm_theme_colour()
{
	global $context, $settings;

	$variant = !empty($context['theme_variant']) ? substr($context['theme_variant'], 1) : 'iris';

	return isset($settings['lm_theme_colours'][$variant]) ? $settings['lm_theme_colours'][$variant] : '#ffffff';
}

/**
 * Lamina: the first letter of a name, for members without an avatar.
 *
 * @param string $name The member's name, as SMF gives it (HTML-safe).
 * @return string One HTML-safe character.
 */
function template_lm_initial($name)
{
	global $smcFunc;

	$plain = trim(un_htmlspecialchars(strip_tags((string) $name)));

	if ($plain === '')
		return '?';

	return $smcFunc['htmlspecialchars']($smcFunc['strtoupper']($smcFunc['substr']($plain, 0, 1)));
}

/**
 * Lamina: hands the command centre (Ctrl + K) its list of places and actions.
 * Everything comes from $context, which SMF has already filtered by permission.
 */
function template_lm_command_data()
{
	global $context, $scripturl, $txt, $smcFunc, $settings;

	$items = array();
	$clean = function ($text)
	{
		return trim(preg_replace('~\s+~u', ' ', un_htmlspecialchars(strip_tags((string) $text))));
	};
	$add = function ($title, $href, $group) use (&$items, $clean)
	{
		$title = $clean($title);
		if ($title === '' || empty($href) || strpos($href, 'javascript:') === 0)
			return;
		$items[] = array('t' => $title, 'u' => html_entity_decode($href, ENT_QUOTES, 'UTF-8'), 'g' => $clean($group));
	};

	// Things that only make sense where you are now.
	if (!empty($context['current_topic']) && !empty($context['can_reply']) && !empty($context['topic_last_message']))
		$add($txt['lm_ctx_reply'], $scripturl . '?action=post;topic=' . $context['current_topic'] . '.' . $context['start'] . ';last_msg=' . $context['topic_last_message'], $txt['lm_cmd_here']);
	if (!empty($context['current_board']) && !empty($context['can_post_new']))
		$add($txt['lm_ctx_new_topic'], $scripturl . '?action=post;board=' . $context['current_board'] . '.0', $txt['lm_cmd_here']);

	// The main menu, including anything mods have added to it.
	if (!empty($context['menu_buttons']))
		foreach ($context['menu_buttons'] as $button)
		{
			$add($button['title'], $button['href'], $txt['lm_cmd_menu']);

			if (!empty($button['sub_buttons']))
				foreach ($button['sub_buttons'] as $child)
				{
					$add($child['title'], $child['href'], $button['title']);

					if (!empty($child['sub_buttons']))
						foreach ($child['sub_buttons'] as $grandchild)
							$add($grandchild['title'], $grandchild['href'], $child['title']);
				}
		}

	// The member's own shortcuts.
	if ($context['user']['is_logged'])
	{
		$add($txt['unread_since_visit'], $scripturl . '?action=unread', $txt['lm_cmd_you']);
		$add($txt['show_unread_replies'], $scripturl . '?action=unreadreplies', $txt['lm_cmd_you']);
		$add($txt['alerts'], $scripturl . '?action=profile;area=showalerts;u=' . $context['user']['id'], $txt['lm_cmd_you']);
		if (!empty($context['allow_pm']))
			$add($txt['pm_short'], $scripturl . '?action=pm', $txt['lm_cmd_you']);
		$add($txt['lm_cmd_look'], $scripturl . '?action=profile;area=theme', $txt['lm_cmd_you']);
	}

	// Admins can reach Lamina's settings from anywhere.
	if (!empty($context['user']['is_admin']) && !empty($settings['theme_id']))
		$add($txt['lm_cmd_settings'], $scripturl . '?action=admin;area=theme;sa=list;th=' . $settings['theme_id'], $txt['lm_cmd_menu']);

	// Every variant, so the look can be changed from anywhere.
	if (template_lm_can_pick_variant())
		foreach ($settings['theme_variants'] as $variant)
			$items[] = array('t' => un_htmlspecialchars(sprintf($txt['lm_cmd_variant'], $txt['lm_variant_' . $variant])), 'u' => $scripturl . '?variant=' . $variant, 'g' => un_htmlspecialchars($txt['lm_variant']), 'v' => $variant);

	addJavaScriptVar('lm_cmd', $smcFunc['json_encode'](array(
		'items' => $items,
		'search' => !empty($context['allow_search']) ? $scripturl . '?action=search2' : '',
		'txt' => array(
			'title' => $txt['lm_cmd_title'],
			'placeholder' => $txt['lm_cmd_placeholder'],
			'search_for' => $txt['lm_cmd_search_for'],
			'none' => $txt['lm_cmd_none'],
			'close' => $txt['lm_cmd_close'],
			'hint' => $txt['lm_cmd_hint'],
			'more' => $txt['lm_more'],
			'details' => $txt['lm_author_details'],
			'quote_more' => $txt['lm_quote_more'],
			'quote_less' => $txt['lm_quote_less'],
			'progress' => $txt['lm_progress'],
			'navigator' => $txt['lm_navigator'],
			'reply' => $txt['lm_ctx_reply'],
			'nav_top' => $txt['lm_nav_top'],
			'nav_bottom' => $txt['lm_nav_bottom'],
			'nav_post' => $txt['lm_nav_post'],
		),
		'topic' => template_lm_topic_data(),
		'theme' => isset($settings['theme_id']) ? (int) $settings['theme_id'] : 0,
		'member' => !empty($context['user']['is_logged']),
	)));
}

/**
 * Lamina: the actions for the page you are on, at the end of the context bar.
 */
function template_lm_context_actions()
{
	global $context, $scripturl, $txt;

	$actions = array();

	if (!empty($context['current_topic']) && !empty($context['can_reply']) && !empty($context['topic_last_message']))
		$actions[] = '<a class="button lm_primary" href="' . $scripturl . '?action=post;topic=' . $context['current_topic'] . '.' . $context['start'] . ';last_msg=' . $context['topic_last_message'] . '">' . $txt['lm_ctx_reply'] . '</a>';
	elseif (empty($context['current_topic']) && !empty($context['current_board']) && !empty($context['can_post_new']))
		$actions[] = '<a class="button lm_primary" href="' . $scripturl . '?action=post;board=' . $context['current_board'] . '.0">' . $txt['lm_ctx_new_topic'] . '</a>';

	if (empty($actions))
		return;

	echo '
				<div class="lm_context_actions">
					', implode('', $actions), '
				</div>';
}

/**
 * Lamina: the dock. A floating shortcut bar for members; the bottom bar on phones.
 */
function template_lm_dock()
{
	global $context, $scripturl, $txt;

	if (!$context['user']['is_logged'])
		return;

	echo '
	<nav class="lm_dock" aria-label="', $txt['lm_dock'], '">
		<a href="', $scripturl, '" class="lm_dock_home', empty($context['current_action']) && empty($context['current_board']) && empty($context['current_topic']) ? ' active' : '', '"><span class="lm_icon lm_i_home" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_home'], '</span></a>
		<a href="', $scripturl, '?action=unread" class="lm_dock_unread', $context['current_action'] == 'unread' ? ' active' : '', '"><span class="lm_icon lm_i_unread" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_unread'], '</span></a>
		<a href="', $scripturl, '?action=unreadreplies" class="lm_dock_replies', $context['current_action'] == 'unreadreplies' ? ' active' : '', '"><span class="lm_icon lm_i_replies" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_replies'], '</span></a>';

	if (!empty($context['current_topic']) && !empty($context['can_reply']) && !empty($context['topic_last_message']))
		echo '
		<a href="', $scripturl, '?action=post;topic=', $context['current_topic'], '.', $context['start'], ';last_msg=', $context['topic_last_message'], '" class="lm_dock_primary"><span class="lm_icon lm_i_reply" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_ctx_reply'], '</span></a>';
	elseif (!empty($context['current_board']) && !empty($context['can_post_new']))
		echo '
		<a href="', $scripturl, '?action=post;board=', $context['current_board'], '.0" class="lm_dock_primary"><span class="lm_icon lm_i_plus" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_ctx_new_topic'], '</span></a>';

	if (!empty($context['allow_pm']))
		echo '
		<a href="', $scripturl, '?action=pm" class="lm_dock_pm', $context['current_action'] == 'pm' ? ' active' : '', '"><span class="lm_icon lm_i_mail" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_messages'], '</span>', !empty($context['user']['unread_messages']) ? '<span class="lm_count">' . $context['user']['unread_messages'] . '</span>' : '', '</a>';

	echo '
		<a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '" class="lm_dock_alerts', !empty($context['self_alerts']) ? ' active' : '', '"><span class="lm_icon lm_i_bell" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_alerts'], '</span>', !empty($context['user']['alerts']) ? '<span class="lm_count">' . $context['user']['alerts'] . '</span>' : '', '</a>
		<button type="button" class="lm_dock_cmd" data-lm-command hidden><span class="lm_icon lm_i_command" aria-hidden="true"></span><span class="lm_dock_label">', $txt['lm_dock_command'], '</span></button>
	</nav>';
}


/**
 * Lamina: can the current visitor choose a variant?
 *
 * @return bool Whether to show the variant picker.
 */
function template_lm_can_pick_variant()
{
	global $settings, $context;

	return !empty($settings['theme_variants']) && count($settings['theme_variants']) > 1 && (empty($settings['disable_user_variant']) || !empty($context['user']['is_admin']));
}

/**
 * Lamina: the variant picker, a row of swatches. Without JavaScript each swatch is a plain link
 * that SMF understands (?variant=); with it, members' choices are also saved to their profile.
 *
 * @param string $class An extra class for where the picker sits.
 */
function template_lm_variants($class = '')
{
	global $settings, $context, $scripturl, $txt;

	if (!template_lm_can_pick_variant())
		return;

	$current = !empty($context['theme_variant']) ? substr($context['theme_variant'], 1) : $settings['theme_variants'][0];

	echo '
		<div class="lm_variants', $class !== '' ? ' ' . $class : '', '" role="group" aria-label="', $txt['lm_variant'], '">';

	foreach ($settings['theme_variants'] as $variant)
		echo '
			<a href="', $scripturl, '?variant=', $variant, '" class="lm_swatch lm_swatch_', $variant, $current == $variant ? ' active' : '', '" data-lm-variant="', $variant, '" title="', $txt['lm_variant_' . $variant], '"', $current == $variant ? ' aria-current="true"' : '', '><span class="lm_sr">', $txt['lm_variant_' . $variant], '</span></a>';

	echo '
		</div>';
}

/**
 * Lamina: what the topic reading aids need - the title, the opening post and the reply link.
 *
 * @return array|null Topic details, or null outside a topic.
 */
function template_lm_topic_data()
{
	global $context, $scripturl, $options;

	if (empty($context['current_topic']) || empty($context['topicinfo']))
		return null;

	$first = !empty($context['topicinfo']['id_first_msg']) ? (int) $context['topicinfo']['id_first_msg'] : 0;

	return array(
		'subject' => isset($context['subject']) ? un_htmlspecialchars(strip_tags($context['subject'])) : '',
		'op' => $first,
		'op_here' => $first && $context['start'] == 0 && empty($options['view_newest_first']),
		'reply' => !empty($context['can_reply']) && !empty($context['topic_last_message']) ? $scripturl . '?action=post;topic=' . $context['current_topic'] . '.' . $context['start'] . ';last_msg=' . $context['topic_last_message'] : '',
	);
}

/**
 * Lamina: the colour bands that open every page without a masthead of its own.
 */
function template_lm_page_strata()
{
	global $context;

	// The board index, boards and topics have mastheads of their own.
	if (empty($context['current_action']))
		return;

	echo '
				<div class="lm_page_strata" aria-hidden="true"><i></i><i></i><i></i><i></i></div>';
}

?>