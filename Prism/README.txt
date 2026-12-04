PRISM for SMF 2.1  -  version 1.0.1
===================================

A modern SMF 2.1 theme built almost entirely in CSS:

  - app-style layout: a side rail (logo, main menu, member card) and a slim,
    sticky top bar (search pill, message / alert / profile buttons)
  - boards shown as cards, two per row on wide screens (or a single-column
    list - see Theme Settings)
  - six accent colours (theme variants): Indigo, Teal, Rose, Amber, Violet,
    Emerald - each with a light and a dark mode
  - dark mode follows the visitor's device; a sun/moon button switches it and
    the choice is remembered in their browser
  - logo, board icons, avatar badges, the search and mode icons are all CSS;
    every other icon comes from the default theme

INSTALL
  Admin > Themes and Layout > Install a new theme > upload Prism.zip
  (theme_info.xml sits at the zip root, so SMF installs it as "Prism").

ACCENT COLOURS
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked there to let members
    choose their own
  Each accent is css/index_{accent}.css and sets one colour (--p-accent); the
  lighter and darker tints are worked out from it, so a new accent is a
  three-line file plus one entry in $settings['theme_variants'] in
  index.template.php.

THEME SETTINGS
  Default colour mode       Follow the visitor's device / Light / Dark
  Board list                show boards as a single-column list
  Extra "Home" button URL   adds a Home tab to your main site and renames the
                            forum's own Home tab to "Forum"
  The usual SMF options (logo image URL, slogan, random news line) still work.

FILES
  index.template.php        layout (side rail, top bar, footer)
  Settings.template.php     default settings + Prism options
  css/prism.css             the theme, loaded right after the default index.css
  css/index_*.css           the six accent colours
  css/prism_responsive.css  tablet and phone layouts
  scripts/prism.js          the light/dark switch (about 30 lines)
  scripts/                  also the output folder for SMF's minified JavaScript
  languages/ThemeStrings.english.php  theme strings (copy to translate)
  languages/Settings.english.php      description + accent names
  Every other template, CSS file, script and image falls back to the default
  theme automatically.

BROWSER SUPPORT
  Uses light-dark(), color-mix() and :focus-visible - supported by every
  current browser (Chrome/Edge 123+, Firefox 120+, Safari 17.5+).

NOTES
  The post editor's writing area keeps SMF's own (light) look in dark mode.

LICENSE
  ISC (see LICENSE.txt).
