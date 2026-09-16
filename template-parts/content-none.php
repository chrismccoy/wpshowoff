<?php
/**
 * Empty result set.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_contact_id = (int) wp_showoff_mod( 'wp_showoff_contact_page' );
$wp_showoff_query      = get_search_query();

?>
<div class="empty">

	<?php if ( is_search() && '' !== $wp_showoff_query ) : ?>
		<h3>
			<?php
			printf(
				esc_html__( 'Nothing matched “%s”', 'wp-showoff' ),
				esc_html( $wp_showoff_query )
			);
			?>
		</h3>

		<p>
			<?php esc_html_e( 'Version numbers work best as full tags, like 3.1.0. Product names work without their category.', 'wp-showoff' ); ?>
		</p>
	<?php else : ?>
		<h3><?php esc_html_e( 'Nothing here yet', 'wp-showoff' ); ?></h3>

		<p>
			<?php esc_html_e( 'No releases have been filed under this heading. That is either a gap or a good sign, depending on the heading.', 'wp-showoff' ); ?>
		</p>
	<?php endif; ?>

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
