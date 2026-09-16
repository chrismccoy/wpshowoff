<?php
/**
 * Demo products, batch 7 — plugins.
 */

return [

[
	'slug' => 'osier', 'title' => 'Osier', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'patterns', 'admin-ui' ],
	'date' => '2026-08-07 10:10:00', 'modified' => '2026-08-07 10:10:00',
	'path' => 'wp-content/plugins/osier/osier.php',
	'lede' => 'Lock the parts of a pattern that must not change, and <em>leave the rest editable</em>.',
	'excerpt' => 'Granular block locking: lock structure while leaving content editable, per pattern and per role.',
	'version' => '1.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '7,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Core block locking is all or nothing per block, which means a locked layout is also an uneditable one. Osier separates the two: an editor can rewrite the heading and swap the image, and cannot delete the container or change its alignment.',
		'Rules are attached to patterns rather than to individual blocks, so a pattern inserted next month inherits them without anyone remembering.',
		'Locks are per role. An administrator gets an unlock affordance and a warning; an author does not see the option at all, which is kinder than showing a control that fails.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open a pattern in the editor and set which parts are structural.',
		'Assign the rule to roles under <strong>Settings → Editing</strong>.',
	],
	'install_note' => 'Locks are editor affordances, not security. Anyone with the capability to edit can still edit via the API, and the readme says so.',
	'faq' => [
		[ 'Is this security?', 'No. It prevents accidents. Someone determined can still change anything they have permission to change.' ],
		[ 'Synced patterns?', 'Supported, with the lock rules travelling with the pattern.' ],
	],
	'changelog' => [
		[ '1.6.0', '2026-08-07', "Rules attach to patterns rather than block instances, so newly inserted copies inherit them.\nPer-role application." ],
		[ '1.3.0', '2026-01-16', "Structure and content locks separated." ],
	],
],

[
	'slug' => 'pennant', 'title' => 'Pennant', 'cat' => 'plugins',
	'tags' => [ 'tooling', 'rest-api', 'caching' ],
	'date' => '2026-07-23 13:50:00', 'modified' => '2026-07-23 13:50:00',
	'path' => 'wp-content/plugins/pennant/pennant.php',
	'lede' => 'Feature flags for WordPress, evaluated <em>server-side</em> and safe to cache.',
	'excerpt' => 'Feature flags with percentage rollout, role targeting, and a kill switch that takes effect without a deploy.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Shipping a risky change behind a flag turns a rollback into a toggle. Pennant evaluates flags in PHP, supports percentage rollouts and role targeting, and exposes each flag’s state to the block editor so a feature can be previewed before it is on.',
		'Flag state is cached in the object cache with a short TTL, so evaluating twenty flags on a page costs one lookup rather than twenty option reads.',
		'Every flag has a kill switch that bypasses the cache entirely, because the one time you need a flag off immediately is the one time you cannot wait for a TTL.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Define flags under <strong>Tools → Flags</strong>, or in a config file for version control.',
		'Guard your code with <code>pennant( \'flag-name\' )</code>.',
	],
	'install_note' => 'Percentage rollouts vary the page, so add the flag state to your cache key. The readme shows how for four caches.',
	'faq' => [
		[ 'Client-side flags?', 'Exposed to the editor and to a REST endpoint. Evaluation stays on the server so a flag cannot be flipped from a console.' ],
		[ 'Stale flags?', 'A report lists flags not evaluated in 90 days, which is how you find the ones to delete.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-07-23', "Kill switch bypassing the cache.\nStale flag report." ],
		[ '1.2.0', '2026-02-26', "Percentage rollouts with a stable per-visitor assignment." ],
	],
],

[
	'slug' => 'quoin', 'title' => 'Quoin', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'accessibility', 'breaking' ],
	'date' => '2026-07-06 09:30:00', 'modified' => '2026-07-06 09:30:00',
	'path' => 'wp-content/plugins/quoin/quoin.php',
	'lede' => 'Catches the editorial mistakes <em>before</em> the post is published: empty links, skipped headings, missing alt text.',
	'excerpt' => 'Pre-publish content checks for accessibility and editorial quality, run in the editor with a link to each problem.',
	'version' => '2.0.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '11,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Accessibility problems are cheapest to fix in the editor and most expensive to fix in an audit. Quoin runs a set of checks in the pre-publish panel — heading order, alt text, link text, table headers, contrast on inline styles — and links each finding to the block that caused it.',
		'Findings are advisory, not blocking. A check that prevents publishing gets disabled within a week by someone on a deadline, and then nothing is checked at all.',
		'Checks are individually switchable and each one explains what it is checking and why, in a sentence, where the finding appears.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Publish something. The panel appears before you confirm.',
		'Switch off any check that does not apply to you under <strong>Settings → Writing</strong>.',
	],
	'install_note' => 'Nothing is blocked. Every finding is a link to the block, which is what makes it get fixed.',
	'faq' => [
		[ 'Can I make checks blocking?', 'One setting, per check, off by default. Consider what happens on a deadline before you use it.' ],
		[ 'Does it check the whole site?', 'A bulk scan exists under Tools, which is how you find out how far behind you are.' ],
	],
	'changelog' => [
		[ '2.0.0', '2026-07-06', "Bulk site scan.\nEvery finding now links to the offending block rather than describing where it is.\nMinimum WordPress is now 6.4." ],
		[ '1.7.0', '2026-01-12', "Table header and contrast checks." ],
		[ '1.4.0', '2025-07-28', "Heading order check, the one that finds the most and is the least known." ],
	],
],

[
	'slug' => 'rasp', 'title' => 'Rasp', 'cat' => 'plugins',
	'tags' => [ 'migration', 'security', 'wp-cli' ],
	'date' => '2026-06-19 12:25:00', 'modified' => '2026-06-19 12:25:00',
	'path' => 'wp-content/plugins/rasp/rasp.php',
	'lede' => 'Clean the HTML that arrived with your imported content, <em>with a preview of every change</em>.',
	'excerpt' => 'Bulk HTML cleanup for imported content: strips editor cruft, converts to blocks, and previews every change before applying.',
	'version' => '1.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Content imported from an old CMS arrives full of inline styles, nested font tags, empty paragraphs and spans that carried a class from a stylesheet nobody has. Rasp finds these across the whole site, shows you a diff, and applies the fix only where you accept it.',
		'It also converts classic HTML into blocks — properly, matching structure to core blocks rather than dropping everything into one HTML block, which is what the automatic conversion does.',
		'Every change is stored as a revision, so a bulk operation across nine thousand posts is undoable post by post.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Run <code>wp rasp analyse</code> to see what your content contains.',
		'Preview and apply rules under <strong>Tools → Rasp</strong>.',
	],
	'install_note' => 'Take a backup anyway. The revisions make it undoable, not risk-free.',
	'faq' => [
		[ 'Will it break my layout?', 'The preview shows before and after for every affected post. Nothing applies without acceptance.' ],
		[ 'Shortcodes?', 'Left alone unless you write a rule. Shortcodes from a removed plugin are reported so you know they are there.' ],
	],
	'changelog' => [
		[ '1.5.0', '2026-06-19', "Structural block conversion, mapping headings, lists and tables to core blocks rather than one HTML block." ],
		[ '1.3.0', '2025-12-27', "Every change stored as a revision, making bulk operations reversible per post." ],
	],
],

[
	'slug' => 'scrivener', 'title' => 'Scrivener', 'cat' => 'plugins',
	'tags' => [ 'editorial', 'admin-ui', 'privacy' ],
	'date' => '2026-06-02 14:45:00', 'modified' => '2026-06-02 14:45:00',
	'path' => 'wp-content/plugins/scrivener/scrivener.php',
	'lede' => 'Writing statistics for a site, without <em>measuring the people who write</em>.',
	'excerpt' => 'Publication statistics: output over time, length distribution, topic coverage and gaps. Aggregate, never per author.',
	'version' => '0.8.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,700+', 'license' => 'GPL-2.0+', 'beta' => true,
	'desc' => [
		'Editorial dashboards that rank writers by word count produce worse writing quickly. Scrivener reports on the publication rather than the people: what got covered, what did not, how length has drifted, and which topics have gone quiet.',
		'The most useful view is coverage gaps — categories with nothing new in six months — which is the question an editor actually has and which no analytics tool answers.',
		'There is no per-author leaderboard and there is no setting to enable one. That is a product decision, not an oversight.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Dashboard → Publication</strong>.',
		'There is nothing to configure.',
	],
	'install_note' => 'All figures are derived from published content at request time. Nothing extra is stored.',
	'faq' => [
		[ 'Can I see per-author output?', 'No. WordPress already shows post counts per user if you need that; this tool will not rank them.' ],
		[ 'Does it need analytics?', 'No. It reports on what you published, not on what was read.' ],
	],
	'changelog' => [
		[ '0.8.0', '2026-06-02', "Coverage gap view, listing categories with no recent publication.\nLength distribution rather than an average, which was hiding the shape." ],
		[ '1.0.0', '2026-01-05', "First release." ],
	],
],

[
	'slug' => 'tenon', 'title' => 'Tenon', 'cat' => 'plugins',
	'tags' => [ 'seo', 'accessibility', 'block-editor' ],
	'date' => '2026-05-23 10:20:00', 'modified' => '2026-05-23 10:20:00',
	'path' => 'wp-content/plugins/tenon/tenon.php',
	'lede' => 'Heading anchors that are <em>stable</em>, so a link to a section still works after an edit.',
	'excerpt' => 'Manages heading anchors: generates them once, keeps them stable through edits, and redirects old ones when they must change.',
	'version' => '1.3.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '8,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Auto-generated heading anchors derive from the heading text, so editing "Installation" to "Installing it" silently breaks every link anyone made to that section. Tenon generates an anchor once, stores it, and keeps it when the text changes.',
		'Where an anchor genuinely must change, it records the old one and adds a client-side redirect on the page, so an old link still lands in the right place.',
		'It also copies a section link to the clipboard from a control beside each heading, which is the feature that makes deep links get used at all.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Anchors are generated for headings without one as posts are saved.',
		'Existing posts: run <code>wp tenon anchor --all</code>.',
	],
	'install_note' => 'Existing manual anchors are never touched.',
	'faq' => [
		[ 'Does it change my content?', 'It adds an id to headings that had none. Headings you anchored yourself are left alone.' ],
		[ 'Redirects?', 'A small script maps old anchors to new ones on the page. There is no server-side redirect, because fragments never reach the server.' ],
	],
	'changelog' => [
		[ '1.3.1', '2026-05-23', "Fixed: anchors were regenerated when a heading level changed, breaking links for a level change that did not touch the text." ],
		[ '1.3.0', '2025-12-20', "Old-anchor mapping with an on-page redirect." ],
	],
],

[
	'slug' => 'umber', 'title' => 'Umber', 'cat' => 'plugins',
	'tags' => [ 'media', 'accessibility', 'theme-json' ],
	'date' => '2026-05-10 15:55:00', 'modified' => '2026-05-10 15:55:00',
	'path' => 'wp-content/plugins/umber/umber.php',
	'lede' => 'Pull a palette out of an image, and <em>check it before you use it</em>.',
	'excerpt' => 'Extracts colour palettes from images and validates every pairing for contrast before offering it.',
	'version' => '1.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Palette extractors produce five beautiful colours, three of which cannot legally be used as text on the other two. Umber extracts, then tests every pairing, and labels which combinations pass AA, AAA, or neither.',
		'The palette can be written straight into a theme’s <code>theme.json</code> as a colour preset, with the passing pairs documented alongside so nobody has to rediscover them.',
		'Extraction runs on the server with no external service, on any image already in the media library.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open an image in the media library and press <strong>Extract palette</strong>.',
		'Export the passing colours to theme.json, or copy them.',
	],
	'install_note' => 'Contrast is calculated against the actual extracted values, not against rounded hex approximations.',
	'faq' => [
		[ 'How many colours?', 'Between three and eight, chosen by clustering rather than a fixed count, because some images do not have five colours in them.' ],
		[ 'Colour blindness?', 'Each palette is previewed under three common simulations, which frequently rules out a pairing that passed contrast.' ],
	],
	'changelog' => [
		[ '1.2.0', '2026-05-10', "Colour blindness simulations for each palette.\nExport to theme.json presets with the passing pairs documented." ],
		[ '1.0.0', '2025-11-17', "First release." ],
	],
],

[
	'slug' => 'verso', 'title' => 'Verso', 'cat' => 'plugins',
	'tags' => [ 'i18n', 'accessibility', 'tooling' ],
	'date' => '2026-04-24 09:10:00', 'modified' => '2026-04-24 09:10:00',
	'path' => 'wp-content/plugins/verso/verso.php',
	'lede' => 'Test your site in RTL and in long-word languages <em>without installing a translation</em>.',
	'excerpt' => 'Development tool that renders the site in RTL and with pseudo-localised strings, to find layout breakage before translators do.',
	'version' => '1.0.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Layout breaks in translation for two reasons: direction and length. Verso lets you see both without setting up a translated site — a toggle renders RTL, and another pseudo-localises every string by expanding it 40% and adding accents, which is what German and Finnish do to a button.',
		'Pseudo-localised strings stay readable in English, so you can see that a layout broke and still tell what the control was.',
		'It is a development tool. It refuses to run on a site where <code>WP_ENVIRONMENT_TYPE</code> is production unless you add a constant, and it says so on activation.',
	],
	'install' => [
		'Install and activate the plugin on a development environment.',
		'Toggle RTL or pseudo-localisation from the admin bar.',
		'Fix what breaks.',
	],
	'install_note' => 'Will not run on production without an explicit constant. This is a guardrail, not an inconvenience.',
	'faq' => [
		[ 'Does it translate anything?', 'No. It simulates the shape of translation so you can find layout problems early.' ],
		[ 'Which scripts for RTL?', 'It renders the direction, not the script. Combine with a real translation for final checks.' ],
	],
	'changelog' => [
		[ '1.0.2', '2026-04-24', "Fixed: pseudo-localisation applied to translator comments as well as strings, which made the editor unreadable." ],
		[ '1.0.0', '2025-12-15', "First release." ],
	],
],

[
	'slug' => 'withy', 'title' => 'Withy', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'caching', 'privacy' ],
	'date' => '2026-04-11 13:35:00', 'modified' => '2026-04-11 13:35:00',
	'path' => 'wp-content/plugins/withy/withy.php',
	'lede' => 'Show a block to some readers and not others, <em>without making every page uncacheable</em>.',
	'excerpt' => 'Conditional block display by role, login state or referrer, with a cache strategy that does not defeat page caching.',
	'version' => '2.0.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '9,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Conditional display plugins evaluate per visitor and turn every page into a cache miss. Withy separates conditions into two kinds: coarse ones that produce a handful of cache variants, and per-visitor ones that are rendered client-side from a small endpoint.',
		'It tells you which kind each rule is as you build it, so you find out that "show to logged-in users" is cheap and "show to users who bought something" is not, before you ship it.',
		'Hidden blocks are absent from the markup rather than hidden with CSS, so nothing leaks to a reader who was not meant to see it.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Select a block and set a condition in the sidebar.',
		'Read the caching note the rule gives you.',
	],
	'install_note' => 'Coarse rules need a vary rule on your cache. The readme covers four.',
	'faq' => [
		[ 'Is hidden content really hidden?', 'It is not rendered. There is nothing in the HTML to reveal with dev tools.' ],
		[ 'Per-visitor rules without JavaScript?', 'They render nothing, which is the safe failure. The rule builder says so when you pick one.' ],
	],
	'changelog' => [
		[ '2.0.1', '2026-04-11', "Fixed: coarse rules on a page with a per-visitor rule fell back to per-visitor evaluation for the whole page." ],
		[ '2.0.0', '2025-10-23', "Rules split into coarse and per-visitor with explicit caching guidance.\nHidden blocks are no longer rendered and hidden with CSS." ],
	],
],

[
	'slug' => 'xebec', 'title' => 'Xebec', 'cat' => 'plugins',
	'tags' => [ 'rest-api', 'caching', 'performance' ],
	'date' => '2026-03-27 11:00:00', 'modified' => '2026-03-27 11:00:00',
	'path' => 'wp-content/plugins/xebec/xebec.php',
	'lede' => 'Cache REST responses, and <em>invalidate them correctly</em>, which is the hard half.',
	'excerpt' => 'REST API response caching with dependency-based invalidation, per-route TTLs, and a hit-rate report.',
	'version' => '1.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,500+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A headless front end hits the REST API hundreds of times a minute for content that changes weekly. Xebec caches responses and — the part that makes it usable — tracks which posts and terms each response touched, so publishing invalidates exactly the responses affected.',
		'Authenticated requests are never cached unless a route explicitly opts in, because a cached authenticated response served to the wrong user is the worst bug in this category.',
		'The report shows hit rate and mean saved time per route, which is how you find out that one collection endpoint is 90% of your traffic and has a 4% hit rate because of a cache-busting query parameter.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Enable caching for the routes you want under <strong>Tools → REST Cache</strong>.',
		'Read the hit-rate report after a day.',
	],
	'install_note' => 'Nothing is cached until you enable a route. There is no default-on behaviour.',
	'faq' => [
		[ 'Authenticated requests?', 'Not cached unless a route opts in explicitly, and the setting explains the risk.' ],
		[ 'Does it need Redis?', 'It uses the object cache if one is present and a database table otherwise. Both work; one is faster.' ],
	],
	'changelog' => [
		[ '1.6.0', '2026-03-27', "Dependency tracking, so publishing a post invalidates only the responses that included it.\nPer-route hit-rate report." ],
		[ '1.3.0', '2025-09-16', "Authenticated requests excluded by default." ],
	],
],

[
	'slug' => 'yardarm', 'title' => 'Yardarm', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'performance', 'multisite' ],
	'date' => '2026-03-04 14:15:00', 'modified' => '2026-03-04 14:15:00',
	'path' => 'wp-content/plugins/yardarm/yardarm.php',
	'lede' => 'Take back the admin bar and the dashboard from <em>every plugin that put something there</em>.',
	'excerpt' => 'Admin bar and dashboard cleanup: remove items per role, reorder what is left, and see what each one costs.',
	'version' => '2.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '20,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'By plugin fourteen the admin bar has nine items nobody uses and the dashboard has six widgets that each make an HTTP request on load. Yardarm lists everything, says which plugin added it, and lets you remove or reorder per role.',
		'It measures what each dashboard widget costs in requests and milliseconds, so removing the two slowest is an informed decision rather than a guess.',
		'Removals are per role, so an administrator can keep the update nag that an author should never see.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Settings → Admin Bar</strong> and look at the cost column.',
		'Remove per role.',
	],
	'install_note' => 'Nothing is removed by default. The first screen is a report, not a set of changes.',
	'faq' => [
		[ 'Does removing a widget break the plugin?', 'No. It stops the widget rendering; the plugin is untouched.' ],
		[ 'Network-wide?', 'Yes, with per-site overrides.' ],
	],
	'changelog' => [
		[ '2.2.0', '2026-03-04', "Cost measurement per dashboard widget: requests made and time spent.\nPer-role removal, previously global." ],
		[ '2.0.0', '2025-08-08', "Rewritten to enumerate items dynamically rather than from a hardcoded list that went stale every WordPress release." ],
	],
],

[
	'slug' => 'zephyr', 'title' => 'Zephyr', 'cat' => 'plugins',
	'tags' => [ 'performance', 'media', 'caching' ],
	'date' => '2026-02-10 10:40:00', 'modified' => '2026-02-10 10:40:00',
	'path' => 'wp-content/plugins/zephyr/zephyr.php',
	'lede' => 'Preload what the next page needs, and <em>stop preloading what it does not</em>.',
	'excerpt' => 'Resource hint management: audits existing preloads, removes the harmful ones, and adds the ones that measurably help.',
	'version' => '1.5.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '10,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Preload is the most misused tag on the web. Six plugins each preload their own stylesheet, the browser fetches all of them at highest priority, and the page gets slower. Zephyr audits what is being preloaded, reports what is unused within the first second, and lets you remove it.',
		'It adds the hints that help: preconnect for domains actually used in the critical path, and preload for the one font file that causes the layout shift.',
		'Every recommendation comes with the measurement behind it, taken from real navigation timing rather than a rule of thumb.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Collect for a day under real traffic.',
		'Apply the recommendations you agree with under <strong>Tools → Hints</strong>.',
	],
	'install_note' => 'It changes nothing until you apply something. The default state is observation.',
	'faq' => [
		[ 'Does it collect visitor data?', 'Navigation timing, aggregated, with no identifier. It cannot be tied to a person.' ],
		[ 'Will it fight my performance plugin?', 'It reports what your performance plugin is doing, which is usually more useful than fighting it.' ],
	],
	'changelog' => [
		[ '1.5.1', '2026-02-10', "Fixed: unused-preload detection counted resources used after one second as used, which hid the worst offenders." ],
		[ '1.5.0', '2025-09-01', "Recommendations carry the measurement that produced them." ],
	],
],

[
	'slug' => 'nocturne', 'title' => 'Nocturne', 'cat' => 'plugins',
	'tags' => [ 'dark-mode', 'accessibility', 'caching' ],
	'date' => '2026-01-09 12:30:00', 'modified' => '2026-01-09 12:30:00',
	'path' => 'wp-content/plugins/nocturne/nocturne.php',
	'lede' => 'Add a dark scheme to a theme that has none, <em>without inverting the photographs</em>.',
	'excerpt' => 'Generates a dark colour scheme from a theme’s existing palette, with contrast validation and images left alone.',
	'version' => '2.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '15,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Dark mode plugins that apply a CSS filter invert your logo, your photographs and your charts, which is why every one of them has a support thread about it. Nocturne reads the theme’s actual colour declarations, generates a dark counterpart for each, and leaves images untouched.',
		'Generated pairs are validated for contrast and the ones that fail are shown for manual adjustment rather than shipped.',
		'The toggle respects the system preference first and remembers an explicit choice second, which is the order people expect and roughly half of implementations get backwards.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Generate a scheme under <strong>Appearance → Dark Mode</strong> and review the failing pairs.',
		'Place the toggle, or rely on the system preference alone.',
	],
	'install_note' => 'Works best on themes using custom properties. It says on activation how much of your theme it can see.',
	'faq' => [
		[ 'What about images?', 'Untouched. A photograph is not a colour value and inverting it is vandalism.' ],
		[ 'Themes with a dark mode already?', 'It detects one and offers to do nothing, which is the correct answer.' ],
	],
	'changelog' => [
		[ '2.1.0', '2026-01-09', "Detects themes that already ship a dark scheme and stands down.\nFailing contrast pairs surfaced for manual adjustment rather than shipped." ],
		[ '2.0.0', '2025-06-27', "Replaced the CSS filter approach entirely with generated colour pairs. Sites upgrading are shown a before-and-after." ],
	],
],

[
	'slug' => 'mordant', 'title' => 'Mordant', 'cat' => 'plugins',
	'tags' => [ 'editorial', 'admin-ui', 'revisions' ],
	'date' => '2025-12-19 09:25:00', 'modified' => '2025-12-19 09:25:00',
	'path' => 'wp-content/plugins/mordant/mordant.php',
	'lede' => 'Stop two people overwriting each other, and <em>show them who has the post open</em>.',
	'excerpt' => 'Edit conflict prevention with live presence, a takeover request flow, and recovery of the overwritten draft when it happens anyway.',
	'version' => '1.8.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WordPress locks a post while someone edits it and then lets a second person take over, at which point the first person’s unsaved work is gone. Mordant adds presence — who is in the post right now — and a takeover request the current editor can decline.',
		'When a takeover happens anyway, the displaced editor’s content is saved as a draft revision rather than discarded, so the work exists somewhere.',
		'Presence updates over the heartbeat API at a rate that scales down when nothing is happening, so a newsroom with forty editors does not generate forty requests a second.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open a post someone else has open, and see the difference.',
		'There is nothing to configure.',
	],
	'install_note' => 'Presence uses the heartbeat API. On a host with aggressive rate limiting the readme explains how to tune the interval.',
	'faq' => [
		[ 'Is this real-time collaboration?', 'No. It prevents conflicts; it does not merge simultaneous edits. That is a much larger problem and core is working on it.' ],
		[ 'What if someone closes their laptop?', 'Presence expires after two minutes of silence and the lock releases.' ],
	],
	'changelog' => [
		[ '1.8.0', '2025-12-19', "Displaced editors’ content saved as a draft revision instead of discarded.\nHeartbeat interval scales down when a post is idle." ],
		[ '1.5.0', '2025-05-30', "Takeover requests that the current editor can decline." ],
	],
],

];
