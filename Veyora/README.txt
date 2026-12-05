VEYORA 1.0.0
A twilight theme for Simple Machines Forum 2.1
by BoredSkull - https://boredskull.net

Veyora is the hour just after sunset: a deep indigo night, translucent
"veil" panels, one line of gold light along the horizon, and an elegant
serif for headings.

FEATURES
  - Board index as glass cards instead of table rows, each with a status
    light (new posts / quiet / link), topic and post counts, and the
    latest post with the poster's avatar or initials.
  - Categories numbered like book chapters (i., ii., iii.), still
    collapsible for members.
  - Child boards shown as chips on their parent's card.
  - A side column with The Tide (recent posts as a gold timeline),
    Who's about (members online as chips) and the forum stats.
  - A welcome banner on the board index with a greeting by time of day
    and the quick search. Its two lines can be changed or the banner
    turned off in Admin > Themes and Layout > Theme Settings.
  - A translucent top bar that stays in view, with the menu as a pill
    strip and round message, alert and profile buttons.
  - Topics: posts as veils, round glowing avatars, quotes in the serif
    in italics, gold code.
  - Three accents (Admin > Themes and Layout > Theme Settings > Variants,
    or let members choose): Ora (gold, default), Afterglow (rose) and
    Tidewater (blue).
  - Phone layout: SMF's own menu popup, single-column cards, side column
    below the boards.

INSTALLING
  Admin > Themes and Layout > Manage and Install > Install a new theme,
  then upload Veyora.zip. Set it as the forum default or let members
  pick it.

CUSTOMISING
  Every colour, size and radius is a CSS variable at the top of
  css/veyora.css (section 2, Tokens). The accents are in
  css/index_ora.css, index_afterglow.css and index_tidewater.css.
  All text is in languages/ThemeStrings.english.php.

NOTES
  - Veyora is a dark theme only; it tells browsers so (color-scheme: dark).
  - No inline CSS is added by the theme. SMF's default templates are used
    for every page Veyora does not replace (index, board index and theme
    settings), restyled by veyora.css.
  - The fonts are bundled in fonts/, subset to Latin and Latin Extended-A.
    They are .woff (not .woff2).
  - Motion follows the visitor's reduce-motion setting.

LICENCE
  ISC - see LICENSE.txt. Based on SMF's default theme templates (BSD, see
  SMF-LICENSE.txt). Fonts: SIL Open Font License 1.1 (fonts/OFL-*.txt).

AUTHOR
  BoredSkull - https://boredskull.net
