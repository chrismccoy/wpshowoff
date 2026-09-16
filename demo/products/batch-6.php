<?php
/**
 * Demo products, batch 6 — themes.
 */

return [

[
	'slug' => 'bastion', 'title' => 'Bastion', 'cat' => 'themes',
	'tags' => [ 'security', 'accessibility', 'performance' ],
	'date' => '2026-08-10 08:15:00', 'modified' => '2026-08-10 08:15:00',
	'path' => 'wp-content/themes/bastion/',
	'lede' => 'A theme for a site that has to stay up during <em>the week everyone visits it</em>.',
	'excerpt' => 'High-traffic resilience theme: cacheable to the edge, degrades to static, and holds up when the origin is under load.',
	'version' => '1.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Emergency information sites, election results and outage pages share one requirement: they must work on the day the traffic arrives. Bastion is built so every page is fully cacheable — no per-visitor markup, no session-dependent output, nothing that forces a cache to bypass.',
		'Personalised elements are loaded after the fact from a separate endpoint, so the page itself is identical for everyone and can be served from an edge node without ever touching PHP.',
		'The critical layout is 6KB of inline-free CSS in one request. There is no webfont, because a webfont is a single point of failure for legibility on the day it matters.',
	],
	'install' => [
		'Install and activate the theme.',
		'Set your cache headers using the bundled example configuration.',
		'Test with the origin blocked, which the readme walks through.',
	],
	'install_note' => 'The readme includes load-test figures and the configuration that produced them.',
	'faq' => [
		[ 'Logged-in users?', 'The admin bar loads after the page from a separate request, so a logged-in view does not defeat the cache for everyone else.' ],
		[ 'Is it ugly?', 'It is plain. Plain and fast is the brief; there are two style variations and neither is decorative.' ],
	],
	'changelog' => [
		[ '1.6.0', '2026-08-10', "Admin bar deferred to a separate request so logged-in views stay cacheable.\nCritical CSS reduced to 6KB." ],
		[ '1.4.0', '2026-01-11', "Removed the last per-visitor markup: the greeting in the header, which nobody needed." ],
	],
],

[
	'slug' => 'drift', 'title' => 'Drift', 'cat' => 'themes',
	'tags' => [ 'media', 'dark-mode', 'typography' ],
	'date' => '2026-07-27 14:05:00', 'modified' => '2026-07-27 14:05:00',
	'path' => 'wp-content/themes/drift/',
	'lede' => 'A photo essay theme where the text and the images are <em>one piece</em>, not a gallery with captions.',
	'excerpt' => 'Photo essay theme with full-bleed sequences, text that holds its own measure over imagery, and no scroll effects.',
	'version' => '2.2.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A photo essay is a piece of writing with photographs in it, not a gallery with a paragraph at the top. Drift alternates full-bleed image sequences with text set at a normal measure, and the sequence block keeps related frames together across breakpoints.',
		'No parallax, no scroll-triggered fades, no images that assemble themselves as you pass. Every one of those makes a photograph harder to look at, which is a strange thing for a photography theme to do.',
		'Text over an image is only permitted where the block can verify contrast against the actual pixels underneath it, and it refuses where it cannot.',
	],
	'install' => [
		'Install and activate the theme.',
		'Write the essay, then insert <strong>Sequence</strong> blocks between sections.',
		'Choose a scheme, or let it follow the system.',
	],
	'install_note' => 'Sequences hold two to five frames. Past five, it is a gallery and the theme has one of those too.',
	'faq' => [
		[ 'Why no scroll effects?', 'They delay the image, break the back button and fail without JavaScript. There is no version of them I would ship.' ],
		[ 'Text over images?', 'Allowed where measured contrast passes. Where it does not, the block places the text beside the image instead.' ],
	],
	'changelog' => [
		[ '2.2.1', '2026-07-27', "Fixed: sequences of four split three-and-one at one breakpoint instead of two-and-two." ],
		[ '2.2.0', '2026-02-08', "Contrast measurement for text-over-image, sampling the region behind the text rather than the average of the image." ],
	],
],

[
	'slug' => 'fennel', 'title' => 'Fennel', 'cat' => 'themes',
	'tags' => [ 'seo', 'accessibility', 'i18n' ],
	'date' => '2026-07-12 09:50:00', 'modified' => '2026-07-12 09:50:00',
	'path' => 'wp-content/themes/fennel/',
	'lede' => 'A recipe theme where the ingredients <em>stay on screen</em> while you scroll through the method.',
	'excerpt' => 'Recipe theme with structured ingredients and method, sticky ingredients on desktop, scaling, and correct Recipe markup.',
	'version' => '3.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '19,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Cooking from a phone means scrolling between the ingredients and the step that uses them, forty times. Fennel keeps ingredients visible beside the method on wide screens and collapsible-but-pinned on narrow ones.',
		'Quantities are structured, so the scale control genuinely recalculates — including fractions, and including the ones that do not divide evenly, which it renders as the nearest sensible measure rather than 0.667 of an egg.',
		'Recipe structured data is generated from the same fields as the display. There is no separate SEO panel asking you to type the ingredients again.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a recipe and fill in ingredients and method as structured fields.',
		'Everything else — timings, yield, scaling, markup — follows.',
	],
	'install_note' => 'The story above the recipe is optional and collapsed by default. Readers have opinions about this.',
	'faq' => [
		[ 'Metric and imperial?', 'Both, converted from whichever you entered, with a per-reader toggle that persists.' ],
		[ 'Print?', 'A print layout that fits most recipes on one page, with the ingredients and method side by side.' ],
		[ 'Does the story have to be there?', 'No. It is a separate field and can be empty.' ],
	],
	'changelog' => [
		[ '3.1.0', '2026-07-12', "Scaling renders awkward fractions as nearest sensible measures rather than decimals.\nMetric and imperial toggle, persisted per reader." ],
		[ '3.0.0', '2026-01-25', "Ingredients and method became structured fields rather than freeform lists. Existing recipes are parsed on upgrade with a report of anything ambiguous." ],
		[ '2.7.0', '2025-08-02', "Sticky ingredients on wide screens." ],
	],
],

[
	'slug' => 'hollow', 'title' => 'Hollow', 'cat' => 'themes',
	'tags' => [ 'typography', 'accessibility', 'dark-mode' ],
	'date' => '2026-06-30 13:35:00', 'modified' => '2026-06-30 13:35:00',
	'path' => 'wp-content/themes/hollow/',
	'lede' => 'A fiction theme with <em>chapter navigation that remembers where you were</em>.',
	'excerpt' => 'Serial fiction theme: chapters as a hierarchy, reading position saved locally, and typography set for hours rather than minutes.',
	'version' => '1.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Serial fiction is read across weeks, in chapters, usually on a phone at night. Hollow saves the reading position locally and offers to resume, keeps chapter navigation at both ends of every chapter, and defaults to a dark scheme after sunset in the reader’s own timezone.',
		'Chapters are a hierarchy under a work, so a story with parts and chapters navigates correctly and an index page generates itself.',
		'Type is set for long sessions: a slightly larger base size, generous leading, and a maximum line length that stays comfortable at 200% zoom.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a work, then chapters as child pages.',
		'The index, navigation and resume prompt generate themselves.',
	],
	'install_note' => 'Reading position is stored in the browser, not on the server. No account, no tracking.',
	'faq' => [
		[ 'Does resume work across devices?', 'No, deliberately. Syncing it would mean accounts and storing what people read.' ],
		[ 'Content warnings?', 'A per-chapter field displayed above the chapter, collapsible, and included in the index.' ],
	],
	'changelog' => [
		[ '1.5.0', '2026-06-30', "Scheme follows local sunset rather than a fixed hour.\nContent warnings surfaced in the chapter index." ],
		[ '1.3.0', '2025-12-18', "Reading position and resume prompt, stored locally." ],
	],
],

[
	'slug' => 'isthmus', 'title' => 'Isthmus', 'cat' => 'themes',
	'tags' => [ 'i18n', 'accessibility', 'seo' ],
	'date' => '2026-06-16 10:25:00', 'modified' => '2026-06-16 10:25:00',
	'path' => 'wp-content/themes/isthmus/',
	'lede' => 'A multilingual theme where switching language <em>keeps you on the same page</em>.',
	'excerpt' => 'Multilingual-first theme: language switcher that maps to translations, RTL throughout, and layouts tested in six scripts.',
	'version' => '2.0.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Most language switchers send you to the front page in the new language, which is the single most common multilingual failure and it happens because the theme did not ask the translation plugin for the equivalent URL. Isthmus does, and falls back to the front page only when no translation exists — telling the reader that is what happened.',
		'RTL is not a stylesheet bolted on at the end. Layouts use logical properties throughout, so Arabic and Hebrew are the same code path rather than a mirrored copy that drifts.',
		'Everything is tested in six scripts including ones with tall ascenders and ones with no word spacing, which is where fixed line heights and text truncation break.',
	],
	'install' => [
		'Install your translation plugin and configure your languages.',
		'Install and activate the theme.',
		'Place the language switcher. It works with three plugins and with core’s locale switching.',
	],
	'install_note' => 'It supports translation plugins rather than replacing one. Translating content is their job.',
	'faq' => [
		[ 'Which plugins?', 'The three common ones, through an adapter layer. Adding a fourth is a file.' ],
		[ 'What if a page has no translation?', 'The switcher says so and offers the front page, rather than silently going there.' ],
	],
	'changelog' => [
		[ '2.0.0', '2026-06-16', "Rewritten with logical properties throughout. RTL is now the same code path rather than a mirrored stylesheet.\nSwitcher maps to the equivalent translated URL.\nMinimum WordPress is now 6.4." ],
		[ '1.8.0', '2025-11-05', "Line heights unset for scripts with tall ascenders, fixing clipped Devanagari and Thai." ],
	],
],

[
	'slug' => 'juniper', 'title' => 'Juniper', 'cat' => 'themes',
	'tags' => [ 'woocommerce', 'performance', 'breaking' ],
	'date' => '2026-06-01 15:05:00', 'modified' => '2026-06-01 15:05:00',
	'path' => 'wp-content/themes/juniper/',
	'lede' => 'A shop theme whose product page loads in <em>one request</em> and whose cart never lies about stock.',
	'excerpt' => 'WooCommerce theme built for speed and honesty: server-rendered product pages, real stock states, no upsell carousels.',
	'version' => '4.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '13,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A product page that needs six AJAX requests to show a price is a product page that shows the wrong price to anyone on a slow connection. Juniper renders variations, stock and pricing server-side, so what arrives is correct and complete.',
		'Stock states are specific: in stock, low stock with a number, on backorder with a date, out of stock with a notify option. "Available" covering all four is how a customer orders something that ships in March.',
		'No upsell carousel, no countdown timer, no fake scarcity. Related products are a plain grid below the fold and can be turned off.',
	],
	'install' => [
		'Install WooCommerce, then install and activate the theme.',
		'Pick a style variation.',
		'Review the stock display settings, which are more granular than the defaults.',
	],
	'install_note' => 'Checkout uses WooCommerce’s own templates, styled. Overriding checkout markup is how themes break stores on update.',
	'faq' => [
		[ 'Blocks or shortcode checkout?', 'Both are styled. The readme recommends blocks and says why.' ],
		[ 'Variable products with many variations?', 'Tested to 400 variations on one product. Rendering stays server-side; the selector paginates.' ],
	],
	'changelog' => [
		[ '4.3.0', '2026-06-01', "Backorder dates shown on the product page and in the cart.\nVariation selector paginates past 60 variations rather than rendering all of them." ],
		[ '4.0.0', '2025-10-20', "Product pages rendered server-side. The AJAX variation form is gone.\nRemoved the upsell carousel entirely." ],
		[ '3.8.0', '2025-05-16', "Granular stock states replacing the single availability string." ],
	],
],

[
	'slug' => 'knoll', 'title' => 'Knoll', 'cat' => 'themes',
	'tags' => [ 'patterns', 'accessibility', 'theme-json' ],
	'date' => '2026-05-19 11:10:00', 'modified' => '2026-05-19 11:10:00',
	'path' => 'wp-content/themes/knoll/',
	'lede' => 'A school theme built for the four things parents actually visit for, and <em>nothing else on the front page</em>.',
	'excerpt' => 'School and college theme: term dates, closures, newsletters and contact, with a front page that puts those first.',
	'version' => '2.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Parents visit a school website for term dates, closures, the newsletter and a phone number. Knoll’s front page is those four, above the fold, on a phone — and the closure banner is prominent enough to be seen at seven in the morning in the snow.',
		'Term dates are structured and generate an academic-year calendar, an ics feed and a "next holiday" line without anyone maintaining three copies.',
		'Newsletters are posts with attachments, archived by year, searchable — rather than a folder of PDFs with names like newsletter-final-v2.pdf.',
	],
	'install' => [
		'Install and activate the theme.',
		'Enter your term dates for the year.',
		'Set up the closure banner. It is empty and hidden until you use it.',
	],
	'install_note' => 'The closure banner has an expiry so nobody has to remember to take it down.',
	'faq' => [
		[ 'Multi-academy trusts?', 'One site per school, or a multisite. A single site covering four schools produces four confusing calendars.' ],
		[ 'Staff logins?', 'Standard WordPress roles. A staff area is a plugin decision.' ],
	],
	'changelog' => [
		[ '2.4.0', '2026-05-19', "Closure banner with automatic expiry.\nTerm dates generate an ics feed." ],
		[ '2.2.0', '2025-12-04', "Newsletter archive with search, replacing the file list." ],
	],
],

[
	'slug' => 'larkspur', 'title' => 'Larkspur', 'cat' => 'themes',
	'tags' => [ 'media', 'accessibility', 'patterns' ],
	'date' => '2026-05-06 09:20:00', 'modified' => '2026-05-06 09:20:00',
	'path' => 'wp-content/themes/larkspur/',
	'lede' => 'A wedding and event theme without <em>a countdown timer or a background video</em>.',
	'excerpt' => 'Wedding and celebration theme: schedule, travel, RSVP link and a gallery, in a design that will not embarrass anyone in ten years.',
	'version' => '1.7.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,500+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Wedding themes date faster than any other category because they chase a trend that lasts eighteen months. Larkspur is typographic, restrained, and built to be readable by guests aged eight to eighty on whatever phone they own.',
		'The schedule block handles the day properly — times, places, and what to do between them — and the travel block gives addresses as text as well as maps, because that is what gets forwarded in a message.',
		'RSVP links out to whatever you are using. No form, no guest database, no plugin holding your friends’ dietary requirements after the day.',
	],
	'install' => [
		'Install and activate the theme.',
		'Build the day with the <strong>Schedule</strong> pattern.',
		'Point the RSVP button wherever you are collecting replies.',
	],
	'install_note' => 'Password protection on the whole site is one setting, for the ones that should not be public.',
	'faq' => [
		[ 'Is there an RSVP form?', 'No. It links out. A theme holding personal data about a hundred guests is a liability you do not need.' ],
		[ 'Can I password-protect it?', 'Yes, site-wide with one setting, or per page with core’s own protection.' ],
	],
	'changelog' => [
		[ '1.7.0', '2026-05-06', "Travel block shows text addresses alongside maps.\nSite-wide password protection as a single setting." ],
		[ '1.5.0', '2025-11-12', "Removed the countdown pattern. It was the most-used and the worst." ],
	],
],

[
	'slug' => 'moraine', 'title' => 'Moraine', 'cat' => 'themes',
	'tags' => [ 'performance', 'seo', 'typography' ],
	'date' => '2026-04-22 12:50:00', 'modified' => '2026-04-22 12:50:00',
	'path' => 'wp-content/themes/moraine/',
	'lede' => 'A consultancy theme where the case studies have <em>numbers in them</em>.',
	'excerpt' => 'Professional services theme with structured case studies, sector taxonomy, and team pages that stay current.',
	'version' => '2.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A consultancy site lives or dies on its case studies, and most are three paragraphs with no client, no number and no date. Moraine’s case study layout has fields for sector, duration, outcome and a measurable result — and looks incomplete without them, which is the point.',
		'Sectors and services are taxonomies that cross-reference, so a visitor can find "what have you done in logistics" without anyone building a landing page for it.',
		'Team pages pull from user profiles, so someone leaving is one change rather than five pages and a footer.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create your services and sectors as taxonomies.',
		'Write case studies. Fill in the result field.',
	],
	'install_note' => 'Anonymous case studies are supported — sector and size instead of a client name.',
	'faq' => [
		[ 'What if we cannot name clients?', 'A field for anonymised description that the layout treats as first-class rather than as a gap.' ],
		[ 'Do team pages need accounts?', 'They read user profiles, so yes for editable ones. Static team members can be posts instead.' ],
	],
	'changelog' => [
		[ '2.1.0', '2026-04-22', "Anonymised case studies as a first-class layout.\nSector and service cross-referencing archives." ],
		[ '2.0.0', '2025-10-13', "Case studies became structured. Freeform ones from 1.x are kept and flagged for completion." ],
	],
],

[
	'slug' => 'nettle', 'title' => 'Nettle', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'i18n', 'privacy' ],
	'date' => '2026-04-08 14:35:00', 'modified' => '2026-04-08 14:35:00',
	'path' => 'wp-content/themes/nettle/',
	'lede' => 'A theme for support and advice organisations, with a <em>quick exit</em> that actually works.',
	'excerpt' => 'Support service theme with a working quick-exit control, plain-language layouts, and no third-party requests at all.',
	'version' => '1.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Organisations supporting people in danger need a quick exit that leaves no trace. Most implementations set <code>location.href</code> and leave the page in history. Nettle’s replaces the current entry, opens a neutral page, and is reachable by keyboard and by the Escape key pressed twice.',
		'It makes no third-party requests of any kind — no fonts, no maps, no analytics — so a browsing session leaves nothing in a DNS log that names the organisation.',
		'Content layouts are built for plain language: short measure, clear headings, a "get help now" band that stays reachable, and nothing that requires reading three paragraphs to find a phone number.',
	],
	'install' => [
		'Install and activate the theme.',
		'Set your exit destination and your help contacts.',
		'Read the safety notes in the readme. They are short and they matter.',
	],
	'install_note' => 'The quick exit cannot clear browser history. The readme says so plainly and explains what it does do.',
	'faq' => [
		[ 'Does the quick exit clear history?', 'It replaces the current entry so the back button does not return. It cannot clear history — no website can — and the theme does not claim otherwise.' ],
		[ 'Can I add analytics?', 'You can. Consider carefully what a DNS log on a shared device reveals about who visited this site.' ],
	],
	'changelog' => [
		[ '1.3.0', '2026-04-08', "Quick exit replaces the history entry rather than appending, and responds to Escape pressed twice.\nRemoved the last external request, a font preconnect." ],
		[ '1.1.0', '2025-10-01', "Plain-language layouts reviewed with two advice organisations." ],
	],
],

[
	'slug' => 'oriel', 'title' => 'Oriel', 'cat' => 'themes',
	'tags' => [ 'media', 'patterns', 'seo' ],
	'date' => '2026-03-25 10:45:00', 'modified' => '2026-03-25 10:45:00',
	'path' => 'wp-content/themes/oriel/',
	'lede' => 'An architecture practice theme where a project has <em>a client, a date and a photographer credit</em>.',
	'excerpt' => 'Architecture and design practice theme with structured project records, drawing support, and correct photography credits.',
	'version' => '1.9.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,500+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Practices lose work because their site shows twelve photographs and does not say what the building is, when it was completed, or who the client was. Oriel’s project record has those fields and displays them beside the first image.',
		'Drawings are handled differently from photographs: line work on a light ground, zoomable, and never cropped to a card ratio that cuts off a section.',
		'Photographer credits are a required field on project images, displayed with the image and included in the structured data. Practices get sued over this and themes ignore it.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create projects and complete the record fields.',
		'Mark drawings as drawings so they get the drawing treatment.',
	],
	'install_note' => 'A project image without a credit shows a visible reminder to editors and nothing to visitors.',
	'faq' => [
		[ 'Can I hide client names?', 'Per project, with the rest of the record still displayed.' ],
		[ 'Large drawing files?', 'Deep zoom for images over 4000px, loaded on demand.' ],
	],
	'changelog' => [
		[ '1.9.0', '2026-03-25', "Photographer credit required on project images, with an editor-only reminder when missing.\nDrawing treatment separated from photography." ],
		[ '1.6.0', '2025-09-29', "Structured project records replacing freeform galleries." ],
	],
],

[
	'slug' => 'purlin', 'title' => 'Purlin', 'cat' => 'themes',
	'tags' => [ 'block-editor', 'patterns', 'tooling' ],
	'date' => '2026-03-11 13:05:00', 'modified' => '2026-03-11 13:05:00',
	'path' => 'wp-content/themes/purlin/',
	'lede' => 'A theme that is <em>mostly patterns</em>, so the design system lives where editors can see it.',
	'excerpt' => 'Pattern-led theme with a documented pattern library, section-level style controls, and a preview page for the whole system.',
	'version' => '2.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A design system that lives in a separate documentation site drifts from the site it documents within a quarter. Purlin ships a pattern library page rendered from the actual registered patterns, so what is documented is what exists, by construction.',
		'Every pattern is named for what it does — "three services with icons" rather than "Section 4" — which is the difference between an editor finding the right one and inserting the first one.',
		'Section-level style controls let an editor change a band’s emphasis without opening a colour picker, so a page stays inside the system while still being theirs.',
	],
	'install' => [
		'Install and activate the theme.',
		'Open the <strong>Pattern Library</strong> page it creates.',
		'Build pages from patterns rather than from blank blocks.',
	],
	'install_note' => 'The library page regenerates from registered patterns, so a pattern you add appears without editing it.',
	'faq' => [
		[ 'Can I add my own patterns?', 'Yes, from a child theme, and they appear in the library automatically.' ],
		[ 'Is the library page public?', 'It is private by default and can be published if you want it as documentation.' ],
	],
	'changelog' => [
		[ '2.5.0', '2026-03-11', "Pattern library page generated from registered patterns rather than maintained by hand.\nSection-level emphasis controls." ],
		[ '2.2.0', '2025-08-25', "Patterns renamed for what they do rather than where they sat on the mockup." ],
	],
],

[
	'slug' => 'ridgeway', 'title' => 'Ridgeway', 'cat' => 'themes',
	'tags' => [ 'performance', 'accessibility', 'media' ],
	'date' => '2026-02-20 11:35:00', 'modified' => '2026-02-20 11:35:00',
	'path' => 'wp-content/themes/ridgeway/',
	'lede' => 'A trail and route theme with elevation profiles that are <em>SVG, not a canvas</em>.',
	'excerpt' => 'Walking and cycling route theme with GPX support, server-rendered elevation profiles, and offline-friendly route cards.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Route pages are read on a phone in a field with one bar of signal. Ridgeway renders elevation profiles as inline SVG on the server, keeps the route summary at the top as plain text, and makes the whole page work without a map tile ever loading.',
		'GPX files produce distance, ascent, and the profile automatically. The file stays downloadable, because that is what people actually want.',
		'Route cards print to one page including the profile and the summary, which is the offline backup that matters when the phone dies.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create a route and upload its GPX.',
		'Everything else is derived.',
	],
	'install_note' => 'Maps are optional and click-to-load. Nothing about the route page depends on them.',
	'faq' => [
		[ 'Which GPX flavours?', 'Tracks and routes, from the six common devices and apps. Malformed files are reported rather than silently half-parsed.' ],
		[ 'Elevation accuracy?', 'Taken from the file. If the device recorded barometric altitude the profile says so, because GPS elevation and barometric elevation disagree by tens of metres.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-02-20', "Elevation source noted on the profile, since GPS and barometric readings differ materially.\nOne-page print layout for route cards." ],
		[ '1.2.0', '2025-09-02', "Server-rendered SVG profiles replacing the canvas chart." ],
	],
],

[
	'slug' => 'sedge', 'title' => 'Sedge', 'cat' => 'themes',
	'tags' => [ 'accessibility', 'editorial', 'i18n' ],
	'date' => '2026-01-27 15:25:00', 'modified' => '2026-01-27 15:25:00',
	'path' => 'wp-content/themes/sedge/',
	'lede' => 'An interview and oral history theme where the <em>transcript is the article</em>.',
	'excerpt' => 'Interview theme with speaker-attributed transcripts, audio sync, and pull quotes drawn from the transcript itself.',
	'version' => '1.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '1,700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Interview transcripts formatted as ordinary paragraphs lose the thing that makes them readable: who is speaking. Sedge’s transcript block attributes every passage to a speaker, styles the interviewer differently from the subject, and keeps attribution visible when a passage runs long.',
		'Pull quotes are selected from the transcript rather than retyped, so they cannot drift from what was said — and they link back to their place in the conversation.',
		'Where audio exists, passages carry timestamps and clicking one seeks the player. Where it does not, the transcript is unchanged.',
	],
	'install' => [
		'Install and activate the theme.',
		'Create an interview and add speakers.',
		'Paste the transcript into the <strong>Transcript</strong> block and attribute the passages.',
	],
	'install_note' => 'Speakers are a taxonomy, so a recurring interviewee has an archive across years.',
	'faq' => [
		[ 'Does it transcribe?', 'No. It formats what you have. Transcription is a service, not a theme feature.' ],
		[ 'Multiple speakers?', 'Any number, each styled distinctly and listed at the top of the piece.' ],
	],
	'changelog' => [
		[ '1.2.0', '2026-01-27', "Pull quotes selected from the transcript, linked back to their position.\nSpeaker attribution repeats on long passages." ],
		[ '1.0.0', '2025-08-16', "First release." ],
	],
],

];
