<?php
/**
 * Title: Product PostGate Header
 * Slug: qodesphere/product-postgate-header
 * Description: PostGate landing header with navigation and download CTA.
 * Categories: qodesphere-products
 * Keywords: postgate, product, landing, header, navigation
 * Inserter: true
 */
?>
<!-- wp:html -->
<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
		<div class="mx-auto flex h-20 max-w-[1440px] items-center justify-between px-6 lg:px-10 xl:px-12">

			<!-- Brand -->
			<a href="/" class="flex shrink-0 items-center gap-2.5" aria-label="PostGate home">
				<!-- PostGate icon -->
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate-logo.png' ) ); ?>" alt="" class="h-10 w-auto" aria-hidden="true" />

				<!-- PostGate wordmark -->
				<span class="font-['Lora'] text-[24px] font-semibold leading-none tracking-[-0.025em] text-[#002e1e]">
					PostGate
				</span>
			</a>


			<!-- Desktop Navigation -->
			<nav class="hidden items-center gap-8 lg:flex" aria-label="Primary navigation">
				<a href="#features"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					Features
				</a>

				<a href="#how-it-works"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					How It Works
				</a>

				<a href="#use-cases"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					Use Cases
				</a>

				<a href="#pricing"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					Pricing
				</a>

				<a href="#faq"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					FAQ
				</a>

				<a href="https://qodesphere.tawk.help/category/postgate-documentation" target="_blank"
					class="font-['Inter'] text-sm font-medium text-slate-700 transition hover:text-[#70bf22]">
					Docs
				</a>
			</nav>


			<!-- Desktop Actions -->
			<div class="hidden items-center gap-3 lg:flex">
				<a href="https://wordpress.org/plugins/postgate/" target="_blank" rel="noopener noreferrer"
					class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#b1ea03] px-5 font-['Inter'] text-sm font-semibold text-[#002e1e] transition hover:bg-[#9fd800] focus:outline-none focus:ring-4 focus:ring-[#b1ea03]/30"
					data-analytics-event="postgate_cta_click" data-analytics-location="header"
					data-analytics-name="Get PostGate Free">
					Get PostGate Free
				</a>
			</div>


			<!-- Mobile Menu Button -->
			<button type="button" id="postgate-menu-toggle"
				class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#0b172a] transition hover:bg-slate-50 lg:hidden"
				aria-label="Open navigation" aria-controls="postgate-mobile-menu" aria-expanded="false">
				<i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
			</button>

		</div>


		<!-- Mobile Navigation -->
		<div id="postgate-mobile-menu" class="hidden border-t border-slate-200 bg-white lg:hidden">
			<div class="mx-auto max-w-[1440px] px-6 py-5">

				<nav class="flex flex-col gap-1" aria-label="Mobile navigation">
					<a href="#features"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						Features
					</a>

					<a href="#how-it-works"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						How It Works
					</a>

					<a href="#use-cases"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						Use Cases
					</a>

					<a href="#pricing"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						Pricing
					</a>

					<a href="#faq"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						FAQ
					</a>

					<a href="https://qodesphere.tawk.help/category/postgate-documentation"
						class="rounded-lg px-3 py-3 font-['Inter'] text-base font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#70bf22]">
						Docs
					</a>
				</nav>
				<!-- Mobile Actions -->
				<div class="mt-5 grid gap-3">
					<a href="https://wordpress.org/plugins/postgate/" target="_blank" rel="noopener noreferrer"
						class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[#b1ea03] px-5 font-['Inter'] text-sm font-semibold text-[#002e1e]"
						data-analytics-event="postgate_cta_click" data-analytics-location="mobile_menu"
						data-analytics-name="Get PostGate Free">
						Get PostGate Free
					</a>
				</div>
			</div>
		</div>
	</header>
<!-- /wp:html -->
