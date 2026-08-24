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
<footer class="border-t border-slate-200 bg-slate-100/70" aria-labelledby="footer-heading">
	<h2 id="footer-heading" class="sr-only">Footer</h2>
	<div class="mx-auto max-w-[1440px] px-6 lg:px-10 xl:px-12">
		<div class="grid gap-12 py-16 sm:py-20 lg:grid-cols-[1.35fr_0.65fr_0.65fr_0.65fr]">
			<div class="max-w-sm">
				<a href="/" class="inline-flex items-center gap-2.5" aria-label="PostGate home">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/postgate-logo.png' ) ); ?>" alt="" class="h-10 w-auto" aria-hidden="true" />
					<span class="font-['Lora'] text-[24px] font-semibold leading-none tracking-[-0.025em] text-[#002e1e]">PostGate</span>
				</a>
				<p class="mt-5 font-['Inter'] text-sm leading-7 text-slate-600">A flexible WordPress paywall and content monetization plugin for creators, publishers, and businesses selling premium content with Stripe.</p>
			</div>
			<div>
				<h3 class="font-['Lora'] text-base font-semibold text-[#0b172a]">Product</h3>
				<nav class="mt-5 flex flex-col gap-3"><a href="#postgate-features" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Features</a><a href="#postgate-how-it-works" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">How It Works</a><a href="#postgate-use-cases" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Use Cases</a><a href="#postgate-pricing" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Pricing</a></nav>
			</div>
			<div>
				<h3 class="font-['Lora'] text-base font-semibold text-[#0b172a]">Resources</h3>
				<nav class="mt-5 flex flex-col gap-3"><a href="https://qodesphere.tawk.help/category/postgate-documentation" target="_blank" rel="noopener noreferrer" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Documentation</a><a href="https://wordpress.org/plugins/postgate/" target="_blank" rel="noopener noreferrer" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">WordPress.org</a><a href="/blog/" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Blog</a><a href="#postgate-faq" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">FAQ</a></nav>
			</div>
			<div>
				<h3 class="font-['Lora'] text-base font-semibold text-[#0b172a]">Company</h3>
				<nav class="mt-5 flex flex-col gap-3"><a href="/about/" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">About QodeSphere</a><a href="/contact/" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Contact</a><a href="/privacy-policy/" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Privacy Policy</a><a href="/terms/" class="font-['Inter'] text-sm text-slate-600 transition hover:text-[#579b18]">Terms</a></nav>
			</div>
		</div>
		<div class="flex flex-col gap-4 border-t border-slate-200 py-6 sm:flex-row sm:items-center sm:justify-between"><p class="font-['Inter'] text-xs leading-5 text-slate-500">© 2026 QodeSphere LLC. All rights reserved.</p><div class="flex flex-wrap items-center gap-x-5 gap-y-2"><span class="inline-flex items-center gap-2 font-['Inter'] text-xs text-slate-500"><i data-lucide="shield-check" class="h-3.5 w-3.5 text-[#70bf22]" aria-hidden="true"></i>Built for WordPress</span><span class="inline-flex items-center gap-2 font-['Inter'] text-xs text-slate-500"><i data-lucide="credit-card" class="h-3.5 w-3.5 text-[#70bf22]" aria-hidden="true"></i>Powered by Stripe</span></div></div>
	</div>
</footer>
<script>
document.addEventListener("DOMContentLoaded", () => {
	const modal = document.getElementById("postgate-video-modal");
	const frame = document.getElementById("postgate-video-frame");
	const openButtons = document.querySelectorAll("[data-video-open]");
	const closeButtons = document.querySelectorAll("[data-video-close]");
	const videoUrl = "https://www.youtube.com/embed/wWsmUSYLOZE?autoplay=1&rel=0";
	let lastFocusedElement = null;
	if (modal && frame) {
		const openModal = () => {
			lastFocusedElement = document.activeElement;
			modal.classList.remove("hidden");
			modal.classList.add("flex");
			document.body.style.overflow = "hidden";
			frame.src = videoUrl;
		};
		const closeModal = () => {
			modal.classList.add("hidden");
			modal.classList.remove("flex");
			frame.src = "";
			document.body.style.overflow = "";
			if (lastFocusedElement) {
				lastFocusedElement.focus();
			}
		};
		openButtons.forEach((button) => button.addEventListener("click", openModal));
		closeButtons.forEach((button) => button.addEventListener("click", closeModal));
		document.addEventListener("keydown", (event) => {
			if (event.key === "Escape" && !modal.classList.contains("hidden")) {
				closeModal();
			}
		});
	}
	const toggle = document.getElementById("postgate-menu-toggle");
	const menu = document.getElementById("postgate-mobile-menu");
	if (toggle && menu) {
		toggle.addEventListener("click", () => {
			const isOpen = !menu.classList.contains("hidden");
			menu.classList.toggle("hidden");
			toggle.setAttribute("aria-expanded", String(!isOpen));
			const icon = toggle.querySelector("[data-lucide]");
			if (icon) {
				icon.setAttribute("data-lucide", isOpen ? "menu" : "x");
				if (window.lucide) {
					window.lucide.createIcons();
				}
			}
		});
		menu.querySelectorAll("a").forEach((link) => {
			link.addEventListener("click", () => {
				menu.classList.add("hidden");
				toggle.setAttribute("aria-expanded", "false");
				const icon = toggle.querySelector("[data-lucide]");
				if (icon) {
					icon.setAttribute("data-lucide", "menu");
					if (window.lucide) {
						window.lucide.createIcons();
					}
				}
			});
		});
	}
});
</script>
<!-- /wp:html -->