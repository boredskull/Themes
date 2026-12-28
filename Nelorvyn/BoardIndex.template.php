<?php
/**
 * Nelorvyn - a Nordic folk theme for SMF 2.1
 *
 * The board index: category headings with a knitted strip, boards as
 * stitched tiles with a big topic count. The info centre becomes a
 * "Latest" panel and a status panel.
 *
 * @package Nelorvyn
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 *
 * @version 1.0.1
 */

/**
 * The top part of the outer layer of the board index.
 */
function template_boardindex_outer_above()
{
	template_newsfader();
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
	<ul id="smf_slider" class="roundframe nv_fader">';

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
	<div id="boardindex_table" class="boardindex_table nv_contents">';

	foreach ($context['categories'] as $category)
	{
		if (empty($category['boards']) && !$category['is_collapsed'])
			continue;

		echo '
		<section class="main_container nv_cat">
			<div class="cat_bar nv_cat_head', $category['is_collapsed'] ? ' collapsed' : '', '" id="category_', $category['id'], '">
				<h3 class="catbg">
					<span class="nv_cat_name">', $category['link'], '</span>';

		// SMF's own script reveals this toggle, so it starts hidden.
		if ($category['can_collapse'])
			echo '
					<span id="category_', $category['id'], '_upshrink" class="', $category['is_collapsed'] ? 'toggle_down' : 'toggle_up', ' nv_cat_toggle" data-collapsed="', (int) $category['is_collapsed'], '" title="', !$category['is_collapsed'] ? $txt['hide_category'] : $txt['show_category'], '" hidden></span>';

		echo '
				</h3>', !empty($category['description']) ? '
				<div class="desc">' . $category['description'] . '</div>' : '', '
			</div>
			<div id="category_', $category['id'], '_boards" class="nv_cat_boards', !empty($category['css_class']) ? ' ' . $category['css_class'] : '', '"', $category['is_collapsed'] ? ' hidden' : '', '>
				<div class="nv_tiles">';

		foreach ($category['boards'] as $board)
		{
			echo '
				<div id="board_', $board['id'], '" class="up_contain nv_row ', (!empty($board['css_class']) ? $board['css_class'] : ''), !empty($board['new']) || !empty($board['children_new']) ? ' nv_is_new' : '', '">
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

		echo '
				</div><!-- .nv_tiles -->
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
 * The unread dot. The state is also given in words for screen readers.
 *
 * @param array $board Current board information.
 */
function template_bi_board_icon($board)
{
	global $context, $scripturl, $txt;

	$new = $board['board_class'] === 'on' || $board['board_class'] === 'on2';

	echo '
		<a href="', ($context['user']['is_guest'] ? $board['href'] : $scripturl . '?action=unread;board=' . $board['id'] . '.0;children'), '" class="nv_dot board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '><span class="nv_sr">', $new ? $txt['new_posts'] : $txt['old_posts'], '</span></a>';
}

/**
 * The marker for a redirect board.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_icon($board)
{
	global $txt;

	echo '
		<a href="', $board['href'], '" class="nv_dot board_', $board['board_class'], '"', !empty($board['board_tooltip']) ? ' title="' . $board['board_tooltip'] . '"' : '', '><span class="nv_sr">', $txt['redirect_board'], '</span></a>';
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
		<a class="subject mobile_subject" href="', $board['href'], '" id="b', $board['id'], '">', $board['name'], '</a>';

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
 * Topic count for a standard board. Posts are in the title.
 *
 * @param array $board Current board information.
 */
function template_bi_board_stats($board)
{
	global $txt;

	echo '
		<p class="nv_count" title="', comma_format($board['posts']), ' ', $txt['posts'], '"><span class="nv_big">', comma_format($board['topics']), '</span> <span class="nv_big_label">', $board['topics'] == 1 ? $txt['nv_topic_word'] : $txt['nv_topics_word'], '</span></p>';
}

/**
 * Redirect count for a redirect board.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_stats($board)
{
	global $txt;

	echo '
		<p class="nv_count"><span class="nv_big">', comma_format($board['posts']), '</span> <span class="nv_big_label">', $txt['redirects'], '</span></p>';
}

/**
 * The latest post: how long ago, and who.
 *
 * @param array $board Current board information.
 */
function template_bi_board_lastpost($board)
{
	global $txt;

	if (empty($board['last_post']['id']))
		return;

	$last = $board['last_post'];

	echo '
			<p class="nv_last">
				<a class="nv_ago" href="', $last['href'], '" title="', $last['subject'], '"><time datetime="', Nelorvyn_iso($last['timestamp']), '">', Nelorvyn_ago($last['timestamp']), '</time></a>
				<span class="nv_by">', sprintf($txt['nv_by'], !empty($last['member']['link']) ? $last['member']['link'] : $last['member']['name']), '</span>
			</p>';
}

/**
 * Child boards, as chips.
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

		$children[] = '<li' . ($child['new'] ? ' class="nv_child_new"' : '') . '>' . $child['link'] . '</li>';
	}

	echo '
				<div id="board_', $board['id'], '_children" class="children nv_children">
					<strong id="child_list_', $board['id'], '" class="nv_sr">', $txt['sub_boards'], '</strong>
					<ul class="nv_inline" aria-labelledby="child_list_', $board['id'], '">', implode('', $children), '</ul>
				</div>';
}

/**
 * The lower part of the outer layer.
 */
function template_boardindex_outer_below()
{
	template_info_center();
}

/**
 * The info centre: the Latest list, then everything else as one status line.
 */
function template_info_center()
{
	global $context, $txt;

	if (empty($context['info_center']))
		return;

	echo '
	<aside id="info_center" class="nv_info" aria-label="', sprintf($txt['info_center_title'], $context['forum_name_html_safe']), '">';

	foreach ($context['info_center'] as $block)
		if ($block['tpl'] === 'recent')
			template_ic_block_recent();

	echo '
		<div class="nv_status" id="upshrink_stats">';

	foreach ($context['info_center'] as $block)
	{
		if ($block['tpl'] === 'recent')
			continue;

		$func = 'template_ic_block_' . $block['tpl'];
		$func();
	}

	echo '
		</div>
	</aside><!-- #info_center -->';
}

/**
 * Latest posts, in the same rows as the boards.
 */
function template_ic_block_recent()
{
	global $context, $scripturl, $settings, $txt;

	echo '
		<section class="nv_latest" id="recent_posts_content">
			<h3 class="nv_label"><a href="', $scripturl, '?action=recent">', $txt['nv_latest'], '</a></h3>';

	$posts = array();

	if ($settings['number_recent_posts'] == 1 && !empty($context['latest_post']))
		$posts[] = $context['latest_post'] + array('poster' => array('link' => ''), 'board' => array('link' => ''));
	elseif (!empty($context['latest_posts']))
		$posts = $context['latest_posts'];

	if (!empty($posts))
	{
		echo '
			<ol class="nv_latest_list">';

		foreach ($posts as $post)
		{
			echo '
				<li>
					<span class="nv_latest_subject">', $post['link'], '</span>
					<span class="nv_latest_meta">', $post['poster']['link'], !empty($post['board']['link']) ? ' <span class="nv_in">' . sprintf($txt['nv_in'], $post['board']['link']) . '</span>' : '', '</span>';

			if (!empty($post['timestamp']))
				echo '
					<time class="nv_ago" datetime="', Nelorvyn_iso($post['timestamp']), '" title="', strip_tags($post['time']), '">', Nelorvyn_ago($post['timestamp']), '</time>';
			else
				echo '
					<span class="nv_ago">', $post['time'], '</span>';

			echo '
				</li>';
		}

		echo '
			</ol>';
	}

	echo '
		</section>';
}

/**
 * Calendar items, as one line.
 */
function template_ic_block_calendar()
{
	global $context, $scripturl, $txt;

	$parts = array();

	if (!empty($context['calendar_holidays']))
		$parts[] = implode(', ', $context['calendar_holidays']);

	if (!empty($context['calendar_birthdays']))
	{
		$names = array();
		foreach ($context['calendar_birthdays'] as $member)
			$names[] = '<a href="' . $scripturl . '?action=profile;u=' . $member['id'] . '">' . ($member['is_today'] ? '<strong class="fix_rtl_names">' : '') . $member['name'] . ($member['is_today'] ? '</strong>' : '') . (isset($member['age']) ? ' (' . $member['age'] . ')' : '') . '</a>';

		$parts[] = '<span class="birthday">' . ($context['calendar_only_today'] ? $txt['birthdays'] : $txt['birthdays_upcoming']) . '</span> ' . implode(', ', $names);
	}

	if (!empty($context['calendar_events']))
	{
		$events = array();
		foreach ($context['calendar_events'] as $event)
			$events[] = ($event['can_edit'] ? '<a href="' . $event['modify_href'] . '" title="' . $txt['calendar_edit'] . '"><span class="main_icons calendar_modify"></span></a> ' : '') . ($event['href'] == '' ? '' : '<a href="' . $event['href'] . '">') . ($event['is_today'] ? '<strong>' . $event['title'] . '</strong>' : $event['title']) . ($event['href'] == '' ? '' : '</a>');

		$parts[] = '<span class="event">' . ($context['calendar_only_today'] ? $txt['events'] : $txt['events_upcoming']) . '</span> ' . implode(', ', $events);
	}

	if (empty($parts))
		return;

	echo '
			<p class="nv_status_line"><a class="nv_status_key" href="', $scripturl, '?action=calendar">', $context['calendar_only_today'] ? $txt['calendar_today'] : $txt['calendar_upcoming'], '</a> ', implode(' <span class="nv_sep" aria-hidden="true"></span> ', $parts), '</p>';
}

/**
 * Forum statistics, as one line.
 */
function template_ic_block_stats()
{
	global $scripturl, $txt, $context, $settings;

	echo '
			<p class="nv_status_line"><a class="nv_status_key" href="', $scripturl, '?action=stats" title="', $txt['more_stats'], '">', $txt['forum_stats'], '</a> ', $context['common_stats']['boardindex_total_posts'];

	if (!empty($settings['show_latest_member']))
		echo ' <span class="nv_sep" aria-hidden="true"></span> ', $txt['latest_member'], ': ', $context['common_stats']['latest_member']['link'];

	echo '</p>';
}

/**
 * Who is online, as one line.
 */
function template_ic_block_online()
{
	global $context, $scripturl, $txt, $modSettings, $settings;

	echo '
			<p class="nv_status_line"><', $context['show_who'] ? 'a href="' . $scripturl . '?action=who"' : 'span', ' class="nv_status_key">', $txt['nv_online_now'], '</', $context['show_who'] ? 'a' : 'span', '> ';

	if (!empty($context['list_users_online']))
		echo implode(', ', $context['list_users_online']);

	$extra = array();

	if (empty($modSettings['no_guest_logging']) && !empty($context['num_guests']))
		$extra[] = sprintf($txt['nv_plus'], comma_format($context['num_guests'])) . ' ' . ($context['num_guests'] == 1 ? $txt['guest'] : $txt['guests']);

	if (!empty($context['num_spiders']))
		$extra[] = comma_format($context['num_spiders']) . ' ' . ($context['num_spiders'] == 1 ? $txt['spider'] : $txt['spiders']);

	if (!empty($context['num_users_hidden']))
		$extra[] = comma_format($context['num_users_hidden']) . ' ' . ($context['num_users_hidden'] == 1 ? $txt['hidden'] : $txt['hidden_s']);

	if (!empty($extra))
		echo !empty($context['list_users_online']) ? ', ' : '', implode(', ', $extra);

	echo ' <span class="nv_sep" aria-hidden="true"></span> <span class="nv_quiet">', $txt['most_online_today'], ': ', comma_format($modSettings['mostOnlineToday']), '</span>';

	if (!empty($settings['show_group_key']) && !empty($context['membergroups']))
		echo ' <span class="nv_sep" aria-hidden="true"></span> <span class="membergroups nv_quiet">', implode(', ', $context['membergroups']), '</span>';

	echo '</p>';
}

?>