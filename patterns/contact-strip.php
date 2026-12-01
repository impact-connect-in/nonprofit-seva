<?php
/**
 * Title: Contact strip
 * Slug: nonprofit-seva/contact-strip
 * Categories: nonprofit-seva-sections
 * Description: Address, phone and email in three clear columns.
 *
 * @package Nonprofit_Seva
 */

?>
<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Talk to us', 'nonprofit-seva' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><strong><?php echo esc_html__( 'Visit', 'nonprofit-seva' ); ?></strong><br><?php echo esc_html__( '12, Gandhi Nagar, Hyderabad 500080', 'nonprofit-seva' ); ?></p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><strong><?php echo esc_html__( 'Call', 'nonprofit-seva' ); ?></strong><br><a href="tel:+914000000000"><?php echo esc_html__( '+91 40000 00000', 'nonprofit-seva' ); ?></a></p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><strong><?php echo esc_html__( 'Write', 'nonprofit-seva' ); ?></strong><br><a href="mailto:hello@example.org"><?php echo esc_html__( 'hello@example.org', 'nonprofit-seva' ); ?></a></p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
