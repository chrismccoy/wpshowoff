<?php
/**
 * Filter chips.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'context'      => 'archive',
		'mark_current' => true,
	]
);

$wp_showoff_context = (string) $args['context'];
$wp_showoff_chips   = wp_showoff_get_chips( $wp_showoff_context );

if ( empty( $wp_showoff_chips ) ) {
	return;
}

switch ( $wp_showoff_context ) {

	case 'category':
	case 'tag':
		$wp_showoff_active = (int) get_queried_object_id();
		break;

	case 'search':
		$wp_showoff_active = isset( $_GET['cat'] ) ? absint( wp_unslash( $_GET['cat'] ) ) : 0;
		break;

	default:
		$wp_showoff_active = 0;
		break;
}

?>
<ul class="filters">
	<?php foreach ( $wp_showoff_chips as $wp_showoff_chip ) : ?>
		<?php
		$wp_showoff_count = number_format_i18n( (int) $wp_showoff_chip['count'] );

		if ( ! empty( $wp_showoff_chip['truncated'] ) ) {
			$wp_showoff_count .= '+';
		}

		$wp_showoff_match   = $wp_showoff_chip['match'] ?? null;
		$wp_showoff_current = $args['mark_current']
			&& ( null !== $wp_showoff_match )
			&& ( (int) $wp_showoff_match === $wp_showoff_active );

		$wp_showoff_kind = $wp_showoff_chip['kind'] ?? '';
		$wp_showoff_mark = [
			'category' => 'folder',
			'tag'      => 'hashtag',
		][ $wp_showoff_kind ] ?? '';
		?>
		<li>
			<?php if ( $wp_showoff_current ) : ?>
				<a class="chip" href="<?php echo esc_url( $wp_showoff_chip['url'] ); ?>" aria-current="page">
					<?php wp_showoff_icon( $wp_showoff_mark ); ?>
					<?php echo esc_html( $wp_showoff_chip['label'] ); ?>
					<b><?php echo esc_html( $wp_showoff_count ); ?></b>
				</a>
			<?php else : ?>
				<a class="chip" href="<?php echo esc_url( $wp_showoff_chip['url'] ); ?>">
					<?php wp_showoff_icon( $wp_showoff_mark ); ?>
					<?php echo esc_html( $wp_showoff_chip['label'] ); ?>
					<b><?php echo esc_html( $wp_showoff_count ); ?></b>
				</a>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
