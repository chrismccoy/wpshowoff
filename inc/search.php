<?php
/**
 * Search URL
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send /?s=keyword to /search/keyword/.
 */
function wp_showoff_redirect_search_url( $wp ) {

	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return;
	}

	if ( ! get_option( 'permalink_structure' ) ) {
		return;
	}

	$vars = ( $wp instanceof WP ) ? (array) $wp->query_vars : [];

	if ( ! isset( $vars['s'] ) || ! empty( $vars['feed'] ) ) {
		return;
	}

	$method = isset( $_SERVER['REQUEST_METHOD'] )
		? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
		: 'GET';

	if ( 'GET' !== $method ) {
		return;
	}

	// Only the query-string form needs moving; /search/keyword/ is the target.
	if ( ! isset( $_GET['s'] ) ) {
		return;
	}

	$term = trim( sanitize_text_field( wp_unslash( $_GET['s'] ) ) );

	if ( '' === $term ) {
		return;
	}

	$destination = wp_showoff_search_url( $term, (int) ( $vars['paged'] ?? 0 ) );

	$extra = wp_unslash( $_GET );

	unset( $extra['s'], $extra['paged'] );

	if ( ! empty( $extra ) ) {

		$clean = [];

		foreach ( $extra as $key => $value ) {

			if ( is_array( $value ) ) {
				continue;
			}

			$key = sanitize_key( $key );

			if ( wp_showoff_is_campaign_param( $key ) ) {
				continue;
			}

			$clean[ $key ] = sanitize_text_field( $value );
		}

		if ( ! empty( $clean ) ) {
			$destination = add_query_arg( $clean, $destination );
		}
	}

	/**
	 * Filter the status code
	 */
	$status = (int) apply_filters( 'wp_showoff_search_redirect_status', 301 );

	wp_safe_redirect( $destination, $status );
	exit;
}

/**
 * Whether a query argument is a campaign tag rather than a real parameter.
 */
function wp_showoff_is_campaign_param( $key ) {

	static $exact = null;

	if ( null === $exact ) {

		$exact = [
			'fbclid'  => true,
			'gclid'   => true,
			'dclid'   => true,
			'gbraid'  => true,
			'wbraid'  => true,
			'msclkid' => true,
			'ttclid'  => true,
			'twclid'  => true,
			'igshid'  => true,
			'mc_cid'  => true,
			'mc_eid'  => true,
			'_ga'     => true,
			'_gl'     => true,
			'ref'     => true,
			'source'  => true,
		];

		/**
		 * Filter the query arguments dropped from a search redirect.
		 */
		$exact = (array) apply_filters( 'wp_showoff_campaign_params', $exact );
	}

	// isset() against a map, not a scan of a list.
	return isset( $exact[ $key ] ) || str_starts_with( $key, 'utm_' );
}

/**
 * Build the path-form URL for a search, with optional pagination.
 */
function wp_showoff_search_url( $term, $paged = 0 ) {

	$url = get_search_link( $term );

	if ( $paged > 1 ) {
		$url = trailingslashit( $url ) . 'page/' . $paged;
		$url = user_trailingslashit( $url, 'paged' );
	}

	return $url;
}
