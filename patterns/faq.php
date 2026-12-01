<?php
/**
 * Title: FAQ
 * Slug: nonprofit-seva/faq
 * Categories: nonprofit-seva-sections
 * Description: Common questions as a tidy accordion. Works with no JavaScript.
 *
 * @package Nonprofit_Seva
 */

?>
<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Questions people ask', 'nonprofit-seva' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:details {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|muted","width":"1px"}},"typography":{"fontWeight":"600"}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--muted);border-bottom-width:1px;font-weight:600;margin-top:var(--wp--preset--spacing--40)"><summary><?php echo esc_html__( 'How is my donation used?', 'nonprofit-seva' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'Every rupee goes to the program you pick. Our reports on the transparency page show the split.', 'nonprofit-seva' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->
	<!-- wp:details {"style":{"border":{"bottom":{"color":"var:preset|color|muted","width":"1px"}},"typography":{"fontWeight":"600"}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--muted);border-bottom-width:1px;font-weight:600"><summary><?php echo esc_html__( 'Do I get an 80G receipt?', 'nonprofit-seva' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'Yes. You get a receipt by email after we confirm your donation.', 'nonprofit-seva' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->
	<!-- wp:details {"style":{"border":{"bottom":{"color":"var:preset|color|muted","width":"1px"}},"typography":{"fontWeight":"600"}}} -->
	<details class="wp-block-details" style="border-bottom-color:var(--wp--preset--color--muted);border-bottom-width:1px;font-weight:600"><summary><?php echo esc_html__( 'Can I volunteer without donating?', 'nonprofit-seva' ); ?></summary><!-- wp:paragraph --><p><?php echo esc_html__( 'Of course. Time helps as much as money. Write to us from the volunteer page.', 'nonprofit-seva' ); ?></p><!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</section>
<!-- /wp:group -->
