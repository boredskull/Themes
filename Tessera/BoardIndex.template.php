<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1
 *
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 * Tessera changes: BoredSkull https://boredskull.net, ISC (see LICENSE.txt).
 *
 * The board index as a home screen. Each category is a widget a member can move,
 * size (small, medium or large) and fold; boards can be pinned to a row at the top.
 * A member's arrangement is saved to their profile (theme options ts_layout and ts_pins),
 * so it is drawn here on the server and follows them between devices. Guests keep theirs
 * in their browser, and tessera.js applies it.
 *
 * @package Tessera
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
 * The member's saved arrangement: category id => size, in their order.
 *
 * @return array
 */
function tessera_layout()
{
	global $options, $context;

	$layout = array();

	if ($context['user']['is_guest'] || empty($options['ts_layout']))
		return $layout;

	if (preg_match_all('~(\d+)([sml])~', (string) $options['ts_layout'], $matches, PREG_SET_ORDER))
		foreach ($matches as $match)
			if (!isset($layout[(int) $match[1]]))
				$layout[(int) $match[1]] = $match[2];

	return $layout;
}

/**
 * The member's pinned boards, in order.
 *
 * @return array Board ids
 */
function tessera_pins()
{
	global $options, $context;

	if ($context['user']['is_guest'] || empty($options['ts_pins']))
		return array();

	$pins = array();
	foreach (explode(',', (string) $options['ts_pins']) as $pin)
		if ((int) $pin > 0 && !in_array((int) $pin, $pins))
			$pins[] = (int) $pin;

	return array_slice($pins, 0, 12);
}

/**
 * A pinned board on the row at the top. tessera.js builds the same markup when pins change.
 *
 * @param array $board The board
 * @return string HTML
 */
function tessera_pin_tile($board)
{
	global $txt;

	return '
				<li class="ts_pin_tile' . ($board['new'] || $board['children_new'] ? ' ts_unread' : '') . '" data-board="' . $board['id'] . '">
					<a href="' . $board['href'] . '">
						<span class="ts_art ' . tessera_gen($board['id']) . '" aria-hidden="true"><span class="ts_initial">' . tessera_initial($board['name']) . '</span></span>
						<span class="ts_pin_name">' . $board['name'] . '</span>' . ($board['new'] || $board['children_new'] ? '
						<span class="ts_newdot" title="' . $txt['new_posts'] . '"></span>' : '') . '
					</a>
				</li>';
}

/**
 * This actually displays the board index: the toolbar, the pinned row and the widgets.
 */
function template_main()
{
	global $context, $settings, $txt, $scripturl;

	$ts_layout = tessera_layout();
	$ts_pins = tessera_pins();
	$ts_default = !empty($settings['ts_default_size']) && in_array($settings['ts_default_size'], array('s', 'm', 'l')) ? $settings['ts_default_size'] : 'm';
	$ts_can_arrange = !$context['user']['is_guest'] || empty($settings['ts_no_guest_arrange']);

	// Gather the visible categories with their place in the forum's own order.
	$ts_widgets = array();
	$ts_boards = array();
	$ts_index = 0;
	foreach ($context['categories'] as $category)
	{
		// If theres no parent boards we can see, avoid showing an empty category (unless its collapsed)
		if (empty($category['boards']) && !$category['is_collapsed'])
			continue;

		$ts_widgets[$category['id']] = array(
			'category' => $category,
			'default' => $ts_index++,
			'size' => isset($ts_layout[$category['id']]) ? $ts_layout[$category['id']] : $ts_default,
		);

		foreach ($category['boards'] as $board)
			$ts_boards[$board['id']] = $board;
	}

	// The member's order first, then anything new (a category added since they arranged) in the forum's order.
	if (!empty($ts_layout))
	{
		$ts_rank = array_flip(array_keys($ts_layout));
		uasort($ts_widgets, function ($a, $b) use ($ts_rank)
		{
			$ra = isset($ts_rank[$a['category']['id']]) ? $ts_rank[$a['category']['id']] : 1000 + $a['default'];
			$rb = isset($ts_rank[$b['category']['id']]) ? $ts_rank[$b['category']['id']] : 1000 + $b['default'];
			return $ra - $rb;
		});
	}

	echo '
	<div id="ts_home" class="ts_home', !empty($ts_layout) ? ' ts_custom' : '', '" data-default-size="', $ts_default, '"', $ts_can_arrange ? ' data-can-arrange="1"' : '', ' data-t-moved="', $txt['tessera_moved'], '" data-t-resized="', $txt['tessera_resized'], '" data-t-pinned="', $txt['tessera_pinned_now'], '" data-t-unpinned="', $txt['tessera_unpinned_now'], '" data-t-reset="', $txt['tessera_layout_reset'], '" data-t-saved="', $txt['tessera_layout_saved'], '" data-t-failed="', $txt['tessera_layout_failed'], '" data-t-s="', $txt['tessera_size_s'], '" data-t-m="', $txt['tessera_size_m'], '" data-t-l="', $txt['tessera_size_l'], '">
		<div class="ts_home_bar">
			<div class="ts_home_hello">';

	if ($context['user']['is_logged'])
		echo '
				', tessera_avatar(array('id' => $context['user']['id'], 'name' => $context['user']['name'], 'avatar' => isset($context['user']['avatar']) ? $context['user']['avatar'] : array()), 'ts_avatar_l'), '
				<div>
					<p class="ts_kicker">', sprintf($txt['tessera_hello'], $context['user']['name']), '</p>
					<h2 class="ts_home_title">', $txt['tessera_your_forum'], '</h2>
				</div>';
	else
		echo '
				<div>
					<p class="ts_kicker">', $txt['tessera_hello_guest'], '</p>
					<h2 class="ts_home_title">', $context['forum_name_html_safe'], '</h2>
				</div>';

	echo '
			</div>
			<div class="ts_home_actions">';

	if ($context['user']['is_logged'])
		echo '
				<a class="button ts_unread_btn" href="', $scripturl, '?action=unread">', $txt['view_unread_category'], '</a>
				<a class="button" href="', $scripturl, '?action=unreadreplies">', $txt['unread_replies'], '</a>';

	if ($ts_can_arrange)
		echo '
				<button type="button" class="button ts_arrange_btn" id="ts_arrange" aria-pressed="false" hidden>
					<span class="ts_grid_icon" aria-hidden="true"></span>
					<span class="ts_arrange_on">', $txt['tessera_arrange'], '</span>
					<span class="ts_arrange_off">', $txt['tessera_done'], '</span>
				</button>
				<button type="button" class="button ts_reset_btn" id="ts_reset" hidden>', $txt['tessera_reset'], '</button>';

	echo '
			</div>
			<p class="ts_arrange_help" id="ts_arrange_help">', $context['user']['is_guest'] ? $txt['tessera_arrange_help_guest'] : $txt['tessera_arrange_help'], '</p>
		</div>';

	// The pinned row. Empty, it only shows (as a hint) while arranging.
	echo '
		<section class="ts_pins', empty($ts_pins) ? ' ts_pins_empty' : '', '" id="ts_pins" aria-labelledby="ts_pins_title">
			<h3 class="ts_pins_title" id="ts_pins_title">', $txt['tessera_pinned'], '</h3>
			<ul class="ts_pin_list" id="ts_pin_list">';

	foreach ($ts_pins as $ts_pin)
		if (isset($ts_boards[$ts_pin]))
			echo tessera_pin_tile($ts_boards[$ts_pin]);

	echo '
			</ul>
			<p class="ts_pins_hint">', $txt['tessera_pins_hint'], '</p>
		</section>';

	echo '
		<div id="boardindex_table" class="boardindex_table ts_grid">';

	/* Each category in categories is made up of:
	id, href, link, name, is_collapsed (is it collapsed?), can_collapse (is it okay if it is?),
	new (is it new?), collapse_href (href to collapse/expand), collapse_image (up/down image),
	and boards. (see below.) */
	foreach ($ts_widgets as $ts_widget)
	{
		$category = $ts_widget['category'];
		$ts_count = count($category['boards']);
		$ts_new = false;
		foreach ($category['boards'] as $board)
			if ($board['new'] || $board['children_new'])
				$ts_new = true;

		echo '
			<section class="main_container ts_widget ts_size_', $ts_widget['size'], $category['is_collapsed'] ? ' ts_folded' : '', $ts_new ? ' ts_has_new' : '', '" id="ts_cat_', $category['id'], '" data-cat="', $category['id'], '" data-default="', $ts_widget['default'], '" aria-labelledby="category_', $category['id'], '_title">
				<div class="cat_bar ts_widget_head', $category['is_collapsed'] ? ' collapsed' : '', '" id="category_', $category['id'], '">
					<button type="button" class="ts_handle" aria-describedby="ts_arrange_help" title="', $txt['tessera_move'], '"><span class="ts_sr">', sprintf($txt['tessera_move_named'], strip_tags($category['name'])), '</span></button>
					<h3 class="catbg" id="category_', $category['id'], '_title">';

		// If this category even can collapse, show a link to collapse it.
		if ($category['can_collapse'])
			echo '
						<span id="category_', $category['id'], '_upshrink" class="', $category['is_collapsed'] ? 'toggle_down' : 'toggle_up', ' floatright ts_js_only" data-collapsed="', (int) $category['is_collapsed'], '" title="', !$category['is_collapsed'] ? $txt['hide_category'] : $txt['show_category'], '"></span>';

		echo '
						', $category['link'], '
					</h3>
					<span class="ts_count">', sprintf($txt[$ts_count == 1 ? 'tessera_board_count_one' : 'tessera_board_count'], $ts_count), '</span>
					<div class="ts_widget_tools" role="group" aria-label="', $txt['tessera_size'], '">
						<button type="button" data-ts-size="s" aria-pressed="', $ts_widget['size'] == 's' ? 'true' : 'false', '" title="', $txt['tessera_size_s'], '"><span class="ts_size_glyph ts_sg_s" aria-hidden="true"></span><span class="ts_sr">', $txt['tessera_size_s'], '</span></button>
						<button type="button" data-ts-size="m" aria-pressed="', $ts_widget['size'] == 'm' ? 'true' : 'false', '" title="', $txt['tessera_size_m'], '"><span class="ts_size_glyph ts_sg_m" aria-hidden="true"></span><span class="ts_sr">', $txt['tessera_size_m'], '</span></button>
						<button type="button" data-ts-size="l" aria-pressed="', $ts_widget['size'] == 'l' ? 'true' : 'false', '" title="', $txt['tessera_size_l'], '"><span class="ts_size_glyph ts_sg_l" aria-hidden="true"></span><span class="ts_sr">', $txt['tessera_size_l'], '</span></button>
						<button type="button" data-ts-move="-1" title="', $txt['tessera_move_up'], '"><span class="ts_arrow ts_arrow_up" aria-hidden="true"></span><span class="ts_sr">', $txt['tessera_move_up'], '</span></button>
						<button type="button" data-ts-move="1" title="', $txt['tessera_move_down'], '"><span class="ts_arrow ts_arrow_down" aria-hidden="true"></span><span class="ts_sr">', $txt['tessera_move_down'], '</span></button>
					</div>', !empty($category['description']) ? '
					<div class="desc">' . $category['description'] . '</div>' : '', '
				</div>
				<div id="category_', $category['id'], '_boards" class="ts_boards', (!empty($category['css_class']) ? ' ' . $category['css_class'] : ''), '"', $category['is_collapsed'] ? ' hidden' : '', '>';

		/* Each board in each category's boards has:
		new (is it new?), id, name, description, moderators (see below), link_moderators (just a list.),
		children (see below.), link_children (easier to use.), children_new (are they new?),
		topics (# of), posts (# of), link, href, and last_post. (see below.) */
		foreach ($category['boards'] as $board)
		{
			$ts_unread = $board['new'] || $board['children_new'];

			echo '
					<article id="board_', $board['id'], '" class="up_contain ts_board', $ts_unread ? ' ts_unread' : '', $board['is_redirect'] ? ' ts_redirect' : '', (!empty($board['css_class']) ? ' ' . $board['css_class'] : ''), '" data-board="', $board['id'], '">
						<a class="ts_art ', tessera_gen($board['id']), '" href="', $board['href'], '" tabindex="-1" aria-hidden="true"><span class="ts_initial">', tessera_initial($board['name']), '</span></a>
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
			echo '
						<div class="lastpost">
							', function_exists('template_bi_' . $board['type'] . '_lastpost') ? call_user_func('template_bi_' . $board['type'] . '_lastpost', $board) : template_bi_board_lastpost($board), '
						</div>';

			// Won't somebody think of the children!
			if (function_exists('template_bi_' . $board['type'] . '_children'))
				call_user_func('template_bi_' . $board['type'] . '_children', $board);
			else
				template_bi_board_children($board);

			// Pin to the top row (redirect boards can be pinned too: they are links like any other).
			if ($ts_can_arrange)
				echo '
						<button type="button" class="ts_pin" data-ts-pin="', $board['id'], '" aria-pressed="', in_array($board['id'], $ts_pins) ? 'true' : 'false', '" title="', $txt['tessera_pin'], '" hidden><span class="ts_pin_glyph" aria-hidden="true"></span><span class="ts_sr">', sprintf($txt['tessera_pin_named'], strip_tags($board['name'])), '</span></button>';

			echo '
					</article><!-- #board_[id] -->';
		}

		echo '
				</div><!-- #category_[id]_boards -->
			</section><!-- .ts_widget -->';
	}

	echo '
		</div><!-- #boardindex_table -->
	</div><!-- #ts_home -->';

	// Show the mark all as read button?
	if ($context['user']['is_logged'] && !empty($context['categories']))
		echo '
	<div class="mark_read">
		', template_button_strip($context['mark_read_button'], 'right'), '
	</div>';
}

/**
 * Outputs the board icon for a standard board. Tessera draws a status dot over it.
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
	global $txt;

	echo '
			<p class="ts_pills">
				<span class="ts_pill"><strong>', comma_format($board['topics']), '</strong> ', $txt['board_topics'], '</span>
				<span class="ts_pill"><strong>', comma_format($board['posts']), '</strong> ', $txt['posts'], '</span>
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
			<p class="ts_pills">
				<span class="ts_pill"><strong>', comma_format($board['posts']), '</strong> ', $txt['redirects'], '</span>
			</p>';
}

/**
 * Outputs the board lastposts for a standard board or a redirect.
 *
 * @param array $board Current board information.
 */
function template_bi_board_lastpost($board)
{
	global $txt;

	if (empty($board['last_post']['id']))
	{
		echo '
				<p class="ts_quiet">', $txt['tessera_no_posts'], '</p>';
		return;
	}

	echo '
				<div class="ts_last">
					', tessera_avatar($board['last_post']['member']), '
					<div class="ts_last_text">
						<span class="ts_last_topic">', $board['last_post']['link'], '</span>
						<span class="ts_last_meta">', $board['last_post']['member']['link'], ' <span class="ts_dot" aria-hidden="true"></span> ', tessera_post_time($board['last_post']), '</span>
					</div>
				</div>';
}

/**
 * Redirect boards have no last post, so Tessera shows nothing.
 *
 * @param array $board Current board information.
 */
function template_bi_redirect_lastpost($board)
{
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
 * Displays the info center
 */
function template_info_center()
{
	global $context, $options, $txt;

	if (empty($context['info_center']))
		return;

	// Here's where the "Info Center" starts...
	echo '
	<div class="roundframe" id="info_center">
		<div class="title_bar">
			<h3 class="titlebg">
				<span class="toggle_up floatright ts_js_only" id="upshrink_ic" title="', $txt['hide_infocenter'], '"></span>
				<a href="#" id="upshrink_link">', sprintf($txt['info_center_title'], $context['forum_name_html_safe']), '</a>
			</h3>
		</div>
		<div id="upshrink_stats" class="ts_ic_grid"', empty($options['collapse_header_ic']) ? '' : ' hidden', '>';

	// Tessera: each block is its own widget.
	foreach ($context['info_center'] as $block)
	{
		$func = 'template_ic_block_' . $block['tpl'];

		echo '
			<div class="ts_ic_tile ts_ic_', $block['tpl'], '">';

		$func();

		echo '
			</div>';
	}

	echo '
		</div><!-- #upshrink_stats -->
	</div><!-- #info_center -->';

	// Info center collapse object.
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
 * The recent posts section of the info center: a short conversation list.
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

	// Only show one post.
	if ($settings['number_recent_posts'] == 1)
	{
		// latest_post has link, href, time, subject, short_subject (shortened with...), and topic. (its id.)
		echo '
				<p id="infocenter_onepost" class="inline">
					<a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a> ', sprintf($txt['is_recent_updated'], '&quot;' . $context['latest_post']['link'] . '&quot;'), ' (', $context['latest_post']['time'], ')<br>
				</p>';
	}
	// Show lots of posts.
	elseif (!empty($context['latest_posts']))
	{
		echo '
				<ul class="ts_recent" id="ic_recentposts">';

		/* Each post in latest_posts has:
			board (with an id, name, and link.), topic (the topic's id.), poster (with id, name, and link.),
			subject, short_subject (shortened with...), time, link, and href. */
		foreach ($context['latest_posts'] as $post)
			echo '
					<li>
						', tessera_avatar($post['poster']), '
						<div class="ts_recent_text">
							<strong class="recentpost">', $post['link'], '</strong>
							<span class="ts_last_meta"><span class="recentposter">', $post['poster']['link'], '</span> <span class="ts_dot" aria-hidden="true"></span> <span class="recentboard">', $post['board']['link'], '</span></span>
						</div>
						<span class="recenttime">', $post['time'], '</span>
					</li>';

		echo '
				</ul>';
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
 * The stats section of the info center: three big figures, then SMF's own lines.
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
			<div class="ts_figures">
				<span class="ts_figure"><strong>', $context['common_stats']['total_posts'], '</strong> ', $txt['posts'], '</span>
				<span class="ts_figure"><strong>', $context['common_stats']['total_topics'], '</strong> ', $txt['topics'], '</span>
				<span class="ts_figure"><strong>', $context['common_stats']['total_members'], '</strong> ', $txt['members'], '</span>
			</div>
			<p class="inline">
				', !empty($settings['show_latest_member']) ? $txt['latest_member'] . ': <strong> ' . $context['common_stats']['latest_member']['link'] . '</strong><br>' : '', '
				', (!empty($context['latest_post']) ? $txt['latest_post'] . ': <strong>&quot;' . $context['latest_post']['link'] . '&quot;</strong>  (' . $context['latest_post']['time'] . ')<br>' : ''), '
				<a href="', $scripturl, '?action=recent">', $txt['recent_view'], '</a>
			</p>';
}

/**
 * The who's online section of the info center
 */
function template_ic_block_online()
{
	global $context, $scripturl, $txt, $modSettings, $settings;
	// "Users online" - in order of activity.
	echo '
			<div class="sub_bar">
				<h4 class="subbg">
					', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<span class="main_icons people"></span> ', $txt['online_users'], '', $context['show_who'] ? '</a>' : '', '
				</h4>
			</div>
			<p class="inline">
				', $context['show_who'] ? '<a href="' . $scripturl . '?action=who">' : '', '<strong>', $txt['online'], ': </strong>', empty($modSettings['no_guest_logging']) ? comma_format($context['num_guests']) . ' ' . ($context['num_guests'] == 1 ? $txt['guest'] : $txt['guests']) . ', ' : '', comma_format($context['num_users_online']), ' ', $context['num_users_online'] == 1 ? $txt['user'] : $txt['users'];

	// Handle hidden users and buddies.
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

				&nbsp;-&nbsp;', $txt['most_online_today'], ': <strong>', comma_format($modSettings['mostOnlineToday']), '</strong>&nbsp;-&nbsp;
				', $txt['most_online_ever'], ': ', comma_format($modSettings['mostOnline']), ' (', timeformat($modSettings['mostDate']), ')<br>';

	// Assuming there ARE users online... each user in users_online has an id, username, name, group, href, and link.
	if (!empty($context['users_online']))
	{
		echo '
				', sprintf($txt['users_active'], $modSettings['lastActive']), ': ', implode(', ', $context['list_users_online']);

		// Showing membergroups?
		if (!empty($settings['show_group_key']) && !empty($context['membergroups']))
			echo '
				<span class="membergroups">' . implode(', ', $context['membergroups']) . '</span>';
	}

	echo '
			</p>';
}

?>