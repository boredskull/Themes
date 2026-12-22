YULELOG for SMF 2.1  -  version 1.0.0
=====================================

A snowy Nordic night for your forum. Light a lantern and settle in.

A BoredSkull theme built on SMF's own markup for boards, topics and posts.

THE LODGE LAYOUT
  - a snowy landscape across the top of every page: the northern
    lights, a moon (a pale sun in Frost), two pine ridges and a cabin
    with lit windows, with the forum name and your season's greeting
    over it
  - a menu bar under the landscape with snow along its edge. It stays
    at the top as you scroll, and never wraps: what does not fit goes
    into More, including menus that mods add
  - the Lodge: on the board index, a column of cards beside the boards
    - a welcome card for guests, with register and log in
    - the countdown: the sleeps until Christmas, a Merry Christmas on
      the day, then the days until the New Year
    - Choose your sky
    - SMF's info centre as cards: Fresh tracks in the snow (recent
      posts), On the calendar, The lodge book (stats) and By the fire
      (who's online). Info centre blocks added by mods get a card too
  - on tablets and phones the Lodge moves under the boards

BOARDS AND TOPICS
  - three layouts, chosen for each category by the admin:
    Lodge (a row for each board), Cabins (snow-roofed tiles whose
    windows light up when there are new posts) and Ledger (names and
    last activity only)
  - board and topic pages open with a centred heading under a lantern
    flake, then one panel of rows for sub-boards and topics
  - posts: the author on a pine panel beside the letter, with a
    snow-ringed avatar; on phones the author sits in a band above it
  - profiles with a night-sky cover, and a clean mailbox for messages

THE SEASON
  - gentle snowfall drifting behind everything: full at the sides, a
    light dusting behind the text. Members can turn it off in
    Profile > Look and Layout, admins can turn it off for everyone, and
    it always stays still for visitors who ask for reduced motion
  - snow caps on the menu bar, cards, panels and posts
  - lanterns: boards with new posts glow warm, and NEW labels are
    lantern-gold
  - a pine ridge along the foot of every page
  - Cormorant for names and titles, Nunito Sans for reading, both
    included in fonts/ as WOFF2

FOUR SKIES
  Midnight (default), Aurora and Fjord are night skies; Frost is a bright
  snowy morning. The landscape follows the sky. Members switch from the
  Lodge, the footer or Profile > Look and Layout.

THEME SETTINGS (Admin > Themes and Layout > Theme Settings, YuleLog)
  Season's greeting, Hide the Christmas countdown, Turn off the snowfall
  for everyone, Hide the welcome for guests, Welcome text for guests,
  and a layout for each category.

MEMBER OPTIONS (Profile > Look and Layout)
  At the top, under YuleLog: sky and snowfall.

INSTALL
  Admin > Configuration > Themes and Layout > Install a new theme, then
  upload YuleLog.zip (theme_info.xml sits at the zip root).

MOD COMPATIBILITY
  - index.template.php keeps SMF's stock comments in template_init(),
    template_html_above(), template_body_above(), template_body_below()
    and theme_linktree(), so mods that search for them still install.
  - YuleLog includes only the index, BoardIndex and Settings
    templates. Boards, topics, profiles and messages use SMF's default
    templates, restyled.
  - Every menu, button strip and quick button comes from $context, so
    items added by mods appear by themselves.

TRANSLATING
  All of YuleLog's text is in languages/ThemeStrings.english.php and
  languages/Settings.english.php. Copy them to *.yourlanguage.php.

ARTWORK
  Artwork © 2026 BoredSkull. The thumbnails, the snowy landscape (sky,
  moon, pines and cabin), the snowflake mark and the icons were made for
  YuleLog.

LICENCE
  YuleLog: ISC (LICENSE.txt). Templates based on the SMF 2.1 default
  theme: BSD (SMF-LICENSE.txt). Cormorant and Nunito Sans: SIL OFL 1.1.

  YuleLog by BoredSkull - https://boredskull.net
