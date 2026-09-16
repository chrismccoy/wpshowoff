<?php
/**
 * Not found.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_showoff_contact_id = (int) wp_showoff_mod( 'wp_showoff_contact_page' );

?>
<section class="masthead">
	<?php wp_showoff_masthead_eyebrow( __( 'Error', 'wp-showoff' ), __( '404', 'wp-showoff' ) ); ?>

	<h1 class="title-xl"><?php esc_html_e( 'Nothing at this address', 'wp-showoff' ); ?></h1>

	<p class="lede">
		<?php esc_html_e( 'The page moved, the link was mistyped, or it never existed. All three are recoverable.', 'wp-showoff' ); ?>
	</p>
</section>

<div class="band band-top">

	<?php get_search_form(); ?>

	<div class="empty">
		<h3><?php esc_html_e( 'Try a different route', 'wp-showoff' ); ?></h3>

		<p>
			<?php esc_html_e( 'Version numbers work best as full tags, like 3.1.0. Product names work without their category.', 'wp-showoff' ); ?>
		</p>

		<p>
			<?php
			printf(
				esc_html__( 'Or start from %s.', 'wp-showoff' ),
				sprintf(
					'<a href="%1$s">%2$s</a>',
					esc_url( wp_showoff_archive_url() ),
					esc_html__( 'every release', 'wp-showoff' )
				)
			);
			?>

			<?php if ( $wp_showoff_contact_id ) : ?>
				<?php
				printf(
					esc_html__( 'If it is not there, %s — I can tell you whether it ever existed.', 'wp-showoff' ),
					sprintf(
						'<a href="%1$s">%2$s</a>',
						esc_url( (string) get_permalink( $wp_showoff_contact_id ) ),
						esc_html__( 'ask me directly', 'wp-showoff' )
					)
				);
				?>
			<?php endif; ?>
		</p>
	</div>

</div>
<?php

get_footer();
