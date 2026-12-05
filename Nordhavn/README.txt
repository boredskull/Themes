Nordhavn 1.0.0
A Nordic folk theme for Simple Machines Forum 2.1
by BoredSkull - https://boredskull.net

Nordhavn is Nordic folk: knitted pattern bands, bold condensed
headings, chunky stitched tiles and posts as speech panels, on snow white
or polar night, with one berry, fjord or heather accent.

FEATURES
  - A knitted band of diamonds under the header, and smaller knitted
    strips beside every category and topic group heading. All pattern
    work is CSS (no images), drawn in the accent colour.
  - Board index as chunky tiles with a stitched inner edge: a big topic
    count, the board name, description, child boards as chips and how
    long ago it was last active ("12m", "3d"). Boards with new posts get
    an accent border and a knitted cap.
  - A welcome banner on the board index: the forum name set large.
  - Info centre as a "Latest" panel and a stitched status panel for
    stats, who is online and the calendar.
  - Message index grouped by time: Pinned, Today, Yesterday, This week
    and Earlier, worked out in each member's own time zone. Each topic
    is a tile with a big reply count; unread topics are stitched in the
    accent. The grouping only shows in SMF's usual order (latest first);
    any other sort shows a plain list.
  - Topics: each post is a speech panel with an accent stripe and a tail
    pointing at the poster, who sits on the left with a ringed avatar,
    name and group badge. Quotes are stitched patches. On phones the
    poster moves above the panel and the tail points up.
  - Every SMF page is restyled to match, including profiles, personal
    messages, admin, calendar, search and the editor.
  - Light and dark from one set of colours. New visitors follow their
    device, or the mode you set in Admin > Themes and Layout > Theme
    Settings. Each visitor can switch with the button in the header;
    the choice is kept in their browser.
  - Three accents: Lingonberry (red, default), Fjord (blue) and
    Heather (purple).

INSTALLING
  Admin > Themes and Layout > Manage and Install > Install a new theme,
  then upload Nordhavn.zip. Set it as the forum default or let members
  pick it.

CUSTOMISING
  Every colour and width is a CSS variable at the top of
  css/Nordhavn.css (section 2, Tokens). Each colour is written as
  light-dark(light value, dark value). The page width is --nv-col
  (1080px) and the wide width is --nv-wide (1180px). The knitted
  pattern size is --nv-knit (section 6). The accents are in
  css/index_lingonberry.css, index_fjord.css and index_heather.css.
  All text is in languages/ThemeStrings.english.php.

FILES
  index.template.php             header, strip, link tree, footer
  BoardIndex.template.php        contents page, Latest list, status line
  MessageIndex.template.php      time-grouped topic list
  Settings.template.php          SMF's settings plus the colour mode
  css/Nordhavn.css               the whole look, after SMF's index.css
  css/Nordhavn_responsive.css    tablet and phone rules
  css/index_*.css                the three accents
  scripts/Nordhavn.js            the light/dark switch (no text inside)
  Topics, posting, profiles and every other page use SMF's default
  templates, restyled by Nordhavn.css, so mods that hook into them keep
  working.

NOTES
  - No inline CSS is added by the theme.
  - The fonts (Barlow Condensed for headings, Instrument Sans for text)
    are bundled in fonts/, subset to Latin and Latin Extended-A, as .woff.
  - Needs a current browser for light-dark() and color-mix():
    Chrome/Edge 123+, Firefox 120+, Safari 17.5+.
  - On topic pages, a member's blurb, IP line and profile icons are
    hidden to keep the name line calm; they are still in the profile.

LICENCE
  ISC - see LICENSE.txt. Based on SMF's default theme templates (BSD, see
  SMF-LICENSE.txt). Fonts: SIL Open Font License 1.1 (fonts/OFL-*.txt).

AUTHOR
  BoredSkull - https://boredskull.net
