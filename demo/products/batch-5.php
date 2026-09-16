<?php
/**
 * Demo products, batch 5 — plugins.
 */

return [

[
	'slug' => 'anvil', 'title' => 'Anvil', 'cat' => 'plugins',
	'tags' => [ 'cron', 'wp-cli', 'admin-ui' ],
	'date' => '2026-08-04 08:20:00', 'modified' => '2026-08-04 08:20:00',
	'path' => 'wp-content/plugins/anvil/anvil.php',
	'lede' => 'Run a scheduled job now, and <em>see what it did</em>.',
	'excerpt' => 'Cron control panel: run, reschedule and delete events, with captured output and errors from each manual run.',
	'version' => '2.1.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '12,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Debugging a scheduled job usually means waiting an hour to find out whether your fix worked. Anvil runs any event on demand, captures its output, errors and duration, and shows them — which turns an hour into a second.',
		'It complements a monitor rather than replacing one: Anvil is the screen you open when something is wrong, not the thing that tells you it is.',
		'Events can be rescheduled, deleted or duplicated with different arguments, which is how you test that a job handles the argument set it will actually get in production.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Tools → Cron Events</strong>.',
		'Press Run now on the event you are debugging.',
	],
	'install_note' => 'Manual runs execute in the request, so a job that takes four minutes will take four minutes of your patience.',
	'faq' => [
		[ 'Does it catch fatal errors?', 'A fatal in a manual run is caught by a shutdown handler and reported with its file and line, rather than a white screen.' ],
		[ 'Can I edit event arguments?', 'You can duplicate an event with different arguments. Editing in place would silently change what production runs.' ],
	],
	'changelog' => [
		[ '2.1.0', '2026-08-04', "Output and error capture for manual runs, including fatals via a shutdown handler.\nDuration and peak memory recorded per manual run." ],
		[ '2.0.0', '2026-01-06', "Rewritten around the WP-Cron API rather than direct option access, so it agrees with alternate cron implementations." ],
	],
],

[
	'slug' => 'gasket', 'title' => 'Gasket', 'cat' => 'plugins',
	'tags' => [ 'rest-api', 'tooling', 'block-editor' ],
	'date' => '2026-07-30 12:40:00', 'modified' => '2026-07-30 12:40:00',
	'path' => 'wp-content/plugins/gasket/gasket.php',
	'lede' => 'Expose custom fields in the REST API <em>with a schema</em>, which is the part everyone skips.',
	'excerpt' => 'Registers meta fields for REST with full schemas, sanitisation and permission callbacks, generated from a UI or a config file.',
	'version' => '1.8.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Registering meta for REST is four arguments and a permission callback, and most code gets two of them right. A field without a schema is untyped, unvalidated and invisible to any client that reads the API description — which is every generated client and the block editor itself.',
		'Gasket generates the registration from a description of the field: type, whether it is an array, whether it is single, who can read it, who can write it. The output is a plain <code>register_post_meta()</code> call you can export and commit.',
		'It validates that existing meta matches its declared schema and reports the rows that do not, which is usually how you discover a field has held three different shapes since 2019.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Describe your fields under <strong>Tools → Gasket</strong>, or point it at a config file.',
		'Run the validation report before you rely on the schema.',
	],
	'install_note' => 'Export produces PHP with no dependency on Gasket, so the plugin is removable once you are done.',
	'faq' => [
		[ 'Does it work with term and user meta?', 'All three: post, term and user meta, with the same schema treatment.' ],
		[ 'What about protected keys?', 'Keys beginning with an underscore need an explicit auth callback, and Gasket makes you write one rather than defaulting to permissive.' ],
	],
	'changelog' => [
		[ '1.8.1', '2026-07-30', "Fixed: array-typed fields registered with a single item schema, so multi-value meta failed validation on read." ],
		[ '1.8.0', '2026-02-17', "Validation report comparing stored meta against declared schemas." ],
		[ '1.5.0', '2025-08-20', "Term and user meta support." ],
	],
],

[
	'slug' => 'muntin', 'title' => 'Muntin', 'cat' => 'plugins',
	'tags' => [ 'block-editor', 'admin-ui', 'patterns' ],
	'date' => '2026-07-17 09:05:00', 'modified' => '2026-07-17 09:05:00',
	'path' => 'wp-content/plugins/muntin/muntin.php',
	'lede' => 'See which template part is rendering, and <em>which one an editor is about to break</em>.',
	'excerpt' => 'Template part inspector: shows what renders where, where each part is used, and warns before deleting one in use.',
	'version' => '1.2.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Block themes made template parts editable and gave nobody a way to see where one is used. Muntin lists every part, every template that includes it, and the number of pages that resolve to each — so deleting the footer is a decision rather than a discovery.',
		'On the front end, an admin bar toggle outlines each part with its name, which turns "where does that come from" into a glance.',
		'It warns before a destructive edit in the site editor, naming the templates affected. The warning is dismissable and it remembers, because a warning you cannot silence is a warning people learn to ignore.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Appearance → Template Parts</strong> for the usage map.',
		'Toggle outlines from the admin bar on the front end.',
	],
	'install_note' => 'Works with any block theme. Classic themes get the front-end outlines for get_template_part calls only.',
	'faq' => [
		[ 'Does it change anything?', 'It renders an admin screen and an optional outline. It modifies no templates.' ],
		[ 'Performance?', 'The usage map is cached and rebuilt on template save. Outlines are admin-only and never render for visitors.' ],
	],
	'changelog' => [
		[ '1.2.0', '2026-07-17', "Front-end outlines with part names, admin-only.\nDeletion warnings name the affected templates." ],
		[ '1.0.0', '2026-03-04', "First release." ],
	],
],

[
	'slug' => 'portage', 'title' => 'Portage', 'cat' => 'plugins',
	'tags' => [ 'migration', 'wp-cli', 'multisite' ],
	'date' => '2026-07-09 15:10:00', 'modified' => '2026-07-09 15:10:00',
	'path' => 'wp-content/plugins/portage/portage.php',
	'lede' => 'Move a site between hosts and get a <em>verification report</em>, not a green tick.',
	'excerpt' => 'Site migration with checksummed transfer, a post-migration verification pass, and a rollback that actually restores.',
	'version' => '3.1.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '15,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Migration tools finish and say "success". Portage finishes and then checks: row counts per table, checksums per file, a crawl of the top 200 URLs comparing status codes and content length against the source, and a list of every serialised option that had to be rewritten.',
		'Search-replace is serialisation-aware and reports what it changed rather than doing it silently, which is how you catch the plugin storing an absolute path inside a base64 blob.',
		'Rollback restores the target to its pre-migration state from a snapshot taken before anything was written, and it is tested by the same integration suite as the migration itself.',
	],
	'install' => [
		'Install the plugin on both sites.',
		'Run <code>wp portage push --to=staging --dry-run</code> and read the plan.',
		'Run it for real, then read the verification report.',
	],
	'install_note' => 'The snapshot needs disk space equal to the target site. It checks before starting and refuses if there is not enough.',
	'faq' => [
		[ 'Multisite?', 'A whole network, or a single site out of one into a standalone install. Both are tested paths.' ],
		[ 'How large?', 'Streams throughout, so size is bounded by disk and time rather than memory. Largest tested was 240GB of uploads.' ],
		[ 'What does verification miss?', 'Anything not reachable by URL, and anything that differs only in rendered output. The readme is explicit about the limits.' ],
	],
	'changelog' => [
		[ '3.1.2', '2026-07-09', "Fixed: verification followed redirects, so a source 200 and a target 301-to-200 compared as equal." ],
		[ '3.1.0', '2026-01-19', "Serialised-option rewrite report, listing every option whose contents were changed by search-replace." ],
		[ '3.0.0', '2025-07-05', "Rollback rebuilt around a pre-migration snapshot. The previous implementation replayed changes, which could not undo a partial failure." ],
	],
],

[
	'slug' => 'threshing', 'title' => 'Threshing', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'seo', 'wp-cli' ],
	'date' => '2026-06-25 10:35:00', 'modified' => '2026-06-25 10:35:00',
	'path' => 'wp-content/plugins/threshing/threshing.php',
	'lede' => 'Merge, split and rename taxonomy terms <em>without losing the posts</em>.',
	'excerpt' => 'Bulk taxonomy editing: merge duplicates, split overloaded terms, rename with redirects, all with a preview.',
	'version' => '2.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '9,800+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Every site over three years old has "javascript", "JavaScript" and "js" as separate tags, and merging them by hand means reassigning four hundred posts. Threshing merges terms, keeps every assignment, and leaves a redirect from the old term archive so inbound links survive.',
		'Splitting is the harder direction and nobody supports it: take an overloaded term, filter its posts by a second criterion, and move a subset to a new term. Threshing previews the split before committing it.',
		'A duplicate finder catches case variants, plural forms and near-matches, ranked by how many posts each holds so you can see which one to keep.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Tools → Taxonomy</strong> and run the duplicate finder.',
		'Preview every operation before applying it.',
	],
	'install_note' => 'Every operation is logged and reversible for 30 days.',
	'faq' => [
		[ 'Does it create redirects?', 'It records them and serves them itself, or hands them to a redirect plugin if one is present.' ],
		[ 'Custom taxonomies?', 'Any registered taxonomy, hierarchical or flat.' ],
		[ 'Can I undo a merge?', 'Within the 30-day window, yes, including the term assignments.' ],
	],
	'changelog' => [
		[ '2.3.0', '2026-06-25', "Term splitting with a preview.\nDuplicate finder ranks candidates by post count so the term to keep is obvious." ],
		[ '2.1.0', '2025-12-22', "Merge operations are reversible for 30 days." ],
		[ '2.0.0', '2025-06-18', "Rewritten to batch operations. Merging a term with 40,000 posts no longer times out." ],
	],
],

[
	'slug' => 'cairn', 'title' => 'Cairn', 'cat' => 'plugins',
	'tags' => [ 'tooling', 'wp-cli', 'editorial' ],
	'date' => '2026-06-13 13:55:00', 'modified' => '2026-06-13 13:55:00',
	'path' => 'wp-content/plugins/cairn/cairn.php',
	'lede' => 'Publish a changelog page from your <em>actual commits</em>, edited by a person.',
	'excerpt' => 'Generates changelog drafts from conventional commits, then lets a human edit them before publishing.',
	'version' => '0.9.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '3,300+', 'license' => 'GPL-2.0+', 'beta' => true,
	'desc' => [
		'Automatically generated changelogs read like a commit log because that is what they are, and users do not care that you bumped a dependency. Cairn drafts an entry from conventional commits between two tags and then stops, leaving a draft for a person to rewrite into something a reader benefits from.',
		'Commits are grouped by type and each carries its hash, so an editor rewriting an entry can check what it actually did.',
		'It reads from a repository you point it at over the API, or from a file your CI writes. Neither requires giving WordPress access to your source control.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Point it at a repository, or have CI post a commit list to the endpoint.',
		'Run <code>wp cairn draft --from=v2.3.0 --to=v2.4.0</code>.',
	],
	'install_note' => 'It never publishes. Drafts are drafts, deliberately.',
	'faq' => [
		[ 'Which commit convention?', 'Conventional Commits by default, with a configurable pattern for anything else.' ],
		[ 'Does it need repository access?', 'Not necessarily. CI can post the commit list, which keeps credentials out of WordPress.' ],
	],
	'changelog' => [
		[ '0.9.2', '2026-06-13', "Commit hashes retained on each drafted line, so an editor can check what a change did before rewriting it." ],
		[ '1.0.0', '2026-02-12', "First release." ],
	],
],

[
	'slug' => 'stint', 'title' => 'Stint', 'cat' => 'plugins',
	'tags' => [ 'security', 'privacy', 'admin-ui' ],
	'date' => '2026-05-29 11:45:00', 'modified' => '2026-05-29 11:45:00',
	'path' => 'wp-content/plugins/stint/stint.php',
	'lede' => 'See every active session, and <em>end the one you do not recognise</em>.',
	'excerpt' => 'Session management: list active sessions per user, end them individually, and set idle and absolute limits per role.',
	'version' => '1.5.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '8,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WordPress keeps sessions until they expire and gives users no way to see them. Stint lists each active session with its approximate location, browser and last activity, and lets the user end any of them — which is how someone discovers a login they did not make.',
		'Idle and absolute limits are set per role, so an administrator can be logged out after four hours while a subscriber stays signed in for a month.',
		'Location is derived from a country header if your CDN provides one, and is otherwise omitted. The plugin does not ship an IP database and does not store addresses.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Set limits per role under <strong>Settings → Sessions</strong>.',
		'Users manage their own sessions from their profile.',
	],
	'install_note' => 'Shortening the administrator limit logs you out too. That is correct, and the plugin says so before saving.',
	'faq' => [
		[ 'Does it store IP addresses?', 'No. Only a coarse country where a CDN header supplies one.' ],
		[ 'Can an administrator end another user’s session?', 'Yes, with the capability to edit that user. It is logged.' ],
	],
	'changelog' => [
		[ '1.5.0', '2026-05-29', "Per-role idle and absolute limits, previously global.\nSession list shows last activity rather than login time, which is the useful number." ],
		[ '1.3.0', '2025-11-13', "Users can end their own sessions from their profile." ],
	],
],

[
	'slug' => 'vellum', 'title' => 'Vellum', 'cat' => 'plugins',
	'tags' => [ 'typography', 'accessibility', 'media' ],
	'date' => '2026-05-15 09:15:00', 'modified' => '2026-05-15 09:15:00',
	'path' => 'wp-content/plugins/vellum/vellum.php',
	'lede' => 'Make your pages print properly, and <em>see the result without wasting paper</em>.',
	'excerpt' => 'Print stylesheet management with a live preview: control what prints, expand link URLs, and keep figures with captions.',
	'version' => '1.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '4,900+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Printing a web page is still how recipes reach kitchens, how instructions reach workshops, and how legal pages reach files. Most themes print the navigation, the sidebar, and a footer full of links, then break a figure across two pages.',
		'Vellum gives you a preview that renders the print stylesheet in the browser without opening the print dialogue, and controls for the decisions that matter: what is hidden, whether URLs are expanded after link text, and where page breaks are forbidden.',
		'It works with any theme, because it operates on the rendered page rather than on template files.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open any page and choose <strong>Print preview</strong> from the admin bar.',
		'Adjust what prints under <strong>Settings → Printing</strong>.',
	],
	'install_note' => 'Themes with their own print styles are respected; Vellum layers after them and shows you the difference.',
	'faq' => [
		[ 'Does it generate PDFs?', 'No. It makes the browser’s own print output good, which is faster and needs nothing installed.' ],
		[ 'Per-page control?', 'A per-post override for the pages where the global rules are wrong.' ],
	],
	'changelog' => [
		[ '1.4.0', '2026-05-15', "Live print preview without opening the print dialogue.\nPage-break avoidance for figures and their captions." ],
		[ '1.2.0', '2025-10-29', "Per-post overrides." ],
	],
],

[
	'slug' => 'tundish', 'title' => 'Tundish', 'cat' => 'plugins',
	'tags' => [ 'forms', 'rest-api', 'gdpr' ],
	'date' => '2026-05-01 14:25:00', 'modified' => '2026-05-01 14:25:00',
	'path' => 'wp-content/plugins/tundish/tundish.php',
	'lede' => 'Pipe form entries somewhere else, with <em>retries and a log</em>, and stop storing what you do not need.',
	'excerpt' => 'Routes form submissions to external systems with field mapping, retries, and an option to stop storing entries locally.',
	'version' => '1.3.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '6,100+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Form plugins store every submission forever, which is a growing pile of other people’s personal data on a machine you patch occasionally. Tundish forwards entries to wherever they are actually processed and can be set to keep nothing locally once delivery is confirmed.',
		'Field mapping is per destination, so the CRM gets the fields it needs and the spreadsheet gets different ones. Delivery is retried with backoff and logged with the response.',
		'Local retention is a deliberate setting with three positions: keep everything, keep until delivered, keep nothing. Most sites should be on the second and are on the first because it was the default.',
	],
	'install' => [
		'Install and activate the plugin alongside your form plugin.',
		'Create a destination and map the fields.',
		'Choose a retention policy. Consider the second one.',
	],
	'install_note' => 'Supports four form plugins through an adapter layer, plus a generic hook for anything else.',
	'faq' => [
		[ 'What if delivery fails permanently?', 'The entry is retained regardless of policy and flagged, because deleting undelivered data is worse than keeping it.' ],
		[ 'Does it handle file uploads?', 'It forwards a signed, expiring URL rather than the file, and deletes on the same schedule as the entry.' ],
	],
	'changelog' => [
		[ '1.3.0', '2026-05-01', "Keep-until-delivered retention, with undelivered entries exempt from deletion.\nSigned expiring URLs for forwarded uploads." ],
		[ '1.1.0', '2025-12-13', "Retry with backoff and a delivery log." ],
	],
],

[
	'slug' => 'hasp', 'title' => 'Hasp', 'cat' => 'plugins',
	'tags' => [ 'security', 'email', 'admin-ui' ],
	'date' => '2026-04-17 10:55:00', 'modified' => '2026-04-17 10:55:00',
	'path' => 'wp-content/plugins/hasp/hasp.php',
	'lede' => 'Two-factor authentication that <em>does not lock out your whole team</em> on the day you enable it.',
	'excerpt' => 'TOTP two-factor with staged rollout, per-role enforcement, grace periods, and recovery an administrator can grant.',
	'version' => '2.6.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '21,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Every two-factor rollout has the same failure: enforcement is switched on, half the team has not enrolled, and support spends a day issuing recovery codes. Hasp enforces after a grace period, prompts during it, and shows you enrolment progress so you know when it is safe.',
		'Recovery is one-time codes plus an administrator-granted temporary bypass that expires in fifteen minutes and is logged. Email-based recovery is not offered, because it reduces two factors to one.',
		'TOTP only. SMS is not supported and will not be: it is the weakest common second factor and offering it invites people to choose it.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Enrol your own account first.',
		'Set a grace period and enable enforcement per role, watching the enrolment count.',
	],
	'install_note' => 'Enforcement without a grace period is possible and the interface asks you twice.',
	'faq' => [
		[ 'Why no SMS?', 'SIM swapping. It is a second factor in name and the readme links to three write-ups of it failing.' ],
		[ 'Application passwords?', 'Unaffected, which is why they exist. The readme explains when that is a gap.' ],
		[ 'What if everyone is locked out?', 'A WP-CLI command grants a bypass. It requires shell access, which is the correct bar.' ],
	],
	'changelog' => [
		[ '2.6.0', '2026-04-17', "Enrolment progress view per role, so enforcement is a decision with a number behind it.\nAdministrator-granted temporary bypass, expiring and logged." ],
		[ '2.4.0', '2025-11-21', "Grace periods with in-admin prompts." ],
		[ '2.0.0', '2025-05-07', "Removed email-based recovery. Sites using it are migrated to one-time codes with a forced re-enrolment." ],
	],
],

[
	'slug' => 'ketch', 'title' => 'Ketch', 'cat' => 'plugins',
	'tags' => [ 'email', 'admin-ui', 'privacy' ],
	'date' => '2026-04-03 13:20:00', 'modified' => '2026-04-03 13:20:00',
	'path' => 'wp-content/plugins/ketch/ketch.php',
	'lede' => 'Find out whether the email <em>was actually sent</em>, and what it said.',
	'excerpt' => 'Mail log for wp_mail with the full message, the delivery result, resend, and a redaction policy for personal data.',
	'version' => '1.9.2', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '18,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'"The customer says they never got the email" is unanswerable without a log. Ketch records every <code>wp_mail()</code> call with recipients, headers, body and the boolean the mailer returned, plus the error where one was raised.',
		'Because a mail log is a pile of personal data, retention is capped by default and bodies can be redacted after a shorter window than metadata — so you keep "it was sent at 14:02 and accepted" long after you have stopped keeping what it said.',
		'Resending is one click and records that it was a resend, which matters when someone asks why they got two.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Set retention under <strong>Tools → Mail Log</strong>. The default is 30 days for bodies, 180 for metadata.',
		'Search by recipient when someone asks.',
	],
	'install_note' => 'It logs what wp_mail was asked to send. Whether the recipient’s server accepted it is beyond any WordPress plugin.',
	'faq' => [
		[ 'Does it catch mail sent by an SMTP plugin?', 'Yes, as long as that plugin goes through wp_mail, which all the common ones do.' ],
		[ 'Passwords in reset emails?', 'Reset links are redacted in the stored body by default, so the log cannot be used to take over an account.' ],
	],
	'changelog' => [
		[ '1.9.2', '2026-04-03', "Fixed: multipart bodies were logged as the raw MIME source rather than the readable parts." ],
		[ '1.9.0', '2025-10-09', "Separate retention for bodies and metadata.\nPassword reset links redacted in stored bodies." ],
		[ '1.6.0', '2025-04-24', "Resend, recorded as a resend." ],
	],
],

[
	'slug' => 'lathe', 'title' => 'Lathe', 'cat' => 'plugins',
	'tags' => [ 'media', 'admin-ui', 'accessibility' ],
	'date' => '2026-03-14 15:30:00', 'modified' => '2026-03-14 15:30:00',
	'path' => 'wp-content/plugins/lathe/lathe.php',
	'lede' => 'Per-size crops that keep the subject in frame, chosen <em>once per image</em> rather than per use.',
	'excerpt' => 'Focal point cropping: set the subject once and every registered size crops around it, with per-size overrides.',
	'version' => '2.4.0', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '14,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'WordPress crops from the centre, which decapitates people in every portrait used at a wide aspect ratio. Lathe lets you set a focal point once per image; every registered size then crops around it, including sizes registered later.',
		'Where the automatic result is still wrong, you can override a single size by hand without affecting the others.',
		'It also warns when an image is being used at a size larger than it was uploaded, which is the actual cause of most "why does this look blurry" tickets.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Set focal points in the media library, or accept the detected suggestion.',
		'Run <code>wp lathe recrop --all</code> to apply to existing images.',
	],
	'install_note' => 'Originals are never modified. Recropping regenerates the derived sizes only.',
	'faq' => [
		[ 'Is subject detection automatic?', 'It suggests a focal point using edge density, and is right often enough to be a starting point rather than an answer.' ],
		[ 'New image sizes later?', 'They crop around the existing focal point with no extra work.' ],
	],
	'changelog' => [
		[ '2.4.0', '2026-03-14', "Upscale warning when an image is displayed larger than it was uploaded.\nPer-size manual overrides." ],
		[ '2.2.0', '2025-09-11', "Focal point suggestions from edge density." ],
		[ '2.0.0', '2025-03-19', "Focal points stored per attachment rather than per size, so sizes registered later inherit them." ],
	],
],

[
	'slug' => 'tiller', 'title' => 'Tiller', 'cat' => 'plugins',
	'tags' => [ 'admin-ui', 'block-editor', 'accessibility' ],
	'date' => '2026-02-16 09:40:00', 'modified' => '2026-02-16 09:40:00',
	'path' => 'wp-content/plugins/tiller/tiller.php',
	'lede' => 'Edit a page from the front end by <em>going to the editor</em>, at the right block.',
	'excerpt' => 'Front-end edit links that open the block editor scrolled to the block you clicked, including inside template parts.',
	'version' => '1.2.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '5,200+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Front-end editing usually means a second, worse editor that renders differently from both the site and the real one. Tiller does the opposite: it adds an edit affordance to each block on the front end that opens the actual editor, selected on that block.',
		'It resolves blocks inside template parts to the right editor, which is the part that otherwise sends an editor to a post editor for something that lives in the site editor.',
		'The affordance is keyboard reachable and hidden from anyone without the capability to edit, and never appears in the markup for logged-out visitors at all.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Browse the front end while logged in.',
		'Press the edit affordance on any block.',
	],
	'install_note' => 'Nothing is added to the page for users who cannot edit — not hidden, absent.',
	'faq' => [
		[ 'Does it change the front end for visitors?', 'No markup and no assets are output for anyone lacking the edit capability.' ],
		[ 'Classic themes?', 'Post content blocks, yes. Template parts have no editor to open, so those are skipped.' ],
	],
	'changelog' => [
		[ '1.2.1', '2026-02-16', "Fixed: blocks inside a synced pattern opened the post editor rather than the pattern editor." ],
		[ '1.2.0', '2025-09-26', "Template part resolution, sending editors to the site editor where appropriate." ],
	],
],

[
	'slug' => 'beacon', 'title' => 'Beacon', 'cat' => 'plugins',
	'tags' => [ 'privacy', 'performance', 'rest-api' ],
	'date' => '2026-01-20 12:05:00', 'modified' => '2026-01-20 12:05:00',
	'path' => 'wp-content/plugins/beacon/beacon.php',
	'lede' => 'Analytics you host yourself, that <em>set no cookies</em> and need no banner.',
	'excerpt' => 'First-party, cookieless analytics stored in your own database. Page views, referrers and outbound clicks, nothing else.',
	'version' => '1.7.1', 'wp' => 'WP 6.4', 'tested' => '6.8', 'php' => '8.1',
	'installs' => '16,000+', 'license' => 'GPL-2.0+', 'beta' => false,
	'desc' => [
		'Most sites need four numbers: what was read, where readers came from, what they clicked to leave by, and roughly how many there were. Beacon records those, stores them in your database, sets no cookies, and collects nothing that identifies a person — so there is nothing to put in a consent banner.',
		'Visitor counting uses a daily-rotating salted hash of coarse request properties. It cannot be reversed, it cannot be joined across days, and it is deliberately approximate.',
		'The tracking script is 1.1KB and the endpoint is a REST route on your own domain, so no ad blocker has any reason to object and no request leaves your site.',
	],
	'install' => [
		'Install and activate the plugin.',
		'Open <strong>Dashboard → Beacon</strong>. There is no configuration.',
		'Exclude your own visits from the same screen if you want to.',
	],
	'install_note' => 'Retention defaults to 24 months of daily aggregates. Raw hits are aggregated nightly and discarded.',
	'faq' => [
		[ 'Do I need a cookie banner for this?', 'Not for Beacon. It sets nothing and stores nothing personal. Check what else your site loads.' ],
		[ 'How accurate is it?', 'Visit counts are within a few percent of server logs. It will not match a JavaScript analytics product, which counts different things.' ],
		[ 'Does it slow the page?', '1.1KB, deferred, on your own domain. It has never appeared in a performance report I have been sent.' ],
	],
	'changelog' => [
		[ '1.7.1', '2026-01-20', "Fixed: the daily salt rotated at server midnight rather than UTC, splitting visitors across two days on some hosts." ],
		[ '1.7.0', '2025-08-14', "Outbound click tracking, first-party, no third-party redirect." ],
		[ '1.4.0', '2025-03-06', "Nightly aggregation, so raw hit rows never accumulate." ],
	],
],

];
