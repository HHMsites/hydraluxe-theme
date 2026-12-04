<?php
/**
 * HydraLuxe theme setup.
 *
 * @package hydraluxe-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports. Core block patterns are removed so the inserter shows only HydraLuxe patterns.
 */
function hydraluxe_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'hydraluxe_setup' );

/**
 * Pattern category for the HydraLuxe sections.
 */
function hydraluxe_register_pattern_category() {
	register_block_pattern_category(
		'hydraluxe',
		array( 'label' => __( 'HydraLuxe', 'hydraluxe-theme' ) )
	);
}
add_action( 'init', 'hydraluxe_register_pattern_category' );

/**
 * One small stylesheet for the approved custom items (build-spec.md section 9).
 */
function hydraluxe_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'hydraluxe-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), $version );
}
add_action( 'wp_enqueue_scripts', 'hydraluxe_enqueue_assets' );

/**
 * C8: preload the two upright brand fonts so text shows in the brand fonts right away.
 */
function hydraluxe_preload_fonts() {
	$fonts = array( 'CormorantGaramond-Variable.woff2', 'DMSans-Variable.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'hydraluxe_preload_fonts', 1 );
