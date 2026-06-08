<?php
/**
 * Title: Home Latest Posts
 * Slug: qodesphere/home-latest-posts
 * Categories: qodesphere-home
 * Keywords: home, posts, blog
 * Inserter: true
 */
?>
<!-- wp:group {"metadata":{"patternName":"qodesphere/home-latest-posts","name":"Home Latest Posts","categories":["qodesphere-home"]},"align":"full","className":"qs-section bg-background","style":{"spacing":{"blockGap":"var:preset|spacing|0","margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull qs-section bg-background"
	style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)">
	<!-- wp:group {"align":"wide","className":"qs-container","style":{"spacing":{"blockGap":"var:preset|spacing|0","margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide qs-container"
		style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)">
		<!-- wp:group {"className":"max-w-2xl"} -->
		<div class="wp-block-group max-w-2xl"><!-- wp:paragraph {"className":"qs-kicker","textColor":"text-muted"} -->
			<p class="qs-kicker has-text-muted-color has-text-color">Insights</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"qs-h2","fontSize":"5xl"} -->
			<h2 class="wp-block-heading qs-h2 has-5-xl-font-size">Latest posts from the QodeSphere team.</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"qs-body mt-4"} -->
			<p class="qs-body mt-4">Guides, implementation notes, and performance playbooks for modern WordPress teams.
			</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:query {"queryId":50,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"layout":{"type":"default"}} -->
		<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"mt-10 qs-card","style":{"border":{"radius":"var:preset|border-radius|lg","width":"1px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group mt-10 qs-card"
				style="border-width:1px;border-radius:var(--wp--preset--border-radius--lg)">
				<!-- wp:post-terms {"term":"category","className":"qs-badge","textColor":"primary","fontSize":"xs"} /-->

				<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"mt-3 text-sm text-text-muted","textColor":"text-muted","fontSize":"sm"} /-->

				<!-- wp:post-title {"isLink":true,"className":"mt-3 text-xl font-semibold leading-snug text-navy"} /-->

				<!-- wp:post-excerpt {"moreText":"","excerptLength":18,"className":"qs-small mt-3","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|0"}}}} /-->

				<!-- wp:read-more {"content":"Read more","className":"mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary","fontSize":"sm"} /-->
			</div>
			<!-- /wp:group -->
			<!-- /wp:post-template -->

			<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p>No posts found.</p>
			<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->