<?php
/**
 * Front page support columns.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'first' => false,
	]
);

$wp_showoff_columns = [];

for ( $wp_showoff_i = 1; $wp_showoff_i <= 3; $wp_showoff_i++ ) {

	$wp_showoff_title = (string) wp_showoff_mod( 'wp_showoff_support_' . $wp_showoff_i . '_title' );

	if ( '' === trim( $wp_showoff_title ) ) {
		continue;
	}

	$wp_showoff_columns[] = [
		'title' => $wp_showoff_title,
		'body'  => (string) wp_showoff_mod( 'wp_showoff_support_' . $wp_showoff_i . '_body' ),
	];
}

if ( empty( $wp_showoff_columns ) ) {
	return;
}

$wp_showoff_classes = $args['first'] ? 'band band-top' : 'band';
$wp_showoff_heading = (string) wp_showoff_mod( 'wp_showoff_support_heading' );

?>
<section class="<?php echo esc_attr( $wp_showoff_classes ); ?>" id="support">

	<?php wp_showoff_band_head( $wp_showoff_heading ); ?>

	<div class="support">
		<?php foreach ( $wp_showoff_columns as $wp_showoff_column ) : ?>
			<div class="reveal">
				<h4><?php echo esc_html( $wp_showoff_column['title'] ); ?></h4>

				<?php if ( '' !== trim( $wp_showoff_column['body'] ) ) : ?>
					<p><?php echo wp_kses_post( $wp_showoff_column['body'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
