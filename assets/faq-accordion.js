(function () {
	const onReady = (fn) => {
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", fn);
		} else {
			fn();
		}
	};

	onReady(function () {
		// -----------------
		// Setup
		// -----------------
		//
		// Define the array item data pulled from PHP
		const data = window.FAQAccordionData || {
			items: [],
			selector: ".faq-accordion",
		};
		const root = document.querySelector(data.selector);
		// Ensure root exists, if not, end JS.
		if (!root) return;

		// Define the array from PHP
		const items = Array.from(root.querySelectorAll(".faq-accordion__item"));
		// Check to make sure JS / PHP array lengths match up
		if (data.items && data.items.length && data.items.length !== items.length) {
			console.warn("FAQ count mismatch", {
				php: data.items.length,
				dom: items.length,
			});
		}

		// Setup additional class behaviours

		const tokens = (data.atts.class || "").split(/\s+/).filter(Boolean);
		const firstOpen = tokens.includes("first-item-open");
		const closeOnOpen = tokens.includes("close-on-open");

		// -----------------------
		// Accordion functionality
		// -----------------------
		//
		// Query items to add aria-control for accessibility
		items.forEach((el, i) => {
			// Per-item elements
			const heading = el.querySelector(".faq-accordion__heading");
			const panel = el.querySelector(".faq-accordion__panel");
			const btn = heading
				? heading.querySelector(".faq-accordion__button")
				: null;
			if (!heading || !panel || !btn) return;

			// Give each .faq-accordion__item an id
			const itemID = `faq-accordion-item-${i + 1}`;
			el.id = itemID;

			// ARIA wiring
			// Define first the question and answer id according to their array position
			const qID = `question-id-${i + 1}`;
			const aID = `answer-id-${i + 1}`;

			// Set the button id number according to the question id number
			btn.id = qID;
			// Set the button aria control to match the answer id
			btn.setAttribute("aria-controls", aID);

			// Set the panel id according to the answer id number
			panel.id = aID;
			// Set the panel aria label to match the question id
			panel.setAttribute("aria-labelledby", qID);
			panel.setAttribute("role", "region");

			// First item open, others closed (if enabled via first-item-open class)
			const isOpen = firstOpen && i === 0;
			btn.setAttribute("aria-expanded", String(isOpen));
			panel.hidden = !isOpen;
			btn.classList.toggle("is-open", isOpen);
		});

		// Toggle behavior for accordion items
		root.addEventListener("click", function (e) {
			const button = e.target.closest(".faq-accordion__button");
			if (!button || !root.contains(button)) return;

			const panelEl = document.getElementById(
				button.getAttribute("aria-controls")
			);
			const expanded = button.getAttribute("aria-expanded") === "true";

			// If it contains the class 'close-on-open' hide the panel after clicking on another item
			if (closeOnOpen && !expanded) {
				items.forEach((el) => {
					const otherBtn = el.querySelector(".faq-accordion__button");
					const otherPanel = el.querySelector(".faq-accordion__panel");
					if (otherBtn && otherPanel && otherBtn !== button) {
						otherBtn.setAttribute("aria-expanded", "false");
						otherBtn.classList.remove("is-open");
						otherPanel.hidden = true;
					}
				});
			}
			button.setAttribute("aria-expanded", String(!expanded));
			button.classList.toggle("is-open", !expanded);
			if (panelEl) panelEl.hidden = expanded;
		});
	});
})();
