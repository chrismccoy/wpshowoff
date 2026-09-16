<?php
/**
 * Sidebar specification card.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'source' => 'post',
	]
);

$wp_showoff_rows = [];
$wp_showoff_cta  = [
	'url'       => '',
	'label'     => '',
	'sub_url'   => '',
	'sub_label' => '',
];

if ( 'customizer' === $args['source'] ) {

	$wp_showoff_email    = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_contact_email' ) );
	$wp_showoff_security = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_contact_security_email' ) );

	$wp_showoff_rows = [
		[ __( 'Email', 'wp-showoff' ), $wp_showoff_email, false ],
		[ __( 'Security', 'wp-showoff' ), $wp_showoff_security, false ],
		[ __( 'Reply time', 'wp-showoff' ), (string) wp_showoff_mod( 'wp_showoff_contact_reply_time' ), true ],
		[ __( 'Hours', 'wp-showoff' ), (string) wp_showoff_mod( 'wp_showoff_contact_hours' ), false ],
		[ __( 'Timezone', 'wp-showoff' ), (string) wp_showoff_mod( 'wp_showoff_contact_timezone' ), false ],
		[ __( 'Support scope', 'wp-showoff' ), (string) wp_showoff_mod( 'wp_showoff_contact_scope' ), false ],
	];

	if ( is_email( $wp_showoff_email ) ) {
		$wp_showoff_cta['url']   = 'mailto:' . $wp_showoff_email;
		$wp_showoff_cta['label'] = __( 'Email directly', 'wp-showoff' );
	}

	$wp_showoff_support_page = (int) wp_showoff_mod( 'wp_showoff_support_page' );

	if ( $wp_showoff_support_page ) {
		$wp_showoff_cta['sub_url']   = (string) get_permalink( $wp_showoff_support_page );
		$wp_showoff_cta['sub_label'] = __( 'What support covers', 'wp-showoff' );
	}
} else {

	$wp_showoff_version = wp_showoff_get_meta( 'version' );

	$wp_showoff_rows = [
		[ __( 'Version', 'wp-showoff' ), $wp_showoff_version, false ],
		[ __( 'Requires at least', 'wp-showoff' ), wp_showoff_get_meta( 'requires_wp' ), false ],
		[ __( 'Tested up to', 'wp-showoff' ), wp_showoff_get_meta( 'tested' ), true ],
		[ __( 'Requires PHP', 'wp-showoff' ), wp_showoff_get_meta( 'requires_php' ), false ],
		[ __( 'Active installs', 'wp-showoff' ), wp_showoff_get_meta( 'installs' ), false ],
		[ __( 'Last updated', 'wp-showoff' ), get_the_modified_date(), false ],
		[ __( 'License', 'wp-showoff' ), wp_showoff_get_meta( 'license' ), false ],
	];

	$wp_showoff_download = wp_showoff_get_meta( 'cta_url' );

	if ( '' !== $wp_showoff_download ) {

		$wp_showoff_cta['url'] = $wp_showoff_download;

		$wp_showoff_cta['label'] = ( '' !== $wp_showoff_version )
			? sprintf(
				__( 'Download %s', 'wp-showoff' ),
				$wp_showoff_version
			)
			: __( 'Download', 'wp-showoff' );
	}

	if ( ! empty( wp_showoff_get_changelog() ) ) {
		$wp_showoff_cta['sub_url']   = '#changelog';
		$wp_showoff_cta['sub_label'] = __( 'Read the changelog first', 'wp-showoff' );
	}
}

$wp_showoff_rows = array_values(
	array_filter(
		$wp_showoff_rows,
		static function ( $row ) {
			return '' !== trim( (string) $row[1] );
		}
	)
);

if ( empty( $wp_showoff_rows ) && '' === $wp_showoff_cta['url'] ) {
	return;
}

?>
<aside class="rail">
	<div class="card">

		<?php if ( ! empty( $wp_showoff_rows ) ) : ?>
			<dl>
				<?php foreach ( $wp_showoff_rows as $wp_showoff_row ) : ?>
					<dt><?php echo esc_html( $wp_showoff_row[0] ); ?></dt>

					<?php if ( $wp_showoff_row[2] ) : ?>
						<dd class="ok"><?php echo esc_html( $wp_showoff_row[1] ); ?></dd>
					<?php else : ?>
						<dd><?php echo esc_html( $wp_showoff_row[1] ); ?></dd>
					<?php endif; ?>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>

		<?php if ( '' !== $wp_showoff_cta['url'] ) : ?>
			<a class="cta" href="<?php echo esc_url( $wp_showoff_cta['url'] ); ?>">
				<?php echo esc_html( $wp_showoff_cta['label'] ); ?>
			</a>
		<?php endif; ?>

		<?php if ( '' !== $wp_showoff_cta['sub_url'] ) : ?>
			<a class="cta-sub" href="<?php echo esc_url( $wp_showoff_cta['sub_url'] ); ?>">
				<?php echo esc_html( $wp_showoff_cta['sub_label'] ); ?>
			</a>
		<?php endif; ?>

	</div>
</aside>
