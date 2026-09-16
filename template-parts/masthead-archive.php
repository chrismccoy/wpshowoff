<?php
/**
 * Listing masthead.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'label' => '',
		'count' => '',
		'title' => '',
		'lede'  => '',
		'size'  => 'xl',
	]
);

$wp_showoff_title_class = ( 'lg' === $args['size'] ) ? 'title-lg' : 'title-xl';

?>
<section class="masthead">

	<?php if ( '' !== $args['label'] ) : ?>
		<?php wp_showoff_masthead_eyebrow( $args['label'], $args['count'] ); ?>
	<?php endif; ?>

	<h1 class="<?php echo esc_attr( $wp_showoff_title_class ); ?>">
		<?php echo esc_html( $args['title'] ); ?>
	</h1>

	<?php if ( '' !== trim( (string) $args['lede'] ) ) : ?>
		<p class="lede"><?php echo wp_kses_post( $args['lede'] ); ?></p>
	<?php endif; ?>

</section>
