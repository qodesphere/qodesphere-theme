<?php
/**
 * Title: Product PostGate Footer
 * Slug: qodesphere/product-postgate-footer
 * Description: PostGate landing footer.
 * Categories: qodesphere-products
 * Keywords: postgate, product, landing, footer
 * Inserter: true
 */
?>
<!-- wp:html -->
<footer class="relative overflow-hidden bg-[#001f15] py-16 text-white">
	<div class="mx-auto max-w-7xl px-6 lg:px-8">
		<div class="grid gap-12 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
			<div>
				<a href="#" class="flex items-center gap-3 no-underline hover:no-underline">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate-logo.png' ) ); ?>" alt="PostGate"
						class="h-11 w-11 rounded-xl" />
					<div>
						<span class="block font-['Lora'] text-xl font-bold leading-none text-white">
							PostGate
						</span>
						<span class="font-['Inter'] text-xs text-white/55">
							WordPress Content Monetization Plugin
						</span>
					</div>
				</a>

				<p class="mt-6 max-w-sm font-['Inter'] text-sm leading-7 text-white/60">
					The most flexible content monetization plugin for WordPress.
					Protect sites, categories, posts, pages, or blocks — and sell
					access with Stripe.
				</p>
			</div>

			<div>
				<h3 class="font-['Inter'] text-sm font-bold uppercase tracking-[0.18em] text-[#b1ea03]">
					Product
				</h3>
				<ul class="mt-5 space-y-3 font-['Inter'] text-sm text-white/60">
					<li>
						<a href="#features" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Features</a>
					</li>
					<li>
						<a href="#how-it-works" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">How It
							Works</a>
					</li>
					<li>
						<a href="#use-cases" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Use Cases</a>
					</li>
					<li>
						<a href="#faq" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">FAQ</a>
					</li>
				</ul>
			</div>

			<div>
				<h3 class="font-['Inter'] text-sm font-bold uppercase tracking-[0.18em] text-[#b1ea03]">
					Resources
				</h3>
				<ul class="mt-5 space-y-3 font-['Inter'] text-sm text-white/60">
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Documentation</a>
					</li>
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Support</a>
					</li>
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Changelog</a>
					</li>
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">WordPress.org</a>
					</li>
				</ul>
			</div>

			<div>
				<h3 class="font-['Inter'] text-sm font-bold uppercase tracking-[0.18em] text-[#b1ea03]">
					Legal
				</h3>
				<ul class="mt-5 space-y-3 font-['Inter'] text-sm text-white/60">
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Privacy Policy</a>
					</li>
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Terms</a>
					</li>
					<li>
						<a href="#" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">Contact</a>
					</li>
				</ul>
			</div>
		</div>

		<div class="mt-14 flex flex-col gap-6 border-t border-white/10 pt-8 sm:flex-row sm:items-center sm:justify-between">
			<p class="font-['Inter'] text-sm text-white/50">
				© 2026 PostGate. Built for WordPress creators.
			</p>

			<div class="flex items-center gap-4 text-white/55">
				<a href="/" aria-label="QodeSphere Home"
					class="transition hover:text-[#b1ea03] no-underline hover:no-underline">
					<i data-lucide="house" class="h-5 w-5"></i>
				</a>
			</div>
		</div>
	</div>
</footer>
<!-- /wp:html -->