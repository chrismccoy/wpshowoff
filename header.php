<?php
/**
 * Site header.
 */

defined( 'ABSPATH' ) || exit;

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'wp-showoff' ); ?></a>

<div class="gutter" aria-hidden="true">
	<b>*</b>
	<b>*</b>
	<b>*</b>
</div>

<div class="shell">
<div class="wrap">

	<header class="topbar">
		<?php
		wp_showoff_back_link();
		wp_showoff_topbar_nav();
		?>
	</header>

	<main id="primary">
