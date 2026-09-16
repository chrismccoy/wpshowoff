<?php
/**
 * Head cleanup.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove core head output this theme has no use for.
 */
function wp_showoff_clean_head() {

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	remove_action( 'wp_head', 'wp_print_auto_sizes_contain_css_fix' );

	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );

	remove_action( 'wp_head', 'wp_generator' );

	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );

	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	remove_action( 'rest_api_init', 'wp_oembed_register_route' );
	remove_filter( 'rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10 );

	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );

	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );

	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles_custom_css' );
	remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_stored_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_stored_styles', 1 );

	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles' );
}

/**
 * Keep core block CSS in one bundle rather than one file per block.
 */
function wp_showoff_single_block_stylesheet() {

	return false;
}

/**
 * Drop the block editor's front-end styles.
 */
function wp_showoff_dequeue_block_styles() {

	if ( is_admin() ) {
		return;
	}

	global $wp_styles;

	if ( ! $wp_styles instanceof WP_Styles ) {
		return;
	}

	$patterns = [
		'#^wp-block-#',            // Per-block styles and the library bundle.
		'#^global-styles#',        // theme.json output. There is no theme.json.
		'#^core-block-supports#',  // Layout, duotone and spacing support CSS.
		'#^classic-theme-styles$#',
		'#^wp-img-auto-sizes#',
		'#^wp-emoji-styles$#',
	];

	$patterns = (array) apply_filters( 'wp_showoff_removed_style_patterns', $patterns );

	wp_dequeue_script( 'wp-embed' );
	wp_deregister_script( 'wp-embed' );

	foreach ( array_keys( $wp_styles->registered ) as $handle ) {

		foreach ( $patterns as $pattern ) {

			if ( preg_match( $pattern, $handle ) ) {
				wp_dequeue_style( $handle );
				wp_deregister_style( $handle );
				break;
			}
		}
	}
}

/**
 * Drop the emoji DNS prefetch.
 */
function wp_showoff_remove_emoji_prefetch( $urls, $relation_type ) {

	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}

	$emoji_host = 'https://s.w.org/images/core/emoji/';

	return array_values(
		array_filter(
			$urls,
			static function ( $url ) use ( $emoji_host ) {

				$candidate = is_array( $url ) && isset( $url['href'] ) ? $url['href'] : $url;

				return ! ( is_string( $candidate ) && str_contains( $candidate, $emoji_host ) );
			}
		)
	);
}

/**
 * Send feed requests to the equivalent HTML page.
 */
function wp_showoff_disable_feeds( $wp ) {

	if ( ! $wp instanceof WP || empty( $wp->query_vars['feed'] ) ) {
		return;
	}

	if ( wp_doing_ajax() || wp_is_json_request() ) {
		return;
	}

	// /release/feed/ becomes /release/, /comments/feed/ becomes the home page.
	$path = (string) $wp->request;
	$path = (string) preg_replace( '#(?:^|/)(?:comments/)?feed(?:/(?:feed|rdf|rss|rss2|atom))?/?$#i', '', $path );
	$path = trim( $path, '/' );

	$destination = '' === $path
		? home_url( '/' )
		: home_url( user_trailingslashit( $path ) );

	wp_safe_redirect( $destination, 301 );
	exit;
}

/**
 * Suppress the generator string everywhere it is produced.
 */
function wp_showoff_remove_generator() {

	return '';
}

/**
 * Stop the emoji plugin loading in TinyMCE.
 */
function wp_showoff_remove_emoji_tinymce( $plugins ) {

	if ( ! is_array( $plugins ) ) {
		return [];
	}

	return array_diff( $plugins, [ 'wpemoji' ] );
}
