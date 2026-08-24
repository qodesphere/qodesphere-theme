(function () {
	if (window.__qsThemeInitialized) {
		return;
	}
	window.__qsThemeInitialized = true;

	function initializeLucideIcons() {
		if (window.lucide && typeof window.lucide.createIcons === "function") {
			window.lucide.createIcons();
		}
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initializeLucideIcons);
	} else {
		initializeLucideIcons();
	}

	const siteHeader = document.getElementById("site-header");
	const mobileOverlay = document.getElementById("mobile-menu-overlay");
	const mobilePanel = document.getElementById("mobile-menu-panel");
	const mobileToggle = document.getElementById("mobile-menu-toggle");
	const mobileClose = document.getElementById("mobile-menu-close");

	const dropdownNodes = Array.from(document.querySelectorAll("[data-dropdown]"))
		.map((node) => {
			return {
				node,
				trigger: node.querySelector("[data-dropdown-trigger]"),
				panel: node.querySelector("[data-dropdown-panel]"),
			};
		})
		.filter((entry) => entry.trigger && entry.panel);

	function closeDropdown(dropdown) {
		dropdown.trigger.setAttribute("aria-expanded", "false");
		dropdown.panel.classList.add("hidden");
	}

	function openDropdown(dropdown) {
		dropdown.trigger.setAttribute("aria-expanded", "true");
		dropdown.panel.classList.remove("hidden");
	}

	function closeAllDropdowns(exceptNode) {
		dropdownNodes.forEach((dropdown) => {
			if (exceptNode && dropdown.node === exceptNode) {
				return;
			}
			closeDropdown(dropdown);
		});
	}

	function syncHeaderState() {
		if (!siteHeader) {
			return;
		}

		if (window.scrollY > 8) {
			siteHeader.classList.remove("bg-transparent", "border-transparent");
			siteHeader.classList.add("bg-background", "border-border-light", "shadow-sm");
			return;
		}

		siteHeader.classList.remove("bg-background", "border-border-light", "shadow-sm");
		siteHeader.classList.add("bg-transparent", "border-transparent");
	}

	function lockBodyScroll() {
		const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
		document.body.classList.add("overflow-hidden");
		if (scrollbarWidth > 0) {
			document.body.style.paddingRight = `${scrollbarWidth}px`;
		}
	}

	function unlockBodyScroll() {
		document.body.classList.remove("overflow-hidden");
		document.body.style.paddingRight = "";
	}

	function toggleMobileMenu(open) {
		if (!mobileOverlay || !mobileToggle) {
			return;
		}

		const shouldOpen = typeof open === "boolean" ? open : mobileOverlay.classList.contains("hidden");
		if (shouldOpen) {
			mobileOverlay.classList.remove("hidden");
			mobileOverlay.setAttribute("aria-hidden", "false");
			mobileToggle.setAttribute("aria-expanded", "true");
			lockBodyScroll();
		} else {
			mobileOverlay.classList.add("hidden");
			mobileOverlay.setAttribute("aria-hidden", "true");
			mobileToggle.setAttribute("aria-expanded", "false");
			unlockBodyScroll();
			closeAllDropdowns();
		}
	}

	dropdownNodes.forEach((dropdown) => {
		dropdown.trigger.addEventListener("click", function () {
			const expanded = dropdown.trigger.getAttribute("aria-expanded") === "true";
			closeAllDropdowns(dropdown.node);
			if (expanded) {
				closeDropdown(dropdown);
				return;
			}
			openDropdown(dropdown);
		});

		dropdown.trigger.addEventListener("keydown", function (event) {
			if (event.key === "Enter" || event.key === " ") {
				event.preventDefault();
				dropdown.trigger.click();
			}
			if (event.key === "ArrowDown") {
				event.preventDefault();
				closeAllDropdowns(dropdown.node);
				openDropdown(dropdown);
				const firstLink = dropdown.panel.querySelector("a, button");
				if (firstLink) {
					firstLink.focus();
				}
			}
			if (event.key === "Escape") {
				closeDropdown(dropdown);
				dropdown.trigger.focus();
			}
		});

		dropdown.panel.addEventListener("keydown", function (event) {
			if (event.key === "Escape") {
				event.preventDefault();
				closeDropdown(dropdown);
				dropdown.trigger.focus();
			}
		});
	});

	document.addEventListener("click", function (event) {
		const clickedInsideDropdown = event.target.closest("[data-dropdown]");
		if (!clickedInsideDropdown) {
			closeAllDropdowns();
		}
	});

	document.addEventListener("keydown", function (event) {
		if (event.key === "Escape") {
			closeAllDropdowns();
			toggleMobileMenu(false);
		}
	});

	if (mobileToggle) {
		mobileToggle.addEventListener("click", function () {
			toggleMobileMenu();
		});
	}

	if (mobileClose) {
		mobileClose.addEventListener("click", function () {
			toggleMobileMenu(false);
			if (mobileToggle) {
				mobileToggle.focus();
			}
		});
	}

	if (mobileOverlay && mobilePanel) {
		mobileOverlay.addEventListener("click", function (event) {
			if (!mobilePanel.contains(event.target)) {
				toggleMobileMenu(false);
			}
		});
	}

	window.addEventListener("resize", function () {
		if (window.innerWidth >= 1024) {
			toggleMobileMenu(false);
		}
	});

	window.addEventListener("scroll", syncHeaderState, { passive: true });

	closeAllDropdowns();
	syncHeaderState();
})();
