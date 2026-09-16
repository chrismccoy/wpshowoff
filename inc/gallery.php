<?php
/**
 * Gallery rendering.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Most attachments rendered in one gallery.
 */
const WP_SHOWOFF_GALLERY_LIMIT = 200;

/**
 * Get the ceiling on attachments rendered in one gallery.
 */
function wp_showoff_gallery_limit() {

	$limit = (int) apply_filters( 'wp_showoff_gallery_limit', WP_SHOWOFF_GALLERY_LIMIT );

	return max( 1, $limit );
}

/**
 * Replace the gallery shortcode output with the theme's tile grid.
 */
function wp_showoff_render_gallery( $output, $attr, $instance ) {

	unset( $instance );

	if ( ! empty( $output ) ) {
		return $output;
	}

	$post_id = get_post() ? get_the_ID() : 0;

	$atts = shortcode_atts(
		[
			'order'   => 'ASC',
			'orderby' => 'menu_order ID',
			'id'      => $post_id,
			'size'    => 'wp-showoff-shot',
			'include' => '',
			'exclude' => '',
			'ids'     => '',
		],
		$attr,
		'gallery'
	);

	$attachments = wp_showoff_gallery_attachments( $atts );

	if ( empty( $attachments ) ) {
		return '';
	}

	$total  = count( $attachments );
	$markup = '<div class="gallery">';
	$index  = 0;

	foreach ( $attachments as $attachment ) {

		++$index;
		$markup .= wp_showoff_gallery_tile( $attachment, $index, $total, $atts['size'] );
	}

	$markup .= '</div>';

	if ( $total >= wp_showoff_gallery_limit() ) {
		$markup .= sprintf(
			'<p class="path">%s</p>',
			esc_html(
				sprintf(
					__( 'Showing the first %s attachments in this gallery.', 'wp-showoff' ),
					number_format_i18n( wp_showoff_gallery_limit() )
				)
			)
		);
	}

	wp_showoff_gallery_rendered( true );

	wp_enqueue_script(
		'wp-showoff-lightbox',
		WP_SHOWOFF_URI . '/assets/js/lightbox.js',
		[],
		wp_showoff_asset_version( '/assets/js/lightbox.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	return $markup;
}

/**
 * Track whether a gallery has rendered on this request.
 */
function wp_showoff_gallery_rendered( $rendered = false ) {

	static $seen = false;

	if ( $rendered ) {
		$seen = true;
	}

	return $seen;
}

/**
 * Resolve the attachments a gallery shortcode refers to.
 */
function wp_showoff_gallery_attachments( $atts ) {

	$shuffle = ( 'RAND' === strtoupper( (string) $atts['order'] ) )
		|| ( 'RAND' === strtoupper( (string) $atts['orderby'] ) );

	$order   = $shuffle ? 'ASC' : $atts['order'];
	$orderby = $shuffle ? 'menu_order ID' : $atts['orderby'];

	$query = [
		'post_status'            => 'inherit',
		'post_type'              => 'attachment',
		'order'                  => $order,
		'orderby'                => $orderby,
		'posts_per_page'         => wp_showoff_gallery_limit(),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	];

	$ids = '' !== $atts['ids'] ? $atts['ids'] : $atts['include'];

	if ( '' !== $ids ) {

		$id_list = wp_parse_id_list( $ids );

		if ( empty( $id_list ) ) {
			return [];
		}

		$query['post__in'] = $id_list;

		if ( 'menu_order ID' === $atts['orderby'] && ! $shuffle ) {
			$query['orderby'] = 'post__in';
		}

		return wp_showoff_gallery_order( get_posts( $query ), $shuffle );
	}

	$query['post_parent'] = (int) $atts['id'];

	if ( '' !== $atts['exclude'] ) {
		$query['post__not_in'] = wp_parse_id_list( $atts['exclude'] );
	}

	return wp_showoff_gallery_order( get_posts( $query ), $shuffle );
}

/**
 * Shuffle a gallery's attachments, if the shortcode asked for a random order.
 */
function wp_showoff_gallery_order( $attachments, $shuffle ) {

	if ( $shuffle && ! empty( $attachments ) ) {
		shuffle( $attachments );
	}

	return $attachments;
}

/**
 * Build one gallery tile.
 */
function wp_showoff_gallery_tile( $attachment, $index, $total, $size ) {

	$caption = wp_showoff_gallery_caption( $attachment );

	$tile = sprintf(
		'<button class="tile" type="button" data-index="%1$s">',
		esc_attr(
			sprintf(
				__( '%1$d of %2$d', 'wp-showoff' ),
				$index,
				$total
			)
		)
	);

	$tile .= sprintf(
		'<span class="num">%s</span>',
		esc_html( sprintf( '%02d', $index ) )
	);

	$tile .= '<figure>';
	$tile .= wp_showoff_gallery_media( $attachment, $index, $size );

	if ( '' !== $caption ) {
		$tile .= sprintf( '<figcaption>%s</figcaption>', esc_html( $caption ) );
	}

	$tile .= '</figure></button>';

	return $tile;
}

/**
 * Render the visual half of a tile.
 */
function wp_showoff_gallery_media( $attachment, $index, $size ) {

	if ( wp_attachment_is_image( $attachment->ID ) ) {

		$image = wp_get_attachment_image(
			$attachment->ID,
			$size,
			false,
			[
				'loading' => 'lazy',
				'decoding' => 'async',
			]
		);

		if ( '' !== $image ) {
			return $image;
		}
	}

	return wp_showoff_gallery_placeholder( $index );
}

/**
 * Draw the CSS placeholder frame.
 */
function wp_showoff_gallery_placeholder( $index ) {

	$side_count  = 2 + ( $index % 3 );
	$field_count = 1 + ( $index % 3 );

	$frame = '<div class="frame" aria-hidden="true"><div class="side">';
	$frame .= str_repeat( '<i></i>', $side_count );
	$frame .= '</div><div class="main"><span class="bar"></span>';
	$frame .= str_repeat( '<span class="field"></span>', $field_count );
	$frame .= '<span class="fill"></span>';

	if ( 0 === $index % 2 ) {
		$frame .= '<span class="go"></span>';
	}

	$frame .= '</div></div>';

	return $frame;
}

/**
 * Build a tile caption.
 */
function wp_showoff_gallery_caption( $attachment ) {

	$file     = get_attached_file( $attachment->ID );
	$filename = $file ? wp_basename( $file ) : '';
	$caption  = trim( (string) wp_get_attachment_caption( $attachment->ID ) );

	if ( '' !== $filename && '' !== $caption ) {
		return sprintf(
			__( '%1$s — %2$s', 'wp-showoff' ),
			$filename,
			$caption
		);
	}

	if ( '' !== $caption ) {
		return $caption;
	}

	return $filename;
}
