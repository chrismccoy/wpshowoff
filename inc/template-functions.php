<?php
/**
 * Helper functions.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Words per minute used for the reading time estimate.
 */
const WP_SHOWOFF_WPM = 200;

/**
 * Ceiling on how many results the search chips will count.
 */
const WP_SHOWOFF_CHIP_SCAN_LIMIT = 300;

/**
 * Hard ceiling on how many posts one band may render.
 */
const WP_SHOWOFF_BAND_CEILING = 96;

/**
 * Most terms one chip row may list.
 */
const WP_SHOWOFF_CHIP_TERM_LIMIT = 20;

/**
 * Most category bands the release index may render on one page.
 */
const WP_SHOWOFF_INDEX_TERM_LIMIT = 12;

/**
 * Key prefix for caches that a content change invalidates.
 */
const WP_SHOWOFF_STAMPED_PREFIX = 'wp_showoff_g';

/**
 * Key prefix for caches that carry their own invalidation stamp.
 */
const WP_SHOWOFF_POST_PREFIX = 'wp_showoff_p';

/**
 * Get the theme version.
 */
function wp_showoff_version() {

	static $version = null;

	if ( null !== $version ) {
		return $version;
	}

	$version = (string) wp_get_theme()->get( 'Version' );

	if ( ! defined( 'WP_SHOWOFF_VERSION' ) ) {
		define( 'WP_SHOWOFF_VERSION', $version );
	}

	return $version;
}

function wp_showoff_is_dev() {

	static $dev = null;

	if ( null !== $dev ) {
		return $dev;
	}

	$dev = ( defined( 'WP_DEBUG' ) && WP_DEBUG )
		|| ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );

	$dev = (bool) apply_filters( 'wp_showoff_is_dev', $dev );

	return $dev;
}

/**
 * Get every Customizer default, keyed by setting ID.
 */
function wp_showoff_defaults() {

	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$theme = wp_get_theme();
	$name  = get_bloginfo( 'name' );
	$email = (string) get_option( 'admin_email' );

	$requires_wp  = $theme->get( 'RequiresWP' ) ? $theme->get( 'RequiresWP' ) : '6.4';
	$requires_php = $theme->get( 'RequiresPHP' ) ? $theme->get( 'RequiresPHP' ) : '8.1';

	$defaults = [

		// Site chrome.
		'wp_showoff_palette'               => '',
		'wp_showoff_navbar_title'          => sprintf( __( 'style.css  /  %s', 'wp-showoff' ), $name ),
		'wp_showoff_footer_note'           => __( 'GPL-2.0-or-later &nbsp;·&nbsp; every plugin and theme, no exceptions', 'wp-showoff' ),
		'wp_showoff_footer_email'          => $email,

		// Front page header block.
		'wp_showoff_hero_name'             => $name,
		'wp_showoff_hero_desc'             => get_bloginfo( 'description' ),
		'wp_showoff_hero_author'           => (string) $theme->get( 'Author' ),
		'wp_showoff_hero_author_email'     => $email,
		'wp_showoff_hero_author_uri'       => (string) $theme->get( 'AuthorURI' ),
		'wp_showoff_hero_text_domain'      => (string) $theme->get( 'TextDomain' ),
		'wp_showoff_hero_license'          => 'GPL-2.0-or-later',
		'wp_showoff_hero_stat_1'           => sprintf(
			__( 'Requires at least <b>%s</b>', 'wp-showoff' ),
			$requires_wp
		),
		'wp_showoff_hero_stat_2'           => sprintf(
			__( 'Tested up to <b>%s</b>', 'wp-showoff' ),
			'6.8'
		),
		'wp_showoff_hero_stat_3'           => sprintf(
			__( 'Requires PHP <b>%s</b>', 'wp-showoff' ),
			$requires_php
		),
		'wp_showoff_hero_stat_4'           => sprintf(
			__( 'Shipping since <b>%s</b>', 'wp-showoff' ),
			wp_date( 'Y' )
		),

		// Front page bands.
		'wp_showoff_themes_category'       => 0,
		'wp_showoff_plugins_category'      => 0,
		'wp_showoff_band_count'            => 4,
		'wp_showoff_index_band_count'      => 24,

		// Front page support columns.
		'wp_showoff_support_heading'       => __( 'Support', 'wp-showoff' ),
		'wp_showoff_support_1_title'       => __( 'Updates', 'wp-showoff' ),
		'wp_showoff_support_1_body'        => __( 'Delivered through the WordPress updater, same as anything from the directory. No separate licence server to go down.', 'wp-showoff' ),
		'wp_showoff_support_2_title'       => __( 'Compatibility', 'wp-showoff' ),
		'wp_showoff_support_2_body'        => __( 'Tested against the last three major releases and both supported PHP versions before every tag.', 'wp-showoff' ),
		'wp_showoff_support_3_title'       => __( 'Questions', 'wp-showoff' ),
		'wp_showoff_support_3_body'        => __( 'Replies inside two business days, from the person who wrote the code.', 'wp-showoff' ),
		'wp_showoff_contact_page'          => 0,
		'wp_showoff_support_page'          => 0,

		// Archive intros.
		'wp_showoff_archive_lede'          => __( 'Every tag, newest first. Version numbers mean what they say: patch fixes, minor adds, major breaks something.', 'wp-showoff' ),
		'wp_showoff_category_lede'         => __( 'One job each. If a plugin here needs a second settings page, it should have been <em>two plugins</em>.', 'wp-showoff' ),
		'wp_showoff_tag_lede'              => __( 'Releases that exist because of this tag, or that had to change when it did.', 'wp-showoff' ),
		'wp_showoff_search_lede'           => __( 'Searching product names, descriptions, and every changelog line.', 'wp-showoff' ),

		// Contact page card.
		'wp_showoff_contact_recipient'     => $email,
		'wp_showoff_contact_email'         => $email,
		'wp_showoff_contact_security_email' => '',
		'wp_showoff_contact_reply_time'    => __( '2 days', 'wp-showoff' ),
		'wp_showoff_contact_hours'         => __( 'Mon–Thu', 'wp-showoff' ),
		'wp_showoff_contact_timezone'      => wp_timezone_string(),
		'wp_showoff_contact_scope'         => __( 'GPL products', 'wp-showoff' ),
	];

	/**
	 * Filter the theme's Customizer defaults.
	 */
	$defaults = apply_filters( 'wp_showoff_defaults', $defaults );

	return $defaults;
}

/**
 * Build the breadcrumb trail from the site root to the current post or page.
 */
function wp_showoff_get_breadcrumbs() {

	if ( ! is_singular() && ! is_category() && ! is_tag() ) {
		return [];
	}

	if ( is_front_page() ) {
		return [];
	}

	$post_id = is_singular() ? (int) get_the_ID() : 0;

	static $memo = [];

	$memo_key = (int) get_queried_object_id() . ':' . $post_id;

	if ( isset( $memo[ $memo_key ] ) ) {
		return $memo[ $memo_key ];
	}

	$trail = [
		[
			'label' => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
			'type'  => 'home',
		],
	];

	$posts_page = (int) get_option( 'page_for_posts' );

	if ( ! is_page() && $posts_page ) {
		$trail[] = [
			'label' => get_the_title( $posts_page ),
			'url'   => (string) get_permalink( $posts_page ),
			'type'  => 'archive',
		];
	}

	if ( is_category() || is_tag() ) {

		$term = get_queried_object();

		if ( ! $term instanceof WP_Term ) {
			return [];
		}

		$type = is_tag() ? 'tag' : 'category';

		foreach ( array_reverse( (array) get_ancestors( $term->term_id, $term->taxonomy ) ) as $ancestor_id ) {

			$ancestor = get_term( $ancestor_id, $term->taxonomy );

			if ( $ancestor instanceof WP_Term ) {
				$trail[] = [
					'label' => $ancestor->name,
					'url'   => (string) get_term_link( $ancestor ),
					'type'  => $type,
				];
			}
		}

		$trail[] = [
			'label' => $term->name,
			'url'   => (string) get_term_link( $term ),
			'type'  => $type,
		];

		$memo[ $memo_key ] = (array) apply_filters( 'wp_showoff_breadcrumbs', $trail, $post_id );

		return $memo[ $memo_key ];
	}

	if ( is_single() ) {

		$categories = get_the_category( $post_id );

		if ( ! empty( $categories ) ) {

			$primary = $categories[0];

			foreach ( array_reverse( (array) get_ancestors( $primary->term_id, 'category' ) ) as $ancestor_id ) {

				$ancestor = get_term( $ancestor_id, 'category' );

				if ( $ancestor instanceof WP_Term ) {
					$trail[] = [
						'label' => $ancestor->name,
						'url'   => (string) get_category_link( $ancestor->term_id ),
						'type'  => 'category',
					];
				}
			}

			$trail[] = [
				'label' => $primary->name,
				'url'   => (string) get_category_link( $primary->term_id ),
				'type'  => 'category',
			];
		}
	}

	if ( is_page() ) {

		foreach ( array_reverse( (array) get_post_ancestors( $post_id ) ) as $ancestor_id ) {
			$trail[] = [
				'label' => get_the_title( $ancestor_id ),
				'url'   => (string) get_permalink( $ancestor_id ),
				'type'  => 'page',
			];
		}
	}

	$trail[] = [
		'label' => get_the_title( $post_id ),
		'url'   => (string) get_permalink( $post_id ),
		'type'  => is_page() ? 'page' : 'post',
	];

	/**
	 * Filter the breadcrumb trail.
	 */
	$memo[ $memo_key ] = (array) apply_filters( 'wp_showoff_breadcrumbs', $trail, $post_id );

	return $memo[ $memo_key ];
}

/**
 * Get the inline mark for a breadcrumb step.
 */
function wp_showoff_breadcrumb_icon( $type ) {

	$icons = [
		'home'     => 'house',
		'archive'  => 'archive',
		'category' => 'folder',
		'tag'      => 'hashtag',
		'page'     => 'file',
		'post'     => 'file',
	];

	$icons = (array) apply_filters( 'wp_showoff_breadcrumb_icons', $icons, $type );

	return isset( $icons[ $type ] ) ? (string) $icons[ $type ] : '';
}

/**
 * Get the intro sentence for a term archive.
 */
function wp_showoff_term_lede( $fallback_key ) {

	$term = get_queried_object();

	if ( $term instanceof WP_Term ) {

		$description = term_description( $term );

		if ( is_string( $description ) && '' !== trim( wp_strip_all_tags( $description ) ) ) {
			return $description;
		}
	}

	return (string) wp_showoff_mod( $fallback_key );
}

/**
 * Clamp a band limit to something a page can actually render.
 */
function wp_showoff_sanitize_band_limit( $value ) {

	$value = absint( $value );

	if ( $value < 1 ) {
		return 1;
	}

	return min( $value, WP_SHOWOFF_BAND_CEILING );
}

/**
 * Read a Customizer value, falling back to its registered default.
 */
function wp_showoff_mod( $key ) {

	$defaults = wp_showoff_defaults();

	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

/**
 * Get the current cache generation.
 */
function wp_showoff_cache_version( $refresh = false ) {

	static $version = null;

	if ( $refresh || null === $version ) {
		$version = (int) get_option( 'wp_showoff_cache_version', 1 );
	}

	return $version;
}

/**
 * Invalidate every cache the theme owns.
 */
function wp_showoff_flush_caches() {

	static $flushed = false;

	if ( $flushed ) {
		return;
	}

	$flushed = true;

	$next = wp_showoff_cache_version() + 1;

	// Autoloaded only where no object cache is there to make the read free.
	update_option( 'wp_showoff_cache_version', $next, ! wp_showoff_has_object_cache() );

	// Anything cached later in this same request belongs to the new generation.
	wp_showoff_cache_version( true );

	if ( ! wp_showoff_has_object_cache() ) {
		wp_showoff_delete_stamped_transients();
	}
}

/**
 * Delete every generation-stamped transient the theme has written.
 */
function wp_showoff_delete_stamped_transients() {

	global $wpdb;

	if ( ! $wpdb instanceof wpdb ) {
		return;
	}

	// Trailing wildcard on the indexed option_name column, never a leading one.
	$value   = $wpdb->esc_like( '_transient_' . WP_SHOWOFF_STAMPED_PREFIX ) . '%';
	$timeout = $wpdb->esc_like( '_transient_timeout_' . WP_SHOWOFF_STAMPED_PREFIX ) . '%';

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$value,
			$timeout
		)
	);
}

/**
 * Invalidate the theme's caches for a save, ignoring revisions and autosaves.
 */
function wp_showoff_maybe_flush_caches( $post_id, $post = null ) {

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$post_type = $post instanceof WP_Post ? $post->post_type : get_post_type( $post_id );

	if ( ! wp_showoff_is_cached_post_type( $post_type ) ) {
		return;
	}

	wp_showoff_flush_caches();
}

/**
 * Whether a post type appears in anything the theme caches.
 */
function wp_showoff_is_cached_post_type( $post_type ) {

	$types = (array) apply_filters( 'wp_showoff_cached_post_types', [ 'post' => true ] );

	return isset( $types[ (string) $post_type ] );
}

/**
 * Invalidate the theme's caches for a term change in a taxonomy it renders.
 */
function wp_showoff_maybe_flush_term_caches( $term_id, $tt_id = 0, $taxonomy = '' ) {

	unset( $term_id, $tt_id );

	$taxonomies = (array) apply_filters(
		'wp_showoff_cached_taxonomies',
		[
			'category' => true,
			'post_tag' => true,
		]
	);

	if ( ! isset( $taxonomies[ (string) $taxonomy ] ) ) {
		return;
	}

	wp_showoff_flush_caches();
}

/**
 * Whether the install has a persistent object cache behind wp_cache_*().
 */
function wp_showoff_has_object_cache() {

	static $persistent = null;

	if ( null === $persistent ) {
		$persistent = (bool) wp_using_ext_object_cache();
	}

	return $persistent;
}

/**
 * Read one of the theme's caches.
 */
function wp_showoff_cache_get( $key, $group ) {

	if ( wp_showoff_has_object_cache() ) {
		return wp_cache_get( $key, $group );
	}

	return get_transient( $key );
}

/**
 * Write one of the theme's caches.
 */
function wp_showoff_cache_set( $key, $value, $group, $ttl ) {

	if ( wp_showoff_has_object_cache() ) {
		wp_cache_set( $key, $value, $group, $ttl );
		return;
	}

	set_transient( $key, $value, $ttl );
}

/**
 * Build a namespaced, generation-stamped transient key.
 */
function wp_showoff_cache_key( $suffix ) {

	static $prefix = null;

	if ( null === $prefix ) {
		$prefix = WP_SHOWOFF_STAMPED_PREFIX . substr( md5( wp_showoff_version() ), 0, 6 ) . '_';
	}

	return $prefix . wp_showoff_cache_version() . '_' . substr( sanitize_key( $suffix ), 0, 100 );
}

/**
 * Build a namespaced transient key for a cache that invalidates itself.
 */
function wp_showoff_post_cache_key( $suffix ) {

	static $prefix = null;

	if ( null === $prefix ) {
		$prefix = WP_SHOWOFF_POST_PREFIX . substr( md5( wp_showoff_version() ), 0, 6 ) . '_';
	}

	return $prefix . substr( sanitize_key( $suffix ), 0, 110 );
}

/**
 * Read one release meta value.
 */
function wp_showoff_get_meta( $key, $post_id = null ) {

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	if ( ! str_starts_with( $key, '_wp_showoff_' ) ) {
		$key = '_wp_showoff_' . ltrim( $key, '_' );
	}

	$value = get_post_meta( $post_id, $key, true );

	return is_string( $value ) ? $value : '';
}

/**
 * Whether a post is flagged as a beta release.
 */
function wp_showoff_is_beta( $post_id = null ) {

	return '1' === wp_showoff_get_meta( 'beta', $post_id );
}

/**
 * Get the stored changelog rows, newest first.
 */
function wp_showoff_get_changelog( $post_id = null ) {

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$rows = get_post_meta( $post_id, '_wp_showoff_changelog', true );

	return is_array( $rows ) ? $rows : [];
}

/**
 * Split a changelog row's entries into individual lines.
 */
function wp_showoff_changelog_lines( $entries ) {

	$lines = preg_split( '/\R/', (string) $entries );

	if ( ! is_array( $lines ) ) {
		return [];
	}

	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Split an install path into its dimmed prefix and its emphasised tail.
 */
function wp_showoff_split_path( $path ) {

	$path = trim( (string) $path );

	if ( '' === $path ) {
		return [
			'prefix' => '',
			'tail'   => '',
		];
	}

	$first = strpos( $path, '/' );

	if ( false === $first ) {
		return [
			'prefix' => '',
			'tail'   => $path,
		];
	}

	$second = strpos( $path, '/', $first + 1 );

	if ( false === $second ) {
		return [
			'prefix' => substr( $path, 0, $first + 1 ),
			'tail'   => substr( $path, $first + 1 ),
		];
	}

	return [
		'prefix' => substr( $path, 0, $second + 1 ),
		'tail'   => substr( $path, $second + 1 ),
	];
}

/**
 * Estimate reading time in whole minutes.
 */
function wp_showoff_get_reading_time( $post_id = null ) {

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return 1;
	}

	$key    = wp_showoff_post_cache_key( 'reading_' . $post_id );
	$stamp  = (int) get_post_modified_time( 'U', true, $post_id );
	$cached = wp_showoff_cache_get( $key, 'wp_showoff_posts' );

	if ( is_array( $cached ) && isset( $cached['stamp'], $cached['value'] ) && (int) $cached['stamp'] === $stamp ) {
		return (int) $cached['value'];
	}

	$content = (string) get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
	$minutes = max( 1, (int) ceil( $words / WP_SHOWOFF_WPM ) );

	wp_showoff_cache_set(
		$key,
		[
			'stamp' => $stamp,
			'value' => $minutes,
		],
		'wp_showoff_posts',
		DAY_IN_SECONDS
	);

	return $minutes;
}

/**
 * Whether a post was edited after publication.
 */
function wp_showoff_was_updated( $post_id = null ) {

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	return ( $modified - $published ) > DAY_IN_SECONDS;
}

/**
 * Count published posts.
 */
function wp_showoff_published_count() {

	static $count = null;

	if ( null === $count ) {

		$counts = wp_count_posts( 'post' );
		$count  = isset( $counts->publish ) ? (int) $counts->publish : 0;
	}

	return $count;
}

/**
 * Get the URL of the main post listing.
 */
function wp_showoff_archive_url() {

	static $url = null;

	if ( null !== $url ) {
		return $url;
	}

	$posts_page = (int) get_option( 'page_for_posts' );

	$url = $posts_page
		? (string) get_permalink( $posts_page )
		: home_url( '/' );

	return $url;
}

/**
 * Build the filter chip row for the current listing.
 */
function wp_showoff_get_chips( $context ) {

	$key = 'chips_' . $context;

	if ( 'category' === $context ) {
		$key .= '_' . (int) get_queried_object_id();
	}

	if ( 'tag' === $context ) {
		$key .= '_' . (int) get_queried_object_id();
	}

	if ( 'search' === $context ) {
		$key .= '_' . md5( (string) get_search_query() );
	}

	$cache_key = wp_showoff_cache_key( $key );

	$cacheable = ( 'search' !== $context ) || wp_showoff_has_object_cache();

	if ( $cacheable ) {

		$cached = wp_showoff_cache_get( $cache_key, 'wp_showoff_chips' );

		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	switch ( $context ) {
		case 'category':
			$chips = wp_showoff_build_term_chips( 'category', true );
			break;

		case 'tag':
			$chips = wp_showoff_build_term_chips( 'post_tag', true );
			break;

		case 'search':
			$chips = wp_showoff_build_search_chips();
			break;

		default:
			$chips = wp_showoff_build_archive_chips();
			break;
	}

	if ( $cacheable ) {

		$ttl = ( 'search' === $context ) ? 10 * MINUTE_IN_SECONDS : HOUR_IN_SECONDS;

		wp_showoff_cache_set( $cache_key, $chips, 'wp_showoff_chips', $ttl );
	}

	return $chips;
}

/**
 * Build the chip row for a term archive.
 */
function wp_showoff_build_term_chips( $taxonomy, $with_escape ) {

	$chips = [];

	$limit = (int) apply_filters(
		'wp_showoff_chip_term_limit',
		WP_SHOWOFF_CHIP_TERM_LIMIT,
		$taxonomy
	);

	$terms = get_terms(
		[
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => max( 1, $limit ),
		]
	);

	if ( is_wp_error( $terms ) ) {
		$terms = [];
	}

	$kind = ( 'post_tag' === $taxonomy ) ? 'tag' : 'category';

	foreach ( $terms as $term ) {
		$chips[] = [
			'label' => $term->name,
			'url'   => (string) get_term_link( $term ),
			'count' => (int) $term->count,
			'match' => (int) $term->term_id,
			'kind'  => $kind,
		];
	}

	if ( $with_escape ) {
		$chips[] = [
			'label' => __( 'Everything', 'wp-showoff' ),
			'url'   => wp_showoff_archive_url(),
			'count' => wp_showoff_published_count(),
			// A way out of the filter, never the filter you are in.
			'match' => null,
			// Deliberately unmarked: it is not one of the things in the row.
			'kind'  => 'all',
		];
	}

	return $chips;
}

/**
 * Build the chip row for the main archive.
 */
function wp_showoff_build_archive_chips() {

	$chips = [
		[
			'label' => __( 'All', 'wp-showoff' ),
			'url'   => wp_showoff_archive_url(),
			'count' => wp_showoff_published_count(),
			'match' => 0,
			'kind'  => 'all',
		],
	];

	foreach ( [ 'category', 'post_tag' ] as $taxonomy ) {
		foreach ( wp_showoff_build_term_chips( $taxonomy, false ) as $chip ) {
			$chips[] = $chip;
		}
	}

	return $chips;
}

/**
 * Get the search result IDs the main query already holds, if it holds them all.
 */
function wp_showoff_search_ids_in_memory( $main, $total ) {

	if ( ! $main instanceof WP_Query || ! is_search() || is_paged() ) {
		return null;
	}

	if ( $total < 1 || $total > WP_SHOWOFF_CHIP_SCAN_LIMIT ) {
		return null;
	}

	if ( count( (array) $main->posts ) !== $total ) {
		return null;
	}

	$ids = [];

	foreach ( $main->posts as $post ) {

		if ( ! $post instanceof WP_Post ) {
			return null;
		}

		$ids[] = (int) $post->ID;
	}

	return $ids;
}

/**
 * Build the chip row for a search result set.
 */
function wp_showoff_build_search_chips() {

	$search = (string) get_search_query();

	$main  = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;
	$total = ( is_search() && $main instanceof WP_Query ) ? (int) $main->found_posts : 0;

	$ids = wp_showoff_search_ids_in_memory( $main, $total );

	if ( null === $ids ) {

		$found = new WP_Query(
			[
				'post_type'              => 'post',
				'post_status'            => 'publish',
				's'                      => $search,
				'posts_per_page'         => WP_SHOWOFF_CHIP_SCAN_LIMIT,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'ignore_sticky_posts'    => true,
			]
		);

		$ids = array_map( 'absint', (array) $found->posts );

		if ( 0 === $total ) {
			$total = count( $ids );
		}

		if ( ! empty( $ids ) ) {
			update_object_term_cache( $ids, 'post' );
		}
	}

	$truncated = $total > WP_SHOWOFF_CHIP_SCAN_LIMIT;

	$chips = [
		[
			'label' => __( 'All results', 'wp-showoff' ),
			'url'   => wp_showoff_search_url( $search ),
			'count' => $total,
			'match' => 0,
			'kind'  => 'all',
		],
	];

	$tally = [];

	foreach ( $ids as $post_id ) {

		$terms = get_the_terms( $post_id, 'category' );

		if ( ! is_array( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term ) {
			if ( ! isset( $tally[ $term->term_id ] ) ) {
				$tally[ $term->term_id ] = [
					'term'  => $term,
					'count' => 0,
				];
			}
			++$tally[ $term->term_id ]['count'];
		}
	}

	uasort(
		$tally,
		static function ( $a, $b ) {
			return $b['count'] <=> $a['count'];
		}
	);

	foreach ( $tally as $entry ) {
		$chips[] = [
			'label'     => $entry['term']->name,
			'url'       => add_query_arg(
				'cat',
				(int) $entry['term']->term_id,
				wp_showoff_search_url( $search )
			),
			'count'     => (int) $entry['count'],
			'match'     => (int) $entry['term']->term_id,
			'kind'      => 'category',
			'truncated' => $truncated,
		];
	}

	return $chips;
}

/**
 * Resolve the posts every band on a page will render, in one pass.
 */
function wp_showoff_band_post_ids( $bands ) {

	$wanted = [];

	foreach ( (array) $bands as $term_id => $limit ) {

		$term_id = absint( $term_id );
		$limit   = absint( $limit );

		if ( $term_id && $limit ) {
			$wanted[ $term_id ] = $limit;
		}
	}

	if ( empty( $wanted ) ) {
		return [];
	}

	ksort( $wanted );

	$cache_key = wp_showoff_cache_key( 'bands_' . md5( (string) wp_json_encode( $wanted ) ) );
	$map       = wp_showoff_cache_get( $cache_key, 'wp_showoff_bands' );

	if ( ! is_array( $map ) ) {

		$map = [];

		foreach ( $wanted as $term_id => $limit ) {

			$map[ $term_id ] = array_map(
				'absint',
				(array) get_posts(
					[
						'post_type'              => 'post',
						'post_status'            => 'publish',
						'cat'                    => $term_id,
						'numberposts'            => $limit,
						'fields'                 => 'ids',
						'suppress_filters'       => false,
						'ignore_sticky_posts'    => true,
						'no_found_rows'          => true,
						'update_post_meta_cache' => false,
						'update_post_term_cache' => false,
					]
				)
			);
		}

		wp_showoff_cache_set( $cache_key, $map, 'wp_showoff_bands', HOUR_IN_SECONDS );
	}

	$all = [];

	foreach ( $map as $ids ) {
		foreach ( (array) $ids as $id ) {
			$all[ (int) $id ] = true;
		}
	}

	if ( ! empty( $all ) ) {

		$all = array_keys( $all );

		get_posts(
			[
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'post__in'               => $all,
				'orderby'                => 'post__in',
				'numberposts'            => count( $all ),
				'suppress_filters'       => false,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
			]
		);
	}

	return $map;
}

/**
 * Work out where the topbar's back link should point.
 */
function wp_showoff_get_back_link() {

	if ( is_front_page() ) {
		return [
			'url'   => '',
			'label' => '',
		];
	}

	if ( is_single() || is_category() || is_tag() ) {
		return [
			'url'   => wp_showoff_archive_url(),
			'label' => __( '← All releases', 'wp-showoff' ),
		];
	}

	return [
		'url'   => home_url( '/' ),
		'label' => sprintf( __( '← %s', 'wp-showoff' ), get_bloginfo( 'name' ) ),
	];
}

/**
 * Extract the linkable second-level headings from a post's rendered content.
 */
function wp_showoff_get_sections( $post_id = null ) {

	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$key    = wp_showoff_post_cache_key( 'sections_' . $post_id );
	$stamp  = (int) get_post_modified_time( 'U', true, $post_id );
	$cached = wp_showoff_cache_get( $key, 'wp_showoff_posts' );

	if ( is_array( $cached ) && isset( $cached['stamp'], $cached['value'] ) && (int) $cached['stamp'] === $stamp ) {
		return (array) $cached['value'];
	}

	$content  = (string) get_post_field( 'post_content', $post_id );
	$sections = [];

	if ( preg_match_all( '/<h2\b[^>]*\bid=["\']([^"\']+)["\'][^>]*>(.*?)<\/h2>/is', $content, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			$label = trim( wp_strip_all_tags( $match[2] ) );

			if ( '' === $label ) {
				continue;
			}

			$sections[] = [
				'id'    => $match[1],
				'label' => $label,
			];
		}
	}

	wp_showoff_cache_set(
		$key,
		[
			'stamp' => $stamp,
			'value' => $sections,
		],
		'wp_showoff_posts',
		DAY_IN_SECONDS
	);

	return $sections;
}

/**
 * Strip the "Category:" style prefix from archive titles.
 */
function wp_showoff_bare_archive_title( $title ) {

	if ( is_category() || is_tag() || is_tax() ) {
		return single_term_title( '', false );
	}

	if ( is_author() ) {
		return (string) get_the_author();
	}

	return $title;
}

/**
 * Wrap prose section headings in the design's readme marks.
 */
function wp_showoff_decorate_headings( $content ) {

	if ( ! is_singular() || is_admin() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	return (string) preg_replace_callback(
		'/(<h2\b[^>]*>)(.*?)(<\/h2>)/is',
		static function ( $matches ) {

			if ( str_contains( $matches[2], 'class="eq"' ) ) {
				return $matches[0];
			}

			return $matches[1]
				. '<span class="eq">==</span> '
				. $matches[2]
				. ' <span class="eq">==</span>'
				. $matches[3];
		},
		$content
	);
}

/**
 * Replace the excerpt ellipsis with the design's own mark.
 */
function wp_showoff_excerpt_more( $more ) {

	unset( $more );

	return '…';
}

/**
 * Wrap search terms in <mark> inside excerpts on the results page.
 */
function wp_showoff_mark_search_terms( $excerpt ) {

	if ( ! is_search() || is_admin() ) {
		return $excerpt;
	}

	$search = trim( (string) get_search_query() );

	if ( '' === $search ) {
		return $excerpt;
	}

	$terms = array_filter( preg_split( '/\s+/', $search ), static fn( $term ) => strlen( $term ) > 2 );

	foreach ( $terms as $term ) {
		$excerpt = preg_replace(
			'/(?![^<]*>)(' . preg_quote( $term, '/' ) . ')/i',
			'<mark>$1</mark>',
			$excerpt
		);
	}

	return $excerpt;
}

/**
 * Get the address the contact form delivers to.
 */
function wp_showoff_contact_recipient() {

	$recipient = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_contact_recipient' ) );

	if ( is_email( $recipient ) ) {
		return $recipient;
	}

	return (string) get_option( 'admin_email' );
}
