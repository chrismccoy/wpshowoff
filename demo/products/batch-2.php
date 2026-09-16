<?php
/**
 * Demo products, batch 2 — themes.
 */

return [

[
	'slug' => 'foundling', 'title' => 'Foundling', 'cat' => 'themes',
	'tags' => [ 'tooling', 'theme-json', 'accessibility' ],
	'date' => '2026-08-05 10:00:00', 'modified' => '2026-08-05 10:00:00',
	'path' => 'wp-content/themes/foundling/',
	'lede' => 'A starter block theme with <em>nothing you have to delete first</em>.',
	'excerpt' => 'Starter block theme: correct theme.json, five templates, no demo content, and comments explaining every decision.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '12,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Most starter themes start you at negative one: you delete a demo homepage, three patterns you will never use, and a build system with fourteen dependencies before you write a line. Foundling ships five templates, a documented <code>theme.json</code>, and no content at all.',
		'Every setting in <code>theme.json</code> has a comment above it explaining what it does and what happens when it is absent. It is the file people copy without understanding, so this copy explains itself.',
		'No build step. No <code>package.json</code>. If you want Sass or Tailwind, add them — but a starter theme should not decide that for you before it knows what you are building.',
	],
	'install' => [
		'Install and activate the theme, or copy the folder and rename it.',
		'Change the theme header in <code>style.css</code> and the text domain to match.',
		'Start editing templates in the site editor, or in the files. Both work.',
	],
	'install_note' => 'Renaming is a find-and-replace on one string. The readme names it.',
	'faq' => [
		[ 'Is this a parent theme?', 'It can be, but it is meant to be copied. Forking a starter is more honest than inheriting from one.' ],
		[ 'Why so few templates?', 'Five is what WordPress needs to render every route. Everything past that is your design, not mine.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-08-05', "theme.json comments rewritten to explain the absence of settings as well as their presence.\nAdded a documented 404 template, which the previous release left to core." ],
		[ '1.2.0', '2026-03-01', "Dropped the bundled build step. It was three dependencies to compile forty lines of CSS." ],
		[ '1.0.0', '2025-09-12', "First release." ],
	],
],

[
	'slug' => 'bracken', 'title' => 'Bracken', 'cat' => 'themes',
	'tags' => [ 'media', 'performance', 'patterns' ],
	'date' => '2026-07-24 08:30:00', 'modified' => '2026-07-24 08:30:00',
	'path' => 'wp-content/themes/bracken/',
	'lede' => 'A field-notes theme for people writing outdoors, where the photographs are <em>evidence</em> rather than decoration.',
	'excerpt' => 'Field journal theme with date-led archives, map-optional location display, and full-width photography that keeps its captions.',
	'version' => '2.1.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Bracken is built for journals kept in the field: walks, surveys, birding lists, anything where the date and the place are part of the record rather than metadata. Archives lead with the date, and locations render as text with an optional map rather than the other way round.',
		'Captions are set to the same measure as body text and sit under the image rather than over it, because a caption printed over a photograph is unreadable on exactly the photographs that need one.',
		'Images are the heaviest thing here by an order of magnitude, so nothing else is: no webfont, 9KB of CSS, and no JavaScript outside the optional map.',
	],
	'install' => [
		'Install and activate the theme.',
		'Pick a style variation. There are three, keyed to season rather than to fashion.',
		'Insert the <strong>Field Entry</strong> pattern for a dated post with a location line.',
	],
	'install_note' => 'Location display works with any location plugin that exposes a taxonomy, and with none at all.',
	'faq' => [
		[ 'Does it need a map plugin?', 'No. Locations render as text. A map appears if you have a map block and choose to insert one.' ],
		[ 'How does it handle very tall images?', 'They are capped at 90vh so a portrait photograph does not push the caption off screen.' ],
	],
	'changelog' => [
		[ '2.1.2', '2026-07-24', "Fixed: captions inherited the gallery caption size instead of the body measure inside the Field Entry pattern." ],
		[ '2.1.0', '2026-02-27', "Third style variation, for winter. Colder greys, higher contrast." ],
		[ '2.0.0', '2025-10-08', "Converted to a block theme. Dropped the Customizer panel for location display entirely." ],
	],
],

[
	'slug' => 'cassette', 'title' => 'Cassette', 'cat' => 'themes',
	'tags' => [ 'media', 'accessibility', 'breaking' ],
	'date' => '2026-07-08 14:20:00', 'modified' => '2026-07-08 14:20:00',
	'path' => 'wp-content/themes/cassette/',
	'lede' => 'A podcast theme where the episode player is <em>native audio</em> and the transcript is a first-class page.',
	'excerpt' => 'Podcast theme with per-episode transcripts, chapter markers, and a player that is a styled audio element, not an iframe.',
	'version' => '3.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'The player in most podcast themes is an iframe from a hosting company. Cassette styles the native audio element, so it works offline, respects the operating system’s media controls, appears on the lock screen, and does not disappear when the host changes their embed code.',
		'Transcripts are content, not an attachment: a real section of the episode page, indexed by search, linkable at any paragraph, and readable by anyone who would rather read than listen. Chapter markers are anchors in the transcript, which is the only place they were ever useful.',
		'Episode archives carry duration, episode number and season as post meta, and the feed is generated from the same fields — so what a directory sees and what a reader sees cannot drift apart.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create an episode, attach or link the audio file, and fill in the episode fields.',
		'Paste the transcript into the <strong>Transcript</strong> block. Timestamps become anchors automatically.',
	],
	'install_note' => 'The feed is generated by the theme. Point your directories at <code>/feed/podcast/</code>.',
	'faq' => [
		[ 'Can I keep hosting audio elsewhere?', 'Yes. Paste the URL; the theme does not care where the file lives, only that it is reachable.' ],
		[ 'Does it support seasons?', 'Seasons are a taxonomy, so archives, feeds and navigation all understand them.' ],
		[ 'What about video episodes?', 'The same layout with a video element. Transcripts work identically.' ],
	],
	'changelog' => [
		[ '3.1.0', '2026-07-08', "Timestamps in the Transcript block become anchors, and the player seeks to them.\nMedia Session API metadata, so lock-screen controls show the episode rather than the site name." ],
		[ '3.0.0', '2026-01-22', "Replaced the iframe player with a styled native audio element. Existing embeds keep working but are no longer generated.\nMinimum WordPress is now 6.4." ],
		[ '2.4.0', '2025-07-19', "Transcripts became content instead of an uploaded file." ],
	],
],

[
	'slug' => 'dovecote', 'title' => 'Dovecote', 'cat' => 'themes',
	'tags' => [ 'patterns', 'seo', 'accessibility' ],
	'date' => '2026-06-26 09:10:00', 'modified' => '2026-06-26 09:10:00',
	'path' => 'wp-content/themes/dovecote/',
	'lede' => 'A small-business theme that puts the <em>opening hours and the phone number</em> where people look for them.',
	'excerpt' => 'Small business theme: hours, address and contact in the header, correct LocalBusiness markup, and no hero video.',
	'version' => '4.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '31,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'People arriving at a small business site want three things: are you open, where are you, and how do I reach you. Dovecote puts all three above the fold on every page, and the hours block knows what day it is — it says "Open until 5" rather than making the reader parse a table.',
		'LocalBusiness structured data is generated from the same hours and address you entered, so the markup and the page cannot disagree. There is no separate SEO panel to fill in twice.',
		'No hero video, no parallax, and no carousel of stock photography. The pattern library is fourteen sections that describe an actual business — services, staff, prices, directions — rather than fourteen ways to arrange a headline.',
	],
	'install' => [
		'Install and activate the theme.',
		'Fill in your address and hours under <strong>Appearance → Customize → Business</strong>.',
		'Build pages from the patterns. Start with Services and Directions.',
	],
	'install_note' => 'Hours accept exceptions — bank holidays, a week in August — and the header respects them.',
	'faq' => [
		[ 'Multiple locations?', 'Up to five, each with its own hours and its own page. More than that wants a plugin with a real location post type.' ],
		[ 'Does it include a booking form?', 'No. Booking is a plugin, and the theme styles the common ones. The readme names four it has been tested against.' ],
	],
	'changelog' => [
		[ '4.2.0', '2026-06-26', "Hours exceptions for holidays, respected by the header status line and by the structured data.\nDirections pattern now includes a text address as well as the map." ],
		[ '4.0.0', '2025-12-10', "Rebuilt as a block theme. The old Customizer sections for colours and fonts are gone; use style variations.\nRemoved the hero video pattern." ],
		[ '3.6.0', '2025-05-28', "Open-now status line, calculated in the visitor’s timezone rather than the server’s." ],
	],
],

[
	'slug' => 'ember-archive', 'title' => 'Ember', 'cat' => 'themes',
	'tags' => [ 'email', 'typography', 'seo' ],
	'date' => '2026-06-14 11:50:00', 'modified' => '2026-06-14 11:50:00',
	'path' => 'wp-content/themes/ember/',
	'lede' => 'A public archive for a newsletter, so the back issues are <em>findable</em> rather than trapped in an inbox.',
	'excerpt' => 'Newsletter archive theme: issue-numbered archives, a signup that is one field, and typography set for long reading.',
	'version' => '1.7.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '7,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A newsletter’s archive is its best marketing and its worst-maintained asset. Ember treats issues as numbered, dated posts with a real archive, so a two-year-old issue is linkable, searchable and quotable rather than a screenshot someone sends you.',
		'The signup form is one field and one button. Every additional field halves conversion and none of them are used, which is a thing people know and keep doing anyway.',
		'Type is set for reading twelve hundred words in one sitting: a 66-character measure, 1.6 line height, and no sidebar competing for attention.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create your first issue and set its number in the Issue field.',
		'Point the signup block at your email provider. Six are supported; anything else takes a form action URL.',
	],
	'install_note' => 'Issue numbers drive the archive ordering, so an issue published late still sorts correctly.',
	'faq' => [
		[ 'Does it send email?', 'No. It is an archive. Sending is your provider’s job and they are better at it than a WordPress plugin will be.' ],
		[ 'Can I hide recent issues from non-subscribers?', 'Yes, with a configurable delay. Older than the window becomes public automatically.' ],
	],
	'changelog' => [
		[ '1.7.0', '2026-06-14', "Delayed public release: issues become public N days after send, without anyone remembering to change a setting." ],
		[ '1.5.0', '2026-01-09', "Issue numbers drive archive ordering instead of publish date." ],
	],
],

[
	'slug' => 'fathom', 'title' => 'Fathom', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'performance', 'media' ],
	'date' => '2026-05-27 13:00:00', 'modified' => '2026-06-03 09:30:00',
	'path' => 'wp-content/themes/fathom/',
	'lede' => 'A theme for data journalism where the charts have <em>a table underneath them</em>.',
	'excerpt' => 'Data journalism theme with full-bleed chart blocks, mandatory source lines, and a data table fallback for every figure.',
	'version' => '2.3.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A chart that exists only as an image or a canvas is unreadable to a screen reader, unusable to anyone who wants the numbers, and gone the day the JavaScript breaks. Fathom’s figure block requires a data table and renders the chart from it — the table is the source, and it is always available.',
		'Every figure has a source line, and the block will not validate without one. This is annoying exactly once, which is the point.',
		'Figures can break out of the measure to full width at breakpoints you choose, and captions stay at reading width regardless, so a wide chart does not produce a 200-character caption line.',
	],
	'install' => [
		'Install and activate the theme.',
		'Insert a <strong>Figure</strong> block, paste your data as CSV, and choose a chart type.',
		'Add the source line. The block will remind you.',
	],
	'install_note' => 'Charts are rendered as inline SVG at request time. There is no charting library on the front end.',
	'faq' => [
		[ 'Which chart types?', 'Line, bar, stacked bar, scatter and area. Five that are honest, rather than twenty of which six are misleading by construction.' ],
		[ 'Can readers download the data?', 'The table is on the page, and each figure exposes a CSV link built from the same source.' ],
		[ 'Does it work without JavaScript?', 'Entirely. The SVG is server-rendered and the table is markup.' ],
	],
	'changelog' => [
		[ '2.3.1', '2026-05-27', "Fixed: the data table was hidden with display:none rather than a visually-hidden class, so screen readers skipped it. This was the bug the theme exists to prevent." ],
		[ '2.3.0', '2026-02-05', "Scatter charts, and axis label collision handling that drops every other label rather than rotating all of them." ],
		[ '2.0.0', '2025-08-22', "Charts render as server-side SVG. The client-side charting library is gone." ],
	],
],

[
	'slug' => 'gable', 'title' => 'Gable', 'cat' => 'themes',
	'tags' => [ 'media', 'seo', 'i18n' ],
	'date' => '2026-05-13 10:40:00', 'modified' => '2026-05-13 10:40:00',
	'path' => 'wp-content/themes/gable/',
	'lede' => 'A property theme that shows the <em>floor plan and the price</em> before the drone footage.',
	'excerpt' => 'Property listing theme with structured detail tables, floor plan support, and archives that filter without JavaScript.',
	'version' => '3.0.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Property sites bury the two facts every visitor wants under a slideshow. Gable leads with price, size and location in a table, puts the floor plan beside the first photograph, and leaves the gallery below where people who want it will scroll to it.',
		'Filtering is query strings and server rendering, so every filtered view has a URL that can be bookmarked, shared with a partner, or sent to a client. A filter state that cannot be linked is a filter state that gets screenshotted instead.',
		'Prices and areas are formatted per locale, including the ones that put the currency symbol after the number and the ones that use square metres.',
	],
	'install' => [
		'Install and activate the theme.',
		'Register your property fields under <strong>Appearance → Customize → Listings</strong>, or use the bundled defaults.',
		'Create listings and build an archive page with the <strong>Listing Filter</strong> pattern.',
	],
	'install_note' => 'Listings are a post type registered by the theme, which the readme flags as a trade-off with an export path.',
	'faq' => [
		[ 'Does it integrate with a property feed?', 'It reads a standard feed format on a schedule if you configure one. There is no bundled provider integration.' ],
		[ 'Sold listings?', 'A status field that greys the card and keeps the URL alive. Deleting sold listings destroys your search history and your inbound links.' ],
	],
	'changelog' => [
		[ '3.0.2', '2026-05-13', "Fixed: area conversion rounded before formatting, so 99.6 m² displayed as 100 m² in one locale and 99 in another." ],
		[ '3.0.0', '2025-11-19', "Filtering rebuilt as query strings. The JavaScript filter is gone and every filtered view now has a URL.\nMinimum PHP is now 8.1." ],
	],
],

[
	'slug' => 'harbour', 'title' => 'Harbour', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'i18n', 'seo' ],
	'date' => '2026-04-30 15:15:00', 'modified' => '2026-04-30 15:15:00',
	'path' => 'wp-content/themes/harbour/',
	'lede' => 'A restaurant theme where the menu is <em>text on a page</em>, not a PDF someone pinches to zoom.',
	'excerpt' => 'Restaurant theme with a real HTML menu, allergen markers, and hours that account for a kitchen closing before the room does.',
	'version' => '2.8.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '15,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'The PDF menu is the single most user-hostile convention on the web, and restaurants keep it because their theme made a page menu hard. Harbour’s menu block is dishes, sections, prices and allergen markers as ordinary content: searchable, translatable, readable at any size, and editable without opening a design application.',
		'Allergen markers are a taxonomy, so a visitor can filter to what they can eat and the kitchen can update fourteen dishes when a supplier changes.',
		'Hours distinguish the kitchen from the room, because a bar open until midnight with a kitchen closing at nine is the normal case and every hours widget models it wrong.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a menu page and insert the <strong>Menu Section</strong> pattern for each course.',
		'Set kitchen and room hours separately under <strong>Appearance → Customize → Hours</strong>.',
	],
	'install_note' => 'Prices are plain text fields. Every attempt to make them structured has broken for someone’s pricing convention.',
	'faq' => [
		[ 'Can I still upload a PDF?', 'You can link one. The theme will not make it the primary menu.' ],
		[ 'Multiple menus?', 'As many as you like — lunch, dinner, wine, Sunday. Each is a page.' ],
		[ 'Translations?', 'Menu content is ordinary post content, so any translation plugin handles it.' ],
	],
	'changelog' => [
		[ '2.8.0', '2026-04-30', "Allergen taxonomy with a filter on the menu page.\nSeparate kitchen and room hours, reflected in the open-now line." ],
		[ '2.6.1', '2025-12-16', "Fixed: menu section headings were h4 regardless of nesting, which broke the outline on single-section menus." ],
		[ '2.0.0', '2025-06-05', "Menus became content rather than a Customizer repeater. Existing menus are migrated into pages on activation." ],
	],
],

[
	'slug' => 'inkwell', 'title' => 'Inkwell', 'cat' => 'themes',
	'tags' => [ 'typography', 'accessibility', 'patterns' ],
	'date' => '2026-04-16 09:25:00', 'modified' => '2026-04-16 09:25:00',
	'path' => 'wp-content/themes/inkwell/',
	'lede' => 'A literary journal theme with <em>real</em> poetry support: preserved line breaks, hanging indents, and a measure that does not fight the poem.',
	'excerpt' => 'Literary journal theme with issue-based archives, contributor pages, and typesetting that handles verse without a plugin.',
	'version' => '1.9.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Poetry breaks every assumption a blog theme makes. Lines must not reflow arbitrarily, long lines need a hanging indent rather than a centre-aligned wrap, and stanza spacing is semantic. Inkwell’s verse block handles all three, and does it in the editor as well as on the front end.',
		'Issues are a taxonomy and contributors are a post type, so a poet’s page lists everything of theirs across nine years without anyone maintaining a list.',
		'The measure is 58 characters for prose and unconstrained for verse, because a poem was set to a width by its author and a theme should not second-guess it.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create an issue term, then add pieces to it.',
		'Use the <strong>Verse</strong> block for poetry and the ordinary paragraph block for prose.',
	],
	'install_note' => 'Contributor pages are generated from the contributor post type. There is no separate author account needed.',
	'faq' => [
		[ 'Does the verse block preserve spacing?', 'Leading spaces, internal spacing and blank lines, all preserved and all editable.' ],
		[ 'What about translations printed facing?', 'A two-column facing pattern that stacks on narrow screens, keeping stanza alignment.' ],
	],
	'changelog' => [
		[ '1.9.1', '2026-04-16', "Fixed: hanging indent applied to the first line of a stanza after a page break in print styles." ],
		[ '1.9.0', '2025-10-24', "Facing-translation pattern.\nVerse block preserves leading whitespace in the editor as well as the front end." ],
		[ '1.5.0', '2025-04-08', "Contributor post type with cross-issue archives." ],
	],
],

[
	'slug' => 'junction', 'title' => 'Junction', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'performance', 'multisite' ],
	'date' => '2026-04-02 12:35:00', 'modified' => '2026-04-02 12:35:00',
	'path' => 'wp-content/themes/junction/',
	'lede' => 'A community theme built for <em>reading a long thread</em> on a phone at a bus stop.',
	'excerpt' => 'Community and discussion theme: dense list views, unread markers, and layouts tested at 320px first.',
	'version' => '2.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Community sites are read on phones, in short sessions, by people returning to a thread they last saw two days ago. Junction is designed for that: dense list views that fit twelve topics on a screen, unread markers that survive between sessions, and a jump-to-first-unread control that does what its label says.',
		'Everything is server-rendered. A forum that needs 300KB of JavaScript to show a list of titles is a forum that fails on the connection most of its readers have.',
		'The theme integrates with the common discussion plugins and works without any of them, in which case it renders a straightforward category-led blog.',
	],
	'install' => [
		'Install and activate the theme.',
		'Point it at your discussion plugin under <strong>Appearance → Customize → Community</strong>, or leave it unset.',
		'Choose a density: comfortable or compact.',
	],
	'install_note' => 'Unread state is stored per user in user meta, not in a cookie, so it follows people between devices.',
	'faq' => [
		[ 'Which forum plugins?', 'The three common ones. Support is a template-parts layer, so adding a fourth is a file rather than a fork.' ],
		[ 'Does it work without one?', 'Yes, as a category-led blog with the same dense list treatment.' ],
	],
	'changelog' => [
		[ '2.2.0', '2026-04-02', "Jump to first unread, and unread markers stored in user meta rather than a cookie.\nCompact density option." ],
		[ '2.0.0', '2025-09-03', "Server-rendered throughout. The JavaScript list virtualisation is gone; it was slower than markup." ],
	],
],

[
	'slug' => 'kiln', 'title' => 'Kiln', 'cat' => 'themes',
	'tags' => [ 'media', 'woocommerce', 'accessibility' ],
	'date' => '2026-03-20 14:45:00', 'modified' => '2026-03-20 14:45:00',
	'path' => 'wp-content/themes/kiln/',
	'lede' => 'A maker’s portfolio where each piece has <em>dimensions, materials and a date</em>, because that is what buyers ask.',
	'excerpt' => 'Craft and maker portfolio with structured piece details, series grouping, and optional WooCommerce for the pieces that are for sale.',
	'version' => '1.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Photographs of pottery all look the same size. Kiln puts dimensions, materials, firing and date in a small structured block beside the first image, because those four facts are the entire difference between two photographs of a bowl.',
		'Pieces group into series, and a series has its own page with a statement. Makers work in series; portfolio themes almost never model that and it shows.',
		'WooCommerce is optional and additive. A piece with no product attached shows an enquiry link instead of a price, and the layout is identical either way.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create pieces and fill in the detail fields.',
		'Group them into a series, if you work that way.',
	],
	'install_note' => 'WooCommerce is not required. Every commerce feature checks for it and degrades to an enquiry link.',
	'faq' => [
		[ 'Does it need WooCommerce?', 'No. Without it, the theme is a portfolio with enquiry links and nothing is missing.' ],
		[ 'Can I show sold pieces?', 'Yes, marked sold and kept in the archive. A portfolio that only shows current stock is not a portfolio.' ],
	],
	'changelog' => [
		[ '1.6.0', '2026-03-20', "Series pages with a statement block.\nSold pieces stay in the archive with a marker instead of being hidden." ],
		[ '1.4.2', '2025-11-14', "Fixed: dimension fields were formatted with the site locale but stored with the browser’s, producing decimal comma errors." ],
	],
],

[
	'slug' => 'lantern', 'title' => 'Lantern', 'cat' => 'themes',
	'tags' => [ 'seo', 'i18n', 'accessibility' ],
	'date' => '2026-03-06 10:20:00', 'modified' => '2026-03-06 10:20:00',
	'path' => 'wp-content/themes/lantern/',
	'lede' => 'An events theme that gets <em>timezones</em> right, which is a lower bar than it sounds and almost nothing clears it.',
	'excerpt' => 'Event theme with correct timezone handling, recurring events that survive edits, and Event structured data generated from the same fields.',
	'version' => '2.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '8,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'An event at 19:00 in Berlin is a different instant for every reader, and most event plugins store a naive datetime and hope. Lantern stores an instant and a venue timezone, displays the venue’s local time by default, and offers the reader theirs — labelled, so nobody has to guess which they are looking at.',
		'Recurring events are generated occurrences, each editable individually. Editing one occurrence does not detach the series, and editing the series does not silently overwrite the one you changed.',
		'Event structured data comes from the same fields as the display, including the timezone, so a calendar aggregator and a human see the same time.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a venue, with its timezone. The theme will not let you skip it.',
		'Create events at that venue. Recurrence is a field on the event.',
	],
	'install_note' => 'Past events keep their URLs. An archive that deletes what already happened is a broken link generator.',
	'faq' => [
		[ 'Online events?', 'A venue with no address and a timezone of your choosing, usually the organiser’s.' ],
		[ 'Does it export to calendar apps?', 'Every event has an .ics link generated from the stored instant, so it lands correctly wherever it is imported.' ],
		[ 'Tickets?', 'A link to wherever you sell them. Ticketing is not a theme’s job.' ],
	],
	'changelog' => [
		[ '2.5.0', '2026-03-06', "Reader-local time display, labelled, alongside venue time.\nics export uses the stored instant rather than the formatted string." ],
		[ '2.4.0', '2025-10-17', "Editing a single occurrence no longer detaches it from its series." ],
		[ '2.0.0', '2025-03-25', "Events store an instant plus a venue timezone. Naive datetimes from 1.x are migrated with a report of any that were ambiguous." ],
	],
],

[
	'slug' => 'meridian', 'title' => 'Meridian', 'cat' => 'themes',
	'tags' => [ 'media', 'performance', 'i18n' ],
	'date' => '2026-02-13 13:30:00', 'modified' => '2026-02-13 13:30:00',
	'path' => 'wp-content/themes/meridian/',
	'lede' => 'A travel theme for people writing about places, with route maps that are <em>optional and lazy</em>.',
	'excerpt' => 'Travel writing theme with place taxonomies, route summaries, and image handling tuned for slow connections abroad.',
	'version' => '1.8.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Travel blogs are frequently read by people who are travelling, on hotel wifi and expensive roaming. Meridian defaults to aggressive image sizing, ships no webfont, and keeps the initial render under 60KB including the first photograph.',
		'Places are a hierarchical taxonomy — continent, country, region — so an archive of everything written about northern Portugal exists without anyone tagging for it.',
		'A route summary block sits at the top of a long post: distance, duration, and the places passed through, each linked. It is the part readers screenshot, so it is the part that is real text.',
	],
	'install' => [
		'Install and activate the theme.',
		'Build your place hierarchy under <strong>Posts → Places</strong>.',
		'Add a <strong>Route</strong> block to the top of long posts.',
	],
	'install_note' => 'Maps are opt-in per post and load on click. The route summary works without one.',
	'faq' => [
		[ 'Does it import GPX?', 'The route block accepts a GPX file for distance and elevation. Rendering the track needs a map, which is optional.' ],
		[ 'Currency and units?', 'Both per-post, so a post about Japan can use yen and kilometres while one about Texas uses dollars and miles.' ],
	],
	'changelog' => [
		[ '1.8.0', '2026-02-13', "Per-post units and currency.\nInitial render budget enforced in CI: the build fails if the front page exceeds 60KB." ],
		[ '1.6.0', '2025-08-29', "Place hierarchy replaced flat tags. Existing tags are matched where possible and reported where not." ],
	],
],

[
	'slug' => 'nib', 'title' => 'Nib', 'cat' => 'themes',
	'tags' => [ 'typography', 'dark-mode', 'performance' ],
	'date' => '2026-01-23 08:55:00', 'modified' => '2026-01-23 08:55:00',
	'path' => 'wp-content/themes/nib/',
	'lede' => 'A notes theme for a digital garden: <em>backlinks</em>, no dates, and nothing that looks like a feed.',
	'excerpt' => 'Digital garden theme with automatic backlinks, growth stages instead of dates, and a link graph that is a page, not a canvas.',
	'version' => '1.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A garden is not a blog. Notes are revised rather than published, connected rather than sequenced, and a prominent date makes a good note look stale. Nib replaces the date with a growth stage — seedling, growing, evergreen — that the author sets deliberately.',
		'Backlinks are computed from internal links on save and shown at the foot of each note. This is the feature that makes a garden navigable and the one people hand-maintain until they stop.',
		'The link graph is a page listing clusters and orphans, not an animated canvas. A force-directed graph is beautiful for ten seconds and useless afterwards; a list of notes nothing links to is useful every week.',
	],
	'install' => [
		'Install and activate the theme.',
		'Write notes. Link between them with ordinary internal links.',
		'Set a growth stage on each note. Seedling is the default.',
	],
	'install_note' => 'Backlinks are recomputed on save and cached. There is no scheduled crawl.',
	'faq' => [
		[ 'Does it support wiki-style links?', 'Yes, double brackets resolve to a note by title, and unresolved ones render as a marked stub link rather than breaking.' ],
		[ 'Can I still show dates?', 'Per note, if you want. The default is off because most gardens are worse for having them.' ],
	],
	'changelog' => [
		[ '1.5.0', '2026-01-23', "Orphan list on the graph page: notes nothing links to, which is the only part of a link graph anyone acts on.\nUnresolved wiki links render as marked stubs." ],
		[ '1.3.0', '2025-07-11', "Backlinks computed on save rather than on render, cutting note render time from 180ms to 12ms." ],
	],
],

];
