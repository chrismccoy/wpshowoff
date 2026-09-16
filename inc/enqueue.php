<?php
/**
 * Asset registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Webfont stylesheet
 */
const WP_SHOWOFF_FONTS_CSS = '/assets/css/fonts.css';

/**
 * Get a cache-busting version string for an asset.
 */
function wp_showoff_asset_version( $relative_path ) {

	if ( ! wp_showoff_is_dev() ) {
		return wp_showoff_version() . '.' . wp_showoff_cache_version();
	}

	static $versions = [];

	if ( isset( $versions[ $relative_path ] ) ) {
		return $versions[ $relative_path ];
	}

	$absolute = WP_SHOWOFF_DIR . $relative_path;

	$versions[ $relative_path ] = file_exists( $absolute )
		? (string) filemtime( $absolute )
		: wp_showoff_version();

	return $versions[ $relative_path ];
}

/**
 * Enqueue front-end styles and scripts.
 */
function wp_showoff_enqueue_assets() {

	wp_enqueue_style(
		'wp-showoff-fonts',
		WP_SHOWOFF_URI . WP_SHOWOFF_FONTS_CSS,
		[],
		wp_showoff_asset_version( WP_SHOWOFF_FONTS_CSS )
	);

	wp_enqueue_style(
		'wp-showoff-style',
		WP_SHOWOFF_URI . '/assets/css/theme.css',
		[ 'wp-showoff-fonts' ],
		wp_showoff_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'wp-showoff-site',
		WP_SHOWOFF_URI . '/assets/js/site.js',
		[],
		wp_showoff_asset_version( '/assets/js/site.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'wp-showoff-contact-form',
			WP_SHOWOFF_URI . '/assets/js/contact-form.js',
			[],
			wp_showoff_asset_version( '/assets/js/contact-form.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'wp-showoff-contact-form',
			'wpShowoffContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'wp-showoff/v1/contact' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'sending'  => esc_html__( 'Sending…', 'wp-showoff' ),
				'send'     => esc_html__( 'Send message', 'wp-showoff' ),
				'failed'   => esc_html__( 'Message not sent', 'wp-showoff' ),
				'network'  => esc_html__( 'The message could not be sent. Check your connection and try again — everything you typed is still here.', 'wp-showoff' ),
			]
		);
	}
}

/**
 * Preload the two fonts
 */
function wp_showoff_preload_fonts() {

	if ( ! wp_style_is( 'wp-showoff-fonts', 'enqueued' ) ) {
		return;
	}

	$faces = [
		'/assets/fonts/bricolage-grotesque-normal-400-700-latin.woff2',
		'/assets/fonts/newsreader-normal-400-600-latin.woff2',
	];

	/**
	 * Filter the webfont files preloaded on every page.
	 */
	$faces = (array) apply_filters( 'wp_showoff_preloaded_fonts', $faces );

	foreach ( $faces as $face ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( WP_SHOWOFF_URI . $face )
		);
	}
}
