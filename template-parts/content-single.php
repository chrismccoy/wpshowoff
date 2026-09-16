<?php
/**
 * Single post
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="doc">

	<section>
		<?php the_content(); ?>

		<?php
		wp_link_pages(
			[
				'before'    => '<p class="path">',
				'after'     => '</p>',
				'separator' => ' · ',
			]
		);
		?>
	</section>

	<?php get_template_part( 'template-parts/changelog' ); ?>

</div>
