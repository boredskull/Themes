<?php
/**
 * Nelorvyn - a Nordic folk theme for SMF 2.1
 *
 * The message index: when topics are in SMF's usual order (latest activity
 * first), they are grouped under Pinned, Today, Yesterday, This week and
 * Earlier, one line per topic. Any other sort order shows a plain list.
 *
 * Based on the SMF 2.1 default theme (BSD, see SMF-LICENSE.txt).
 * Nelorvyn changes: BoredSkull https://boredskull.net, ISC (see LICENSE.txt).
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1.2
 */

/**
 * The main messageindex.
 */
function template_main()
{
	global $context, $settings, $options, $scripturl, $modSettings, $txt;

	echo '<div id="display_head" class="nv_head">
			<h2 class="display_title">', $context['name'], '</h2>';

	if (isset($context['description']) && $context['description'] != '')
		echo '
			<p>', $context['description'], '</p>';

	if (!empty($context['moderators']))
		echo '
			<p>', count($context['moderators']) === 1 ? $txt['moderator'] : $txt['moderators'], ': ', implode(', ', $context['link_moderators']), '.</p>';

	if (!empty($settings['display_who_viewing']))
	{
		echo '
			<p>';

		// Show just numbers...?
		if ($settings['display_who_viewing'] == 1)
			echo count($context['view_members']), ' ', count($context['view_members']) == 1 ? $txt['who_member'] : $txt['members'];
		// Or show the actual people viewing the topic?
		else
			echo empty($context['view_members_list']) ? '0 ' . $txt['members'] : implode(', ', $context['view_members_list']) . ((empty($context['view_num_hidden']) || $context['can_moderate_forum']) ? '' : ' (+ ' . $context['view_num_hidden'] . ' ' . $txt['hidden'] . ')');

		// Now show how many guests are here too.
		echo $txt['who_and'], $context['view_num_guests'], ' ', $context['view_num_guests'] == 1 ? $txt['guest'] : $txt['guests'], $txt['who_viewing_board'], '
			</p>';
	}

	echo '
		</div>';

	if (!empty($context['boards']) && (!empty($options['show_children']) || $context['start'] == 0))
	{
		echo '
	<div id="board_', $context['current_board'], '_childboards" class="boardindex_table main_container nv_contents nv_cat">
		<div class="cat_bar nv_cat_head">
			<h3 class="catbg"><span class="nv_cat_name">', $txt['sub_boards'], '</span></h3>
		</div>';

		echo '
		<div class="nv_tiles">';

		foreach ($context['boards'] as $board)
		{
			echo '
		<div id="board_', $board['id'], '" class="up_contain nv_row ', (!empty($board['css_class']) ? $board['css_class'] : ''), !empty($board['new']) || !empty($board['children_new']) ? ' nv_is_new' : '', '">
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

				echo '
		</div><!-- #board_[id] -->';
		}

		echo '
		</div><!-- .nv_tiles -->
	</div><!-- #board_[current_board]_childboards -->';
	}

	// Let them know why their message became unapproved.
	if ($context['becomesUnapproved'])
		echo '
	<div class="noticebox">
		', $txt['post_becomes_unapproved'], '
	</div>';

	// If this person can approve items and we have some awaiting approval tell them.
	if (!empty($context['unapproved_posts_message']))
		echo '
	<div class="noticebox">
		', $context['unapproved_posts_message'], '
	</div>';

	if (!$context['no_topic_listing'])
	{
		echo '
	<div class="pagesection">
		', $context['menu_separator'], '
		<div class="pagelinks floatleft">
			<a href="#bot" class="button">', $txt['go_down'], '</a>
			', $context['page_index'], '
		</div>
		', template_button_strip($context['normal_buttons'], 'right');

		// Mobile action buttons (top)
		if (!empty($context['normal_buttons']))
			echo '
		<div class="mobile_buttons floatright">
			<a class="button mobile_act">', $txt['mobile_action'], '</a>
		</div>';

		echo '
	</div>';

		// If Quick Moderation is enabled start the form.
		if (!empty($context['can_quick_mod']) && $options['display_quick_mod'] > 0 && !empty($context['topics']))
			echo '
	<form action="', $scripturl, '?action=quickmod;board=', $context['current_board'], '.', $context['start'], '" method="post" accept-charset="', $context['character_set'], '" class="clear" name="quickModForm" id="quickModForm">';

		echo '
		<div id="messageindex">';

		echo '
			<div class="title_bar nv_sortbar" id="topic_header">';

		// Are there actually any topics to show?
		if (!empty($context['topics']))
		{
			echo '
				<span class="nv_sort_label">', $txt['nv_sort_by'], '</span>
				<ul class="nv_sorts">';

			foreach (array('subject', 'starter', 'replies', 'views', 'last_post') as $sort_key)
				if (isset($context['topics_headers'][$sort_key]))
					echo '
					<li', $context['sort_by'] == $sort_key ? ' class="nv_sort_on"' : '', '>', $context['topics_headers'][$sort_key], '</li>';

			echo '
				</ul>';

			// Show a "select all" box for quick moderation?
			if (!empty($context['can_quick_mod']) && $options['display_quick_mod'] == 1)
				echo '
				<div class="moderation">
					<label class="nv_sr" for="nv_select_all">', $txt['check_all'], '</label>
					<input type="checkbox" id="nv_select_all" onclick="invertAll(this, this.form, \'topics[]\');">
				</div>';
		}

		// No topics... just say, "sorry bub".
		else
			echo '
				<h3 class="titlebg">', $txt['topic_alert_none'], '</h3>';

		echo '
			</div><!-- #topic_header -->';

		// Contain the topic list
		echo '
			<div id="topic_container">';

		// Group by last activity only when topics are in SMF's usual order: newest first.
		$nv_group = '';
		$nv_grouped = $context['sort_by'] == 'last_post' && $context['sort_direction'] == 'down';

		foreach ($context['topics'] as $topic)
		{
			if ($nv_grouped)
			{
				$group = Nelorvyn_topic_group($topic);

				if ($group !== $nv_group)
				{
					echo '
				<h3 class="nv_group nv_group_', $group, '">', $txt['nv_group_' . $group], '</h3>';

					$nv_group = $group;
				}
			}

			$unread = $topic['new'] && $context['user']['is_logged'];

			echo '
				<div class="', $topic['css_class'], ' nv_topic', $unread ? ' nv_unread' : '', '">
					<div class="board_icon nv_mark">
						<span class="nv_dot', $unread ? ' nv_dot_on' : '', '"></span>', $topic['is_posted_in'] ? '
						<span class="nv_posted_in" title="' . $txt['participation_caption'] . '"><span class="nv_sr">' . $txt['participation_caption'] . '</span></span>' : '', '
					</div>
					<div class="info', !empty($context['can_quick_mod']) ? '' : ' info_block', '">
						<div ', (!empty($topic['quick_mod']['modify']) ? 'id="topic_' . $topic['first_post']['id'] . '"  ondblclick="oQuickModifyTopic.modify_topic(\'' . $topic['id'] . '\', \'' . $topic['first_post']['id'] . '\');"' : ''), '>
							<div class="message_index_title">
								<span class="preview', $topic['is_sticky'] ? ' bold_text' : '', '" title="', $topic[(empty($modSettings['message_index_preview_first']) ? 'last_post' : 'first_post')]['preview'], '">
									<span id="msg_', $topic['first_post']['id'], '">', $topic['first_post']['link'], (!$topic['approved'] ? '&nbsp;<em>(' . $txt['awaiting_approval'] . ')</em>' : ''), '</span>
								</span>', $unread ? '
								<a href="' . $topic['new_href'] . '" id="newicon' . $topic['first_post']['id'] . '" class="new_posts">' . $txt['new'] . '</a>' : '';

			// The topic's state, as small icons after the subject.
			$flags = array();

			if ($topic['is_sticky'])
				$flags[] = '<span class="main_icons sticky" title="' . $txt['sticky_topic'] . '"></span>';

			if ($topic['is_locked'])
				$flags[] = '<span class="main_icons lock" title="' . $txt['locked_topic'] . '"></span>';

			if ($topic['is_poll'])
				$flags[] = '<span class="main_icons poll" title="' . $txt['poll'] . '"></span>';

			if ($topic['is_redirect'])
				$flags[] = '<span class="main_icons move" title="' . $txt['moved_topic'] . '"></span>';

			if ($topic['is_watched'])
				$flags[] = '<span class="main_icons watch" title="' . $txt['watching_this_topic'] . '"></span>';

			if (!empty($flags))
				echo '
								<span class="icons nv_flags">', implode('', $flags), '</span>';

			echo '
							</div>
							<p class="nv_topic_meta">
								', $txt['started_by'], ' ', $topic['first_post']['member']['link'], !empty($topic['pages']) ? '
								<span id="pages' . $topic['first_post']['id'] . '" class="topic_pages">' . $topic['pages'] . '</span>' : '', '
							</p>
						</div><!-- #topic_[first_post][id] -->
					</div><!-- .info -->
					<div class="board_stats nv_replies" title="', $txt['replies'], ': ', comma_format($topic['replies']), ' - ', $txt['views'], ': ', comma_format($topic['views']), '">
						<span class="nv_num">', comma_format($topic['replies']), '</span>
						<span class="nv_num_label">', $topic['replies'] == 1 ? $txt['nv_reply'] : $txt['nv_replies'], '</span>
					</div>
					<div class="lastpost">
						<p class="nv_last">
							<a class="nv_ago" href="', $topic['last_post']['href'], '" title="', strip_tags($topic['last_post']['time']), '"><time datetime="', Nelorvyn_iso($topic['last_post']['timestamp']), '">', Nelorvyn_ago($topic['last_post']['timestamp']), '</time></a>
							<span class="nv_by">', sprintf($txt['nv_by'], $topic['last_post']['member']['link']), '</span>
						</p>
					</div>';


			// Show the quick moderation options?
			if (!empty($context['can_quick_mod']))
			{
				echo '
					<div class="moderation">';

				if ($options['display_quick_mod'] == 1)
					echo '
						<input type="checkbox" name="topics[]" value="', $topic['id'], '">';
				else
				{
					// Check permissions on each and show only the ones they are allowed to use.
					if ($topic['quick_mod']['remove'])
						echo '<a href="', $scripturl, '?action=quickmod;board=', $context['current_board'], '.', $context['start'], ';actions%5B', $topic['id'], '%5D=remove;', $context['session_var'], '=', $context['session_id'], '" class="you_sure"><span class="main_icons delete" title="', $txt['remove_topic'], '"></span></a>';

					if ($topic['quick_mod']['lock'])
						echo '<a href="', $scripturl, '?action=quickmod;board=', $context['current_board'], '.', $context['start'], ';actions%5B', $topic['id'], '%5D=lock;', $context['session_var'], '=', $context['session_id'], '" class="you_sure"><span class="main_icons lock" title="', $topic['is_locked'] ? $txt['set_unlock'] : $txt['set_lock'], '"></span></a>';

					if ($topic['quick_mod']['lock'] || $topic['quick_mod']['remove'])
						echo '<br>';

					if ($topic['quick_mod']['sticky'])
						echo '<a href="', $scripturl, '?action=quickmod;board=', $context['current_board'], '.', $context['start'], ';actions%5B', $topic['id'], '%5D=sticky;', $context['session_var'], '=', $context['session_id'], '" class="you_sure"><span class="main_icons sticky" title="', $topic['is_sticky'] ? $txt['set_nonsticky'] : $txt['set_sticky'], '"></span></a>';

					if ($topic['quick_mod']['move'])
						echo '<a href="', $scripturl, '?action=movetopic;current_board=', $context['current_board'], ';board=', $context['current_board'], '.', $context['start'], ';topic=', $topic['id'], '.0"><span class="main_icons move" title="', $txt['move_topic'], '"></span></a>';
				}
				echo '
					</div><!-- .moderation -->';
			}
			echo '
				</div><!-- $topic[css_class] -->';
		}
		echo '
			</div><!-- #topic_container -->';

		if (!empty($context['can_quick_mod']) && $options['display_quick_mod'] == 1 && !empty($context['topics']))
		{
			echo '
			<div class="righttext" id="quick_actions">
				<select class="qaction" name="qaction"', $context['can_move'] ? ' onchange="this.form.move_to.disabled = (this.options[this.selectedIndex].value != \'move\');"' : '', '>
					<option value="">--------</option>';

			foreach ($context['qmod_actions'] as $qmod_action)
				if ($context['can_' . $qmod_action])
					echo '
					<option value="' . $qmod_action . '">' . $txt['quick_mod_' . $qmod_action] . '</option>';

			echo '
				</select>';

			// Show a list of boards they can move the topic to.
			if ($context['can_move'])
				echo '
				<span id="quick_mod_jump_to"></span>';

			echo '
				<input type="submit" value="', $txt['quick_mod_go'], '" onclick="return document.forms.quickModForm.qaction.value != \'\' &amp;&amp; confirm(\'', $txt['quickmod_confirm'], '\');" class="button qaction">
			</div><!-- #quick_actions -->';
		}

		echo '
		</div><!-- #messageindex -->';

		// Finish off the form - again.
		if (!empty($context['can_quick_mod']) && $options['display_quick_mod'] > 0 && !empty($context['topics']))
			echo '
		<input type="hidden" name="' . $context['session_var'] . '" value="' . $context['session_id'] . '">
	</form>';

		echo '
	<div class="pagesection">
		', template_button_strip($context['normal_buttons'], 'right'), '
		', $context['menu_separator'], '
		<div class="pagelinks floatleft">
			<a href="#main_content_section" class="button" id="bot">', $txt['go_up'], '</a>
			', $context['page_index'], '
		</div>';

		// Mobile action buttons (bottom)
		if (!empty($context['normal_buttons']))
			echo '
			<div class="mobile_buttons floatright">
				<a class="button mobile_act">', $txt['mobile_action'], '</a>
			</div>';

		echo '
	</div>';
	}

	// Show breadcrumbs at the bottom too.
	theme_linktree();

	if (!empty($context['can_quick_mod']) && $options['display_quick_mod'] == 1 && !empty($context['topics']) && $context['can_move'])
		echo '
	<script>
		if (typeof(window.XMLHttpRequest) != "undefined")
			aJumpTo[aJumpTo.length] = new JumpTo({
				sContainerId: "quick_mod_jump_to",
				sClassName: "qaction",
				sJumpToTemplate: "%dropdown_list%",
				iCurBoardId: ', $context['current_board'], ',
				iCurBoardChildLevel: ', $context['jump_to']['child_level'], ',
				sCurBoardName: "', $context['jump_to']['board_name'], '",
				sBoardChildLevelIndicator: "==",
				sBoardPrefix: "=> ",
				sCatSeparator: "-----------------------------",
				sCatPrefix: "",
				bNoRedirect: true,
				bDisabled: true,
				sCustomName: "move_to"
			});
	</script>';

	// Javascript for inline editing.
	echo '
	<script>
		var oQuickModifyTopic = new QuickModifyTopic({
			aHidePrefixes: Array("lockicon", "stickyicon", "pages", "newicon"),
			bMouseOnDiv: false,
		});
	</script>';

	template_topic_legend();

	// Lets pop the...
	echo '
	<div id="mobile_action" class="popup_container">
		<div class="popup_window description">
			<div class="popup_heading">', $txt['mobile_action'], '
				<a href="javascript:void(0);" class="main_icons hide_popup"></a>
			</div>
			', template_button_strip($context['normal_buttons']), '
		</div>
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
 * Which time group a topic belongs in, by its last post, in the visitor's own time zone.
 *
 * @param array $topic Topic data from the message index
 * @return string pinned, today, yesterday, week or earlier
 */
function Nelorvyn_topic_group($topic)
{
	if (!empty($topic['is_sticky']))
		return 'pinned';

	$day = new DateTime('today', Nelorvyn_timezone());
	$stamp = (int) $topic['last_post']['timestamp'];

	if ($stamp >= $day->getTimestamp())
		return 'today';

	$day->modify('-1 day');
	if ($stamp >= $day->getTimestamp())
		return 'yesterday';

	$day->modify('-5 days');
	if ($stamp >= $day->getTimestamp())
		return 'week';

	return 'earlier';
}


/**
 * Shows a legend for topic icons.
 */
function template_topic_legend()
{
	global $context, $settings, $txt, $modSettings;

	echo '
	<div class="tborder" id="topic_icons">
		<div class="information">
			<p id="message_index_jump_to"></p>';

	if (empty($context['no_topic_listing']))
		echo '
			<p class="floatleft">', !empty($modSettings['enableParticipation']) && $context['user']['is_logged'] ? '
				<span class="main_icons profile_sm"></span> ' . $txt['participation_caption'] . '<br>' : '', '
				' . ($modSettings['pollMode'] == '1' ? '<span class="main_icons poll"></span> ' . $txt['poll'] . '<br>' : '') . '
				<span class="main_icons move"></span> ' . $txt['moved_topic'] . '<br>
			</p>
			<p>
				<span class="main_icons lock"></span> ' . $txt['locked_topic'] . '<br>
				<span class="main_icons sticky"></span> ' . $txt['sticky_topic'] . '<br>
				<span class="main_icons watch"></span> ' . $txt['watching_topic'] . '<br>
			</p>';

	if (!empty($context['jump_to']))
		echo '
			<script>
				if (typeof(window.XMLHttpRequest) != "undefined")
					aJumpTo[aJumpTo.length] = new JumpTo({
						sContainerId: "message_index_jump_to",
						sJumpToTemplate: "<label class=\"smalltext jump_to\" for=\"%select_id%\">', $context['jump_to']['label'], '<" + "/label> %dropdown_list%",
						iCurBoardId: ', $context['current_board'], ',
						iCurBoardChildLevel: ', $context['jump_to']['child_level'], ',
						sCurBoardName: "', $context['jump_to']['board_name'], '",
						sBoardChildLevelIndicator: "==",
						sBoardPrefix: "=> ",
						sCatSeparator: "-----------------------------",
						sCatPrefix: "",
						sGoButtonLabel: "', $txt['quick_mod_go'], '"
					});
			</script>';

	echo '
		</div><!-- .information -->
	</div><!-- #topic_icons -->';
}

?>