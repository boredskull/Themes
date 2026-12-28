[center][img]https://boredskull.net/template/header.png[/img]

[size=18pt][b]Bloc 1.0.1[/b][/size]
[i]Celebrating the past. Designed for the present.[/i][/center]

Bloc is a tribute to one of SMF's most recognisable theme designers, Bloc, the original creator of TinyPortal.

Taking inspiration from his contributions to the SMF community, this theme brings together glossy panels, colourful accents, classic navigation and a built-in sidebar, all reimagined using modern CSS.

Bloc is an original BoredSkull creation that celebrates an important part of SMF's design history while embracing modern web standards.

[size=14pt][b]🎨 Design & Features[/b][/size]
[hr]
[list]
[li][b]Classic gel styling:[/b] glossy panels, gradients, highlights and soft shadows[/li]
[li][b]Graphite navigation:[/b] a dark, gel-style menu with integrated search that stays on one row[/li]
[li][b]Built-in sidebar:[/b] inspired by TinyPortal's traditional block-based layouts[/li]
[li][b]Sidebar blocks:[/b] account information, forum news, statistics and custom content[/li]
[li][b]Six colour palettes:[/b] named in tribute to Bloc's classic SMF themes[/li]
[li][b]Light and dark modes:[/b] available across all six palettes, providing 12 colour combinations[/li]
[li][b]Automatic appearance:[/b] follows the visitor's device appearance settings[/li]
[li][b]Persistent preferences:[/b] remembers the visitor's selected colour mode in their browser[/li]
[li][b]Gel-style board icons:[/b] illuminated indicators highlight boards containing unread posts[/li]
[li][b]Custom topbar:[/b] an optional area above the forum header[/li]
[li][b]Boxed breadcrumb navigation:[/b] individual navigation elements with highlighted hover effects[/li]
[li][b]Responsive design:[/b] adapts to desktop, tablet and mobile screen sizes[/li]
[/list]

[size=14pt][b]📸 Screenshot[/b][/size]
[hr]
See images/thumbnail.png in this package, or the gallery in the [url=https://boredskull.net/forum/index.php/topic,117.0.html]release topic[/url].

[size=14pt][b]🆕 New in 1.0.1[/b][/size]
[hr]
[list]
[li]Buttons, chips and page numbers keep their gel look in every supported browser, not only the newest ones[/li]
[li]Table headings line up with their columns again in the member list, Who's Online and the admin area[/li]
[li]The login pop-up and the phone menu no longer open behind the header and menu[/li]
[li]Saving Theme Settings no longer breaks the palette previews[/li]
[li]Dark mode: readable titles, profile labels, calendar, theme picker and form headings, and clearer icons[/li]
[li]Phones: the permissions table, calendar event form, reply page and member drop-downs fit the screen[/li]
[li]The main menu stays on one row[/li]
[li]Members without an avatar get their initial in the header and sidebar[/li]
[li]Highlighted PHP code is readable, and the dark mode switch works in right-to-left languages[/li]
[li]The extra Home tab has been rewritten[/li]
[li]SMF's comments and copyright notice restored in index.template.php[/li]
[li]Much smaller download: preview images reduced and a duplicate removed[/li]
[/list]

[size=14pt][b]📥 Installation[/b][/size]
[hr]
[list]
[li]Download the Bloc theme package[/li]
[li]Navigate to [b]Admin > Configuration > Themes and Layout[/b][/li]
[li]Upload Bloc.zip using the [b]Install a New Theme[/b] option[/li]
[li]Select Bloc and configure your preferred colour palette and layout[/li]
[/list]

[b]Upgrading:[/b] copy the files from Bloc.zip over your forum's Themes/Bloc folder, then empty the forum cache in [b]Admin > Maintenance > Forum Maintenance[/b]. Your settings are kept. If the palette previews are missing, open Bloc in Theme Settings and press Save once.

[b]Compatibility:[/b] SMF 2.1.x
[b]Based on:[/b] SMF 2.1 default theme
[b]Responsive design:[/b] Yes
[b]Colour variants:[/b] Six palettes with light and dark modes
[b]Requirements:[/b] A modern web browser supporting current CSS features (Chrome or Edge 123+, Firefox 121+, Safari 17.5+)

[size=14pt][b]⚙️ Customisation[/b][/size]
[hr]
Bloc includes six colour palettes, each named in recognition of Bloc's classic themes:
[list]
[li][b]Neptune:[/b] Blue[/li]
[li][b]Helios:[/b] Gold[/li]
[li][b]Juno:[/b] Rose[/li]
[li][b]Apollo:[/b] Green[/li]
[li][b]Themis:[/b] Violet[/li]
[li][b]Mercury:[/b] Silver[/li]
[/list]

Pick the forum's default palette in Theme Settings. Leave "Disable user variant selection" unticked there if members should be able to choose their own.

Additional theme settings include:
[list]
[li][b]Default colour mode:[/b] follow the visitor's device, Light or Dark[/li]
[li][b]Sidebar visibility:[/b] display on forum pages, every page or disable it entirely[/li]
[li][b]Sidebar positioning:[/b] choose between the left and right sides of the forum[/li]
[li][b]Custom sidebar block:[/b] add your own block title and HTML content[/li]
[li][b]Custom topbar:[/b] add HTML content above the main header[/li]
[li][b]Extra Home button:[/b] add a navigation link to your main website; the forum's own Home tab is then called Forum[/li]
[li][b]Forum branding:[/b] supports SMF's existing logo and slogan settings[/li]
[/list]

New colour palettes can also be created using CSS variables. Copy one of the css/index_{palette}.css files, change --bl-accent and the two text colour lines, and add the name to $settings['theme_variants'] in index.template.php and to languages/Settings.english.php. The gloss, soft tints and link colours are worked out from it.

[size=14pt][b]🧩 Mod Compatibility[/b][/size]
[hr]
Bloc uses SMF's default templates and assets where possible. SMF's own comments are kept in index.template.php, for mods that use them as install points. Mods introducing their own templates or styling may require additional adjustments.

The built-in sidebar is part of the theme itself and does not require TinyPortal or any additional modifications.

[size=14pt][b]💡 Good to Know[/b][/size]
[hr]
[list]
[li]Most decorative elements are created using CSS rather than additional image assets[/li]
[li]When the sidebar is disabled, forum news is displayed in a separate strip beneath the main navigation[/li]
[li]The post editor's writing area retains SMF's standard light appearance when using dark mode[/li]
[li]Older browsers may not support all of the theme's modern CSS features[/li]
[li]No SMF core files need to be modified[/li]
[/list]

[size=14pt][b]❤️ Acknowledgements[/b][/size]
[hr]
This theme is dedicated to Bloc in recognition of his contributions to Simple Machines Forum, his many memorable themes and the creation of TinyPortal.

Bloc is independently developed by BoredSkull and is not affiliated with or endorsed by the original theme designer. No original graphics or code from his themes have been used.

[size=14pt][b]📝 Changelog[/b][/size]
[hr]
[b]1.0.1[/b]
See New in 1.0.1 above.

[b]1.0.0[/b]
[list]
[li]First release[/li]
[/list]

[size=14pt][b]💻 Source Code[/b][/size]
[hr]
The source code is freely available. Contributions, suggestions and improvements are always welcome.
[list]
[li][url=https://github.com/boredskull/Themes/tree/main/Bloc]GitHub[/url][/li]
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
