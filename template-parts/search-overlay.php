<?php
/**
 * Search overlay.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_show_browse = ! is_404();

?>
<div class="search-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'wp-showoff' ); ?>" hidden>
	<div class="search-overlay-inner">

		<?php get_search_form(); ?>

		<?php if ( $wp_showoff_show_browse ) : ?>
			<div class="search-overlay-browse">
				<p class="search-overlay-label"><?php esc_html_e( 'Or browse', 'wp-showoff' ); ?></p>

				<?php
				get_template_part(
					'template-parts/filters',
					null,
					[
						'context' => 'archive',
						'mark_current' => false,
					]
				);
				?>
			</div>
		<?php endif; ?>

		<div class="search-overlay-bar">
			<button class="search-overlay-close" type="button">
				<?php esc_html_e( 'Close', 'wp-showoff' ); ?> &times;
			</button>
		</div>

	</div>
</div>
