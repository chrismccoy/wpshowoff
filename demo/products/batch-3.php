<?php
/**
 * Demo products, batch 3 — plugins.
 */

return [

[
	'slug' => 'bailiwick', 'title' => 'Bailiwick', 'cat' => 'plugins',
	'tags' => [ 'security', 'admin-ui', 'multisite' ],
	'date' => '2026-08-08 11:20:00', 'modified' => '2026-08-08 11:20:00',
	'path' => 'wp-content/plugins/bailiwick/bailiwick.php',
	'lede' => 'Edit roles and capabilities, and see <em>who is affected</em> before you save.',
	'excerpt' => 'Role and capability editor with an impact preview, an audit log, and an export to PHP for version control.',
	'version' => '3.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '17,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Role editors let you take a capability away from twelve people with one checkbox and find out on Monday. Bailiwick shows the impact first: how many users hold this role, what they will lose, and which of them logged in this week.',
		'Every change is logged with the user who made it and the previous value, so "who removed edit_pages from Editor" has an answer instead of a theory.',
		'Roles are stored in the database by WordPress, which makes them invisible to version control. Bailiwick exports the current state as a PHP file you can commit and apply on another environment.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Users → Roles</strong> and read the impact panel before changing anything.',
		'Export to PHP once you are happy, and commit it.',
	],
	'install_note' => 'Bailiwick never grants itself capabilities. Managing roles requires the capability to manage roles.',
	'faq' => [
		[ 'Can I break my own access?', 'It refuses to remove your own ability to manage roles. Everything else it will let you do, with a confirmation.' ],
		[ 'Does it work on multisite?', 'Per site, and network-wide for super admin capabilities. Both are labelled clearly because confusing them is the classic mistake.' ],
	],
	'changelog' => [
		[ '3.3.0', '2026-08-08', "Impact preview showing affected user counts and last-login recency before a change is saved.\nAudit log entries now record the previous value, not just the new one." ],
		[ '3.1.0', '2026-02-24', "Export roles to a committable PHP file, and apply on another environment." ],
		[ '3.0.0', '2025-09-08', "Rewritten around capabilities rather than roles. Custom roles from 2.x are migrated on activation." ],
	],
],

[
	'slug' => 'salvage', 'title' => 'Salvage', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'revisions', 'migration' ],
	'date' => '2026-07-26 09:00:00', 'modified' => '2026-07-26 09:00:00',
	'path' => 'wp-content/plugins/salvage/salvage.php',
	'lede' => 'Find out what was deleted, when, and by whom — and <em>get it back</em>.',
	'excerpt' => 'Deletion audit and recovery: keeps a record of deleted posts, terms and users, with their meta, for a window you set.',
	'version' => '1.7.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '10,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'The trash covers posts. It does not cover terms, users, attachments detached from their parent, or a post meta key a plugin removed during an update. Salvage records those deletions with enough context to reverse them.',
		'Recovery restores the object and its meta, and reattaches its taxonomy terms where they still exist. Where they do not, it tells you which ones are missing rather than restoring a half-object silently.',
		'Records are pruned on a schedule and the store is capped by size, so this cannot become the thing that fills your database while protecting you from things that fill your database.',
	],
	'install' => [
		'Install and activate the plugin. Recording starts immediately.',
		'Set your retention window under <strong>Tools → Salvage</strong>. The default is 60 days.',
		'When something disappears, look there first.',
	],
	'install_note' => 'It cannot recover what was deleted before it was installed. Nothing can.',
	'faq' => [
		[ 'Does it catch direct SQL deletions?', 'No. It hooks WordPress deletion actions. A plugin running raw DELETE queries is invisible to it, and the readme names the two common ones that do.' ],
		[ 'How much space does it use?', 'Capped at 200MB by default, oldest first. On a busy editorial site that is roughly four months.' ],
	],
	'changelog' => [
		[ '1.7.2', '2026-07-26', "Fixed: restoring a term did not reattach it to posts that had been the only ones using it." ],
		[ '1.7.0', '2026-01-13', "User deletion recording, including which posts were reassigned and to whom." ],
		[ '1.4.0', '2025-07-02', "Size cap on the record store, so the safety net cannot become the problem." ],
	],
],

[
	'slug' => 'bellwether', 'title' => 'Bellwether', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'privacy', 'performance' ],
	'date' => '2026-07-14 15:40:00', 'modified' => '2026-07-14 15:40:00',
	'path' => 'wp-content/plugins/bellwether/bellwether.php',
	'lede' => 'Split-test a block against another, with the maths done <em>honestly</em> and no third-party script.',
	'excerpt' => 'Server-side A/B testing for blocks. Assignment happens in PHP, results are stored locally, and it reports significance rather than a winner.',
	'version' => '0.9.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,400+', 'license' => 'GPL-2.0+', 'beta' => true,
	'desc' => [
		'Client-side A/B testing means a flash of the wrong variant, a third party watching every visitor, and a script that blocks rendering to decide which headline to show. Bellwether assigns variants in PHP before the page is built, and stores results in your own table.',
		'It reports a confidence interval rather than declaring a winner. Most tests on most sites never reach significance, and a tool that says "B wins" after 40 conversions is lying to you politely.',
		'Assignment is a hash of a first-party identifier and the test ID, so a returning visitor sees the same variant without a tracking cookie following them anywhere else.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Select a block in the editor, choose <strong>Add variant</strong>, and edit the second version.',
		'Define what counts as a conversion — a page view, a click, or a form submission.',
	],
	'install_note' => 'Full-page caching needs a vary rule on the assignment cookie. The readme has the configuration for four caches.',
	'faq' => [
		[ 'How long until I get an answer?', 'It tells you, based on your current traffic and effect size. Frequently the answer is "longer than this test is worth".' ],
		[ 'Does data leave the site?', 'No. There is no external endpoint in the codebase.' ],
	],
	'changelog' => [
		[ '0.9.0', '2026-07-14', "Sample-size estimate shown before a test starts, so a test that cannot conclude is visible as such.\nAssignment moved from a cookie to a first-party hash." ],
		[ '1.0.0', '2026-03-11', "First release." ],
	],
],

[
	'slug' => 'cordage', 'title' => 'Cordage', 'cat' => 'plugins',
	'tags' => [ 'rest-api', 'tooling', 'cron' ],
	'date' => '2026-06-29 12:15:00', 'modified' => '2026-06-29 12:15:00',
	'path' => 'wp-content/plugins/cordage/cordage.php',
	'lede' => 'Outbound webhooks with retries, signatures, and <em>a delivery log you can read</em>.',
	'excerpt' => 'Fires signed webhooks on WordPress events, retries with backoff, and keeps a searchable log of every attempt and response.',
	'version' => '2.4.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '7,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A webhook that fires once and forgets is a webhook you find out about when the other system is a day behind. Cordage retries with exponential backoff, stops after a limit you set, and records the request and response body for every attempt.',
		'Payloads are signed with an HMAC over the body and a timestamp, so the receiver can verify origin and reject replays. The readme includes verification code for three languages, because "sign it" is useless advice without the other half.',
		'Endpoints can subscribe to specific events with a filter — only posts in a category, only orders over a threshold — evaluated before the request is queued rather than by the receiver afterwards.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Add an endpoint under <strong>Tools → Webhooks</strong> and choose its events.',
		'Send a test delivery and check the log.',
	],
	'install_note' => 'Deliveries run on cron. On a low-traffic site, install a real system cron or they will be late.',
	'faq' => [
		[ 'What is retried?', 'Anything that is not a 2xx, up to five attempts over about an hour. 4xx responses stop immediately, because a receiver rejecting your payload will reject it again.' ],
		[ 'Can I replay a delivery?', 'Any logged delivery can be replayed from the log with one click.' ],
	],
	'changelog' => [
		[ '2.4.1', '2026-06-29', "Fixed: the signature covered the payload but not the timestamp, so an intercepted request could be replayed indefinitely." ],
		[ '2.4.0', '2026-02-02', "Per-endpoint event filters, evaluated before queueing." ],
		[ '2.0.0', '2025-08-13', "Delivery log with request and response bodies. Retention is capped and configurable." ],
	],
],

[
	'slug' => 'kestrel', 'title' => 'Kestrel', 'cat' => 'plugins',
	'tags' => [ 'cron', 'performance', 'email' ],
	'date' => '2026-06-17 10:45:00', 'modified' => '2026-06-17 10:45:00',
	'path' => 'wp-content/plugins/kestrel/kestrel.php',
	'lede' => 'Tells you when a scheduled job <em>stopped running</em>, which is the failure nobody notices.',
	'excerpt' => 'Cron monitor: tracks every scheduled event, alerts when one misses its window, and shows what each job actually costs.',
	'version' => '1.9.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '9,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WP-Cron fails quietly. A backup that stopped running three weeks ago looks exactly like one that ran fine, until the day you need it. Kestrel records every scheduled event’s expected and actual run, and alerts when the gap exceeds a tolerance you set per job.',
		'It also records duration and peak memory per job, which is how you find the hourly task that has been taking ninety seconds since a plugin update in March.',
		'Alerts go to email or to a webhook. There is no dashboard widget that requires someone to look at it, because the entire failure mode here is nobody looking.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Let it observe for a day to learn each job’s normal cadence.',
		'Set an alert destination under <strong>Tools → Cron</strong>.',
	],
	'install_note' => 'It will immediately show you the events registered by plugins you removed months ago. Those are safe to clear from the same screen.',
	'faq' => [
		[ 'Does it replace WP-Cron?', 'No. It watches it. Replacing it means a system cron entry, which the readme walks through.' ],
		[ 'Overhead?', 'Two options writes per job run. On a site with 40 scheduled events that is unmeasurable.' ],
	],
	'changelog' => [
		[ '1.9.0', '2026-06-17', "Per-job duration and peak memory tracking.\nOrphaned events — scheduled by plugins no longer installed — are listed and clearable." ],
		[ '1.6.0', '2025-12-29', "Per-job tolerances, instead of one global threshold that was wrong for both hourly and monthly jobs." ],
	],
],

[
	'slug' => 'foundry', 'title' => 'Foundry', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'theme-json', 'tooling' ],
	'date' => '2026-06-05 13:25:00', 'modified' => '2026-06-05 13:25:00',
	'path' => 'wp-content/plugins/foundry/foundry.php',
	'lede' => 'Create block style variations in the admin, then <em>read the CSS it wrote</em>.',
	'excerpt' => 'Build block style variations visually and export them as plain CSS and register_block_style calls for your theme.',
	'version' => '1.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Block style variations are the right way to give editors options, and defining one means writing CSS by hand and a registration call in PHP. Foundry gives you a visual editor for the CSS and writes both, into your theme, in a form that survives the plugin being removed.',
		'Variations preview live against real content from your site rather than a lorem-ipsum sample, which is the only way to find out that your new quote style breaks on a two-line quote.',
		'It refuses to generate a variation that fails contrast against the block’s background, and says which pair failed and by how much.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Appearance → Block Styles</strong> and pick a block.',
		'Design the variation, then export it into your theme.',
	],
	'install_note' => 'Exported variations are ordinary CSS and one PHP call. Nothing references Foundry.',
	'faq' => [
		[ 'Does it work with any theme?', 'Any theme with a stylesheet it can write to. Block themes and classic themes both.' ],
		[ 'What about theme.json?', 'Variations that map cleanly onto theme.json styles are offered as theme.json output instead, which is the better home for them.' ],
	],
	'changelog' => [
		[ '1.5.0', '2026-06-05', "Contrast check before export, with the failing pair and its ratio.\nExport to theme.json where the variation maps onto it." ],
		[ '1.2.0', '2025-11-20', "Live preview uses real posts rather than sample content." ],
	],
],

[
	'slug' => 'palimpsest', 'title' => 'Palimpsest', 'cat' => 'plugins',
	'tags' => [ 'migration', 'wp-cli', 'editorial' ],
	'date' => '2026-05-21 09:35:00', 'modified' => '2026-05-21 09:35:00',
	'path' => 'wp-content/plugins/palimpsest/palimpsest.php',
	'lede' => 'Diff content between staging and production, and <em>push only what you meant to</em>.',
	'excerpt' => 'Content diffing between environments with selective push. Shows exactly what differs before anything moves.',
	'version' => '2.0.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Database sync tools move everything or nothing, which is why nobody uses them on a live site. Palimpsest compares content between two environments object by object and lets you push individual posts, terms or options, with a diff you read first.',
		'Conflicts — where both sides changed since the last sync — are shown side by side and never resolved automatically. An automatic resolution here is a silent data loss with extra steps.',
		'It connects over an authenticated REST endpoint, not a database dump, so it works between environments that cannot reach each other’s database and it never moves anything you did not select.',
	],
	'install' => [
		'Install and activate the plugin on both environments.',
		'Pair them with a token generated on the target.',
		'Run a comparison, read the diff, then push what you want.',
	],
	'install_note' => 'The pairing token is scoped to content operations and can be revoked from either end.',
	'faq' => [
		[ 'Does it sync the whole database?', 'No, deliberately. Users, orders and comments are excluded and cannot be included.' ],
		[ 'What about attachments?', 'Referenced files are transferred with the post, and the diff tells you how many megabytes that is before you start.' ],
	],
	'changelog' => [
		[ '2.0.1', '2026-05-21', "Fixed: the diff treated identical content with different line endings as changed, which made every post from one environment look modified." ],
		[ '2.0.0', '2025-12-05', "Rewritten to sync over REST rather than a database connection. Environments no longer need network access to each other’s database.\nMinimum PHP is now 8.1." ],
	],
],

[
	'slug' => 'tallow', 'title' => 'Tallow', 'cat' => 'plugins',
	'tags' => [ 'media', 'performance', 'privacy' ],
	'date' => '2026-05-07 14:50:00', 'modified' => '2026-05-07 14:50:00',
	'path' => 'wp-content/plugins/tallow/tallow.php',
	'lede' => 'Compress uploads on your own server, and <em>keep the original</em>.',
	'excerpt' => 'Local image compression with AVIF and WebP generation. No API key, no upload to a third party, originals kept.',
	'version' => '3.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '24,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Every popular image optimiser uploads your images to someone else’s server, charges per image, and stops working when the subscription lapses. Tallow uses the image libraries already on your host, runs in the background, and has no external dependency at all.',
		'It generates AVIF and WebP alongside the original format and serves them with a picture element, falling back correctly for browsers that want the original. The original file is never overwritten, so a bad compression setting is undoable.',
		'On a typical photography upload it saves 55–70% at a quality setting most people cannot distinguish in a blind comparison. The readme includes the comparison methodology, because everyone quotes a percentage and nobody says how they got it.',
	],
	'install' => [
		'Install and activate the plugin. It reports which image libraries your host has.',
		'Set a quality level, or accept the default of 82.',
		'Run <code>wp tallow optimise --all</code> for existing uploads, in the background.',
	],
	'install_note' => 'Requires Imagick or GD with the relevant format support. It will tell you exactly what is missing.',
	'faq' => [
		[ 'Can I undo it?', 'Yes. Originals are kept, and <code>wp tallow restore</code> puts everything back.' ],
		[ 'Does it work on shared hosting?', 'Usually. AVIF encoding is CPU-heavy; the background queue is rate-limited so it does not get you throttled.' ],
		[ 'Does anything leave my server?', 'Nothing. There is no HTTP client in the codebase.' ],
	],
	'changelog' => [
		[ '3.6.0', '2026-05-07', "AVIF generation, behind a capability check for hosts without encoder support.\nBackground queue is rate-limited by load average rather than a fixed delay." ],
		[ '3.4.0', '2025-10-11', "Originals are always retained. Previously the retain setting defaulted to off, which was the wrong default." ],
		[ '3.0.0', '2025-04-30', "Dropped the optional cloud service entirely. Local encoding is now the only path." ],
	],
],

[
	'slug' => 'ambit', 'title' => 'Ambit', 'cat' => 'plugins',
	'tags' => [ 'privacy', 'gdpr', 'caching' ],
	'date' => '2026-04-21 11:05:00', 'modified' => '2026-04-21 11:05:00',
	'path' => 'wp-content/plugins/ambit/ambit.php',
	'lede' => 'Show different content by region without <em>breaking your cache</em> or logging anyone’s address.',
	'excerpt' => 'Region-aware content using edge headers. No IP database, no per-visitor logging, and cache-friendly by design.',
	'version' => '1.4.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Geo-targeting plugins usually ship a 60MB IP database, look up every visitor, and make every page uncacheable. Ambit reads the country header your CDN already sets, groups countries into regions you define, and varies on the region — a handful of cache entries rather than one per visitor.',
		'No IP address is stored, logged, or written to the database at any point. The plugin knows a request came from a region and nothing narrower.',
		'Where no header is present — a direct origin hit, a CDN that does not set one — content falls back to a default region rather than guessing. Guessing produces a Dutch price list for someone in Denmark and no way to tell why.',
	],
	'install' => [
		'Enable country headers at your CDN. The readme covers the four common ones.',
		'Install the plugin and define your regions.',
		'Use the <strong>Region</strong> block, or the <code>ambit_region()</code> helper in templates.',
	],
	'install_note' => 'Add the region header to your cache’s vary rules, or every visitor sees whichever region warmed the cache.',
	'faq' => [
		[ 'What if I have no CDN?', 'Then this plugin does nothing useful, and it says so on activation rather than silently defaulting.' ],
		[ 'City-level targeting?', 'No. That needs per-visitor lookup, which is the thing this plugin exists to avoid.' ],
	],
	'changelog' => [
		[ '1.4.2', '2026-04-21', "Fixed: the fallback region was applied before regions loaded, so the first request after a cache flush used the wrong one." ],
		[ '1.4.0', '2025-11-25', "Region groups, so a rule can target the EU without listing 27 countries." ],
	],
],

[
	'slug' => 'rookery', 'title' => 'Rookery', 'cat' => 'plugins',
	'tags' => [ 'multisite', 'admin-ui', 'wp-cli' ],
	'date' => '2026-04-06 15:00:00', 'modified' => '2026-04-06 15:00:00',
	'path' => 'wp-content/plugins/rookery/rookery.php',
	'lede' => 'Network administration that shows you <em>all the sites at once</em>, which the network admin still does not.',
	'excerpt' => 'Multisite management: cross-network search, bulk role assignment, per-site plugin state, and a real activity view.',
	'version' => '2.7.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'The network admin screen tells you a site exists and almost nothing else. Rookery adds the views a network operator actually needs: which sites have which plugins active, which have not been posted to in a year, which have users with administrator on more sites than anyone remembered granting.',
		'Cross-network search finds a post by title across every site, which on a 400-site network turns a twenty-minute hunt into a query.',
		'Bulk operations are dry-run first, always, showing exactly which sites will be affected. On a network, an ill-considered bulk action is not one mistake but four hundred.',
	],
	'install' => [
		'Network-activate the plugin.',
		'Open <strong>Network Admin → Rookery</strong>.',
		'Run any bulk operation as a dry run before running it for real.',
	],
	'install_note' => 'Cross-network search builds an index incrementally. On a large network the first pass takes a while and runs in the background.',
	'faq' => [
		[ 'How large a network?', 'Tested to 2,000 sites. Past that the index build wants a dedicated cron runner, which the readme covers.' ],
		[ 'Does it work on a subdirectory network?', 'Both subdirectory and subdomain, and on domain mapping.' ],
	],
	'changelog' => [
		[ '2.7.0', '2026-04-06', "Cross-network search with an incremental index.\nBulk operations are dry-run by default and require a second confirmation." ],
		[ '2.5.0', '2025-09-24', "Per-site plugin state view, showing which sites diverge from the network default." ],
		[ '2.0.0', '2025-01-30', "Rewritten for large networks: every query is paginated and nothing loads all sites into memory." ],
	],
],

[
	'slug' => 'draughtsman', 'title' => 'Draughtsman', 'cat' => 'plugins',
	'tags' => [ 'migration', 'admin-ui', 'wp-cli' ],
	'date' => '2026-03-24 10:15:00', 'modified' => '2026-03-24 10:15:00',
	'path' => 'wp-content/plugins/draughtsman/draughtsman.php',
	'lede' => 'A CSV importer that shows you <em>row 4,127</em> when row 4,127 is the problem.',
	'excerpt' => 'CSV importer with visual field mapping, per-row validation, a dry run, and an undo that removes exactly what it created.',
	'version' => '2.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '11,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Import tools fail on row 4,127 of 9,000 and tell you "an error occurred". Draughtsman validates every row before importing anything, lists the failures with their line numbers and the reason, and lets you fix the file and re-run without duplicating the rows that were fine.',
		'Field mapping is visual and saved as a profile, so next month’s file from the same source imports without redoing it.',
		'Every import gets an ID, and undoing one removes exactly the objects it created — not everything created that day, which is what "undo import" usually means.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Upload a CSV under <strong>Tools → Import → CSV</strong> and map the columns.',
		'Run the dry run. Fix what it reports. Then import.',
	],
	'install_note' => 'Large files are processed in batches with a resumable cursor, so a timeout costs you nothing.',
	'faq' => [
		[ 'Can it update existing posts?', 'Yes, matched on a column you nominate as the key. Updates and inserts are counted separately in the report.' ],
		[ 'Custom fields and taxonomies?', 'Both, including creating terms that do not exist yet — which the dry run lists so you can catch a typo before it becomes a term.' ],
		[ 'Encoding?', 'UTF-8, UTF-16 and Windows-1252 detected automatically, with an override.' ],
	],
	'changelog' => [
		[ '2.2.0', '2026-03-24', "Per-import undo, scoped to the objects that import created.\nDry run lists terms that would be newly created, which catches typos before they become taxonomy." ],
		[ '2.0.0', '2025-10-02', "Resumable batch processing with a cursor. Timeouts no longer lose progress." ],
		[ '1.8.0', '2025-05-14', "Saved mapping profiles." ],
	],
],

[
	'slug' => 'chandlery', 'title' => 'Chandlery', 'cat' => 'plugins',
	'tags' => [ 'woocommerce', 'wp-cli', 'privacy' ],
	'date' => '2026-03-09 13:40:00', 'modified' => '2026-03-09 13:40:00',
	'path' => 'wp-content/plugins/chandlery/chandlery.php',
	'lede' => 'Export orders on a schedule, in the shape <em>your accountant asked for</em>.',
	'excerpt' => 'Scheduled WooCommerce order exports with custom column layouts, per-recipient filtering, and delivery to email or SFTP.',
	'version' => '1.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '8,700+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Exporting orders is a monthly manual chore that produces a file nobody downstream can use without editing. Chandlery lets you define the exact columns, order and formats each recipient needs, then delivers on a schedule without anyone opening the admin.',
		'Different recipients get different exports: your accountant gets totals and tax, your warehouse gets SKUs and addresses, and neither gets the other’s data. Filtering is per profile, so personal data is not sent where it is not needed.',
		'Every scheduled export is logged with a row count and a checksum, so a fulfilment partner claiming they never got Tuesday’s file has an answer waiting.',
	],
	'install' => [
		'Install and activate the plugin. WooCommerce must be active.',
		'Create an export profile under <strong>WooCommerce → Exports</strong>.',
		'Set a schedule and a destination: email, SFTP, or a signed download URL.',
	],
	'install_note' => 'Deactivating WooCommerce disables the schedules rather than erroring. Nothing is deleted.',
	'faq' => [
		[ 'Refunds and partial refunds?', 'Both, as their own rows or merged into the order row, per profile. Accountants disagree about this so it is a setting.' ],
		[ 'Large stores?', 'Exports stream to disk rather than building in memory. The largest tested run was 180,000 orders.' ],
	],
	'changelog' => [
		[ '1.6.0', '2026-03-09', "Per-profile field filtering, so a warehouse export need not contain customer email addresses.\nExport log records row counts and a checksum." ],
		[ '1.4.0', '2025-09-18', "SFTP delivery with key authentication." ],
	],
],

[
	'slug' => 'lodestone', 'title' => 'Lodestone', 'cat' => 'plugins',
	'tags' => [ 'seo', 'multisite', 'rest-api' ],
	'date' => '2026-02-27 09:20:00', 'modified' => '2026-02-27 09:20:00',
	'path' => 'wp-content/plugins/lodestone/lodestone.php',
	'lede' => 'Canonical URLs you can actually see, and <em>an audit that finds the ones fighting each other</em>.',
	'excerpt' => 'Canonical URL management with a site-wide audit that finds conflicts, chains and self-referencing errors.',
	'version' => '1.3.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Three plugins on a typical site each set a canonical tag and the last one wins, which is rarely the right one. Lodestone shows you which is producing the canonical for any URL, lets you override per post, and audits the whole site for conflicts.',
		'The audit finds the cases that quietly cost you: canonical chains, canonicals pointing at redirects, paginated archives all claiming page one, and cross-domain canonicals on a multisite that were copied from a template.',
		'It sets nothing by default. On activation it reports what your site currently does, and you decide what to change.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Read the activation report. It describes what is happening now, not what should be.',
		'Run the audit under <strong>Tools → Canonicals</strong>.',
	],
	'install_note' => 'It coexists with SEO plugins by design, and will tell you which one is winning on each URL.',
	'faq' => [
		[ 'Will it conflict with my SEO plugin?', 'It is built to sit alongside one. The point is to show you what your SEO plugin is doing.' ],
		[ 'Paginated archives?', 'Each page canonicals to itself, which is current guidance and the opposite of what several popular plugins still do.' ],
	],
	'changelog' => [
		[ '1.3.1', '2026-02-27', "Fixed: the audit followed canonical chains only one hop, so a three-link chain reported as clean." ],
		[ '1.3.0', '2025-11-08', "Cross-domain canonical detection for multisite networks." ],
	],
],

[
	'slug' => 'sextant', 'title' => 'Sextant', 'cat' => 'plugins',
	'tags' => [ 'seo', 'performance', 'caching' ],
	'date' => '2026-02-06 11:55:00', 'modified' => '2026-02-06 11:55:00',
	'path' => 'wp-content/plugins/sextant/sextant.php',
	'lede' => 'Sitemap control for people who know <em>which pages should not be in it</em>.',
	'excerpt' => 'Fine-grained XML sitemap control built on core sitemaps: per-post exclusion, priority rules, and a validation report.',
	'version' => '2.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '13,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WordPress has generated sitemaps since 5.5 and almost every SEO plugin replaces them wholesale to add three options. Sextant extends core’s sitemaps through the filters that exist for it, so the URLs stay where search engines already found them.',
		'Exclusion is per post, per term, and by rule — noindex pages, thin archives, paginated tag pages past the first. The validation report lists every URL in the sitemap that returns anything other than a 200, which is the check nobody runs and everybody needs.',
		'Sitemaps are cached and invalidated on publish. On a 50,000-post site, generation dropped from 4.2 seconds to 40 milliseconds.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Set exclusion rules under <strong>Settings → Reading</strong>.',
		'Run the validation report and fix what it finds.',
	],
	'install_note' => 'If core sitemaps are disabled by another plugin, Sextant says so on activation rather than doing nothing quietly.',
	'faq' => [
		[ 'Does it replace core sitemaps?', 'No. It extends them. That is the whole design decision.' ],
		[ 'News and image sitemaps?', 'Image entries, yes. News sitemaps have their own rules and belong in a dedicated plugin.' ],
	],
	'changelog' => [
		[ '2.1.0', '2026-02-06', "Validation report listing non-200 URLs in the sitemap.\nGeneration cached and invalidated on publish." ],
		[ '2.0.0', '2025-06-24', "Rebuilt on core sitemaps. The standalone generator is gone and its URLs redirect to the core ones." ],
	],
],

];
