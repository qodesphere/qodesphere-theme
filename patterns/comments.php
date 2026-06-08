<?php
/**
 * Title: Comments
 * Slug: qodesphere/comments
 * Description: Comments area with comments list, pagination, and comment form.
 * Categories: qodesphere-posts
 * Inserter: true
 * Block Types: core/comments
 *
 * @package WordPress
 * @subpackage Qodesphere
 * @since Qodesphere 1.0
 */

?>
<!-- wp:group {"metadata":{"patternName":"qodesphere/comments","name":"Comments","description":"Comments area with comments list, pagination, and comment form.","categories":["qodesphere-posts"]},"className":"mt-10 border-t border-border-light pt-8","layout":{"type":"default"}} -->
<div class="wp-block-group mt-10 border-t border-border-light pt-8">
	<!-- wp:group {"className":"max-w-4xl","layout":{"type":"default"}} -->
	<div class="wp-block-group max-w-4xl"><!-- wp:paragraph {"className":"qs-kicker"} -->
		<p class="qs-kicker">Comments</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"qs-h2"} -->
		<h2 class="wp-block-heading qs-h2">Join the discussion</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"qs-body mt-3"} -->
		<p class="qs-body mt-3">
			Share your experience, ask implementation questions, or add your own performance checklist for enterprise
			content teams. </p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:comments {"className":"mt-8 space-y-4 wp-block-comments-query-loop"} -->
	<div class="wp-block-comments mt-8 space-y-4 wp-block-comments-query-loop">
		<!-- wp:group {"className":"space-y-4","layout":{"type":"default"}} -->
		<div class="wp-block-group space-y-4">
			<!-- wp:comments-title {"showPostTitle":false,"level":3,"className":"text-2xl font-semibold text-navy"} /-->

			<!-- wp:comment-template -->
			<!-- wp:group {"className":"qs-card","layout":{"type":"default"}} -->
			<div class="wp-block-group qs-card">
				<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|16"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
				<div class="wp-block-group"><!-- wp:avatar {"size":45,"className":"rounded-full"} /-->

					<!-- wp:group {"layout":{"type":"constrained"}} -->
					<div class="wp-block-group">
						<!-- wp:group {"className":"text-sm text-text-muted","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
						<div class="wp-block-group text-sm text-text-muted">
							<!-- wp:comment-author-name {"className":"font-medium text-text-primary"} /-->

							<!-- wp:paragraph {"className":"text-sm text-text-muted"} -->
							<p class="text-sm text-text-muted">•</p>
							<!-- /wp:paragraph -->

							<!-- wp:comment-date {"className":"text-sm text-text-muted"} /-->
						</div>
						<!-- /wp:group -->

						<!-- wp:comment-content {"className":"mt-3 text-sm leading-relaxed text-text-secondary"} /-->

						<!-- wp:group {"className":"mt-4 text-sm font-medium","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
						<div class="wp-block-group mt-4 text-sm font-medium">
							<!-- wp:comment-reply-link {"className":"text-primary hover:text-primary-hover"} /-->

							<!-- wp:comment-edit-link {"className":"text-text-muted hover:text-text-primary"} /-->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<!-- /wp:comment-template -->

			<!-- wp:comments-pagination {"className":"mt-2 flex flex-wrap items-center gap-3","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<!-- wp:comments-pagination-previous {"label":"Previous","className":"qs-btn qs-btn-outline"} /-->

			<!-- wp:comments-pagination-next {"label":"Next","className":"qs-btn qs-btn-outline"} /-->
			<!-- /wp:comments-pagination -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"mt-8","layout":{"type":"default"}} -->
		<div class="wp-block-group mt-8"><!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group"><!-- wp:post-comments-form {"className":"qs-card"} /--></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:comments -->
</div>
<!-- /wp:group -->