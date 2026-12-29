<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2022 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1.0
 */

/**
 * Gossamer for SMF 2.1 - based on the SMF default member list template.
 * Every member is a card, with a strip of sort links above.
 *
 * @package Gossamer
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */

/**
 * Displays a sortable listing of all members registered on the forum.
 */
function template_main()
{
	global $context, $settings, $scripturl, $txt;

	echo '
	<div class="main_section" id="memberlist">
		<div class="pagesection">
			', template_button_strip($context['memberlist_buttons'], 'right'), '
			<div class="pagelinks floatleft">', $context['page_index'], '</div>
		</div>
		<div class="cat_bar">
			<h3 class="catbg">
				<span class="floatleft">', $txt['members_list'], '</span>';

	if (!isset($context['old_search']))
		echo '
				<span class="floatright">', $context['letter_links'], '</span>';
	echo '
			</h3>
		</div>';

	// Gossamer: the table's column headers become a strip of sort links.
	echo '
		<div id="mlist">
			<div class="gs_sorts">
				<span>', $txt['gs_sort_by'], '</span>';

	foreach ($context['columns'] as $key => $column)
	{
		if ($key == 'email_address' && !$context['can_send_email'])
			continue;

		// This is a selected column, so mark it, with the direction it is sorted in.
		if ($column['selected'])
			echo '
				<a class="active" href="', $column['href'], '" rel="nofollow">', $column['label'], ' <span class="main_icons sort_', $context['sort_direction'], '"></span></a>';
		else
			echo '
				', isset($column['link']) ? $column['link'] : $column['label'];
	}

	echo '
			</div>';

	// Assuming there are members loop through each one displaying their data.
	if (!empty($context['members']))
	{
		echo '
			<div class="gs_members">';

		foreach ($context['members'] as $member)
		{
			echo '
				<div class="gs_member"', empty($member['sort_letter']) ? '' : ' id="letter' . $member['sort_letter'] . '"', '>
					<a class="gs_member_face" href="', $member['href'], '" tabindex="-1" aria-hidden="true">', $member['avatar']['image'], '</a>
					<h4>
						<span class="', $member['online']['is_online'] == 1 ? 'on' : 'off', '" title="', $member['online']['text'], '"></span>
						', $member['link'], '
					</h4>
					<p class="gs_member_group">', empty($member['group']) ? $member['post_group'] : $member['group'], '</p>
					<p>', $txt['gs_joined'], ' ', $member['registered_date'], '</p>';

			if (!isset($context['disabled_fields']['posts']))
				echo '
					<p>', $txt['posts'], ': ', $member['posts'], '</p>';

			// Show custom fields marked to be shown here
			if (!empty($context['custom_profile_fields']['columns']))
				foreach ($context['custom_profile_fields']['columns'] as $key => $column)
					if (!empty($member['options'][$key]))
						echo '
					<p>', $column['label'], ': ', $member['options'][$key], '</p>';

			echo '
					<div class="gs_member_links">';

			if (!isset($context['disabled_fields']['website']) && $member['website']['url'] != '')
				echo '
						<a href="', $member['website']['url'], '" target="_blank" rel="noopener" title="', $member['website']['title'], '" aria-label="', $txt['website'], '"><i class="fas fa-globe" aria-hidden="true"></i></a>';

			if ($context['can_send_pm'])
				echo '
						<a href="', $member['online']['href'], '" title="', $txt['send_message'], '" aria-label="', $txt['send_message'], '"><i class="fas fa-envelope" aria-hidden="true"></i></a>';

			if ($context['can_send_email'])
				echo '
						<a href="mailto:', $member['email'], '" rel="nofollow" title="', $txt['email'], '" aria-label="', $txt['email'], '"><i class="fas fa-at" aria-hidden="true"></i></a>';

			echo '
					</div>
				</div>';
		}

		echo '
			</div><!-- .gs_members -->';
	}
	// No members?
	else
		echo '
			<div class="windowbg">', $txt['search_no_results'], '</div>';

	echo '
		</div><!-- #mlist -->';

	// Show the page numbers again. (makes 'em easier to find!)
	echo '
		<div class="pagesection">
			<div class="pagelinks floatleft">', $context['page_index'], '</div>';

	// If it is displaying the result of a search show a "search again" link to edit their criteria.
	if (isset($context['old_search']))
		echo '
			<div class="buttonlist floatright">
				<a class="button" href="', $scripturl, '?action=mlist;sa=search;search=', $context['old_search_value'], '">', $txt['mlist_search_again'], '</a>
			</div>';
	echo '
		</div>
	</div><!-- #memberlist -->';

}

/**
 * A page allowing people to search the member list.
 */
function template_search()
{
	global $context, $scripturl, $txt;

	// Start the submission form for the search!
	echo '
	<form action="', $scripturl, '?action=mlist;sa=search" method="post" accept-charset="', $context['character_set'], '">
		<div id="memberlist">
			<div class="pagesection">
				', template_button_strip($context['memberlist_buttons'], 'right'), '
			</div>
			<div class="cat_bar">
				<h3 class="catbg mlist">
					<span class="main_icons filter"></span>', $txt['mlist_search'], '
				</h3>
			</div>
			<div id="advanced_search" class="roundframe">
				<dl id="mlist_search" class="settings">
					<dt>
						<label><strong>', $txt['search_for'], ':</strong></label>
					</dt>
					<dd>
						<input type="text" name="search" value="', $context['old_search'], '" size="40">
					</dd>
					<dt>
						<label><strong>', $txt['mlist_search_filter'], ':</strong></label>
					</dt>
					<dd>
						<ul>';

	foreach ($context['search_fields'] as $id => $title)
		echo '
							<li>
								<input type="checkbox" name="fields[]" id="fields-', $id, '" value="', $id, '"', in_array($id, $context['search_defaults']) ? ' checked' : '', '>
								<label for="fields-', $id, '">', $title, '</label>
							</li>';

	echo '
						</ul>
					</dd>
				</dl>
				<input type="submit" name="submit" value="' . $txt['search'] . '" class="button floatright">
			</div><!-- #advanced_search -->
		</div><!-- #memberlist -->
	</form>';
}

?>
