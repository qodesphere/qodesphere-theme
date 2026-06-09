<?php
/**
 * Title: Products Hero
 * Slug: qodesphere/products-hero
 * Description: Hero section for products page with title and description.
 * Categories: qodesphere-products
 * Inserter: true
 * Block Types: core/group
 *
 * @package WordPress
 * @subpackage Qodesphere
 * @since Qodesphere 1.0
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"qs-section border-b border-border-light bg-background-soft py-32 md:py-40 lg:py-48","style":{"spacing":{"blockGap":"var:preset|spacing|0","margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"default"}} -->
<section
	class="wp-block-group alignfull qs-section border-b border-border-light bg-background-soft py-32 md:py-40 lg:py-48"
	style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)">
	<!-- wp:group {"className":"qs-container","layout":{"type":"default"}} -->
	<div class="wp-block-group qs-container"><!-- wp:group {"className":"max-w-3xl","layout":{"type":"constrained"}} -->
		<div class="wp-block-group max-w-3xl"><!-- wp:paragraph {"className":"qs-kicker"} -->
			<p class="qs-kicker">Products</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"qs-h1"} -->
			<h1 class="wp-block-heading qs-h1">Themes and plugins for enterprise WordPress.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"qs-body mt-5"} -->
			<p class="qs-body mt-5">Block-first, performance-optimized solutions built for scalability, maintainability,
				and long-term growth.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->