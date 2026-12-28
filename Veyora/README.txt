[center][img]https://boredskull.net/template/header.png[/img]

[size=18pt][b]Veyora 1.0.1[/b][/size]
[i]When the sun sets, conversations come to life.[/i][/center]

Veyora captures the quiet beauty of the moments just after sunset. Deep indigo backgrounds, translucent glass panels, delicate glowing accents and elegant typography combine to create an atmospheric forum experience.

Designed exclusively as a dark theme, Veyora offers a sophisticated alternative to conventional forum layouts, bringing together modern interface design and the timeless elegance of twilight.

[size=14pt][b]🎨 Design & Features[/b][/size]
[hr]
[list]
[li][b]Twilight-inspired design:[/b] deep indigo backgrounds, subtle gradients and luminous accents[/li]
[li][b]Glass veil panels:[/b] translucent cards create a layered, atmospheric appearance[/li]
[li][b]Card-based board directory:[/b] replaces conventional board rows with individual glass cards[/li]
[li][b]Board status lights:[/b] distinctive indicators identify unread boards, quieter boards and redirects[/li]
[li][b]Integrated board information:[/b] topic counts, post counts and latest-post details with member avatars or initials[/li]
[li][b]Chapter-style categories:[/b] Roman numerals give forum categories the appearance of book chapters[/li]
[li][b]Child-board chips:[/b] compact links to child boards displayed within their parent board cards[/li]
[li][b]The Tide:[/b] recent forum activity presented as an elegant timeline[/li]
[li][b]Who's About:[/b] online members displayed as individual chips alongside forum statistics[/li]
[li][b]Personalised welcome banner:[/b] displays a greeting based on the time of day, alongside integrated quick search[/li]
[li][b]Translucent navigation:[/b] a persistent glass-style topbar with pill-shaped navigation and circular member controls[/li]
[li][b]Refined discussion layouts:[/b] translucent posts, glowing circular avatars, elegant quotations and accent-coloured code blocks[/li]
[li][b]Three accent palettes:[/b] Ora, Afterglow and Tidewater[/li]
[li][b]Responsive design:[/b] single-column board cards and repositioned sidebar content on smaller screens[/li]
[li][b]Reduced-motion support:[/b] respects visitors' system motion preferences[/li]
[/list]

[size=14pt][b]📸 Screenshot[/b][/size]
[hr]
See the images folder in this package, or the gallery in the [url=https://boredskull.net/forum/index.php/topic,124.0.html]release topic[/url].

[size=14pt][b]🐛 Fixed Since 1.0.0[/b][/size]
[hr]
[b]Version 1.0.1[/b]
[list]
[li]The alerts menu in boards and topics no longer stays open over the page, covering the Reply and New Topic buttons[/li]
[li]Board cards show the date of the latest post instead of a long number[/li]
[li]The calendar follows the twilight palette and can be read[/li]
[li]New labels, profile details and the figures on progress bars are readable[/li]
[li]Missing icons, including the message icon in the post editor, are back[/li]
[li]Icons keep their own colours instead of looking muddy[/li]
[li]Message, alert and profile menus open inside the screen on phones[/li]
[li]The main menu always stays on one row, however many items mods add, and no longer hangs open on small tablets[/li]
[li]Phones: wide admin tables fit the screen, and the footer links are spaced apart[/li]
[li]Bright white lines left over from SMF's default theme are gone[/li]
[li]Sub-boards inside a board use status lights, like the board index[/li]
[li]Better support for right-to-left languages[/li]
[li]Smaller download: lighter fonts and thumbnail[/li]
[/list]

[size=14pt][b]📥 Installation[/b][/size]
[hr]
[list]
[li]Download the Veyora theme package[/li]
[li]Navigate to [b]Admin > Configuration > Themes and Layout[/b][/li]
[li]Upload Veyora.zip using the [b]Install a New Theme[/b] option[/li]
[li]Select Veyora and choose your preferred accent[/li]
[/list]

[b]Upgrading:[/b] copy the files from Veyora.zip over your forum's Themes/Veyora folder, then empty the forum cache in [b]Admin > Maintenance > Forum Maintenance[/b]. Your settings are kept.

[b]Compatibility:[/b] SMF 2.1.x
[b]Based on:[/b] SMF 2.1 default theme
[b]Colour variants:[/b] Ora, Afterglow and Tidewater
[b]Included fonts:[/b] Manrope and Cormorant Garamond
[b]Requirements:[/b] A modern web browser supporting CSS colour mixing

[size=14pt][b]⚙️ Customisation[/b][/size]
[hr]
Veyora includes three accent palettes:
[list]
[li][b]Ora:[/b] warm gold, the last light on the horizon (default)[/li]
[li][b]Afterglow:[/b] dusky rose, the sky just after the sun has gone[/li]
[li][b]Tidewater:[/b] cool blue, moonlight on water[/li]
[/list]

Members can select their preferred accent in [b]Profile > Look and Layout[/b], under Current Theme. Administrators can set the default accent, change the two lines of the welcome banner or hide the banner in the [b]Theme Settings[/b].

Every colour, size and radius is a CSS variable at the top of css/veyora.css. The accents are in css/index_ora.css, css/index_afterglow.css and css/index_tidewater.css.

[size=14pt][b]🧩 Mod Compatibility[/b][/size]
[hr]
Veyora uses its own index and board index templates. SMF's own comments are kept in index.template.php where the code is the same, for mods that use them as install points.

Mods that edit the board index, or introduce their own templates, navigation or interface styling, may require additional adjustments. Individual mod compatibility is not guaranteed.

[size=14pt][b]💡 Good to Know[/b][/size]
[hr]
[list]
[li]Veyora is a dark theme only, and has no light mode[/li]
[li]The greeting in the welcome banner follows the time of day in each member's own time zone[/li]
[li]Included fonts are hosted locally and cover Latin and Latin Extended-A[/li]
[li]All theme wording is stored in languages/ThemeStrings.english.php[/li]
[li]No SMF core files need to be modified[/li]
[/list]

[size=14pt][b]💻 Source Code[/b][/size]
[hr]
The source code is freely available. Contributions, suggestions and improvements are always welcome.
[list]
[li][url=https://github.com/boredskull/Themes/tree/main/Veyora]GitHub[/url][/li]
[li][url=https://codeberg.org/BoredSkullOnline]Codeberg[/url][/li]
[/list]

[hr]
[center][b]Free and open source. No premium edition.[/b]
No advertisements. No hidden costs.

Released under the [url=https://opensource.org/license/isc-license-txt]ISC Licence[/url]. Copyright (c) 2026 BoredSkull. See LICENSE.txt.
Original SMF templates retain their respective BSD licence, copyright Simple Machines and individual contributors. See SMF-LICENSE.txt.
Manrope and Cormorant Garamond are licensed under SIL OFL 1.1. See the fonts folder.
Original theme design by BoredSkull. Icons come from the forum's own default theme.

[b][url=https://boredskull.net/]BoredSkull.net[/url][/b]

[b]Bugs and Support Requests should not be posted in this topic 💀[/b][/center]
