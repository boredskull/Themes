<?php
/**
 * Saor Alba - board index.
 * Based on the SMF 2.1 default BoardIndex template (BSD, Simple Machines, see SMF-LICENSE.txt).
 *
 * @package Saor Alba
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license BSD 3-Clause (see LICENSE.txt)
 *
 * @version 1.1.2
 */

/**
 * Above the board index: the news fader.
 */
function template_boardindex_outer_above()
{
	template_newsfader();
}

/**
 * The news fader, woven into a banner.
 */
function template_newsfader()
{
	global $context, $settings;

	if (!empty($settings['show_newsfader']) && !empty($context['news_lines']))
	{
		echo '
		<ul id="smf_slider" class="roundframe sa_newsfader">';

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
 * The board index: categories as quiet headings, boards as simple rows.
 */
function template_main()
{
	global $context, $txt;

	echo '
	<div id="boardindex_table" class="boardindex_table sa_boardlist">';

	foreach ($context['categories'] as $category)
	{
		if (empty($category['boards']) && !$category['is_collapsed'])
			continue;

		echo '
		<div class="main_container sa_category">
			<div class="cat_bar', $category['is_collapsed'] ? ' collapsed' : '', '" id="category_', $category['id'], '">
				<h3 class="catbg">';

		if ($category['can_collapse'])
			echo '
					<span id="category_', $category['id'], '_upshrink" class="', $category['is_collapsed'] ? 'toggle_down' : 'toggle_up', ' floatright sa_js_hidden" data-collapsed="', (int) $category['is_collapsed'], '" title="', !$category['is_collapsed'] ? $txt['hide_category'] : $txt['show_category'], '"></span>';

		echo '
					', $category['link'], '
				</h3>', !empty($category['description']) ? '
				<div class="desc">' . $category['description'] . '</div>' : '', '
			</div>
			<div id="category_', $category['id'], '_boards" class="sa_boards', (!empty($category['css_class']) ? ' ' . $category['css_class'] : ''), $category['is_collapsed'] ? ' sa_js_hidden' : '', '">';

		foreach ($category['boards'] as $board)
			sa_board_row($board);

		echo '
			</div><!-- #category_[id]_boards -->
		</div><!-- .main_container -->';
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
 * Below the board index: the gathering (info centre).
 */
function template_boardindex_outer_below()
{
	template_info_center();
}

/**
 * The info centre.
 */
function template_info_center()
{
	global $context, $options, $txt;

	if (empty($context['info_center']))
		return;

	echo '
	<div class="roundframe sa_infocentre" id="info_center">
		<div class="title_bar">
			<h3 class="titlebg">
				<span class="toggle_up floatright sa_js_hidden" id="upshrink_ic" title="', $txt['hide_infocenter'], '"></span>
				<a href="#" id="upshrink_link">', sprintf($txt['info_center_title'], $context['forum_name_html_safe']), '</a>
			</h3>
		</div>
		<div id="upshrink_stats"', empty($options['collapse_header_ic']) ? '' : ' class="sa_js_hidden"', '>';

	// The forum's totals, set large and plain.
	echo '
			<ul class="sa_totals">
				<li><span class="sa_stat_num">', $context['common_stats']['total_posts'], '</span><span class="sa_stat_label">', $txt['posts'], '</span></li>
				<li><span class="sa_stat_num">', $context['common_stats']['total_topics'], '</span><span class="sa_stat_label">', $txt['topics'], '</span></li>
				<li><span class="sa_stat_num">', $context['common_stats']['total_members'], '</span><span class="sa_stat_label">', $txt['members'], '</span></li>';

	if (isset($context['num_users_online']))
		echo '
				<li class="sa_live"><span class="sa_stat_num">', comma_format($context['num_users_online'] + (isset($context['num_guests']) ? $context['num_guests'] : 0)), '</span><span class="sa_stat_label">', $txt['online'], '</span></li>';

	echo '
			</ul>
			<div class="sa_ic_grid">';

	foreach ($context['info_center'] as $block)
	{
		$func = 'template_ic_block_' . $block['tpl'];
		echo '
				<section class="sa_ic_block sa_ic_', $block['tpl'], '">';
		$func();
		echo '
				</section>';
	}

	echo '
			</div>
		</div><!-- #upshrink_stats -->
	</div><!-- #info_center -->';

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
 * Recent posts as a simple list.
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
				<ol class="sa_recent" id="ic_recentposts">';

		foreach ($context['latest_posts'] as $post)
			echo '
					<li>
						<span class="sa_recent_subject">', $post['link'], '</span>
						<span class="sa_recent_meta">', sprintf($txt['sa_by'], $post['poster']['link']), ' ', $txt['sa_in'], ' ', $post['board']['link'], '</span>
						<span class="sa_recent_time">', $post['time'], '</span>
					</li>';

		echo '
				</ol>';
	}

	echo '
			</div><!-- #recent_posts_content -->';
}

/**
 * Calendar: holidays, birthdays and events.
 */
function template_ic_block_calendar()
{
	global $context, $scripturl, $txt;

	echo '
			<div class="sub_bar">
				<h4 class="subbg">
					<a href="', $scripturl, '?action=calendar"><span class="main_icons calendar"></span> ', $context['calendar_only_today'] ? $txt['calendar_today'] : $txt['calendar_upcoming'], '</a>
				</h4>
			</div>';

	if (!empty($context['calendar_holidays']))
		echo '
			<p class="inline holiday">
				<span>', $txt['calendar_prompt'], '</span> ', implode(', ', $context['calendar_holidays']), '
			</p>';

	if (!empty($context['calendar_birthdays']))
	{
		echo '
			<p class="inline">
				<span class="birthday">', $context['calendar_only_today'] ? $txt['birthdays'] : $txt['birthdays_upcoming'], '</span>';

		foreach ($context['calendar_birthdays'] as $member)
			echo '
				<a href="', $scripturl, '?action=profile;u=', $member['id'], '">', $member['is_today'] ? '<strong class="fix_rtl_names">' : '', $member['name'], $member['is_today'] ? '</strong>' : '', isset($member['age']) ? ' (' . $member['age'] . ')' : '', '</a>', $member['is_last'] ? '' : ', ';

		echo '
			</p>';
	}

	if (!empty($context['calendar_events']))
	{
		echo '
			<p class="inline">
				<span class="event">', $context['calendar_only_today'] ? $txt['events'] : $txt['events_upcoming'], '</span> ';

		foreach ($context['calendar_events'] as $event)
			echo '
				', $event['can_edit'] ? '<a href="' . $event['modify_href'] . '" title="' . $txt['calendar_edit'] . '"><span class="main_icons calendar_modify"></span></a> ' : '', $event['href'] == '' ? '' : '<a href="' . $event['href'] . '">', $event['is_today'] ? '<strong>' . $event['title'] . '</strong>' : $event['title'], $event['href'] == '' ? '' : '</a>', $event['is_last'] ? '<br>' : ', ';

		echo '
			</p>';
	}
}

/**
 * Forum stats: the newest member and the latest post.
 */
function template_ic_block_stats()
{
	global $scripturl, $txt, $context, $settings;

	echo '
			<div class="sub_bar">
				<h4 class="subbg">
					<a href="', $scripturl, '?action=stats" title="', $txt['more_stats'], '"><span class="main_icons stats"></span> ', $txt['forum_stats'], '</a>
				</h4>
			</div>
			<ul class="sa_facts">';

	if (!empty($settings['show_latest_member']))
		echo '
				<li><span class="sa_fact_label">', $txt['latest_member'], '</span> <strong>', $context['common_stats']['latest_member']['link'], '</strong></li>';

	if (!empty($context['latest_post']))
		echo '
				<li><span class="sa_fact_label">', $txt['latest_post'], '</span> <strong>', $context['latest_post']['link'], '</strong> <span class="sa_fact_time">', $context['latest_post']['time'], '</span></li>';

	echo '
				<li class="sa_fact_summary">', $context['common_stats']['boardindex_total_posts'], '</li>
				<li><a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a></li>
			</ul>';
}

/**
 * Who is online.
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
			<p class="inline sa_online_summary">
				', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<strong>', $txt['online'], ': </strong>', empty($modSettings['no_guest_logging']) ? comma_format($context['num_guests']) . ' ' . ($context['num_guests'] == 1 ? $txt['guest'] : $txt['guests']) . ', ' : '', comma_format($context['num_users_online']), ' ', $context['num_users_online'] == 1 ? $txt['user'] : $txt['users'];

	$bracketList = array();

	if ($context['show_buddies'])
		$bracketList[] = comma_format($context['num_buddies']) . ' ' . ($context['num_buddies'] == 1 ? $txt['buddy'] : $txt['buddies']);

	if (!empty($context['num_spiders']))
		$bracketList[] = comma_format($context['num_spiders']) . ' ' . ($context['num_spiders'] == 1 ? $txt['spider'] : $txt['spiders']);

	if (!empty($context['num_users_hidden']))
		$bracketList[] = comma_format($context['num_users_hidden']) . ' ' . ($context['num_spiders'] == 1 ? $txt['hidden'] : $txt['hidden_s']);

	if (!empty($bracketList))
		echo ' (' . implode(', ', $bracketList) . ')';

	echo $context['show_who'] ? '</a>' : '', '
			</p>
			<p class="inline sa_online_records">
				', $txt['most_online_today'], ': <strong>', comma_format($modSettings['mostOnlineToday']), '</strong>
				<span class="sa_sep" aria-hidden="true"></span>
				', $txt['most_online_ever'], ': <strong>', comma_format($modSettings['mostOnline']), '</strong> (', timeformat($modSettings['mostDate']), ')
			</p>';

	if (!empty($context['users_online']))
	{
		echo '
			<p class="sa_online_label">', sprintf($txt['users_active'], $modSettings['lastActive']), '</p>
			<ul class="sa_names">';

		foreach ($context['list_users_online'] as $user_link)
			echo '
				<li>', $user_link, '</li>';

		echo '
			</ul>';

		if (!empty($settings['show_group_key']) && !empty($context['membergroups']))
			echo '
			<p class="membergroups">' . implode(', ', $context['membergroups']) . '</p>';
	}
}

?>
