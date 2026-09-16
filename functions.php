<?php
/**
 * Theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'WP_SHOWOFF_DIR', get_template_directory() );
define( 'WP_SHOWOFF_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1216;
}

require WP_SHOWOFF_DIR . '/inc/template-functions.php';
require WP_SHOWOFF_DIR . '/inc/template-tags.php';
require WP_SHOWOFF_DIR . '/inc/setup.php';
require WP_SHOWOFF_DIR . '/inc/enqueue.php';
require WP_SHOWOFF_DIR . '/inc/palettes.php';
require WP_SHOWOFF_DIR . '/inc/navigation.php';
require WP_SHOWOFF_DIR . '/inc/customizer.php';
require WP_SHOWOFF_DIR . '/inc/meta-boxes.php';
require WP_SHOWOFF_DIR . '/inc/term-meta.php';
require WP_SHOWOFF_DIR . '/inc/head-cleanup.php';
require WP_SHOWOFF_DIR . '/inc/search.php';
require WP_SHOWOFF_DIR . '/inc/gallery.php';
require WP_SHOWOFF_DIR . '/inc/schema.php';
require WP_SHOWOFF_DIR . '/inc/rest-contact.php';

add_action( 'after_setup_theme', 'wp_showoff_setup' );
add_action( 'wp_enqueue_scripts', 'wp_showoff_enqueue_assets' );

add_action( 'wp_enqueue_scripts', 'wp_showoff_enqueue_palette', 20 );
// After core's wp_head:1 callback has run wp_enqueue_scripts, before the styles print.
add_action( 'wp_head', 'wp_showoff_preload_fonts', 2 );

add_action( 'init', 'wp_showoff_clean_head' );
add_action( 'wp_enqueue_scripts', 'wp_showoff_dequeue_block_styles', 100 );
add_filter( 'should_load_separate_core_block_assets', 'wp_showoff_single_block_stylesheet' );
add_filter( 'wp_resource_hints', 'wp_showoff_remove_emoji_prefetch', 20, 2 );
add_filter( 'tiny_mce_plugins', 'wp_showoff_remove_emoji_tinymce' );
add_filter( 'the_generator', 'wp_showoff_remove_generator' );
add_action( 'parse_request', 'wp_showoff_disable_feeds' );

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_action( 'admin_init', 'wp_showoff_remove_discussion_support' );

add_action( 'customize_register', 'wp_showoff_customize_register' );

add_action( 'add_meta_boxes', 'wp_showoff_register_meta_boxes' );
add_action( 'save_post', 'wp_showoff_save_meta_boxes', 10, 2 );
add_action( 'admin_enqueue_scripts', 'wp_showoff_admin_assets' );
add_action( 'init', 'wp_showoff_register_term_meta' );
add_action( 'category_add_form_fields', 'wp_showoff_term_note_add_field' );
add_action( 'post_tag_add_form_fields', 'wp_showoff_term_note_add_field' );
add_action( 'category_edit_form_fields', 'wp_showoff_term_note_edit_field' );
add_action( 'post_tag_edit_form_fields', 'wp_showoff_term_note_edit_field' );
add_action( 'created_term', 'wp_showoff_save_term_note', 10, 3 );
add_action( 'edited_term', 'wp_showoff_save_term_note', 10, 3 );

add_filter( 'post_gallery', 'wp_showoff_render_gallery', 10, 3 );
add_filter( 'get_the_archive_title', 'wp_showoff_bare_archive_title' );
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
add_filter( 'excerpt_more', 'wp_showoff_excerpt_more' );
add_filter( 'the_content', 'wp_showoff_decorate_headings', 12 );
add_filter( 'the_excerpt', 'wp_showoff_mark_search_terms' );
add_action( 'wp_head', 'wp_showoff_print_schema', 20 );

add_action( 'rest_api_init', 'wp_showoff_register_contact_route' );
add_action( 'template_redirect', 'wp_showoff_handle_contact_post' );
add_action( 'template_redirect', 'wp_showoff_contact_no_cache' );

// Both redirects run before WP executes the main query, not after it.
add_action( 'parse_request', 'wp_showoff_redirect_search_url' );

add_action( 'save_post', 'wp_showoff_maybe_flush_caches', 10, 2 );
add_action( 'deleted_post', 'wp_showoff_maybe_flush_caches', 10, 2 );
add_action( 'edited_term', 'wp_showoff_maybe_flush_term_caches', 10, 3 );
add_action( 'created_term', 'wp_showoff_maybe_flush_term_caches', 10, 3 );
add_action( 'delete_term', 'wp_showoff_maybe_flush_term_caches', 10, 3 );
add_action( 'switch_theme', 'wp_showoff_flush_caches' );
add_action( 'upgrader_process_complete', 'wp_showoff_flush_caches' );
add_action( 'customize_save_after', 'wp_showoff_flush_caches' );
