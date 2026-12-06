<?php
// Version: 2.1; ThemeStrings (Tessera)

/**
 * Tessera, an SMF 2.1 theme by BoredSkull (https://boredskull.net).
 * English strings. Copy this file to ThemeStrings.yourlanguage.php to translate.
 *
 * @package Tessera
 * @author BoredSkull https://boredskull.net
 * @copyright 2026 BoredSkull
 * @license ISC (see LICENSE.txt)
 *
 * @version 1.0.0
 */

// The bar and the menu.
$txt['tessera_skip'] = 'Skip to content';
$txt['tessera_menu'] = 'Main menu';
$txt['tessera_more'] = 'More';
$txt['tessera_forum'] = 'Forum';
$txt['tessera_site_home'] = 'Home';
$txt['tessera_search_placeholder'] = 'Search';
$txt['tessera_language'] = 'Language';

// Personalise: the hue, mono and the mode.
$txt['tessera_personal_title'] = 'Your colours';
$txt['tessera_personal_member'] = 'Pick any colour. The whole palette follows it, light or dark, and it is saved to your profile.';
$txt['tessera_personal_guest'] = 'Pick any colour. The whole palette follows it, and this browser remembers it.';
$txt['tessera_hue'] = 'Colour';
$txt['tessera_mono'] = 'Graphite';
$txt['tessera_hue_reset'] = 'Forum default';
$txt['tessera_mode'] = 'Light or dark';
$txt['tessera_mode_auto'] = 'Auto';
$txt['tessera_mode_light'] = 'Light';
$txt['tessera_mode_dark'] = 'Dark';
$txt['tessera_done'] = 'Done';
// The preview in the panel: a post from someone else, one of yours, and sample board artwork.
$txt['tessera_preview_them'] = 'Love this colour!';
$txt['tessera_preview_mine'] = 'Thanks, it\'s mine.';
$txt['tessera_preview_art'] = 'Board artwork';
// Twelve names around the colour wheel, every 30 degrees from 0.
$txt['tessera_hue_names'] = array('Rose', 'Red', 'Orange', 'Gold', 'Lime', 'Green', 'Teal', 'Cyan', 'Azure', 'Blue', 'Violet', 'Magenta');
// argument(s): the hue in degrees, its name
$txt['tessera_hue_option'] = '%2$s (%1$d°)';

// The home screen (board index).
// argument(s): the member's name
$txt['tessera_hello'] = 'Hello, %1$s';
$txt['tessera_hello_guest'] = 'Welcome';
$txt['tessera_your_forum'] = 'Your forum';
$txt['tessera_arrange'] = 'Arrange';
$txt['tessera_reset'] = 'Reset layout';
$txt['tessera_arrange_help'] = 'Drag a section by its handle (or use the arrows), choose small, medium or large, and pin boards with the star. Your layout is saved to your profile.';
$txt['tessera_arrange_help_guest'] = 'Drag a section by its handle (or use the arrows), choose small, medium or large, and pin boards with the star. This browser remembers your layout.';
$txt['tessera_move'] = 'Drag to move';
// argument(s): the category name
$txt['tessera_move_named'] = 'Move %1$s. Use the arrow keys to move it.';
$txt['tessera_move_up'] = 'Move earlier';
$txt['tessera_move_down'] = 'Move later';
$txt['tessera_size'] = 'Size';
$txt['tessera_size_s'] = 'Small';
$txt['tessera_size_m'] = 'Medium';
$txt['tessera_size_l'] = 'Large';
$txt['tessera_pinned'] = 'Pinned';
$txt['tessera_pins_hint'] = 'Pin your favourite boards with the star and they will wait for you here.';
$txt['tessera_pin'] = 'Pin to the top';
// argument(s): the board name
$txt['tessera_pin_named'] = 'Pin %1$s to the top';
// Announced to screen readers. argument(s): the category name, its new position
$txt['tessera_moved'] = '%1$s moved to position %2$d';
// argument(s): the category name, the size
$txt['tessera_resized'] = '%1$s is now %2$s';
$txt['tessera_pinned_now'] = 'Pinned';
$txt['tessera_unpinned_now'] = 'Unpinned';
$txt['tessera_layout_reset'] = 'Layout reset';
$txt['tessera_layout_saved'] = 'Layout saved';
$txt['tessera_layout_failed'] = 'Your layout could not be saved. Please try again.';

// argument(s): the number of boards
$txt['tessera_board_count'] = '%1$d boards';
$txt['tessera_board_count_one'] = '%1$d board';
$txt['tessera_no_posts'] = 'No posts yet';

// The topic inbox (message index).
$txt['tessera_topics_pinned'] = 'Pinned';
$txt['tessera_topics_latest'] = 'Latest';
$txt['tessera_posted_in'] = 'You have posted in this topic';

// The conversation (topic display).
$txt['tessera_today'] = 'Today';
$txt['tessera_yesterday'] = 'Yesterday';
// Date format for the day dividers (SMF strftime style).
$txt['tessera_day_format'] = '%A, %d %B %Y';
// Time format beside each post.
$txt['tessera_time_format'] = '%H:%M';
$txt['tessera_op'] = 'OP';
$txt['tessera_op_title'] = 'Started this topic';
// argument(s): the member's name
$txt['tessera_card_open'] = 'About %1$s';
$txt['tessera_write_reply'] = 'Reply';

// Profile > Look and Layout.
$txt['tessera_opt_title'] = 'Tessera';
$txt['tessera_hue_default'] = 'Forum default';
$txt['tessera_hue_desc'] = 'You can also change it from the colour button in the top bar.';
$txt['tessera_one_side'] = 'Show my own posts on the left like everyone else\'s';

// The footer.
$txt['tessera_credit'] = 'Theme <strong>Tessera</strong> by <a href="https://boredskull.net">BoredSkull</a>';

// Theme settings (Admin > Themes and Layout > Theme Settings).
$txt['tessera_default_hue'] = 'Default colour';
$txt['tessera_default_hue_desc'] = 'Used for guests and for members who have not picked their own. The whole palette, light and dark, is worked out from it.';
$txt['tessera_default_mode'] = 'Default light or dark mode';
$txt['tessera_default_mode_desc'] = 'Members can change it from the colour button in the top bar or in Profile > Look and Layout.';
$txt['tessera_mode_opt_auto'] = 'Follow the visitor\'s device';
$txt['tessera_default_size'] = 'Default size of board index sections';
$txt['tessera_default_size_desc'] = 'Members can change each section\'s size when they arrange their board index.';
$txt['tessera_no_guest_arrange'] = 'Only members can arrange the board index';
$txt['tessera_no_guest_arrange_desc'] = 'Guests normally can, and their layout is kept in their browser.';
$txt['tessera_one_side_all'] = 'Show every post on the left';
$txt['tessera_one_side_all_desc'] = 'By default a member\'s own posts sit on the right of a topic, like a chat. Tick this to keep everyone on one side.';
$txt['tessera_home_url'] = 'Extra "Home" item URL';
$txt['tessera_home_url_desc'] = 'Adds a Home item to the main menu linking back to your main website, and renames the forum\'s own Home to "Forum". Leave blank to disable.';

?>