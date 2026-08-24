/** @type {import('tailwindcss').Config} */
const baseTheme = require("./tailwind.config.js");

module.exports = {
	...baseTheme,
	content: [
		"./patterns/page-product-postgate-landing.php",
		"./patterns/product-postgate-*.php",
		"./prototype/products/postgate-v2.html",
		"./assets/src/js/postgate.js",
	],
};
