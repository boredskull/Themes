Terrane 1.0.0 - a living, layered map theme for SMF 2.1
by BoredSkull - https://boredskull.net

Terrane draws your forum as a map that responds to activity:

  - The board index is a map. Categories are regions on stacked, tilted
    layers that rise and settle flat as you scroll. Boards are settlements,
    sized by how much has been posted in them and lit by how recently:
    live boards ripple, warm ones glow, quiet ones fade like old ink, and
    boards with unread posts carry a beacon. A legend explains the marks,
    and every region and board gets a grid reference (A, A1, A2...).
  - The message index is a route sheet. Each topic is a route whose line
    grows with its replies and draws itself in as you scroll. Pinned
    topics are landmarks, locked topics are broken lines and polls are
    survey points.
  - Topics are trails. The opening post is the trailhead and every reply
    is a numbered waypoint on a trail line that fills in as you read.
    Quotes from posts on the same page are tethered back to them, and a
    trail map down the side of wide screens shows every waypoint.
  - A map cartouche header with a compass that turns to face your
    pointer, a scale bar and a sheet reference for the page you are on.
  - Day, night and auto (device) modes, remembered per browser.
  - Three accents: Ochre, Glacier and Moss (theme variants).
  - A reading progress line, page-to-page transitions, and the newest CSS
    (scroll-driven animations, view transitions, color-mix) with clean
    fallbacks in older browsers. Everything respects reduced motion.

Activity sizing uses only the counts and times SMF already loads, so it
adds no database queries.

INSTALLING
  Admin > Configuration > Themes and Layout > Install a new theme, and
  upload Terrane.zip. Choose an accent under the theme's settings.

FILES
  index.template.php        page frame, cartouche, footer, shared helpers
  BoardIndex.template.php   the map
  MessageIndex.template.php the route sheet
  Display.template.php      the trail
  css/terrane.css           all of the styling
  css/terrane_responsive.css tablet and phone rules
  css/index_*.css           the three accents
  scripts/terrane_mode.js   applies day/night before the page paints
  scripts/terrane.js        mode switch, compass, trail map, tethers
  languages/ThemeStrings.english.php  all of Terrane's text
  fonts/                    Fraunces, Public Sans, Space Mono (SIL OFL 1.1)

LICENCE
  Terrane: ISC (LICENSE.txt). Template files based on the SMF 2.1 default
  theme: SMF BSD licence (SMF-LICENSE.txt). Fonts: SIL OFL 1.1.
