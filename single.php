<?php
/**
 * Single post.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wp_showoff_lede = wp_showoff_get_meta( 'lede' );

	wp_showoff_breadcrumbs();

	?>
	<section class="masthead">
		<?php wp_showoff_path(); ?>

		<h1 class="title-xl"><?php the_title(); ?><?php wp_showoff_beta_marker(); ?></h1>

		<?php if ( '' !== $wp_showoff_lede ) : ?>
			<p class="lede"><?php echo wp_kses_post( $wp_showoff_lede ); ?></p>
		<?php endif; ?>

		<?php wp_showoff_post_meta(); ?>
	</section>

	<?php if ( post_password_required() ) : ?>

		<div class="cols">
			<div class="doc">
				<?php echo get_the_password_form(); ?>
			</div>
		</div>

	<?php else : ?>

		<div class="cols">
			<?php
			get_template_part( 'template-parts/content-single' );
			get_template_part( 'template-parts/rail-card', null, [ 'source' => 'post' ] );
			?>
		</div>

	<?php endif; ?>
	<?php

endwhile;

get_footer();
