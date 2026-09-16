<?php
/**
 * Archive entry.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_installs   = wp_showoff_get_meta( 'installs' );
$wp_showoff_categories = get_the_category();
$wp_showoff_category   = ! empty( $wp_showoff_categories ) ? $wp_showoff_categories[0]->name : '';

?>
<a class="entry reveal" href="<?php the_permalink(); ?>">

	<?php wp_showoff_entry_stamp(); ?>

	<div class="entry-body">
		<h2><?php the_title(); ?><?php wp_showoff_beta_marker(); ?></h2>
		<?php the_excerpt(); ?>
	</div>

	<?php if ( '' !== $wp_showoff_category || '' !== $wp_showoff_installs ) : ?>
		<p class="entry-kind">

			<?php if ( '' !== $wp_showoff_category ) : ?>
				<span>
					<?php wp_showoff_icon( 'folder' ); ?>
					<?php echo esc_html( $wp_showoff_category ); ?>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $wp_showoff_installs ) : ?>
				<span>
					<?php wp_showoff_icon( 'download' ); ?>
					<?php echo esc_html( $wp_showoff_installs ); ?>
				</span>
			<?php endif; ?>

		</p>
	<?php endif; ?>

</a>
