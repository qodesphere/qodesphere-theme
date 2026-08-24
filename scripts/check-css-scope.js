#!/usr/bin/env node

const fs = require("fs");
const path = require("path");

const themeCssPath = path.join(__dirname, "..", "assets", "dist", "css", "theme.css");
const postgateCssPath = path.join(__dirname, "..", "assets", "dist", "css", "postgate.css");

const mustNotBeInTheme = ["#download", "postgate-indicator-spin"];
const mustNotBeInPostgate = [".archive-filter-list", ".qs-nav", ".qs-dropdown"];

function readCss(filePath) {
	if (!fs.existsSync(filePath)) {
		throw new Error("Missing file: " + filePath);
	}

	return fs.readFileSync(filePath, "utf8");
}

function extractSelectors(css) {
	const selectors = new Set();
	const re = /([^{}]+)\{[^{}]*\}/g;
	let match;

	while ((match = re.exec(css)) !== null) {
		selectors.add(match[1].trim());
	}

	return selectors;
}

function checkForbiddenMarkers(css, markers) {
	return markers.filter((marker) => css.includes(marker));
}

function formatBytes(bytes) {
	return (bytes / 1024).toFixed(1) + " KB";
}

try {
	const themeCss = readCss(themeCssPath);
	const postgateCss = readCss(postgateCssPath);

	const themeSelectors = extractSelectors(themeCss);
	const postgateSelectors = extractSelectors(postgateCss);
	const sharedSelectors = [...postgateSelectors].filter((selector) => themeSelectors.has(selector));

	const themeForbiddenHits = checkForbiddenMarkers(themeCss, mustNotBeInTheme);
	const postgateForbiddenHits = checkForbiddenMarkers(postgateCss, mustNotBeInPostgate);

	console.log("CSS scope report");
	console.log("- theme.css size:", formatBytes(Buffer.byteLength(themeCss)));
	console.log("- postgate.css size:", formatBytes(Buffer.byteLength(postgateCss)));
	console.log("- theme selectors:", themeSelectors.size);
	console.log("- postgate selectors:", postgateSelectors.size);
	console.log("- shared selectors:", sharedSelectors.length);

	let hasError = false;

	if (themeForbiddenHits.length > 0) {
		hasError = true;
		console.error("\nError: theme.css contains PostGate-only markers:", themeForbiddenHits.join(", "));
	}

	if (postgateForbiddenHits.length > 0) {
		hasError = true;
		console.error("\nError: postgate.css contains site-global markers:", postgateForbiddenHits.join(", "));
	}

	if (hasError) {
		process.exit(1);
	}

	console.log("\nScope check passed.");
} catch (error) {
	console.error("Scope check failed:", error.message);
	process.exit(1);
}
