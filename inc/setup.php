<?php
/**
 * Theme setup.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, menus, image sizes and translations.
 */
function wp_showoff_setup() {

	load_theme_textdomain( 'wp-showoff', WP_SHOWOFF_DIR . '/languages' );

	add_theme_support( 'title-tag' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_image_size( 'wp-showoff-shot', 1600, 1000, true );

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'wp-showoff' ),
		]
	);
}

/**
 * Make the disabled-comments decision stick in wp-admin.
 */
function wp_showoff_remove_discussion_support() {

	foreach ( [ 'post', 'page' ] as $post_type ) {
		remove_post_type_support( $post_type, 'comments' );
		remove_post_type_support( $post_type, 'trackbacks' );
	}
}

/**
 * Add a custom image size label to the media picker.
 */
function wp_showoff_image_size_names( $sizes ) {

	$sizes['wp-showoff-shot'] = esc_html__( 'Screenshot (16:10)', 'wp-showoff' );

	return $sizes;
}
add_filter( 'image_size_names_choose', 'wp_showoff_image_size_names' );
