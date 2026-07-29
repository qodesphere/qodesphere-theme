<?php
/**
 * QodeSphere theme bootstrap.
 *
 * @package QodeSphere
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns a file version based on modification time.
 *
 * @param string $relative_path Relative path from theme root.
 */
function qodesphere_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}

	return wp_get_theme()->get( 'Version' );
}

/**
 * Sets up theme defaults and editor support.
 */
function qodesphere_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-line-height' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'custom-units' );
	add_theme_support( 'appearance-tools' );

	add_editor_style( 'assets/dist/css/theme.css' );
}
add_action( 'after_setup_theme', 'qodesphere_setup' );

/**
 * Enqueues shared styles for frontend and editor.
 */
function qodesphere_enqueue_styles() {
	if ( is_page( 'postgate' ) ) {
		return;
	}

	$compiled_style = 'assets/dist/css/theme.css';

	if ( file_exists( get_theme_file_path( $compiled_style ) ) ) {
		wp_enqueue_style(
			'qodesphere-theme',
			get_theme_file_uri( $compiled_style ),
			array(),
			qodesphere_asset_version( $compiled_style )
		);
	} else {
		wp_enqueue_style(
			'qodesphere-theme',
			get_stylesheet_uri(),
			array(),
			qodesphere_asset_version( 'style.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'qodesphere_enqueue_styles' );

/**
 * Enqueues interactive frontend scripts.
 */
function qodesphere_enqueue_scripts() {
	$lucide_path = 'assets/dist/js/lucide.min.js';
	$lucide_deps = array();

	if ( file_exists( get_theme_file_path( $lucide_path ) ) ) {
		wp_enqueue_script(
			'qodesphere-lucide',
			get_theme_file_uri( $lucide_path ),
			array(),
			qodesphere_asset_version( $lucide_path ),
			true
		);

		wp_add_inline_script(
			'qodesphere-lucide',
			'if (window.lucide) { if (document.readyState === "loading") { document.addEventListener("DOMContentLoaded", function () { window.lucide.createIcons(); }); } else { window.lucide.createIcons(); } }',
			'after'
		);

		$lucide_deps[] = 'qodesphere-lucide';
	}

	$script_path = 'assets/dist/js/navigation.js';

	if ( file_exists( get_theme_file_path( $script_path ) ) ) {
		wp_enqueue_script(
			'qodesphere-navigation',
			get_theme_file_uri( $script_path ),
			array(),
			qodesphere_asset_version( $script_path ),
			true
		);
	}

	if ( is_page( 'postgate' ) ) {
		$postgate_style = 'assets/dist/css/postgate.css';

		if ( file_exists( get_theme_file_path( $postgate_style ) ) ) {
			wp_enqueue_style(
				'qodesphere-postgate',
				get_theme_file_uri( $postgate_style ),
				array(),
				qodesphere_asset_version( $postgate_style )
			);
		}

		$postgate_script = 'assets/dist/js/postgate.js';

		if ( file_exists( get_theme_file_path( $postgate_script ) ) ) {
			wp_enqueue_script(
				'qodesphere-postgate',
				get_theme_file_uri( $postgate_script ),
				$lucide_deps,
				qodesphere_asset_version( $postgate_script ),
				true
			);

			wp_add_inline_script(
				'qodesphere-postgate',
				'window.REQUIRED_CODE_ERROR_MESSAGE = "Please choose a country code";
				window.LOCALE = "en";
				window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";
				window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";
				window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";
				window.INVALID_NUMBER = "The information provided is invalid. Please review the field format and try again.";
				window.INVALID_DATE = "Please enter a valid date";
				window.REQUIRED_MULTISELECT_MESSAGE = "Please select at least 1 option";
				window.translation = {
					common: {
						selectedList: "{quantity} list selected",
						selectedLists: "{quantity} lists selected",
						selectedOption: "{quantity} selected",
						selectedOptions: "{quantity} selected"
					}
				};
				window.AUTOHIDE = Boolean(1);
				window.handleCaptchaResponse = function () {
					var captcha = document.getElementById("sib-captcha");

					if (captcha) {
						captcha.dispatchEvent(new Event("captchaChange"));
					}

					window.grecaptcha = window.turnstile;
				};',
				'before'
			);

			wp_enqueue_script(
				'qodesphere-brevo-form',
				'https://sibforms.com/forms/end-form/build/main.js',
				array( 'qodesphere-postgate' ),
				null,
				true
			);
			wp_script_add_data( 'qodesphere-brevo-form', 'defer', true );

			$postgate_host      = wp_parse_url( home_url(), PHP_URL_HOST );
			$is_postgate_local  = in_array( $postgate_host, array( 'localhost', '127.0.0.1' ), true );
			$is_postgate_local |= is_string( $postgate_host ) && '.local' === substr( $postgate_host, -6 );

			if ( ! $is_postgate_local ) {
				wp_enqueue_script(
					'qodesphere-turnstile',
					'https://challenges.cloudflare.com/turnstile/v0/api.js',
					array(),
					null,
					true
				);
				wp_script_add_data( 'qodesphere-turnstile', 'async', true );
				wp_script_add_data( 'qodesphere-turnstile', 'defer', true );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'qodesphere_enqueue_scripts' );

/**
 * Enqueues styles in block editor contexts (post editor + Site Editor iframe).
 */
function qodesphere_enqueue_editor_styles() {
	if ( ! is_admin() ) {
		return;
	}

	qodesphere_enqueue_styles();
}
add_action( 'enqueue_block_assets', 'qodesphere_enqueue_editor_styles' );

/**
 * Returns the Lucide SVG sprite markup.
 */
function qodesphere_get_lucide_sprite() {
	static $sprite = null;

	if ( null !== $sprite ) {
		return $sprite;
	}

	$sprite_path = get_theme_file_path( 'assets/dist/icons/lucide-sprite.svg' );

	if ( ! file_exists( $sprite_path ) ) {
		$sprite = '';
		return $sprite;
	}

	$contents = file_get_contents( $sprite_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$sprite = false !== $contents ? trim( $contents ) : '';

	return $sprite;
}

/**
 * Prints the Lucide sprite once in document body.
 */
function qodesphere_print_lucide_sprite() {
	$sprite = qodesphere_get_lucide_sprite();

	if ( '' === $sprite ) {
		return;
	}

	echo '<div class="qs-lucide-sprite" aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden;">';
	echo $sprite; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
}
add_action( 'wp_body_open', 'qodesphere_print_lucide_sprite' );

/**
 * Prints the Lucide sprite in the block editor footer.
 */
function qodesphere_print_lucide_sprite_in_editor() {
	$screen = get_current_screen();

	if ( ! $screen || ! method_exists( $screen, 'is_block_editor' ) || ! $screen->is_block_editor() ) {
		return;
	}

	qodesphere_print_lucide_sprite();
}
add_action( 'admin_footer', 'qodesphere_print_lucide_sprite_in_editor' );

/**
 * Registers theme pattern categories for inserter organization.
 */
function qodesphere_register_pattern_categories() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	$categories = array(
		'qodesphere-home' => __( 'QodeSphere Home', 'qodesphere' ),
		'qodesphere-products' => __( 'QodeSphere Products', 'qodesphere' ),
		'qodesphere-services' => __( 'QodeSphere Services', 'qodesphere' ),
		'qodesphere-about' => __( 'QodeSphere About', 'qodesphere' ),
		'qodesphere-help' => __( 'QodeSphere Help', 'qodesphere' ),
		'qodesphere-pages' => __( 'QodeSphere Pages', 'qodesphere' ),
		'qodesphere-posts' => __( 'QodeSphere Posts', 'qodesphere' ),
	);

	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category(
			$slug,
			array(
				'label' => $label,
			)
		);
	}
}
add_action( 'init', 'qodesphere_register_pattern_categories', 9 );

/**
 * Invalidates WordPress theme pattern cache when pattern files change.
 */
function qodesphere_maybe_invalidate_pattern_cache() {
	$patterns_dir = trailingslashit( get_theme_file_path( 'patterns' ) );

	if ( ! is_dir( $patterns_dir ) ) {
		return;
	}

	$pattern_files = glob( $patterns_dir . '*.php' );

	if ( false === $pattern_files ) {
		return;
	}

	sort( $pattern_files );

	$fingerprint_parts = array();
	foreach ( $pattern_files as $file ) {
		$relative_file = str_replace( $patterns_dir, '', $file );
		$fingerprint_parts[] = $relative_file . ':' . (string) filemtime( $file );
	}

	$fingerprint = md5( implode( '|', $fingerprint_parts ) );
	$option_key = 'qodesphere_pattern_fingerprint';
	$stored = get_option( $option_key );

	if ( $stored === $fingerprint ) {
		return;
	}

	wp_get_theme()->delete_pattern_cache();
	update_option( $option_key, $fingerprint, false );
}
add_action( 'init', 'qodesphere_maybe_invalidate_pattern_cache', 8 );
