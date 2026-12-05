<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2026 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1.8
 */

/**
 * Raytrace for SMF 2.1 - board index.
 * SMF's own board index, with the board statistics and the latest post
 * marked up so the tiles can show them as figures and an avatar line.
 *
 * @package Raytrace
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
 */

/**
 * The top part of the outer layer of the boardindex
 */
function template_boardindex_outer_above()
{
	template_newsfader();
}

/**
 * This shows the newsfader
 */
function template_newsfader()
{
	global $context, $settings;

	// Show the news fader?  (assuming there are things to show...)
	if (!empty($settings['show_newsfader']) && !empty($context['news_lines']))
	{
		echo '
		<ul id="smf_slider" class="roundframe">';

		foreach ($context['news_lines'] as $news)
			echo '
			<li>', $news, '</li>';

		echo '
		</ul>
		<script>
			jQuery("#smf_slider").slippry({
				pause: ', $settings['newsfader_time'], ',
				adaptiveHeight: 0,
				captions: 0,
				controls: 0,
			});
		</script>';
	}
}

/**
 * This actually displays the board index
 */
function template_main()
{
	global $context, $txt, $scripturl;

	echo '
	<div id="boardindex_table" class="boardindex_table">';

	/* Each category in categories is made up of:
	id, href, link, name, is_collapsed (is it collapsed?), can_collapse (is it okay if it is?),
	new (is it new?), collapse_href (href to collapse/expand), collapse_image (up/down image),
	and boards. (see below.) */
	$rt_sheet = 0;

	foreach ($context['categories'] as $category)
	{
		// If theres no parent boards we can see, avoid showing an empty category (unless its collapsed)
		if (empty($category['boards']) && !$category['is_collapsed'])
			continue;

		// Figures for the sheet's title block, and the largest board for the dimension lines.
		$rt_sheet++;
		$rt_topics = 0;
		$rt_posts = 0;
		$context['rt_cat_max'] = 0;
		$rt_latest = 0;

		foreach ($category['boards'] as $rt_board)
		{
			$rt_topics += $rt_board['topics'];
			$rt_posts += $rt_board['posts'];
			$context['rt_cat_max'] = max($context['rt_cat_max'], $rt_board['type'] == 'redirect' ? 0 : $rt_board['topics']);
			if (!empty($rt_board['last_post']['timestamp']))
				$rt_latest = max($rt_latest, $rt_board['last_post']['timestamp']);
		}

		echo '
		<div class="main_container">
			<div class="cat_bar ', $category['is_collapsed'] ? 'collapsed' : '', '" id="category_', $category['id'], '">
				<h3 class="catbg">';

		// If this category even can collapse, show a link to collapse it.
		if ($category['can_collapse'])
			echo '
					<span id="category_', $category['id'], '_upshrink" class="', $category['is_collapsed'] ? 'toggle_down' : 'toggle_up', ' floatright" data-collapsed="', (int) $category['is_collapsed'], '" title="', !$category['is_collapsed'] ? $txt['hide_category'] : $txt['show_category'], '" style="display: none;"></span>';

		echo '
					', $category['link'], '
				</h3>', !empty($category['description']) ? '
				<div class="desc">' . $category['description'] . '</div>' : '', '
			</div>
			<div id="category_', $category['id'], '_boards" ', (!empty($category['css_class']) ? ('class="' . $category['css_class'] . '"') : ''), $category['is_collapsed'] ? ' style="display: none;"' : '', '>';

		/* Each board in each category's boards has:
		new (is it new?), id, name, description, moderators (see below), link_moderators (just a list.),
		children (see below.), link_children (easier to use.), children_new (are they new?),
		topics (# of), posts (# of), link, href, and last_post. (see below.) */
		foreach ($category['boards'] as $board)
		{
			echo '
				<div id="board_', $board['id'], '" class="up_contain ', (!empty($board['css_class']) ? $board['css_class'] : ''), '">
					<div class="board_icon">
						', function_exists('template_bi_' . $board['type'] . '_icon') ? call_user_func('template_bi_' . $board['type'] . '_icon', $board) : template_bi_board_icon($board), '
					</div>
					<div class="info">
						', function_exists('template_bi_' . $board['type'] . '_info') ? call_user_func('template_bi_' . $board['type'] . '_info', $board) : template_bi_board_info($board), '
					</div><!-- .info -->';

			// Show some basic information about the number of posts, etc.
			echo '
					<div class="board_stats">
						', function_exists('template_bi_' . $board['type'] . '_stats') ? call_user_func('template_bi_' . $board['type'] . '_stats', $board) : template_bi_board_stats($board), '
					</div>';

			// Show the last post if there is one.
			echo'
					<div class="lastpost">
						', function_exists('template_bi_' . $board['type'] . '_lastpost') ? call_user_func('template_bi_' . $board['type'] . '_lastpost', $board) : template_bi_board_lastpost($board), '
					</div>';

			// Won't somebody think of the children!
			if (function_exists('template_bi_' . $board['type'] . '_children'))
				call_user_func('template_bi_' . $board['type'] . '_children', $board);
			else
				template_bi_board_children($board);

			echo '
				</div><!-- #board_[id] -->';
		}

		// The title block, in the corner of each sheet like an engineering drawing.
		echo '
				<dl class="rt_titleblock">
					<div><dt>', $txt['rt_tb_sheet'], '</dt><dd>', raytrace_item($rt_sheet, 2), '</dd></div>
					<div><dt>', $txt['rt_tb_boards'], '</dt><dd>', count($category['boards']), '</dd></div>
					<div><dt>', $txt['rt_tb_topics'], '</dt><dd>', comma_format($rt_topics), '</dd></div>
					<div><dt>', $txt['rt_tb_posts'], '</dt><dd>', comma_format($rt_posts), '</dd></div>
					<div class="rt_tb_wide"><dt>', $txt['rt_tb_rev'], '</dt><dd>', $rt_latest ? raytrace_stamp($rt_latest) : $txt['not_applicable'], '</dd></div>
				</dl>
			</div><!-- #category_[id]_boards -->
		</div><!-- .main_container -->';
	}

	echo '
	</div><!-- #boardindex_table -->';

	// Show the mark all as read button?
	if ($context['user']['is_logged'] && !empty($context['categories']))
		echo '
	<div class="mark_read">
		', template_button_strip($context['mark_read_button'], 'right'), '
	</div>';
}

/**
 * Outputs the board icon for a standard board.
 *
 * @param array $board Current board information.
 */
function template_bi_board_icon($board)
{
	global $context, $scripturl;

	echo '
		<a href="', ($context['user']['is_guest'] ? $board['href'] : $scripturl . '?action=unread;board=' . $board['id'] . '.0;children'), '" class="board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '></a>';
}

/**
 * Outputs the board icon for a redirect.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_icon($board)
{
	global $context, $scripturl;

	echo '
		<a href="', $board['href'], '" class="board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '></a>';
}

/**
 * Outputs the board info for a standard board or redirect.
 *
 * @param array $board Current board information.
 */
function template_bi_board_info($board)
{
	global $context, $scripturl, $txt;

	echo '
		<a class="subject mobile_subject" href="', $board['href'], '" id="b', $board['id'], '">
			', $board['name'], '
		</a>';

	// Has it outstanding posts for approval?
	if ($board['can_approve_posts'] && ($board['unapproved_posts'] || $board['unapproved_topics']))
		echo '
		<a href="', $scripturl, '?action=moderate;area=postmod;sa=', ($board['unapproved_topics'] > 0 ? 'topics' : 'posts'), ';brd=', $board['id'], ';', $context['session_var'], '=', $context['session_id'], '" title="', sprintf($txt['unapproved_posts'], $board['unapproved_topics'], $board['unapproved_posts']), '" class="moderation_link amt">!</a>';

	echo '
		<div class="board_description">', $board['description'], '</div>';

	// Show the "Moderators: ". Each has name, href, link, and id. (but we're gonna use link_moderators.)
	if (!empty($board['link_moderators']))
		echo '
		<p class="moderators">', count($board['link_moderators']) == 1 ? $txt['moderator'] : $txt['moderators'], ': ', implode(', ', $board['link_moderators']), '</p>';
}

/**
 * Outputs the board stats for a standard board.
 *
 * @param array $board Current board information.
 */
function template_bi_board_stats($board)
{
	global $txt, $context;

	// A dimension line, its length scaled against the busiest board in the category.
	echo '
		<span class="rt_dim ', raytrace_scale($board['topics'], isset($context['rt_cat_max']) ? $context['rt_cat_max'] : 0), '" aria-hidden="true"><span class="rt_dim_label">', comma_format($board['topics']), '</span></span>
		<p class="rt_stats">
			<span class="rt_stat"><span class="rt_num">', comma_format($board['topics']), '</span> <span class="rt_lbl">', $txt['board_topics'], '</span></span>
			<span class="rt_stat"><span class="rt_num">', comma_format($board['posts']), '</span> <span class="rt_lbl">', $txt['posts'], '</span></span>
		</p>';
}

/**
 * Outputs the board stats for a redirect.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_stats($board)
{
	global $txt;

	echo '
		<p class="rt_stats">
			<span class="rt_stat"><span class="rt_num">', comma_format($board['posts']), '</span> <span class="rt_lbl">', $txt['redirects'], '</span></span>
		</p>';
}

/**
 * Outputs the board lastposts for a standard board or a redirect.
 * When on a mobile device, this may be hidden if no last post exists.
 *
 * @param array $board Current board information.
 */
function template_bi_board_lastpost($board)
{
	global $txt;

	// SMF has already formatted the time of the forum's newest post (it is shared with the info center), so only format numbers.
	if (!empty($board['last_post']['id']))
		echo '
			<div class="rt_last">', !empty($board['last_post']['member']['avatar']['image']) ? '
				<span class="rt_last_avatar">' . $board['last_post']['member']['avatar']['image'] . '</span>' : '', '
				<p class="rt_last_text">
					<span class="rt_last_label">', $txt['rt_latest'], '</span>
					<span class="rt_last_topic">', $board['last_post']['link'], '</span>
					<span class="rt_last_meta">', $txt['by'], ' ', $board['last_post']['member']['link'], ' <span class="rt_dot" aria-hidden="true"></span> ', (is_numeric($board['last_post']['time']) ? ($board['last_post']['time'] > 0 ? timeformat($board['last_post']['time']) : $txt['not_applicable']) : $board['last_post']['time']), '</span>
				</p>
			</div>';
	elseif ($board['type'] != 'redirect')
		echo '
			<p class="rt_last rt_last_none">', $txt['rt_no_posts'], '</p>';
}

/**
 * Outputs the board children for a standard board.
 *
 * @param array $board Current board information.
 */
function template_bi_board_children($board)
{
	global $txt, $scripturl, $context;

	// Show the "Child Boards: ". (there's a link_children but we're going to bold the new ones...)
	if (!empty($board['children']))
	{
		// Sort the links into an array with new boards bold so it can be imploded.
		$children = array();
		/* Each child in each board's children has:
			id, name, description, new (is it new?), topics (#), posts (#), href, link, and last_post. */
		foreach ($board['children'] as $child)
		{
			if (!$child['is_redirect'])
				$child['link'] = '' . ($child['new'] ? '<a href="' . $scripturl . '?action=unread;board=' . $child['id'] . '" title="' . $txt['new_posts'] . ' (' . $txt['board_topics'] . ': ' . comma_format($child['topics']) . ', ' . $txt['posts'] . ': ' . comma_format($child['posts']) . ')" class="new_posts">' . $txt['new'] . '</a> ' : '') . '<a href="' . $child['href'] . '" ' . ($child['new'] ? 'class="board_new_posts" ' : '') . 'title="' . ($child['new'] ? $txt['new_posts'] : $txt['old_posts']) . ' (' . $txt['board_topics'] . ': ' . comma_format($child['topics']) . ', ' . $txt['posts'] . ': ' . comma_format($child['posts']) . ')">' . $child['name'] . '</a>';
			else
				$child['link'] = '<a href="' . $child['href'] . '" title="' . comma_format($child['posts']) . ' ' . $txt['redirects'] . ' - ' . $child['short_description'] . '">' . $child['name'] . '</a>';

			// Has it posts awaiting approval?
			if ($child['can_approve_posts'] && ($child['unapproved_posts'] || $child['unapproved_topics']))
				$child['link'] .= ' <a href="' . $scripturl . '?action=moderate;area=postmod;sa=' . ($child['unapproved_topics'] > 0 ? 'topics' : 'posts') . ';brd=' . $child['id'] . ';' . $context['session_var'] . '=' . $context['session_id'] . '" title="' . sprintf($txt['unapproved_posts'], $child['unapproved_topics'], $child['unapproved_posts']) . '" class="moderation_link amt">!</a>';

			$children[] = $child['new'] ? '<span class="strong">' . $child['link'] . '</span>' : '<span>' . $child['link'] . '</span>';
		}

		echo '
			<div id="board_', $board['id'], '_children" class="children">
				<p><strong id="child_list_', $board['id'], '">', $txt['sub_boards'], '</strong>', implode(' ', $children), '</p>
			</div>';
	}
}

/**
 * The lower part of the outer layer of the board index
 */
function template_boardindex_outer_below()
{
	template_info_center();
}

/**
 * Displays the info center as a set of cards. Every block (SMF's and any a mod adds)
 * gets a card of its own, so mods keep working.
 */
function template_info_center()
{
	global $context, $options, $txt;

	if (empty($context['info_center']))
		return;

	echo '
	<section class="roundframe rt_pulse" id="info_center" aria-labelledby="upshrink_link">
		<div class="title_bar">
			<h3 class="titlebg">
				<a href="#" id="upshrink_link">', sprintf($txt['info_center_title'], $context['forum_name_html_safe']), '</a>
				<span class="toggle_up floatright" id="upshrink_ic" title="', $txt['hide_infocenter'], '"></span>
			</h3>
		</div>
		<div id="upshrink_stats" class="rt_pulse_grid">';

	foreach ($context['info_center'] as $block)
	{
		$func = 'template_ic_block_' . $block['tpl'];

		echo '
			<div class="rt_ic rt_ic_', $block['tpl'], '">';

		$func();

		echo '
			</div>';
	}

	echo '
		</div><!-- #upshrink_stats -->
	</section><!-- #info_center -->';

	// SMF's own toggle. It also restores a collapsed info center, so no inline styles are needed.
	echo '
	<script>
		var oInfoCenterToggle = new smc_Toggle({
			bToggleEnabled: true,
			bCurrentlyCollapsed: ', empty($options['collapse_header_ic']) ? 'false' : 'true', ',
			aSwappableContainers: [
				\'upshrink_stats\'
			],
			aSwapImages: [
				{
					sId: \'upshrink_ic\',
					altExpanded: ', JavaScriptEscape($txt['hide_infocenter']), ',
					altCollapsed: ', JavaScriptEscape($txt['show_infocenter']), '
				}
			],
			aSwapLinks: [
				{
					sId: \'upshrink_link\',
					msgExpanded: ', JavaScriptEscape(sprintf($txt['info_center_title'], $context['forum_name_html_safe'])), ',
					msgCollapsed: ', JavaScriptEscape(sprintf($txt['info_center_title'], $context['forum_name_html_safe'])), '
				}
			],
			oThemeOptions: {
				bUseThemeSettings: ', $context['user']['is_guest'] ? 'false' : 'true', ',
				sOptionName: \'collapse_header_ic\',
				sSessionId: smf_session_id,
				sSessionVar: smf_session_var,
			},
			oCookieOptions: {
				bUseCookie: ', $context['user']['is_guest'] ? 'true' : 'false', ',
				sCookieName: \'upshrinkIC\'
			}
		});
	</script>';
}

/**
 * The recent posts section of the info center, as a list of posts.
 */
function template_ic_block_recent()
{
	global $context, $scripturl, $settings, $txt;

	echo '
				<div class="sub_bar">
					<h4 class="subbg">
						<a href="', $scripturl, '?action=recent"><span class="main_icons recent_posts"></span> ', $txt['recent_posts'], '</a>
					</h4>
				</div>
				<div id="recent_posts_content">';

	if ($settings['number_recent_posts'] == 1)
	{
		echo '
					<p id="infocenter_onepost" class="inline">
						<a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a> ', sprintf($txt['is_recent_updated'], '&quot;' . $context['latest_post']['link'] . '&quot;'), ' (', $context['latest_post']['time'], ')<br>
					</p>';
	}
	elseif (!empty($context['latest_posts']))
	{
		echo '
					<ol id="ic_recentposts" class="rt_recent">';

		/* Each post in latest_posts has:
			board (with an id, name, and link.), topic (the topic's id.), poster (with id, name, and link.),
			subject, short_subject (shortened with...), time, link, and href. */
		foreach ($context['latest_posts'] as $post)
			echo '
						<li>
							<span class="rt_recent_subject">', $post['link'], '</span>
							<span class="rt_recent_meta">', $post['poster']['link'], ' <span class="rt_dot" aria-hidden="true"></span> ', $post['board']['link'], ' <span class="rt_dot" aria-hidden="true"></span> ', $post['time'], '</span>
						</li>';

		echo '
					</ol>';
	}

	echo '
				</div><!-- #recent_posts_content -->';
}

/**
 * The calendar section of the info center
 */
function template_ic_block_calendar()
{
	global $context, $scripturl, $txt;

	// Show information about events, birthdays, and holidays on the calendar.
	echo '
			<div class="sub_bar">
				<h4 class="subbg">
					<a href="', $scripturl, '?action=calendar' . '"><span class="main_icons calendar"></span> ', $context['calendar_only_today'] ? $txt['calendar_today'] : $txt['calendar_upcoming'], '</a>
				</h4>
			</div>';

	// Holidays like "Christmas", "Chanukah", and "We Love [Unknown] Day" :P
	if (!empty($context['calendar_holidays']))
		echo '
			<p class="inline holiday">
				<span>', $txt['calendar_prompt'], '</span> ', implode(', ', $context['calendar_holidays']), '
			</p>';

	// People's birthdays. Like mine. And yours, I guess. Kidding.
	if (!empty($context['calendar_birthdays']))
	{
		echo '
			<p class="inline">
				<span class="birthday">', $context['calendar_only_today'] ? $txt['birthdays'] : $txt['birthdays_upcoming'], '</span>';

		// Each member in calendar_birthdays has: id, name (person), age (if they have one set?), is_last. (last in list?), and is_today (birthday is today?)
		foreach ($context['calendar_birthdays'] as $member)
			echo '
				<a href="', $scripturl, '?action=profile;u=', $member['id'], '">', $member['is_today'] ? '<strong class="fix_rtl_names">' : '', $member['name'], $member['is_today'] ? '</strong>' : '', isset($member['age']) ? ' (' . $member['age'] . ')' : '', '</a>', $member['is_last'] ? '' : ', ';

		echo '
			</p>';
	}

	// Events like community get-togethers.
	if (!empty($context['calendar_events']))
	{
		echo '
			<p class="inline">
				<span class="event">', $context['calendar_only_today'] ? $txt['events'] : $txt['events_upcoming'], '</span> ';

		// Each event in calendar_events should have:
		//		title, href, is_last, can_edit (are they allowed?), modify_href, and is_today.
		foreach ($context['calendar_events'] as $event)
			echo '
				', $event['can_edit'] ? '<a href="' . $event['modify_href'] . '" title="' . $txt['calendar_edit'] . '"><span class="main_icons calendar_modify"></span></a> ' : '', $event['href'] == '' ? '' : '<a href="' . $event['href'] . '">', $event['is_today'] ? '<strong>' . $event['title'] . '</strong>' : $event['title'], $event['href'] == '' ? '' : '</a>', $event['is_last'] ? '<br>' : ', ';
		echo '
			</p>';
	}
}

/**
 * The stats section of the info center: the forum's figures as tiles, then the latest post and newest member.
 */
function template_ic_block_stats()
{
	global $scripturl, $txt, $context, $settings, $modSettings;

	$online = (int) $context['num_users_online'] + (empty($modSettings['no_guest_logging']) ? (int) $context['num_guests'] : 0);

	echo '
				<div class="sub_bar">
					<h4 class="subbg">
						<a href="', $scripturl, '?action=stats" title="', $txt['more_stats'], '"><span class="main_icons stats"></span> ', $txt['forum_stats'], '</a>
					</h4>
				</div>
				<ul class="rt_figures">
					<li class="rt_figure"><span class="rt_num">', $context['common_stats']['total_posts'], '</span> <span class="rt_lbl">', $txt['posts'], '</span></li>
					<li class="rt_figure"><span class="rt_num">', $context['common_stats']['total_topics'], '</span> <span class="rt_lbl">', $txt['board_topics'], '</span></li>
					<li class="rt_figure"><span class="rt_num">', $context['common_stats']['total_members'], '</span> <span class="rt_lbl">', $txt['members_title'], '</span></li>
					<li class="rt_figure rt_figure_live">', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<span class="rt_num"><span class="rt_live" aria-hidden="true"></span>', comma_format($online), '</span> <span class="rt_lbl">', $txt['rt_ic_online_now'], '</span>', $context['show_who'] ? '</a>' : '', '</li>
				</ul>
				<div class="rt_ic_cards">';

	if (!empty($context['latest_post']))
		echo '
					<p class="rt_ic_card">
						<span class="rt_lbl">', $txt['latest_post'], '</span>
						<span class="rt_ic_card_main">', $context['latest_post']['link'], '</span>
						<span class="rt_ic_card_sub">', $context['latest_post']['time'], '</span>
					</p>';

	if (!empty($settings['show_latest_member']) && !empty($context['common_stats']['latest_member']['link']))
		echo '
					<p class="rt_ic_card">
						<span class="rt_lbl">', $txt['latest_member'], '</span>
						<span class="rt_ic_card_main">', $context['common_stats']['latest_member']['link'], '</span>
						<span class="rt_ic_card_sub">', $txt['rt_ic_welcome'], '</span>
					</p>';

	echo '
					<p class="rt_ic_card rt_ic_more">
						<a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a>
						<a href="', $scripturl, '?action=stats">', $txt['rt_ic_more_stats'], '</a>
					</p>
				</div>';
}

/**
 * The who's online section of the info center: counts, records and the members as chips.
 */
function template_ic_block_online()
{
	global $context, $scripturl, $txt, $modSettings, $settings;

	echo '
				<div class="sub_bar">
					<h4 class="subbg">
						', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<span class="main_icons people"></span> ', $txt['online_users'], '', $context['show_who'] ? '</a>' : '', '
					</h4>
				</div>
				<p class="rt_online_counts">
					', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<span class="rt_live" aria-hidden="true"></span> ', empty($modSettings['no_guest_logging']) ? comma_format($context['num_guests']) . ' ' . ($context['num_guests'] == 1 ? $txt['guest'] : $txt['guests']) . ', ' : '', comma_format($context['num_users_online']), ' ', $context['num_users_online'] == 1 ? $txt['user'] : $txt['users'];

	$bracketList = array();

	if ($context['show_buddies'])
		$bracketList[] = comma_format($context['num_buddies']) . ' ' . ($context['num_buddies'] == 1 ? $txt['buddy'] : $txt['buddies']);

	if (!empty($context['num_spiders']))
		$bracketList[] = comma_format($context['num_spiders']) . ' ' . ($context['num_spiders'] == 1 ? $txt['spider'] : $txt['spiders']);

	if (!empty($context['num_users_hidden']))
		$bracketList[] = comma_format($context['num_users_hidden']) . ' ' . ($context['num_users_hidden'] == 1 ? $txt['hidden'] : $txt['hidden_s']);

	if (!empty($bracketList))
		echo ' (' . implode(', ', $bracketList) . ')';

	echo $context['show_who'] ? '</a>' : '', '
				</p>';

	if (!empty($context['users_online']) || !empty($context['list_users_online']))
	{
		echo '
				<p class="rt_online_label">', sprintf($txt['users_active'], $modSettings['lastActive']), '</p>
				<ul class="rt_online_list">';

		foreach ($context['list_users_online'] as $member)
			echo '
					<li>', $member, '</li>';

		echo '
				</ul>';

		if (!empty($settings['show_group_key']) && !empty($context['membergroups']))
			echo '
				<p class="membergroups">' . implode(' ', $context['membergroups']) . '</p>';
	}

	echo '
				<ul class="rt_records">
					<li><span class="rt_lbl">', $txt['most_online_today'], '</span> <strong>', comma_format($modSettings['mostOnlineToday']), '</strong></li>
					<li><span class="rt_lbl">', $txt['most_online_ever'], '</span> <strong>', comma_format($modSettings['mostOnline']), '</strong> <span class="rt_records_date">', timeformat($modSettings['mostDate']), '</span></li>
				</ul>';
}

?>