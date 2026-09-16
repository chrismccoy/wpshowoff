<?php
/**
 * Contact form.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_flag = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
$wp_showoff_note = '' !== $wp_showoff_flag ? wp_showoff_contact_notice( $wp_showoff_flag ) : [];

$wp_showoff_topics = [
	__( 'Bug report', 'wp-showoff' ),
	__( 'Question about a feature', 'wp-showoff' ),
	__( 'Pre-purchase question', 'wp-showoff' ),
	__( 'Custom work', 'wp-showoff' ),
	__( 'Something else', 'wp-showoff' ),
];

$wp_showoff_products = get_posts(
	[
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'numberposts'            => 30,
		'orderby'                => 'title',
		'order'                  => 'ASC',
		'suppress_filters'       => false,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	]
);

?>

<?php if ( ! empty( $wp_showoff_note ) ) : ?>
	<?php
	$wp_showoff_is_error    = ( 'error' === $wp_showoff_note['type'] );
	$wp_showoff_note_class  = $wp_showoff_is_error ? 'notice notice-error' : 'notice';
	$wp_showoff_note_role   = $wp_showoff_is_error ? 'alert' : 'status';
	?>
	<div class="<?php echo esc_attr( $wp_showoff_note_class ); ?>" role="<?php echo esc_attr( $wp_showoff_note_role ); ?>">
		<p>
			<b><?php echo esc_html( $wp_showoff_note['heading'] ); ?></b>
			<?php echo esc_html( $wp_showoff_note['message'] ); ?>
		</p>
	</div>
<?php endif; ?>

<form class="form" method="post" action="<?php the_permalink(); ?>">

	<?php wp_nonce_field( 'wp_showoff_contact', 'wp_showoff_contact_nonce' ); ?>

	<input type="hidden" name="<?php echo esc_attr( WP_SHOWOFF_TIMER ); ?>" value="<?php echo esc_attr( (string) time() ); ?>">

	<div class="hp-field" aria-hidden="true">
		<label for="wp-showoff-website"><?php esc_html_e( 'Leave this field empty', 'wp-showoff' ); ?></label>
		<input id="wp-showoff-website" type="text" name="<?php echo esc_attr( WP_SHOWOFF_HONEYPOT ); ?>" value="" tabindex="-1" autocomplete="off">
	</div>

	<div class="field-row">
		<label for="wp-showoff-name">
			<?php esc_html_e( 'Name', 'wp-showoff' ); ?>
			<span class="req" aria-hidden="true">*</span>
		</label>
		<input id="wp-showoff-name" name="name" type="text" required aria-required="true" autocomplete="name" placeholder="<?php esc_attr_e( 'What should I call you', 'wp-showoff' ); ?>">
	</div>

	<div class="field-row">
		<label for="wp-showoff-email">
			<?php esc_html_e( 'Email', 'wp-showoff' ); ?>
			<span class="req" aria-hidden="true">*</span>
		</label>
		<input id="wp-showoff-email" name="email" type="email" required aria-required="true" aria-describedby="wp-showoff-email-hint" autocomplete="email" placeholder="you@example.com">
		<p class="field-hint" id="wp-showoff-email-hint">
			<?php esc_html_e( 'Used to reply, and for nothing else. No list, no newsletter.', 'wp-showoff' ); ?>
		</p>
	</div>

	<div class="field-row">
		<label for="wp-showoff-site"><?php esc_html_e( 'Site URL', 'wp-showoff' ); ?></label>
		<input id="wp-showoff-site" name="site" type="url" aria-describedby="wp-showoff-site-hint" placeholder="https://">
		<p class="field-hint" id="wp-showoff-site-hint">
			<?php esc_html_e( 'Helpful for bugs — I can see the theme and version myself.', 'wp-showoff' ); ?>
		</p>
	</div>

	<div class="field-row">
		<label for="wp-showoff-topic"><?php esc_html_e( 'Topic', 'wp-showoff' ); ?></label>
		<select id="wp-showoff-topic" name="topic">
			<?php foreach ( $wp_showoff_topics as $wp_showoff_topic ) : ?>
				<option value="<?php echo esc_attr( $wp_showoff_topic ); ?>"><?php echo esc_html( $wp_showoff_topic ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<?php if ( ! empty( $wp_showoff_products ) ) : ?>
		<div class="field-row">
			<label for="wp-showoff-product"><?php esc_html_e( 'Product', 'wp-showoff' ); ?></label>
			<select id="wp-showoff-product" name="product">
				<?php foreach ( $wp_showoff_products as $wp_showoff_product ) : ?>
					<?php $wp_showoff_product_title = get_the_title( $wp_showoff_product ); ?>
					<option value="<?php echo esc_attr( $wp_showoff_product_title ); ?>">
						<?php echo esc_html( $wp_showoff_product_title ); ?>
					</option>
				<?php endforeach; ?>
				<option value="<?php esc_attr_e( 'Not about a product', 'wp-showoff' ); ?>">
					<?php esc_html_e( 'Not about a product', 'wp-showoff' ); ?>
				</option>
			</select>
		</div>
	<?php endif; ?>

	<div class="field-row">
		<label for="wp-showoff-message">
			<?php esc_html_e( 'Message', 'wp-showoff' ); ?>
			<span class="req" aria-hidden="true">*</span>
		</label>
		<textarea id="wp-showoff-message" name="message" required aria-required="true" placeholder="<?php esc_attr_e( 'What happened, what you expected, and the version you are on', 'wp-showoff' ); ?>"></textarea>
	</div>

	<div class="form-foot">
		<button class="btn" type="submit" name="wp_showoff_contact_submit" value="1">
			<?php esc_html_e( 'Send message', 'wp-showoff' ); ?>
		</button>
		<small><?php esc_html_e( 'No attachments over 5 MB — paste a link instead', 'wp-showoff' ); ?></small>
	</div>

</form>
