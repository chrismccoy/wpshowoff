<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_showoff_found = (int) $GLOBALS['wp_query']->found_posts;
$wp_showoff_query = get_search_query();

get_template_part(
	'template-parts/masthead-archive',
	null,
	[
		'label' => __( 'Search', 'wp-showoff' ),
		'count' => sprintf(
			_n( '%s result', '%s results', $wp_showoff_found, 'wp-showoff' ),
			number_format_i18n( $wp_showoff_found )
		),
		'title' => sprintf(
			__( 'Results for “%s”', 'wp-showoff' ),
			$wp_showoff_query
		),
		'size'  => 'lg',
		'lede'  => (string) wp_showoff_mod( 'wp_showoff_search_lede' ),
	]
);

?>
<div class="band band-top">

	<?php get_search_form(); ?>

	<?php if ( have_posts() ) : ?>

		<?php get_template_part( 'template-parts/filters', null, [ 'context' => 'search' ] ); ?>

		<div class="list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content-entry' );
			endwhile;
			?>
		</div>

		<?php
		wp_showoff_pagination(
			[
				'aria_label' => __( 'Search pagination', 'wp-showoff' ),
				'next_label' => __( 'More results →', 'wp-showoff' ),
				'else_url'   => wp_showoff_archive_url(),
				'else_label' => __( 'Browse all releases →', 'wp-showoff' ),
			]
		);
		?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>

</div>
<?php

get_footer();
