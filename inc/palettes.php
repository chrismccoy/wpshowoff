<?php
/**
 * Colour schemes.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Directory holding the scheme stylesheets
 */
const WP_SHOWOFF_PALETTE_DIR = '/assets/css/palettes';

/**
 * Every colour scheme, keyed by the basename of its stylesheet.
 */
function wp_showoff_palettes() {

	$palettes = [
		'ash'        => __( 'Ash & Ember', 'wp-showoff' ),
		'bronze'     => __( 'Bronze', 'wp-showoff' ),
		'carbon'     => __( 'Carbon & Lime', 'wp-showoff' ),
		'cobalt'     => __( 'Cobalt Ice', 'wp-showoff' ),
		'graphite'   => __( 'Graphite', 'wp-showoff' ),
		'harbour'    => __( 'Harbour', 'wp-showoff' ),
		'indigo'     => __( 'Indigo & Gold', 'wp-showoff' ),
		'ironwood'   => __( 'Ironwood', 'wp-showoff' ),
		'juniper'    => __( 'Juniper', 'wp-showoff' ),
		'moss'       => __( 'Moss & Clay', 'wp-showoff' ),
		'mulberry'   => __( 'Mulberry', 'wp-showoff' ),
		'nocturne'   => __( 'Nocturne', 'wp-showoff' ),
		'oxblood'    => __( 'Oxblood', 'wp-showoff' ),
		'pine'       => __( 'Pine', 'wp-showoff' ),
		'plum'       => __( 'Plum & Rose', 'wp-showoff' ),
		'porcelain'  => __( 'Porcelain', 'wp-showoff' ),
		'rust'       => __( 'Rust & Teal', 'wp-showoff' ),
		'sandstone'  => __( 'Sandstone', 'wp-showoff' ),
		'slate'      => __( 'Slate & Amber', 'wp-showoff' ),
		'storm'      => __( 'Storm', 'wp-showoff' ),
		'terminal'   => __( 'Terminal', 'wp-showoff' ),
		'tobacco'    => __( 'Tobacco', 'wp-showoff' ),
		'umber'      => __( 'Umber', 'wp-showoff' ),
		'viridian'   => __( 'Viridian', 'wp-showoff' ),
	];

	/**
	 * Filter the available colour schemes.
	 */
	return (array) apply_filters( 'wp_showoff_palettes', $palettes );
}

/**
 * Slug to label, for the Customizer dropdown.
 */
function wp_showoff_palette_choices() {
	return [ '' => __( 'Coffee (default)', 'wp-showoff' ) ] + wp_showoff_palettes();
}

/**
 * The selected scheme, or an empty string for the default.
 */
function wp_showoff_palette() {

	$slug     = sanitize_key( (string) wp_showoff_mod( 'wp_showoff_palette' ) );
	$palettes = wp_showoff_palettes();

	return isset( $palettes[ $slug ] ) ? $slug : '';
}

/**
 * Enqueue the selected scheme's stylesheet.
 */
function wp_showoff_enqueue_palette() {

	$slug = wp_showoff_palette();

	if ( '' === $slug ) {
		return;
	}

	$path  = WP_SHOWOFF_PALETTE_DIR . '/' . $slug . '.css';
	$child = get_stylesheet_directory() . $path;
	$found = file_exists( $child );

	$uri = $found
		? get_stylesheet_directory_uri() . $path
		: WP_SHOWOFF_URI . $path;

	$version = $found ? (string) filemtime( $child ) : wp_showoff_asset_version( $path );

	wp_enqueue_style(
		'wp-showoff-palette',
		$uri,
		[ 'wp-showoff-style' ],
		$version
	);
}
