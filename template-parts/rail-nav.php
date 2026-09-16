<?php
/**
 * Sidebar table of contents.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_sections   = wp_showoff_get_sections();
$wp_showoff_contact_id = (int) wp_showoff_mod( 'wp_showoff_contact_page' );

if ( count( $wp_showoff_sections ) < 2 && ! $wp_showoff_contact_id ) {
	return;
}

?>
<aside class="rail">
	<div class="card">

		<?php if ( count( $wp_showoff_sections ) > 1 ) : ?>
			<nav aria-label="<?php esc_attr_e( 'On this page', 'wp-showoff' ); ?>">
				<ul class="card-nav">
					<?php foreach ( $wp_showoff_sections as $wp_showoff_section ) : ?>
						<li>
							<a href="#<?php echo esc_attr( $wp_showoff_section['id'] ); ?>">
								<b aria-hidden="true">*</b>
								<?php echo esc_html( $wp_showoff_section['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( $wp_showoff_contact_id ) : ?>
			<a class="cta" href="<?php echo esc_url( (string) get_permalink( $wp_showoff_contact_id ) ); ?>">
				<?php esc_html_e( 'Ask a question', 'wp-showoff' ); ?>
			</a>
		<?php endif; ?>

		<a class="cta-sub" href="<?php echo esc_url( wp_showoff_archive_url() ); ?>">
			<?php esc_html_e( 'Or read the changelogs', 'wp-showoff' ); ?>
		</a>

	</div>
</aside>
