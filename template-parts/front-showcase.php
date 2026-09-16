<?php
/**
 * Front page showcase.
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/hero-block' );

$wp_showoff_bands = [
	(int) wp_showoff_mod( 'wp_showoff_themes_category' ),
	(int) wp_showoff_mod( 'wp_showoff_plugins_category' ),
];

$wp_showoff_limit  = (int) wp_showoff_mod( 'wp_showoff_band_count' );
$wp_showoff_limits = [];

foreach ( $wp_showoff_bands as $wp_showoff_category_id ) {

	if ( $wp_showoff_category_id ) {
		$wp_showoff_limits[ (int) $wp_showoff_category_id ] = $wp_showoff_limit;
	}
}

$wp_showoff_band_ids = wp_showoff_band_post_ids( $wp_showoff_limits );

$wp_showoff_band_index = 0;

foreach ( $wp_showoff_bands as $wp_showoff_category_id ) {

	if ( ! $wp_showoff_category_id ) {
		continue;
	}

	++$wp_showoff_band_index;

	get_template_part(
		'template-parts/band-grid',
		null,
		[
			'category_id' => $wp_showoff_category_id,
			'first'       => 1 === $wp_showoff_band_index,
			'limit'       => $wp_showoff_limit,
			'ids'         => $wp_showoff_band_ids[ (int) $wp_showoff_category_id ] ?? [],
		]
	);
}

get_template_part(
	'template-parts/support-cols',
	null,
	[
		'first' => 0 === $wp_showoff_band_index,
	]
);
