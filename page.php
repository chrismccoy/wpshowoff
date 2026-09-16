<?php
/**
 * Static page.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	wp_showoff_breadcrumbs();

	?>
	<section class="masthead">

		<h1 class="title-xl"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<p class="lede"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
		<?php endif; ?>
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
			get_template_part( 'template-parts/content-page' );
			get_template_part( 'template-parts/rail-nav' );
			?>
		</div>

	<?php endif; ?>
	<?php

endwhile;

get_footer();
