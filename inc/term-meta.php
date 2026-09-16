<?php
/**
 * Term metadata.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Taxonomies that carry an archive note.
 */
function wp_showoff_note_taxonomies() {

	return [ 'category', 'post_tag' ];
}

/**
 * Register the archive note meta key.
 */
function wp_showoff_register_term_meta() {

	foreach ( wp_showoff_note_taxonomies() as $taxonomy ) {
		register_term_meta(
			$taxonomy,
			'wp_showoff_term_note',
			[
				'type'              => 'string',
				'description'       => __( 'Editorial note printed above the listing on this term archive.', 'wp-showoff' ),
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => 'wp_kses_post',
				'auth_callback'     => 'wp_showoff_can_edit_term_meta',
			]
		);
	}
}

/**
 * Whether the current user may edit term metadata.
 */
function wp_showoff_can_edit_term_meta() {

	return current_user_can( 'manage_categories' );
}

/**
 * Print the note field on the "add new term" screen.
 */
function wp_showoff_term_note_add_field() {

	wp_nonce_field( 'wp_showoff_save_term_note', 'wp_showoff_term_note_nonce' );

	echo '<div class="form-field term-wp-showoff-note-wrap">';
	printf(
		'<label for="wp-showoff-term-note">%s</label>',
		esc_html__( 'Archive note', 'wp-showoff' )
	);
	echo '<textarea id="wp-showoff-term-note" name="wp_showoff_term_note" rows="4"></textarea>';
	printf(
		'<p>%s</p>',
		esc_html__( 'Printed above the listing on this archive, indented behind a rule. Basic HTML is allowed. Leave empty to omit it.', 'wp-showoff' )
	);
	echo '</div>';
}

/**
 * Print the note field on the "edit term" screen.
 */
function wp_showoff_term_note_edit_field( $term ) {

	$note = get_term_meta( $term->term_id, 'wp_showoff_term_note', true );

	wp_nonce_field( 'wp_showoff_save_term_note', 'wp_showoff_term_note_nonce' );

	echo '<tr class="form-field term-wp-showoff-note-wrap">';
	printf(
		'<th scope="row"><label for="wp-showoff-term-note">%s</label></th>',
		esc_html__( 'Archive note', 'wp-showoff' )
	);
	echo '<td>';
	printf(
		'<textarea id="wp-showoff-term-note" name="wp_showoff_term_note" rows="5" class="large-text">%s</textarea>',
		esc_textarea( $note )
	);
	printf(
		'<p class="description">%s</p>',
		esc_html__( 'Printed above the listing on this archive, indented behind a rule. Basic HTML is allowed. Leave empty to omit it.', 'wp-showoff' )
	);
	echo '</td></tr>';
}

/**
 * Save the archive note.
 */
function wp_showoff_save_term_note( $term_id, $tt_id, $taxonomy ) {

	unset( $tt_id );

	if ( ! in_array( $taxonomy, wp_showoff_note_taxonomies(), true ) ) {
		return;
	}

	if ( ! isset( $_POST['wp_showoff_term_note_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['wp_showoff_term_note_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'wp_showoff_save_term_note' ) ) {
		return;
	}

	if ( ! wp_showoff_can_edit_term_meta() ) {
		return;
	}

	if ( ! isset( $_POST['wp_showoff_term_note'] ) ) {
		return;
	}

	$note = wp_kses_post( wp_unslash( $_POST['wp_showoff_term_note'] ) );

	if ( '' === trim( $note ) ) {
		delete_term_meta( $term_id, 'wp_showoff_term_note' );
		return;
	}

	update_term_meta( $term_id, 'wp_showoff_term_note', $note );
}
