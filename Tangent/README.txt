[center][img]https://boredskull.net/template/header.png[/img]

[size=18pt][b]Tangent 1.0.1[/b][/size]
[i]Different direction. Same community.[/i][/center]

Tangent challenges the traditional forum layout by introducing an interface inspired by modern applications and productivity tools.

Featuring a floating navigation dock, keyboard-driven command palette, horizontally scrolling board categories and timeline-style discussions, Tangent demonstrates that SMF doesn't have to look or feel like a conventional forum.

Built primarily using modern CSS, Tangent offers a fresh way to explore and interact with your community.

[size=14pt][b]🎨 Design & Features[/b][/size]
[hr]
[list]
[li][b]Floating navigation dock:[/b] replaces the traditional menu bar with a distinctive dock at the bottom of the screen[/li]
[li][b]Command palette:[/b] quickly navigate to boards, menu items, page links and forum search[/li]
[li][b]Keyboard shortcuts:[/b] open the command palette using Ctrl+K, Cmd+K or the forward slash key[/li]
[li][b]Remembered boards:[/b] stores previously discovered board links in the visitor's browser for quick navigation[/li]
[li][b]Horizontal category lanes:[/b] browse categories as side-by-side collections of board cards[/li]
[li][b]Alternative stacked layout:[/b] optionally display categories vertically with boards arranged in a card grid[/li]
[li][b]Forum statistics tiles:[/b] displays key community statistics at the top of the board index[/li]
[li][b]Timeline discussions:[/b] topics are presented as a single-column conversation timeline[/li]
[li][b]Compact author panels:[/b] keeps member information neatly positioned above each post[/li]
[li][b]Five accent colours:[/b] Iris, Ocean, Jade, Coral and Mono[/li]
[li][b]Light and dark modes:[/b] available across all five accent colours, providing 10 colour combinations[/li]
[li][b]Persistent preferences:[/b] remembers the visitor's preferred appearance in their browser[/li]
[li][b]Responsive design:[/b] adapts to desktop, tablet and mobile screen sizes[/li]
[li][b]Accessibility considerations:[/b] includes keyboard focus indicators, a Skip to Content link and reduced-motion support[/li]
[/list]

[size=14pt][b]📸 Screenshot[/b][/size]
[hr]
See the images folder in this package, or the gallery in the [url=https://boredskull.net/forum/index.php/topic,122.0.html]release topic[/url].

[size=14pt][b]🆕 New in 1.0.1[/b][/size]
[hr]
[list]
[li]Board cards show the date of the latest post again, instead of a long number[/li]
[li]SMF's blue heading bars are gone from every inner page, and its orange and blue accents now follow your chosen accent colour[/li]
[li]The log in box opens above the top bar and the dock[/li]
[li]Phones: the profile, message and alert drop-downs no longer run off the screen, so Log out can be reached[/li]
[li]Phones: the permissions table and the calendar event form fit the screen[/li]
[li]Sub-boards inside a board are shown as cards, like the board index[/li]
[li]Titles, polls and buttons line up with the timeline in topics, and with the topic list in boards[/li]
[li]Dark mode: the calendar and the remaining light panels and lines now follow the dark palette[/li]
[li]Right-to-left: the timeline sits beside the posts[/li]
[li]Theme Settings shows the preview of the accent colour you pick[/li]
[li]Smaller preview images[/li]
[/list]

[size=14pt][b]📥 Installation[/b][/size]
[hr]
[list]
[li]Download the Tangent theme package[/li]
[li]Navigate to [b]Admin > Configuration > Themes and Layout[/b][/li]
[li]Upload Tangent.zip using the [b]Install a New Theme[/b] option[/li]
[li]Select Tangent and configure your preferred layout and accent colour[/li]
[/list]

[b]Upgrading:[/b] copy the files from Tangent.zip over your forum's Themes/Tangent folder, then empty the forum cache in [b]Admin > Maintenance > Forum Maintenance[/b]. Your settings are kept.

[b]Compatibility:[/b] SMF 2.1.x
[b]Based on:[/b] SMF 2.1 default theme
[b]Responsive design:[/b] Yes
[b]Colour variants:[/b] Five accent colours with light and dark modes
[b]External font dependencies:[/b] None
[b]Requirements:[/b] A modern web browser supporting current CSS features (Chrome or Edge 123+, Firefox 121+, Safari 17.5+)

[size=14pt][b]⚙️ Customisation[/b][/size]
[hr]
Tangent includes five selectable accent colours:
[list]
[li][b]Iris:[/b] vibrant violet[/li]
[li][b]Ocean:[/b] refreshing blue[/li]
[li][b]Jade:[/b] natural green[/li]
[li][b]Coral:[/b] warm and expressive[/li]
[li][b]Mono:[/b] understated monochrome[/li]
[/list]

Additional theme settings include:
[list]
[li][b]Default colour mode:[/b] follow the visitor's device, Light or Dark[/li]
[li][b]Stack categories:[/b] replace horizontal category lanes with vertically stacked card grids[/li]
[li][b]Hide statistics tiles:[/b] remove the statistics display from the board index[/li]
[li][b]Forum branding:[/b] supports existing forum logos, slogans and news settings[/li]
[/list]

[size=14pt][b]⌨️ Command Palette[/b][/size]
[hr]
The command palette provides an alternative way to navigate your community without searching through menus.
[list]
[li][b]Ctrl+K:[/b] open on Windows and Linux[/li]
[li][b]Cmd+K:[/b] open on macOS[/li]
[li][b]/:[/b] quickly open the palette[/li]
[li]Navigate directly to boards, main menu items and member controls[/li]
[li]Find links available on the current page[/li]
[li]Switch between light and dark modes[/li]
[li]Search the forum[/li]
[/list]

[size=14pt][b]🧩 Mod Compatibility[/b][/size]
[hr]
Tangent retains SMF's standard functionality while introducing significant changes to navigation and board presentation. SMF's own comments are kept in index.template.php, for mods that use them as install points.

Mods introducing custom navigation elements, board layouts or interface styling may require additional adjustments. Individual mod compatibility is not guaranteed.

[size=14pt][b]💡 Good to Know[/b][/size]
[hr]
[list]
[li]The command palette remembers boards discovered when visiting the board index[/li]
[li]If JavaScript is disabled, the search button links to SMF's standard search page[/li]
[li]The post editor's writing area retains SMF's standard light appearance when using dark mode[/li]
[li]Decorative animations respect the visitor's reduced-motion preferences[/li]
[li]Additional accent colours can be created using CSS variables: copy a css/index_{accent}.css file and add its name to $settings['theme_variants'] in index.template.php[/li]
[li]No SMF core files need to be modified[/li]
[/list]

[size=14pt][b]📝 Changelog[/b][/size]
[hr]
[b]1.0.1[/b]
See New in 1.0.1 above.

[b]1.0.0[/b]
First release.

[size=14pt][b]💻 Source Code[/b][/size]
[hr]
The source code is freely available. Contributions, suggestions and improvements are always welcome.
[list]
[li][url=https://github.com/boredskull/Themes/tree/main/Tangent]GitHub[/url][/li]
[li][url=https://codeberg.org/BoredSkullOnline]Codeberg[/url][/li]
[/list]

[hr]
[center][b]Free and open source. No premium edition.[/b]
No advertisements. No hidden costs.

Released under the [url=https://opensource.org/license/isc-license-txt]ISC Licence[/url]. Copyright (c) 2026 BoredSkull. See LICENSE.txt.
Original SMF templates retain their respective BSD licence, copyright Simple Machines and individual contributors. See SMF-LICENSE.txt.
Original theme design by BoredSkull. Icons come from the forum's own default theme.

[b][url=https://boredskull.net/]BoredSkull.net[/url][/b]

[b]Bugs and Support Requests should not be posted in this topic 💀[/b][/center]
