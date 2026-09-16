<?php
/**
 * Demo products, batch 4 — themes.
 */

return [

[
	'slug' => 'orrery', 'title' => 'Orrery', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'typography', 'seo' ],
	'date' => '2026-08-09 09:45:00', 'modified' => '2026-08-09 09:45:00',
	'path' => 'wp-content/themes/orrery/',
	'lede' => 'A research theme with <em>citations that render properly</em> and figures that number themselves.',
	'excerpt' => 'Academic and research theme: numbered figures, footnotes with back-links, citation formatting, and a printable layout.',
	'version' => '1.4.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Academic writing on the web usually means a PDF, because no theme handles a footnote, a numbered figure and a reference list. Orrery does all three: footnotes get back-links, figures number themselves and can be cross-referenced by name, and references render in your chosen style from structured data.',
		'The print stylesheet is not an afterthought. Footnotes move to the page foot, figures stay with their captions, and URLs are expanded after link text so a printed copy is still usable.',
		'Everything degrades to plain semantic HTML. A reader with JavaScript disabled, a screen reader user, and a crawler all get the same document.',
	],
	'install' => [
		'Install and activate the theme.',
		'Use the <strong>Footnote</strong> and <strong>Figure</strong> blocks as you write.',
		'Pick a citation style under <strong>Appearance → Customize → References</strong>.',
	],
	'install_note' => 'Figure numbers are computed at render time, so inserting one in the middle renumbers everything after it.',
	'faq' => [
		[ 'Which citation styles?', 'Chicago, APA, MLA and Harvard. Adding one is a template part rather than a fork.' ],
		[ 'Can I import BibTeX?', 'The reference block accepts a BibTeX paste and parses it.' ],
		[ 'Does it do maths?', 'It styles MathML if you produce it. It does not bundle a renderer.' ],
	],
	'changelog' => [
		[ '1.4.1', '2026-08-09', "Fixed: footnote back-links pointed at the first reference when a footnote was cited twice." ],
		[ '1.4.0', '2026-03-17', "Cross-references by figure name, resolved to the computed number at render." ],
		[ '1.0.0', '2025-08-04', "First release." ],
	],
],

[
	'slug' => 'parapet', 'title' => 'Parapet', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'i18n', 'seo' ],
	'date' => '2026-07-21 10:30:00', 'modified' => '2026-07-21 10:30:00',
	'path' => 'wp-content/themes/parapet/',
	'lede' => 'A public sector theme built to <em>pass an accessibility audit</em>, with the audit notes included.',
	'excerpt' => 'Government and public sector theme meeting WCAG 2.2 AA, with an accessibility statement template and documented conformance.',
	'version' => '2.0.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Public sector sites are legally required to be accessible and are routinely audited. Parapet ships with every WCAG 2.2 AA criterion documented against the component that satisfies it, so the audit is a review rather than an investigation.',
		'Includes an accessibility statement template with the sections the regulations require, and the parts you must fill in marked rather than pre-filled with a claim you have not verified.',
		'Plain layouts, generous targets, no motion by default, and a text-size control that persists — because the audience includes people who set their browser to 200% and are used to that breaking things.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create your accessibility statement from the bundled pattern and complete the marked sections.',
		'Run the conformance checklist in the readme against your content.',
	],
	'install_note' => 'The theme can conform. Your content still has to: alt text, heading order and link text are yours.',
	'faq' => [
		[ 'Does this make my site compliant?', 'No theme can. It removes the theme as a source of failures and documents what it does, which is the part you cannot do yourself.' ],
		[ 'WCAG 2.2 or 2.1?', '2.2 AA, which includes 2.1. The new criteria — focus appearance, dragging alternatives, consistent help — are all addressed.' ],
	],
	'changelog' => [
		[ '2.0.0', '2026-07-21', "WCAG 2.2 AA conformance, including focus appearance and consistent help.\nAccessibility statement template updated for current regulations.\nRemoved the carousel pattern entirely; it could not meet 2.2." ],
		[ '1.6.0', '2025-12-11', "Persistent text-size control, stored per user rather than per session." ],
	],
],

[
	'slug' => 'quire', 'title' => 'Quire', 'cat' => 'themes',
	'tags' => [ 'woocommerce', 'typography', 'seo' ],
	'date' => '2026-07-05 13:15:00', 'modified' => '2026-07-05 13:15:00',
	'path' => 'wp-content/themes/quire/',
	'lede' => 'A publisher’s theme where a book has <em>an ISBN, a format and a page count</em>, not just a photo.',
	'excerpt' => 'Book publisher theme with structured title data, author pages, series handling, and buy links to any retailer.',
	'version' => '3.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Publisher sites are catalogs pretending to be blogs. Quire models a title properly: formats with their own ISBNs and prices, publication dates that differ per territory, extent, dimensions, and a rights column that says where you can sell it.',
		'Buy links go wherever you want, including several retailers per format, and the theme does not push one of them. Publishers who sell direct get a WooCommerce path; those who do not get clean outbound links and no cart.',
		'Author pages aggregate titles across series and imprints, and a series page reads in order rather than newest-first, because a series is not a feed.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a title and add its formats.',
		'Add buy links per format, and set your series and imprints as taxonomies.',
	],
	'install_note' => 'ONIX import is not included. The readme documents the field mapping if you have a feed to script against.',
	'faq' => [
		[ 'Do I need WooCommerce?', 'Only to sell direct. Without it the theme is a catalog with outbound buy links and nothing is missing.' ],
		[ 'Territory rights?', 'A field per format, displayed to editors and used to hide buy links in territories where you do not hold rights.' ],
	],
	'changelog' => [
		[ '3.2.0', '2026-07-05', "Territory rights hide buy links where rights are not held, rather than showing a link that leads to a refusal.\nSeries pages read in series order." ],
		[ '3.0.0', '2026-01-28', "Formats became child objects of a title rather than separate posts. Existing data is migrated with a report." ],
		[ '2.5.0', '2025-07-23', "Author pages aggregate across imprints." ],
	],
],

[
	'slug' => 'rampart', 'title' => 'Rampart', 'cat' => 'themes',
	'tags' => [ 'security', 'performance', 'seo' ],
	'date' => '2026-06-23 11:40:00', 'modified' => '2026-06-23 11:40:00',
	'path' => 'wp-content/themes/rampart/',
	'lede' => 'A theme for security companies that <em>does not load eleven third-party scripts</em>, which would be embarrassing.',
	'excerpt' => 'B2B security company theme: no third-party requests, strict CSP compatible, and a disclosure page pattern.',
	'version' => '1.8.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A security vendor whose marketing site loads a chat widget, two analytics scripts and a font CDN is making an argument against itself. Rampart makes zero third-party requests, works under a strict Content Security Policy with no unsafe-inline, and self-hosts everything.',
		'Includes patterns for the pages this industry actually needs: a security.txt-backed disclosure page, an advisories archive with severity and CVE fields, and a trust page that links to real artefacts rather than badges.',
		'Advisories carry structured severity and affected-version data, so the archive can be filtered and the feed is machine-readable.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create your disclosure page from the pattern and publish the matching security.txt.',
		'File advisories as posts in the Advisories category.',
	],
	'install_note' => 'The theme adds no inline styles or scripts, so a strict CSP needs no hashes or nonces for it.',
	'faq' => [
		[ 'Can I add analytics?', 'You can. The theme will not stop you and the CSP documentation explains what it costs you.' ],
		[ 'CVE integration?', 'Advisories store a CVE identifier and link to the record. There is no automatic import.' ],
	],
	'changelog' => [
		[ '1.8.0', '2026-06-23', "Advisories archive with severity and affected-version filtering.\nMachine-readable advisory feed." ],
		[ '1.5.0', '2025-12-30', "Removed the last inline style, so a strict CSP requires no hashes for the theme." ],
	],
],

[
	'slug' => 'sable', 'title' => 'Sable', 'cat' => 'themes',
	'tags' => [ 'dark-mode', 'media', 'woocommerce' ],
	'date' => '2026-06-08 14:30:00', 'modified' => '2026-06-08 14:30:00',
	'path' => 'wp-content/themes/sable/',
	'lede' => 'A dark editorial theme where the images are colour-managed and <em>look the same as they did in the raw editor</em>.',
	'excerpt' => 'Dark-first fashion and photography theme with colour profile handling, large-format galleries, and optional shop pages.',
	'version' => '2.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WordPress strips ICC profiles during resizing, which is why a carefully graded photograph looks flat on the site and correct on the photographer’s screen. Sable preserves the profile through the resize chain and declares the colour space on the element.',
		'Dark by default, with a light variation for people who want it and a media-query default that respects the system setting rather than a toggle nobody finds.',
		'Galleries run full-bleed at large sizes with captions that stay at reading width. Product pages, if you use them, are the same layout with a price — the shop does not get a different design language.',
	],
	'install' => [
		'Install and activate the theme.',
		'Upload images with their profiles intact. The theme reports if your host strips them before it can.',
		'Choose a default scheme, or leave it following the system.',
	],
	'install_note' => 'Requires Imagick for profile preservation. With GD only, images still work and the theme says what is lost.',
	'faq' => [
		[ 'Does it need WooCommerce?', 'No. Shop templates are only used when it is active.' ],
		[ 'Wide-gamut displays?', 'Display P3 images are served to browsers that support them, with an sRGB fallback.' ],
	],
	'changelog' => [
		[ '2.4.0', '2026-06-08', "Display P3 delivery with sRGB fallback.\nColour profiles preserved through the full resize chain, including the block editor’s own sizes." ],
		[ '2.2.0', '2025-11-02', "Default scheme follows the system preference. The toggle is still there and now remembers per visitor." ],
	],
],

[
	'slug' => 'trestle', 'title' => 'Trestle', 'cat' => 'themes',
	'tags' => [ 'typography', 'performance', 'accessibility' ],
	'date' => '2026-05-25 09:55:00', 'modified' => '2026-05-25 09:55:00',
	'path' => 'wp-content/themes/trestle/',
	'lede' => 'An engineering blog theme with <em>code blocks that are readable on a phone</em>.',
	'excerpt' => 'Engineering blog theme: syntax highlighting rendered server-side, horizontally scrollable code with a copy button, and diff support.',
	'version' => '3.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '9,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Syntax highlighting libraries add 90KB and a flash of unhighlighted code. Trestle highlights at save time and stores the result, so the front end ships coloured markup and no highlighter at all.',
		'Code blocks scroll horizontally inside their own container rather than forcing the page to scroll, which is the difference between a readable article on a phone and an unreadable one. Long lines are not wrapped, because a wrapped line of code is a lie about the code.',
		'Diff blocks render additions and removals with a symbol as well as a colour, so the meaning survives a monochrome print and a colour-blind reader.',
	],
	'install' => [
		'Install and activate the theme.',
		'Use the ordinary code block and set its language.',
		'Resave existing posts, or run <code>wp trestle highlight --all</code>.',
	],
	'install_note' => 'Highlighting covers 40 languages. Anything else renders as plain monospace, which is correct rather than wrong.',
	'faq' => [
		[ 'What if I change themes?', 'Highlighted markup is stored alongside the original, not instead of it. Your content is untouched.' ],
		[ 'Line numbers?', 'Optional per block, and excluded from copy — copying line numbers is the classic annoyance.' ],
		[ 'Does the copy button need JavaScript?', 'Yes, and it is the only script in the theme. Without it the code is still selectable.' ],
	],
	'changelog' => [
		[ '3.5.0', '2026-05-25', "Diff blocks use symbols as well as colour.\nCopy button excludes line numbers." ],
		[ '3.2.0', '2025-10-21', "Highlighting moved to save time. The front-end highlighter is gone: 91KB removed." ],
		[ '3.0.0', '2025-04-11', "Converted to a block theme.\nMinimum PHP is now 8.1." ],
	],
],

[
	'slug' => 'ulster', 'title' => 'Ulster', 'cat' => 'themes',
	'tags' => [ 'editorial', 'seo', 'performance' ],
	'date' => '2026-05-11 12:20:00', 'modified' => '2026-05-11 12:20:00',
	'path' => 'wp-content/themes/ulster/',
	'lede' => 'A local news theme designed for <em>one editor and a Tuesday deadline</em>.',
	'excerpt' => 'Local news theme with a section-led front page, a corrections workflow, and layouts that hold up with four stories or forty.',
	'version' => '2.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Most news themes assume a newsroom. Ulster assumes one person who also sells the advertising: the front page fills itself from sections, and it looks deliberate whether this week produced four stories or forty.',
		'Corrections are a first-class thing — appended to the story, dated, and listed on a corrections page — because a local paper’s credibility is the entire product and a silently edited story spends it.',
		'The obituary and public-notice layouts exist because those pages pay for local journalism and every other theme makes you build them from a blog post.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create your sections as categories and assign them to front-page slots.',
		'Use the <strong>Correction</strong> block when you need one.',
	],
	'install_note' => 'Front-page slots degrade: an empty section collapses rather than showing a heading with nothing under it.',
	'faq' => [
		[ 'Does it support a paywall?', 'It styles the common metered paywall plugins. It does not implement one.' ],
		[ 'Print edition?', 'A print stylesheet for individual stories. Producing a paginated edition is a different product.' ],
	],
	'changelog' => [
		[ '2.6.0', '2026-05-11', "Corrections page aggregating every correction, with dates.\nPublic notice layout with a structured expiry date." ],
		[ '2.4.0', '2025-11-30', "Front-page slots collapse when their section is empty." ],
	],
],

[
	'slug' => 'vestry', 'title' => 'Vestry', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'i18n', 'email' ],
	'date' => '2026-04-27 10:05:00', 'modified' => '2026-04-27 10:05:00',
	'path' => 'wp-content/themes/vestry/',
	'lede' => 'A theme for small charities, built to be handed to <em>a volunteer</em> next year.',
	'excerpt' => 'Nonprofit theme with a services timetable, large accessible type, and an editing experience aimed at occasional volunteers.',
	'version' => '1.9.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '7,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'The person maintaining a small charity’s website is usually a volunteer who inherited it, uses it four times a year, and has no one to ask. Vestry is built for them: every pattern is named in plain language, nothing requires a plugin, and the editor shows help text where the decision is made.',
		'A recurring timetable block handles weekly services, groups and sessions, including the exceptions that dominate the calendar — the fifth Sunday, the month it moves to the hall, the summer break.',
		'Type is large by default and the contrast is comfortably past AA, because the audience skews older than the people who usually choose themes.',
	],
	'install' => [
		'Install and activate the theme.',
		'Build your pages from the patterns. Each one describes what it is for.',
		'Add your timetable with the <strong>Recurring</strong> block.',
	],
	'install_note' => 'No plugins required for anything the theme does, which is the point when nobody is left to maintain them.',
	'faq' => [
		[ 'Donations?', 'A pattern that links to whichever platform you use. Handling money in a theme would be irresponsible.' ],
		[ 'Multiple languages?', 'Translation-ready and tested with the two common plugins. The timetable block translates its own labels.' ],
	],
	'changelog' => [
		[ '1.9.0', '2026-04-27', "Timetable exceptions: skip a week, move a session, close for a period.\nHelp text added inline to every pattern." ],
		[ '1.7.0', '2025-10-15', "Base type size raised and contrast reworked after testing with the intended audience rather than with designers." ],
	],
],

[
	'slug' => 'wharf', 'title' => 'Wharf', 'cat' => 'themes',
	'tags' => [ 'i18n', 'seo', 'performance' ],
	'date' => '2026-04-13 15:50:00', 'modified' => '2026-04-13 15:50:00',
	'path' => 'wp-content/themes/wharf/',
	'lede' => 'A logistics theme where the tracking link is <em>the first thing on the page</em>.',
	'excerpt' => 'Freight and logistics theme with service pages, a tracking entry point, and multi-language layouts that survive long German nouns.',
	'version' => '1.5.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Almost every visitor to a freight company’s website wants to track something. Wharf puts the tracking field in the header on every page, pointed at whatever system you use, rather than three clicks into a Services menu.',
		'Layouts are tested against long compound words, because this industry runs in German, Dutch and Finnish and most themes break at "Zollabfertigungsdokumentation".',
		'Service pages carry structured coverage data — modes, regions, transit times — so a quote request arrives with the customer already knowing whether you serve their lane.',
	],
	'install' => [
		'Install and activate the theme.',
		'Point the header tracking field at your tracking system.',
		'Create service pages from the patterns and fill in coverage.',
	],
	'install_note' => 'Tracking is a link out to your existing system. The theme does not implement tracking and should not.',
	'faq' => [
		[ 'Can the tracking field submit directly?', 'Yes, as a GET to your tracking URL with the reference as a parameter. Most systems accept that.' ],
		[ 'RTL?', 'Supported and tested. Arabic and Hebrew both render correctly including the tracking field.' ],
	],
	'changelog' => [
		[ '1.5.2', '2026-04-13', "Fixed: long compound words overflowed the service card at 320px in German and Finnish." ],
		[ '1.5.0', '2025-12-08', "Structured coverage data on service pages, exposed in the REST response." ],
	],
],

[
	'slug' => 'yew', 'title' => 'Yew', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'privacy', 'media' ],
	'date' => '2026-03-31 11:25:00', 'modified' => '2026-03-31 11:25:00',
	'path' => 'wp-content/themes/yew/',
	'lede' => 'A memorial and family history theme, built with <em>the care that subject requires</em>.',
	'excerpt' => 'Memorial and genealogy theme with relationship links, date handling for uncertain dates, and privacy controls for the living.',
	'version' => '1.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Family history has requirements no ordinary theme meets. Dates are frequently uncertain — "before 1881", "circa 1903" — and a date field that demands a day loses information. Yew stores and displays approximate dates as written.',
		'Living people are hidden by default and cannot be exposed accidentally: the privacy check runs at query level, not at template level, so a stray archive or feed cannot leak someone.',
		'Relationships link people to one another and generate the connections in both directions, so recording a parent creates the child link without anyone entering it twice.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create person entries and set relationships.',
		'Review the privacy setting for living people before publishing anything.',
	],
	'install_note' => 'Living people are hidden until you explicitly publish them. The default is the cautious one.',
	'faq' => [
		[ 'Does it import GEDCOM?', 'No. The readme documents the field mapping if you want to script an import, but a bad GEDCOM import is worse than typing.' ],
		[ 'Photographs of living people?', 'They follow the same privacy rule as the person record they are attached to.' ],
	],
	'changelog' => [
		[ '1.2.0', '2026-03-31', "Uncertain date formats: before, after, circa, and ranges, stored as written and sorted sensibly.\nPrivacy check moved to query level so no template can bypass it." ],
		[ '1.0.0', '2025-09-19', "First release." ],
	],
],

[
	'slug' => 'zenith', 'title' => 'Zenith', 'cat' => 'themes',
	'tags' => [ 'performance', 'seo', 'patterns' ],
	'date' => '2026-03-16 13:10:00', 'modified' => '2026-03-16 13:10:00',
	'path' => 'wp-content/themes/zenith/',
	'lede' => 'A SaaS marketing theme with a pricing table that <em>reads as a table</em> to a screen reader.',
	'excerpt' => 'SaaS marketing theme: comparison pricing tables, changelog and status patterns, and a documentation section.',
	'version' => '2.9.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '10,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Pricing tables are the most-copied and worst-built component on the web: three divs pretending to be columns, unreadable to assistive technology, unusable on a phone. Zenith’s is a real table with proper headers, and it collapses into per-plan cards below 40rem rather than scrolling sideways.',
		'It also ships the pages SaaS sites always need and always build twice: a changelog with versions and dates, a status page pattern, and a documentation section with a sidebar built from page hierarchy.',
		'No hero video, no animated gradient, and no cookie banner pattern — the last one because a theme that ships a banner encourages the tracking that requires it.',
	],
	'install' => [
		'Install and activate the theme.',
		'Build your pricing page from the <strong>Comparison</strong> pattern.',
		'Create a documentation parent page and nest your docs under it.',
	],
	'install_note' => 'The theme makes no third-party requests. Whatever analytics you add is a decision you make visibly.',
	'faq' => [
		[ 'Monthly and annual toggle?', 'Yes, and it is a real form control that works without JavaScript by reloading with a query string.' ],
		[ 'Does it integrate with a billing provider?', 'No. Buttons link wherever you point them.' ],
	],
	'changelog' => [
		[ '2.9.0', '2026-03-16', "Pricing toggle works without JavaScript via a query string.\nComparison table collapses to per-plan cards below 40rem instead of scrolling." ],
		[ '2.6.0', '2025-10-28', "Documentation section with hierarchy-driven sidebar." ],
		[ '2.0.0', '2025-02-06', "Rebuilt as a block theme. Removed 14 Customizer options replaced by style variations." ],
	],
],

[
	'slug' => 'coppice', 'title' => 'Coppice', 'cat' => 'themes',
	'tags' => [ 'performance', 'accessibility', 'theme-json' ],
	'date' => '2026-02-23 09:30:00', 'modified' => '2026-02-23 09:30:00',
	'path' => 'wp-content/themes/coppice/',
	'lede' => 'A theme with <em>no CSS you did not ask for</em> — 4KB, and it still looks like a decision.',
	'excerpt' => 'Minimal-payload theme in under 4KB of CSS. Classless where possible, with everything derived from six custom properties.',
	'version' => '1.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Coppice is an experiment that turned out to be usable: a complete theme in under 4KB of CSS, with no utility classes, no reset beyond box-sizing, and every dimension derived from six custom properties.',
		'Changing one property — the measure — recalculates spacing, heading sizes and the grid, because they are all expressed in terms of it rather than as independent numbers that drift.',
		'It is not for every site. It is for the ones where the content is text and the design budget is honesty.',
	],
	'install' => [
		'Install and activate the theme.',
		'Change the six properties in the style variation editor if you want to.',
		'That is the whole configuration surface.',
	],
	'install_note' => 'No JavaScript at all. Not a reduced amount — none.',
	'faq' => [
		[ 'Is 4KB a real number?', 'Uncompressed, unminified, including comments. The readme shows the measurement.' ],
		[ 'Can I extend it?', 'A child theme with your own CSS. Adding to Coppice defeats the exercise, so I will not be.' ],
	],
	'changelog' => [
		[ '1.3.0', '2026-02-23', "Everything derived from the measure property, so one change rescales the whole design coherently." ],
		[ '1.1.0', '2025-08-26', "Dark scheme added within the budget by expressing colours as relative to two base values." ],
	],
],

[
	'slug' => 'estuary', 'title' => 'Estuary', 'cat' => 'themes',
	'tags' => [ 'media', 'accessibility', 'i18n' ],
	'date' => '2026-01-31 14:15:00', 'modified' => '2026-01-31 14:15:00',
	'path' => 'wp-content/themes/estuary/',
	'lede' => 'A museum and collection theme where an object’s <em>provenance</em> is part of the record.',
	'excerpt' => 'Museum collection theme with structured object records, provenance, credit lines, and IIIF-compatible image display.',
	'version' => '1.6.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A collection record is not a blog post with a photograph. Estuary models accession number, medium, dimensions, date range, credit line and provenance, and displays them in the order curators expect rather than the order a form generated.',
		'Provenance is a sequence of entries with dates and sources, which is the field that takes the most work to record and that every general-purpose theme flattens into a text box.',
		'Images support IIIF where you have a server for it, and fall back to ordinary responsive images where you do not. Deep zoom is optional and loads on demand.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create object records and fill in the collection fields.',
		'Point at a IIIF endpoint under <strong>Appearance → Customize → Images</strong> if you have one.',
	],
	'install_note' => 'Without IIIF everything works; you lose deep zoom and nothing else.',
	'faq' => [
		[ 'Can it export to a collections standard?', 'A CSV mapped to Dublin Core, and a JSON export with the full record. Neither is a substitute for a collections management system.' ],
		[ 'Rights statements?', 'A field using the rightsstatements.org vocabulary, displayed with the object and included in exports.' ],
	],
	'changelog' => [
		[ '1.6.1', '2026-01-31', "Fixed: provenance entries with only a year sorted after entries with a full date in the same year." ],
		[ '1.6.0', '2025-09-05', "IIIF image support with deep zoom, loaded on demand." ],
	],
],

[
	'slug' => 'grange', 'title' => 'Grange', 'cat' => 'themes',
	'tags' => [ 'woocommerce', 'seo', 'i18n' ],
	'date' => '2026-01-14 10:50:00', 'modified' => '2026-01-14 10:50:00',
	'path' => 'wp-content/themes/grange/',
	'lede' => 'A farm shop theme that understands <em>seasonality</em>: what is available now, and what is not until August.',
	'excerpt' => 'Farm and smallholding theme with seasonal availability, collection day handling, and a produce list that changes itself.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A farm shop’s website goes stale in April because someone has to remember to remove the winter vegetables. Grange stores an availability window per product and shows what is in season now, what is coming, and what has finished — without anyone editing anything.',
		'Collection and delivery days are modelled with cut-off times, so an order placed at eleven on Thursday knows whether it makes Friday’s round.',
		'WooCommerce is optional. Without it, the produce list is an honest catalog with a phone number, which is how most of these businesses actually take orders.',
	],
	'install' => [
		'Install and activate the theme.',
		'Add produce with its availability window.',
		'Set collection days and cut-offs under <strong>Appearance → Customize → Collection</strong>.',
	],
	'install_note' => 'Availability windows are month-based and repeat annually, which is how growing seasons work.',
	'faq' => [
		[ 'Does it need WooCommerce?', 'No. Without it you get a catalog and contact details, which many farm shops prefer.' ],
		[ 'Weather-dependent availability?', 'A manual override per item that expires automatically, so a bad week does not become a permanently wrong list.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-01-14', "Manual availability overrides with automatic expiry, for the weeks the weather disagrees with the calendar." ],
		[ '1.2.0', '2025-07-08', "Collection cut-off times, calculated in the shop’s timezone." ],
	],
],

];
