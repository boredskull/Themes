LAMINA for SMF 2.1  -  version 1.0.0
====================================

One community. Multiple perspectives.

An airy, editorial BoredSkull theme. Lamina keeps SMF's own markup for
boards, topics and posts, and changes how they are laid out and read.

  - three navigation layers:
      1. the capsule: forum name, main menu, search and the member's tray
         on one floating row. The menu never wraps: what does not fit
         goes into More, including menus that mods add
      2. the context bar: where you are, the news line, and the main
         action for the page (Reply in a topic, New topic in a board)
      3. the dock: Forum, Unread, Replies, Messages, Alerts and the
         command centre. On phones it becomes the bottom bar
  - the command centre: press Ctrl + K (Cmd + K on a Mac) to jump to any
    page or action in the menu, or to search the forum. It only lists
    what the member is allowed to see
  - per-category board layouts, set in the theme settings:
      Editorial   one large featured board on stacked sheets
      Mosaic      tiles of different sizes, tinted from the palette
      Directory   a clean list in one card
      Minimal     names and last activity only
    Categories left on Automatic get Editorial, Mosaic, then Directory
  - perspectives: members choose how the board index looks for them,
    from the switch above the boards or in Profile > Look and Layout:
      Layout      the admin's layouts
      Pulse       the latest discussions first, then compact boards
      Classic     every category as a directory
      Focus       names and last activity only
  - the discussion hub: topic lists with the starter's and last poster's
    avatars (or their initial), status chips and three densities:
    Comfortable, Compact and Expanded
  - topics as a reading timeline: the author above each post, posts
    joined by a line, author details folded behind a button, long
    quotes folded, and a reading progress bar. Members who prefer it can
    switch to Traditional (author on the left)
  - the Lamina look on every page: colour bands open each page, every
    section title carries the mark, and the main forms sit on stacked
    sheets
  - boards open with an editorial masthead: category, name, description,
    topic and sub-board counts, and New topic
  - topics read like articles: a large title, the opening post as the
    lead, a topic bar that keeps the title and Reply in reach, and a
    navigator beside the posts showing where you are on the page
  - profiles as personal spaces: a banded cover, a large avatar, the
    member's group and links, and their details in clean cards
  - private messages as a mailbox: a clean list with unread messages
    highlighted, and messages in cards
  - a welcome for guests on the board index, with sign-up and log-in
  - five variants: Iris (default), Glacier and Solar on a white base,
    Graphite (dark) and Obsidian (true black for OLED screens)
  - its own font: DM Sans, included in fonts/ as WOFF2

INSTALL
  Admin > Configuration > Themes and Layout > Install a new theme, then
  upload Lamina.zip (theme_info.xml sits at the zip root).

VARIANTS
  - members and guests can switch from the swatches above the boards, in
    the footer of every page, or in the command centre (Ctrl + K).
    Members' choices are saved to their profile, and the Variant option is
    also at the top of Profile > Look and Layout
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked to let members choose
    their own in Profile > Look and Layout
  Each variant is css/index_{variant}.css and sets the accent colours;
  Graphite and Obsidian also switch the colour scheme to dark.

THEME SETTINGS (Admin > Themes and Layout > Theme Settings, Lamina;
admins also get a "Lamina settings" link above the boards)
  Lamina's settings come first on the page:
  Hide the welcome for guests
  Welcome text for guests (left empty, the site slogan is used)
  Layout for each category (new categories appear here by themselves)
  The usual SMF options (logo image URL, slogan, news, recent posts on
  the board index) still work.

MEMBER OPTIONS (Profile > Look and Layout, or Admin > Member Options)
  At the top of the page, under Lamina: variant, perspective, topic list
  density and post layout. The "More options" link above the boards goes
  straight there. Admins can set the
  default for everyone in Member Options.

MOD COMPATIBILITY
  - index.template.php keeps SMF's stock comments in template_init(),
    template_html_above(), template_body_above(), template_body_below()
    and theme_linktree(), so mods that search for them still install.
  - BoardIndex.template.php and MessageIndex.template.php are SMF's own,
    with a few additions; their markup and IDs are unchanged.
  - Lamina has no Display.template.php: topics use SMF's default
    template, restyled, so mods that edit or hook into posts keep
    working.
  - Every menu, button strip and quick button comes from $context, so
    items added by mods appear in the capsule, the More menu and the
    command centre by themselves.

TRANSLATING
  All of Lamina's text is in languages/ThemeStrings.english.php and
  languages/Settings.english.php. Copy them to *.yourlanguage.php.

FILES
  index.template.php        the three layers, command centre data, footer
  BoardIndex.template.php   category layouts, guest welcome, perspectives, Pulse
  MessageIndex.template.php the board masthead, avatars in topic lists,
                            the empty state
  Settings.template.php     SMF's settings plus the Lamina options
  css/lamina.css            the theme
  css/lamina_responsive.css tablets and phones
  css/index_{variant}.css   the five variants
  scripts/lamina.js         command centre, one-row menu, perspective and
                            variant switches, topic bar, navigator,
                            reading aids

LICENCE
  Lamina: ISC (LICENSE.txt). Templates based on the SMF 2.1 default
  theme: BSD (SMF-LICENSE.txt). DM Sans: SIL OFL 1.1 (fonts/OFL.txt).

  Lamina by BoredSkull - https://boredskull.net
