Cirrus 1.0.1 — airy and light
An SMF 2.1 theme by BoredSkull (https://boredskull.net)

[b]What it is[/b]
Cirrus is a light, open theme built on the SMF 2.1.8 default templates, with the main menu reimagined as a wheel.

[list]
[li]The halo: the main menu opens as a radial wheel from the orb in the capsule, from the halo tile on the board index, or with the M key anywhere. Point at an item (it follows the angle of the pointer), use the arrow keys, or press 1 to 9 to jump. The centre shows the chosen section's own links, so sub-menus are one step away. Esc or a click on the open sky closes it. On touch screens, the first tap on a section with links shows them, the second opens it. Without JavaScript, SMF's menu shows as a plain row of links.[/li]
[li]The capsule: a frosted bar that slims as you scroll, holding the orb, the forum name, a search pill that widens as you type, messages, alerts, your avatar and a light/dark/auto switch.[/li]
[li]The sky: a pale gradient with four soft clouds of colour drifting behind every page (still for visitors who prefer reduced motion, or switch it off in the theme settings).[/li]
[li]The welcome: a bento of tiles on the board index — greeting and quick buttons, the halo, the news and three figures for posts, topics and members.[/li]
[li]Open shelves: each category is a light serif heading with a large number beside a grid of soft cards. The first board of a busy shelf is featured across two columns. A status orb glows for new posts and is a hollow ring once read. Sub-boards are chips; the last post shows the poster's avatar or initial.[/li]
[li]The topic ledger: topics sit on one open sheet with hairlines, the starter's avatar, and a reply meter that compares each topic with the busiest one on the page.[/li]
[li]Posts: open sheets with room to breathe, the poster's name in the serif, an OP badge, and a reading line along the top of the page. Narrow posts fold the poster into a header row (container queries).[/li]
[li]Glide: on browsers with cross-document view transitions, the board or topic you open morphs into the next page's heading.[/li]
[li]Four skies — Daybreak, Blossom, Meadow and Lilac — each in light and dark. Members pick one from the swatches in the footer or from Profile > Look and Layout; admins set the default in the theme settings.[/li]
[/list]

[b]Theme settings[/b]
Default colour mode (light, follow the device, or dark), hide the welcome, keep the sky still, and an extra "Home" item for your main site. The usual SMF options (logo image, slogan, news) still work.

[b]Install[/b]
Admin > Configuration > Themes and Layout > Install a new theme, then upload Cirrus.zip.

[b]Notes[/b]
[list]
[li]All of Cirrus's text is in languages/ThemeStrings.english.php. Copy it to ThemeStrings.yourlanguage.php to translate.[/li]
[li]Only index, BoardIndex, MessageIndex and Display templates are included; everything else comes from the default theme, so mods that edit or extend the default theme keep working.[/li]
[li]Cirrus turns on SMF's avatars on the board index and message index (one extra join per query, from SMF itself).[/li]
[li]Fonts (Fraunces and Manrope) are bundled in the package; nothing loads from outside your forum.[/li]
[/list]

[b]Licence[/b]
Cirrus: ISC (LICENSE.txt). Templates based on the SMF 2.1 default theme: BSD (SMF-LICENSE.txt). Fraunces and Manrope: SIL OFL 1.1 (fonts/OFL-Fraunces.txt, fonts/OFL-Manrope.txt).

[b]Changelog[/b]
[b]1.0.1[/b]
[list]
[li]Fixed the Log in chip stretching across the capsule and squeezing "Log in" and "Sign up" onto two lines. SMF's 540px login form width was reaching the key icon.[/li]
[li]On narrow screens Log in and Sign up are icon chips (the welcome tile keeps the full buttons). Screen readers still read the labels.[/li]
[li]Fixed the halo tile (and the orb, mode switch and wheel close button) turning white after a tap or click. SMF paints focused buttons white. Keyboard focus now shows a clear outline instead.[/li]
[li]Fixed board last posts showing a raw number (e.g. 1795867789) instead of the date on the board index and child boards.[/li]
[li]Sign up keeps its accent colour in the capsule.[/li]
[/list]
