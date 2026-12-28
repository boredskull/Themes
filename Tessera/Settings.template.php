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
 *
 * Tessera changes: BoredSkull https://boredskull.net, ISC (see LICENSE.txt).
 */

/**
 * This pseudo-template defines all the theme options
 */
function template_options()
{
	global $context, $txt, $modSettings;

	// Tessera: the member's hue (36 steps of ten degrees, or graphite), their mode,
	// and whether their own posts sit on the right of a conversation.
	$ts_hues = array('' => $txt['tessera_hue_default'], 'mono' => $txt['tessera_mono']);
	for ($ts_h = 0; $ts_h < 360; $ts_h += 10)
		$ts_hues[(string) $ts_h] = sprintf($txt['tessera_hue_option'], $ts_h, $txt['tessera_hue_names'][(int) round($ts_h / 30) % 12]);

	$context['theme_options'] = array(
		$txt['tessera_opt_title'],
		array(
			'id' => 'ts_hue',
			'label' => $txt['tessera_hue'],
			'description' => $txt['tessera_hue_desc'],
			'options' => $ts_hues,
			'default' => true,
		),
		array(
			'id' => 'ts_mode',
			'label' => $txt['tessera_mode'],
			'options' => array(
				'' => $txt['tessera_hue_default'],
				'auto' => $txt['tessera_mode_auto'],
				'light' => $txt['tessera_mode_light'],
				'dark' => $txt['tessera_mode_dark'],
			),
			'default' => true,
		),
		array(
			'id' => 'ts_one_side',
			'label' => $txt['tessera_one_side'],
			'default' => true,
		),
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
}

/**
 * This pseudo-template defines all the available theme settings (but not their actual values)
 */
function template_settings()
{
	global $context, $settings, $txt;

	// This page previews Tessera's settings, and its thumbnail lives in our own images folder.
	$settings['images_url'] = $settings['theme_url'] . '/images';

	// Show the colour and size in use until the admin picks others. Without this, saving any setting would pick the first in the list.
	if (!isset($settings['ts_default_hue']) || $settings['ts_default_hue'] === '')
		$settings['ts_default_hue'] = '250';
	if (empty($settings['ts_default_size']))
		$settings['ts_default_size'] = 'm';

	$ts_hues = array('mono' => $txt['tessera_mono']);
	for ($ts_h = 0; $ts_h < 360; $ts_h += 10)
		$ts_hues[(string) $ts_h] = sprintf($txt['tessera_hue_option'], $ts_h, $txt['tessera_hue_names'][(int) round($ts_h / 30) % 12]);

	$context['theme_settings'] = array(
		// Tessera options.
		array(
			'id' => 'ts_default_hue',
			'label' => $txt['tessera_default_hue'],
			'description' => $txt['tessera_default_hue_desc'],
			'options' => $ts_hues,
			'type' => 'list',
		),
		array(
			'id' => 'ts_default_mode',
			'label' => $txt['tessera_default_mode'],
			'description' => $txt['tessera_default_mode_desc'],
			'options' => array(
				'auto' => $txt['tessera_mode_opt_auto'],
				'light' => $txt['tessera_mode_light'],
				'dark' => $txt['tessera_mode_dark'],
			),
			'type' => 'list',
		),
		array(
			'id' => 'ts_default_size',
			'label' => $txt['tessera_default_size'],
			'description' => $txt['tessera_default_size_desc'],
			'options' => array(
				'm' => $txt['tessera_size_m'],
				's' => $txt['tessera_size_s'],
				'l' => $txt['tessera_size_l'],
			),
			'type' => 'list',
		),
		array(
			'id' => 'ts_no_guest_arrange',
			'label' => $txt['tessera_no_guest_arrange'],
			'description' => $txt['tessera_no_guest_arrange_desc'],
		),
		array(
			'id' => 'ts_one_side',
			'label' => $txt['tessera_one_side_all'],
			'description' => $txt['tessera_one_side_all_desc'],
		),
		array(
			'id' => 'ts_home_url',
			'label' => $txt['tessera_home_url'],
			'description' => $txt['tessera_home_url_desc'],
			'type' => 'url',
		),
		'',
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
}

?>
