<?php
/**
 * Page
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_body = trim( strip_shortcodes( (string) get_the_content() ) );

if ( '' === $wp_showoff_body ) {
	?>
	<div class="doc">
		<section>
			<?php get_template_part( 'template-parts/content-none' ); ?>
		</section>
	</div>
	<?php
	return;
}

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

</div>
