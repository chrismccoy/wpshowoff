<?php
/**
 * Contact form delivery.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Name of the honeypot field. Real people never fill it in.
 */
const WP_SHOWOFF_HONEYPOT = 'wp_showoff_website';

/**
 * Name of the hidden field carrying the time the form was rendered.
 */
const WP_SHOWOFF_TIMER = 'wp_showoff_started';

/**
 * Fastest a human plausibly fills in this form, in seconds.
 */
const WP_SHOWOFF_MIN_SECONDS = 3;

/**
 * Messages accepted from one address per hour.
 */
const WP_SHOWOFF_RATE_LIMIT = 5;

/**
 * Register the contact endpoint.
 */
function wp_showoff_register_contact_route() {

	register_rest_route(
		'wp-showoff/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'wp_showoff_rest_contact',
			'permission_callback' => 'wp_showoff_contact_permission',
			'args'                => [
				'name'    => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'email'   => [
					'required'          => true,
					'type'              => 'string',
					'format'            => 'email',
					'sanitize_callback' => 'sanitize_email',
				],
				'site'    => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'esc_url_raw',
				],
				'topic'   => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'product' => [
					'required'          => false,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'message' => [
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_textarea_field',
				],
			],
		]
	);
}

/**
 * Authorise a contact submission.
 */
function wp_showoff_contact_permission( $request ) {

	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'wp_showoff_bad_nonce',
			__( 'This page has been open a while. Reload it and send the message again — nothing you typed is lost.', 'wp-showoff' ),
			[ 'status' => 403 ]
		);
	}

	return true;
}

/**
 * Handle a contact submission over REST.
 */
function wp_showoff_rest_contact( $request ) {

	$result = wp_showoff_process_contact(
		[
			'name'      => (string) $request->get_param( 'name' ),
			'email'     => (string) $request->get_param( 'email' ),
			'site'      => (string) $request->get_param( 'site' ),
			'topic'     => (string) $request->get_param( 'topic' ),
			'product'   => (string) $request->get_param( 'product' ),
			'message'   => (string) $request->get_param( 'message' ),
			'honeypot'  => (string) $request->get_param( WP_SHOWOFF_HONEYPOT ),
			'started'   => (int) $request->get_param( WP_SHOWOFF_TIMER ),
		]
	);

	if ( is_wp_error( $result ) ) {

		$status = (int) ( $result->get_error_data()['status'] ?? 400 );

		return new WP_Error(
			$result->get_error_code(),
			$result->get_error_message(),
			[ 'status' => $status ]
		);
	}

	return new WP_REST_Response(
		[
			'sent'    => true,
			'heading' => __( 'Message sent', 'wp-showoff' ),
			'message' => __( 'Thanks — I have your message and the version details. You will get a reply at the address you gave, inside two business days.', 'wp-showoff' ),
		],
		200
	);
}

/**
 * Keep the contact page out of page caches.
 */
function wp_showoff_contact_no_cache() {

	if ( is_admin() || ! is_page_template( 'template-pages/template-contact.php' ) ) {
		return;
	}

	nocache_headers();
}

/**
 * Handle a contact submission posted without JavaScript.
 */
function wp_showoff_handle_contact_post() {

	if ( ! isset( $_POST['wp_showoff_contact_submit'] ) ) {
		return;
	}

	if ( ! is_page_template( 'template-pages/template-contact.php' ) ) {
		return;
	}

	$redirect = get_permalink();

	if ( ! isset( $_POST['wp_showoff_contact_nonce'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'nonce', $redirect ) );
		exit;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['wp_showoff_contact_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'wp_showoff_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'nonce', $redirect ) );
		exit;
	}

	$result = wp_showoff_process_contact(
		[
			'name'     => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'    => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'site'     => isset( $_POST['site'] ) ? esc_url_raw( wp_unslash( $_POST['site'] ) ) : '',
			'topic'    => isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : '',
			'product'  => isset( $_POST['product'] ) ? sanitize_text_field( wp_unslash( $_POST['product'] ) ) : '',
			'message'  => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
			'honeypot' => isset( $_POST[ WP_SHOWOFF_HONEYPOT ] ) ? sanitize_text_field( wp_unslash( $_POST[ WP_SHOWOFF_HONEYPOT ] ) ) : '',
			'started'  => isset( $_POST[ WP_SHOWOFF_TIMER ] ) ? absint( wp_unslash( $_POST[ WP_SHOWOFF_TIMER ] ) ) : 0,
		]
	);

	$flag = is_wp_error( $result ) ? $result->get_error_code() : 'sent';

	wp_safe_redirect( add_query_arg( 'contact', rawurlencode( $flag ), $redirect ) );
	exit;
}

/**
 * Validate a submission and deliver it.
 */
function wp_showoff_process_contact( $fields ) {

	$fields = wp_parse_args(
		$fields,
		[
			'name'     => '',
			'email'    => '',
			'site'     => '',
			'topic'    => '',
			'product'  => '',
			'message'  => '',
			'honeypot' => '',
			'started'  => 0,
		]
	);

	if ( '' !== trim( (string) $fields['honeypot'] ) ) {
		return true;
	}

	$elapsed = time() - (int) $fields['started'];

	if ( $fields['started'] > 0 && $elapsed < WP_SHOWOFF_MIN_SECONDS ) {
		return true;
	}

	if ( '' === trim( $fields['name'] ) ) {
		return new WP_Error(
			'name',
			__( 'Add a name I can address the reply to, then send it again. Everything else you typed is still here.', 'wp-showoff' ),
			[ 'status' => 400 ]
		);
	}

	if ( ! is_email( $fields['email'] ) ) {
		return new WP_Error(
			'email',
			__( 'Add an email address I can reply to, then send it again. Everything else you typed is still here.', 'wp-showoff' ),
			[ 'status' => 400 ]
		);
	}

	if ( '' === trim( $fields['message'] ) ) {
		return new WP_Error(
			'message',
			__( 'The message came through empty. Add a line or two about what happened, then send it again.', 'wp-showoff' ),
			[ 'status' => 400 ]
		);
	}

	if ( ! wp_showoff_within_rate_limit() ) {
		return new WP_Error(
			'rate',
			__( 'That is several messages in a short time. Wait an hour, or write directly to the address on this page.', 'wp-showoff' ),
			[ 'status' => 429 ]
		);
	}

	$sent = wp_mail(
		wp_showoff_contact_recipient(),
		wp_showoff_contact_subject( $fields ),
		wp_showoff_contact_body( $fields ),
		wp_showoff_contact_headers( $fields )
	);

	if ( ! $sent ) {
		return new WP_Error(
			'delivery',
			__( 'The message could not be sent from this site. Write to the address on this page instead — it reaches the same inbox.', 'wp-showoff' ),
			[ 'status' => 500 ]
		);
	}

	wp_showoff_record_submission();

	return true;
}

/**
 * Describe for the no-JavaScript path.
 */
function wp_showoff_contact_notice( $code ) {

	if ( 'sent' === $code ) {
		return [
			'type'    => 'success',
			'heading' => __( 'Message sent', 'wp-showoff' ),
			'message' => __( 'Thanks — I have your message and the version details. You will get a reply at the address you gave, inside two business days.', 'wp-showoff' ),
		];
	}

	$messages = [
		'name'     => __( 'Add a name I can address the reply to, then send it again. Everything else you typed is still here.', 'wp-showoff' ),
		'email'    => __( 'Add an email address I can reply to, then send it again. Everything else you typed is still here.', 'wp-showoff' ),
		'message'  => __( 'The message came through empty. Add a line or two about what happened, then send it again.', 'wp-showoff' ),
		'rate'     => __( 'That is several messages in a short time. Wait an hour, or write directly to the address on this page.', 'wp-showoff' ),
		'delivery' => __( 'The message could not be sent from this site. Write to the address on this page instead — it reaches the same inbox.', 'wp-showoff' ),
		'nonce'    => __( 'This page had been open a while, so the message was not sent. Send it again — nothing you typed is lost.', 'wp-showoff' ),
	];

	if ( ! isset( $messages[ $code ] ) ) {
		return [];
	}

	return [
		'type'    => 'error',
		'heading' => __( 'Message not sent', 'wp-showoff' ),
		'message' => $messages[ $code ],
	];
}

/**
 * Build the notification subject line.
 */
function wp_showoff_contact_subject( $fields ) {

	$topic = '' !== $fields['topic'] ? $fields['topic'] : __( 'Message', 'wp-showoff' );

	return sprintf(
		__( '[%1$s] %2$s from %3$s', 'wp-showoff' ),
		get_bloginfo( 'name' ),
		$topic,
		$fields['name']
	);
}

/**
 * Build the notification body.
 */
function wp_showoff_contact_body( $fields ) {

	$lines = [
		sprintf( '%s: %s', __( 'Name', 'wp-showoff' ), $fields['name'] ),
		sprintf( '%s: %s', __( 'Email', 'wp-showoff' ), $fields['email'] ),
	];

	if ( '' !== $fields['site'] ) {
		$lines[] = sprintf( '%s: %s', __( 'Site', 'wp-showoff' ), $fields['site'] );
	}

	if ( '' !== $fields['topic'] ) {
		$lines[] = sprintf( '%s: %s', __( 'Topic', 'wp-showoff' ), $fields['topic'] );
	}

	if ( '' !== $fields['product'] ) {
		$lines[] = sprintf( '%s: %s', __( 'Product', 'wp-showoff' ), $fields['product'] );
	}

	$lines[] = '';
	$lines[] = $fields['message'];

	return implode( "\n", $lines );
}

/**
 * Build the notification headers.
 */
function wp_showoff_contact_headers( $fields ) {

	return [
		sprintf( 'Reply-To: %1$s <%2$s>', $fields['name'], $fields['email'] ),
		'Content-Type: text/plain; charset=UTF-8',
	];
}

/**
 * Build a per-sender key for rate limiting.
 */
function wp_showoff_rate_key() {

	$address = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: 'unknown';

	/**
	 * Filter the address the contact limit counts against.
	 */
	$address = (string) apply_filters( 'wp_showoff_rate_address', $address );

	return 'wp_showoff_rate_' . substr( md5( $address . wp_salt( 'auth' ) ), 0, 24 );
}

/**
 * Read the sender's current hourly window.
 */
function wp_showoff_rate_window() {

	$window = wp_showoff_cache_get( wp_showoff_rate_key(), 'wp_showoff_rate' );

	if ( ! is_array( $window ) || ! isset( $window['count'], $window['start'] ) ) {
		return [
			'count' => 0,
			'start' => 0,
		];
	}

	// A window that has run its hour is spent, whatever the storage still holds.
	if ( ( time() - (int) $window['start'] ) >= HOUR_IN_SECONDS ) {
		return [
			'count' => 0,
			'start' => 0,
		];
	}

	return [
		'count' => (int) $window['count'],
		'start' => (int) $window['start'],
	];
}

/**
 * Whether this sender has no rate limit
 */
function wp_showoff_within_rate_limit() {

	$window = wp_showoff_rate_window();

	return $window['count'] < WP_SHOWOFF_RATE_LIMIT;
}

/**
 * Count a delivered message against the sender's hourly limit.
 */
function wp_showoff_record_submission() {

	$window = wp_showoff_rate_window();

	$start   = $window['start'] ? $window['start'] : time();
	$expires = max( 60, HOUR_IN_SECONDS - ( time() - $start ) );

	wp_showoff_cache_set(
		wp_showoff_rate_key(),
		[
			'count' => $window['count'] + 1,
			'start' => $start,
		],
		'wp_showoff_rate',
		$expires
	);
}
