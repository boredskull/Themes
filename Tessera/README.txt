Tessera 1.0.0 — your forum, arranged by you
An SMF 2.1 theme by BoredSkull (https://boredskull.net)

[b]What it is[/b]
Tessera turns the board index into a home screen that each member arranges for themselves, makes topics read like a conversation, and works out the whole palette from any colour a member picks.

[list]
[li]Arrange: press Arrange on the board index and every category becomes a widget. Drag it by its handle (or use the arrow buttons and arrow keys), make it small, medium or large, and press Done. Members' layouts are saved to their profile, so they are drawn by the server and follow them to every device; guests' layouts are kept in their browser. Reset layout puts the forum's own order back. Categories added later appear after a member's own order.[/li]
[li]Pinned boards: the star on any board pins it to a row of app-like tiles at the top of the board index (up to twelve), with a dot for new posts.[/li]
[li]Three sizes: small widgets are a compact list of names, medium shows boards as cards, large gives each board a cover of its artwork. Boards lay themselves out by the width of their widget (container queries), so any mix of sizes packs neatly.[/li]
[li]Generated artwork: every board gets its own pattern, and members without an avatar get a generated face with their initial. Both are worked out from the id, so they never change, and drawn entirely in CSS from the member's own colour, so every tile follows their choice and stays in harmony. Nothing to upload.[/li]
[li]Any colour: the round button in the top bar opens Your colours. One slider (36 steps around the wheel), plus Graphite for a near-neutral look and Auto, Light or Dark. The palette is built in OKLCH, so every hue gives the same contrast. Members' choices are saved to their profile (also in Profile > Look and Layout); guests' in their browser.[/li]
[li]Topics as conversations: Today, Yesterday and date dividers; your own posts on the right in your colour; back-to-back posts from one member grouped under one face, with the time on hover and one signature per run; faces stay in view beside long posts. The poster's details (group, post count, custom fields, IP and the rest) open as a card from their face. A Reply button follows you down long topics.[/li]
[li]The topic inbox: each topic shows the starter's face, the title, the latest reply as a line of the conversation, the time and a reply bubble that lights up for new posts.[/li]
[li]The menu stays on one row: anything that does not fit folds into More. On narrow screens it moves under the bar and scrolls sideways.[/li]
[/list]

[b]Theme settings[/b]
Default colour, default light or dark mode, default size of board index sections, only members can arrange, show every post on the left, and an extra "Home" item for your main site. The usual SMF options (logo image, slogan, news) still work.

[b]Install[/b]
Admin > Configuration > Themes and Layout > Install a new theme, then upload Tessera.zip.

[b]Notes[/b]
[list]
[li]All of Tessera's text is in languages/ThemeStrings.english.php. Copy it to ThemeStrings.yourlanguage.php to translate.[/li]
[li]Only index, BoardIndex, MessageIndex, Display and Settings templates are included; everything else comes from the default theme, so mods that edit or extend the default theme keep working.[/li]
[li]Layouts, pins, colour and mode are ordinary SMF theme options (ts_layout, ts_pins, ts_hue, ts_mode), saved with SMF's own jsoption action. No database changes.[/li]
[li]Without JavaScript the board index shows in the member's saved order and sizes; arranging needs JavaScript.[/li]
[li]Skull Composer's docked reply is supported; the Reply button steps aside when it is in use.[/li]
[li]Fonts (Poppins and Source Sans 3) are bundled in the package; nothing loads from outside your forum.[/li]
[/list]

[b]Licence[/b]
Tessera: ISC (LICENSE.txt). Templates based on the SMF 2.1 default theme: BSD (SMF-LICENSE.txt). Poppins and Source Sans 3: SIL OFL 1.1 (fonts/OFL-Poppins.txt, fonts/OFL-SourceSans3.txt).
