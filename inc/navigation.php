<?php
/**
 * Navigation walker and menu fallback.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emits menu items as bare anchors.
 */
class Wp_Showoff_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Open a sub-menu level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		unset( $output, $depth, $args );
	}

	/**
	 * Close a sub-menu level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		unset( $output, $depth, $args );
	}

	/**
	 * Write one menu item as a single anchor.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {

		unset( $depth, $current_object_id );

		$item    = $data_object;
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;

		$is_current = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true );

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, 0 );

		$attributes = '';

		if ( ! empty( $item->url ) ) {
			$attributes .= ' href="' . esc_url( $item->url ) . '"';
		}

		if ( ! empty( $item->attr_title ) ) {
			$attributes .= ' title="' . esc_attr( $item->attr_title ) . '"';
		}

		if ( ! empty( $item->target ) ) {
			$attributes .= ' target="' . esc_attr( $item->target ) . '"';
		}

		if ( ! empty( $item->xfn ) ) {
			$attributes .= ' rel="' . esc_attr( $item->xfn ) . '"';
		}

		if ( $is_current ) {
			$attributes .= ' aria-current="page"';
		}

		$output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * Close one menu item.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		unset( $output, $data_object, $depth, $args );
	}
}

/**
 * Print a usable topbar before any menu has been assigned.
 */
function wp_showoff_nav_fallback( $args = [] ) {

	unset( $args );

	$pages = get_pages(
		[
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => 6,
		]
	);

	if ( empty( $pages ) ) {
		return;
	}

	foreach ( $pages as $page ) {

		$current = is_page( $page->ID ) ? ' aria-current="page"' : '';

		printf(
			'<a href="%1$s"%2$s>%3$s</a>',
			esc_url( get_permalink( $page->ID ) ),
			$current,
			esc_html( get_the_title( $page->ID ) )
		);
	}
}
