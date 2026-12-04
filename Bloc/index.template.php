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
 * @version 1.0.0
 */

/**
 * Initialize the template... mainly little settings.
 */
function template_init()
{
	global $settings, $txt;

	// The version this template/theme is for.
	$settings['theme_version'] = '2.1';

	// The colours, named after Bloc's classic themes. Each one is css/index_{variant}.css.
	// (Keep this on one line: SMF reads it straight out of this file for the theme picker.)
	$settings['theme_variants'] = array('neptune', 'helios', 'juno', 'apollo', 'themis', 'mercury');

	// We keep our extra strings in languages/ThemeStrings.{language}.php
	$settings['require_theme_strings'] = true;

	$settings['avatars_on_indexes'] = false;
	$settings['avatars_on_boardIndex'] = false;

	// Login and register live in the header pod, not the main menu.
	$settings['login_main_menu'] = false;

	// This theme ships no icon images of its own: use the default theme's.
	// (Our own images folder only holds the theme picker thumbnails.)
	if (!empty($settings['default_images_url']))
	{
		$settings['images_url'] = $settings['default_images_url'];
		$settings['actual_images_url'] = $settings['default_images_url'];
	}

	// Page index formatting.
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

	// Tint the browser bar with the colour's main tone.
	$bloc_colours = array('helios' => '#e8a317', 'neptune' => '#1e88c7', 'juno' => '#d94f8a', 'apollo' => '#3fa34d', 'themis' => '#7e57c2', 'mercury' => '#8c99a6');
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
				<button type="button" class="bloc_mode" role="switch" aria-label="', $txt['bloc_mode_toggle'], '" title="', $txt['bloc_mode_toggle'], '">
					<span class="bloc_mode_track" aria-hidden="true"><span class="bloc_mode_knob"></span></span>
				</button>
			</div>
		</header><!-- #header -->';

	// The gel menu strip with the search pill.
	echo '
		<div id="bloc_nav">
			<a class="mobile_user_menu">
				<span class="menu_icon"></span>
				<span class="text_menu">', $txt['mobile_user_menu'], '</span>
			</a>
			<nav id="main_menu" aria-label="', $txt['bloc_main_nav'], '">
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

	if ($context['user']['is_logged'])
	{
		echo '
				<ul id="top_info">
					<li>
						<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']['href']))
			echo '<img class="bloc_avatar_sm" src="', $context['user']['avatar']['href'], '" alt="">';
		else
			echo '<span class="bloc_avatar_sm bloc_initial" aria-hidden="true">', bloc_initial($context['user']['name']), '</span>';

		echo '
							<span class="textmenu">', $context['user']['name'], '</span>
						</a>
						<div id="profile_menu" class="top_menu"></div>
					</li>';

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

		echo '
				</ul>';
	}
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

		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
				<select name="search_selection" aria-label="', $txt['bloc_search_where'], '">
					<option value="all"', ($selected == 'all' ? ' selected' : ''), '>', $txt['search_entireforum'], ' </option>';

		if (!empty($context['current_topic']))
			echo '
					<option value="topic"', ($selected == 'current_topic' ? ' selected' : ''), '>', $txt['search_thistopic'], '</option>';

		if (!empty($context['current_board']))
			echo '
					<option value="board"', ($selected == 'current_board' ? ' selected' : ''), '>', $txt['search_thisboard'], '</option>';

		if (!empty($context['allow_memberlist']))
			echo '
					<option value="members"', ($selected == 'members' ? ' selected' : ''), '>', $txt['search_members'], ' </option>';

		echo '
				</select>';

		if (!empty($context['current_topic']))
			echo '
				<input type="hidden" name="sd_topic" value="', $context['current_topic'], '">';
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

		if (!empty($context['user']['avatar']['href']))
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

	// the "extra home button" (carried over from padexx's themes): if a site URL is set, it becomes the first
	// tab and the normal Home tab is renamed to "Forum".
	if (!empty($settings['bloc_home_url']) && isset($menu_buttons['home']))
	{
		$menu_buttons['home']['title'] = $txt['bloc_forum'];
		$menu_buttons = array_merge(array(
			'bloc_site' => array(
				'title' => $txt['bloc_site_home'],
				'href' => $settings['bloc_home_url'],
				'icon' => '<span class="main_icons home"></span>',
				'active_button' => false,
				'sub_buttons' => array(),
			),
		), $menu_buttons);
	}

	echo '
					<ul class="dropmenu menu_nav">';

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