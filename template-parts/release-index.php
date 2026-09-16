<?php
/**
 * Release index.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'first' => true,
	]
);

$wp_showoff_term_limit = (int) apply_filters(
	'wp_showoff_index_term_limit',
	WP_SHOWOFF_INDEX_TERM_LIMIT
);

$wp_showoff_terms = get_terms(
	[
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => max( 1, $wp_showoff_term_limit ),
	]
);

if ( is_wp_error( $wp_showoff_terms ) || empty( $wp_showoff_terms ) ) {
	get_template_part( 'template-parts/content-none' );
	return;
}

$wp_showoff_has_chips = count( $wp_showoff_terms ) > 1;

if ( $wp_showoff_has_chips ) {

	$wp_showoff_classes = $args['first'] ? 'band band-top' : 'band';

	printf( '<div class="%s">', esc_attr( $wp_showoff_classes ) );

	get_template_part(
		'template-parts/release-filters',
		null,
		[
			'terms' => $wp_showoff_terms,
		]
	);

	echo '</div>';

	wp_enqueue_script(
		'wp-showoff-jump-nav',
		WP_SHOWOFF_URI . '/assets/js/jump-nav.js',
		[],
		wp_showoff_asset_version( '/assets/js/jump-nav.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);
}

$wp_showoff_limits = [];

foreach ( $wp_showoff_terms as $wp_showoff_term ) {

	$wp_showoff_limits[ (int) $wp_showoff_term->term_id ] = wp_showoff_sanitize_band_limit(
		apply_filters(
			'wp_showoff_index_band_limit',
			(int) wp_showoff_mod( 'wp_showoff_index_band_count' ),
			$wp_showoff_term
		)
	);
}

$wp_showoff_band_ids = wp_showoff_band_post_ids( $wp_showoff_limits );

$wp_showoff_band_index = 0;

foreach ( $wp_showoff_terms as $wp_showoff_term ) {

	++$wp_showoff_band_index;

	get_template_part(
		'template-parts/band-grid',
		null,
		[
			'category_id' => $wp_showoff_term->term_id,
			'term'        => $wp_showoff_term,
			'first'       => 1 === $wp_showoff_band_index && $args['first'] && ! $wp_showoff_has_chips,
			'limit'       => $wp_showoff_limits[ (int) $wp_showoff_term->term_id ],
			'ids'         => $wp_showoff_band_ids[ (int) $wp_showoff_term->term_id ] ?? [],
		]
	);
}
