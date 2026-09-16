<?php
/**
 * Front page product band.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'category_id' => 0,
		'term'        => null,
		'first'       => false,
		'limit'       => (int) wp_showoff_mod( 'wp_showoff_band_count' ),
		'ids'         => null,
	]
);

$wp_showoff_term = $args['term'] instanceof WP_Term
	? $args['term']
	: get_term( (int) $args['category_id'], 'category' );

if ( ! $wp_showoff_term instanceof WP_Term ) {
	return;
}

$wp_showoff_ids = is_array( $args['ids'] )
	? array_map( 'absint', $args['ids'] )
	: ( wp_showoff_band_post_ids( [ (int) $wp_showoff_term->term_id => (int) $args['limit'] ] )[ (int) $wp_showoff_term->term_id ] ?? [] );

$wp_showoff_ids = array_filter( $wp_showoff_ids );

if ( empty( $wp_showoff_ids ) ) {
	return;
}

$wp_showoff_classes = $args['first'] ? 'band band-top' : 'band';

$wp_showoff_note = '' !== trim( (string) $wp_showoff_term->description )
	? term_description( $wp_showoff_term )
	: '';

?>
<section class="<?php echo esc_attr( $wp_showoff_classes ); ?>" id="<?php echo esc_attr( $wp_showoff_term->slug ); ?>">

	<?php
	wp_showoff_band_head(
		$wp_showoff_term->name,
		number_format_i18n( (int) $wp_showoff_term->count )
	);
	?>

	<?php if ( '' !== trim( (string) $wp_showoff_note ) ) : ?>
		<p class="band-note"><?php echo wp_kses_post( $wp_showoff_note ); ?></p>
	<?php endif; ?>

	<div class="grid">
		<?php
		foreach ( $wp_showoff_ids as $wp_showoff_id ) :

			$wp_showoff_post = get_post( $wp_showoff_id );

			if ( ! $wp_showoff_post instanceof WP_Post ) {
				continue;
			}

			$GLOBALS['post'] = $wp_showoff_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $wp_showoff_post );

			get_template_part( 'template-parts/content-card' );

		endforeach;

		wp_reset_postdata();
		?>
	</div>

	<?php
	$wp_showoff_shown = count( $wp_showoff_ids );

	if ( (int) $wp_showoff_term->count > $wp_showoff_shown ) :
		?>
		<p class="band-more">
			<a class="chip" href="<?php echo esc_url( (string) get_category_link( $wp_showoff_term->term_id ) ); ?>">
				<?php
				printf(
					esc_html__( 'All %s →', 'wp-showoff' ),
					esc_html( number_format_i18n( (int) $wp_showoff_term->count ) )
				);
				?>
			</a>
		</p>
	<?php endif; ?>
</section>
