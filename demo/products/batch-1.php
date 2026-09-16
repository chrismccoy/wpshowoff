<?php
/**
 * Demo products, batch 1 — plugins.
 */

return [

[
	'slug' => 'wayfinder', 'title' => 'Wayfinder', 'cat' => 'plugins',
	'tags' => [ 'seo', 'migration', 'admin-ui' ],
	'date' => '2026-08-02 09:15:00', 'modified' => '2026-08-06 10:40:00',
	'path' => 'wp-content/plugins/wayfinder/wayfinder.php',
	'lede' => 'A redirect manager that watches your 404 log and offers you the fix, <em>rather than waiting to be asked</em>.',
	'excerpt' => 'Redirect manager with a 404 log that suggests targets. Import from a spreadsheet, export before a migration.',
	'version' => '2.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '22,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Most redirect plugins are a list you have to remember to add to. Wayfinder reads the 404 log, groups requests by the URL that produced them, and proposes a target based on slug similarity and the post that used to live there. You accept or you dismiss; it does not redirect anything on its own.',
		'Redirects are stored in their own table and matched before WordPress runs its own guess-the-URL logic, which is the step that turns a missing page into a slow, wrong one. Matching is a single indexed lookup, so an install with 9,000 rules costs the same as one with nine.',
		'Import and export are plain CSV with a documented header row, because the two times you need this plugin most are the week before a migration and the week after.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Leave the 404 log running for a week under real traffic.',
		'Review the suggestions under <strong>Tools → Wayfinder</strong> and accept the ones that are right.',
	],
	'install_note' => 'Nothing redirects until you accept it. There is no automatic mode and there will not be one.',
	'faq' => [
		[ 'Does it slow down 404s?', 'It replaces core’s redirect_canonical guess with one indexed query, so 404s get faster, not slower.' ],
		[ 'Can it handle regular expressions?', 'Yes, on a separate tab, evaluated after exact matches fail. Exact matches cover about 95% of real cases and cost far less.' ],
		[ 'What happens to the log?', 'Entries older than 90 days are pruned nightly. The window is configurable and the pruning is logged.' ],
	],
	'changelog' => [
		[ '2.6.0', '2026-08-02', "Suggestions now weight slug similarity against the post that previously occupied the URL.\nCSV import reports the row number when a line fails validation." ],
		[ '2.5.1', '2026-04-14', "Fixed: query strings were stripped before matching, so parameterised redirects never fired." ],
		[ '2.0.0', '2025-09-30', "Redirects moved into their own table. Rules stored as options are migrated on activation.\nMinimum PHP is now 8.1." ],
	],
],

[
	'slug' => 'coldsnap', 'title' => 'Coldsnap', 'cat' => 'plugins',
	'tags' => [ 'performance', 'wp-cli', 'caching' ],
	'date' => '2026-07-19 16:00:00', 'modified' => '2026-07-19 16:00:00',
	'path' => 'wp-content/plugins/coldsnap/coldsnap.php',
	'lede' => 'Export the whole site as flat files, and find out <em>before you deploy</em> which pages would have broken.',
	'excerpt' => 'Static site export with a pre-flight report. Tells you which pages depend on PHP before it silently drops them.',
	'version' => '1.8.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '8,400+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Static export is easy until something on the site needed a server. Coldsnap crawls first and produces a report: which pages contain forms, which contain search, which contain anything that reads a cookie. You see that list before a single file is written.',
		'The crawl follows internal links, sitemap entries and pagination, then rewrites URLs to relative paths so the output works from a subdirectory or a bucket root without configuration. Assets are copied with their query strings resolved into filenames.',
		'It runs from WP-CLI so it can live in a deploy pipeline: <code>wp coldsnap export --to=./build</code> exits non-zero if the pre-flight found something you have not acknowledged.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Run <code>wp coldsnap check</code> and read what it says about forms and search.',
		'Run <code>wp coldsnap export --to=./build</code>.',
	],
	'install_note' => 'The export is deterministic: the same content produces byte-identical output, so a diff between builds means something changed.',
	'faq' => [
		[ 'What happens to the search page?', 'It is exported as a page explaining that search is unavailable, unless you point Coldsnap at a client-side index instead.' ],
		[ 'Does it handle multisite?', 'One site per run. Loop over the network with <code>wp site list</code> and <code>--url=</code>.' ],
	],
	'changelog' => [
		[ '1.8.2', '2026-07-19', "Pre-flight now flags pages containing a REST-backed block, which previously exported as empty markup." ],
		[ '1.8.0', '2026-02-09', "Deterministic output: asset filenames are derived from content hashes rather than modification times." ],
		[ '1.5.0', '2025-10-06', "Pre-flight report. Before this, unsupported pages were exported silently and broke in production." ],
	],
],

[
	'slug' => 'rota', 'title' => 'Rota', 'cat' => 'plugins',
	'tags' => [ 'editorial', 'admin-ui', 'block-editor' ],
	'date' => '2026-07-02 11:30:00', 'modified' => '2026-07-02 11:30:00',
	'path' => 'wp-content/plugins/rota/rota.php',
	'lede' => 'An editorial calendar that shows what is <em>late</em>, not just what is scheduled.',
	'excerpt' => 'Editorial calendar with assignment, status and a late column. Drag to reschedule; nothing publishes by accident.',
	'version' => '3.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '14,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Every editorial calendar shows you the future. The useful half is the past: the four drafts that were due last Tuesday and are still sitting in someone’s queue. Rota puts those in a column at the left of the month and colours them by how late they are.',
		'Assignments are a user and a date, stored as post meta, with no separate ticketing concept. A writer sees their own queue; an editor sees everyone’s. Reassigning is a dropdown, not a workflow.',
		'Dragging a post to a new date changes its scheduled date and nothing else. A draft dragged onto a date stays a draft — nothing in this plugin can publish something for you, which is deliberate and has saved at least two people I know of.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Posts → Calendar</strong>.',
		'Assign a post by dragging it onto a writer in the sidebar, or from the post editor’s Rota panel.',
	],
	'install_note' => 'Statuses come from WordPress. Rota adds assignment and a due date, and nothing else to learn.',
	'faq' => [
		[ 'Does it add custom post statuses?', 'No. Custom statuses fragment every plugin that filters by status, and the gain is a label you could have put in a taxonomy.' ],
		[ 'Can writers see other people’s drafts?', 'Only if their role already lets them. Rota does not grant capabilities.' ],
		[ 'Does it work with custom post types?', 'Any post type with an editor and a date. Enable them under Settings → Writing.' ],
	],
	'changelog' => [
		[ '3.4.0', '2026-07-02', "Late column, showing overdue drafts to the left of the current month.\nCalendar is now keyboard navigable: arrow keys move between days, Enter opens the day." ],
		[ '3.2.0', '2026-01-08', "Assignments moved to post meta from a custom table. Existing data is migrated on activation." ],
		[ '3.0.0', '2025-08-18', "Dropped custom post statuses. Existing custom statuses are converted to a taxonomy term on upgrade." ],
	],
],

[
	'slug' => 'passkey-post', 'title' => 'Passkey Post', 'cat' => 'plugins',
	'tags' => [ 'security', 'privacy', 'admin-ui' ],
	'date' => '2026-06-21 13:45:00', 'modified' => '2026-06-28 08:20:00',
	'path' => 'wp-content/plugins/passkey-post/passkey-post.php',
	'lede' => 'Sign in with a passkey. Keep the password as a fallback, or <em>delete it entirely</em>.',
	'excerpt' => 'WebAuthn passkey login for WordPress, with per-role enforcement and a recovery path that does not go through email.',
	'version' => '1.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '9,600+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Passkeys are the first authentication change in twenty years that makes the secure path also the fast path. Passkey Post adds WebAuthn registration and login, keeps passwords working until you decide otherwise, and can require passkeys for administrators while leaving subscribers alone.',
		'Recovery is printed one-time codes, generated when the first passkey is registered. Recovery by email means the account is only as strong as the mailbox, which defeats the exercise.',
		'Credentials are stored as public keys. There is no shared secret on the server, so a database dump does not contain anything that can log anyone in.',
	],
	'install' => [
		'Install and activate the plugin. Your site must be served over HTTPS — WebAuthn requires it.',
		'Register a passkey on your own account under <strong>Users → Profile</strong> and save the recovery codes.',
		'Only then enable enforcement for a role, under <strong>Settings → Passkeys</strong>.',
	],
	'install_note' => 'Enforce for administrators last, and only after your own passkey works. The plugin warns you about this in the interface too.',
	'faq' => [
		[ 'What if I lose my device?', 'Use a recovery code. Each is single-use, and using one prompts you to register a new passkey immediately.' ],
		[ 'Does it work with security keys?', 'Yes. Anything that speaks WebAuthn: platform authenticators, USB keys, phones over Bluetooth.' ],
		[ 'Can I still use a password?', 'Until you turn that off per role. Nothing forces the change.' ],
	],
	'changelog' => [
		[ '1.2.0', '2026-06-21', "Conditional UI: the passkey prompt now appears in the username field rather than behind a second button.\nRecovery codes are re-issuable without deleting existing passkeys." ],
		[ '1.1.2', '2026-03-05', "Fixed: registration failed on sites where the site URL and home URL differed in subdomain, because the relying party ID was taken from the wrong one." ],
		[ '1.0.0', '2025-12-01', "First release." ],
	],
],

[
	'slug' => 'tessellate', 'title' => 'Tessellate', 'cat' => 'plugins',
	'tags' => [ 'media', 'performance', 'caching' ],
	'date' => '2026-06-11 10:05:00', 'modified' => '2026-06-11 10:05:00',
	'path' => 'wp-content/plugins/tessellate/tessellate.php',
	'lede' => 'Serve images from object storage without letting the media library <em>lose track of them</em>.',
	'excerpt' => 'Offload uploads to S3-compatible storage. The media library keeps working, and so does every plugin that reads attachment paths.',
	'version' => '4.1.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '16,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Offloading uploads usually breaks something subtle: a plugin that calls <code>get_attached_file()</code> and gets a path that no longer exists. Tessellate keeps local stubs of the metadata and resolves paths through the standard filters, so code that never heard of object storage keeps working.',
		'Uploads go to any S3-compatible endpoint. Deletion is opt-in per bucket, because the most expensive mistake in this category is a plugin that helpfully removed 400GB from cold storage.',
		'The rewrite happens at output, not in the database. Turn the plugin off and every URL in your content still points somewhere valid.',
	],
	'install' => [
		'Create a bucket and an access key limited to it.',
		'Install the plugin and enter the endpoint, bucket and credentials under <strong>Settings → Media</strong>.',
		'Run <code>wp tessellate migrate --dry-run</code>, read the output, then run it for real.',
	],
	'install_note' => 'Credentials can be defined as constants in wp-config.php instead, which keeps them out of the database.',
	'faq' => [
		[ 'Does it rewrite URLs in my content?', 'No. Rewriting happens on output through the standard filters, so the database keeps the original URLs and the plugin stays removable.' ],
		[ 'What if the bucket is unreachable?', 'Uploads fail loudly rather than falling back to local storage silently, which would leave you with files in two places and no record of which.' ],
	],
	'changelog' => [
		[ '4.1.1', '2026-06-11', "Fixed: a missing trailing slash in a custom endpoint produced valid-looking URLs that 404ed." ],
		[ '4.1.0', '2026-02-20', "Support for endpoints requiring path-style addressing, which several self-hosted providers do." ],
		[ '4.0.0', '2025-11-11', "Deletion is now opt-in per bucket. Previously it followed the media library, which was too eager.\nDropped the bundled AWS SDK in favour of signed requests over the HTTP API." ],
	],
],

[
	'slug' => 'cadence', 'title' => 'Cadence', 'cat' => 'plugins',
	'tags' => [ 'editorial', 'cron', 'seo' ],
	'date' => '2026-05-30 15:20:00', 'modified' => '2026-05-30 15:20:00',
	'path' => 'wp-content/plugins/cadence/cadence.php',
	'lede' => 'Resurface evergreen posts on a schedule, <em>without</em> pretending they are new.',
	'excerpt' => 'Schedules evergreen posts back onto the front page without changing their published date or their canonical URL.',
	'version' => '2.0.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Republishing plugins usually work by rewriting the post date, which tells search engines the piece is new, tells returning readers it is new, and quietly destroys your archive ordering. Cadence adds a separate resurface date and uses it for front-page ordering only.',
		'The published date stays what it was. The canonical URL stays what it was. The post appears at the top of the front page for a window you set, then falls back into the archive where it belongs.',
		'Which posts qualify is a rule, not a manual list: a category, a minimum age, and a maximum number of resurfaces per month. Rules run on cron and log what they picked and why.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Create a rule under <strong>Posts → Cadence</strong>: pick a category and a cadence.',
		'Add <code>\'cadence\' => true</code> to your front-page query args, or use the supplied block.',
	],
	'install_note' => 'Nothing is resurfaced until a rule exists. There is no default rule.',
	'faq' => [
		[ 'Does this hurt SEO?', 'It cannot, because nothing about the post changes. That is the whole design.' ],
		[ 'Can I resurface manually?', 'Yes, from the post list. Manual resurfaces still respect the per-month cap.' ],
	],
	'changelog' => [
		[ '2.0.0', '2026-05-30', "The resurface date is now separate from the published date. Sites upgrading from 1.x are shown a report of every post whose date 1.x had changed.\nMinimum PHP is now 8.1." ],
		[ '1.4.0', '2026-01-15', "Per-month resurface caps, so one popular category cannot take over the front page." ],
	],
],

[
	'slug' => 'bindery', 'title' => 'Bindery', 'cat' => 'plugins',
	'tags' => [ 'typography', 'media', 'accessibility' ],
	'date' => '2026-05-18 09:50:00', 'modified' => '2026-05-18 09:50:00',
	'path' => 'wp-content/plugins/bindery/bindery.php',
	'lede' => 'Turn a category into a PDF that looks like it was <em>set</em>, not printed from a browser.',
	'excerpt' => 'Compiles posts into a typeset PDF or EPUB with running heads, real page numbers, and a generated contents page.',
	'version' => '1.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Browser print stylesheets get you a document with the right words in it. Bindery gets you one with running heads, correct page numbers, a contents page generated from the actual headings, and images placed rather than floated wherever the flow left them.',
		'Output is PDF or EPUB from the same source. The EPUB path keeps the heading structure intact, which is what makes it navigable in a reader and usable with a screen reader.',
		'Compilation runs in the background and emails a link when it finishes, because a 200-post anthology takes longer than a request should.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Create a binding under <strong>Tools → Bindery</strong>: choose a category or a set of posts, and an order.',
		'Compile. You will get an email when the file is ready.',
	],
	'install_note' => 'Fonts are embedded from your theme’s stylesheet where licensing allows, and fall back to a bundled serif where it does not.',
	'faq' => [
		[ 'Does it need a headless browser?', 'No. Layout is done in PHP; there is nothing to install on the server beyond the plugin.' ],
		[ 'What happens to blocks it does not recognise?', 'They are rendered as their HTML fallback and listed in the compile report so you can check them.' ],
	],
	'changelog' => [
		[ '1.3.0', '2026-05-18', "Generated contents page, built from headings rather than from post titles alone.\nEPUB output preserves heading levels for reader navigation." ],
		[ '1.1.0', '2025-12-19', "Background compilation with an email notification. Large bindings previously timed out." ],
	],
],

[
	'slug' => 'gantry', 'title' => 'Gantry', 'cat' => 'plugins',
	'tags' => [ 'wp-cli', 'migration', 'tooling' ],
	'date' => '2026-05-04 12:10:00', 'modified' => '2026-05-04 12:10:00',
	'path' => 'wp-content/plugins/gantry/gantry.php',
	'lede' => 'Keep environment configuration in a file, so <em>nobody has to remember</em> what staging is supposed to have switched off.',
	'excerpt' => 'Declarative environment config: options, plugin states and constants defined in a file and enforced on deploy.',
	'version' => '1.6.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,300+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Staging sends real emails to real customers roughly once per organisation. Gantry lets you declare, in a file committed to the repository, which options and plugins each environment has — and then enforces it on deploy rather than trusting a checklist.',
		'A drift report shows what differs between the declared state and the live one, which is usually the fastest way to find out that someone deactivated a plugin on production three weeks ago to test something.',
		'It reads <code>WP_ENVIRONMENT_TYPE</code>, so it agrees with core rather than inventing a parallel notion of what environment this is.',
	],
	'install' => [
		'Install and activate the plugin on every environment.',
		'Create <code>gantry.php</code> in your repository root and declare your environments.',
		'Run <code>wp gantry apply</code> from your deploy script.',
	],
	'install_note' => 'Run <code>wp gantry drift</code> first. It changes nothing and tells you everything.',
	'faq' => [
		[ 'Does it store secrets?', 'No. Reference environment variables from the config file; Gantry resolves them at apply time and never writes them anywhere.' ],
		[ 'What if the config and the database disagree?', 'That is the drift report. Apply resolves it in favour of the file, which is the point of having one.' ],
	],
	'changelog' => [
		[ '1.6.1', '2026-05-04', "Fixed: apply reported success when a declared plugin was missing from the filesystem." ],
		[ '1.6.0', '2026-02-11', "Drift report, and a --fail-on-drift flag for CI." ],
		[ '1.0.0', '2025-07-14', "First release." ],
	],
],

[
	'slug' => 'semaphore', 'title' => 'Semaphore', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'performance', 'accessibility' ],
	'date' => '2026-04-25 14:00:00', 'modified' => '2026-04-25 14:00:00',
	'path' => 'wp-content/plugins/semaphore/semaphore.php',
	'lede' => 'A maintenance page that returns the <em>right status code</em> and lets your own IP straight through.',
	'excerpt' => 'Maintenance and coming-soon mode with a correct 503, a Retry-After header, and an allowlist that actually works behind a proxy.',
	'version' => '2.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '11,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A maintenance page that returns 200 tells search engines your site now consists of the words "back soon". Semaphore returns 503 with a <code>Retry-After</code> header, which is the response that exists for exactly this situation and which crawlers handle correctly.',
		'The allowlist reads forwarded headers when you tell it your proxy is trustworthy, and refuses to by default. Trusting <code>X-Forwarded-For</code> unconditionally is how an allowlist becomes an anyone-list.',
		'The page itself inherits your theme’s colours and typefaces, is a single request with no external assets, and passes contrast checks in both schemes.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Add your own address to the allowlist <strong>before</strong> enabling maintenance mode.',
		'Enable it under <strong>Settings → Semaphore</strong>.',
	],
	'install_note' => 'Logged-in administrators always pass, so locking yourself out takes real effort.',
	'faq' => [
		[ 'Coming-soon or maintenance?', 'Both. Coming-soon returns 200 because the site is new; maintenance returns 503 because the site exists and is temporarily away.' ],
		[ 'Does it work with page caching?', 'Only if your cache respects 503. Most do; the readme lists the two that need a rule.' ],
	],
	'changelog' => [
		[ '2.3.0', '2026-04-25', "Retry-After is now calculated from the scheduled end time rather than being a fixed hour.\nMaintenance page passes AA contrast in both light and dark schemes." ],
		[ '2.1.0', '2025-11-27', "Forwarded-header trust is now explicit and off by default." ],
	],
],

[
	'slug' => 'halyard', 'title' => 'Halyard', 'cat' => 'plugins',
	'tags' => [ 'media', 'admin-ui', 'multisite' ],
	'date' => '2026-04-09 10:30:00', 'modified' => '2026-04-09 10:30:00',
	'path' => 'wp-content/plugins/halyard/halyard.php',
	'lede' => 'Folders for the media library that are <em>a taxonomy</em>, not a rewritten upload path.',
	'excerpt' => 'Media library folders stored as a taxonomy. Files never move on disk, so nothing you already published breaks.',
	'version' => '3.2.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '27,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Media folder plugins that move files on disk break every URL you have already published, and they break it silently, months later, when someone reorganises. Halyard stores folders as a hierarchical taxonomy and never touches the uploads directory.',
		'Because it is a taxonomy, everything else works: WP-CLI, the REST API, bulk edit, and any plugin that queries attachments. Uninstalling leaves your files exactly where they always were, with some unused terms.',
		'Drag-and-drop in the grid view, keyboard-reachable in the list view, and a folder filter in the block editor’s media modal — which is where you are when you actually need it.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Create folders in the sidebar of <strong>Media → Library</strong>.',
		'Drag files onto a folder, or use Bulk Actions in list view.',
	],
	'install_note' => 'Existing files land in Unfiled. Nothing is moved or renamed, ever.',
	'faq' => [
		[ 'Do the folders appear in the upload path?', 'No, and that is deliberate. The path stays <code>/uploads/2026/04/</code> so published URLs keep working forever.' ],
		[ 'Can I restrict folders by role?', 'Yes, per folder. It hides them from the library UI; it is organisation, not security.' ],
		[ 'Multisite?', 'Folders are per site. A network-wide shared library is a different plugin with different trade-offs.' ],
	],
	'changelog' => [
		[ '3.2.1', '2026-04-09', "Fixed: the folder filter was missing from the block editor’s media modal when the modal opened from a gallery block." ],
		[ '3.2.0', '2025-12-03', "Keyboard drag alternative in list view: select, then Move to folder from Bulk Actions." ],
		[ '3.0.0', '2025-05-21', "Folders converted from a custom table to a taxonomy. Existing folders are migrated on activation." ],
	],
],

[
	'slug' => 'cartogram', 'title' => 'Cartogram', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'privacy', 'rest-api' ],
	'date' => '2026-03-28 11:15:00', 'modified' => '2026-04-02 09:00:00',
	'path' => 'wp-content/plugins/cartogram/cartogram.php',
	'lede' => 'Locations as a real taxonomy, and a map block that <em>loads nothing</em> until someone asks for it.',
	'excerpt' => 'Location taxonomy with a map block. No third-party script loads until the reader clicks, and no key is required to store coordinates.',
	'version' => '2.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Location plugins usually make you choose between a real taxonomy and a working map. Cartogram stores locations as a hierarchical taxonomy with coordinates in term meta, so archives, filters and the REST API all work — and the map is a separate, optional block on top.',
		'The map block renders a static placeholder with the location name and a button. Nothing from a tile provider loads until the reader presses it. That is one fewer third party watching every visitor, and about 400KB of JavaScript nobody paid for.',
		'Geocoding is optional and manual: paste coordinates, or click once to geocode a single term. There is no background process sending your address list anywhere.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Create locations under <strong>Posts → Locations</strong> and add coordinates.',
		'Insert the <strong>Map</strong> block and choose a location, or let it use the post’s own.',
	],
	'install_note' => 'A tile provider key is only needed for the interactive map. The taxonomy works without one.',
	'faq' => [
		[ 'Which tile providers work?', 'Anything serving standard raster or vector tiles. The readme has configuration for four, including two you can self-host.' ],
		[ 'Is the click-to-load required?', 'It is the default and I recommend keeping it. You can set the block to load immediately per instance.' ],
	],
	'changelog' => [
		[ '2.1.0', '2026-03-28', "Static placeholder now shows the location name and a real address, so the map is useful before it loads.\nCoordinates exposed in the REST term response." ],
		[ '2.0.0', '2025-10-30', "Locations became a taxonomy. The old custom table is migrated and then dropped.\nRemoved the bundled geocoder that phoned home on every save." ],
	],
],

[
	'slug' => 'quiver', 'title' => 'Quiver', 'cat' => 'plugins',
	'tags' => [ 'performance', 'seo', 'i18n' ],
	'date' => '2026-03-12 15:35:00', 'modified' => '2026-03-12 15:35:00',
	'path' => 'wp-content/plugins/quiver/quiver.php',
	'lede' => 'Better search results without a search server, by <em>weighting the fields you already have</em>.',
	'excerpt' => 'Relevance-ranked search using SQL alone. Weight titles over content, boost recency, and see why each result ranked where it did.',
	'version' => '1.9.3', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '13,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Core search sorts by date and treats a word in the title exactly like a word in the ninth paragraph. Quiver adds field weighting, phrase matching and a recency boost, all in SQL, with no external service and nothing to keep in sync.',
		'The debug view shows the score breakdown for each result: title match, content match, taxonomy match, recency. When a result ranks somewhere surprising, you can see which term did it rather than guessing.',
		'It builds one index table, updated on save. On a 20,000-post site the index is 40MB and a query takes 30ms — slower than a dedicated search server and far less to operate.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Run <code>wp quiver index</code> to build the index for existing content.',
		'Tune weights under <strong>Settings → Search</strong>, or leave the defaults.',
	],
	'install_note' => 'Accented and non-Latin scripts are normalised at index time, so a search for "cafe" finds "café".',
	'faq' => [
		[ 'Does it need Elasticsearch?', 'No. That is the entire point. If you have Elasticsearch, use it — this is for the sites that do not.' ],
		[ 'How large can it scale?', 'Comfortably to about 100,000 posts. Past that, a real search engine is the right answer and the readme says so.' ],
		[ 'Does it handle CJK?', 'Bigram indexing for CJK scripts, which works well enough for titles and adequately for body text.' ],
	],
	'changelog' => [
		[ '1.9.3', '2026-03-12', "Fixed: the recency boost was applied before field weighting, so old exact-title matches ranked below recent partial ones." ],
		[ '1.9.0', '2025-11-06', "Score breakdown in the debug view." ],
		[ '1.6.0', '2025-06-02', "Bigram indexing for CJK scripts." ],
	],
],

[
	'slug' => 'ratchet', 'title' => 'Ratchet', 'cat' => 'plugins',
	'tags' => [ 'wp-cli', 'migration', 'tooling', 'php-8' ],
	'date' => '2026-02-19 09:40:00', 'modified' => '2026-02-19 09:40:00',
	'path' => 'wp-content/plugins/ratchet/ratchet.php',
	'lede' => 'Database migrations for WordPress projects, with <em>a real down step</em>.',
	'excerpt' => 'Versioned schema and data migrations for custom tables, runnable from CI, reversible where reversal is possible.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '2,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Every WordPress project with custom tables reinvents migrations badly, usually as a version option and a chain of if-statements in an activation hook that nobody dares reorder. Ratchet gives you numbered migration classes, a state table, and a CLI runner.',
		'Migrations declare whether they are reversible. One that drops a column is not, and Ratchet refuses to pretend otherwise rather than writing a down step that recreates the column with the data gone.',
		'It runs inside a transaction where the storage engine supports one, and takes an advisory lock so two deploys landing at once cannot both migrate.',
	],
	'install' => [
		'Install and activate the plugin, or require it through Composer as a project dependency.',
		'Generate a migration: <code>wp ratchet make add_entries_table</code>.',
		'Run <code>wp ratchet migrate</code> in your deploy script.',
	],
	'install_note' => 'Migrations live in your project, not in the plugin. Ratchet only runs them.',
	'faq' => [
		[ 'Does it touch core tables?', 'It will let you, and it will warn you loudly. Core tables change between WordPress versions and your migration will not be told.' ],
		[ 'What about multisite?', 'Migrations run per site or network-wide, declared per migration. The runner iterates sites for you.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-02-19', "Advisory locking, so two concurrent deploys cannot both run the same migration.\nAdded --pretend, which prints the SQL and executes nothing." ],
		[ '1.2.0', '2025-09-15', "Migrations declare reversibility explicitly instead of every migration getting a generated down step." ],
	],
],

[
	'slug' => 'plinth', 'title' => 'Plinth', 'cat' => 'plugins',
	'tags' => [ 'tooling', 'admin-ui', 'rest-api' ],
	'date' => '2026-01-29 13:05:00', 'modified' => '2026-01-29 13:05:00',
	'path' => 'wp-content/plugins/plinth/plinth.php',
	'lede' => 'Register post types and taxonomies in the admin, then <em>export the PHP and delete the plugin</em>.',
	'excerpt' => 'Post type and taxonomy registration with an admin UI and a one-click export to plain PHP you can commit.',
	'version' => '2.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '19,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'A post type registered in a database row is a post type that vanishes when the plugin is deactivated, taking the admin menu with it and leaving the content stranded. Plinth is designed to be temporary: build the registration in a UI, export it as PHP, commit that, remove the plugin.',
		'The exported code is a plain <code>register_post_type()</code> call with every argument you set and none you did not. It has no dependency on Plinth and reads like something a person wrote.',
		'Labels are generated from the singular and plural names using the same rules core uses, including the ones people always forget — <code>item_link_description</code>, <code>item_updated</code>, and the twelve others that show up as "Post updated." on a post type called Recipe.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Create your post types and taxonomies under <strong>Tools → Plinth</strong>.',
		'Export to PHP, commit it, and deactivate the plugin when you are ready.',
	],
	'install_note' => 'Content created under a Plinth-registered type survives the export, because the type name does not change.',
	'faq' => [
		[ 'What happens if I deactivate without exporting?', 'The post type stops being registered and its content becomes invisible in the admin. Nothing is deleted, and re-activating restores it — but export first.' ],
		[ 'Does it generate block templates?', 'It can generate a starting block template for the type, which you then edit in the site editor like any other.' ],
	],
	'changelog' => [
		[ '2.5.0', '2026-01-29', "Export now includes generated labels in full rather than relying on core defaults, so the exported file behaves identically after removal.\nAdded REST base and schema fields to the UI." ],
		[ '2.2.0', '2025-08-06', "Taxonomy registration, previously post types only." ],
		[ '2.0.0', '2025-04-17', "The export is now the point. The UI is explicitly a scaffold rather than a runtime." ],
	],
],

];
