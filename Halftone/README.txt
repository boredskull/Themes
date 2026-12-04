HALFTONE for SMF 2.1  -  version 1.0.1
======================================

A bold, neo-brutalist SMF 2.1 theme built almost entirely in CSS: thick ink
outlines, hard offset shadows, halftone dot patterns and chunky type.

  - a coloured halftone masthead with your forum name in big "misprint" type,
    the member chips and the search bar
  - chunky tab navigation and a scrolling news ticker tape
  - category headings as tilted stickers; boards as a bold list with
    stamp-style icons that light up when there are new posts
  - six palettes (theme variants), each a pair of colours: Lemon, Bubblegum,
    Mint, Sky, Tangerine, Lilac - each with a light ("paper") and a dark
    ("ink") mode
  - dark mode follows the visitor's device; the half-moon button switches it
    and the choice is remembered in their browser
  - board icons, avatars, the mode icon and all decoration are CSS; every
    other icon comes from the default theme

INSTALL
  Admin > Themes and Layout > Install a new theme > upload Halftone.zip
  (theme_info.xml sits at the zip root, so SMF installs it as "Halftone").

PALETTES
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked there to let members
    choose their own
  Each palette is css/index_{palette}.css and sets two colours (--h-accent and
  --h-accent-2), so a new palette is a tiny file plus one entry in
  $settings['theme_variants'] in index.template.php. Use bright colours: text
  on them is always dark.

THEME SETTINGS
  Default colour mode       Follow the visitor's device / Light / Dark
  Still news ticker         keep the news line still instead of scrolling
                            (it is always still for visitors who prefer
                            reduced motion, and pauses on hover)
  Extra "Home" button URL   adds a Home tab to your main site and renames the
                            forum's own Home tab to "Forum"
  The usual SMF options (logo image URL, slogan, random news line) still work.

FILES
  index.template.php           layout (masthead, tab bar, ticker, footer)
  Settings.template.php        default settings + Halftone options
  css/halftone.css             the theme, loaded right after the default index.css
  css/index_*.css              the six palettes
  css/halftone_responsive.css  tablet and phone layouts
  scripts/halftone.js          the light/dark switch (about 30 lines)
  scripts/                     also the output folder for SMF's minified JavaScript
  languages/ThemeStrings.english.php  theme strings (copy to translate)
  languages/Settings.english.php      description + palette names
  Every other template, CSS file, script and image falls back to the default
  theme automatically.

BROWSER SUPPORT
  Uses light-dark(), color-mix() and :focus-visible - supported by every
  current browser (Chrome/Edge 123+, Firefox 120+, Safari 17.5+).

NOTES
  The post editor's writing area keeps SMF's own (light) look in dark mode.

CHANGELOG
  1.0.1  Uses system font stacks only; removed references to fonts the
         theme did not load (Space Grotesk, Archivo Black, Space Mono,
         JetBrains Mono).
  1.0.0  First release.

LICENSE
  ISC (see LICENSE.txt).
