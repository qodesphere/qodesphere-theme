<?php
/**
 * Title: Products Section with Grid
 * Slug: qodesphere/products-section
 * Description: Products section with heading, description, and grid of product cards.
 * Categories: qodesphere-products
 * Inserter: true
 * Block Types: core/group
 *
 * @package WordPress
 * @subpackage Qodesphere
 * @since Qodesphere 1.0
 */

?>
<!-- wp:group {"className":"qs-section bg-background","layout":{"type":"default"}} -->
<div class="wp-block-group qs-section bg-background">
	<!-- wp:group {"className":"qs-container","layout":{"type":"default"}} -->
	<div class="wp-block-group qs-container"><!-- wp:group {"className":"mb-12","layout":{"type":"default"}} -->
		<div class="wp-block-group mb-12"><!-- wp:paragraph {"className":"qs-kicker"} -->
			<p class="qs-kicker">Section Category</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"className":"qs-h2"} -->
			<h2 class="wp-block-heading qs-h2">Product Category Heading</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:columns {"className":"gap-6"} -->
		<div class="wp-block-columns gap-6"><!-- wp:column -->
			<div class="wp-block-column"><!-- wp:pattern {"slug":"qodesphere/product-card"} /--></div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:pattern {"slug":"qodesphere/product-card"} /--></div>
			<!-- /wp:column -->

			<!-- wp:column -->
			<div class="wp-block-column"><!-- wp:pattern {"slug":"qodesphere/product-card"} /--></div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->