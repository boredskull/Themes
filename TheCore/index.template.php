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
 * The Core, an SMF 2.1 theme by BoredSkull (https://boredskull.net).
 * Based on SMF's default template above. BoredSkull's changes are
 * Copyright (c) 2026 BoredSkull, ISC licence (see LICENSE.txt).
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

	// The Core uses the images from SMF's default theme.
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

	the_core_load_assets();

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', the_core_root_attributes(), '>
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
	<meta name="theme-color" content="#355d80">';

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

	// The same order as the original Core: title, greeting, welcome panel, news and search, then the tabs.
	echo '
	<a class="tc_skip" href="#main_content_section">', $txt['tc_skip'], '</a>
	<div id="core_frame">
		<div id="header">
			<h1 class="forumtitle">
				<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
			</h1>';

	if (!empty($settings['site_slogan']))
		echo '
			<div id="siteslogan">', $settings['site_slogan'], '</div>';
	elseif (!empty($settings['tc_smf_logo']))
		echo '
			<img id="smflogo" src="', $settings['images_url'], '/smflogo.svg" alt="Simple Machines Forum" title="Simple Machines Forum">';

	echo '
		</div><!-- #header -->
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


		echo '<span class="textmenu">', $txt['tc_hello'], ' <strong>', $context['user']['name'], '</strong></span></a>
					<div id="profile_menu" class="top_menu"></div>
				</li>';

		// As in Core, messages and alerts are tabs in the main menu. See the_core_menu().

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
				<li class="welcome">', $txt['hello_guest'], ' <strong>', $txt['guest'], '</strong></li>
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

	echo '
				<time id="core_time" datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time>';

	if (empty($settings['tc_no_customizer']))
		echo '
				<button type="button" id="tc_appearance" class="tc_appearance" aria-haspopup="dialog" hidden><span class="tc_icon tc_palette" aria-hidden="true"></span> <span class="tc_label">', $txt['tc_appearance'], '</span></button>';

	echo '
				<button type="button" id="core_shrink" aria-controls="user_section news_section" aria-label="', $txt['tc_fold'], '" title="', $txt['tc_fold'], '" hidden></button>
			</div><!-- .inner_wrap -->
		</div><!-- #top_section -->';

	if ($context['user']['is_logged'])
	{
		echo '
		<div id="user_section">';

		// Only members who have picked an avatar get a picture here.
		if (!empty($context['user']['avatar']['image']) && basename($context['user']['avatar']['href']) !== 'default.png')
			echo '
			<div id="myavatar">', $context['user']['avatar']['image'], '</div>';

		echo '
			<ul class="unread_links">
				<li><a href="', $scripturl, '?action=unread">', $txt['unread_since_visit'], '</a></li>
				<li><a href="', $scripturl, '?action=unreadreplies">', $txt['show_unread_replies'], '</a></li>';

		// Anything new is mentioned here too, because the tabs are folded away on phones.
		if ($context['allow_pm'] && !empty($context['user']['unread_messages']))
			echo '
				<li><a href="', $scripturl, '?action=pm">', $txt['pm_short'], '</a> <span class="amt">', $context['user']['unread_messages'], '</span></li>';

		if (!empty($context['user']['alerts']))
			echo '
				<li><a href="', $scripturl, '?action=profile;area=showalerts;u=', $context['user']['id'], '">', $txt['alerts'], '</a> <span class="amt">', $context['user']['alerts'], '</span></li>';

		// How long they've spent here, as Core always showed. Days and hours only when there are some.
		$time = $context['user']['total_time_logged_in'];
		echo '
				<li>', $txt['tc_time_online'], ' ', !empty($time['days']) ? $time['days'] . $txt['total_time_logged_days'] : '', !empty($time['hours']) ? $time['hours'] . $txt['total_time_logged_hours'] : '', $time['minutes'], $txt['total_time_logged_minutes'], '.</li>';

		echo '
			</ul>
		</div><!-- #user_section -->';
	}
	elseif (empty($maintenance) && !in_array($context['current_action'], array('login', 'login2', 'logintfa', 'signup', 'signup2', 'reminder', 'activate')))
		template_core_quicklogin();

	echo '
		<div id="news_section">';

	// Show a random news item? (or you could pick one from news_lines...)
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
			<div class="news"><strong>', $txt['news'], ':</strong> ', $context['random_news_line'], '</div>';

	if ($context['allow_search'])
	{
		echo '
			<form id="search_form" class="floatright" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '">
				<a href="', $scripturl, '?action=search" class="tc_find" title="', $txt['search_advanced'], '" aria-label="', $txt['search_advanced'], '"></a>
				<input type="search" name="search" value="" aria-label="', $txt['search'], '">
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
			</form>';
	}


	echo '
		</div><!-- #news_section -->
	</div><!-- #core_frame -->
	<div id="wrapper">
		<div id="upper_section">
			<div id="inner_section">';
	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// Load mobile menu here
	the_core_menu();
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

	theme_linktree();

	echo '
			</div><!-- #inner_section -->
		</div><!-- #upper_section -->
		<div id="content_section">
			<div id="main_content_section" tabindex="-1">';

	// Core's bar on top of a topic's posts. The stylesheet moves it down to them.
	if (!empty($context['current_topic']) && empty($context['current_action']) && isset($context['num_views']))
		echo '
				<div id="tc_topic_bar"><span>', $txt['author'], '</span> <span>', sprintf($txt['tc_topic_bar'], $context['subject'], $context['num_views']), '</span></div>';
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

	template_core_controls();

	// Show the footer with copyright, terms and help links.
	echo '
	<div id="footer">
		<div class="inner_wrap">';

	// There is now a global "Go to top" link at the right.
	echo '
		<ul>
			<li class="floatright"><a href="', $scripturl, '?action=help">', $txt['help'], '</a> ', (!empty($modSettings['requireAgreement'])) ? '| <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' | <a href="#top_section">', $txt['go_up'], ' &#9650;</a></li>
			<li class="copyright">', theme_copyright(), '</li>
			<li class="tc_credit">', sprintf($txt['tc_credit'], 'https://boredskull.net'), '</li>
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
 * Load the theme's stylesheet and scripts through SMF, so they are minified along with SMF's own.
 */
function the_core_load_assets()
{
	global $settings;

	loadCSSFile('the-core.css', array('force_current' => true, 'order_pos' => 9500), 'the_core');
	loadJavaScriptFile('the_core.js', array('force_current' => true, 'defer' => true, 'minimize' => true), 'the_core');

	// This one has to run before the page is drawn.
	loadJavaScriptFile('the_core_boot.js', array('force_current' => true, 'minimize' => true), 'the_core_boot');

	// The stylesheet already has the standard accent colour.
	if (the_core_accent() !== '#476c8e')
		addInlineCss(':root { --tc-accent: ' . the_core_accent() . '; }');
}

/**
 * Add the tabs the original Core had that SMF 2.1's menu doesn't: help, profile and messages, and with them alerts.
 */
function the_core_menu()
{
	global $context, $scripturl, $txt;

	$help = array(
		'help' => array(
			'title' => $txt['help'],
			'href' => $scripturl . '?action=help',
			'active_button' => $context['current_action'] === 'help',
			'icon' => '<span class="main_icons help"></span>',
		),
	);

	$member = array();
	if ($context['user']['is_logged'])
	{
		$member['profile'] = array(
			'title' => $txt['profile'],
			'href' => $scripturl . '?action=profile',
			'active_button' => !empty($context['self_profile']),
			'icon' => '<span class="main_icons profile"></span>',
		);

		if ($context['allow_pm'])
			$member['pm'] = array(
				'title' => $txt['pm_short'],
				'href' => $scripturl . '?action=pm',
				'active_button' => !empty($context['self_pm']),
				'icon' => '<span class="main_icons inbox"></span>',
				'amt' => $context['user']['unread_messages'],
			);

		$member['alerts'] = array(
			'title' => $txt['alerts'],
			'href' => $scripturl . '?action=profile;area=showalerts;u=' . $context['user']['id'],
			'active_button' => !empty($context['self_alerts']),
			'icon' => '<span class="main_icons alerts"></span>',
			'amt' => $context['user']['alerts'],
		);
	}

	// Help goes after home. The member's own tabs go after the admin ones.
	$buttons = array();
	foreach ($context['menu_buttons'] as $key => $button)
	{
		if ($key === 'home')
		{
			if ($help['help']['active_button'])
				$button['active_button'] = false;

			$buttons += array($key => $button) + $help;
			continue;
		}

		if ($member && !in_array($key, array('search', 'admin', 'moderate')))
		{
			$buttons += $member;
			$member = array();
		}

		$buttons[$key] = $button;
	}

	$context['menu_buttons'] = $buttons + $member;
}

/**
 * The accent colour from the theme settings, or the original Core blue if that isn't a valid colour.
 *
 * @return string A six-digit hex colour
 */
function the_core_accent()
{
	global $settings;

	$colour = isset($settings['tc_colour']) ? strtolower(trim($settings['tc_colour'])) : '';

	return preg_match('/^#[0-9a-f]{6}$/D', $colour) ? $colour : '#476c8e';
}

/**
 * The forum's default appearance, as attributes for the html element. The stylesheet and scripts read these.
 *
 * @return string The attributes, starting with a space
 */
function the_core_root_attributes()
{
	global $settings, $scripturl;

	$choices = array(
		'mode' => array('light', 'dark', 'auto'),
		'density' => array('comfortable', 'compact'),
		'width' => array('standard', 'wide'),
		'layout' => array('list', 'cards'),
	);

	$attributes = the_core_accent() !== '#476c8e' ? ' data-tc-tinted' : '';
	foreach ($choices as $name => $allowed)
	{
		$value = isset($settings['tc_' . $name]) && in_array($settings['tc_' . $name], $allowed, true) ? $settings['tc_' . $name] : $allowed[0];
		$attributes .= ' data-tc-' . $name . '="' . $value . '"';
	}

	// Saved choices are kept apart for each forum and theme on the same domain.
	$attributes .= ' data-tc-key="the_core_' . substr(md5($scripturl . $settings['theme_id']), 0, 12) . '"';

	// Only there when visitors can choose their own appearance.
	if (empty($settings['tc_no_customizer']))
		$attributes .= ' data-tc-colour="' . the_core_accent() . '"';

	return $attributes;
}

/**
 * The appearance panel, the board search (on the board index only) and the back to top button.
 */
function template_core_controls()
{
	global $settings, $context, $txt;

	if (empty($settings['tc_no_customizer']))
	{
		$swatches = array(
			'steel' => '#476c8e',
			'ocean' => '#087f86',
			'amethyst' => '#8054a9',
			'ruby' => '#ac3e5a',
			'forest' => '#367b57',
			'amber' => '#a76718',
		);
		$selects = array(
			'mode' => array('light', 'dark', 'auto'),
			'density' => array('comfortable', 'compact'),
			'width' => array('standard', 'wide'),
			'layout' => array('list', 'cards'),
		);

		echo '
	<dialog id="tc_panel" class="tc_panel" aria-labelledby="tc_panel_title">
		<div class="tc_panel_header">
			<h2 id="tc_panel_title"><span class="tc_icon tc_palette" aria-hidden="true"></span>', $txt['tc_appearance'], '</h2>
			<button type="button" id="tc_close" class="tc_button" aria-label="', $txt['tc_close'], '"><span class="tc_icon tc_xmark" aria-hidden="true"></span></button>
		</div>
		<div class="tc_panel_body">
			<fieldset>
				<legend>', $txt['tc_colour'], '</legend>
				<div class="tc_swatches">';

		foreach ($swatches as $name => $colour)
			echo '
					<button type="button" class="tc_swatch tc_', $name, '" data-tc-swatch="', $colour, '" title="', $txt['tc_' . $name], '" aria-label="', $txt['tc_' . $name], '" aria-pressed="false"><span class="tc_icon tc_check" aria-hidden="true"></span></button>';

		echo '
				</div>
				<label class="tc_field">', $txt['tc_custom'], ' <input name="colour" type="color"></label>
			</fieldset>';

		foreach ($selects as $name => $options)
		{
			echo '
			<label class="tc_field">', $txt['tc_' . $name], '
				<select name="', $name, '">';

			foreach ($options as $option)
				echo '
					<option value="', $option, '">', $txt['tc_' . $option], '</option>';

			echo '
				</select>
			</label>';
		}

		echo '
			<label class="tc_field">', $txt['tc_sticky'], ' <input name="sticky" type="checkbox"></label>
			<label class="tc_field">', $txt['tc_motion'], ' <input name="motion" type="checkbox"></label>
			<p class="tc_note">', $txt['tc_local'], '</p>
			<button type="button" id="tc_reset" class="button">', $txt['tc_reset'], '</button>
		</div>
	</dialog>';
	}

	// This function only exists when SMF has loaded the board index.
	if (!empty($settings['tc_board_search']) && function_exists('template_boardindex_outer_above'))
	{
		echo '
	<template id="tc_board_tools">
		<div class="tc_board_tools">
			<label class="tc_board_search"><span class="tc_icon tc_search" aria-hidden="true"></span><span class="tc_sr">', $txt['tc_filter'], '</span><input type="search" placeholder="', $txt['tc_filter'], '" autocomplete="off"></label>';

		if ($context['user']['is_logged'])
			echo '
			<label class="tc_unread"><input type="checkbox"> ', $txt['tc_unread'], '</label>';

		echo '
			<button type="button" class="button">', $txt['tc_filter_clear'], '</button>
		</div>
		<p class="tc_filter_empty" role="status" hidden>', $txt['tc_filter_empty'], '</p>
	</template>';
	}

	echo '
	<button type="button" id="tc_top" class="tc_button tc_top" aria-label="', $txt['go_up'], '" hidden><span class="tc_icon tc_up" aria-hidden="true"></span></button>';
}

/**
 * The original Core's login form for guests, using SMF 2.1's own security checks.
 */
function template_core_quicklogin()
{
	global $context, $scripturl, $txt, $modSettings;

	echo '
		<div id="user_section">
			<form id="guest_form" action="', $scripturl, '?action=login2;quicklogin" method="post" accept-charset="', $context['character_set'], '">
				<p>', sprintf($txt[$context['can_register'] ? 'welcome_guest_register' : 'welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return reqOverlayDiv(this.href, ' . JavaScriptEscape($txt['login']) . ', \'login\');', $scripturl . '?action=signup'), '</p>';

	// SMF doesn't keep a session for somebody's very first page view, so the form can only work from their next one.
	if (empty($_COOKIE))
	{
		echo '
			</form>
		</div><!-- #user_section -->';

		return;
	}

	if (empty($context['login_token']))
		createToken('login');

	$lengths = array(60 => 'one_hour', 1440 => 'one_day', 10080 => 'one_week', 43200 => 'one_month', 3153600 => 'forever');
	$default = isset($lengths[$modSettings['cookieTime']]) ? $modSettings['cookieTime'] : 3153600;

	echo '
				<div class="tc_login">
					<input type="text" name="user" placeholder="', $txt['username'], '" aria-label="', $txt['username'], '" autocomplete="username" required>
					<input type="password" name="passwrd" placeholder="', $txt['password'], '" aria-label="', $txt['password'], '" autocomplete="current-password" required>
					<select name="cookielength" aria-label="', $txt['tc_login_length'], '">';

	foreach ($lengths as $minutes => $label)
		echo '
						<option value="', $minutes, '"', $minutes == $default ? ' selected' : '', '>', $txt[$label], '</option>';

	echo '
					</select>
					<input type="submit" value="', $txt['login'], '" class="button">
				</div>
				<input type="hidden" name="', $context['session_var'], '" value="', $context['session_id'], '">
				<input type="hidden" name="', $context['login_token_var'], '" value="', $context['login_token'], '">
			</form>
		</div><!-- #user_section -->';
}

?>