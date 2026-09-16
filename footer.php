<?php
/**
 * Site footer.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_footer_note  = (string) wp_showoff_mod( 'wp_showoff_footer_note' );
$wp_showoff_footer_email = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_footer_email' ) );

?>
	</main>

	<footer class="site-foot">
		<span><?php echo wp_kses_post( $wp_showoff_footer_note ); ?></span>

		<?php if ( is_email( $wp_showoff_footer_email ) ) : ?>
			<span>
				<a href="<?php echo esc_url( 'mailto:' . $wp_showoff_footer_email ); ?>">
					<?php echo esc_html( $wp_showoff_footer_email ); ?>
				</a>
			</span>
		<?php endif; ?>
	</footer>

</div>
</div>

<button class="to-top" type="button">
	<i aria-hidden="true">&uarr;</i>
	<?php esc_html_e( 'Top', 'wp-showoff' ); ?>
</button>

<?php get_template_part( 'template-parts/search-overlay' ); ?>

<?php if ( wp_showoff_gallery_rendered() ) : ?>
	<div class="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Screenshot', 'wp-showoff' ); ?>">
		<div class="lightbox-inner">
			<button class="lightbox-close" type="button">
				<?php esc_html_e( 'Close', 'wp-showoff' ); ?> &times;
			</button>
			<div class="lightbox-bar">
				<div class="lightbox-steps" hidden>
					<button class="lightbox-step lightbox-prev" type="button">
						&larr; <?php esc_html_e( 'Prev', 'wp-showoff' ); ?>
					</button>
					<span class="lightbox-count" aria-live="polite"></span>
					<button class="lightbox-step lightbox-next" type="button">
						<?php esc_html_e( 'Next', 'wp-showoff' ); ?> &rarr;
					</button>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
