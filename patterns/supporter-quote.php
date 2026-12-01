<?php
/**
 * Title: Supporter quote
 * Slug: nonprofit-seva/supporter-quote
 * Categories: nonprofit-seva-sections
 * Description: One large quote from a donor, volunteer or partner, with name and role.
 *
 * @package Nonprofit_Seva
 */

?>
<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"muted","layout":{"type":"constrained","contentSize":"720px"}} -->
<section class="wp-block-group has-muted-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:quote {"className":"is-style-plain","style":{"border":{"left":{"color":"var:preset|color|accent","width":"4px"}},"spacing":{"padding":{"left":"var:preset|spacing|50"}}}} -->
	<blockquote class="wp-block-quote is-style-plain" style="border-left-color:var(--wp--preset--color--accent);border-left-width:4px;padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"fontSize":"x-large"} -->
		<p class="has-x-large-font-size"><?php echo esc_html__( 'I gave what I could and saw the report a month later. Now I give every month.', 'nonprofit-seva' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"accent","fontSize":"small"} -->
		<p class="has-accent-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html__( 'A monthly donor, Hyderabad', 'nonprofit-seva' ); ?></p>
		<!-- /wp:paragraph -->
	</blockquote>
	<!-- /wp:quote -->
</section>
<!-- /wp:group -->
