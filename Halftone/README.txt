[center][img]https://boredskull.net/template/header.png[/img]

[size=18pt][b]Halftone 1.0.3[/b][/size]
[i]Big colours. Bold outlines. No apologies.[/i][/center]

Halftone brings a bold, neo-brutalist design to Simple Machines Forum, taking inspiration from vintage print, comic books and contemporary graphic design.

With thick ink outlines, hard shadows, halftone dot patterns and vibrant colour palettes, Halftone is designed for communities that want to stand out. Built almost entirely using CSS, it delivers a distinctive visual experience without relying on unnecessary graphics or external fonts.

[size=14pt][b]🎨 Design & Features[/b][/size]
[hr]
[list]
[li][b]Neo-brutalist design:[/b] thick outlines, hard offset shadows and bold typography[/li]
[li][b]Halftone patterns:[/b] vintage print-inspired dot patterns created using CSS[/li]
[li][b]Six colour palettes:[/b] Lemon, Bubblegum, Mint, Sky, Tangerine and Lilac[/li]
[li][b]Light and dark modes:[/b] every palette includes a light Paper mode and a dark Ink mode, providing 12 colour combinations[/li]
[li][b]Automatic appearance:[/b] follows the visitor's device appearance settings[/li]
[li][b]Persistent preferences:[/b] remembers the visitor's selected light or dark mode in their browser[/li]
[li][b]Distinctive masthead:[/b] oversized forum title with a misprint effect, member controls and search[/li]
[li][b]Chunky navigation:[/b] bold, tab-style navigation that stays on one row[/li]
[li][b]News ticker:[/b] scrolling announcements inspired by traditional ticker tape[/li]
[li][b]Sticker-style categories:[/b] tilted category headings and stamp-inspired board icons[/li]
[li][b]Responsive design:[/b] adapts to desktop, tablet and mobile screen sizes[/li]
[li][b]Accessibility considerations:[/b] respects reduced-motion preferences and provides visible keyboard focus indicators[/li]
[/list]

[size=14pt][b]📸 Screenshot[/b][/size]
[hr]
See images/thumbnail.png in this package, or the gallery in the [url=https://boredskull.net/forum/index.php/topic,115.0.html]release topic[/url].

[size=14pt][b]🆕 New in 1.0.3[/b][/size]
[hr]
[list]
[li]Headings are now heavy on phones and tablets too, not only on devices that have Arial Black[/li]
[li]The member buttons and search stay on the right when a long forum name fills the masthead[/li]
[li]The calendar event form and the permissions table fit on phones[/li]
[li]Tablets: tab names are no longer cut short[/li]
[li]Dark mode: readable form section titles and calendar labels, and visible menu icons on the profile and admin pages[/li]
[li]The extra Home tab has been rewritten[/li]
[li]Smaller preview images and unused CSS removed[/li]
[/list]

[size=14pt][b]📥 Installation[/b][/size]
[hr]
[list]
[li]Download the Halftone theme package[/li]
[li]Navigate to [b]Admin > Configuration > Themes and Layout[/b][/li]
[li]Upload Halftone.zip using the [b]Install a New Theme[/b] option[/li]
[li]Select Halftone and configure your preferred colour palette[/li]
[/list]

[b]Upgrading:[/b] copy the files from Halftone.zip over your forum's Themes/Halftone folder, then empty the forum cache in [b]Admin > Maintenance > Forum Maintenance[/b]. Your settings are kept. If you are coming from 1.0.0 or 1.0.1 and the palette previews are missing, open Halftone in Theme Settings and press Save once.

[b]Compatibility:[/b] SMF 2.1.x
[b]Based on:[/b] SMF 2.1 default theme
[b]Responsive design:[/b] Yes
[b]Colour variants:[/b] Six palettes with light and dark modes
[b]External font dependencies:[/b] None
[b]Requirements:[/b] A modern web browser supporting current CSS features (Chrome or Edge 123+, Firefox 121+, Safari 17.5+)

[size=14pt][b]⚙️ Customisation[/b][/size]
[hr]
Halftone includes six selectable colour palettes:
[list]
[li][b]Lemon:[/b] bright and energetic[/li]
[li][b]Bubblegum:[/b] playful and expressive[/li]
[li][b]Mint:[/b] fresh and vibrant[/li]
[li][b]Sky:[/b] cool and colourful[/li]
[li][b]Tangerine:[/b] warm and punchy[/li]
[li][b]Lilac:[/b] soft yet distinctive[/li]
[/list]

Pick the forum's default palette in Theme Settings. Leave "Disable user variant selection" unticked there if members should be able to choose their own.

Additional theme settings include:
[list]
[li][b]Default colour mode:[/b] follow the visitor's device, Light or Dark[/li]
[li][b]Still news ticker:[/b] disable scrolling announcements[/li]
[li][b]Extra Home button:[/b] add a navigation link to your main website; the forum's own Home tab is then called Forum[/li]
[li][b]Forum branding:[/b] supports SMF's existing logo and slogan settings[/li]
[/list]

New colour palettes can also be created using CSS variables. Copy one of the css/index_{palette}.css files, change --h-accent and --h-accent-2, and add the name to $settings['theme_variants'] in index.template.php and to languages/Settings.english.php. Use bright colours, because the text on them is always dark.

[size=14pt][b]🧩 Mod Compatibility[/b][/size]
[hr]
Halftone uses SMF's default templates and assets where possible. SMF's own comments are kept in index.template.php, for mods that use them as install points. Mods introducing their own templates or styling may require additional adjustments. Individual mod compatibility is not guaranteed.

[size=14pt][b]💡 Good to Know[/b][/size]
[hr]
[list]
[li]Most visual elements are created entirely using CSS[/li]
[li]The news ticker pauses when hovered over and remains still for visitors who prefer reduced motion[/li]
[li]The post editor's writing area retains SMF's standard light appearance when using dark mode[/li]
[li]Older browsers may not support all of Halftone's modern CSS features[/li]
[li]No SMF core files need to be modified[/li]
[/list]

[size=14pt][b]📝 Changelog[/b][/size]
[hr]
[b]1.0.3[/b]
See New in 1.0.3 above.

[b]1.0.2[/b]
[list]
[li]Phones: Log in and Sign up are no longer blank, the menu's heading and close button show, and the admin search no longer scrolls the page sideways[/li]
[li]The login pop-up no longer opens behind the masthead[/li]
[li]Saving Theme Settings no longer breaks the palette previews[/li]
[li]Dark mode readability, and readable highlighted PHP code in light mode[/li]
[li]Small calendars show every day, and table rows lose their stray boxes and shadows[/li]
[li]Long news scrolls at a steady speed, and the tab bar stays on one row[/li]
[li]Members without an avatar get their initial in the masthead[/li]
[li]Right-to-left fixes[/li]
[li]SMF's comments and copyright notice restored in index.template.php[/li]
[/list]

[b]1.0.1[/b]
[list]
[li]Typography uses system font stacks only, with references to fonts the theme did not load removed[/li]
[/list]

[b]1.0.0[/b]
[list]
[li]First release[/li]
[/list]

[size=14pt][b]💻 Source Code[/b][/size]
[hr]
The source code is freely available. Contributions, suggestions and improvements are always welcome.
[list]
[li][url=https://github.com/boredskull/Themes/tree/main/Halftone]GitHub[/url][/li]
[li][url=https://codeberg.org/BoredSkullOnline]Codeberg[/url][/li]
[/list]

[hr]
[center][b]Free and open source. No premium edition.[/b]
No advertisements. No hidden costs.

Released under the [url=https://opensource.org/license/isc-license-txt]ISC Licence[/url]. Copyright (c) 2026 BoredSkull. See LICENSE.txt.
index.template.php and Settings.template.php are based on the SMF 2.1 default theme, (c) Simple Machines, BSD licence.
All artwork and preview images are by BoredSkull. Icons come from the forum's own default theme.

[b][url=https://boredskull.net/]BoredSkull.net[/url][/b]

[b]Bugs and Support Requests should not be posted in this topic 💀[/b][/center]
