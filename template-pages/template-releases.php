<?php
/**
 * Template Name: Release Index
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wp_showoff_total = wp_showoff_published_count();

	wp_showoff_breadcrumbs();

	get_template_part(
		'template-parts/masthead-archive',
		null,
		[
			'label' => __( 'Index', 'wp-showoff' ),
			'count' => sprintf(
				_n( '%s release', '%s releases', $wp_showoff_total, 'wp-showoff' ),
				number_format_i18n( $wp_showoff_total )
			),
			'title' => get_the_title(),
			'lede'  => has_excerpt() ? get_the_excerpt() : (string) wp_showoff_mod( 'wp_showoff_archive_lede' ),
		]
	);

	$wp_showoff_has_intro = '' !== trim( strip_shortcodes( (string) get_the_content() ) );

	if ( $wp_showoff_has_intro ) {
		?>
		<div class="band band-top">
			<div class="doc">
				<section><?php the_content(); ?></section>
			</div>
		</div>
		<?php
	}

endwhile;

get_template_part(
	'template-parts/release-index',
	null,
	[
		'first' => empty( $wp_showoff_has_intro ),
	]
);

get_footer();
