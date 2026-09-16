<?php
/**
 * Search form.
 */

defined( 'ABSPATH' ) || exit;

$wp_showoff_field_id = 'wp-showoff-search-' . wp_unique_id();

$wp_showoff_search_pattern = get_option( 'permalink_structure' )
	? (string) get_search_link( '__WP_SHOWOFF_TERM__' )
	: '';

?>
<form
	class="searchform"
	role="search"
	method="get"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	<?php if ( '' !== $wp_showoff_search_pattern ) : ?>
		data-search-pattern="<?php echo esc_attr( $wp_showoff_search_pattern ); ?>"
	<?php endif; ?>
>
	<label for="<?php echo esc_attr( $wp_showoff_field_id ); ?>">
		<?php esc_html_e( 'Search releases', 'wp-showoff' ); ?>
	</label>

	<input
		id="<?php echo esc_attr( $wp_showoff_field_id ); ?>"
		type="search"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'version, product, or changelog text', 'wp-showoff' ); ?>"
		autocomplete="off"
	>

	<button type="submit"><?php esc_html_e( 'Search', 'wp-showoff' ); ?></button>
</form>
