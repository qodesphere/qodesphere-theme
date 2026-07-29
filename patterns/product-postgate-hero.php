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

      <!-- Hero Section -->
      <section
        id="hero"
        class="relative isolate h-[100svh] overflow-hidden bg-[#002e1e] pt-20 text-white"
      >
        <div class="absolute inset-0 z-0">
          <img
            src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate-hero-bg.webp' ) ); ?>"
            alt=""
            class="h-full w-full object-cover object-[65%_center]"
          />
          <div
            class="absolute inset-0 bg-gradient-to-r from-[#002e1e] via-[#002e1e]/90 to-[#002e1e]/20"
          ></div>
          <div
            class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-[#002e1e] to-transparent"
          ></div>
        </div>

        <div
          class="relative z-10 mx-auto grid min-h-full max-w-7xl items-center px-6 py-14 lg:grid-cols-2 lg:px-8"
        >
          <div class="max-w-2xl">
            <div
              class="mb-5 inline-flex rounded-full border border-[#b1ea03]/30 bg-[#b1ea03]/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#b1ea03]"
            >
              The most flexible content monetization plugin for WordPress
            </div>

            <h1
              class="font-['Lora'] text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl"
            >
              Monetize any content on your WordPress website —
              <span class="text-[#b1ea03]"
                >from the entire site to a single block</span
              >
            </h1>

            <p
              class="mt-5 max-w-xl font-['Inter'] text-base leading-7 text-white/75 sm:text-lg"
            >
              Protect websites, categories, posts, or individual blocks. Sell
              with one-time payments or subscriptions using Stripe, without the
              complexity of membership plugins.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
              <a
                href="#download"
                class="inline-flex items-center justify-center rounded-full bg-[#b1ea03] px-7 py-3.5 text-sm font-bold text-[#002e1e] shadow-[0_0_40px_rgba(177,234,3,0.35)] transition hover:scale-105 hover:bg-[#c6ff22] no-underline hover:no-underline"
              >
                Download Now
              </a>

              <a
                href="#how-it-works"
                class="inline-flex items-center justify-center rounded-full border border-white/15 px-7 py-3.5 text-sm font-semibold text-white transition hover:border-[#b1ea03]/60 hover:text-[#b1ea03] no-underline hover:no-underline"
              >
                See how it works
              </a>
            </div>
          </div>
        </div>
      </section>
<!-- /wp:html -->
