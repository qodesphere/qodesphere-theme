<?php
/**
 * Title: Product Card
 * Slug: qodesphere/product-card
 * Description: Single product card with icon, title, description, and link.
 * Categories: qodesphere-products
 * Inserter: true
 * Block Types: core/group
 *
 * @package WordPress
 * @subpackage Qodesphere
 * @since Qodesphere 1.0
 */

?>
<!-- wp:group {"className":"qs-card flex flex-col","layout":{"type":"constrained"}} -->
<div class="wp-block-group qs-card flex flex-col">
	<!-- wp:group {"className":"mb-6 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-primary-light","layout":{"type":"default"}} -->
	<div class="wp-block-group mb-6 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-primary-light">
		<!-- wp:paragraph {"className":"text-lg font-bold text-primary"} -->
		<p class="text-lg font-bold text-primary">◆</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"level":3,"className":"text-xl font-semibold text-navy"} -->
	<h3 class="wp-block-heading text-xl font-semibold text-navy">Product Name</h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"qs-small mt-2"} -->
	<p class="qs-small mt-2">Brief product description explaining its purpose and key benefits for enterprise teams.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"className":"mt-4 text-sm font-semibold text-primary"} -->
	<p class="mt-4 text-sm font-semibold text-primary"><a href="#">Learn more</a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->