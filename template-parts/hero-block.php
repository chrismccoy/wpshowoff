<?php
/**
 * Front page header block.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_name        = (string) wp_showoff_mod( 'wp_showoff_hero_name' );
$wp_showoff_desc        = (string) wp_showoff_mod( 'wp_showoff_hero_desc' );
$wp_showoff_author      = (string) wp_showoff_mod( 'wp_showoff_hero_author' );
$wp_showoff_author_mail = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_hero_author_email' ) );
$wp_showoff_author_uri  = (string) wp_showoff_mod( 'wp_showoff_hero_author_uri' );
$wp_showoff_domain      = (string) wp_showoff_mod( 'wp_showoff_hero_text_domain' );
$wp_showoff_license     = (string) wp_showoff_mod( 'wp_showoff_hero_license' );

if ( '' !== $wp_showoff_author && is_email( $wp_showoff_author_mail ) ) {
	$wp_showoff_author = sprintf( '%1$s <%2$s>', $wp_showoff_author, $wp_showoff_author_mail );
}

$wp_showoff_mono_rows = [
	__( 'Author', 'wp-showoff' )      => $wp_showoff_author,
	__( 'Author URI', 'wp-showoff' )  => $wp_showoff_author_uri,
	__( 'Text Domain', 'wp-showoff' ) => $wp_showoff_domain,
	__( 'License', 'wp-showoff' )     => $wp_showoff_license,
];

?>
<section class="hero">
	<div class="block">
		<span class="star" aria-hidden="true">*</span>

		<?php if ( '' !== $wp_showoff_name ) : ?>
			<div class="row tight row-name">
				<span class="key"><?php esc_html_e( 'Theme Name', 'wp-showoff' ); ?></span>
				<div class="val">
					<h1 class="name"><?php echo esc_html( $wp_showoff_name ); ?></h1>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( '' !== trim( $wp_showoff_desc ) ) : ?>
			<div class="row">
				<span class="key"><?php esc_html_e( 'Description', 'wp-showoff' ); ?></span>
				<p class="lede"><?php echo wp_kses_post( $wp_showoff_desc ); ?></p>
			</div>
		<?php endif; ?>

		<?php foreach ( $wp_showoff_mono_rows as $wp_showoff_key => $wp_showoff_value ) : ?>
			<?php if ( '' === trim( (string) $wp_showoff_value ) ) : ?>
				<?php continue; ?>
			<?php endif; ?>

			<div class="row tight">
				<span class="key"><?php echo esc_html( $wp_showoff_key ); ?></span>
				<span class="val-mono"><?php echo esc_html( $wp_showoff_value ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>

	<?php
	$wp_showoff_stats = [];

	for ( $wp_showoff_i = 1; $wp_showoff_i <= 4; $wp_showoff_i++ ) {

		$wp_showoff_stat = (string) wp_showoff_mod( 'wp_showoff_hero_stat_' . $wp_showoff_i );

		if ( '' !== trim( $wp_showoff_stat ) ) {
			$wp_showoff_stats[] = $wp_showoff_stat;
		}
	}
	?>

	<?php if ( ! empty( $wp_showoff_stats ) ) : ?>
		<div class="hero-foot">
			<?php foreach ( $wp_showoff_stats as $wp_showoff_stat ) : ?>
				<span><?php echo wp_kses_post( $wp_showoff_stat ); ?></span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
