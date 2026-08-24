<?php
/**
 * Title: Product PostGate FAQ
 * Slug: qodesphere/product-postgate-faq
 * Description: PostGate landing FAQ section.
 * Categories: qodesphere-products
 * Keywords: postgate, product, landing, faq
 * Inserter: true
 */
?>
<!-- wp:html -->
<section id="faq" class="bg-white py-24 sm:py-28 lg:py-32" aria-labelledby="faq-heading">
			<div class="mx-auto max-w-[1180px] px-6 lg:px-10 xl:px-12">
				<!-- Intro -->
				<div class="mx-auto max-w-3xl text-center">
					<p class="font-['Inter'] text-xs font-semibold uppercase tracking-[0.16em] text-[#579b18]">
						Frequently Asked Questions
					</p>

					<h2 id="faq-heading"
						class="mt-4 font-['Lora'] text-4xl font-semibold leading-[1.1] tracking-[-0.035em] text-[#0b172a] sm:text-5xl lg:text-[56px]">
						Everything You Need to Know
						<span class="italic text-[#70bf22]"> Before You Start </span>
					</h2>

					<p class="mx-auto mt-6 max-w-2xl font-['Inter'] text-lg leading-8 text-slate-600">
						Quick answers about paywalls, Stripe, subscriptions, access control, and selling premium
						content with WordPress.
					</p>
				</div>

				<!-- FAQ list -->
				<div class="mx-auto mt-16 max-w-4xl space-y-4">
					<!-- FAQ 01 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60"
						open>
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								What is a WordPress paywall plugin?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								A WordPress paywall plugin restricts access to selected content until a visitor
								meets an access condition, such as purchasing the content, subscribing, or logging
								in. PostGate lets you apply those rules to anything from an entire site to an
								individual Gutenberg block.
							</p>
						</div>
					</details>

					<!-- FAQ 02 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Can I sell individual articles on WordPress with PostGate?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								Yes. You can assign a one-time Stripe product to a post and let visitors purchase
								access to that specific piece of content without requiring a recurring membership.
							</p>
						</div>
					</details>

					<!-- FAQ 03 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Does PostGate support recurring subscriptions?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								Yes. PostGate supports Stripe subscription products, so you can offer recurring
								plans alongside one-time purchases and keep access synchronized with subscription
								status.
							</p>
						</div>
					</details>

					<!-- FAQ 04 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Can I protect only part of a WordPress post?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								Yes. PostGate can protect individual Gutenberg blocks, which lets you keep part of
								an article public while placing premium sections behind a paywall or login
								requirement.
							</p>
						</div>
					</details>

					<!-- FAQ 05 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Does PostGate require WooCommerce?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								No. PostGate connects directly with Stripe, so you can sell access to premium
								content without installing WooCommerce or building a traditional shopping-cart
								workflow.
							</p>
						</div>
					</details>

					<!-- FAQ 06 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								How does PostGate work with Stripe?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								You connect your Stripe account to PostGate and sync the products and prices you
								want to use. Customers complete payment through Stripe, while PostGate handles the
								WordPress-side access flow.
							</p>
						</div>
					</details>

					<!-- FAQ 07 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Can visitors preview content before paying?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								Yes. You can expose a preview based on paragraphs or words before displaying the
								paywall, allowing visitors and search engines to access selected public content.
							</p>
						</div>
					</details>

					<!-- FAQ 08 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Can I test PostGate before accepting real payments?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								Yes. PostGate provides a sandbox mode so you can test products, checkout flows,
								subscriptions, access rules, and Stripe events before switching to live payments.
							</p>
						</div>
					</details>

					<!-- FAQ 09 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								How much does PostGate cost?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								PostGate is free to install and does not require a recurring plugin license. A 5%
								PostGate platform fee applies to successful transactions, while Stripe processing
								fees are charged separately.
							</p>
						</div>
					</details>

					<!-- FAQ 10 -->
					<details
						class="group rounded-2xl border border-slate-200 bg-white transition hover:border-[#b1ea03]/60">
						<summary class="flex cursor-pointer list-none items-center justify-between gap-6 p-6 sm:p-7">
							<span class="font-['Lora'] text-lg font-semibold text-[#0b172a] sm:text-xl">
								Is PostGate a full membership plugin?
							</span>

							<span
								class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 transition group-open:rotate-45 group-open:bg-[#b1ea03]/15">
								<i data-lucide="plus" class="h-4 w-4 text-[#0b172a]" aria-hidden="true"></i>
							</span>
						</summary>

						<div class="px-6 pb-6 sm:px-7 sm:pb-7">
							<p class="max-w-3xl font-['Inter'] text-sm leading-7 text-slate-600">
								PostGate is primarily a content monetization and paywall plugin. It supports
								recurring subscriptions and customer access, but it is designed for publishers and
								creators who want to sell content without building a larger membership system.
							</p>
						</div>
					</details>
				</div>

				<!-- Still have questions -->
				<div
					class="mx-auto mt-10 flex max-w-4xl flex-col items-center justify-between gap-5 rounded-2xl border border-[#b1ea03]/20 bg-[#b1ea03]/[0.06] p-6 text-center sm:flex-row sm:text-left">
					<div class="flex items-center gap-4">

						<div
							class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm sm:flex">
							<i data-lucide="messages-square" class="h-6 w-6 text-[#70bf22]" aria-hidden="true"></i>
						</div>

						<div>
							<p class="font-['Inter'] text-base font-semibold text-[#0b172a]">
								Still have a question?
							</p>

							<p class="mt-1 font-['Inter'] text-sm text-slate-500">
								Find setup guides, feature details, and troubleshooting help.
							</p>
						</div>

					</div>

					<a href="https://qodesphere.tawk.help/category/postgate-documentation" target="_blank"
						rel="noopener noreferrer"
						class="inline-flex items-center gap-2 font-['Inter'] text-sm font-semibold text-[#002e1e] transition hover:text-[#70bf22]">
						Read the Documentation

						<i data-lucide="arrow-up-right" class="h-4 w-4" aria-hidden="true"></i>
					</a>

				</div>
			</div>
		</section>
<!-- /wp:html -->
