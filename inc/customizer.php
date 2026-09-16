<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register a setting and its control in one call.
 */
function wp_showoff_add_setting( $wp_customize, $id, $args ) {

	$defaults = wp_showoff_defaults();

	$args = wp_parse_args(
		$args,
		[
			'section'     => '',
			'label'       => '',
			'description' => '',
			'type'        => 'text',
			'sanitize'    => 'sanitize_text_field',
			'choices'     => [],
			'input_attrs' => [],
		]
	);

	/*
	 * The registered default is what the control shows before anyone has saved anything.
	 */
	$wp_customize->add_setting(
		$id,
		[
			'default'           => $defaults[ $id ] ?? '',
			'sanitize_callback' => $args['sanitize'],
			'transport'         => 'refresh',
			'capability'        => 'edit_theme_options',
		]
	);

	$control = [
		'label'       => $args['label'],
		'description' => $args['description'],
		'section'     => $args['section'],
		'settings'    => $id,
		'type'        => $args['type'],
	];

	if ( ! empty( $args['choices'] ) ) {
		$control['choices'] = $args['choices'];
	}

	if ( ! empty( $args['input_attrs'] ) ) {
		$control['input_attrs'] = $args['input_attrs'];
	}

	$wp_customize->add_control( $id, $control );
}

/**
 * Build a category choice list for the front-page band selectors.
 */
function wp_showoff_category_choices() {

	$choices = [
		'0' => __( '— Select a category —', 'wp-showoff' ),
	];

	$categories = get_categories(
		[
			'hide_empty' => false,
			'orderby'    => 'name',
			'number'     => 200,
		]
	);

	foreach ( $categories as $category ) {
		$choices[ (string) $category->term_id ] = $category->name;
	}

	return $choices;
}

/**
 * Sanitise the colour scheme choice.
 */
function wp_showoff_sanitize_palette( $value ) {

	$value = sanitize_key( (string) $value );

	$choices = wp_showoff_palette_choices();

	return isset( $choices[ $value ] ) ? $value : '';
}

/**
 * Register every Customizer section and setting.
 */
function wp_showoff_customize_register( $wp_customize ) {

	$defaults = wp_showoff_defaults();

	$wp_customize->add_section(
		'wp_showoff_scheme',
		[
			'title'       => __( 'Colour scheme', 'wp-showoff' ),
			'description' => __( 'Repaints the whole theme. Type, spacing and layout are unaffected. Every scheme was contrast-checked against the same targets as the default.', 'wp-showoff' ),
			'priority'    => 24,
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_palette',
		[
			'section'     => 'wp_showoff_scheme',
			'label'       => __( 'Scheme', 'wp-showoff' ),
			'description' => __( 'Each scheme is a stylesheet in assets/css/palettes/. Edit one to recolour it, or add your own with the wp_showoff_palettes filter.', 'wp-showoff' ),
			'type'        => 'select',
			'choices'     => wp_showoff_palette_choices(),
			'sanitize'    => 'wp_showoff_sanitize_palette',
		]
	);

	$wp_customize->add_section(
		'wp_showoff_chrome',
		[
			'title'       => __( 'Site chrome', 'wp-showoff' ),
			'description' => __( 'The mono line at the top of every page, and the two footer lines.', 'wp-showoff' ),
			'priority'    => 25,
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_navbar_title',
		[
			'section' => 'wp_showoff_chrome',
			'label'   => __( 'Topbar title', 'wp-showoff' ),
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_footer_note',
		[
			'section'  => 'wp_showoff_chrome',
			'label'    => __( 'Footer note', 'wp-showoff' ),
			'type'     => 'textarea',
			'sanitize' => 'wp_kses_post',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_footer_email',
		[
			'section'  => 'wp_showoff_chrome',
			'label'    => __( 'Footer email address', 'wp-showoff' ),
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		]
	);

	$wp_customize->add_section(
		'wp_showoff_hero',
		[
			'title'       => __( 'Front page header block', 'wp-showoff' ),
			'description' => __( 'The style.css header comment, set as type. Each row here is one line of that block.', 'wp-showoff' ),
			'priority'    => 26,
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_name',
		[
			'section' => 'wp_showoff_hero',
			'label'   => __( 'Theme Name', 'wp-showoff' ),
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_desc',
		[
			'section'     => 'wp_showoff_hero',
			'label'       => __( 'Description', 'wp-showoff' ),
			'description' => __( 'Text wrapped in <em> is drawn in the accent colour.', 'wp-showoff' ),
			'type'        => 'textarea',
			'sanitize'    => 'wp_kses_post',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_author',
		[
			'section' => 'wp_showoff_hero',
			'label'   => __( 'Author', 'wp-showoff' ),
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_author_email',
		[
			'section'     => 'wp_showoff_hero',
			'label'       => __( 'Author email', 'wp-showoff' ),
			'description' => __( 'Printed beside the author name as <code>name &lt;address&gt;</code>, the way a theme header writes it. Leave empty to print the name alone.', 'wp-showoff' ),
			'type'        => 'email',
			'sanitize'    => 'sanitize_email',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_author_uri',
		[
			'section'  => 'wp_showoff_hero',
			'label'    => __( 'Author URI', 'wp-showoff' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_text_domain',
		[
			'section' => 'wp_showoff_hero',
			'label'   => __( 'Text Domain', 'wp-showoff' ),
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_hero_license',
		[
			'section' => 'wp_showoff_hero',
			'label'   => __( 'License', 'wp-showoff' ),
		]
	);

	foreach ( range( 1, 4 ) as $number ) {
		wp_showoff_add_setting(
			$wp_customize,
			'wp_showoff_hero_stat_' . $number,
			[
				'section'  => 'wp_showoff_hero',
				'label'    => sprintf( __( 'Footer statistic %d', 'wp-showoff' ), $number ),
				'sanitize' => 'wp_kses_post',
			]
		);
	}

	$wp_customize->add_section(
		'wp_showoff_bands',
		[
			'title'       => __( 'Product bands', 'wp-showoff' ),
			'description' => __( 'The grids on the front page and the release index. Each band takes its heading, note and count from the category itself, so edit those under Posts, Categories.', 'wp-showoff' ),
			'priority'    => 27,
		]
	);

	$category_choices = wp_showoff_category_choices();

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_themes_category',
		[
			'section'  => 'wp_showoff_bands',
			'label'    => __( 'First band category', 'wp-showoff' ),
			'type'     => 'select',
			'choices'  => $category_choices,
			'sanitize' => 'absint',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_plugins_category',
		[
			'section'  => 'wp_showoff_bands',
			'label'    => __( 'Second band category', 'wp-showoff' ),
			'type'     => 'select',
			'choices'  => $category_choices,
			'sanitize' => 'absint',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_band_count',
		[
			'section'     => 'wp_showoff_bands',
			'label'       => __( 'Front page: products per band', 'wp-showoff' ),
			'description' => __( 'The grid is two columns, so even numbers sit best.', 'wp-showoff' ),
			'type'        => 'number',
			'sanitize'    => 'wp_showoff_sanitize_band_limit',
			'input_attrs' => [
				'min'  => 1,
				'max'  => WP_SHOWOFF_BAND_CEILING,
				'step' => 1,
			],
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_index_band_count',
		[
			'section'     => 'wp_showoff_bands',
			'label'       => __( 'Release index: products per band', 'wp-showoff' ),
			'description' => sprintf(
				__( 'A band holding more than this links to its own category archive for the rest. Capped at %d: every post in a band is loaded in full, so an unbounded band is an out-of-memory error waiting for the catalog to grow into it.', 'wp-showoff' ),
				WP_SHOWOFF_BAND_CEILING
			),
			'type'        => 'number',
			'sanitize'    => 'wp_showoff_sanitize_band_limit',
			'input_attrs' => [
				'min'  => 1,
				'max'  => WP_SHOWOFF_BAND_CEILING,
				'step' => 1,
			],
		]
	);

	$wp_customize->add_section(
		'wp_showoff_support',
		[
			'title'       => __( 'Front page support columns', 'wp-showoff' ),
			'description' => __( 'Three short columns at the foot of the front page. Leave a title empty to drop that column.', 'wp-showoff' ),
			'priority'    => 28,
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_support_heading',
		[
			'section' => 'wp_showoff_support',
			'label'   => __( 'Band heading', 'wp-showoff' ),
		]
	);

	foreach ( range( 1, 3 ) as $number ) {

		wp_showoff_add_setting(
			$wp_customize,
			'wp_showoff_support_' . $number . '_title',
			[
				'section' => 'wp_showoff_support',
				'label'   => sprintf( __( 'Column %d title', 'wp-showoff' ), $number ),
			]
		);

		wp_showoff_add_setting(
			$wp_customize,
			'wp_showoff_support_' . $number . '_body',
			[
				'section'  => 'wp_showoff_support',
				'label'    => sprintf( __( 'Column %d text', 'wp-showoff' ), $number ),
				'type'     => 'textarea',
				'sanitize' => 'wp_kses_post',
			]
		);
	}

	$wp_customize->add_setting(
		'wp_showoff_contact_page',
		[
			'default'           => $defaults['wp_showoff_contact_page'] ?? 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
			'capability'        => 'edit_theme_options',
		]
	);

	$wp_customize->add_control(
		'wp_showoff_contact_page',
		[
			'label'       => __( 'Contact page', 'wp-showoff' ),
			'description' => __( 'Linked from the third support column and from the footer.', 'wp-showoff' ),
			'section'     => 'wp_showoff_support',
			'type'        => 'dropdown-pages',
		]
	);

	$wp_customize->add_setting(
		'wp_showoff_support_page',
		[
			'default'           => $defaults['wp_showoff_support_page'] ?? 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
			'capability'        => 'edit_theme_options',
		]
	);

	$wp_customize->add_control(
		'wp_showoff_support_page',
		[
			'label'       => __( 'Support page', 'wp-showoff' ),
			'description' => __( 'The secondary link under each sidebar card button.', 'wp-showoff' ),
			'section'     => 'wp_showoff_support',
			'type'        => 'dropdown-pages',
		]
	);

	$wp_customize->add_section(
		'wp_showoff_archives',
		[
			'title'       => __( 'Archive intros', 'wp-showoff' ),
			'description' => __( 'The sentence under the title on each listing template.', 'wp-showoff' ),
			'priority'    => 29,
		]
	);

	$archive_labels = [
		'archive'  => __( 'Archive intro', 'wp-showoff' ),
		'category' => __( 'Category intro', 'wp-showoff' ),
		'tag'      => __( 'Tag intro', 'wp-showoff' ),
		'search'   => __( 'Search intro', 'wp-showoff' ),
	];

	foreach ( $archive_labels as $key => $label ) {
		wp_showoff_add_setting(
			$wp_customize,
			'wp_showoff_' . $key . '_lede',
			[
				'section'  => 'wp_showoff_archives',
				'label'    => $label,
				'type'     => 'textarea',
				'sanitize' => 'wp_kses_post',
			]
		);
	}

	$wp_customize->add_section(
		'wp_showoff_contact',
		[
			'title'       => __( 'Contact page card', 'wp-showoff' ),
			'description' => __( 'The sidebar card on the Contact template, and the address the form delivers to. Empty rows are skipped.', 'wp-showoff' ),
			'priority'    => 30,
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_contact_recipient',
		[
			'section'     => 'wp_showoff_contact',
			'label'       => __( 'Deliver messages to', 'wp-showoff' ),
			'description' => __( 'Never printed on the page. Falls back to the site admin address.', 'wp-showoff' ),
			'type'        => 'email',
			'sanitize'    => 'sanitize_email',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_contact_email',
		[
			'section'  => 'wp_showoff_contact',
			'label'    => __( 'Card row: Email', 'wp-showoff' ),
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		]
	);

	wp_showoff_add_setting(
		$wp_customize,
		'wp_showoff_contact_security_email',
		[
			'section'  => 'wp_showoff_contact',
			'label'    => __( 'Card row: Security', 'wp-showoff' ),
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		]
	);

	$contact_labels = [
		'reply_time' => __( 'Card row: Reply time', 'wp-showoff' ),
		'hours'      => __( 'Card row: Hours', 'wp-showoff' ),
		'timezone'   => __( 'Card row: Timezone', 'wp-showoff' ),
		'scope'      => __( 'Card row: Support scope', 'wp-showoff' ),
	];

	foreach ( $contact_labels as $key => $label ) {
		wp_showoff_add_setting(
			$wp_customize,
			'wp_showoff_contact_' . $key,
			[
				'section' => 'wp_showoff_contact',
				'label'   => $label,
			]
		);
	}
}
