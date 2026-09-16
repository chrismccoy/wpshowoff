<?php
/**
 * Tag archive.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_showoff_found = (int) $GLOBALS['wp_query']->found_posts;

wp_showoff_breadcrumbs();

get_template_part(
	'template-parts/masthead-archive',
	null,
	[
		'label' => __( 'Tag', 'wp-showoff' ),
		'count' => sprintf(
			_n( '%s release', '%s releases', $wp_showoff_found, 'wp-showoff' ),
			number_format_i18n( $wp_showoff_found )
		),
		'title' => single_tag_title( '', false ),
		'lede'  => wp_showoff_term_lede( 'wp_showoff_tag_lede' ),
	]
);

?>
<div class="band band-top">

	<?php
	wp_showoff_term_note();
	get_template_part( 'template-parts/filters', null, [ 'context' => 'tag' ] );
	?>

	<?php if ( have_posts() ) : ?>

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
				'aria_label' => __( 'Tag pagination', 'wp-showoff' ),
				'next_label' => __( 'Older releases →', 'wp-showoff' ),
				'else_url'   => wp_showoff_archive_url(),
				'else_label' => __( 'All releases →', 'wp-showoff' ),
			]
		);
		?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>

</div>
<?php

get_footer();
