<?php
/**
 * Prism for SMF 2.1
 *
 * A modern, CSS-driven SMF 2.1 theme: an app-style layout with a side rail,
 * a slim top bar and card-based boards, in six accent colours (theme
 * variants), each with a light and a dark mode. Every icon comes from the
 * default theme; the only script is the light/dark switch and the tablet menu.
 *
 * Based on the SMF 2.1 default theme, copyright Simple Machines and individual
 * contributors, BSD licence (see SMF-LICENSE.txt).
 *
 * @package Prism
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull.
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.1.1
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

	// The accent colours. Each one is css/index_{variant}.css and only sets the accent.
	// (Keep this on one line: SMF reads it straight out of this file for the theme picker.)
	$settings['theme_variants'] = array('indigo', 'teal', 'rose', 'amber', 'violet', 'emerald');

	// Set the following variable to true if this theme requires the optional theme strings file to be loaded.
	// (Ours are in languages/ThemeStrings.{language}.php)
	$settings['require_theme_strings'] = true;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last and the first post on the message index and recent pages.
	$settings['avatars_on_indexes'] = false;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = false;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	// (Prism has them in the top bar.)
	$settings['login_main_menu'] = false;

	// This theme ships no icon images of its own: use the default theme's.
	// (Our own images folder only holds the theme picker thumbnails.)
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
	// SMF loads the accent (index_{variant}.css) at 300, mods come later (3000).
	loadCSSFile('prism.css', array('minimize' => true, 'order_pos' => 2), 'smf_prism');

	// Small-screen tweaks go after the default responsive.css (9000).
	loadCSSFile('prism_responsive.css', array('minimize' => true, 'order_pos' => 9100), 'smf_prism_responsive');

	// The light/dark switch. Loaded in the head (not deferred) so the saved mode
	// is applied before the page paints.
	loadJavaScriptFile('prism.js', array('minimize' => true, 'defer' => false), 'smf_prism');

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
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($settings['prism_default_mode']) && in_array($settings['prism_default_mode'], array('light', 'dark')) ? ' data-mode="' . $settings['prism_default_mode'] . '"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', '>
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
	prism_css();

	// load in any javascript files from mods and themes
	prism_javascript();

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
	// Prism uses the accent colour.
	$prism_accents = array('indigo' => '#5b5bd6', 'teal' => '#0e9488', 'rose' => '#e0457b', 'amber' => '#d97706', 'violet' => '#8b5cf6', 'emerald' => '#16a34a');
	$prism_accent = ltrim(isset($context['theme_variant']) ? $context['theme_variant'] : '', '_');
	echo '
	<meta name="theme-color" content="', isset($prism_accents[$prism_accent]) ? $prism_accents[$prism_accent] : $prism_accents['indigo'], '">';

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
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', !empty($settings['prism_board_list']) ? ' prism_boardlist' : '', '">
<div id="footerfix">';
}

/**
 * Print the stylesheets in groups, so browsers can keep hold of them.
 *
 * SMF joins everything a page uses into one file. A topic uses a few more files than
 * the board index, so visitors end up downloading the whole forum stylesheet again for
 * each kind of page. Here the files every page shares go out as bundles that never
 * change, with whatever else the page needs between them. The order is the same as
 * SMF's, so nothing looks different.
 */
function prism_css()
{
	global $context, $modSettings;

	// Nothing is being joined together, so there is nothing to split up.
	if (empty($modSettings['minimize_files']) || isset($_REQUEST['normalcss']))
	{
		template_css();
		return;
	}

	// Let mods have their say about the full list, once.
	$hook = isset($modSettings['integrate_pre_css_output']) ? $modSettings['integrate_pre_css_output'] : '';
	call_integration_hook('integrate_pre_css_output');
	$modSettings['integrate_pre_css_output'] = '';

	$first = array('smf_index_css', 'smf_prism_css', 'smf_scrollbar_css');
	if (!empty($context['theme_variant']))
		$first[] = 'smf_index' . $context['theme_variant'] . '_css';
	$last = array('smf_responsive_css', 'smf_prism_responsive_css');

	$all = $context['css_files'];
	$groups = array('first' => array(), 'page' => array(), 'last' => array(), 'after' => array());
	foreach ($all as $id => $file)
	{
		if (isset($file['options']['minimize']) && empty($file['options']['minimize']))
			$groups['last'][$id] = $file;
		elseif (in_array($id, $first))
			$groups['first'][$id] = $file;
		elseif (in_array($id, $last))
			$groups['last'][$id] = $file;
		// Something that asked to come after the responsive styles.
		elseif ($file['options']['order_pos'] > 9100)
			$groups['after'][$id] = $file;
		else
			$groups['page'][$id] = $file;
	}

	// Files that aren't joined always come at the very end.
	if (!empty($groups['after']))
		foreach ($groups['last'] as $id => $file)
			if (!in_array($id, $last))
			{
				$groups['after'][$id] = $file;
				unset($groups['last'][$id]);
			}

	// Inline styles come after all of the files.
	$inline = isset($context['css_header']) ? $context['css_header'] : array();
	$context['css_header'] = array();
	$groups = array_filter($groups);
	end($groups);
	$final = key($groups);

	foreach ($groups as $name => $files)
	{
		$context['css_files'] = $files;
		if ($name === $final)
			$context['css_header'] = $inline;
		template_css();
	}

	$context['css_files'] = $all;
	$modSettings['integrate_pre_css_output'] = $hook;
}

/**
 * The same for JavaScript: what every page shares, then what only this page needs.
 */
function prism_javascript()
{
	global $context, $modSettings;

	if (empty($modSettings['minimize_files']))
	{
		template_javascript();
		return;
	}

	$deferred = false;
	$hook = isset($modSettings['integrate_pre_javascript_output']) ? $modSettings['integrate_pre_javascript_output'] : '';
	call_integration_hook('integrate_pre_javascript_output', array(&$deferred));
	$hook_after = isset($modSettings['integrate_pre_javascript_output']) ? $modSettings['integrate_pre_javascript_output'] : $hook;
	$modSettings['integrate_pre_javascript_output'] = '';

	$all = $context['javascript_files'];
	$shared = array_intersect_key($all, array_flip(array('smf_jquery_js', 'smf_jquery_plugins_js', 'smf_jquery_scrollbar_js', 'smf_script_js', 'smf_theme_js', 'smf_prism_js')));
	$page = array_diff_key($all, $shared);

	// Variables come first, and inline code last, in case it relies on the page's own files.
	$vars = $context['javascript_vars'];
	$inline = $context['javascript_inline'];

	$context['javascript_files'] = $shared;
	$context['javascript_inline']['standard'] = array();
	template_javascript();

	$context['javascript_files'] = $page;
	$context['javascript_vars'] = array();
	$context['javascript_inline'] = $inline;
	template_javascript();

	$context['javascript_files'] = $all;
	$context['javascript_vars'] = $vars;
	$modSettings['integrate_pre_javascript_output'] = $hook_after;
}

/**
 * The upper part of the main template layer. This is the stuff that shows above the main forum content.
 * In Prism that is the side rail and the top bar.
 */
function template_body_above()
{
	global $context, $settings, $scripturl, $txt;

	echo '
	<div id="prism_app">';

	// The side rail: brand, main menu, the member card.
	echo '
		<aside id="prism_rail">
			<div class="prism_brand">
				<a id="top" href="', $scripturl, '">';

	if (empty($context['header_logo_url_html_safe']))
		echo '
					<span class="prism_logo" aria-hidden="true">', prism_initial($context['forum_name_html_safe']), '</span>
					<span class="prism_name">', $context['forum_name_html_safe'], '</span>';
	else
		echo '
					<img class="prism_logo_img" src="', $context['header_logo_url_html_safe'], '" alt="', $context['forum_name_html_safe'], '">';

	echo '
				</a>', empty($settings['site_slogan']) ? '' : '
				<p id="siteslogan">' . $settings['site_slogan'] . '</p>', '
			</div>
			<nav id="main_menu" aria-label="', $txt['prism_main_nav'], '" data-more="', $txt['prism_more'], '">
				<div id="mobile_user_menu" class="popup_container">
					<div class="popup_window description">
						<div class="popup_heading">', $txt['mobile_user_menu'], '
							<a href="javascript:void(0);" class="main_icons hide_popup"></a>
						</div>
						', template_menu(), '
					</div>
				</div>
			</nav>';

	template_prism_membercard();

	echo '
		</aside><!-- #prism_rail -->';

	// The main column: top bar, news, linktree, content.
	echo '
		<div id="prism_main">
			<header id="prism_topbar">
				<a class="mobile_user_menu" title="', $txt['mobile_user_menu'], '">
					<span class="menu_icon"></span>
					<span class="text_menu">', $txt['mobile_user_menu'], '</span>
				</a>';

	template_prism_search();

	echo '
				<div class="prism_actions">';

	template_prism_useractions();

	echo '
					<button type="button" class="prism_mode" title="', $txt['prism_mode_toggle'], '" aria-label="', $txt['prism_mode_toggle'], '"><span class="prism_mode_icon" aria-hidden="true"></span></button>
				</div>
			</header><!-- #prism_topbar -->';

	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
			<div class="prism_news">
				<h2>', $txt['news'], '</h2>
				<p>', $context['random_news_line'], '</p>
			</div>';

	echo '
			<div id="wrapper">
				<div id="upper_section">';

	theme_linktree();

	echo '
				</div><!-- #upper_section -->
				<div id="content_section">
					<div id="main_content_section">';
}

/**
 * First letter of a (possibly HTML-escaped) name, for the CSS logo and avatar badges.
 *
 * @param string $name The name
 * @return string An escaped single character
 */
function prism_initial($name)
{
	$name = trim(html_entity_decode($name, ENT_QUOTES, 'UTF-8'));

	if ($name === '')
		return '';

	$first = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);

	return htmlspecialchars($first, ENT_QUOTES, 'UTF-8');
}

/**
 * The member card at the foot of the side rail: avatar, name, unread links, time.
 */
function template_prism_membercard()
{
	global $context, $scripturl, $txt, $maintenance;

	echo '
			<div class="prism_member">';

	if ($context['user']['is_logged'])
	{
		echo '
				<a class="prism_avatar" href="', $scripturl, '?action=profile">';

		if (!empty($context['user']['avatar']['href']))
			echo '<img src="', $context['user']['avatar']['href'], '" alt="">';
		else
			echo '<span class="prism_initial" aria-hidden="true">', prism_initial($context['user']['name']), '</span>';

		echo '</a>
				<div class="prism_member_text">
					<strong class="prism_member_name">', $context['user']['name'], '</strong>
					<ul class="prism_member_links">
						<li><a href="', $scripturl, '?action=unread" title="', $txt['unread_since_visit'], '">', $txt['view_unread_category'], '</a></li>
						<li><a href="', $scripturl, '?action=unreadreplies" title="', $txt['show_unread_replies'], '">', $txt['unread_replies'], '</a></li>
					</ul>
				</div>';
	}
	elseif (empty($maintenance))
		echo '
				<span class="prism_avatar"><span class="prism_initial prism_guest" aria-hidden="true"></span></span>
				<div class="prism_member_text">
					<strong class="prism_member_name">', sprintf($txt['welcome_to_forum'], $context['forum_name_html_safe']), '</strong>
				</div>';
	else
		echo '
				<div class="prism_member_text">
					<p>', sprintf($txt['welcome_guest'], $context['forum_name_html_safe'], $scripturl . '?action=login', 'return true;'), '</p>
				</div>';

	echo '
				<time datetime="', smf_gmstrftime('%FT%TZ'), '">', $context['current_time'], '</time>
			</div><!-- .prism_member -->';
}

/**
 * The search pill in the top bar.
 */
function template_prism_search()
{
	global $context, $scripturl, $txt, $modSettings;

	if (!$context['allow_search'])
		return;

	echo '
				<form id="search_form" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
					<span class="prism_search_icon" aria-hidden="true"></span>
					<input type="search" name="search" value="" placeholder="', $txt['prism_search_placeholder'], '" aria-label="', $txt['search'], '">';

	$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

	echo '
					<select name="search_selection" aria-label="', $txt['prism_search_where'], '">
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

	if (!empty($modSettings['userLanguage']) && !empty($context['languages']) && count($context['languages']) > 1)
	{
		echo '
				<form id="languages_form" method="get">
					<select id="language_select" name="language" onchange="this.form.submit()" aria-label="', $txt['prism_language'], '">';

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
 * Profile / PM / alerts icon buttons (or login / sign up) on the right of the top bar.
 */
function template_prism_useractions()
{
	global $context, $settings, $scripturl, $txt, $maintenance;

	if ($context['user']['is_logged'])
	{
		echo '
					<ul id="top_info">';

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
							<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top" title="', $txt['profile'], '">';

		if (!empty($context['user']['avatar']['href']))
			echo '<img class="prism_topavatar" src="', $context['user']['avatar']['href'], '" alt="">';
		else
			echo '<span class="prism_topavatar prism_initial" aria-hidden="true">', prism_initial($context['user']['name']), '</span>';

		echo '
								<span class="textmenu">', $txt['profile'], '</span>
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

		echo '
					</ul>';
	}
	elseif (empty($maintenance))
	{
		echo '
					<ul id="top_info" class="prism_guestbuttons">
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
 * The stuff shown immediately below the main content, including the footer
 */
function template_body_below()
{
	global $context, $txt, $scripturl, $modSettings;

	echo '
					</div><!-- #main_content_section -->
				</div><!-- #content_section -->
			</div><!-- #wrapper -->';

	echo '
			<footer id="footer">
				<div class="inner_wrap">
					<ul>
						<li class="copyright">', theme_copyright(), '</li>
						<li class="prism_footlinks">
							<a href="', $scripturl, '?action=help">', $txt['help'], '</a>', (!empty($modSettings['requireAgreement'])) ? '
							<a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', '
							<a href="#top" class="prism_goup">', $txt['go_up'], '</a>
						</li>
					</ul>
					<p class="prism_credit">', $txt['prism_credit'], '</p>';

	if ($context['show_load_time'])
		echo '
					<p class="prism_loadtime">', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
				</div>
			</footer><!-- #footer -->
		</div><!-- #prism_main -->
	</div><!-- #prism_app -->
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
	if (!empty($settings['prism_home_url']) && isset($menu_buttons['home']))
	{
		$menu_buttons['home']['title'] = $txt['prism_forum'];
		$menu_buttons = array_merge(array(
			'prism_site' => array(
				'title' => $txt['prism_site_home'],
				'href' => htmlspecialchars($settings['prism_home_url'], ENT_QUOTES, 'UTF-8', false),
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
