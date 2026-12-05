<?php
/**
 * Saor Alba - a Scottish theme for SMF 2.1
 *
 * @package Saor Alba
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license BSD 3-Clause (see license.txt)
 *
 * Inspired by the Alba an Aigh design. The header is the legend of
 * Athelstaneford: a white saltire of cloud across a blue sky.
 * Every board, member and category is woven its own tartan sett.
 *
 * @version 1.1.1
 */

/**
 * Initialise the theme.
 */
function template_init()
{
	global $settings, $txt;

	$settings['theme_version'] = '2.1';

	// Our own strings live in ThemeStrings.
	$settings['require_theme_strings'] = true;

	// Avatars show in the last post columns and on topic rows.
	$settings['avatars_on_indexes'] = false;
	$settings['avatars_on_boardIndex'] = false;

	$settings['login_main_menu'] = false;

	// Four colourways. Members pick one in the theme picker or in Look and Layout.
	$settings['theme_variants'] = array('saltire', 'stewart', 'blackwatch', 'heather');

	// A colourway chosen in Look and Layout wins over the picker's stored choice.
	// SMF picks the variant straight after this function runs.
	global $options;
	if (!empty($options['sa_colourway']) && in_array($options['sa_colourway'], $settings['theme_variants']))
		$options['theme_variant'] = $options['sa_colourway'];

	$settings['page_index'] = array(
		'extra_before' => '<span class="pages">' . $txt['pages'] . '</span>',
		'previous_page' => '<span class="main_icons previous_page"></span>',
		'current_page' => '<span class="current_page">%1$d</span> ',
		'page' => '<a class="nav_page" href="{URL}">%2$s</a> ',
		'expand_pages' => '<span class="expand_pages" onclick="expandPages(this, {LINK}, {FIRST_PAGE}, {LAST_PAGE}, {PER_PAGE});"> ... </span>',
		'next_page' => '<span class="main_icons next_page"></span>',
		'extra_after' => '',
	);

	if (!isset($settings['disable_files']))
		$settings['disable_files'] = array();

	// The loom: our styles sit above SMF's base sheet; variants (order 300) recolour them.
	loadCSSFile('saoralba.css', array('minimize' => true, 'order_pos' => 200), 'saoralba');
	loadCSSFile('saoralba_responsive.css', array('minimize' => true, 'order_pos' => 9100), 'saoralba_responsive');
	loadJavaScriptFile('saoralba.js', array('minimize' => true, 'defer' => true), 'saoralba');
}

/**
 * Body classes for theme and member options.
 *
 * @return string
 */
function sa_body_classes()
{
	global $settings, $options;

	$classes = array('saoralba');

	if (!empty($options['sa_calm']) || !empty($settings['sa_no_motion']))
		$classes[] = 'sa_calm';

	if (!empty($settings['sa_no_hills']))
		$classes[] = 'sa_flat';

	if (!empty($options['sa_compact']))
		$classes[] = 'sa_compact';

	if (!empty($options['sa_width']) && in_array($options['sa_width'], array('wide', 'full')))
		$classes[] = 'sa_width_' . $options['sa_width'];

	if (!empty($options['sa_hide_desc']))
		$classes[] = 'sa_nodesc';

	if (!empty($options['sa_hide_totals']))
		$classes[] = 'sa_nototals';

	return implode(' ', $classes);
}

/**
 * The upper part of the main template layer.
 */
function template_html_above()
{
	global $context, $options, $scripturl, $txt, $modSettings;

	echo '<!DOCTYPE html>
<html', $context['right_to_left'] ? ' dir="rtl"' : '', !empty($txt['lang_locale']) ? ' lang="' . str_replace("_", "-", substr($txt['lang_locale'], 0, strcspn($txt['lang_locale'], "."))) . '"' : '', ' class="sa_v', $context['theme_variant'], !empty($options['sa_text']) && in_array($options['sa_text'], array('large', 'larger')) ? ' sa_text_' . $options['sa_text'] : '', '">
<head>
	<meta charset="', $context['character_set'], '">
	<script>document.documentElement.classList.add("sa_js");</script>';

	template_css();

	template_javascript();

	echo '
	<title>', $context['page_title_html_safe'], '</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">';

	foreach ($context['meta_tags'] as $meta_tag)
	{
		echo '
	<meta';

		foreach ($meta_tag as $meta_key => $meta_value)
			echo ' ', $meta_key, '="', $meta_value, '"';

		echo '>';
	}

	echo '
	<meta name="theme-color" content="', $txt['sa_theme_colour' . $context['theme_variant']], '">';

	if (!empty($context['robot_no_index']))
		echo '
	<meta name="robots" content="noindex">';

	if (!empty($context['canonical_url']))
		echo '
	<link rel="canonical" href="', $context['canonical_url'], '">';

	echo '
	<link rel="help" href="', $scripturl, '?action=help">
	<link rel="contents" href="', $scripturl, '">', ($context['allow_search'] ? '
	<link rel="search" href="' . $scripturl . '?action=search">' : '');

	if (!empty($modSettings['xmlnews_enable']) && (!empty($modSettings['allow_guestAccess']) || $context['user']['is_logged']))
		echo '
	<link rel="alternate" type="application/rss+xml" title="', $context['forum_name_html_safe'], ' - ', $txt['rss'], '" href="', $scripturl, '?action=.xml;type=rss2', !empty($context['current_board']) ? ';board=' . $context['current_board'] : '', '">
	<link rel="alternate" type="application/atom+xml" title="', $context['forum_name_html_safe'], ' - ', $txt['atom'], '" href="', $scripturl, '?action=.xml;type=atom', !empty($context['current_board']) ? ';board=' . $context['current_board'] : '', '">';

	if (!empty($context['links']['next']))
		echo '
	<link rel="next" href="', $context['links']['next'], '">';

	if (!empty($context['links']['prev']))
		echo '
	<link rel="prev" href="', $context['links']['prev'], '">';

	if (!empty($context['current_board']))
		echo '
	<link rel="index" href="', $scripturl, '?board=', $context['current_board'], '.0">';

	echo $context['html_headers'];

	echo '
</head>
<body id="', $context['browser_body_id'], '" class="', sa_body_classes(), ' action_', !empty($context['current_action']) ? $context['current_action'] : (!empty($context['current_board']) ?
		'messageindex' : (!empty($context['current_topic']) ? 'display' : 'home')), !empty($context['current_board']) ? ' board_' . $context['current_board'] : '', '">
<a class="sa_skip" href="#main_content_section">', $txt['sa_skip'], '</a>
<div id="footerfix">';
}

/**
 * The top bar, the sky header and the woven menu.
 */
function template_body_above()
{
	global $context, $settings, $options, $scripturl, $txt, $modSettings, $maintenance;

	// The strip along the very top: account links and search.
	echo '
	<div id="top_section" class="sa_topbar">
		<div class="inner_wrap">';

	if ($context['user']['is_logged'])
	{
		echo '
			<ul class="floatleft" id="top_info">
				<li>
					<a href="', $scripturl, '?action=profile"', !empty($context['self_profile']) ? ' class="active"' : '', ' id="profile_menu_top">';

		if (!empty($context['user']['avatar']))
			echo $context['user']['avatar']['image'];

		echo '<span class="textmenu">', $context['user']['name'], '</span></a>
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

		if (empty($settings['login_main_menu']))
			echo '
				<li id="nojs_logout" class="sa_nojs">
					<a href="', $scripturl, '?action=logout;', $context['session_var'], '=', $context['session_id'], '">', $txt['logout'], '</a>
				</li>';

		echo '
			</ul>';
	}
	elseif (empty($maintenance))
	{
		echo '
			<ul class="floatleft" id="top_info">
				<li class="welcome">
					', sprintf($txt['welcome_to_forum'], $context['forum_name_html_safe']), '
				</li>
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
	else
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
				<input type="search" name="search" value="" placeholder="', $txt['sa_search_placeholder'], '" aria-label="', $txt['search'], '">';

		$selected = !empty($context['current_topic']) ? 'current_topic' : (!empty($context['current_board']) ? 'current_board' : 'all');

		echo '
				<select name="search_selection" aria-label="', $txt['search'], '">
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

	echo '
		</div><!-- .inner_wrap -->
	</div><!-- #top_section -->';

	// The sky: a saltire of cloud, drifting mist and the hills beneath.
	echo '
	<div id="header" class="sa_sky">
		<div class="sa_saltire" aria-hidden="true"><span class="sa_cloud sa_cloud_a"></span><span class="sa_cloud sa_cloud_b"></span></div>
		<div class="sa_mist" aria-hidden="true"><span></span><span></span><span></span></div>
		<div class="sa_brand">
			<h1 class="forumtitle">
				<a id="top" href="', $scripturl, '">', empty($context['header_logo_url_html_safe']) ? $context['forum_name_html_safe'] : '<img src="' . $context['header_logo_url_html_safe'] . '" alt="' . $context['forum_name_html_safe'] . '">', '</a>
			</h1>
			<div id="siteslogan">', empty($settings['site_slogan']) ? $txt['sa_tagline'] : $settings['site_slogan'], '</div>';

	if (empty($settings['sa_no_greeting']) && empty($options['sa_hide_greeting']))
		echo '
			<p class="sa_failte">
				<span class="sa_failte_word" lang="gd">', $txt['sa_failte'], '</span>
				<span class="sa_failte_name">', $context['user']['is_logged'] ? sprintf($txt['sa_failte_member'], $context['user']['name']) : $txt['sa_failte_guest'], '</span>
			</p>';

	echo '
		</div>
		<div class="sa_hills" aria-hidden="true"><span class="sa_hill_far"></span><span class="sa_hill_mid"></span><span class="sa_hill_near"></span></div>
	</div><!-- #header -->';

	echo '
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

	if (!empty($settings['enable_news']) && !empty($context['random_news_line']))
		echo '
					<div class="news">
						<h2>', $txt['news'], ': </h2>
						<p>', $context['random_news_line'], '</p>
					</div>';

	echo '
				</div>';

	// The woven ribbon menu. Same ids as default so SMF's mobile scripts keep working.
	echo '
				<a class="mobile_user_menu">
					<span class="menu_icon"></span>
					<span class="text_menu">', $txt['mobile_user_menu'], '</span>
				</a>
				<div id="main_menu" class="sa_ribbon">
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
		</div><!-- #upper_section -->';

	echo '
		<div id="content_section">
			<div id="main_content_section">';
}

/**
 * The footer: hills at dusk, a thistle and the copyright.
 */
function template_body_below()
{
	global $context, $txt, $scripturl, $modSettings, $settings;

	echo '
			</div><!-- #main_content_section -->
		</div><!-- #content_section -->
	</div><!-- #wrapper -->
</div><!-- #footerfix -->';

	echo '
	<div id="footer" class="sa_footer">
		<div class="sa_footer_hills" aria-hidden="true"></div>
		<div class="inner_wrap">
			<div class="sa_footer_crest">
				<span class="sa_thistle" aria-hidden="true"></span>
				<p class="sa_motto" lang="gd">', !empty($settings['sa_footer_motto']) ? $settings['sa_footer_motto'] : $txt['sa_motto'], '</p>
				<p class="sa_motto_en">', $txt['sa_motto_en'], '</p>
			</div>
			<ul class="sa_footer_links">
				<li><a href="', $scripturl, '?action=help">', $txt['help'], '</a></li>', !empty($modSettings['requireAgreement']) ? '
				<li><a href="' . $scripturl . '?action=agreement">' . $txt['terms_and_rules'] . '</a></li>' : '', '
				<li><a href="#top_section">', $txt['go_up'], '</a></li>
			</ul>
			<ul class="sa_copyright">
				<li class="copyright">', theme_copyright(), '</li>
				<li class="sa_credit">', sprintf($txt['sa_credit'], '<a href="https://boredskull.net" target="_blank" rel="noopener">BoredSkull</a>'), '</li>
			</ul>';

	if ($context['show_load_time'])
		echo '
			<p class="sa_loadtime">', sprintf($txt['page_created_full'], $context['load_time'], $context['load_queries']), '</p>';

	echo '
		</div>
	</div><!-- #footer -->';
}

/**
 * Deferred JavaScript and the end of the page.
 */
function template_html_below()
{
	template_javascript(true);

	echo '
</body>
</html>';
}

/**
 * The linktree, laid out as a trail of cairns.
 *
 * @param bool $force_show Whether to force showing it even if settings say otherwise
 */
function theme_linktree($force_show = false)
{
	global $context, $shown_linktree;

	if (empty($context['linktree']) || (!empty($context['dont_default_linktree']) && !$force_show))
		return;

	echo '
				<div class="navigate_section">
					<ul>';

	foreach ($context['linktree'] as $link_num => $tree)
	{
		echo '
						<li', ($link_num == count($context['linktree']) - 1) ? ' class="last"' : '', '>';

		if ($link_num != 0)
			echo '
							<span class="dividers" aria-hidden="true"></span>';

		if (isset($tree['extra_before']))
			echo $tree['extra_before'], ' ';

		if (isset($tree['url']))
			echo '
							<a href="' . $tree['url'] . '"><span>' . $tree['name'] . '</span></a>';
		else
			echo '
							<span>' . $tree['name'] . '</span>';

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
 * The main menu.
 */
function template_menu()
{
	global $context;

	echo '
					<ul class="dropmenu menu_nav">';

	foreach ($context['menu_buttons'] as $act => $button)
	{
		echo '
						<li class="button_', $act, '', !empty($button['sub_buttons']) ? ' subsections"' : '"', '>
							<a', $button['active_button'] ? ' class="active"' : '', ' href="', $button['href'], '"', isset($button['target']) ? ' target="' . $button['target'] . '"' : '', isset($button['onclick']) ? ' onclick="' . $button['onclick'] . '"' : '', '>
								', $button['icon'], '<span class="textmenu">', $button['title'], !empty($button['amt']) ? ' <span class="amt">' . $button['amt'] . '</span>' : '', '</span>
							</a>';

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

	$buttons = array();
	foreach ($button_strip as $key => $value)
	{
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

	if (!empty($list_class))
		call_integration_hook('integrate_' . $list_class . '_quickbuttons', array(&$list_items));

	foreach ($list_items as $key => $li)
	{
		if ($key == 'more')
		{
			foreach ($li as $subkey => $subli)
				if (isset($subli['show']) && !$subli['show'])
					unset($list_items[$key][$subkey]);

			if (empty($list_items[$key]))
				unset($list_items[$key]);
		}
		elseif (isset($li['show']) && !$li['show'])
			unset($list_items[$key]);
	}

	if (empty($list_items))
		return;

	$output = '
		<ul class="quickbuttons' . (!empty($list_class) ? ' quickbuttons_' . $list_class : '') . '">';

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
		else
			$output .= $list_item_format($li);
	}

	$output .= '
		</ul><!-- .quickbuttons -->';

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

/* ------------------------------------------------------------------
 * Shared board rows, used by the board index and by child boards on the
 * message index. Mods can still supply template_bi_[type]_* functions.
 * ------------------------------------------------------------------ */

/**
 * One board row.
 *
 * @param array $board The board data.
 */
function sa_board_row($board)
{
	echo '
				<div id="board_', $board['id'], '" class="up_contain sa_board sa_state_', $board['board_class'], (!empty($board['css_class']) ? ' ' . $board['css_class'] : ''), '">
					<div class="board_icon">
						', function_exists('template_bi_' . $board['type'] . '_icon') ? call_user_func('template_bi_' . $board['type'] . '_icon', $board) : template_bi_board_icon($board), '
					</div>
					<div class="info">
						', function_exists('template_bi_' . $board['type'] . '_info') ? call_user_func('template_bi_' . $board['type'] . '_info', $board) : template_bi_board_info($board), '
					</div><!-- .info -->
					<div class="board_stats">
						', function_exists('template_bi_' . $board['type'] . '_stats') ? call_user_func('template_bi_' . $board['type'] . '_stats', $board) : template_bi_board_stats($board), '
					</div>
					<div class="lastpost">
						', function_exists('template_bi_' . $board['type'] . '_lastpost') ? call_user_func('template_bi_' . $board['type'] . '_lastpost', $board) : template_bi_board_lastpost($board), '
					</div>';

	if (function_exists('template_bi_' . $board['type'] . '_children'))
		call_user_func('template_bi_' . $board['type'] . '_children', $board);
	else
		template_bi_board_children($board);

	echo '
				</div><!-- #board_[id] -->';
}

/**
 * The board status mark: a small dot, filled when there is something new.
 *
 * @param array $board The board data.
 */
function template_bi_board_icon($board)
{
	global $context, $scripturl;

	echo '
		<a href="', ($context['user']['is_guest'] ? $board['href'] : $scripturl . '?action=unread;board=' . $board['id'] . '.0;children'), '" class="board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '></a>';
}

/**
 * Redirect boards get an arrow mark.
 *
 * @param array $board The board data.
 */
function template_bi_redirect_icon($board)
{
	echo '
		<a href="', $board['href'], '" class="board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '></a>';
}

/**
 * Board name, description and moderators.
 *
 * @param array $board The board data.
 */
function template_bi_board_info($board)
{
	global $context, $scripturl, $txt;

	echo '
		<a class="subject mobile_subject" href="', $board['href'], '" id="b', $board['id'], '">', $board['name'], '</a>';

	if ($board['can_approve_posts'] && ($board['unapproved_posts'] || $board['unapproved_topics']))
		echo '
		<a href="', $scripturl, '?action=moderate;area=postmod;sa=', ($board['unapproved_topics'] > 0 ? 'topics' : 'posts'), ';brd=', $board['id'], ';', $context['session_var'], '=', $context['session_id'], '" title="', sprintf($txt['unapproved_posts'], $board['unapproved_topics'], $board['unapproved_posts']), '" class="moderation_link amt">!</a>';

	if (!empty($board['description']))
		echo '
		<div class="board_description">', $board['description'], '</div>';

	if (!empty($board['link_moderators']))
		echo '
		<p class="moderators">', count($board['link_moderators']) == 1 ? $txt['moderator'] : $txt['moderators'], ': ', implode(', ', $board['link_moderators']), '</p>';
}

/**
 * Posts and topics, as two quiet figures.
 *
 * @param array $board The board data.
 */
function template_bi_board_stats($board)
{
	global $txt;

	echo '
		<p class="sa_figures">
			<span><strong>', comma_format($board['posts']), '</strong> ', $txt['posts'], '</span>
			<span><strong>', comma_format($board['topics']), '</strong> ', $txt['board_topics'], '</span>
		</p>';
}

/**
 * Redirect boards count their visits.
 *
 * @param array $board The board data.
 */
function template_bi_redirect_stats($board)
{
	global $txt;

	echo '
		<p class="sa_figures">
			<span><strong>', comma_format($board['posts']), '</strong> ', $txt['redirects'], '</span>
		</p>';
}

/**
 * The last post.
 *
 * @param array $board The board data.
 */
function template_bi_board_lastpost($board)
{
	global $txt;

	if (empty($board['last_post']['id']))
		return;

	$lp = $board['last_post'];

	echo '
			<p class="sa_last">
				<span class="sa_last_subject">', $lp['link'], '</span>
				<span class="sa_last_meta">', sprintf($txt['sa_by'], $lp['member']['link']), ', ', !empty($lp['timestamp']) ? timeformat($lp['timestamp']) : $txt['not_applicable'], '</span>
			</p>';
}

/**
 * Child boards as a quiet inline list.
 *
 * @param array $board The board data.
 */
function template_bi_board_children($board)
{
	global $txt, $scripturl, $context;

	if (empty($board['children']))
		return;

	$children = array();

	foreach ($board['children'] as $child)
	{
		if (!$child['is_redirect'])
			$child['link'] = '<a href="' . $child['href'] . '" ' . ($child['new'] ? 'class="board_new_posts" ' : '') . 'title="' . ($child['new'] ? $txt['new_posts'] : $txt['old_posts']) . ' (' . $txt['board_topics'] . ': ' . comma_format($child['topics']) . ', ' . $txt['posts'] . ': ' . comma_format($child['posts']) . ')">' . $child['name'] . '</a>';
		else
			$child['link'] = '<a href="' . $child['href'] . '" title="' . comma_format($child['posts']) . ' ' . $txt['redirects'] . ' - ' . $child['short_description'] . '">' . $child['name'] . '</a>';

		if ($child['can_approve_posts'] && ($child['unapproved_posts'] || $child['unapproved_topics']))
			$child['link'] .= ' <a href="' . $scripturl . '?action=moderate;area=postmod;sa=' . ($child['unapproved_topics'] > 0 ? 'topics' : 'posts') . ';brd=' . $child['id'] . ';' . $context['session_var'] . '=' . $context['session_id'] . '" title="' . sprintf($txt['unapproved_posts'], $child['unapproved_topics'], $child['unapproved_posts']) . '" class="moderation_link amt">!</a>';

		$children[] = '<li class="sa_child' . ($child['new'] ? ' sa_child_new' : '') . '">' . $child['link'] . '</li>';
	}

	echo '
			<div id="board_', $board['id'], '_children" class="children">
				<strong id="child_list_', $board['id'], '">', $txt['sub_boards'], '</strong>
				<ul class="sa_children">', implode('', $children), '</ul>
			</div>';
}

?>