<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$wp_showoff_reply = (string) wp_showoff_mod( 'wp_showoff_contact_reply_time' );
	$wp_showoff_mail  = sanitize_email( (string) wp_showoff_mod( 'wp_showoff_contact_email' ) );

	wp_showoff_breadcrumbs();

	?>
	<section class="masthead">

		<h1 class="title-xl"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<p class="lede"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $wp_showoff_reply || is_email( $wp_showoff_mail ) ) : ?>
			<ul class="post-meta">

				<?php if ( '' !== $wp_showoff_reply ) : ?>
					<li>
						<?php wp_showoff_icon( 'clock' ); ?>
						<?php
						printf(
							esc_html__( 'Replies inside %s', 'wp-showoff' ),
							esc_html( $wp_showoff_reply )
						);
						?>
					</li>
				<?php endif; ?>

				<?php if ( is_email( $wp_showoff_mail ) ) : ?>
					<li>
						<?php wp_showoff_icon( 'envelope' ); ?>
						<a href="<?php echo esc_url( 'mailto:' . $wp_showoff_mail ); ?>">
							<?php echo esc_html( $wp_showoff_mail ); ?>
						</a>
					</li>
				<?php endif; ?>

			</ul>
		<?php endif; ?>
	</section>

	<div class="cols">

		<div class="doc">
			<section id="write">
				<?php wp_showoff_doc_head( __( 'Write to me', 'wp-showoff' ) ); ?>
				<?php get_template_part( 'template-parts/contact-form' ); ?>
			</section>

			<?php if ( '' !== trim( strip_shortcodes( get_the_content() ) ) ) : ?>
				<section>
					<?php the_content(); ?>
				</section>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/rail-card', null, [ 'source' => 'customizer' ] ); ?>

	</div>
	<?php

endwhile;

get_footer();
