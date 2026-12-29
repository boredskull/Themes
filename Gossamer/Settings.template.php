<?php
/**
 * Simple Machines Forum (SMF)
 *
 * @package SMF
 * @author Simple Machines https://www.simplemachines.org
 * @copyright 2025 Simple Machines and individual contributors
 * @license https://www.simplemachines.org/about/smf/license.php BSD
 *
 * @version 2.1.7
 */

/**
 * Gossamer for SMF 2.1 - SMF's default settings plus the Gossamer options.
 *
 * @package Gossamer
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.1
 */

/**
 * This pseudo-template defines all the theme options
 */
function template_options()
{
	global $context, $settings, $txt, $modSettings;

	$context['theme_options'] = array(
		$txt['theme_opt_display'],
		array(
			'id' => 'show_children',
			'label' => $txt['show_children'],
			'default' => true,
		),
		array(
			'id' => 'topics_per_page',
			'label' => $txt['topics_per_page'],
			'options' => array(
				0 => $txt['per_page_default'],
				5 => 5,
				10 => 10,
				25 => 25,
				50 => 50,
			),
			'default' => true,
			'enabled' => empty($modSettings['disableCustomPerPage']),
		),
		array(
			'id' => 'messages_per_page',
			'label' => $txt['messages_per_page'],
			'options' => array(
				0 => $txt['per_page_default'],
				5 => 5,
				10 => 10,
				25 => 25,
				50 => 50,
			),
			'default' => true,
			'enabled' => empty($modSettings['disableCustomPerPage']),
		),
		array(
			'id' => 'view_newest_first',
			'label' => $txt['recent_posts_at_top'],
			'default' => true,
		),
		array(
			'id' => 'show_no_avatars',
			'label' => $txt['show_no_avatars'],
			'default' => true,
		),
		array(
			'id' => 'show_no_signatures',
			'label' => $txt['show_no_signatures'],
			'default' => true,
		),
		array(
			'id' => 'show_no_censored',
			'label' => $txt['show_no_censored'],
			'default' => false,
			'enabled' => !empty($modSettings['allow_no_censored']),
		),
		array(
			'id' => 'posts_apply_ignore_list',
			'label' => $txt['posts_apply_ignore_list'],
			'default' => false,
			'enabled' => !empty($modSettings['enable_buddylist'])
		),
		$txt['theme_opt_posting'],
		array(
			'id' => 'return_to_post',
			'label' => $txt['return_to_post'],
			'default' => true,
		),
		array(
			'id' => 'no_new_reply_warning',
			'label' => $txt['no_new_reply_warning'],
			'default' => true,
		),
		array(
			'id' => 'wysiwyg_default',
			'label' => $txt['wysiwyg_default'],
			'default' => false,
			'enabled' => empty($modSettings['disable_wysiwyg']),
		),
		array(
			'id' => 'drafts_autosave_enabled',
			'label' => $txt['drafts_autosave_enabled'],
			'default' => true,
			'enabled' => !empty($modSettings['drafts_autosave_enabled']) && (!empty($modSettings['drafts_post_enabled']) || !empty($modSettings['drafts_pm_enabled'])),
		),
		array(
			'id' => 'drafts_show_saved_enabled',
			'label' => $txt['drafts_show_saved_enabled'],
			'default' => true,
			'enabled' => !empty($modSettings['drafts_show_saved_enabled']) && (!empty($modSettings['drafts_post_enabled']) || !empty($modSettings['drafts_pm_enabled'])),
		),
		$txt['theme_opt_moderation'],
		array(
			'id' => 'display_quick_mod',
			'label' => $txt['display_quick_mod'],
			'options' => array(
				0 => $txt['display_quick_mod_none'],
				1 => $txt['display_quick_mod_check'],
				2 => $txt['display_quick_mod_image'],
			),
			'default' => true,
		),
		$txt['theme_opt_personal_messages'],
		array(
			'id' => 'popup_messages',
			'label' => $txt['popup_messages'],
			'default' => true,
		),
		array(
			'id' => 'view_newest_pm_first',
			'label' => $txt['recent_pms_at_top'],
			'default' => true,
		),
		array(
			'id' => 'pm_remove_inbox_label',
			'label' => $txt['pm_remove_inbox_label'],
			'default' => true,
		),
		!empty($modSettings['cal_enabled']) ? $txt['theme_opt_calendar'] : '',
		array(
			'id' => 'calendar_default_view',
			'label' => $txt['calendar_default_view'],
			'options' => array(
				'viewlist' => $txt['calendar_viewlist'],
				'viewmonth' => $txt['calendar_viewmonth'],
				'viewweek' => $txt['calendar_viewweek']
			),
			'default' => true,
			'enabled' => !empty($modSettings['cal_enabled']),
		),
		array(
			'id' => 'calendar_start_day',
			'label' => $txt['calendar_start_day'],
			'options' => array(
				0 => $txt['days'][0],
				1 => $txt['days'][1],
				6 => $txt['days'][6],
			),
			'default' => true,
			'enabled' => !empty($modSettings['cal_enabled']),
		),
	);

	// Gossamer: how each member sees the forum. These come first, so they are easy to find.
	$silks = array();
	foreach (array('dew', 'heather', 'rowan', 'skylark') as $variant)
		$silks[$variant] = $txt['gs_silk_' . $variant];

	$context['theme_options'] = array_merge(array(
		$txt['gs_options'],
		array(
			'id' => 'theme_variant',
			'label' => $txt['gs_silk'],
			'options' => $silks,
			'default' => true,
			'enabled' => empty($settings['disable_user_variant']) || allowedTo('admin_forum'),
		),
		array(
			'id' => 'gs_mode',
			'label' => $txt['gs_mode'],
			'options' => array(
				'light' => $txt['gs_mode_light'],
				'dark' => $txt['gs_mode_dark'],
				'auto' => $txt['gs_mode_auto'],
			),
			'default' => true,
		),
		array(
			'id' => 'gs_density',
			'label' => $txt['gs_density'],
			'options' => array(
				'airy' => $txt['gs_density_airy'],
				'snug' => $txt['gs_density_snug'],
			),
			'default' => true,
		),
		array(
			'id' => 'gs_boards',
			'label' => $txt['gs_boards'],
			'options' => array(
				'cards' => $txt['gs_boards_cards'],
				'strands' => $txt['gs_boards_strands'],
			),
			'default' => true,
		),
		array(
			'id' => 'gs_skull',
			'label' => $txt['gs_skull'],
			'description' => $txt['gs_skull_desc'],
			'options' => array(
				'on' => $txt['gs_skull_on'],
				'off' => $txt['gs_skull_off'],
			),
			'default' => true,
			'enabled' => empty($settings['gs_no_skull']),
		),
	), $context['theme_options']);
}

/**
 * This pseudo-template defines all the available theme settings (but not their actual values)
 */
function template_settings()
{
	global $context, $settings, $txt;

	// This page previews the four silks, and their thumbnails live in our own images folder.
	$settings['images_url'] = $settings['theme_url'] . '/images';

	$context['theme_settings'] = array(
		array(
			'id' => 'header_logo_url',
			'label' => $txt['header_logo_url'],
			'description' => $txt['header_logo_url_desc'],
			'type' => 'text',
		),
		array(
			'id' => 'site_slogan',
			'label' => $txt['site_slogan'],
			'description' => $txt['site_slogan_desc'],
			'type' => 'text',
		),
		array(
			'id' => 'og_image',
			'label' => $txt['og_image'],
			'description' => $txt['og_image_desc'],
			'type' => 'url',
		),
		'',
		array(
			'id' => 'smiley_sets_default',
			'label' => $txt['smileys_default_set_for_theme'],
			'options' => $context['smiley_sets'],
			'type' => 'text',
		),
		'',
		array(
			'id' => 'enable_news',
			'label' => $txt['enable_random_news'],
		),
		array(
			'id' => 'show_newsfader',
			'label' => $txt['news_fader'],
		),
		array(
			'id' => 'newsfader_time',
			'label' => $txt['admin_fader_delay'],
			'type' => 'number',
		),
		'',
		array(
			'id' => 'number_recent_posts',
			'label' => $txt['number_recent_posts'],
			'description' => $txt['zero_to_disable'],
			'type' => 'number',
		),
		array(
			'id' => 'show_stats_index',
			'label' => $txt['show_stats_index'],
		),
		array(
			'id' => 'show_latest_member',
			'label' => $txt['latest_members'],
		),
		array(
			'id' => 'show_group_key',
			'label' => $txt['show_group_key'],
		),
		array(
			'id' => 'display_who_viewing',
			'label' => $txt['who_display_viewing'],
			'options' => array(
				0 => $txt['who_display_viewing_off'],
				1 => $txt['who_display_viewing_numbers'],
				2 => $txt['who_display_viewing_names'],
			),
			'type' => 'list',
		),
	);

	// Gossamer: a group for each part of the page, ahead of SMF's own settings.
	$groups = array(
		array('gs_mark' => 'list', 'ft_icon' => 'text', 'ft_icon_color' => 'text', 'gs_fold_boards' => 'check', 'gs_no_skull' => 'check'),
		array('enable_hero' => 'check', 'hero_index' => 'check', 'hero_img' => 'text', 'hero_title' => 'text', 'hero_description' => 'text', 'hero_url' => 'text', 'hero_button' => 'text'),
	);

	$links = array();
	for ($i = 1; $i <= 6; $i++)
		$links += array('top_link_name_' . $i => 'text', 'top_link_' . $i => 'text');
	$groups[] = $links;

	$social = array();
	foreach (array('facebook', 'twitter', 'youtube', 'linkedin', 'instagram', 'discord', 'mastodon', 'bluesky', 'github', 'rss') as $site)
		$social[$site . '_url'] = 'text';
	$groups[] = $social;

	for ($column = 1; $column <= 4; $column++)
	{
		$group = $column == 1 ? array('fmenu_enabled' => 'check') : array();
		$group['fmenu_heading' . $column] = 'text';

		if ($column == 4)
			$group['fmenu_title13'] = 'textarea';
		else
			for ($i = $column * 4 - 3; $i <= $column * 4; $i++)
				$group += array('fmenu_title' . $i => 'text', 'fmenu_url' . $i => 'text');

		$groups[] = $group;
	}

	$gossamer = array();
	foreach ($groups as $group)
	{
		foreach ($group as $id => $type)
		{
			$setting = array('id' => $id, 'label' => template_gs_label($id));

			if (isset($txt['gs_set_' . $id . '_desc']))
				$setting['description'] = $txt['gs_set_' . $id . '_desc'];
			if ($type != 'check')
				$setting['type'] = $type;
			if ($id == 'gs_mark')
				$setting['options'] = array(
					'swallow' => $txt['gs_mark_swallow'],
					'wing' => $txt['gs_mark_wing'],
					'none' => $txt['gs_mark_none'],
				);

			$gossamer[] = $setting;
		}
		$gossamer[] = '';
	}

	$context['theme_settings'] = array_merge($gossamer, $context['theme_settings']);
}

/**
 * Gossamer: the name of a setting. The numbered links share one string each, and so do the social links.
 *
 * @param string $id The setting's ID.
 * @return string Its label.
 */
function template_gs_label($id)
{
	global $txt;

	if (isset($txt['gs_set_' . $id]))
		return $txt['gs_set_' . $id];

	if (substr($id, -4) == '_url' && isset($txt['gs_social_' . substr($id, 0, -4)]))
		return sprintf($txt['gs_set_social'], $txt['gs_social_' . substr($id, 0, -4)]);

	return preg_match('~^(\w+?)_?(\d+)$~', $id, $match) && isset($txt['gs_set_' . $match[1]]) ? sprintf($txt['gs_set_' . $match[1]], $match[2]) : $id;
}

?>
