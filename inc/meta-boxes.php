<?php
/**
 * Release metadata.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Most changelog rows one release may store.
 */
const WP_SHOWOFF_CHANGELOG_ROW_LIMIT = 200;

/**
 * Get the ceiling on stored changelog rows.
 */
function wp_showoff_changelog_row_limit() {

	$limit = (int) apply_filters( 'wp_showoff_changelog_row_limit', WP_SHOWOFF_CHANGELOG_ROW_LIMIT );

	return max( 1, $limit );
}

/**
 * Describe every release field.
 */
function wp_showoff_release_fields() {

	return [
		'_wp_showoff_path'         => [
			'label'       => __( 'Install path', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => false,
			'placeholder' => 'wp-content/plugins/formcaddy/formcaddy.php',
			'description' => __( 'Printed above the title, with the directory portion dimmed.', 'wp-showoff' ),
		],
		'_wp_showoff_lede'         => [
			'label'       => __( 'Lede', 'wp-showoff' ),
			'type'        => 'textarea',
			'rail'        => false,
			'placeholder' => '',
			'description' => __( 'One or two sentences under the title. Basic HTML is allowed; <em> is styled as the accent.', 'wp-showoff' ),
		],
		'_wp_showoff_version'      => [
			'label'       => __( 'Version', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'Version', 'wp-showoff' ),
			'placeholder' => '3.1.0',
			'description' => __( 'Shown as = 3.1.0 = wherever this release is listed.', 'wp-showoff' ),
		],
		'_wp_showoff_requires_wp'  => [
			'label'       => __( 'Requires at least', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'Requires at least', 'wp-showoff' ),
			'placeholder' => 'WP 6.4',
			'description' => '',
		],
		'_wp_showoff_tested'       => [
			'label'       => __( 'Tested up to', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'Tested up to', 'wp-showoff' ),
			'placeholder' => '6.8',
			'description' => __( 'Printed in the sage "this is true" colour.', 'wp-showoff' ),
		],
		'_wp_showoff_requires_php' => [
			'label'       => __( 'Requires PHP', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'Requires PHP', 'wp-showoff' ),
			'placeholder' => '8.1',
			'description' => '',
		],
		'_wp_showoff_installs'     => [
			'label'       => __( 'Active installs', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'Active installs', 'wp-showoff' ),
			'placeholder' => '31,000+',
			'description' => '',
		],
		'_wp_showoff_license'      => [
			'label'       => __( 'License', 'wp-showoff' ),
			'type'        => 'text',
			'rail'        => __( 'License', 'wp-showoff' ),
			'placeholder' => 'GPL-2.0+',
			'description' => '',
		],
		'_wp_showoff_cta_url'      => [
			'label'       => __( 'Download URL', 'wp-showoff' ),
			'type'        => 'url',
			'rail'        => false,
			'placeholder' => 'https://',
			'description' => __( 'Drives the card button. Leave empty and the button is not printed.', 'wp-showoff' ),
		],
		'_wp_showoff_beta'         => [
			'label'       => __( 'Beta release', 'wp-showoff' ),
			'type'        => 'checkbox',
			'rail'        => false,
			'placeholder' => '',
			'description' => __( 'Adds the "— beta" marker beside the title in listings.', 'wp-showoff' ),
		],
	];
}

/**
 * Register both meta boxes on the post editor.
 */
function wp_showoff_register_meta_boxes() {

	add_meta_box(
		'wp-showoff-release',
		esc_html__( 'Release details', 'wp-showoff' ),
		'wp_showoff_render_release_box',
		'post',
		'normal',
		'high'
	);

	add_meta_box(
		'wp-showoff-changelog',
		esc_html__( 'Changelog', 'wp-showoff' ),
		'wp_showoff_render_changelog_box',
		'post',
		'normal',
		'default'
	);
}

/**
 * Render the release details fields.
 */
function wp_showoff_render_release_box( $post ) {

	wp_nonce_field( 'wp_showoff_save_meta', 'wp_showoff_meta_nonce' );

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( wp_showoff_release_fields() as $key => $field ) {

		$value    = get_post_meta( $post->ID, $key, true );
		$field_id = 'wp-showoff-' . sanitize_key( $key );

		echo '<tr>';
		printf(
			'<th scope="row"><label for="%1$s">%2$s</label></th>',
			esc_attr( $field_id ),
			esc_html( $field['label'] )
		);
		echo '<td>';

		switch ( $field['type'] ) {

			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="3" class="large-text">%3$s</textarea>',
					esc_attr( $field_id ),
					esc_attr( $key ),
					esc_textarea( $value )
				);
				break;

			case 'checkbox':
				printf(
					'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
					esc_attr( $field_id ),
					esc_attr( $key ),
					checked( $value, '1', false ),
					esc_html__( 'Yes', 'wp-showoff' )
				);
				break;

			case 'url':
				printf(
					'<input type="url" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s">',
					esc_attr( $field_id ),
					esc_attr( $key ),
					esc_url( $value ),
					esc_attr( $field['placeholder'] )
				);
				break;

			default:
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s">',
					esc_attr( $field_id ),
					esc_attr( $key ),
					esc_attr( $value ),
					esc_attr( $field['placeholder'] )
				);
				break;
		}

		if ( '' !== $field['description'] ) {
			printf( '<p class="description">%s</p>', esc_html( $field['description'] ) );
		}

		echo '</td></tr>';
	}

	echo '</tbody></table>';
}

/**
 * Render the repeatable changelog rows.
 */
function wp_showoff_render_changelog_box( $post ) {

	wp_nonce_field( 'wp_showoff_save_changelog', 'wp_showoff_changelog_nonce' );

	$rows = get_post_meta( $post->ID, '_wp_showoff_changelog', true );

	if ( ! is_array( $rows ) ) {
		$rows = [];
	}

	echo '<p class="description">';
	esc_html_e( 'Newest release first. The top row is marked as the current release. Put one change per line.', 'wp-showoff' );
	echo '</p>';

	echo '<div id="wp-showoff-changelog-rows">';

	if ( empty( $rows ) ) {
		wp_showoff_render_changelog_row( 0, [] );
	} else {
		foreach ( array_values( $rows ) as $index => $row ) {
			wp_showoff_render_changelog_row( $index, $row );
		}
	}

	echo '</div>';

	printf(
		'<p><button type="button" class="button button-primary" id="wp-showoff-changelog-add">%s</button></p>',
		esc_html__( 'Add release', 'wp-showoff' )
	);

	echo '<script type="text/html" id="wp-showoff-changelog-template">';
	wp_showoff_render_changelog_row( '__INDEX__', [] );
	echo '</script>';
}

/**
 * Render one changelog row.
 */
function wp_showoff_render_changelog_row( $index, $row ) {

	$row = wp_parse_args(
		$row,
		[
			'version' => '',
			'date'    => '',
			'entries' => '',
		]
	);

	$name = 'wp_showoff_changelog[' . $index . ']';

	$id = 'wp-showoff-cl-' . $index;

	echo '<div class="wp-showoff-changelog-row">';

	echo '<div class="wp-showoff-changelog-head">';

	printf(
		'<p class="wp-showoff-field wp-showoff-field-version">
			<label for="%1$s-version">%2$s</label>
			<input type="text" id="%1$s-version" name="%3$s[version]" value="%4$s" placeholder="3.1.0">
		</p>',
		esc_attr( $id ),
		esc_html__( 'Version', 'wp-showoff' ),
		esc_attr( $name ),
		esc_attr( $row['version'] )
	);

	printf(
		'<p class="wp-showoff-field wp-showoff-field-date">
			<label for="%1$s-date">%2$s</label>
			<input type="date" id="%1$s-date" name="%3$s[date]" value="%4$s">
		</p>',
		esc_attr( $id ),
		esc_html__( 'Date', 'wp-showoff' ),
		esc_attr( $name ),
		esc_attr( $row['date'] )
	);

	printf(
		'<p class="wp-showoff-changelog-actions">
			<button type="button" class="button wp-showoff-changelog-remove">%s</button>
		</p>',
		esc_html__( 'Remove', 'wp-showoff' )
	);

	echo '</div>';

	printf(
		'<p class="wp-showoff-field">
			<label for="%1$s-entries">%2$s</label>
			<textarea id="%1$s-entries" name="%3$s[entries]" rows="4" placeholder="%4$s">%5$s</textarea>
		</p>',
		esc_attr( $id ),
		esc_html__( 'Changes, one per line', 'wp-showoff' ),
		esc_attr( $name ),
		esc_attr__( 'Conditional fields: show a field only when another answer matches.', 'wp-showoff' ),
		esc_textarea( $row['entries'] )
	);

	echo '</div>';
}

/**
 * Save both meta boxes.
 */
function wp_showoff_save_meta_boxes( $post_id, $post ) {

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( 'post' !== $post->post_type ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	wp_showoff_save_release_fields( $post_id );
	wp_showoff_save_changelog( $post_id );
}

/**
 * Save the release detail fields.
 */
function wp_showoff_save_release_fields( $post_id ) {

	if ( ! isset( $_POST['wp_showoff_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['wp_showoff_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'wp_showoff_save_meta' ) ) {
		return;
	}

	foreach ( wp_showoff_release_fields() as $key => $field ) {

		if ( 'checkbox' === $field['type'] ) {
			if ( empty( $_POST[ $key ] ) ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, '1' );
			}
			continue;
		}

		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		$raw = wp_unslash( $_POST[ $key ] );

		switch ( $field['type'] ) {
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'textarea':
				$value = wp_kses_post( $raw );
				break;
			default:
				$value = sanitize_text_field( $raw );
				break;
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

/**
 * Save the changelog rows.
 */
function wp_showoff_save_changelog( $post_id ) {

	if ( ! isset( $_POST['wp_showoff_changelog_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['wp_showoff_changelog_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'wp_showoff_save_changelog' ) ) {
		return;
	}

	if ( empty( $_POST['wp_showoff_changelog'] ) || ! is_array( $_POST['wp_showoff_changelog'] ) ) {
		delete_post_meta( $post_id, '_wp_showoff_changelog' );
		return;
	}

	$submitted = wp_unslash( $_POST['wp_showoff_changelog'] );
	$clean     = [];

	foreach ( $submitted as $row ) {

		if ( ! is_array( $row ) ) {
			continue;
		}

		if ( count( $clean ) >= wp_showoff_changelog_row_limit() ) {
			break;
		}

		$version = isset( $row['version'] ) ? sanitize_text_field( $row['version'] ) : '';
		$date    = isset( $row['date'] ) ? sanitize_text_field( $row['date'] ) : '';
		$entries = isset( $row['entries'] ) ? sanitize_textarea_field( $row['entries'] ) : '';

		if ( '' === $version && '' === trim( $entries ) ) {
			continue;
		}

		$clean[] = [
			'version' => $version,
			'date'    => $date,
			'entries' => $entries,
		];
	}

	if ( empty( $clean ) ) {
		delete_post_meta( $post_id, '_wp_showoff_changelog' );
		return;
	}

	update_post_meta( $post_id, '_wp_showoff_changelog', $clean );
}

/**
 * Load the changelog repeater script on the post editor only.
 */
function wp_showoff_admin_assets( $hook_suffix ) {

	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'post' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script(
		'wp-showoff-admin-changelog',
		WP_SHOWOFF_URI . '/assets/js/admin-changelog.js',
		[],
		wp_showoff_asset_version( '/assets/js/admin-changelog.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_add_inline_style(
		'common',
		'.wp-showoff-changelog-row{border:1px solid #dcdcde;background:#fff;'
		. 'padding:16px;margin:0 0 12px;border-radius:2px}'
		. '.wp-showoff-changelog-head{display:flex;flex-wrap:wrap;'
		. 'align-items:flex-end;gap:12px;margin:0 0 14px}'
		. '.wp-showoff-field{display:flex;flex-direction:column;gap:4px;margin:0}'
		. '.wp-showoff-field label{font-weight:600;line-height:1.4}'
		. '.wp-showoff-field-version{flex:1 1 14em;min-width:10em}'
		. '.wp-showoff-field-date{flex:0 0 12em}'
		. '.wp-showoff-changelog-row input[type="text"],'
		. '.wp-showoff-changelog-row input[type="date"]{width:100%;height:34px;'
		. 'box-sizing:border-box;margin:0;line-height:normal}'
		. '.wp-showoff-changelog-row textarea{width:100%;margin:0}'
		. '.wp-showoff-changelog-actions{margin:0 0 0 auto;flex:0 0 auto}'
		. '.wp-showoff-changelog-remove{height:34px}'
		. '.wp-showoff-changelog-remove:hover{border-color:#b32d2e;color:#b32d2e}'
		. '@media(max-width:600px){'
		. '.wp-showoff-field-version,.wp-showoff-field-date{flex:1 1 100%}'
		. '.wp-showoff-changelog-actions{margin-left:0}}'
	);
}
