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
<header
      id="site-header"
      class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-[#002e1e]/80 backdrop-blur-xl !bg-[#002e1e]/80 hover:!bg-[#002e1e]/80"
    >
      <div
        class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8"
      >
        <a href="#" class="flex items-center gap-3 no-underline hover:no-underline">
          <img
            src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate-logo.png' ) ); ?>"
            alt="PostGate"
            class="h-11 w-11 rounded-xl"
          />
          <div>
            <span
              class="block font-['Lora'] text-xl font-bold leading-none text-white"
            >
              PostGate
            </span>
          </div>
        </a>

        <nav
          class="hidden items-center gap-8 text-sm font-medium text-white/75 lg:flex"
        >
          <a href="#features" class="transition hover:text-[#b1ea03] no-underline hover:no-underline"
            >Features</a
          >
          <a href="#use-cases" class="transition hover:text-[#b1ea03] no-underline hover:no-underline"
            >Use Cases</a
          >
          <a href="#how-it-works" class="transition hover:text-[#b1ea03] no-underline hover:no-underline"
            >How It Works</a
          >
          <a href="#faq" class="transition hover:text-[#b1ea03] no-underline hover:no-underline">FAQ</a>
        </nav>

        <div class="flex items-center gap-3">
          <a
            href="#download"
            class="inline-flex items-center justify-center rounded-full bg-[#b1ea03] px-5 py-2.5 text-sm font-bold text-[#002e1e] shadow-[0_0_32px_rgba(177,234,3,0.35)] transition hover:scale-105 hover:bg-[#c6ff22] no-underline hover:no-underline"
          >
            Download Now
          </a>
        </div>
      </div>
    </header>
<!-- /wp:html -->
