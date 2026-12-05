RAYTRACE for SMF 2.1  -  version 1.0.0
=====================================

A BoredSkull theme styled as a technical drawing: a drafting sheet in
light mode, a CAD viewport in dark. Built on Lattice's engine, so the
Display panel, topic peek and page transitions all carry over.

  - the drawing: a measured grid across the page, crop marks on every
    panel, a lettered ruler (A-L) under the bar, and a live X/Y cursor
    readout in the bar (hidden on touch screens)
  - the ray: a crosshair that follows the cursor over tiles, posts and
    topic rows, with a faint glow. Off when motion is reduced
  - board index: each category is a numbered sheet (01 /, 02 /). Boards
    carry numbered callout balloons, and a dimension line for their
    topic count, scaled against the busiest board in the category.
    Each sheet ends with an engineering title block: sheet number,
    boards, topics, posts and the last revision time stamp
  - info center: framed figure cells in monospace, latest post and newest
    member, recent posts and who is online
  - message index as a parts list: column headings, three-digit item
    numbers, a revision triangle on unread topics, hatched rows for
    pinned topics, counts in monospace
  - topics: a title block under the topic name (drawing number, replies,
    views, drawn by). Each post is a detail frame with a title strip
    (detail number, author, ISO time stamp, revision stamp if edited).
    Quotes are section views with a hatched band; code has a line ruler
  - from Lattice: the Display panel (colour mode, density, tiles or list,
    motion, fonts, topic peek), page transitions, reading progress
  - three accents (theme variants): Cyan, Signal orange and Phosphor
    green - each with a light and a dark mode
  - its own fonts: Inter Tight and JetBrains Mono, included in fonts/
    (members can switch to system fonts in the Display panel)

INSTALL
  Admin > Themes and Layout > Install a new theme > upload Raytrace.zip
  (theme_info.xml sits at the zip root, so SMF installs it as "Raytrace").

ACCENT COLOURS
  - pick the forum default in Admin > Themes and Layout > Theme Settings
  - leave "Disable user variant selection" unticked there to let members
    choose their own
  Each accent is css/index_{accent}.css and sets two colours (--rt-accent
  and --rt-on-accent); every tint is worked out from them. A new accent
  is that file plus an entry in $settings['theme_variants'] and
  $settings['rt_theme_colours'] in index.template.php.

DEFAULTS FOR EVERYONE
  Admin > Themes and Layout > Member Options (with Raytrace selected) sets
  the default colour mode, density, board index, motion, fonts and peek
  for members who have not chosen, and for guests.

THEME SETTINGS
  Hide the welcome banner on the board index
  Hide the Display button from guests
  The usual SMF options (logo image URL, slogan, news line) still work.

FILES
  index.template.php        command bar, ruler, X/Y readout, Display panel, banner, footer, peek sheet
  BoardIndex.template.php   sheets, dimension lines, title blocks, the info center
  MessageIndex.template.php the parts list
  Display.template.php      topic title block and detail frames
  Settings.template.php     SMF's settings + the Raytrace options
  css/raytrace.css           the theme, loaded right after index.css
  css/index_*.css           the three accent colours
  css/raytrace_responsive.css  tablet and phone layouts
  scripts/raytrace.js        Display panel, topic peek, page transitions, the ray
                            (holds no text - every word is in the language files)
  scripts/                  also the output folder for SMF's minified JS
  fonts/                    Inter Tight and JetBrains Mono (SIL Open Font License 1.1)
  languages/ThemeStrings.english.php  theme strings (copy to translate)
  languages/Settings.english.php      description + accent names
  Every other template, CSS file, script and image falls back to the
  default theme automatically.

BROWSER SUPPORT
  Works in every current browser. Some extras only appear where the
  browser supports them, and nothing breaks where it does not:
    page transitions          Chrome/Edge 126+, Safari 18.2+
    scroll effects, progress  Chrome/Edge 115+, Safari 26+
    Display panel anchoring   Chrome/Edge 125+, Safari 26+ (else top right)
  Motion always follows the visitor's reduce-motion setting.

NOTES
  - No inline CSS is added by the theme. The only style attributes left
    are three SMF core lines kept as they are (category and button-strip
    collapse), which SMF's own scripts rely on.
  - Topic peek reads the topic page with the visitor's own permissions
    and strips scripts and inline handlers before showing the post.
  - The fonts are subsets (Latin and Latin Extended-A) to keep them small.

LICENCE
  ISC - see LICENSE.txt. Based on SMF's default theme templates (BSD, see
  SMF-LICENSE.txt). Fonts: SIL Open Font License 1.1 (fonts/OFL-*.txt).

AUTHOR
  BoredSkull - https://boredskull.net
