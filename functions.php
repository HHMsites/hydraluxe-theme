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

	// C4 (E2) calm fade-in: one small deferred script, no jQuery.
	wp_enqueue_script(
		'hydraluxe-fade-in',
		get_theme_file_uri( 'assets/js/fade-in.js' ),
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// Homepage IV slider (0.6.0): registered here, loaded only on pages that have an hl-iv-slider group.
	wp_register_script(
		'hydraluxe-iv-slider',
		get_theme_file_uri( 'assets/js/iv-slider.js' ),
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// M1 responsive IV menu: registered here, loaded only on pages that have an hl-ivc Details block.
	wp_register_script(
		'hydraluxe-iv-menu',
		get_theme_file_uri( 'assets/js/iv-menu.js' ),
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hydraluxe_enqueue_assets' );

/**
 * Load the IV menu script only where the menu is (Details blocks with the hl-ivc class).
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function hydraluxe_iv_menu_script( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( preg_match( '/(^|\s)hl-ivc(\s|$)/', $class_name ) ) {
		wp_enqueue_script( 'hydraluxe-iv-menu' );
	}
	return $block_content;
}
add_filter( 'render_block_core/details', 'hydraluxe_iv_menu_script', 10, 2 );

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

/**
 * Speed habits for images placed from the theme's patterns:
 * the hero photo loads first (high priority, never lazy); every other image lazy-loads.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function hydraluxe_image_loading( $block_content, $block ) {
	if ( false === strpos( $block_content, '<img' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	$is_hero    = false !== strpos( $class_name, 'hl-hero-photo' ) || false !== strpos( $class_name, 'hl-priority' );
	$tags       = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'img' ) ) {
		if ( $is_hero ) {
			$tags->set_attribute( 'fetchpriority', 'high' );
			$tags->set_attribute( 'loading', 'eager' );
			$tags->set_attribute( 'decoding', 'async' );
		} elseif ( null === $tags->get_attribute( 'loading' ) ) {
			$tags->set_attribute( 'loading', 'lazy' );
			$tags->set_attribute( 'decoding', 'async' );
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'hydraluxe_image_loading', 10, 2 );

/**
 * Load the IV slider script only where the slider is (a Group block with the hl-iv-slider class).
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function hydraluxe_iv_slider_script( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( preg_match( '/(^|\s)hl-iv-slider(\s|$)/', $class_name ) ) {
		wp_enqueue_script( 'hydraluxe-iv-slider' );
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'hydraluxe_iv_slider_script', 10, 2 );

/**
 * No single word alone on the last line (0.6.1): joins the last two words of paragraphs, headings,
 * list items and Details summaries with a non-breaking space when the page is shown.
 * A slash in the last word (for example "PANS/PANDAS") gets a word joiner so the word can't split there either.
 * Stored content and the editor are unchanged. Only a space in the text is replaced, never one inside a tag.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function hydraluxe_no_lone_last_word( $block_content, $block = array() ) {
	if ( '' === trim( $block_content ) ) {
		return $block_content;
	}
	// Headings of three words or fewer are left alone: text-wrap: balance already keeps them even, and gluing
	// two long words together made a phone split "answered." in the middle of the word (0.6.3).
	if ( isset( $block['blockName'] ) && 'core/heading' === $block['blockName'] ) {
		$words = preg_split( '/[\s\x{00A0}]+/u', trim( html_entity_decode( wp_strip_all_tags( $block_content ), ENT_QUOTES, 'UTF-8' ) ), -1, PREG_SPLIT_NO_EMPTY );
		if ( count( $words ) <= 3 ) {
			return $block_content;
		}
	}
	// Details blocks already contain their own (processed) paragraphs, so only their summary is handled here.
	$closing = ( isset( $block['blockName'] ) && 'core/details' === $block['blockName'] ) ? 'summary' : '(?:p|h[1-6]|li)';
	$inline  = '(?:a|em|strong|span|b|i|mark|code)';
	$pattern = '#(?<=[^\s>]) ((?:<' . $inline . '\b[^>]*>)*)([^\s<>]{1,40})((?:</' . $inline . '>)*[^\s<>]{0,3}\s*</' . $closing . '>)#i';
	$updated = preg_replace_callback(
		$pattern,
		static function ( $m ) {
			return '&nbsp;' . $m[1] . str_replace( '/', '/&#8288;', $m[2] ) . $m[3];
		},
		$block_content
	);
	return is_string( $updated ) ? $updated : $block_content;
}
add_filter( 'render_block_core/paragraph', 'hydraluxe_no_lone_last_word', 20, 2 );
add_filter( 'render_block_core/heading', 'hydraluxe_no_lone_last_word', 20, 2 );
add_filter( 'render_block_core/list-item', 'hydraluxe_no_lone_last_word', 20, 2 );
add_filter( 'render_block_core/details', 'hydraluxe_no_lone_last_word', 20, 2 );
