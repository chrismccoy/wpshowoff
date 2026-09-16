<?php
/**
 * Product card.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_version  = wp_showoff_get_meta( 'version' );
$wp_showoff_tested   = wp_showoff_get_meta( 'tested' );
$wp_showoff_installs = wp_showoff_get_meta( 'installs' );

?>
<a class="item reveal" href="<?php the_permalink(); ?>">

	<?php wp_showoff_path(); ?>

	<h3><?php the_title(); ?><?php wp_showoff_beta_marker(); ?></h3>

	<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>

	<?php if ( '' !== $wp_showoff_version || '' !== $wp_showoff_tested || '' !== $wp_showoff_installs ) : ?>
		<p class="meta">

			<?php if ( '' !== $wp_showoff_version ) : ?>
				<span class="<?php echo wp_showoff_is_beta() ? 'ver beta' : 'ver'; ?>">
					<s>=</s> <?php echo esc_html( $wp_showoff_version ); ?> <s>=</s>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $wp_showoff_tested ) : ?>
				<span>
					<?php
					printf(
						esc_html__( 'Tested to %s', 'wp-showoff' ),
						esc_html( $wp_showoff_tested )
					);
					?>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $wp_showoff_installs ) : ?>
				<span>
					<?php wp_showoff_icon( 'download' ); ?>
					<?php
					printf(
						esc_html__( '%s installs', 'wp-showoff' ),
						esc_html( $wp_showoff_installs )
					);
					?>
				</span>
			<?php endif; ?>

		</p>
	<?php endif; ?>

</a>
