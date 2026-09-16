<?php
/**
 * Schema.org structured data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD graph for the current request.
 */
function wp_showoff_print_schema() {

	if ( is_404() || is_feed() ) {
		return;
	}

	$graph = [];

	if ( is_front_page() || is_home() ) {
		$graph[] = wp_showoff_schema_website();
		$graph[] = wp_showoff_schema_publisher();
	}

	$breadcrumb = wp_showoff_schema_breadcrumb();

	if ( ! empty( $breadcrumb ) ) {
		$graph[] = $breadcrumb;
	}

	if ( is_single() ) {

		$graph[] = wp_showoff_schema_article();

		$software = wp_showoff_schema_software();

		if ( ! empty( $software ) ) {
			$graph[] = $software;
		}
	}

	if ( empty( $graph ) ) {
		return;
	}

	$document = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	$json = wp_json_encode(
		$document,
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	);

	if ( false === $json ) {
		return;
	}

	echo "\n<script type=\"application/ld+json\">" . $json . "</script>\n";
}

/**
 * Describe the site itself.
 */
function wp_showoff_schema_website() {

	return [
		'@type'       => 'WebSite',
		'@id'         => home_url( '/#website' ),
		'url'         => home_url( '/' ),
		'name'        => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'inLanguage'  => get_bloginfo( 'language' ),
	];
}

/**
 * Describe whoever publishes the site.
 */
function wp_showoff_schema_publisher() {

	$node = [
		'@type' => 'Person',
		'@id'   => home_url( '/#publisher' ),
		'name'  => (string) wp_showoff_mod( 'wp_showoff_hero_author' ),
	];

	$url = (string) wp_showoff_mod( 'wp_showoff_hero_author_uri' );

	if ( '' !== $url ) {
		$node['url'] = $url;
	}

	return $node;
}

/**
 * Describe the current single post as an article.
 */
function wp_showoff_schema_article() {

	$post_id = get_the_ID();

	$node = [
		'@type'            => 'Article',
		'@id'              => get_permalink( $post_id ) . '#article',
		'headline'         => get_the_title( $post_id ),
		'url'              => get_permalink( $post_id ),
		'datePublished'    => get_the_date( DATE_W3C, $post_id ),
		'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'mainEntityOfPage' => [
			'@type' => 'WebPage',
			'@id'   => get_permalink( $post_id ),
		],
		'author'           => [
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
		],
		'publisher'        => [
			'@id' => home_url( '/#publisher' ),
		],
	];

	$excerpt = wp_showoff_schema_description( $post_id );

	if ( '' !== $excerpt ) {
		$node['description'] = $excerpt;
	}

	$keywords = [];

	foreach ( (array) get_the_tags( $post_id ) as $tag ) {
		if ( $tag instanceof WP_Term ) {
			$keywords[] = $tag->name;
		}
	}

	if ( ! empty( $keywords ) ) {
		$node['keywords'] = $keywords;
	}

	return $node;
}

/**
 * Build the description line for a post's schema node.
 */
function wp_showoff_schema_description( $post_id ) {

	if ( has_excerpt( $post_id ) ) {
		return trim( wp_strip_all_tags( get_the_excerpt( $post_id ) ) );
	}

	$content = (string) get_post_field( 'post_content', $post_id );

	if ( '' === trim( $content ) ) {
		return '';
	}

	return trim(
		wp_trim_words(
			wp_strip_all_tags( strip_shortcodes( $content ) ),
			55,
			'…'
		)
	);
}

/**
 * Describe the release as a piece of software.
 */
function wp_showoff_schema_software() {

	$version = wp_showoff_get_meta( 'version' );

	if ( '' === $version ) {
		return [];
	}

	$post_id = get_the_ID();

	$node = [
		'@type'              => 'SoftwareApplication',
		'@id'                => get_permalink( $post_id ) . '#software',
		'name'               => get_the_title( $post_id ),
		'softwareVersion'    => $version,
		'url'                => get_permalink( $post_id ),
		'applicationCategory' => 'DeveloperApplication',
		'operatingSystem'    => 'WordPress',
		'datePublished'      => get_the_date( DATE_W3C, $post_id ),
		'dateModified'       => get_the_modified_date( DATE_W3C, $post_id ),
		'author'             => [
			'@id' => home_url( '/#publisher' ),
		],
	];

	$requires_php = wp_showoff_get_meta( 'requires_php' );
	$requires_wp  = wp_showoff_get_meta( 'requires_wp' );
	$requirements = array_filter( [ $requires_wp, $requires_php ] );

	if ( ! empty( $requirements ) ) {
		$node['softwareRequirements'] = implode( ', ', $requirements );
	}

	$license = wp_showoff_get_meta( 'license' );

	if ( '' !== $license ) {
		$node['license'] = $license;
	}

	$download = wp_showoff_get_meta( 'cta_url' );

	if ( '' !== $download ) {
		$node['downloadUrl'] = $download;
	}

	return $node;
}

/**
 * Describe the breadcrumb trail from the site root to the current post or page.
 */
function wp_showoff_schema_breadcrumb() {

	$items = wp_showoff_get_breadcrumbs();

	if ( count( $items ) < 2 ) {
		return [];
	}

	$elements = [];
	$position = 0;

	foreach ( $items as $item ) {

		++$position;

		$elements[] = [
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => $item['label'],
			'item'     => $item['url'],
		];
	}

	$last = end( $items );

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => $last['url'] . '#breadcrumb',
		'itemListElement' => $elements,
	];
}
