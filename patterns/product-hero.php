<?php
/**
 * Title: Product Hero with Kicker
 * Slug: qodesphere/product-hero
 * Description: Full-width hero section with kicker, headline, description, overview content, and CTA buttons.
 * Categories: qodesphere-products
 * Keywords: product, hero, plugin, cta, kicker
 * Inserter: true
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}},"color":{"background":"var:preset|color|background-soft"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background"
	style="background-color:var(--wp--preset--color--background-soft);padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- KICKER -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|16","margin":{"bottom":"var:preset|spacing|32"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"fontSize":"xs","className":"text-xs font-semibold uppercase tracking-[0.08em] text-primary"} -->
		<p class="text-xs font-semibold uppercase tracking-[0.08em] text-primary has-xs-font-size">CONTENT MONETIZATION
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- MAIN CONTENT - CENTERED -->
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|24"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"5xl"} -->
		<h1 class="wp-block-heading has-text-align-center has-5xl-font-size">Turn your content into revenue, directly
			from WordPress.</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","fontSize":"lg","textColor":"text-secondary"} -->
		<p class="has-text-align-center has-text-secondary-color has-text-color has-lg-font-size">Flexible paywalls,
			memberships, and subscriptions powered by Stripe. Lock posts, categories, or blocks with zero complexity.
			Start monetizing in minutes.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button">
				<a class="wp-block-button__link wp-element-button" href="#">Start Free Trial</a>
			</div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline">
				<a class="wp-block-button__link wp-element-button" href="#">Watch Demo (3 min)</a>
			</div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"align":"center","fontSize":"sm","textColor":"text-secondary"} -->
		<p class="has-text-align-center has-text-secondary-color has-text-color has-sm-font-size">Free to install.
			Stripe payment fees apply. No platform fees.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->