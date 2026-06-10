<?php
/**
 * Title: Contact Form Split
 * Slug: qodesphere/contact-form-split
 * Categories: qodesphere-help
 * Keywords: contact, form, details
 * Inserter: true
 */
?>
<!-- wp:group {"metadata":{"patternName":"qodesphere/contact-form-split","name":"Contact Form Split","categories":["qodesphere-help"]},"align":"full","className":"qs-section border-y border-border-light bg-background-soft","style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull qs-section border-y border-border-light bg-background-soft"
	style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)">
	<!-- wp:group {"align":"wide","className":"qs-container grid items-start gap-8 lg:grid-cols-12","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide qs-container grid items-start gap-8 lg:grid-cols-12">
		<!-- wp:group {"className":"lg:col-span-7","layout":{"type":"default"}} -->
		<div class="wp-block-group lg:col-span-7">
			<!-- wp:group {"className":"qs-card","style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group qs-card"><!-- wp:heading {"className":"qs-h2 text-3xl"} -->
				<h2 class="wp-block-heading qs-h2 text-3xl">Send us a message</h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"qs-small mt-3"} -->
				<p class="qs-small mt-3">Tell us what you are building and where you need support.</p>
				<!-- /wp:paragraph -->

				<!-- wp:html -->
				<form class="mt-6 qs-stack" style="--qs-stack-space: 0.875rem;">
					<div class="grid gap-3 md:grid-cols-2">
						<div>
							<label class="mb-2 block text-sm font-medium text-text-primary"
								for="contact-name">Name</label>
							<input id="contact-name" type="text" class="qs-input" placeholder="Your full name">
						</div>
						<div>
							<label class="mb-2 block text-sm font-medium text-text-primary"
								for="contact-email">Email</label>
							<input id="contact-email" type="email" class="qs-input" placeholder="you@company.com">
						</div>
					</div>
					<div>
						<label class="mb-2 block text-sm font-medium text-text-primary"
							for="contact-company">Company</label>
						<input id="contact-company" type="text" class="qs-input" placeholder="Company name">
					</div>
					<div>
						<label class="mb-2 block text-sm font-medium text-text-primary" for="contact-message">Project
							details</label>
						<textarea id="contact-message" class="qs-input" rows="6"
							placeholder="Goals, timeline, and current challenges"></textarea>
					</div>
					<div class="flex flex-wrap gap-3 pt-2">
						<button type="submit" class="qs-btn qs-btn-primary">Send Message</button>
						<button type="button" class="qs-btn qs-btn-outline">Book Discovery Call</button>
					</div>
				</form>
				<!-- /wp:html -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lg:col-span-5","style":{"spacing":{"margin":{"top":"var:preset|spacing|0","bottom":"var:preset|spacing|0"},"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group lg:col-span-5"
			style="margin-top:var(--wp--preset--spacing--0);margin-bottom:var(--wp--preset--spacing--0)">
			<!-- wp:group {"className":"qs-stack","layout":{"type":"default"}} -->
			<div class="wp-block-group qs-stack">
				<!-- wp:group {"className":"qs-card","style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group qs-card">
					<!-- wp:group {"className":"mb-3 flex items-center gap-3","style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group mb-3 flex items-center gap-3"><!-- wp:html -->
						<span
							class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary"><svg
								class="qs-icon h-5 w-5" aria-hidden="true">
								<use href="#qs-icon-clock"></use>
							</svg></span>
						<!-- /wp:html -->

						<!-- wp:heading {"className":"text-xl font-semibold text-navy"} -->
						<h2 class="wp-block-heading text-xl font-semibold text-navy">Office Hours</h2>
						<!-- /wp:heading -->
					</div>
					<!-- /wp:group -->

					<!-- wp:list {"className":"mt-4 space-y-2 text-sm text-text-secondary"} -->
					<ul class="wp-block-list mt-4 space-y-2 text-sm text-text-secondary"><!-- wp:list-item -->
						<li>Mon - Fri: 9:00 to 18:00 (UTC-3)</li>
						<!-- /wp:list-item -->

						<!-- wp:list-item -->
						<li>Response time: within 1 business day</li>
						<!-- /wp:list-item -->

						<!-- wp:list-item -->
						<li>Priority support for active clients</li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"qs-card","style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group qs-card">
					<!-- wp:group {"className":"mb-3 flex items-center gap-3","style":{"spacing":{"blockGap":"var:preset|spacing|0"}},"layout":{"type":"default"}} -->
					<div class="wp-block-group mb-3 flex items-center gap-3"><!-- wp:html -->
						<span
							class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-primary-light text-primary"><svg
								class="qs-icon h-5 w-5" aria-hidden="true">
								<use href="#qs-icon-map-pin"></use>
							</svg></span>
						<!-- /wp:html -->

						<!-- wp:heading {"className":"text-xl font-semibold text-navy"} -->
						<h2 class="wp-block-heading text-xl font-semibold text-navy">Headquarters</h2>
						<!-- /wp:heading -->
					</div>
					<!-- /wp:group -->

					<!-- wp:paragraph {"className":"qs-small mt-3"} -->
					<p class="qs-small mt-3">QodeSphere Operations Hub<br>200 Market Street, Suite 900<br>San Francisco,
						CA</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->