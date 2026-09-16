<?php
/**
 * Generates the WP Showoff demo WXR file.
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 403 );
	exit;
}

const SITE = 'https://demo.wpshowoff.test';
const AUTHOR = 'fris';

function cdata( $value ) {
	return '<![CDATA[' . $value . ']]>';
}

function gmt( $local ) {
	return $local;
}

function rfc2822( $local ) {
	return gmdate( 'D, d M Y H:i:s +0000', strtotime( $local . ' UTC' ) );
}

function meta( $key, $value ) {
	return "\t\t<wp:postmeta>\n"
		. "\t\t\t<wp:meta_key>" . cdata( $key ) . "</wp:meta_key>\n"
		. "\t\t\t<wp:meta_value>" . cdata( $value ) . "</wp:meta_value>\n"
		. "\t\t</wp:postmeta>\n";
}

function termmeta( $key, $value ) {
	return "\t\t<wp:termmeta>\n"
		. "\t\t\t<wp:meta_key>" . cdata( $key ) . "</wp:meta_key>\n"
		. "\t\t\t<wp:meta_value>" . cdata( $value ) . "</wp:meta_value>\n"
		. "\t\t</wp:termmeta>\n";
}

$categories = [
	'themes'  => [
		'name'        => 'Themes',
		'description' => 'Block themes, editor-first: every layout is a pattern or a template part, so the next person can change it without opening a PHP file.',
		'note'        => '<strong>What counts as a theme here:</strong> it decides how a site looks and leaves behaviour alone. Anything that would keep working with the theme switched off belongs under Plugins.',
	],
	'plugins' => [
		'name'        => 'Plugins',
		'description' => 'Each one does a single job and stays out of the admin menu until you need it. Your data stays in your database, in tables you can read.',
		'note'        => '<strong>What counts as a plugin here:</strong> it adds behaviour, not layout. Anything that changes how a site looks is filed under Themes instead.',
	],
];

$tags = [
	'block-editor'  => [ 'name' => 'block-editor', 'note' => 'Releases that exist because of the block editor, or had to change when it did. Tags describe what a release <strong>touches</strong>, not what it is.' ],
	'forms'         => [ 'name' => 'forms', 'note' => 'Anything that collects input from a visitor and has to be careful with it afterwards.' ],
	'security'      => [ 'name' => 'security', 'note' => 'Every release here fixed something exploitable, or closed a gap before it became one. Dates are the release date, not the disclosure date.' ],
	'performance'   => [ 'name' => 'performance', 'note' => 'Work measured before and after. If a release is tagged here, there is a number behind it.' ],
	'accessibility' => [ 'name' => 'accessibility', 'note' => 'Keyboard paths, focus order, contrast, and announcements. Tagged whether the fix was small or structural.' ],
	'php-8'         => [ 'name' => 'php-8', 'note' => 'Compatibility work for PHP 8.x, including the releases that dropped support for anything older.' ],
	'gdpr'          => [ 'name' => 'gdpr', 'note' => 'Releases that changed what leaves your server, or what gets stored on it.' ],
	'breaking'      => [ 'name' => 'breaking', 'note' => 'Major versions that removed or changed something you may have depended on. Each one says so in its changelog before it lists anything else.' ],
	'patterns'      => [ 'name' => 'patterns', 'note' => 'Editor patterns and template parts — layout moved out of PHP and into things an editor can rearrange.' ],
	'revisions'     => [ 'name' => 'revisions', 'note' => 'Work on post revisions: comparing them, restoring them, and stopping them from filling the database.' ],
	'tooling'       => [ 'name' => 'tooling', 'note' => 'Things that write code, scaffold files, or otherwise do a developer job once so nobody repeats it.' ],
	'theme-json'    => [ 'name' => 'theme-json', 'note' => 'Style variations, global settings, and the slow migration of design decisions out of the Customizer.' ],
	'media'         => [ 'name' => 'media', 'note' => 'Uploads, image sizes, and everything that happens to a file between the drop zone and the page.' ],
	'multisite'     => [ 'name' => 'multisite', 'note' => 'Network installs. Tagged where a release behaves differently on one, which is more often than anyone would like.' ],
	'wp-cli'        => [ 'name' => 'wp-cli', 'note' => 'Commands you can run without a browser, and therefore without a person watching.' ],
	'rest-api'      => [ 'name' => 'rest-api', 'note' => 'Endpoints, fields, and the schemas that make them usable by something other than the editor.' ],
	'i18n'          => [ 'name' => 'i18n', 'note' => 'Translation, locales, and the parts of a design that assume English word lengths.' ],
	'migration'     => [ 'name' => 'migration', 'note' => 'Moving content between sites, environments, or formats — and knowing afterwards that it all arrived.' ],
	'caching'       => [ 'name' => 'caching', 'note' => 'What gets stored, for how long, and what invalidates it. The third one is where the bugs live.' ],
	'seo'           => [ 'name' => 'seo', 'note' => 'Canonicals, sitemaps and structured data. Nothing here promises a ranking.' ],
	'email'         => [ 'name' => 'email', 'note' => 'Anything that leaves the site as mail, or that explains why something did not.' ],
	'privacy'       => [ 'name' => 'privacy', 'note' => 'What is collected, what is retained, and what a visitor can ask you to delete.' ],
	'woocommerce'   => [ 'name' => 'woocommerce', 'note' => 'Releases that touch a store. Every one degrades to doing nothing when WooCommerce is not active.' ],
	'admin-ui'      => [ 'name' => 'admin-ui', 'note' => 'The screens people actually spend their day in, which get less attention than the front end and deserve more.' ],
	'cron'          => [ 'name' => 'cron', 'note' => 'Scheduled work: what runs, when it did not, and what it did while nobody was looking.' ],
	'typography'    => [ 'name' => 'typography', 'note' => 'Type systems, measure, and the small corrections that make a page readable rather than merely legible.' ],
	'dark-mode'     => [ 'name' => 'dark-mode', 'note' => 'Colour schemes that respond to the reader rather than to a toggle nobody finds.' ],
	'editorial'     => [ 'name' => 'editorial', 'note' => 'Workflow for people who publish on a schedule and need to know what is where.' ],
];

$products = [

	[
		'slug'      => 'formcaddy',
		'title'     => 'FormCaddy',
		'cat'       => 'plugins',
		'tags'      => [ 'forms', 'block-editor', 'gdpr' ],
		'date'      => '2026-07-28 09:12:00',
		'modified'  => '2026-08-04 11:30:00',
		'path'      => 'wp-content/plugins/formcaddy/formcaddy.php',
		'lede'      => 'Build forms in the block editor with blocks you already know. Entries stay in <em>your</em> database.',
		'excerpt'   => 'Build forms in the block editor with blocks you already know. Entries save to your own table and export as CSV.',
		'version'   => '3.1.0',
		'wp'        => 'WP 6.4',
		'tested'    => '6.8',
		'php'       => '8.1',
		'installs'  => '31,000+',
		'license'   => 'GPL-2.0+',
		'beta'      => false,
		'desc'      => [
			'FormCaddy adds four blocks — Form, Field, Choice, and Submit — and nothing else. You build a form the same way you build a paragraph: insert a block, type a label, drag it where it goes. There is no separate form builder screen, and no drag-and-drop canvas that behaves unlike the rest of the editor.',
			'Submissions save to one table, <code>wp_formcaddy_entries</code>, with one row per entry and readable column names. Read it with any client you like, export it as CSV, or query it directly. If you deactivate the plugin, the table stays put.',
			'Email delivery uses <code>wp_mail()</code>, so whatever handles mail on your site already handles this. Spam filtering is a timing check and a honeypot field — no third-party service, and no visitor data leaving the site.',
		],
		'install'   => [
			'Upload the plugin folder to <code>wp-content/plugins/</code>, or install the ZIP from <strong>Plugins → Add New</strong>.',
			'Activate it. The table is created on activation; nothing else changes.',
			'Edit any post or page, insert the <strong>Form</strong> block, and add fields inside it.',
			'Set the notification address in the Form block’s sidebar. Leave it empty to store entries without sending mail.',
		],
		'install_note' => 'No settings page. Everything a form needs lives on the block.',
		'faq'       => [
			[ 'Does it work with the classic editor?', 'No. FormCaddy is blocks only. For classic sites, use a shortcode plugin instead — I don’t have one to recommend and I won’t sell you a worse fit.' ],
			[ 'Where do file uploads go?', 'Into the media library, marked private, attached to the entry. Direct URLs return a 403 unless the requester can <code>edit_posts</code>.' ],
			[ 'Can I move entries to another site?', 'Export the CSV, or copy the table. Both are documented in <code>readme.txt</code>, and the schema hasn’t changed since 2.0.' ],
			[ 'What happens when I stop paying?', 'Nothing. The plugin is GPL and keeps working. You lose access to updates and to me.' ],
		],
		'changelog' => [
			[ '3.1.0', '2026-07-28', "Conditional fields: show a field only when another answer matches.\nCSV export now streams, so large tables no longer hit the memory limit.\nTested against WordPress 6.8 and PHP 8.4." ],
			[ '3.0.2', '2026-05-14', "Fixed: the Submit block lost its label when a form was duplicated.\nFixed: honeypot field was announced by screen readers." ],
			[ '3.0.0', '2026-03-02', "Rewritten as four blocks. The old shortcode still renders and will keep rendering.\nEntries screen moved under Tools, out of the top-level admin menu.\nDropped PHP 7.4. Minimum is now 8.1." ],
			[ '2.6.1', '2025-11-19', "Security: entry deletion now checks the nonce before the capability, not after." ],
		],
	],

	[
		'slug'     => 'atlas-editorial',
		'title'    => 'Atlas Editorial',
		'cat'      => 'themes',
		'tags'     => [ 'patterns', 'block-editor', 'accessibility' ],
		'date'     => '2026-07-11 08:40:00',
		'modified' => '2026-07-11 08:40:00',
		'path'     => 'wp-content/themes/atlas-editorial/',
		'lede'     => 'A magazine theme where every layout is a pattern, so the <em>next</em> person can change it.',
		'excerpt'  => 'Magazine block theme. Ten article patterns, a real byline system, and typography you set once in the style variations.',
		'version'  => '2.4.1',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '9,000+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Atlas Editorial ships ten article patterns and no page builder. Each pattern is a real block pattern, registered from a PHP file you can read, so inserting one gives an editor ordinary blocks they already know how to move. Nothing is locked, and nothing renders through a shortcode that breaks when the theme changes.',
			'The byline system handles the cases magazines actually have: two authors, an author and a photographer, a staff byline with no person attached. Each is a template part, not a filter chain, so overriding one is a matter of copying a file.',
			'Typography is set once in the style variations and inherited everywhere. There is no font picker in the Customizer, because a font picker in the Customizer is how a publication ends up with four typefaces.',
		],
		'install'  => [
			'Upload the theme folder to <code>wp-content/themes/</code>, or install the ZIP from <strong>Appearance → Themes → Add New</strong>.',
			'Activate it, then pick a style variation under <strong>Appearance → Editor → Styles</strong>.',
			'Assign your menus. The theme registers one primary location and one footer location.',
			'Insert any of the ten article patterns from the block inserter’s Patterns tab.',
		],
		'install_note' => 'No demo importer. The patterns are the demo.',
		'faq'      => [
			[ 'Can I use it without the block editor?', 'No. Every layout in Atlas is a block pattern or a template part; there is nothing left in PHP to hook into if you disable the editor.' ],
			[ 'How many style variations are there?', 'Four, two light and two dark. Each changes type, colour and spacing together — they are not palettes bolted onto one design.' ],
			[ 'Will my patterns survive a theme update?', 'Patterns you inserted are ordinary blocks in your content and are never touched. Patterns you did not insert are re-registered on update.' ],
		],
		'changelog' => [
			[ '2.4.1', '2026-07-11', "Patch: the byline pattern dropped its author link when a post had two authors.\nRaised the tested-up-to header to 6.8." ],
			[ '2.4.0', '2026-06-02', "Two new article patterns: standfirst-with-pull-quote, and gallery-led feature.\nFocus outlines on card links no longer clip against the card border." ],
			[ '2.2.0', '2026-02-14', "All ten article layouts became editor patterns. Nothing in the theme renders a layout in PHP any more.\nRemoved the last three Customizer panels." ],
		],
	],

	[
		'slug'     => 'blockwright',
		'title'    => 'Blockwright',
		'cat'      => 'plugins',
		'tags'     => [ 'tooling', 'block-editor' ],
		'date'     => '2026-06-30 14:05:00',
		'modified' => '2026-06-30 14:05:00',
		'path'     => 'wp-content/plugins/blockwright/blockwright.php',
		'lede'     => 'Scaffold a block from the admin, then read the code it wrote. Delete the plugin and the block <em>still works</em>.',
		'excerpt'  => 'Scaffold a custom block from the admin, then read the PHP and JavaScript it wrote into your theme. Delete the plugin and the block still works.',
		'version'  => '0.9.4',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '1,800+',
		'license'  => 'GPL-2.0+',
		'beta'     => true,
		'desc'     => [
			'Blockwright writes a block into your theme and then gets out of the way. You describe the block in a short admin form — name, attributes, whether it renders in PHP or in JavaScript — and it writes <code>block.json</code>, the edit component, the save component, and the registration call into a folder you choose.',
			'The output is code you would have written. There is no runtime dependency, no abstraction layer, and no <code>blockwright_render()</code> anywhere in it. Uninstall the plugin and every block it generated keeps working, because nothing it generated refers back to it.',
			'This is beta because the API for custom controls will change before 1.0. Blocks you generate today will keep working; the form you generate them from will not look the same.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Go to <strong>Tools → Blockwright</strong> and describe the block you want.',
			'Choose a destination folder inside your theme or your own plugin.',
			'Read the generated files before you ship them. That is the point.',
		],
		'install_note' => 'Requires a writable destination folder. It will tell you if it does not have one.',
		'faq'      => [
			[ 'Why is it still beta?', 'The control API is not settled. Everything else is; the generated output has been stable since 0.7.' ],
			[ 'Does it modify files it did not create?', 'Only one: it appends a single <code>register_block_type()</code> call to your theme’s functions file, and it tells you before it does.' ],
			[ 'Can it generate dynamic blocks?', 'Yes. Pick PHP rendering and it writes the render callback and the template alongside the editor code.' ],
		],
		'changelog' => [
			[ '0.9.4', '2026-06-30', "Scaffolded blocks now write their own block.json, so they register the way core expects rather than through a shim.\nGenerated edit components use the current @wordpress/components imports." ],
			[ '0.9.0', '2026-04-21', "Dynamic block generation: render callback, template file, and attribute defaults.\nThe destination picker no longer offers folders it cannot write to." ],
			[ '0.8.2', '2026-01-30', "Fixed: generated block.json used the plugin's text domain instead of the destination theme's." ],
		],
	],

	[
		'slug'     => 'revisionist',
		'title'    => 'Revisionist',
		'cat'      => 'plugins',
		'tags'     => [ 'revisions', 'performance', 'block-editor' ],
		'date'     => '2026-06-04 10:15:00',
		'modified' => '2026-06-12 09:00:00',
		'path'     => 'wp-content/plugins/revisionist/revisionist.php',
		'lede'     => 'Compare two revisions side by side, and restore a <em>single block</em> instead of the whole post.',
		'excerpt'  => 'Compare two revisions side by side, restore a single block instead of the whole post, and prune revisions on a schedule.',
		'version'  => '2.0.2',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '12,000+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'WordPress can already show you what changed between two revisions. Revisionist adds the part that was missing: restoring one block out of a revision without dragging the rest of the post back with it. Block markup is addressable, so this was always possible — nobody had built it.',
			'Pruning runs on a schedule you set, respects <code>WP_POST_REVISIONS</code> when that constant is defined, and never deletes the revision a post is currently autosaving into. It logs what it removed, so a surprising number the next morning has an explanation attached.',
			'On a site with 40,000 posts, the pruning job cut <code>wp_posts</code> by 61% and took eleven minutes. Those are the numbers from the site that made me write it.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Open any post with revisions and use <strong>Compare</strong> in the editor sidebar.',
			'Configure pruning under <strong>Tools → Revisions</strong>. It is off until you turn it on.',
		],
		'install_note' => 'Pruning is never enabled by a plugin update. You switch it on, or it stays off.',
		'faq'      => [
			[ 'Will pruning delete something I need?', 'It only removes revisions older than the window you set, and it never touches the current autosave. Run it in dry-run mode first — that mode exists for this question.' ],
			[ 'Does block-level restore work on classic content?', 'No. Classic content has no block boundaries to restore between, so the plugin falls back to whole-post restore and says so.' ],
			[ 'Does it slow down saving?', 'It adds one query on save. On the 40,000-post site above, that measured at under two milliseconds.' ],
		],
		'changelog' => [
			[ '2.0.2', '2026-06-04', "Block-level restore no longer creates an extra revision on save.\nPruning respects WP_POST_REVISIONS when it is set to a number." ],
			[ '2.0.0', '2026-02-28', "Scheduled pruning, with a dry-run mode and a log.\nDropped the settings page in favour of a Tools screen.\nMinimum PHP is now 8.1." ],
			[ '1.6.0', '2025-12-08', "Restore a single block instead of the whole post. Only possible because block markup is addressable." ],
		],
	],

	[
		'slug'     => 'quarry',
		'title'    => 'Quarry',
		'cat'      => 'themes',
		'tags'     => [ 'theme-json', 'accessibility' ],
		'date'     => '2026-05-22 12:00:00',
		'modified' => '2026-05-22 12:00:00',
		'path'     => 'wp-content/themes/quarry/',
		'lede'     => 'A portfolio theme for image-heavy work. Full-bleed media grid, four style variations, <em>no slider anywhere</em>.',
		'excerpt'  => 'Portfolio theme for image-heavy work. Full-bleed media grid, four style variations, no slider anywhere.',
		'version'  => '1.9.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '4,100+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Quarry is built around one assumption: the work is the interface. The media grid is full-bleed, the type is small and out of the way, and there is no slider — a slider shows one piece at a time and hides the rest behind a control nobody presses.',
			'Four style variations, two of them dark, all set in <code>theme.json</code>. Changing one changes colour, type and spacing together, because those three are one decision and splitting them into three pickers is how a portfolio ends up incoherent.',
			'Below 30rem the grid falls back to a single column rather than squeezing three. A thumbnail small enough to fit three across on a phone is not a thumbnail of anything.',
		],
		'install'  => [
			'Install and activate the theme.',
			'Pick a style variation under <strong>Appearance → Editor → Styles</strong>.',
			'Create a page, insert the <strong>Work Grid</strong> pattern, and point it at a category.',
		],
		'install_note' => 'Images are served through core’s responsive sizes. Nothing is resized on the fly.',
		'faq'      => [
			[ 'Can I add a slider?', 'Not from me. Any slider block will work in the theme; I just won’t ship one.' ],
			[ 'How large should uploads be?', '2400px on the long edge is plenty. The grid never requests larger than 1600.' ],
			[ 'Does it support video?', 'Yes, through core’s video block. The grid treats a video item the same as an image item.' ],
		],
		'changelog' => [
			[ '1.9.0', '2026-05-22', "Two new style variations, both dark.\nThe media grid now falls back to a single column below 30rem instead of squeezing three." ],
			[ '1.8.0', '2026-01-27', "Style variations replaced the old customizer panel. Colour and type are set in the editor, where you can see them." ],
			[ '1.6.2', '2025-10-14', "Fixed: grid items lost their focus ring in Safari when the item contained a video." ],
		],
	],

	[
		'slug'     => 'relay-notices',
		'title'    => 'Relay Notices',
		'cat'      => 'plugins',
		'tags'     => [ 'tooling', 'performance' ],
		'date'     => '2026-05-09 16:20:00',
		'modified' => '2026-05-09 16:20:00',
		'path'     => 'wp-content/plugins/relay-notices/relay-notices.php',
		'lede'     => 'Forward the admin notices that matter. Everything else <em>stays quiet</em>.',
		'excerpt'  => 'Forward admin notices that matter — failed updates, expired licences, PHP warnings — to email or Slack. Everything else stays quiet.',
		'version'  => '1.4.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '6,700+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'The admin notice area is where plugins go to shout. Relay Notices reads it, decides which notices are about your site failing rather than about someone’s upgrade offer, and forwards those to email or Slack.',
			'Classification is rule-based and the rules are visible. A notice matching a rule you can read gets forwarded; anything else is dropped. There is no model, no scoring, and nothing that changes its mind between releases.',
			'Digest mode collects everything into one message a day, which is the right frequency for a site that is working and the wrong frequency for a site that is not — so failures marked critical still go out immediately.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Add a delivery target under <strong>Tools → Relay</strong>: an email address, a Slack webhook, or both.',
			'Choose immediate or digest delivery. Critical failures ignore this setting.',
		],
		'install_note' => 'Slack webhooks are validated when you save them, not when they fail.',
		'faq'      => [
			[ 'Does it store notice content?', 'For 30 days, so the digest can include what it already sent. Nothing leaves your site except the messages you configured.' ],
			[ 'What counts as critical?', 'Failed automatic updates, fatal error recovery mode, database connection errors, and expired licences on plugins that stop working without one.' ],
			[ 'Can I add my own rules?', 'Yes, through a filter. There is a documented example in <code>readme.txt</code>.' ],
		],
		'changelog' => [
			[ '1.4.0', '2026-05-09', "Added a digest mode: one message a day instead of one per notice.\nSlack webhooks are validated when you save them, not when they fail." ],
			[ '1.3.0', '2026-02-03', "Rules are now visible and editable in the admin rather than filter-only.\nReduced the notice scan to one pass per request." ],
			[ '1.1.1', '2025-09-22', "Fixed: notices printed after admin_notices by misbehaving plugins were missed." ],
		],
	],

	[
		'slug'     => 'ledger',
		'title'    => 'Ledger',
		'cat'      => 'themes',
		'tags'     => [ 'accessibility', 'patterns' ],
		'date'     => '2026-04-18 09:30:00',
		'modified' => '2026-04-30 15:10:00',
		'path'     => 'wp-content/themes/ledger/',
		'lede'     => 'A documentation theme whose sidebar builds itself from your page hierarchy. <em>No menu to maintain.</em>',
		'excerpt'  => 'Documentation theme. Sidebar navigation builds itself from page hierarchy — no menu to maintain, no plugin to install.',
		'version'  => '1.2.3',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '2,300+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Documentation goes stale at the edges first, and the navigation is the edge. Ledger builds its sidebar from your page hierarchy, so moving a page moves its link and nobody has to remember to update a menu that only breaks for readers.',
			'Deep hierarchies stop indenting after four levels. Past that, indentation stops communicating structure and starts eating the column.',
			'The current page is marked with <code>aria-current</code>, not just a class, so it is announced as current rather than merely coloured differently.',
		],
		'install'  => [
			'Install and activate the theme.',
			'Create your documentation as pages, nested however the material nests.',
			'Set the top-level page as your front page, or leave it in the hierarchy — the sidebar handles both.',
		],
		'install_note' => 'No menu to assign. That is the feature.',
		'faq'      => [
			[ 'Can I reorder the sidebar?', 'Use the page order field. The sidebar reads menu_order first and title second.' ],
			[ 'Does it work with posts?', 'Posts get a simpler layout with no sidebar. Documentation is hierarchical; a blog is not.' ],
			[ 'What about search?', 'Core search, styled to match. Anything better than core search is a plugin’s job.' ],
		],
		'changelog' => [
			[ '1.2.3', '2026-04-18', "Sidebar navigation now marks the current page with aria-current, and deep hierarchies stop indenting after four levels." ],
			[ '1.2.0', '2026-01-12', "Sidebar collapses to a disclosure on narrow screens instead of stacking the whole tree above the content." ],
			[ '1.0.0', '2025-08-30', "First release." ],
		],
	],

	[
		'slug'     => 'ledger-child',
		'title'    => 'Ledger Child',
		'cat'      => 'themes',
		'tags'     => [ 'tooling' ],
		'date'     => '2026-04-18 09:35:00',
		'modified' => '2026-04-18 09:35:00',
		'path'     => 'wp-content/themes/ledger-child/',
		'lede'     => 'A starter child theme for Ledger. <em>Empty on purpose.</em>',
		'excerpt'  => 'Starter child theme for Ledger. Empty on purpose: a stylesheet, a functions file, and comments telling you where to write.',
		'version'  => '1.0.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => 'Free download',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Three files: a stylesheet with the right header, a functions file that enqueues the parent correctly, and a readme explaining which of Ledger’s template parts are worth overriding and which are not.',
			'Most child themes people write start by enqueueing the parent stylesheet the wrong way, because the wrong way was in a tutorial in 2014 and never left. This one does it the way that survives a parent update.',
			'There is nothing else in it. A starter child theme with features is a parent theme with extra steps.',
		],
		'install'  => [
			'Install Ledger first. A child theme without its parent does nothing.',
			'Install and activate Ledger Child.',
			'Write your overrides in <code>style.css</code> and <code>functions.php</code>.',
		],
		'install_note' => 'Free, and it will stay free. There is no version of this worth charging for.',
		'faq'      => [
			[ 'Why is this a separate download?', 'Because bundling it inside Ledger would mean updating Ledger overwrites your changes. That is the entire problem child themes solve.' ],
			[ 'Which files should I copy in?', 'Only the ones you are changing. The readme lists which template parts Ledger expects to be overridden.' ],
		],
		'changelog' => [
			[ '1.0.0', '2026-04-18', "First release, alongside Ledger 1.2.3." ],
		],
	],

	[
		'slug'     => 'sentinel-headers',
		'title'    => 'Sentinel Headers',
		'cat'      => 'plugins',
		'tags'     => [ 'security', 'performance' ],
		'date'     => '2026-03-19 11:45:00',
		'modified' => '2026-03-19 11:45:00',
		'path'     => 'wp-content/plugins/sentinel-headers/sentinel-headers.php',
		'lede'     => 'Security headers with a report-only mode, so you find out what breaks <em>before</em> your visitors do.',
		'excerpt'  => 'Content Security Policy and friends, with a report-only mode that tells you what would have broken before you enforce anything.',
		'version'  => '2.2.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '5,400+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Every security-headers plugin will happily set a Content Security Policy that breaks your checkout. Sentinel Headers starts in report-only mode, collects what <em>would</em> have been blocked for a week, and shows you that list before you enforce anything.',
			'It sets CSP, Referrer-Policy, Permissions-Policy, X-Content-Type-Options and HSTS. It does not set X-XSS-Protection, because that header has been harmful for years and plugins that still set it are copying each other.',
			'Reports are stored locally in a table you can drop. Nothing is sent to a reporting endpoint you do not control.',
		],
		'install'  => [
			'Install and activate the plugin. Report-only mode is on by default.',
			'Leave it for a week under real traffic.',
			'Read the report under <strong>Tools → Headers</strong>, then enforce.',
		],
		'install_note' => 'Enforcing on day one is how you find out your payment provider loads a script from a domain nobody documented.',
		'faq'      => [
			[ 'Will this break my site?', 'Not in report-only mode, which is where it starts. Enforcement is a decision you make after reading the report.' ],
			[ 'Does it work behind a CDN?', 'Yes, as long as the CDN forwards response headers. Most do; the readme lists the ones that need configuration.' ],
			[ 'Can I set headers per page?', 'Yes, through a filter. Doing it in the UI would produce a policy nobody can audit.' ],
		],
		'changelog' => [
			[ '2.2.0', '2026-03-19', "Permissions-Policy support, with the deprecated Feature-Policy header removed.\nReports are grouped by directive instead of by request." ],
			[ '2.0.0', '2025-12-02', "Report-only mode is now the default for new installs.\nDropped X-XSS-Protection entirely. Setting it is worse than not setting it.\nMinimum PHP is now 8.1." ],
			[ '1.7.3', '2025-07-08', "Security: the report viewer escaped directive names but not blocked URIs." ],
		],
	],

	[
		'slug'     => 'marginalia',
		'title'    => 'Marginalia',
		'cat'      => 'plugins',
		'tags'     => [ 'block-editor', 'accessibility' ],
		'date'     => '2026-02-25 13:20:00',
		'modified' => '2026-02-25 13:20:00',
		'path'     => 'wp-content/plugins/marginalia/marginalia.php',
		'lede'     => 'Editorial notes on a draft, anchored to the block they are about — and <em>never</em> published.',
		'excerpt'  => 'Editorial notes anchored to individual blocks. Visible to your team in the editor, invisible to everyone else.',
		'version'  => '1.5.1',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '3,900+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'An editor leaves a note on the third paragraph. The writer opens the draft and the note is on the third paragraph — not in an email, not in a comment thread that lost its context two revisions ago.',
			'Notes attach to block client IDs and survive reordering. If the block a note refers to is deleted, the note is kept and marked orphaned rather than silently vanishing with the thing it was about.',
			'Notes are stored in their own table and are never part of post content. There is no rendering path that could put one on the front end, which is a stronger guarantee than remembering to strip them.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Open any post and use the <strong>Notes</strong> panel in the editor sidebar.',
			'Give your editors the <code>edit_others_posts</code> capability if they do not have it. Notes follow that capability.',
		],
		'install_note' => 'Notes are deleted with the post. There is no archive, deliberately.',
		'faq'      => [
			[ 'Can a note leak to the front end?', 'There is no code path that outputs one. Notes live in their own table and the front end never queries it.' ],
			[ 'Do notes survive a revision restore?', 'Yes. They are attached to the post, not to a revision.' ],
			[ 'Is there email notification?', 'No. Use Relay Notices if you want that, or a webhook — the plugin fires an action for every new note.' ],
		],
		'changelog' => [
			[ '1.5.1', '2026-02-25', "Fixed: orphaned notes were counted in the unresolved badge.\nNote panel is now keyboard reachable from the block toolbar." ],
			[ '1.5.0', '2025-11-04', "Notes survive block reordering by tracking client IDs rather than positions." ],
			[ '1.0.0', '2025-05-19', "First release." ],
		],
	],

	[
		'slug'     => 'longhand',
		'title'    => 'Longhand',
		'cat'      => 'plugins',
		'tags'     => [ 'accessibility', 'performance', 'breaking' ],
		'date'     => '2026-01-16 10:00:00',
		'modified' => '2026-01-16 10:00:00',
		'path'     => 'wp-content/plugins/longhand/longhand.php',
		'lede'     => 'Typographic detail your theme forgot: real fractions, hanging punctuation, and <em>no orphans</em>.',
		'excerpt'  => 'Typographic refinement for post content — smart quotes done properly, hanging punctuation, widow prevention, and optical margin alignment.',
		'version'  => '4.0.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '7,200+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'WordPress has done curly quotes since 2004 and stopped there. Longhand handles the rest: hanging punctuation at the start of a line, real fraction glyphs, non-breaking spaces before a lone final word, and small caps for runs of capitals so an acronym stops shouting.',
			'Everything runs once at save time and is cached with the post. The front end reads a stored string; there is no filter chain running regular expressions over your content on every request.',
			'Version 4.0 dropped the widow-prevention setting that inserted <code>&amp;nbsp;</code> into headings. It caused more layout bugs than it prevented, and headings are short enough that a widow is a design problem rather than a text problem.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Resave any post you want processed, or run <code>wp longhand process --all</code>.',
			'Turn individual refinements off under <strong>Settings → Writing</strong> if your typeface fights one of them.',
		],
		'install_note' => 'Processing is idempotent. Running it twice changes nothing.',
		'faq'      => [
			[ 'Does it modify my stored content?', 'It stores a processed copy alongside the original. Deactivate the plugin and your content is exactly as you typed it.' ],
			[ 'What about languages other than English?', 'Quote styles follow the site locale. German, French and Polish conventions are implemented; others fall back to leaving quotes alone.' ],
			[ 'Why is this not in my theme?', 'Because you will change themes and this should not leave with it.' ],
		],
		'changelog' => [
			[ '4.0.0', '2026-01-16', "Removed widow prevention in headings. It caused more layout bugs than it prevented.\nProcessing moved to save time and is cached with the post.\nMinimum PHP is now 8.1." ],
			[ '3.4.0', '2025-08-11', "Optical margin alignment for quotation marks at the start of a block." ],
			[ '3.2.1', '2025-03-27', "Fixed: fraction replacement ran inside code blocks." ],
		],
	],

	[
		'slug'     => 'pressroom',
		'title'    => 'Pressroom',
		'cat'      => 'themes',
		'tags'     => [ 'patterns', 'accessibility', 'block-editor' ],
		'date'     => '2025-12-15 09:00:00',
		'modified' => '2025-12-15 09:00:00',
		'path'     => 'wp-content/themes/pressroom/',
		'lede'     => 'A newsroom theme built around the <em>desk</em>, not the reader: statuses, embargoes, and a front page you can rearrange in a minute.',
		'excerpt'  => 'Newsroom block theme with editorial statuses, embargo support, and a front page laid out from patterns rather than widgets.',
		'version'  => '3.0.1',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '1,400+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Most news themes are designed for the reader and then handed to a desk that has to rebuild the front page every morning through a widget screen. Pressroom inverts it: the front page is a template made of patterns, and rearranging it is dragging blocks.',
			'Embargo support is a template concern, not a plugin one — a post with a future embargo renders its shell and withholds its body, so the URL can be shared before the story is live.',
			'Every layout is keyboard reachable and every card has one link, not three. A card with a title link, an image link and a category link is three tab stops to reach the next card.',
		],
		'install'  => [
			'Install and activate the theme.',
			'Open <strong>Appearance → Editor → Templates → Front Page</strong> and rearrange the patterns.',
			'Set your desk’s statuses under <strong>Settings → Writing</strong>.',
		],
		'install_note' => 'The front page template is the only thing you need to touch to change the front page.',
		'faq'      => [
			[ 'Does it need an editorial workflow plugin?', 'No, but it will use one if it is there. Statuses come from the theme; assignments and calendars are a plugin’s job.' ],
			[ 'Is the embargo enforced?', 'The body is withheld at the template level and the REST response is filtered. It is not a substitute for not publishing something.' ],
			[ 'How many patterns?', 'Fourteen, covering lead, secondary, list, and two river layouts.' ],
		],
		'changelog' => [
			[ '3.0.1', '2025-12-15', "Fixed: embargoed posts leaked their excerpt into the REST response.\nCard focus rings no longer clip against the card edge." ],
			[ '3.0.0', '2025-10-01', "The front page is a block template. The widget-based layout is gone.\nDropped support for the classic editor entirely.\nMinimum WordPress is now 6.4." ],
			[ '2.6.0', '2025-06-11', "Embargo support, including a REST filter and a shareable pre-publish URL." ],
		],
	],

	[
		'slug'     => 'cartulary',
		'title'    => 'Cartulary',
		'cat'      => 'themes',
		'tags'     => [ 'theme-json', 'performance' ],
		'date'     => '2025-10-22 14:30:00',
		'modified' => '2025-10-22 14:30:00',
		'path'     => 'wp-content/themes/cartulary/',
		'lede'     => 'An archive theme for collections that outlive their software. <em>Nothing here depends on JavaScript.</em>',
		'excerpt'  => 'Archive theme for collections and catalogs. Server-rendered, paginated, and functional with JavaScript disabled.',
		'version'  => '1.1.4',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '860+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Cartulary is for material that has to still be readable in fifteen years: catalogs, finding aids, collections that were digitised once and will not be digitised again. Everything renders on the server, pagination is real links, and filtering is query strings.',
			'There is no infinite scroll, because an infinite scroll has no permalink and cannot be cited. Every view in this theme has a URL that can be written down.',
			'The whole theme is 34KB of CSS and no JavaScript at all. That is not a performance claim; it is a durability one.',
		],
		'install'  => [
			'Install and activate the theme.',
			'Register your collection as categories, or point the theme at an existing taxonomy under <strong>Appearance → Customize</strong>.',
			'Set your archive page size. The default is 50, which suits a catalog and not a blog.',
		],
		'install_note' => 'No build step, no dependencies, nothing to keep up to date but WordPress itself.',
		'faq'      => [
			[ 'Really no JavaScript?', 'None. The only interactive element is a disclosure, and that is a details element.' ],
			[ 'Can I use it for a blog?', 'You can. It will look like a catalog of blog posts, which may not be what you want.' ],
			[ 'Does it support IIIF?', 'Not directly. It renders whatever your media plugin outputs.' ],
		],
		'changelog' => [
			[ '1.1.4', '2025-10-22', "Fixed: pagination lost the active filter when a query string contained an encoded slash." ],
			[ '1.1.0', '2025-06-30', "Filtering by multiple taxonomies at once, still as plain query strings." ],
			[ '1.0.0', '2025-02-14', "First release." ],
		],
	],

	[
		'slug'     => 'stackframe',
		'title'    => 'Stackframe',
		'cat'      => 'plugins',
		'tags'     => [ 'tooling', 'performance', 'php-8' ],
		'date'     => '2025-09-08 17:00:00',
		'modified' => '2025-09-08 17:00:00',
		'path'     => 'wp-content/plugins/stackframe/stackframe.php',
		'lede'     => 'A query and hook profiler that stays out of the way until <em>something is slow</em>.',
		'excerpt'  => 'Query, hook and HTTP profiler with a flat overlay. Records slow requests in production without leaving the panel switched on.',
		'version'  => '0.4.2',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '2,700+',
		'license'  => 'GPL-2.0+',
		'beta'     => true,
		'desc'     => [
			'Stackframe profiles queries, hooks and outbound HTTP calls, then gets out of the way. The overlay is off unless you ask for it, and the recorder can run in production capturing only requests slower than a threshold you set.',
			'Slow-request recordings include the query, the calling hook, and the plugin the call came from — which is the only one of those three that tells you who to email.',
			'Beta because the storage format for recordings will change. Live profiling is stable and has been since 0.3.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Add <code>define( \'STACKFRAME\', true );</code> to <code>wp-config.php</code> to enable the overlay for administrators.',
			'Set a slow-request threshold under <strong>Tools → Stackframe</strong> to start recording.',
		],
		'install_note' => 'Without the constant, the plugin does nothing at all. That is deliberate.',
		'faq'          => [
			[ 'Is it safe in production?', 'The recorder is. The overlay is administrator-only and off unless the constant is defined.' ],
			[ 'How much overhead?', 'Around 3% with recording on and a 500ms threshold. Measured on PHP 8.2 with object caching.' ],
			[ 'Why beta?', 'The recording storage format is not settled. Everything you can see on screen is.' ],
		],
		'changelog' => [
			[ '0.4.2', '2025-09-08', "Attribute the calling plugin for outbound HTTP requests.\nOverlay no longer loads its own copy of the stylesheet on every admin page." ],
			[ '0.4.0', '2025-05-02', "Slow-request recording in production, behind a configurable threshold." ],
			[ '0.3.0', '2025-01-20', "Hook profiling alongside query profiling." ],
		],
	],

	[
		'slug'     => 'slate',
		'title'    => 'Slate',
		'cat'      => 'themes',
		'tags'     => [ 'accessibility', 'theme-json', 'performance' ],
		'date'     => '2025-07-30 11:00:00',
		'modified' => '2025-07-30 11:00:00',
		'path'     => 'wp-content/themes/slate/',
		'lede'     => 'A writing theme with one column, one typeface, and <em>nothing else</em>.',
		'excerpt'  => 'Minimal blog theme: one column, one typeface, two style variations. Everything else was left out on purpose.',
		'version'  => '2.7.0',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '18,000+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Slate is one column at a comfortable measure, one typeface at three weights, and a footer. There is no sidebar, no related posts, no author box, and no share buttons, because every one of those is a thing between the reader and the sentence they were reading.',
			'Two style variations, light and dark, both set from <code>theme.json</code>. The dark one is a real dark theme rather than an inverted light one — the type weight drops a step, because the same weight looks heavier on a dark ground.',
			'It is the most installed thing I have written, which I have made peace with.',
		],
		'install'  => [
			'Install and activate the theme.',
			'Choose light or dark under <strong>Appearance → Editor → Styles</strong>.',
			'Write something.',
		],
		'install_note' => 'There is no setup beyond this. That is the whole pitch.',
		'faq'          => [
			[ 'Can I add a sidebar?', 'A child theme can. I will not be adding one.' ],
			[ 'Why only one typeface?', 'Because two typefaces is a design decision and this theme does not make design decisions for you beyond the ones it cannot avoid.' ],
			[ 'Is it fast?', '11KB of CSS, no JavaScript, no webfont unless you add one. Yes.' ],
		],
		'changelog' => [
			[ '2.7.0', '2025-07-30', "Dark variation drops type weight by one step. The same weight reads heavier on a dark ground.\nRaised the tested-up-to header." ],
			[ '2.5.0', '2025-03-11', "Converted to a block theme. The classic version stays available and supported until 2027." ],
			[ '2.0.0', '2024-11-05', "Removed the sidebar, the author box and the share buttons.\nMinimum WordPress is now 6.1." ],
		],
	],

	[
		'slug'     => 'ferrule',
		'title'    => 'Ferrule',
		'cat'      => 'plugins',
		'tags'     => [ 'gdpr', 'security', 'performance' ],
		'date'     => '2025-06-17 15:45:00',
		'modified' => '2025-06-17 15:45:00',
		'path'     => 'wp-content/plugins/ferrule/ferrule.php',
		'lede'     => 'Find out which uploads are actually used, then delete the rest <em>with the receipts to prove it</em>.',
		'excerpt'  => 'Audits the media library for unused uploads, shows what references each file, and deletes safely with a restore window.',
		'version'  => '1.0.3',
		'wp'       => 'WP 6.4',
		'tested'   => '6.8',
		'php'      => '8.1',
		'installs' => '4,600+',
		'license'  => 'GPL-2.0+',
		'beta'     => false,
		'desc'     => [
			'Media libraries grow until someone is afraid to touch them. Ferrule scans post content, meta, options, term descriptions and widget data for every attachment, then shows you which files nothing references — and, for the ones that are referenced, exactly where.',
			'Deletion moves files to a quarantine folder for a window you set, so an unreferenced file that turned out to be referenced by something the scanner cannot see is recoverable. Nothing is unlinked until the window closes.',
			'On a 60,000-file library, the first scan freed 41GB. Most of it was thumbnail sizes registered by themes that had been switched off years earlier.',
		],
		'install'  => [
			'Install and activate the plugin.',
			'Run the first scan under <strong>Tools → Ferrule</strong>. Expect it to take a while on a large library.',
			'Review the unreferenced list before deleting anything.',
		],
		'install_note' => 'The quarantine window defaults to 30 days. Shorten it once you trust the scanner, not before.',
		'faq'          => [
			[ 'What can the scanner not see?', 'Hardcoded URLs in theme files, and references inside a page builder that stores its data in a format it does not document. Both are listed in the readme.' ],
			[ 'Does it delete registered thumbnail sizes?', 'Only for sizes no active theme or plugin registers, and only after you confirm the list.' ],
			[ 'Can I run it from WP-CLI?', 'Yes. <code>wp ferrule scan</code> and <code>wp ferrule purge --older-than=30d</code>.' ],
		],
		'changelog' => [
			[ '1.0.3', '2025-06-17', "Scanner now reads term descriptions and widget data, which it previously skipped.\nQuarantine restores keep the original attachment ID." ],
			[ '1.0.1', '2025-04-02', "Fixed: the scan counted an attachment as referenced by its own attachment page." ],
			[ '1.0.0', '2025-02-24', "First release." ],
		],
	],
];

foreach ( glob( __DIR__ . '/products/batch-*.php' ) as $batch ) {
	$products = array_merge( $products, require $batch );
}

usort(
	$products,
	static function ( $a, $b ) {
		return strcmp( $b['date'], $a['date'] );
	}
);

$product_cap = 100;
$excluded    = array_slice( $products, $product_cap );
$products    = array_slice( $products, 0, $product_cap );

$pages = [
	[
		'slug'     => 'support',
		'title'    => 'Support and licensing',
		'date'     => '2026-07-28 08:00:00',
		'modified' => '2026-07-28 08:00:00',
		'excerpt'  => 'What you get, what you don’t, and what happens to your site if I <em>disappear</em>.',
		'template' => '',
		'content'  => <<<'HTML'
<!-- wp:heading {"anchor":"updates"} -->
<h2 class="wp-block-heading" id="updates">Updates</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Updates arrive through the WordPress updater, the same screen you already use for everything else. There is no licence key to paste and no separate update server that can go offline and strand you on an old version.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Every product follows semantic versioning, honestly: a patch fixes something, a minor adds something, a major breaks something and says so in the changelog before the list of changes.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Minor and patch updates are safe to auto-update. I turn them on for my own sites. Major versions are worth reading first.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"support"} -->
<h2 class="wp-block-heading" id="support">What support covers</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Support is email, answered by the person who wrote the code, usually inside two business days. It covers:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>Something in a theme or plugin behaves differently than documented.</li><!-- /wp:list-item --><!-- wp:list-item --><li>A conflict with core, or with another plugin, that I can reproduce.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Questions about how a feature is meant to be used.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>It does not cover building your site, writing custom CSS for your design, or debugging code you or another developer wrote. I’ll usually point you at the right hook and let you take it from there — and if you’d rather I did the work, ask and I’ll quote it.</p>
<!-- /wp:paragraph -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph --><p>If a bug is real, it gets fixed in the next patch and you get told which version to update to. No support tier changes that.</p><!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:heading {"anchor":"compatibility"} -->
<h2 class="wp-block-heading" id="compatibility">Compatibility</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Everything is tested against the last three major WordPress releases and both actively supported PHP versions before a tag goes out. The <code>Tested up to</code> header in each product is the real number, not an aspiration.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>When a WordPress release breaks something, the fix ships as a patch within a week of the release candidate — not after the final version lands and your site is already broken.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Minimum versions</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>WordPress 6.4 or newer, because everything relies on block templates.</li><!-- /wp:list-item --><!-- wp:list-item --><li>PHP 8.1 or newer. Older versions no longer get security fixes from PHP itself.</li><!-- /wp:list-item --><!-- wp:list-item --><li>No requirement on your database beyond what core requires.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"anchor":"licence"} -->
<h2 class="wp-block-heading" id="licence">Licensing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Everything here is GPL-2.0-or-later. That is not a marketing decision, it’s the licence WordPress itself uses, and it means you already have the rights that matter:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>Use it on as many sites as you like, yours or a client’s.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Read, change, and fork the code. Ship your fork if you want to.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Keep using the version you have, forever, whether or not you keep paying.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>Paying gets you updates, support, and the next version — not permission. If you stop paying, nothing on your site stops working.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"handover"} -->
<h2 class="wp-block-heading" id="handover">If I stop</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Every product’s full source lives in a public repository, and every release is tagged there. If I stop shipping, you or any developer you hire can keep it going without asking anyone.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>There is no obfuscated code, no compiled asset without its source, and no phone-home. You can read the whole thing in an afternoon, which is the point.</p>
<!-- /wp:paragraph -->
HTML
	],

	[
		'slug'     => 'contact',
		'title'    => 'Contact',
		'date'     => '2026-07-28 08:05:00',
		'modified' => '2026-07-28 08:05:00',
		'excerpt'  => 'One inbox, one person. Tell me which product and which version, and I can usually answer in the <em>first reply</em>.',
		'template' => 'template-pages/template-contact.php',
		'content'  => <<<'HTML'
<!-- wp:heading {"anchor":"bugs"} -->
<h2 class="wp-block-heading" id="bugs">Reporting a bug</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Three things make a bug fixable in one round instead of four: the version you’re on, what you expected to happen, and what happened instead. Everything else I can usually work out.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>If you can reproduce it on a fresh install, say so — that rules out half the possibilities before I start. If you can’t, that’s useful too.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Security issues go straight to <a href="mailto:security@example.com">security@example.com</a> and get looked at the same day. Please don’t open a public issue for those.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"work"} -->
<h2 class="wp-block-heading" id="work">Custom work</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>I take on a small amount of build work each quarter, usually block themes and editor tooling for publishers. I quote fixed prices against a written scope, and I don’t take retainers.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>If your project needs a plugin that doesn’t exist yet, say what it should do rather than how it should work. That’s the part I’m good at.</p>
<!-- /wp:paragraph -->
HTML
	],

	[
		'slug'     => 'releases',
		'title'    => 'Releases',
		'date'     => '2026-07-28 08:10:00',
		'modified' => '2026-07-28 08:10:00',
		'excerpt'  => 'Every tag, newest first. Version numbers mean what they say: patch fixes, minor adds, major breaks something.',
		'template' => 'template-pages/template-releases.php',
		'content'  => '',
	],
];

function build_content( $product ) {

	$out = "<!-- wp:heading {\"anchor\":\"description\"} -->\n"
		. "<h2 class=\"wp-block-heading\" id=\"description\">Description</h2>\n"
		. "<!-- /wp:heading -->\n\n";

	foreach ( $product['desc'] as $paragraph ) {
		$out .= "<!-- wp:paragraph -->\n<p>{$paragraph}</p>\n<!-- /wp:paragraph -->\n\n";
	}

	$out .= "<!-- wp:heading {\"anchor\":\"screens\"} -->\n"
		. "<h2 class=\"wp-block-heading\" id=\"screens\">Screenshots</h2>\n"
		. "<!-- /wp:heading -->\n\n"
		. "<!-- wp:paragraph -->\n"
		. "<p>Numbered the way they ship in <code>/assets/</code>. Click any one to see it full width.</p>\n"
		. "<!-- /wp:paragraph -->\n\n"
		. "<!-- wp:shortcode -->\n[gallery]\n<!-- /wp:shortcode -->\n\n";

	$out .= "<!-- wp:heading {\"anchor\":\"install\"} -->\n"
		. "<h2 class=\"wp-block-heading\" id=\"install\">Installation</h2>\n"
		. "<!-- /wp:heading -->\n\n"
		. "<!-- wp:list -->\n<ul class=\"wp-block-list\">";

	foreach ( $product['install'] as $step ) {
		$out .= "<!-- wp:list-item --><li>{$step}</li><!-- /wp:list-item -->";
	}

	$out .= "</ul>\n<!-- /wp:list -->\n\n"
		. "<!-- wp:paragraph -->\n<p>{$product['install_note']}</p>\n<!-- /wp:paragraph -->\n\n";

	$out .= "<!-- wp:heading {\"anchor\":\"faq\"} -->\n"
		. "<h2 class=\"wp-block-heading\" id=\"faq\">Frequently asked questions</h2>\n"
		. "<!-- /wp:heading -->\n\n";

	foreach ( $product['faq'] as $pair ) {
		$out .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">{$pair[0]}</h3>\n<!-- /wp:heading -->\n\n"
			. "<!-- wp:paragraph -->\n<p>{$pair[1]}</p>\n<!-- /wp:paragraph -->\n\n";
	}

	return rtrim( $out );
}

$out = '';
$out .= "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\n";
$out .= "<!--\n";
$out .= "\tWP Showoff demo content.\n";
$out .= "\tImport with Tools > Import > WordPress, or with the wp import command.\n";
$out .= "\tThen run wp-showoff-demo-setup.sh to set the Customizer values, the menu\n";
$out .= "\tand the front page: a WXR file carries none of those.\n";
$out .= "\tSee README.md beside this file.\n";
$out .= "-->\n";
$out .= "<rss version=\"2.0\"\n";
$out .= "\txmlns:excerpt=\"http://wordpress.org/export/1.2/excerpt/\"\n";
$out .= "\txmlns:content=\"http://purl.org/rss/1.0/modules/content/\"\n";
$out .= "\txmlns:wfw=\"http://wellformedweb.org/CommentAPI/\"\n";
$out .= "\txmlns:dc=\"http://purl.org/dc/elements/1.1/\"\n";
$out .= "\txmlns:wp=\"http://wordpress.org/export/1.2/\"\n>\n";
$out .= "<channel>\n";
$out .= "\t<title>WP Showoff Demo</title>\n";
$out .= "\t<link>" . SITE . "</link>\n";
$out .= "\t<description>Demo content for the WP Showoff theme.</description>\n";
$out .= "\t<pubDate>" . rfc2822( '2026-08-11 12:00:00' ) . "</pubDate>\n";
$out .= "\t<language>en-US</language>\n";
$out .= "\t<wp:wxr_version>1.2</wp:wxr_version>\n";
$out .= "\t<wp:base_site_url>" . SITE . "</wp:base_site_url>\n";
$out .= "\t<wp:base_blog_url>" . SITE . "</wp:base_blog_url>\n\n";

$out .= "\t<wp:author>\n";
$out .= "\t\t<wp:author_id>1</wp:author_id>\n";
$out .= "\t\t<wp:author_login>" . cdata( AUTHOR ) . "</wp:author_login>\n";
$out .= "\t\t<wp:author_email>" . cdata( 'fris@example.com' ) . "</wp:author_email>\n";
$out .= "\t\t<wp:author_display_name>" . cdata( AUTHOR ) . "</wp:author_display_name>\n";
$out .= "\t\t<wp:author_first_name>" . cdata( '' ) . "</wp:author_first_name>\n";
$out .= "\t\t<wp:author_last_name>" . cdata( '' ) . "</wp:author_last_name>\n";
$out .= "\t</wp:author>\n\n";

foreach ( $categories as $slug => $cat ) {
	$out .= "\t<wp:category>\n";
	$out .= "\t\t<wp:term_id>0</wp:term_id>\n";
	$out .= "\t\t<wp:category_nicename>" . cdata( $slug ) . "</wp:category_nicename>\n";
	$out .= "\t\t<wp:category_parent>" . cdata( '' ) . "</wp:category_parent>\n";
	$out .= "\t\t<wp:cat_name>" . cdata( $cat['name'] ) . "</wp:cat_name>\n";
	$out .= "\t\t<wp:category_description>" . cdata( $cat['description'] ) . "</wp:category_description>\n";
	$out .= termmeta( 'wp_showoff_term_note', $cat['note'] );
	$out .= "\t</wp:category>\n";
}
$out .= "\n";

foreach ( $tags as $slug => $tag ) {
	$out .= "\t<wp:tag>\n";
	$out .= "\t\t<wp:term_id>0</wp:term_id>\n";
	$out .= "\t\t<wp:tag_slug>" . cdata( $slug ) . "</wp:tag_slug>\n";
	$out .= "\t\t<wp:tag_name>" . cdata( $tag['name'] ) . "</wp:tag_name>\n";
	$out .= "\t\t<wp:tag_description>" . cdata( '' ) . "</wp:tag_description>\n";
	$out .= termmeta( 'wp_showoff_term_note', $tag['note'] );
	$out .= "\t</wp:tag>\n";
}
$out .= "\n";

$post_id = 100;

foreach ( $products as $product ) {

	++$post_id;

	$content   = build_content( $product );
	$changelog = [];

	foreach ( $product['changelog'] as $row ) {
		$changelog[] = [
			'version' => $row[0],
			'date'    => $row[1],
			'entries' => $row[2],
		];
	}

	$out .= "\t<item>\n";
	$out .= "\t\t<title>" . cdata( $product['title'] ) . "</title>\n";
	$out .= "\t\t<link>" . SITE . "/" . $product['slug'] . "/</link>\n";
	$out .= "\t\t<pubDate>" . rfc2822( $product['date'] ) . "</pubDate>\n";
	$out .= "\t\t<dc:creator>" . cdata( AUTHOR ) . "</dc:creator>\n";
	$out .= "\t\t<guid isPermaLink=\"false\">" . SITE . "/?p=" . $post_id . "</guid>\n";
	$out .= "\t\t<description></description>\n";
	$out .= "\t\t<content:encoded>" . cdata( $content ) . "</content:encoded>\n";
	$out .= "\t\t<excerpt:encoded>" . cdata( $product['excerpt'] ) . "</excerpt:encoded>\n";
	$out .= "\t\t<wp:post_id>" . $post_id . "</wp:post_id>\n";
	$out .= "\t\t<wp:post_date>" . cdata( $product['date'] ) . "</wp:post_date>\n";
	$out .= "\t\t<wp:post_date_gmt>" . cdata( gmt( $product['date'] ) ) . "</wp:post_date_gmt>\n";
	$out .= "\t\t<wp:post_modified>" . cdata( $product['modified'] ) . "</wp:post_modified>\n";
	$out .= "\t\t<wp:post_modified_gmt>" . cdata( gmt( $product['modified'] ) ) . "</wp:post_modified_gmt>\n";
	$out .= "\t\t<wp:comment_status>" . cdata( 'closed' ) . "</wp:comment_status>\n";
	$out .= "\t\t<wp:ping_status>" . cdata( 'closed' ) . "</wp:ping_status>\n";
	$out .= "\t\t<wp:post_name>" . cdata( $product['slug'] ) . "</wp:post_name>\n";
	$out .= "\t\t<wp:status>" . cdata( 'publish' ) . "</wp:status>\n";
	$out .= "\t\t<wp:post_parent>0</wp:post_parent>\n";
	$out .= "\t\t<wp:menu_order>0</wp:menu_order>\n";
	$out .= "\t\t<wp:post_type>" . cdata( 'post' ) . "</wp:post_type>\n";
	$out .= "\t\t<wp:post_password>" . cdata( '' ) . "</wp:post_password>\n";
	$out .= "\t\t<wp:is_sticky>0</wp:is_sticky>\n";

	$cat = $categories[ $product['cat'] ];
	$out .= "\t\t<category domain=\"category\" nicename=\"" . $product['cat'] . "\">" . cdata( $cat['name'] ) . "</category>\n";

	foreach ( $product['tags'] as $tag_slug ) {
		$out .= "\t\t<category domain=\"post_tag\" nicename=\"" . $tag_slug . "\">" . cdata( $tags[ $tag_slug ]['name'] ) . "</category>\n";
	}

	$out .= meta( '_wp_showoff_path', $product['path'] );
	$out .= meta( '_wp_showoff_lede', $product['lede'] );
	$out .= meta( '_wp_showoff_version', $product['version'] );
	$out .= meta( '_wp_showoff_requires_wp', $product['wp'] );
	$out .= meta( '_wp_showoff_tested', $product['tested'] );
	$out .= meta( '_wp_showoff_requires_php', $product['php'] );
	$out .= meta( '_wp_showoff_installs', $product['installs'] );
	$out .= meta( '_wp_showoff_license', $product['license'] );
	$out .= meta( '_wp_showoff_cta_url', SITE . '/downloads/' . $product['slug'] . '-' . $product['version'] . '.zip' );

	if ( $product['beta'] ) {
		$out .= meta( '_wp_showoff_beta', '1' );
	}

	$out .= meta( '_wp_showoff_changelog', serialize( $changelog ) );

	$out .= "\t</item>\n\n";
}

foreach ( $pages as $page ) {

	++$post_id;

	$out .= "\t<item>\n";
	$out .= "\t\t<title>" . cdata( $page['title'] ) . "</title>\n";
	$out .= "\t\t<link>" . SITE . "/" . $page['slug'] . "/</link>\n";
	$out .= "\t\t<pubDate>" . rfc2822( $page['date'] ) . "</pubDate>\n";
	$out .= "\t\t<dc:creator>" . cdata( AUTHOR ) . "</dc:creator>\n";
	$out .= "\t\t<guid isPermaLink=\"false\">" . SITE . "/?page_id=" . $post_id . "</guid>\n";
	$out .= "\t\t<description></description>\n";
	$out .= "\t\t<content:encoded>" . cdata( $page['content'] ) . "</content:encoded>\n";
	$out .= "\t\t<excerpt:encoded>" . cdata( $page['excerpt'] ) . "</excerpt:encoded>\n";
	$out .= "\t\t<wp:post_id>" . $post_id . "</wp:post_id>\n";
	$out .= "\t\t<wp:post_date>" . cdata( $page['date'] ) . "</wp:post_date>\n";
	$out .= "\t\t<wp:post_date_gmt>" . cdata( gmt( $page['date'] ) ) . "</wp:post_date_gmt>\n";
	$out .= "\t\t<wp:post_modified>" . cdata( $page['modified'] ) . "</wp:post_modified>\n";
	$out .= "\t\t<wp:post_modified_gmt>" . cdata( gmt( $page['modified'] ) ) . "</wp:post_modified_gmt>\n";
	$out .= "\t\t<wp:comment_status>" . cdata( 'closed' ) . "</wp:comment_status>\n";
	$out .= "\t\t<wp:ping_status>" . cdata( 'closed' ) . "</wp:ping_status>\n";
	$out .= "\t\t<wp:post_name>" . cdata( $page['slug'] ) . "</wp:post_name>\n";
	$out .= "\t\t<wp:status>" . cdata( 'publish' ) . "</wp:status>\n";
	$out .= "\t\t<wp:post_parent>0</wp:post_parent>\n";
	$out .= "\t\t<wp:menu_order>0</wp:menu_order>\n";
	$out .= "\t\t<wp:post_type>" . cdata( 'page' ) . "</wp:post_type>\n";
	$out .= "\t\t<wp:post_password>" . cdata( '' ) . "</wp:post_password>\n";
	$out .= "\t\t<wp:is_sticky>0</wp:is_sticky>\n";

	if ( '' !== $page['template'] ) {
		$out .= meta( '_wp_page_template', $page['template'] );
	}

	$out .= "\t</item>\n\n";
}

$out .= "</channel>\n</rss>\n";

echo $out;
