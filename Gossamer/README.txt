GOSSAMER for SMF 2.1  -  version 1.0.0
======================================

A light, airy theme of fine threads and small birds, with a BoredSkull
on the wing.

THE PAGE
  - the main menu is a slack thread, with a bird sitting on it where
    you are. It never wraps: what does not fit goes under More,
    including menus that mods add
  - a rail of shortcuts strung beside the page: unread posts, replies,
    profile, messages, alerts, log out. Profile, messages and alerts
    open SMF's own popups. On phones the rail is a bar along the bottom
  - quick search, for the whole forum or the board or topic you are in
  - up to six links of your own at the top, and a swallow, a
    wing or an icon of your own beside the forum name
  - a hero with your picture, title, text and button. With no picture it
    shows the winged skull
  - ten social links and a four-column footer menu
  - the skull on a thread: it comes down the page as you read. Press it
    to go back to the top. Admins and members can put it away

BOARDS AND TOPICS
  - a bird for every board: perched when you have read everything, on
    the wing when there is something new
  - boards as Cards or Strands (one board to a line), each with its last
    poster's avatar
  - last posts, numbers and sub-boards fold away from the rail, and each
    visitor's choice is remembered
  - a thread runs from post to post through a topic
  - the member list as cards, with sort links and who is online
  - an info centre with stat tiles

THE LOOM (the palette on the rail)
  - four silks: Dew, Heather, Rowan and Skylark
  - Day, Night or Match my device, for every silk
  - Airy or Snug spacing
  - Cards or Strands
  Members' choices are saved to their profile, where they can also be
  changed in Profile > Look and Layout. Guests' choices are kept in their
  browser, and their silk lasts for the visit.

THEME SETTINGS (Admin > Themes and Layout > Theme Settings, Gossamer)
  Forum title icon and colour, board details, the skull, the hero, top
  links, social links and the footer menu, then SMF's own settings.

INSTALL
  Admin > Configuration > Themes and Layout > Install a new theme, then
  upload Gossamer.zip (theme_info.xml sits at the zip root).

MOD COMPATIBILITY
  - index.template.php keeps SMF's stock comments in template_init(),
    template_html_above(), template_body_above(), template_body_below()
    and theme_linktree(), so mods that search for them still install.
  - Gossamer includes the index, BoardIndex, Memberlist and Settings
    templates, based on SMF 2.1.9's. Everything else uses SMF's default
    templates, restyled.
  - Icons, fonts and scripts are all included. Nothing is loaded from
    another site.

TRANSLATING
  All of Gossamer's text is in languages/ThemeStrings.english.php and
  languages/Settings.english.php. Copy them to *.yourlanguage.php.

ARTWORK
  Artwork © 2026 BoredSkull: the swallow, the perched bird, the wing,
  the winged skull, the skull, the corner, the thread and the
  thumbnails.

LICENCE
  Gossamer: ISC (LICENSE.txt). Templates and base styles from the SMF 2.1
  default theme: BSD (SMF-LICENSE.txt). Bellota and Mulish: SIL OFL 1.1.
  Font Awesome Free: CC BY 4.0, SIL OFL 1.1 and MIT.

  Gossamer by BoredSkull - https://boredskull.net
