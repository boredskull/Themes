SKYGLOW for SMF 2.1  -  version 1.0.0
=====================================

A modern SMF 2.1 theme built almost entirely in CSS that leaves the classic
SMF look behind:

  - a floating frosted-glass bar holding the forum name, the menu, a pill
    search, icon chips for messages / alerts / profile and the mode button
  - a slowly drifting aurora of soft colour behind the whole page
  - a bento-grid welcome area on the board index: a big welcome tile with
    gradient type and quick buttons, the news tile and three stat tiles
  - boards laid out as bento cards; the first board of each category is a
    wide featured card when there is room (container queries)
  - big category headings instead of colour bars, chevron breadcrumbs
  - posts as cards with the poster as a header row (avatar, name, group chip)
  - six palettes (theme variants): Borealis, Dusk, Ember, Lagoon, Orchid
    and Mono - each with a light and a dark mode
  - dark mode follows the visitor's device; the moon/sun button switches it
    and the choice is remembered in their browser
  - the logo mark, board icons, avatar badges and mode icon are CSS; every
    other icon comes from the default theme

INSTALL
  Admin > Themes and Layout > Install a new theme > upload Skyglow.zip
  (theme_info.xml sits at the zip root, so SMF installs it as "Skyglow").

PALETTES
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked there to let members
    choose their own
  Each palette is css/index_{palette}.css and sets the three aurora colours
  (--au-a, --au-b, --au-c) and two deeper tones for buttons and links
  (--au-accent, --au-accent-2). A new palette is a tiny file plus one entry
  in $settings['theme_variants'] in index.template.php.

THEME SETTINGS
  Default colour mode       Follow the visitor's device / Light / Dark
  Boards as a list          rows in one card instead of the bento grid
  Hide the welcome area     no hero on the board index
  Keep the aurora still     stop the background drifting (it is always
                            still for visitors who prefer reduced motion)
  Extra "Home" button URL   adds a Home tab to your main site and renames the
                            forum's own Home tab to "Forum"
  The usual SMF options (logo image URL, slogan, random news line) still work.
  With the welcome area hidden (or on other pages), the news line shows as a
  slim pill under the bar.

FILES
  index.template.php           layout (glass bar, welcome area, footer)
  Settings.template.php        default settings + Skyglow options
  css/skyglow.css               the theme, loaded right after the default index.css
  css/index_*.css              the six palettes
  css/skyglow_responsive.css    tablet and phone layouts
  scripts/skyglow.js            the light/dark switch
  scripts/                     also the output folder for SMF's minified JavaScript
  languages/ThemeStrings.english.php  theme strings (copy to translate)
  languages/Settings.english.php      description + palette names
  Every other template, CSS file, script and image falls back to the default
  theme automatically.

BROWSER SUPPORT
  Uses light-dark(), color-mix(), container queries and backdrop-filter -
  supported by every current browser (Chrome/Edge 123+, Firefox 120+,
  Safari 17.5+).

NOTES
  The post editor's writing area keeps SMF's own (light) look in dark mode.

CHANGELOG
  1.0.0  First release.

LICENSE
  ISC (see LICENSE.txt).
