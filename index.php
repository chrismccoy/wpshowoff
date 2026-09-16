<?php
/**
 * Main template.
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_front_page() ) :

	get_template_part( 'template-parts/front-showcase' );

elseif ( is_home() ) :

	$wp_showoff_posts_page = (int) get_option( 'page_for_posts' );
	$wp_showoff_total      = wp_showoff_published_count();

	$wp_showoff_title = $wp_showoff_posts_page
		? get_the_title( $wp_showoff_posts_page )
		: get_bloginfo( 'name' );

	$wp_showoff_lede = ( $wp_showoff_posts_page && has_excerpt( $wp_showoff_posts_page ) )
		? get_the_excerpt( $wp_showoff_posts_page )
		: (string) wp_showoff_mod( 'wp_showoff_archive_lede' );

	get_template_part(
		'template-parts/masthead-archive',
		null,
		[
			'label' => __( 'Index', 'wp-showoff' ),
			'count' => sprintf(
				_n( '%s release', '%s releases', $wp_showoff_total, 'wp-showoff' ),
				number_format_i18n( $wp_showoff_total )
			),
			'title' => $wp_showoff_title,
			'lede'  => $wp_showoff_lede,
		]
	);

	get_template_part( 'template-parts/release-index' );

else :

	get_template_part(
		'template-parts/masthead-archive',
		null,
		[
			'label' => __( 'Index', 'wp-showoff' ),
			'title' => get_bloginfo( 'name' ),
			'lede'  => (string) wp_showoff_mod( 'wp_showoff_archive_lede' ),
		]
	);

	?>
	<div class="band band-top">

		<?php get_template_part( 'template-parts/filters', null, [ 'context' => 'archive' ] ); ?>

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
					'aria_label' => __( 'Index pagination', 'wp-showoff' ),
				]
			);
			?>

		<?php else : ?>

			<?php get_template_part( 'template-parts/content-none' ); ?>

		<?php endif; ?>

	</div>
	<?php

endif;

get_footer();
