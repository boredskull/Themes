<?php
/**
 * Veyora - a twilight theme for SMF 2.1
 *
 * The board index: categories numbered like chapters, boards as veil cards,
 * and a side column with the Tide (recent posts), who is about, and the stats.
 *
 * @package Veyora
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 *
 * @version 1.0.1
 */

/**
 * The top part of the outer layer of the board index. Opens the two columns.
 */
function template_boardindex_outer_above()
{
	template_newsfader();

	echo '
	<div class="vy_index">
		<div class="vy_index_main">';
}

/**
 * The news fader, as in the default theme.
 */
function template_newsfader()
{
	global $context, $settings;

	if (!empty($settings['show_newsfader']) && !empty($context['news_lines']))
	{
		echo '
	<ul id="smf_slider" class="roundframe vy_veil">';

		foreach ($context['news_lines'] as $news)
			echo '
		<li>', $news, '</li>';

		echo '
	</ul>
	<script>
		jQuery("#smf_slider").slippry({
			pause: ', (int) $settings['newsfader_time'], ',
			adaptiveHeight: 0,
			captions: 0,
			controls: 0,
		});
	</script>';
	}
}

/**
 * The categories and their boards.
 */
function template_main()
{
	global $context, $txt;

	echo '
		<div id="boardindex_table" class="boardindex_table">';

	foreach ($context['categories'] as $category)
	{
		if (empty($category['boards']) && !$category['is_collapsed'])
			continue;

		echo '
			<section class="main_container vy_cat">
				<div class="cat_bar vy_cat_head', $category['is_collapsed'] ? ' collapsed' : '', '" id="category_', $category['id'], '">
					<h3 class="catbg">
						<span class="vy_cat_num" aria-hidden="true"></span>
						<span class="vy_cat_name">', $category['link'], '</span>';

		// SMF's own script reveals this toggle, so it starts hidden.
		if ($category['can_collapse'])
			echo '
						<span id="category_', $category['id'], '_upshrink" class="', $category['is_collapsed'] ? 'toggle_down' : 'toggle_up', ' vy_cat_toggle" data-collapsed="', (int) $category['is_collapsed'], '" title="', !$category['is_collapsed'] ? $txt['hide_category'] : $txt['show_category'], '" hidden></span>';

		echo '
					</h3>', !empty($category['description']) ? '
					<div class="desc">' . $category['description'] . '</div>' : '', '
				</div>
				<div id="category_', $category['id'], '_boards" class="vy_cat_boards', !empty($category['css_class']) ? ' ' . $category['css_class'] : '', '"', $category['is_collapsed'] ? ' hidden' : '', '>
					<div class="vy_cards">';

		foreach ($category['boards'] as $board)
		{
			echo '
						<article id="board_', $board['id'], '" class="up_contain vy_card ', (!empty($board['css_class']) ? $board['css_class'] : ''), !empty($board['new']) || !empty($board['children_new']) ? ' vy_is_new' : '', '">
							<div class="vy_card_top">
								<div class="board_icon">
									', function_exists('template_bi_' . $board['type'] . '_icon') ? call_user_func('template_bi_' . $board['type'] . '_icon', $board) : template_bi_board_icon($board), '
								</div>
								<div class="board_stats">
									', function_exists('template_bi_' . $board['type'] . '_stats') ? call_user_func('template_bi_' . $board['type'] . '_stats', $board) : template_bi_board_stats($board), '
								</div>
							</div>
							<div class="info">
								', function_exists('template_bi_' . $board['type'] . '_info') ? call_user_func('template_bi_' . $board['type'] . '_info', $board) : template_bi_board_info($board), '
							</div><!-- .info -->
							<div class="lastpost">
								', function_exists('template_bi_' . $board['type'] . '_lastpost') ? call_user_func('template_bi_' . $board['type'] . '_lastpost', $board) : template_bi_board_lastpost($board), '
							</div>';

			if (function_exists('template_bi_' . $board['type'] . '_children'))
				call_user_func('template_bi_' . $board['type'] . '_children', $board);
			else
				template_bi_board_children($board);

			echo '
						</article><!-- #board_[id] -->';
		}

		echo '
					</div><!-- .vy_cards -->
				</div><!-- #category_[id]_boards -->
			</section><!-- .main_container -->';
	}

	echo '
		</div><!-- #boardindex_table -->';

	if ($context['user']['is_logged'] && !empty($context['categories']))
		echo '
		<div class="mark_read">
			', template_button_strip($context['mark_read_button'], 'right'), '
		</div>';
}

/**
 * The status light of a board, with its state in words next to it.
 *
 * @param array $board Current board information.
 */
function template_bi_board_icon($board)
{
	global $context, $scripturl, $txt;

	$state = $board['board_class'] === 'on' || $board['board_class'] === 'on2' ? 'vy_state_new' : 'vy_state_quiet';

	echo '
		<a href="', ($context['user']['is_guest'] ? $board['href'] : $scripturl . '?action=unread;board=' . $board['id'] . '.0;children'), '" class="vy_light board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '><span class="vy_light_dot"></span><span class="vy_light_text">', $txt[$state], '</span></a>';
}

/**
 * The status light of a redirect board.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_icon($board)
{
	global $txt;

	echo '
		<a href="', $board['href'], '" class="vy_light board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '><span class="vy_light_dot"></span><span class="vy_light_text">', $txt['vy_state_redirect'], '</span></a>';
}

/**
 * The board's name, description and moderators.
 *
 * @param array $board Current board information.
 */
function template_bi_board_info($board)
{
	global $context, $scripturl, $txt;

	echo '
		<h4 class="vy_card_title"><a class="subject mobile_subject" href="', $board['href'], '" id="b', $board['id'], '">', $board['name'], '</a></h4>';

	if ($board['can_approve_posts'] && ($board['unapproved_posts'] || $board['unapproved_topics']))
		echo '
		<a href="', $scripturl, '?action=moderate;area=postmod;sa=', ($board['unapproved_topics'] > 0 ? 'topics' : 'posts'), ';brd=', $board['id'], ';', $context['session_var'], '=', $context['session_id'], '" title="', sprintf($txt['unapproved_posts'], $board['unapproved_topics'], $board['unapproved_posts']), '" class="moderation_link amt">!</a>';

	if ($board['description'] !== '')
		echo '
		<div class="board_description">', $board['description'], '</div>';

	if (!empty($board['link_moderators']))
		echo '
		<p class="moderators">', count($board['link_moderators']) == 1 ? $txt['moderator'] : $txt['moderators'], ': ', implode(', ', $board['link_moderators']), '</p>';
}

/**
 * Topic and post counts for a standard board.
 *
 * @param array $board Current board information.
 */
function template_bi_board_stats($board)
{
	global $txt;

	echo '
		<p class="vy_counts">
			<span title="', $txt['board_topics'], '"><strong>', comma_format($board['topics']), '</strong> ', $txt['vy_topics_short'], '</span>
			<span title="', $txt['posts'], '"><strong>', comma_format($board['posts']), '</strong> ', $txt['vy_posts_short'], '</span>
		</p>';
}

/**
 * The redirect count for a redirect board.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_stats($board)
{
	global $txt;

	echo '
		<p class="vy_counts">
			<span><strong>', comma_format($board['posts']), '</strong> ', $txt['redirects'], '</span>
		</p>';
}

/**
 * The latest post in a board: who, which topic and when.
 *
 * @param array $board Current board information.
 */
function template_bi_board_lastpost($board)
{
	global $txt;

	if (empty($board['last_post']['id']))
	{
		echo '
			<p class="vy_last vy_last_empty">', $board['is_redirect'] ? '' : $txt['vy_no_posts'], '</p>';
		return;
	}

	// SMF hands over a bare timestamp for all but the newest post, so format it below.
	$last = $board['last_post'];

	echo '
			<p class="vy_last">
				', veyora_orb($last['member']), '
				<span class="vy_last_text">
					<span class="vy_last_subject">', $last['link'], '</span>
					<span class="vy_last_meta">', !empty($last['member']['link']) ? $last['member']['link'] : $last['member']['name'], ' &middot; ', is_numeric($last['time']) ? timeformat($last['time']) : $last['time'], '</span>
				</span>
			</p>';
}

/**
 * A member's avatar as a round orb, or their initials if they have none.
 *
 * @param array $member Member data with name and, optionally, avatar and href.
 * @return string
 */
function veyora_orb($member)
{
	global $modSettings, $options;

	$name = isset($member['name']) ? $member['name'] : '';

	if (!empty($modSettings['show_user_images']) && empty($options['show_no_avatars']) && !empty($member['avatar']['image']))
		$inner = $member['avatar']['image'];
	else
		$inner = '<span class="vy_initials">' . veyora_initials($name) . '</span>';

	return '<span class="vy_orb vy_hue_' . (abs(crc32(strip_tags($name))) % 4) . '">' . $inner . '</span>';
}

/**
 * Child boards, as small chips under the card.
 *
 * @param array $board Current board information.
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

		$children[] = '<li' . ($child['new'] ? ' class="vy_chip_new"' : '') . '>' . $child['link'] . '</li>';
	}

	echo '
				<div id="board_', $board['id'], '_children" class="children vy_children">
					<strong id="child_list_', $board['id'], '" class="vy_sr">', $txt['sub_boards'], '</strong>
					<ul class="vy_chips" aria-labelledby="child_list_', $board['id'], '">', implode('', $children), '</ul>
				</div>';
}

/**
 * The lower part of the outer layer: closes the main column and adds the side column.
 */
function template_boardindex_outer_below()
{
	echo '
		</div><!-- .vy_index_main -->';

	template_info_center();

	echo '
	</div><!-- .vy_index -->';
}

/**
 * The info center, as a column of veil panels.
 */
function template_info_center()
{
	global $context, $txt;

	if (empty($context['info_center']))
		return;

	echo '
		<aside id="info_center" class="vy_index_side" aria-label="', sprintf($txt['info_center_title'], $context['forum_name_html_safe']), '">';

	foreach ($context['info_center'] as $block)
	{
		$func = 'template_ic_block_' . $block['tpl'];
		$func();
	}

	echo '
		</aside><!-- #info_center -->';
}

/**
 * The Tide: recent posts as a timeline.
 */
function template_ic_block_recent()
{
	global $context, $scripturl, $settings, $txt;

	echo '
			<section class="vy_panel vy_tide" id="recent_posts_content">
				<h3 class="vy_panel_title"><a href="', $scripturl, '?action=recent">', $txt['vy_tide'], '</a> <span class="vy_panel_note">', $txt['vy_tide_note'], '</span></h3>';

	if ($settings['number_recent_posts'] == 1)
	{
		if (!empty($context['latest_post']))
			echo '
				<ol class="vy_timeline">
					<li>
						<span class="vy_tl_subject">', $context['latest_post']['link'], '</span>
						<span class="vy_tl_meta">', $context['latest_post']['time'], '</span>
					</li>
				</ol>';
	}
	elseif (!empty($context['latest_posts']))
	{
		echo '
				<ol class="vy_timeline">';

		foreach ($context['latest_posts'] as $post)
			echo '
					<li>
						<span class="vy_tl_subject">', $post['link'], '</span>
						<span class="vy_tl_meta">', $post['poster']['link'], ' &middot; ', $post['board']['link'], '</span>
						<span class="vy_tl_time">', $post['time'], '</span>
					</li>';

		echo '
				</ol>';
	}

	echo '
			</section>';
}

/**
 * Upcoming calendar items.
 */
function template_ic_block_calendar()
{
	global $context, $scripturl, $txt;

	echo '
			<section class="vy_panel vy_calendar">
				<h3 class="vy_panel_title"><a href="', $scripturl, '?action=calendar">', $context['calendar_only_today'] ? $txt['calendar_today'] : $txt['calendar_upcoming'], '</a></h3>
				<ul class="vy_list">';

	if (!empty($context['calendar_holidays']))
		echo '
					<li class="holiday"><span class="vy_list_label">', $txt['calendar_prompt'], '</span> ', implode(', ', $context['calendar_holidays']), '</li>';

	if (!empty($context['calendar_birthdays']))
	{
		echo '
					<li><span class="vy_list_label birthday">', $context['calendar_only_today'] ? $txt['birthdays'] : $txt['birthdays_upcoming'], '</span> ';

		foreach ($context['calendar_birthdays'] as $member)
			echo '<a href="', $scripturl, '?action=profile;u=', $member['id'], '">', $member['is_today'] ? '<strong class="fix_rtl_names">' : '', $member['name'], $member['is_today'] ? '</strong>' : '', isset($member['age']) ? ' (' . $member['age'] . ')' : '', '</a>', $member['is_last'] ? '' : ', ';

		echo '</li>';
	}

	if (!empty($context['calendar_events']))
	{
		echo '
					<li><span class="vy_list_label event">', $context['calendar_only_today'] ? $txt['events'] : $txt['events_upcoming'], '</span> ';

		foreach ($context['calendar_events'] as $event)
			echo $event['can_edit'] ? '<a href="' . $event['modify_href'] . '" title="' . $txt['calendar_edit'] . '"><span class="main_icons calendar_modify"></span></a> ' : '', $event['href'] == '' ? '' : '<a href="' . $event['href'] . '">', $event['is_today'] ? '<strong>' . $event['title'] . '</strong>' : $event['title'], $event['href'] == '' ? '' : '</a>', $event['is_last'] ? '' : ', ';

		echo '</li>';
	}

	echo '
				</ul>
			</section>';
}

/**
 * Forum statistics.
 */
function template_ic_block_stats()
{
	global $scripturl, $txt, $context, $settings;

	echo '
			<section class="vy_panel vy_stats">
				<h3 class="vy_panel_title"><a href="', $scripturl, '?action=stats" title="', $txt['more_stats'], '">', $txt['forum_stats'], '</a></h3>
				<p class="vy_stats_line">', $context['common_stats']['boardindex_total_posts'], '</p>';

	if (!empty($settings['show_latest_member']))
		echo '
				<p class="vy_stats_line">', $txt['latest_member'], ': <strong>', $context['common_stats']['latest_member']['link'], '</strong></p>';

	if (!empty($context['latest_post']))
		echo '
				<p class="vy_stats_line">', $txt['latest_post'], ': <strong>', $context['latest_post']['link'], '</strong> <span class="vy_muted">', $context['latest_post']['time'], '</span></p>';

	echo '
				<p class="vy_stats_line"><a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a></p>
			</section>';
}

/**
 * Who is about: the members online, as chips.
 */
function template_ic_block_online()
{
	global $context, $scripturl, $txt, $modSettings, $settings;

	echo '
			<section class="vy_panel vy_online">
				<h3 class="vy_panel_title">', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', $txt['vy_about'], $context['show_who'] ? '</a>' : '', '</h3>
				<p class="vy_muted vy_online_counts">', empty($modSettings['no_guest_logging']) ? comma_format($context['num_guests']) . ' ' . ($context['num_guests'] == 1 ? $txt['guest'] : $txt['guests']) . ', ' : '', comma_format($context['num_users_online']), ' ', $context['num_users_online'] == 1 ? $txt['user'] : $txt['users'];

	$bracketList = array();

	if ($context['show_buddies'])
		$bracketList[] = comma_format($context['num_buddies']) . ' ' . ($context['num_buddies'] == 1 ? $txt['buddy'] : $txt['buddies']);

	if (!empty($context['num_spiders']))
		$bracketList[] = comma_format($context['num_spiders']) . ' ' . ($context['num_spiders'] == 1 ? $txt['spider'] : $txt['spiders']);

	if (!empty($context['num_users_hidden']))
		$bracketList[] = comma_format($context['num_users_hidden']) . ' ' . ($context['num_users_hidden'] == 1 ? $txt['hidden'] : $txt['hidden_s']);

	if (!empty($bracketList))
		echo ' (' . implode(', ', $bracketList) . ')';

	echo '</p>';

	if (!empty($context['list_users_online']))
	{
		echo '
				<ul class="vy_chips vy_people">';

		foreach ($context['list_users_online'] as $member_link)
			echo '<li>', $member_link, '</li>';

		echo '</ul>';
	}

	if (!empty($settings['show_group_key']) && !empty($context['membergroups']))
		echo '
				<p class="membergroups vy_muted">', implode(', ', $context['membergroups']), '</p>';

	echo '
				<p class="vy_muted vy_online_records">', $txt['most_online_today'], ': <strong>', comma_format($modSettings['mostOnlineToday']), '</strong> &middot; ', $txt['most_online_ever'], ': <strong>', comma_format($modSettings['mostOnline']), '</strong> (', timeformat($modSettings['mostDate']), ')</p>
			</section>';
}

?>