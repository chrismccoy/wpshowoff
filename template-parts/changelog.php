<?php
/**
 * Changelog spine.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_rows = wp_showoff_get_changelog();

if ( empty( $wp_showoff_rows ) ) {
	return;
}

$wp_showoff_date_format = (string) get_option( 'date_format' );

?>
<section id="changelog">

	<?php wp_showoff_doc_head( __( 'Changelog', 'wp-showoff' ) ); ?>

	<div class="log">
		<?php foreach ( $wp_showoff_rows as $wp_showoff_index => $wp_showoff_row ) : ?>
			<?php
			$wp_showoff_lines   = wp_showoff_changelog_lines( $wp_showoff_row['entries'] ?? '' );
			$wp_showoff_version = trim( (string) ( $wp_showoff_row['version'] ?? '' ) );
			$wp_showoff_stamp   = trim( (string) ( $wp_showoff_row['date'] ?? '' ) );
			$wp_showoff_time    = '' !== $wp_showoff_stamp ? strtotime( $wp_showoff_stamp ) : false;
			$wp_showoff_classes = ( 0 === $wp_showoff_index ) ? 'rel now reveal' : 'rel reveal';
			?>

			<div class="<?php echo esc_attr( $wp_showoff_classes ); ?>">

				<?php if ( '' !== $wp_showoff_version || false !== $wp_showoff_time ) : ?>
					<p class="tag">
						<?php if ( '' !== $wp_showoff_version ) : ?>
							<s>=</s> <?php echo esc_html( $wp_showoff_version ); ?> <s>=</s>
						<?php endif; ?>

						<?php if ( false !== $wp_showoff_time ) : ?>
							<time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $wp_showoff_time ) ); ?>">
								<?php echo esc_html( date_i18n( $wp_showoff_date_format, $wp_showoff_time ) ); ?>
							</time>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $wp_showoff_lines ) ) : ?>
					<ul>
						<?php foreach ( $wp_showoff_lines as $wp_showoff_line ) : ?>
							<li><?php echo esc_html( $wp_showoff_line ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

			</div>
		<?php endforeach; ?>
	</div>

</section>
