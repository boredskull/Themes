[center][img]https://boredskull.net/template/header.png[/img]

[size=18pt][b]Prism 1.1.1[/b][/size]
[i]A familiar forum. An entirely new perspective.[/i][/center]

Prism is a theme that gives Simple Machines Forum the feel of an app, with a sidebar, a compact top bar and boards on cards. It is built almost entirely in CSS and comes in six accent colours, each with a light and a dark mode.

[size=14pt][b]🎨 Design & Features[/b][/size]
[hr]
[list]
[li][b]App-style layout:[/b] a navigation rail at the side of the page[/li]
[li][b]Compact top bar:[/b] search, private messages, alerts and member controls[/li]
[li][b]Member card:[/b] in the sidebar[/li]
[li][b]Board cards:[/b] two columns on wide screens, or a single-column list[/li]
[li][b]Six accent colours:[/b] Indigo, Teal, Rose, Amber, Violet and Emerald[/li]
[li][b]Light and dark modes:[/b] for every accent, which makes 12 combinations[/li]
[li][b]Automatic appearance:[/b] follows the visitor's device[/li]
[li][b]Sun and moon button:[/b] switches the mode, and the choice is remembered in the browser[/li]
[li][b]Drawn in CSS:[/b] the logo, board icons, avatar badges and controls[/li]
[li][b]One-row menu:[/b] on tablets, items that do not fit move into a More menu[/li]
[li][b]Shared files downloaded once:[/b] kept apart from the files only some pages need[/li]
[li][b]Responsive design:[/b] for desktops, tablets and phones[/li]
[/list]

[size=14pt][b]📸 Screenshot[/b][/size]
[hr]
See thumbnail.png in the images folder, or the [url=https://boredskull.net/forum/index.php/topic,90.0.html]release topic[/url] for full-size pictures.

[size=14pt][b]🐛 Fixed in 1.1.1[/b][/size]
[hr]
[b]Dark mode[/b]
[list]
[li]The calendar is dark. Its headings, week numbers and today's date were white, and hard to read[/li]
[li]Profile details, topic summaries and form headings can be read. They were dark grey on a dark page[/li]
[li]The bars in the statistics and members list match the theme. They were white, and orange in the members list[/li]
[li]Tables, the help page, disabled boxes, the admin centre and the theme list no longer have white lines or boxes[/li]
[/list]

[b]Tablets and phones[/b]
[list]
[li]Tablets: the main menu stays on one row, with a More menu for the rest[/li]
[li]Tablets: boards show their post and topic counts[/li]
[li]Phones: admin pages fit the screen. Some were wider than it[/li]
[li]Phones: the links in the footer no longer run together[/li]
[/list]

[b]Everywhere[/b]
[list]
[li]Pop-ups, such as log in, help and the admin menu on phones, open over the sidebar and top bar[/li]
[li]The notifications menu in topics and boards opens under its button. It covered part of it[/li]
[li]The More menu on posts has each icon beside its label, and the buttons on posts have space between them[/li]
[li]Small text is easier to read, in both modes[/li]
[li]Drop-down lists in the admin area are no longer squashed[/li]
[li]In the admin area, the quick search sits to the right of the heading[/li]
[li]Saving Theme Settings keeps Prism's own image address. It was replaced with the default theme's, which changed the picture in the theme list[/li]
[li]SMF's own comments are back in the main template, for mods that use them as install points[/li]
[li]SMF's licence is included for the templates based on its default theme[/li]
[/list]

[size=14pt][b]🆕 New Since 1.0.0[/b][/size]
[hr]
[list]
[li]Shared CSS and JavaScript are downloaded once, not once for each type of page[/li]
[li]The glow on boards with new posts plays three times. It used to play for ever[/li]
[li]The top bar and pop-ups no longer blur what is behind them, which is less work for the graphics card[/li]
[li]Smaller preview pictures in the theme list[/li]
[/list]

[size=14pt][b]📥 Installation[/b][/size]
[hr]
[list]
[li]Download the Prism theme package[/li]
[li]Make sure the file is named [b]Prism.zip[/b][/li]
[li]Navigate to [b]Admin > Configuration > Themes and Layout[/b][/li]
[li]Upload the theme package using the [b]Install a New Theme[/b] option[/li]
[li]Select Prism and choose your accent colour and mode[/li]
[/list]

[b]Upgrading:[/b] copy the files from Prism.zip over your existing Prism folder in Themes, by FTP or your host's file manager. Then empty the forum cache in [b]Admin > Maintenance > Forum Maintenance[/b]. Your settings are kept.

Please do not upgrade by uploading the zip in Themes and Layout. SMF shows the new version number but can leave the old files in place.

If you have saved Theme Settings before, open [b]Theme Settings[/b] for Prism and check that the images URL ends in /Themes/Prism/images.

[b]Compatibility:[/b] SMF 2.1.x
[b]Based on:[/b] SMF 2.1 default theme
[b]Responsive design:[/b] Yes
[b]Appearances:[/b] Light, Dark or Automatic
[b]Accent colours:[/b] Indigo, Teal, Rose, Amber, Violet and Emerald
[b]Browsers:[/b] Chrome and Edge 123, Firefox 120, Safari 17.5, or newer

[size=14pt][b]⚙️ Customisation[/b][/size]
[hr]
In [b]Admin > Configuration > Themes and Layout > Theme Settings[/b]:
[list]
[li][b]Accent colour:[/b] choose the default for your forum, and whether members can pick their own[/li]
[li][b]Default colour mode:[/b] the visitor's device, Light or Dark[/li]
[li][b]Board layout:[/b] cards or a single-column list[/li]
[li][b]Extra Home button:[/b] links to your main site. The forum's own Home button is then called Forum[/li]
[li][b]SMF's own options:[/b] your logo, slogan and news[/li]
[/list]

To add an accent colour, copy one of the css/index_ files, change its colour, and add its name to the theme_variants line in index.template.php.

[size=14pt][b]⚡ Performance & Efficiency[/b][/size]
[hr]
SMF joins the CSS and JavaScript of each page into one file, so visitors download much of the same code again for each type of page. Prism sends the files that every page shares as their own bundles, which browsers download once and keep.

Turn on [b]Minimize CSS and JavaScript files[/b] in SMF's settings to get this benefit.

[size=14pt][b]🧩 Mod Compatibility[/b][/size]
[hr]
Prism uses SMF's own board, topic and message templates, so most mods that edit those find what they expect. Mods with their own templates, menus or styling may need adjusting.

Individual mod compatibility is not guaranteed.

[size=14pt][b]💡 Good to Know[/b][/size]
[hr]
[list]
[li]Keep SMF's default theme in place. Prism uses its icons and templates[/li]
[li]The post editor stays light in dark mode[/li]
[li]Older browsers may not support every feature[/li]
[li]No fonts or files are loaded from other sites[/li]
[li]Other languages can be added by copying the English files in the languages folder[/li]
[li]No SMF core files need to be modified[/li]
[/list]

[size=14pt][b]💻 Source Code[/b][/size]
[hr]
The source code is freely available. Contributions, suggestions and improvements are always welcome.
[list]
[li][url=https://github.com/boredskull/Themes/tree/main/Prism]GitHub[/url][/li]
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
