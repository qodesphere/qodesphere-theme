<?php
/**
 * Title: Product PostGate Hero
 * Slug: qodesphere/product-postgate-hero
 * Description: PostGate landing hero section with background image and primary CTAs.
 * Categories: qodesphere-products
 * Keywords: postgate, product, landing, hero, cta
 * Inserter: true
 */
?>
<!-- wp:html -->
<section class="relative overflow-hidden bg-white pt-10 sm:pt-12 lg:pt-14"
			aria-labelledby="postgate-hero-heading">
			<!-- Soft brand glow -->
			<div class="pointer-events-none absolute left-1/2 top-[430px] -z-0 h-[700px] w-[1080px] -translate-x-1/2 rounded-[50%] bg-[#b1ea03]/[0.13] blur-[105px]"
				aria-hidden="true"></div>

			<div class="relative z-10 mx-auto max-w-[1440px] px-6 lg:px-10 xl:px-12">
				<!-- HERO CONTENT -->
				<div class="mx-auto max-w-[1060px] text-center">
					<!-- Eyebrow -->
					<div class="inline-flex items-center rounded-full bg-[#b1ea03]/10 px-4 py-2">
						<span class="font-['Inter'] text-xs font-semibold uppercase tracking-[0.18em] text-[#70bf22]">
							WordPress Paywall & Content Monetization Plugin
						</span>
					</div>

					<!-- Heading -->
					<h1 id="postgate-hero-heading"
						class="mx-auto mt-5 max-w-[950px] font-['Lora'] text-[42px] font-semibold leading-[1.03] tracking-[-0.045em] text-[#0b172a] sm:text-[52px] lg:text-[64px] xl:text-[68px]">
						Turn Your WordPress Content Into
						<span class="italic text-[#70bf22]"> Revenue </span>
					</h1>

					<!-- Supporting copy -->
					<p
						class="mx-auto mt-5 max-w-[790px] font-['Inter'] text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
						Create flexible paywalls for articles, pages, categories, or even individual Gutenberg
						blocks. Sell access with one-time payments or Stripe subscriptions — without WooCommerce or
						a complex membership system.
					</p>

					<!-- CTAs -->
					<div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
						<a href="https://wordpress.org/plugins/postgate/" target="_blank" rel="noopener noreferrer"
							class="inline-flex min-h-13 items-center justify-center gap-2 rounded-xl bg-[#b1ea03] px-7 py-3.5 font-['Inter'] text-sm font-semibold text-[#002e1e] transition hover:bg-[#9fd800] focus:outline-none focus:ring-4 focus:ring-[#b1ea03]/30"
							data-analytics-event="postgate_cta_click" data-analytics-location="hero"
							data-analytics-name="Get PostGate Free">
							Get PostGate Free

							<i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
						</a>

						<button type="button" data-video-open
							class="inline-flex min-h-13 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-7 py-3.5 font-['Inter'] text-sm font-semibold text-[#0b172a] shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200"
							data-analytics-event="postgate_cta_click" data-analytics-location="hero"
							data-analytics-name="See How It Works">
							<span class="flex h-6 w-6 items-center justify-center rounded-full border border-slate-900">
								<i data-lucide="play" class="ml-0.5 h-3 w-3 fill-current" aria-hidden="true"></i>
							</span>

							See How It Works
						</button>
					</div>

					<!-- Microcopy -->
					<div class="mt-4 flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
						<span class="inline-flex items-center gap-1.5 font-['Inter'] text-xs text-slate-500">
							<i data-lucide="circle-check" class="h-3.5 w-3.5 text-[#70bf22]" aria-hidden="true"></i>

							Free to install
						</span>

						<span class="inline-flex items-center gap-1.5 font-['Inter'] text-xs text-slate-500">
							<i data-lucide="circle-check" class="h-3.5 w-3.5 text-[#70bf22]" aria-hidden="true"></i>

							No recurring license
						</span>

						<span class="inline-flex items-center gap-1.5 font-['Inter'] text-xs text-slate-500">
							<i data-lucide="circle-check" class="h-3.5 w-3.5 text-[#70bf22]" aria-hidden="true"></i>

							Powered by Stripe
						</span>
					</div>
				</div>

				<!-- PRODUCT VISUAL -->
				<div class="relative mx-auto mt-10 max-w-[1180px] sm:mt-12 lg:mt-14">
					<!-- Dashboard -->
					<div class="relative">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate_hero_mockup.webp' ) ); ?>"
							alt="PostGate WordPress paywall settings for monetizing premium content with Stripe"
							class="block h-auto w-full transition duration-300 group-hover:scale-[1.003]"
							loading="eager" fetchpriority="high" />
					</div>
				</div>
			</div>
		</section>

		<!-- VIDEO MODAL -->
		<div id="postgate-video-modal"
			class="fixed inset-0 z-[9999] hidden items-center justify-center bg-[#001d14]/80 p-4 backdrop-blur-sm"
			role="dialog" aria-modal="true" aria-labelledby="postgate-video-title">
			<div class="absolute inset-0" data-video-close></div>

			<div class="relative z-10 w-full max-w-5xl overflow-hidden rounded-2xl bg-black shadow-2xl">
				<h2 id="postgate-video-title" class="sr-only">PostGate Overview Video</h2>

				<button type="button" data-video-close
					class="absolute right-4 top-4 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-black/70 text-white transition hover:bg-black"
					aria-label="Close video">
					<i data-lucide="x" class="h-5 w-5"></i>
				</button>

				<div class="aspect-video">
					<iframe id="postgate-video-frame" class="h-full w-full" src="" title="PostGate overview video"
						allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share;"
						allowfullscreen></iframe>
				</div>
			</div>
		</div>
<!-- /wp:html -->
