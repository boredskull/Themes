BLOC for SMF 2.1  -  version 1.0.0
==================================

A BoredSkull theme inspired by the work of Bloc, the classic SMF theme
designer and creator of TinyPortal. An original design built almost entirely
in CSS that tips its hat to his trademarks:

  - glossy gel "pods" with a highlight across the top and soft shadows
  - a graphite gel menu strip with the search pill built in
  - a TinyPortal-style sidebar of blocks: account, news, forum stats and a
    block of your own
  - a boxed linktree that lights up on hover, and an optional topbar
  - gel board icons with a lamp that glows when there are new posts
  - six colours (theme variants) named after his classic themes: Neptune
    (blue), Helios (gold), Juno (rose), Apollo (green), Themis (violet) and
    Mercury (silver) - each with a light and a dark mode
  - dark mode follows the visitor's device; the slider switches it and the
    choice is remembered in their browser
  - the logo, board icons and avatars are CSS; every other icon comes from
    the default theme

Bloc is not made by, or affiliated with, Bloc. No graphics or code from his
themes are used.

INSTALL
  Admin > Themes and Layout > Install a new theme > upload Bloc.zip
  (theme_info.xml sits at the zip root, so SMF installs it as "Bloc").

COLOURS
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked there to let members
    choose their own
  Each colour is css/index_{colour}.css and sets --bl-accent (plus the text
  colour that sits on it). The gloss, soft tints and link colours are worked
  out from it, so a new colour is a tiny file plus one entry in
  $settings['theme_variants'] in index.template.php.

THEME SETTINGS
  Default colour mode       Follow the visitor's device / Light / Dark
  Show the sidebar          on the forum pages (board index, boards, topics),
                            on every page, or never
  Sidebar on the left       move the sidebar to the left
  Your own sidebar block    a title and HTML for an extra block
  Topbar                    HTML for a slim bar above the header
  Extra "Home" button URL   adds a Home tab to your main site and renames the
                            forum's own Home tab to "Forum"
  The usual SMF options (logo image URL, slogan, random news line) still work.
  With the sidebar off, the news line gets its own strip under the menu.

FILES
  index.template.php        layout (topbar, header pod, menu, sidebar, footer)
  Settings.template.php     default settings + Bloc options
  css/bloc.css              the theme, loaded right after the default index.css
  css/index_*.css           the six colours
  css/bloc_responsive.css   tablet and phone layouts
  scripts/bloc.js           the light/dark switch
  scripts/                  also the output folder for SMF's minified JavaScript
  languages/ThemeStrings.english.php  theme strings (copy to translate)
  languages/Settings.english.php      description + colour names
  Every other template, CSS file, script and image falls back to the default
  theme automatically.

BROWSER SUPPORT
  Uses light-dark(), color-mix() and :focus-visible - supported by every
  current browser (Chrome/Edge 123+, Firefox 120+, Safari 17.5+).

NOTES
  The post editor's writing area keeps SMF's own (light) look in dark mode.

CHANGELOG
  1.0.0  First release.

LICENSE
  ISC (see LICENSE.txt).
