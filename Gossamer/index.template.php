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
 * Gossamer for SMF 2.1 - based on the SMF default index template.
 * SMF's stock comments are kept so that mods can still find them.
 *
 * @package Gossamer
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
	$settings['avatars_on_indexes'] = false;

	// Set the following variable to true if this theme wants to display the avatar of the user that posted the last post on the board index.
	$settings['avatars_on_boardIndex'] = true;

	// Set the following variable to true if this theme wants to display the login and register buttons in the main forum menu.
	$settings['login_main_menu'] = false;

	// Gossamer ships only its own drawings, so the other images come from SMF's default theme.
	$settings['images_url'] = $settings['default_images_url'];

	// The four silks. Each one is css/index_{variant}.css, and each has a light and a dark side.
	$settings['theme_variants'] = array('dew', 'heather', 'rowan', 'skylark');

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

	template_gs_assets();

	// Show right to left, the language code, and the character set for ease of translating.
	echo '<!DOCTYPE html>
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', template_gs_root(), '>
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
	<meta name="theme-color" content="#ffffff">';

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
	global $context, $settings, $scripturl, $txt;

	echo '
	<a class="gs_skip" href="#main_content_section">', $txt['gs_skip'], '</a>';

	// Wrapper div now echoes permanently for better layout options. h1 a is now target for "Go up" links.
	echo '
	<div id="top_section">
		<div class="inner_wrap">';

	echo '
	<div id="header">
		<h1 class="forumtitle">
			<a id="top" href="', $scripturl, '">', template_gs_mark(), empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
		</h1>', !empty($settings['site_slogan']) ? '
		<div id="siteslogan">' . $settings['site_slogan'] . '</div>' : '', '
	</div>';

	template_gs_top_links();

	echo '
			<div class="gs_tools">';

	template_gs_languages();

	if ($context['allow_search'])
		template_gs_search();

	echo '
			</div>
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->';

	// Show the menu here, according to the menu sub template, followed by the navigation tree.
	// Load mobile menu here
	echo '
	<div class="gs_bar">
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
	</div><!-- .gs_bar -->
	<div id="wrapper">';

	template_gs_rail();

	// The main content should go here.
	echo '
		<div id="content_section">
			<div id="main_content_section">';

	theme_linktree();

	template_gs_hero();

	// Show a random news item? (or you could pick one from news_lines...)
	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
					<div class="news">
						<h2>', $txt['gs_news'], '</h2>
						<p>', $context['random_news_line'], '</p>
					</div>';
}

/**
 * The stuff shown immediately below the main content, including the footer
 */
function template_body_below()
{
	global $context, $settings, $txt, $scripturl, $modSettings;

	echo '
			</div><!-- #main_content_section -->
		</div><!-- #content_section -->
	</div><!-- #wrapper -->';

	template_gs_social();

	echo '
</div><!-- #footerfix -->';

	// Show the footer with copyright, terms and help links.
	echo '
	<div id="footer">
		<div class="inner_wrap">
		<span class="gs_winged_skull" aria-hidden="true"></span>';

	template_gs_footer_menu();

	// There is now a global "Go to top" link at the right.
	echo '
		<ul>
			<li class="floatright"><a href="', $scripturl, '?action=help">', $txt['help'], '</a> ', (!empty($modSettings['requireAgreement'])) ? '| <a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a>' : '', ' | <a href="#top_section">', $txt['go_up'], ' &#9650;</a></li>
			<li class="copyright">', theme_copyright(), '</li>
			<li class="gs_copyright">', sprintf($txt['gs_copyright'], date('Y') > 2026 ? '2026-' . date('Y') : '2026'), '</li>
		</ul>';

	// Show the load time?
	if ($context['show_load_time'])
		echo '
		<p>', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</div><!-- #footer -->';

	// The skull on a thread: it comes down as you read, and climbs back up when you press it.
	if (template_gs_skull_on())
		echo '
	<a class="gs_dangler" href="#top_section" aria-label="', $txt['go_up'], '"><span class="gs_dangler_skull" aria-hidden="true"></span></a>';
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
 * Gossamer: the theme's own CSS and JavaScript, and what the script needs to know.
 */
function template_gs_assets()
{
	global $context, $settings, $txt, $smcFunc;

	loadCSSFile('fontawesome.min.css', array('minimize' => false, 'order_pos' => 2), 'gs_fontawesome');
	loadCSSFile('gossamer.css', array('minimize' => true, 'order_pos' => 9500), 'gs_gossamer');

	// The first script runs before anything is drawn, so nothing changes colour or shape as the page loads.
	loadJavaScriptFile('gossamer_boot.js', array('defer' => false, 'minimize' => true), 'gs_boot');
	loadJavaScriptFile('gossamer.js', array('defer' => true, 'minimize' => true), 'gs_script');

	addJavaScriptVar('gs_data', $smcFunc['json_encode'](array(
		'member' => !empty($context['user']['is_logged']),
		'theme' => isset($settings['theme_id']) ? (int) $settings['theme_id'] : 0,
		'more' => $txt['gs_more'],
	)));

	// The admin's own icon colour and picture go into the stylesheet, not into the markup.
	if (!empty($settings['ft_icon_color']) && preg_match('~^#?([0-9a-f]{3,8})\b~i', trim($settings['ft_icon_color']), $match))
		addInlineCss('.gs_title_icon { color: #' . $match[1] . '; }');

	if (!empty($settings['hero_img']) && template_gs_hero_on())
		addInlineCss('.gs_hero { background-image: linear-gradient(rgb(10 16 20 / 0.3), rgb(10 16 20 / 0.55)), url("' . strtr(un_htmlspecialchars($settings['hero_img']), array('"' => '%22', '\\' => '', "\n" => '', '<' => '%3C', '>' => '%3E')) . '"); }');
}

/**
 * Gossamer: the member's saved choices, as attributes on the html element. Guests' choices are kept in their browser.
 *
 * @return string The attributes, with a leading space.
 */
function template_gs_root()
{
	global $context, $options, $settings;

	$mode = !empty($options['gs_mode']) && in_array($options['gs_mode'], array('light', 'dark', 'auto')) ? $options['gs_mode'] : 'light';
	$density = !empty($options['gs_density']) && $options['gs_density'] == 'snug' ? 'snug' : 'airy';
	$boards = !empty($options['gs_boards']) && $options['gs_boards'] == 'strands' ? 'strands' : 'cards';

	return ' data-gs-member="' . (int) $context['user']['is_logged'] . '" data-gs-mode="' . $mode . '"' . ($mode == 'dark' ? ' data-gs-tone="dark"' : '') . ' data-gs-density="' . $density . '" data-gs-boards="' . $boards . '" data-gs-details="' . (empty($settings['gs_fold_boards']) ? 'open' : 'folded') . '"';
}

/**
 * Gossamer: what goes before the forum name - the admin's own icon, or a swallow or a wing. A logo image stands alone.
 *
 * @return string The mark, or nothing.
 */
function template_gs_mark()
{
	global $context, $settings;

	if (!empty($settings['ft_icon']))
		return '<span class="gs_title_icon" aria-hidden="true">' . un_htmlspecialchars($settings['ft_icon']) . '</span>';

	$mark = !empty($settings['gs_mark']) ? $settings['gs_mark'] : 'swallow';

	if ($mark == 'none' || !empty($context['header_logo_url_html_safe']))
		return '';

	return '<span class="gs_mark' . ($mark == 'wing' ? ' gs_mark_wing' : '') . '" aria-hidden="true"></span>';
}

/**
 * Gossamer: up to six links of the admin's own beside the forum name. The last two open in a new tab.
 */
function template_gs_top_links()
{
	global $settings;

	$links = '';
	for ($i = 1; $i <= 6; $i++)
		if (!empty($settings['top_link_name_' . $i]) && !empty($settings['top_link_' . $i]))
			$links .= '
				<li><a href="' . $settings['top_link_' . $i] . '"' . ($i > 4 ? ' target="_blank" rel="noopener"' : '') . '>' . $settings['top_link_name_' . $i] . '</a></li>';

	if ($links !== '')
		echo '
			<ul class="gs_top_links">', $links, '
			</ul>';
}

/**
 * Gossamer: the language picker, for forums with more than one language.
 */
function template_gs_languages()
{
	global $context, $modSettings, $txt;

	if (empty($modSettings['userLanguage']) || empty($context['languages']) || count($context['languages']) < 2)
		return;

	echo '
			<form id="languages_form" method="get">
				<select id="language_select" name="language" aria-label="', $txt['gs_language'], '" onchange="this.form.submit()">';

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

/**
 * Gossamer: the quick search. It looks in the topic or board you are in, or everywhere.
 */
function template_gs_search()
{
	global $context, $scripturl, $txt;

	echo '
			<form id="search_form" action="', $scripturl, '?action=search2" method="post" accept-charset="', $context['character_set'], '" role="search">
				<input type="search" name="search" value="" placeholder="', $txt['gs_search'], '" aria-label="', $txt['search'], '">';

	// Using the quick search dropdown?
	$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

	echo '
				<select name="search_selection" aria-label="', $txt['gs_search_scope'], '">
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
				<button type="submit" name="search2" value="1" class="gs_search_go" aria-label="', $txt['search'], '"><i class="fas fa-search" aria-hidden="true"></i></button>
				<input type="hidden" name="advanced" value="0">
			</form>';
}

/**
 * Gossamer: the rail of shortcuts, strung on a thread beside the page. On phones it becomes a bar along the bottom.
 * Profile, messages and alerts open SMF's own popups here.
 */
function template_gs_rail()
{
	global $context, $scripturl, $txt, $maintenance;

	echo '
		<div class="gs_rail" role="navigation" aria-label="', $txt['gs_shortcuts'], '">
			<ul id="top_info">';

	if ($context['user']['is_logged'])
	{
		template_gs_rail_link('unread', $scripturl . '?action=unread', 'fa-star', $txt['unread_since_visit']);
		template_gs_rail_link('replies', $scripturl . '?action=unreadreplies', 'fa-bullhorn', $txt['show_unread_replies']);
		template_gs_rail_link('profile', $scripturl . '?action=profile', 'fa-user', $txt['profile'], 0, 'profile_menu');

		if ($context['allow_pm'])
			template_gs_rail_link('pm', $scripturl . '?action=pm', 'fa-envelope', $txt['personal_messages'], $context['user']['unread_messages'], 'pm_menu');

		template_gs_rail_link('alerts', $scripturl . '?action=profile;area=showalerts;u=' . $context['user']['id'], 'fa-bell', $txt['alerts'], $context['user']['alerts'], 'alerts_menu');
		template_gs_rail_link('logout', $scripturl . '?action=logout;' . $context['session_var'] . '=' . $context['session_id'], 'fa-right-from-bracket', $txt['logout']);
	}
	else
	{
		if ($context['can_register'] && empty($maintenance))
			template_gs_rail_link('signup', $scripturl . '?action=signup', 'fa-user-plus', $txt['register']);

		template_gs_rail_link('login', $scripturl . '?action=login', 'fa-right-to-bracket', $txt['login']);
	}

	// Fold away the details of every board, on the pages that have them.
	if (!empty($context['categories']) && empty($context['current_action']))
		echo '
				<li class="gs_js">
					<button type="button" class="gs_bead" id="gs_details_toggle" data-gs-tip="', $txt['gs_details'], '" aria-label="', $txt['gs_details'], '" aria-pressed="true"><i class="fas fa-layer-group" aria-hidden="true"></i></button>
				</li>';

	echo '
				<li class="gs_loom_item">';

	template_gs_loom();

	echo '
				</li>
			</ul>
		</div><!-- .gs_rail -->';
}

/**
 * Gossamer: one bead on the rail.
 *
 * @param string $id What it is, used in its class.
 * @param string $href Where it goes.
 * @param string $icon A Font Awesome icon class.
 * @param string $label Its name, shown beside it on hover.
 * @param int $amount How many new things are waiting.
 * @param string $menu The ID of its popup, if it has one.
 */
function template_gs_rail_link($id, $href, $icon, $label, $amount = 0, $menu = '')
{
	echo '
				<li class="gs_rail_', $id, '">
					<a href="', $href, '" class="gs_bead"', $menu !== '' ? ' id="' . $menu . '_top"' : '', ' data-gs-tip="', $label, '" aria-label="', $label, '"><i class="fas ', $icon, '" aria-hidden="true"></i>', !empty($amount) ? '<span class="amt">' . $amount . '</span>' : '', '</a>', $menu !== '' ? '
					<div id="' . $menu . '" class="top_menu' . ($menu != 'profile_menu' ? ' scrollable' : '') . '"></div>' : '', '
				</li>';
}

/**
 * Gossamer: the Loom, where each visitor chooses their silk, light or dark, spacing and board layout.
 * The silks are plain links that SMF understands; the rest needs JavaScript, and hides without it.
 */
function template_gs_loom()
{
	global $context, $settings, $scripturl, $txt;

	echo '
					<details class="gs_loom">
						<summary class="gs_bead" data-gs-tip="', $txt['gs_loom'], '" aria-label="', $txt['gs_loom'], '"><i class="fas fa-palette" aria-hidden="true"></i></summary>
						<div class="gs_loom_panel">
							<h2>', $txt['gs_loom'], '</h2>';

	if (empty($settings['disable_user_variant']) || !empty($context['user']['is_admin']))
	{
		$current = substr($context['theme_variant'], 1);

		echo '
							<div class="gs_silks" role="group" aria-label="', $txt['gs_silk'], '">';

		foreach ($settings['theme_variants'] as $variant)
			echo '
								<a href="', $scripturl, '?variant=', $variant, '" class="gs_silk gs_silk_', $variant, $variant == $current ? ' active' : '', '" data-gs-variant="', $variant, '"', $variant == $current ? ' aria-current="true"' : '', '>', $txt['gs_silk_' . $variant], '</a>';

		echo '
							</div>';
	}

	$choices = array(
		'mode' => array('light', 'dark', 'auto'),
		'density' => array('airy', 'snug'),
		'boards' => array('cards', 'strands'),
	);

	foreach ($choices as $choice => $values)
	{
		echo '
							<div class="gs_choice gs_js" role="group" aria-label="', $txt['gs_' . $choice], '">
								<span>', $txt['gs_' . $choice], '</span>';

		foreach ($values as $value)
			echo '
								<button type="button" data-gs-set="', $choice, '" data-gs-value="', $value, '" aria-pressed="false">', $txt['gs_' . $choice . '_' . $value], '</button>';

		echo '
							</div>';
	}

	echo '
						</div>
					</details>';
}

/**
 * Gossamer: does this page show the hero?
 *
 * @return bool True on every page, or only on the board index if the admin prefers.
 */
function template_gs_hero_on()
{
	global $settings, $context;

	return !empty($settings['enable_hero']) && (empty($settings['hero_index']) || (empty($context['current_action']) && empty($context['current_board']) && empty($context['current_topic'])));
}

/**
 * Gossamer: the hero. With no picture it shows the winged skull.
 */
function template_gs_hero()
{
	global $settings, $txt;

	if (!template_gs_hero_on())
		return;

	echo '
				<div class="gs_hero', empty($settings['hero_img']) ? ' gs_hero_plain' : '', '">
					<div class="gs_hero_words">', !empty($settings['hero_title']) ? '
						<h2>' . $settings['hero_title'] . '</h2>' : '', !empty($settings['hero_description']) ? '
						<p>' . $settings['hero_description'] . '</p>' : '', !empty($settings['hero_url']) ? '
						<a class="gs_hero_button" href="' . $settings['hero_url'] . '">' . (!empty($settings['hero_button']) ? $settings['hero_button'] : $txt['gs_read_more']) . '</a>' : '', '
					</div>', empty($settings['hero_img']) ? '
					<span class="gs_winged_skull" aria-hidden="true"></span>' : '', '
				</div>';
}

/**
 * Gossamer: links to the forum's other homes.
 */
function template_gs_social()
{
	global $settings, $txt;

	$icons = array(
		'facebook' => 'fab fa-facebook',
		'twitter' => 'fab fa-x-twitter',
		'youtube' => 'fab fa-youtube',
		'linkedin' => 'fab fa-linkedin',
		'instagram' => 'fab fa-instagram',
		'discord' => 'fab fa-discord',
		'mastodon' => 'fab fa-mastodon',
		'bluesky' => 'fab fa-bluesky',
		'github' => 'fab fa-github',
		'rss' => 'fas fa-rss',
	);

	$links = '';
	foreach ($icons as $site => $icon)
		if (!empty($settings[$site . '_url']))
			$links .= '
		<li><a href="' . $settings[$site . '_url'] . '" rel="me noopener" title="' . $txt['gs_social_' . $site] . '" aria-label="' . $txt['gs_social_' . $site] . '"><i class="' . $icon . '" aria-hidden="true"></i></a></li>';

	if ($links !== '')
		echo '
	<ul class="gs_social">', $links, '
	</ul>';
}

/**
 * Gossamer: the footer menu, three columns of links and one of words.
 */
function template_gs_footer_menu()
{
	global $settings;

	if (empty($settings['fmenu_enabled']))
		return;

	echo '
		<div class="gs_footer_menu">';

	for ($column = 1; $column <= 4; $column++)
	{
		$items = '';

		if ($column < 4)
		{
			for ($i = $column * 4 - 3; $i <= $column * 4; $i++)
				if (!empty($settings['fmenu_title' . $i]))
					$items .= '
					<li><a href="' . (!empty($settings['fmenu_url' . $i]) ? $settings['fmenu_url' . $i] : '#') . '">' . $settings['fmenu_title' . $i] . '</a></li>';

			if ($items !== '')
				$items = '
				<ul>' . $items . '
				</ul>';
		}
		elseif (!empty($settings['fmenu_title13']))
			$items = '
				<p>' . $settings['fmenu_title13'] . '</p>';

		if ($items !== '' || !empty($settings['fmenu_heading' . $column]))
			echo '
			<div class="gs_footer_column">', !empty($settings['fmenu_heading' . $column]) ? '
				<h3>' . $settings['fmenu_heading' . $column] . '</h3>' : '', $items, '
			</div>';
	}

	echo '
		</div>';
}

/**
 * Gossamer: is the skull on a thread out? Admins can put it away for everyone; members can for themselves.
 *
 * @return bool Whether to show it.
 */
function template_gs_skull_on()
{
	global $settings, $options;

	return empty($settings['gs_no_skull']) && (empty($options['gs_skull']) || $options['gs_skull'] != 'off');
}

?>
