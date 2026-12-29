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
 * This pseudo-template defines all the theme options
 */
function template_options()
{
	global $context, $txt, $modSettings;

	$context['theme_options'] = array(
		$txt['aether_customise'],
		array(
			'id' => 'aether_mode',
			'label' => $txt['aether_mode'],
			'options' => array(
				'auto' => $txt['aether_mode_auto'],
				'light' => $txt['aether_mode_light'],
				'dark' => $txt['aether_mode_dark'],
			),
			'default' => false,
		),
		array(
			'id' => 'aether_density',
			'label' => $txt['aether_density'],
			'options' => array(
				'comfortable' => $txt['aether_density_comfortable'],
				'cosy' => $txt['aether_density_cosy'],
				'compact' => $txt['aether_density_compact'],
			),
			'default' => false,
		),
		array(
			'id' => 'aether_accent',
			'label' => $txt['aether_accent'],
			'options' => array(
				'azure' => $txt['aether_accent_azure'],
				'iris' => $txt['aether_accent_iris'],
				'rose' => $txt['aether_accent_rose'],
				'amber' => $txt['aether_accent_amber'],
				'jade' => $txt['aether_accent_jade'],
				'graphite' => $txt['aether_accent_graphite'],
			),
			'default' => false,
		),
		array(
			'id' => 'aether_nav',
			'label' => $txt['aether_panel_nav'],
			'options' => array(
				'1' => $txt['aether_shown'],
				'0' => $txt['aether_hidden'],
			),
			'default' => false,
		),
		array(
			'id' => 'aether_info',
			'label' => $txt['aether_panel_info'],
			'options' => array(
				'1' => $txt['aether_shown'],
				'0' => $txt['aether_hidden'],
			),
			'default' => false,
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

	// Our thumbnail lives in our own images folder; everything else comes from SMF's default theme.
	$settings['images_url'] = $settings['theme_url'] . '/images';

	$context['theme_settings'] = array(
		array(
			'id' => 'aether_mode',
			'label' => sprintf($txt['aether_default_for'], $txt['aether_mode']),
			'options' => array(
				'auto' => $txt['aether_mode_auto'],
				'light' => $txt['aether_mode_light'],
				'dark' => $txt['aether_mode_dark'],
			),
			'type' => 'list',
		),
		array(
			'id' => 'aether_density',
			'label' => sprintf($txt['aether_default_for'], $txt['aether_density']),
			'options' => array(
				'comfortable' => $txt['aether_density_comfortable'],
				'cosy' => $txt['aether_density_cosy'],
				'compact' => $txt['aether_density_compact'],
			),
			'type' => 'list',
		),
		array(
			'id' => 'aether_accent',
			'label' => sprintf($txt['aether_default_for'], $txt['aether_accent']),
			'options' => array(
				'azure' => $txt['aether_accent_azure'],
				'iris' => $txt['aether_accent_iris'],
				'rose' => $txt['aether_accent_rose'],
				'amber' => $txt['aether_accent_amber'],
				'jade' => $txt['aether_accent_jade'],
				'graphite' => $txt['aether_accent_graphite'],
			),
			'type' => 'list',
		),
		array(
			'id' => 'aether_keep_order',
			'label' => $txt['aether_keep_order'],
			'description' => $txt['aether_keep_order_desc'],
		),
		array(
			'id' => 'aether_hide_excerpts',
			'label' => $txt['aether_hide_excerpts'],
			'description' => $txt['aether_hide_excerpts_desc'],
		),
		array(
			'id' => 'aether_hide_controls',
			'label' => $txt['aether_hide_controls'],
			'description' => $txt['aether_hide_controls_desc'],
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
