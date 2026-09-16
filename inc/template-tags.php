<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wp_showoff_topbar_nav' ) ) :
	/**
	 * Print the navigation row in the topbar.
	 */
	function wp_showoff_topbar_nav() {

		$sections = is_single() ? wp_showoff_get_sections() : [];

		echo '<nav aria-label="' . esc_attr__( 'Primary', 'wp-showoff' ) . '">';

		if ( ! empty( $sections ) ) {

			foreach ( $sections as $section ) {
				printf(
					'<a href="#%1$s" data-scroll-to="%1$s">%2$s</a>',
					esc_attr( $section['id'] ),
					esc_html( $section['label'] )
				);
			}

			wp_enqueue_script(
				'wp-showoff-jump-nav',
				WP_SHOWOFF_URI . '/assets/js/jump-nav.js',
				[],
				wp_showoff_asset_version( '/assets/js/jump-nav.js' ),
				[
					'in_footer' => true,
					'strategy'  => 'defer',
				]
			);

			$contact_id = (int) wp_showoff_mod( 'wp_showoff_contact_page' );

			if ( $contact_id ) {
				printf(
					'<a href="%1$s">%2$s</a>',
					esc_url( (string) get_permalink( $contact_id ) ),
					esc_html( get_the_title( $contact_id ) )
				);
			}

			wp_showoff_search_toggle();

			echo '</nav>';
			return;
		}

		wp_nav_menu(
			[
				'theme_location' => 'primary',
				'container'      => '',
				'items_wrap'     => '%3$s',
				'depth'          => 1,
				'walker'         => new Wp_Showoff_Nav_Walker(),
				'fallback_cb'    => 'wp_showoff_nav_fallback',
			]
		);

		wp_showoff_search_toggle();

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'wp_showoff_back_link' ) ) :
	/**
	 * Print the contextual back link that opens the topbar.
	 */
	function wp_showoff_back_link() {

		$back = wp_showoff_get_back_link();

		if ( '' === $back['label'] ) {
			printf(
				'<span>%s</span>',
				esc_html( wp_showoff_mod( 'wp_showoff_navbar_title' ) )
			);
			return;
		}

		printf(
			'<a class="back" href="%1$s">%2$s</a>',
			esc_url( $back['url'] ),
			esc_html( $back['label'] )
		);
	}
endif;

if ( ! function_exists( 'wp_showoff_icon_paths' ) ) :
	/**
	 * Get the path data for every inline mark the theme uses.
	 */
	function wp_showoff_icon_paths() {

		static $marks = null;

		if ( null !== $marks ) {
			return $marks;
		}

		$marks = [
			'download' => '<path d="M8 2.25v7"/><path d="M5.25 6.75 8 9.5l2.75-2.75"/><path d="M2.75 12.75h10.5"/>',
			'folder'   => '<path d="M1.9 12.85v-9.7h4.3l1.5 2h6.4v7.7z"/>',
			'hashtag'  => '<path d="M6.4 2.4 4.9 13.6"/><path d="M11.4 2.4 9.9 13.6"/><path d="M2.6 5.9h11"/><path d="M2.4 10.1h11"/>',
			'house'    => '<path d="M2.4 7.4 8 2.4l5.6 5"/><path d="M3.9 8.2v5.4h8.2V8.2"/>',
			'archive'  => '<path d="M2.4 3.1h11.2v2.6H2.4z"/><path d="M3.4 5.7v7.2h9.2V5.7"/><path d="M6.4 8.4h3.2"/>',
			'file'     => '<path d="M4.1 1.9h4.9l3 3v9.2H4.1z"/><path d="M9 1.9v3.1h3"/><path d="M6 8.6h4"/><path d="M6 11h4"/>',
			'calendar' => '<path d="M2.6 3.9h10.8v9.5H2.6z"/><path d="M2.6 6.6h10.8"/><path d="M5.4 2.4v2.6"/><path d="M10.6 2.4v2.6"/>',
			'user'     => '<circle cx="8" cy="5.6" r="2.7"/><path d="M2.9 13.6c0-2.6 2.3-4.2 5.1-4.2s5.1 1.6 5.1 4.2"/>',
			'tags'     => '<path d="M2.4 2.4h5l6.2 6.2-5 5L2.4 7.4z"/><circle cx="5.1" cy="5.1" r=".85"/>',
			'branch'   => '<circle cx="4.6" cy="3.6" r="1.7"/><circle cx="4.6" cy="12.4" r="1.7"/><circle cx="11.4" cy="4.6" r="1.7"/><path d="M4.6 5.3v5.4"/><path d="M11.4 6.3c0 2.6-2.1 3.5-4.3 4"/>',
			'clock'    => '<circle cx="8" cy="8" r="5.6"/><path d="M8 4.8V8l2.3 1.6"/>',
			'edit'     => '<path d="M12.2 8.6v4.2H3.2V3.8h4.2"/><path d="m10.4 2.6 3 3-4.9 4.9H5.5V7.5z"/>',
			'envelope' => '<path d="M2.4 4.1h11.2v7.8H2.4z"/><path d="m2.4 4.6 5.6 4 5.6-4"/>',
		];

		$marks = (array) apply_filters( 'wp_showoff_icon_paths', $marks );

		return $marks;
	}
endif;

if ( ! function_exists( 'wp_showoff_get_icon' ) ) :
	/**
	 * Build one of the theme's inline marks.
	 */
	function wp_showoff_get_icon( $name ) {

		$name  = (string) $name;
		$marks = wp_showoff_icon_paths();

		if ( '' === $name || ! isset( $marks[ $name ] ) ) {
			return '';
		}

		return '<i class="mark" aria-hidden="true">'
			. '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">'
			. $marks[ $name ]
			. '</svg></i>';
	}
endif;

if ( ! function_exists( 'wp_showoff_icon' ) ) :
	/**
	 * Print one of the theme's inline marks.
	 */
	function wp_showoff_icon( $name ) {

		echo wp_showoff_get_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
endif;

if ( ! function_exists( 'wp_showoff_search_toggle' ) ) :
	/**
	 * Print the search control that opens the overlay.
	 */
	function wp_showoff_search_toggle() {

		printf(
			'<a class="search-toggle" href="%1$s" aria-haspopup="dialog" aria-label="%2$s">',
			esc_url( home_url( '/?s=' ) ),
			esc_attr__( 'Search', 'wp-showoff' )
		);

		echo '<svg viewBox="0 0 16 16" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false">';
		echo '<circle cx="7" cy="7" r="4.25"/>';
		echo '<path d="M10.4 10.4 14 14" stroke-linecap="round"/>';
		echo '</svg>';

		printf( '<span class="sr-label">%s</span>', esc_html__( 'Search', 'wp-showoff' ) );

		echo '</a>';
	}
endif;

if ( ! function_exists( 'wp_showoff_breadcrumbs' ) ) :
	/**
	 * Print the breadcrumb trail.
	 */
	function wp_showoff_breadcrumbs() {

		$trail = wp_showoff_get_breadcrumbs();

		if ( count( $trail ) < 2 ) {
			return;
		}

		$last = count( $trail ) - 1;

		printf( '<nav class="crumbs" aria-label="%s"><ol>', esc_attr__( 'Breadcrumb', 'wp-showoff' ) );

		foreach ( $trail as $index => $step ) {

			$mark = wp_showoff_get_icon( wp_showoff_breadcrumb_icon( $step['type'] ?? '' ) );

			echo '<li>';

			if ( $index === $last || '' === $step['url'] ) {
				printf(
					'<span aria-current="page">%1$s<b>%2$s</b></span>',
					$mark,
					esc_html( $step['label'] )
				);
			} else {
				printf(
					'<a href="%1$s">%2$s<b>%3$s</b></a>',
					esc_url( $step['url'] ),
					$mark,
					esc_html( $step['label'] )
				);
			}

			echo '</li>';
		}

		echo '</ol></nav>';
	}
endif;

if ( ! function_exists( 'wp_showoff_pagination' ) ) :
	/**
	 * Print the pagination.
	 */
	function wp_showoff_pagination( $args = [] ) {

		global $wp_query;

		$args = wp_parse_args(
			$args,
			[
				'aria_label' => __( 'Pagination', 'wp-showoff' ),
				'next_label' => __( 'Older releases →', 'wp-showoff' ),
				'else_url'   => '',
				'else_label' => '',
			]
		);

		$max = (int) $wp_query->max_num_pages;

		if ( $max < 1 ) {
			$max = 1;
		}

		$paged = (int) max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

		if ( $paged > $max ) {
			$paged = $max;
		}

		printf( '<nav class="pager" aria-label="%s">', esc_attr( $args['aria_label'] ) );

		printf(
			'<span>%s</span>',
			esc_html(
				sprintf(
					__( 'Page %1$d of %2$d', 'wp-showoff' ),
					$paged,
					$max
				)
			)
		);

		echo '<span class="spacer"></span>';

		if ( $max > 1 ) {

			$numbers = array_merge(
				range( 1, min( 3, $max ) ),
				[ $paged - 1, $paged, $paged + 1 ],
				[ $max ]
			);

			$numbers = array_filter(
				array_unique( $numbers ),
				static function ( $number ) use ( $max ) {
					return $number >= 1 && $number <= $max;
				}
			);

			sort( $numbers );

			echo '<span class="pages">';

			foreach ( $numbers as $number ) {

				if ( $number === $paged ) {
					printf(
						'<a href="%1$s" aria-current="page">%2$s</a>',
						esc_url( get_pagenum_link( $number ) ),
						esc_html( number_format_i18n( $number ) )
					);
					continue;
				}

				printf(
					'<a href="%1$s">%2$s</a>',
					esc_url( get_pagenum_link( $number ) ),
					esc_html( number_format_i18n( $number ) )
				);
			}

			echo '</span>';
		}

		if ( $paged < $max ) {
			printf(
				'<a href="%1$s">%2$s</a>',
				esc_url( get_pagenum_link( $paged + 1 ) ),
				esc_html( $args['next_label'] )
			);
		} elseif ( '' !== $args['else_label'] && '' !== $args['else_url'] ) {
			printf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $args['else_url'] ),
				esc_html( $args['else_label'] )
			);
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'wp_showoff_post_meta' ) ) :
	/**
	 * Print the icon meta row under a single post's title.
	 */
	function wp_showoff_post_meta() {

		$version = wp_showoff_get_meta( 'version' );
		$tags    = get_the_tags();

		echo '<ul class="post-meta">';

		printf(
			'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;<time datetime="%3$s">%4$s</time></li>',
			wp_showoff_get_icon( 'calendar' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Released', 'wp-showoff' ),
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);

		printf(
			'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;<a href="%3$s">%4$s</a></li>',
			wp_showoff_get_icon( 'user' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Author', 'wp-showoff' ),
			esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);

		$categories = get_the_category_list( ', ' );

		if ( $categories ) {
			printf(
				'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;%3$s</li>',
				wp_showoff_get_icon( 'folder' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html__( 'Filed under', 'wp-showoff' ),
				wp_kses_post( $categories )
			);
		}

		if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {

			printf(
				'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;<span class="terms">',
				wp_showoff_get_icon( 'tags' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html__( 'Tagged', 'wp-showoff' )
			);

			foreach ( $tags as $tag ) {
				printf(
					'<a href="%1$s">%2$s</a>',
					esc_url( (string) get_tag_link( $tag->term_id ) ),
					esc_html( $tag->name )
				);
			}

			echo '</span></li>';
		}

		if ( '' !== $version ) {
			printf(
				'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;<span class="ok">%3$s</span></li>',
				wp_showoff_get_icon( 'branch' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html__( 'Version', 'wp-showoff' ),
				esc_html( $version )
			);
		}

		$minutes = wp_showoff_get_reading_time();

		printf(
			'<li>%1$s%2$s</li>',
			wp_showoff_get_icon( 'clock' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html(
				sprintf(
					_n( '%d min read', '%d min read', $minutes, 'wp-showoff' ),
					$minutes
				)
			)
		);

		if ( wp_showoff_was_updated() ) {
			printf(
				'<li>%1$s<span class="sr-label">%2$s</span>&nbsp;<time datetime="%3$s">%4$s</time></li>',
				wp_showoff_get_icon( 'edit' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_html__( 'Last updated', 'wp-showoff' ),
				esc_attr( get_the_modified_date( DATE_W3C ) ),
				esc_html( get_the_modified_date() )
			);
		}

		echo '</ul>';
	}
endif;

if ( ! function_exists( 'wp_showoff_entry_stamp' ) ) :
	/**
	 * Print the version-and-date stamp that opens each archive entry.
	 */
	function wp_showoff_entry_stamp() {

		$version = wp_showoff_get_meta( 'version' );

		echo '<p class="entry-stamp">';

		if ( '' !== $version ) {
			printf(
				'<span><s>=</s> %s <s>=</s></span>',
				esc_html( $version )
			);
		}

		printf(
			'<time datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date( 'j M Y' ) )
		);

		echo '</p>';
	}
endif;

if ( ! function_exists( 'wp_showoff_path' ) ) :
	/**
	 * Print a post's install path, with its containing directory dimmed.
	 */
	function wp_showoff_path() {

		$parts = wp_showoff_split_path( wp_showoff_get_meta( 'path' ) );

		if ( '' === $parts['tail'] && '' === $parts['prefix'] ) {
			return;
		}

		echo '<p class="path">';

		if ( '' !== $parts['prefix'] ) {
			printf( '<i>%s</i>', esc_html( $parts['prefix'] ) );
		}

		echo esc_html( $parts['tail'] );
		echo '</p>';
	}
endif;

if ( ! function_exists( 'wp_showoff_beta_marker' ) ) :
	/**
	 * Print the beta marker that follows a title in listings.
	 */
	function wp_showoff_beta_marker() {

		if ( ! wp_showoff_is_beta() ) {
			return;
		}

		printf(
			' <span class="beta">%s</span>',
			esc_html__( '— beta', 'wp-showoff' )
		);
	}
endif;

if ( ! function_exists( 'wp_showoff_term_note' ) ) :
	/**
	 * Print the editorial note stored against the queried term.
	 */
	function wp_showoff_term_note() {

		$term_id = (int) get_queried_object_id();

		if ( ! $term_id ) {
			return;
		}

		$note = get_term_meta( $term_id, 'wp_showoff_term_note', true );

		if ( ! is_string( $note ) || '' === trim( $note ) ) {
			return;
		}

		printf( '<p class="term-note">%s</p>', wp_kses_post( $note ) );
	}
endif;

if ( ! function_exists( 'wp_showoff_masthead_eyebrow' ) ) :
	/**
	 * Print the readme-style eyebrow above a listing title.
	 */
	function wp_showoff_masthead_eyebrow( $label, $count = '' ) {

		echo '<p class="masthead-eyebrow"><span class="eq">==</span> ';
		echo esc_html( $label );
		echo ' <span class="eq">==</span>';

		if ( '' !== $count ) {
			printf( ' <span class="count">%s</span>', esc_html( $count ) );
		}

		echo '</p>';
	}
endif;

if ( ! function_exists( 'wp_showoff_band_head' ) ) :
	/**
	 * Print a readme-style section head for a front-page band.
	 */
	function wp_showoff_band_head( $label, $count = '' ) {

		echo '<h2 class="band-head"><span class="eq">==</span> ';
		echo esc_html( $label );
		echo ' <span class="eq">==</span>';

		if ( '' !== $count ) {
			printf( ' <span class="count">%s</span>', esc_html( $count ) );
		}

		echo '</h2>';
	}
endif;

if ( ! function_exists( 'wp_showoff_doc_head' ) ) :
	/**
	 * Print a readme-style section head inside prose.
	 */
	function wp_showoff_doc_head( $label ) {

		printf(
			'<h2><span class="eq">==</span> %s <span class="eq">==</span></h2>',
			esc_html( $label )
		);
	}
endif;
