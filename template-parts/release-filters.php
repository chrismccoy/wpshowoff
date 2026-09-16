<?php
/**
 * Release index filter chips.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'terms' => [],
	]
);

if ( count( (array) $args['terms'] ) < 2 ) {
	return;
}

$wp_showoff_total = wp_showoff_published_count();

?>
<ul class="filters">

	<li>
		<a class="chip" href="#primary" data-scroll-to="primary">
			<?php esc_html_e( 'All', 'wp-showoff' ); ?>
			<b><?php echo esc_html( number_format_i18n( $wp_showoff_total ) ); ?></b>
		</a>
	</li>

	<?php foreach ( $args['terms'] as $wp_showoff_term ) : ?>
		<li>
			<a
				class="chip"
				href="#<?php echo esc_attr( $wp_showoff_term->slug ); ?>"
				data-scroll-to="<?php echo esc_attr( $wp_showoff_term->slug ); ?>"
			>
				<?php wp_showoff_icon( 'folder' ); ?>
				<?php echo esc_html( $wp_showoff_term->name ); ?>
				<b><?php echo esc_html( number_format_i18n( (int) $wp_showoff_term->count ) ); ?></b>
			</a>
		</li>
	<?php endforeach; ?>

</ul>
