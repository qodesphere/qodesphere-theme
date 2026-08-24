(function () {
	if (window.__qsPostgateInitialized) {
		return;
	}
	window.__qsPostgateInitialized = true;

	function initializeLucideIcons() {
		if (window.lucide && typeof window.lucide.createIcons === "function") {
			window.lucide.createIcons();
		}
	}

	function initializeVideoModal() {
		const modal = document.getElementById("postgate-video-modal");
		const frame = document.getElementById("postgate-video-frame");
		const openButtons = document.querySelectorAll("[data-video-open]");
		const closeButtons = document.querySelectorAll("[data-video-close]");
		const videoUrl = "https://www.youtube.com/embed/wWsmUSYLOZE?autoplay=1&rel=0";
		let lastFocusedElement = null;

		if (!modal || !frame) {
			return;
		}

		const openModal = function () {
			lastFocusedElement = document.activeElement;
			modal.classList.remove("hidden");
			modal.classList.add("flex");
			document.body.style.overflow = "hidden";
			frame.src = videoUrl;
		};

		const closeModal = function () {
			modal.classList.add("hidden");
			modal.classList.remove("flex");
			frame.src = "";
			document.body.style.overflow = "";
			if (lastFocusedElement && typeof lastFocusedElement.focus === "function") {
				lastFocusedElement.focus();
			}
		};

		openButtons.forEach((button) => button.addEventListener("click", openModal));
		closeButtons.forEach((button) => button.addEventListener("click", closeModal));

		document.addEventListener("keydown", function (event) {
			if (event.key === "Escape" && !modal.classList.contains("hidden")) {
				closeModal();
			}
		});
	}

	function initializeMobileMenu() {
		const toggle = document.getElementById("postgate-menu-toggle");
		const menu = document.getElementById("postgate-mobile-menu");

		if (!toggle || !menu) {
			return;
		}

		const refreshToggleIcon = function (iconName) {
			const icon = toggle.querySelector("[data-lucide]");
			if (!icon) {
				return;
			}

			icon.setAttribute("data-lucide", iconName);
			initializeLucideIcons();
		};

		toggle.addEventListener("click", function () {
			const isOpen = !menu.classList.contains("hidden");
			menu.classList.toggle("hidden");
			toggle.setAttribute("aria-expanded", String(!isOpen));
			refreshToggleIcon(isOpen ? "menu" : "x");
		});

		menu.querySelectorAll("a").forEach((link) => {
			link.addEventListener("click", function () {
				menu.classList.add("hidden");
				toggle.setAttribute("aria-expanded", "false");
				refreshToggleIcon("menu");
			});
		});
	}

	function initializePostgateLanding() {
		initializeLucideIcons();
		initializeVideoModal();
		initializeMobileMenu();
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initializePostgateLanding);
	} else {
		initializePostgateLanding();
	}
})();
