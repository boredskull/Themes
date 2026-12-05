8bit 1.1.0 — a pixel-art observatory for SMF 2.1
By BoredSkull (https://boredskull.net)

[b]Features[/b]
[list]
[li]A pixel-art observatory header, now with twinkling stars and a comet that crosses the sky now and then.[/li]
[li]Boards as cartridges: coloured tabs per category, pixel board icons, counters, sub-boards as chips, and a blinking LED on boards with new posts. Cartridges lift when you point at them and press in when clicked.[/li]
[li]The board register: topics with health bars that compare each topic's replies with the busiest topic on the page. Pinned topics are tinted, locked topics are striped.[/li]
[li]Transmissions: posts with the author panel on the right and a pixel speech-bubble tail, an OP badge, and an XP bar along the top that fills in blocks as you read.[/li]
[li]Code blocks are a little terminal with a blinking cursor; quotes, menus, popups, forms, tables, notices and page links all match the pixel style.[/li]
[li]Day, night and auto, switched from the top bar and remembered in each browser.[/li]
[li]Three palettes: Observatory (the original), Handheld (four greens) and Arcade (pink, cyan and yellow). Members choose in Profile > Look and Layout; admins set the default in the theme settings.[/li]
[/list]

[b]Install[/b]
Admin > Configuration > Themes and Layout > Install a new theme, then upload the zip.

[b]Notes[/b]
[list]
[li]All of 8bit's text is in languages/ThemeStrings.english.php.[/li]
[li]Motion (stars, comet, LED, cursor, cartridge lift) is switched off for people whose system asks for reduced motion.[/li]
[/list]

[b]Changelog[/b]
1.1.0
[list]
[li]Fixed: all four templates are now based on SMF 2.1.8. BoardIndex and Display were from 2.1.0 and 2.1.2, which dropped the 2.1.8 fix that hides the likes link from guests and cookie-less visitors, and showed guest counts even when guest logging is off.[/li]
[li]Fixed: SMF's images are now included and theme_info.xml declares the images folder. 1.0.1 shipped only a thumbnail and pointed images at the default theme from inside the template.[/li]
[li]Fixed: category descriptions overlapped their titles.[/li]
[li]Fixed: the footer credit's "8bit" was almost invisible, and its text was partly written in the template. It is now one language string.[/li]
[li]Fixed: board stats disappeared between 721px and 855px wide.[/li]
[li]Fixed: redirect boards showed plain "Redirects: n" instead of a counter.[/li]
[li]Fixed: pinned-topic styling relied on finding the sticky icon; it now uses the topic's own class. A menu rule that targeted a class SMF 2.1 does not use was removed.[/li]
[li]Fixed: the topic header's "Started by" line and SMF's grey bold text were low contrast.[/li]
[li]Fixed: the stylesheet now loads from template_init and is minified, and every folder has an index.php guard.[/li]
[li]Changed: Silkscreen is now a WOFF file (12 KB instead of 32 KB).[/li]
[li]New: night and auto modes, the Handheld and Arcade palettes, twinkling stars and comet, cartridge LEDs and press effect, sub-board chips, health bars, OP badge, speech-bubble tail, XP bar, the code terminal, and pixel styling for menus, popups, forms, tables, notices, page links and the editor.[/li]
[/list]

[b]Licence[/b]
8bit: ISC (LICENSE.txt). Templates based on the SMF 2.1 default theme: BSD (LICENSE-SMF.txt). Silkscreen: SIL OFL 1.1 (fonts/OFL.txt). Open Sans: Apache 2.0 (fonts/OpenSans-license.txt).
