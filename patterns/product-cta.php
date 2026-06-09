<?php
/**
 * Title: Product CTA
 * Slug: qodesphere/product-cta
 * Description: Universal call-to-action section for product pages. Customizable for any product or service.
 * Categories: qodesphere-products
 * Keywords: product, cta, contact, call-to-action
 * Inserter: true
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|64","bottom":"var:preset|spacing|64"}},"color":{"background":"var:preset|color|navy"},"border":{"color":"var:preset|color|border-light","width":"1px","radius":"var:preset|border-radius|2xl"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background has-border-color has-navy-background-color"
	style="background-color:var(--wp--preset--color--navy);border-color:var(--wp--preset--color--border-light);border-width:1px;border-radius:var(--wp--preset--border-radius--2xl);padding-top:var(--wp--preset--spacing--64);padding-bottom:var(--wp--preset--spacing--64)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|24"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide" style="max-width:800px">
		<!-- wp:paragraph {"className":"text-xs font-semibold uppercase tracking-[0.08em] text-text-inverse/75"} -->
		<p class="text-xs font-semibold uppercase tracking-[0.08em] text-text-inverse/75">Ready to Get Started?</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2,"textColor":"text-inverse","className":"mt-3 md:text-5xl","style":{"typography":{"fontFamily":"Lora, Georgia, serif"}}} -->
		<h2 class="wp-block-heading mt-3 md:text-5xl has-text--inverse-color has-text-color"
			style="font-family:Lora, Georgia, serif;">Powerful forms deserve powerful builders.</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"text-inverse","className":"text-base leading-relaxed text-text-inverse/80"} -->
		<p class="has-text-inverse-color has-text-color text-base leading-relaxed text-text-inverse/80">Get 14 days
			free. No credit card. Full feature access.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"flex-start"},"className":"mt-7 flex-wrap gap-3"} -->
		<div class="wp-block-buttons mt-7 flex-wrap gap-3"><!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Start Free
					Trial</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"
					href="#">Schedule Demo</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->