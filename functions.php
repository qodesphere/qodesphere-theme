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
	$fonts_url      = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:wght@500;600;700&display=swap';
	$compiled_style = 'assets/dist/css/theme.css';

	wp_enqueue_style( 'qodesphere-fonts', esc_url_raw( $fonts_url ), array(), null );

	if ( file_exists( get_theme_file_path( $compiled_style ) ) ) {
		wp_enqueue_style(
			'qodesphere-theme',
			get_theme_file_uri( $compiled_style ),
			array( 'qodesphere-fonts' ),
			qodesphere_asset_version( $compiled_style )
		);
	} else {
		wp_enqueue_style(
			'qodesphere-theme',
			get_stylesheet_uri(),
			array( 'qodesphere-fonts' ),
			qodesphere_asset_version( 'style.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'qodesphere_enqueue_styles' );

/**
 * Enqueues interactive frontend scripts.
 */
function qodesphere_enqueue_scripts() {
	$script_path = 'assets/dist/js/navigation.js';

	if ( ! file_exists( get_theme_file_path( $script_path ) ) ) {
		return;
	}

	wp_enqueue_script(
		'qodesphere-navigation',
		get_theme_file_uri( $script_path ),
		array(),
		qodesphere_asset_version( $script_path ),
		true
	);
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
 * Adds resource hints for Google Fonts.
 *
 * @param array  $urls          URLs to print.
 * @param string $relation_type Resource relation type.
 */
function qodesphere_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && wp_style_is( 'qodesphere-fonts', 'queue' ) ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'qodesphere_resource_hints', 10, 2 );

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
	$sprite   = false !== $contents ? trim( $contents ) : '';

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
