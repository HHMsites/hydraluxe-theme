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

/**
 * Homepage events (0.6.5): how many upcoming events the homepage lists. The Events page always lists them all.
 */
const HYDRALUXE_HOME_EVENTS = 3;

/**
 * Homepage events (0.6.5): when The Events Calendar has upcoming events, they replace the "No events right now" line
 * (the Paragraph block with the hl-events-empty class). With no upcoming events, or with the plugin off, that line shows
 * exactly as typed in the editor. Only published events that aren't hidden from listings are used, soonest first.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Block data.
 * @return string
 */
function hydraluxe_home_events( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( ! preg_match( '/(^|\s)hl-events-empty(\s|$)/', $class_name ) || ! function_exists( 'tribe_get_events' ) ) {
		return $block_content;
	}

	// Page cache: this tag lets hydraluxe_purge_home_events() refresh the page as soon as an event changes.
	do_action( 'litespeed_tag_add', 'hydraluxe_events' );

	$events = tribe_get_events(
		array(
			'posts_per_page' => HYDRALUXE_HOME_EVENTS,
			'post_status'    => 'publish',
			'has_password'   => false,
			'ends_after'     => 'now',
			'hidden'         => false,
			'orderby'        => 'event_date',
			'order'          => 'ASC',
		)
	);
	if ( ! $events ) {
		return $block_content;
	}

	$rows     = '';
	$next_end = PHP_INT_MAX;
	foreach ( $events as $event ) {
		$rows    .= hydraluxe_home_event_row( $event );
		$next_end = min( $next_end, (int) tribe_get_end_date( $event, true, 'U' ) );
	}

	// Page cache: don't keep this page past the end of the first event to finish (5 minutes at least, a day at most).
	do_action( 'litespeed_control_set_ttl', max( 5 * MINUTE_IN_SECONDS, min( DAY_IN_SECONDS, $next_end - time() ) ), 'homepage events' );

	return '<div class="hl-event-list" role="list">' . $rows . '</div>';
}
add_filter( 'render_block_core/paragraph', 'hydraluxe_home_events', 30, 2 );

/**
 * One homepage event row: date box, day and time, title, short description and a Details link.
 *
 * @param WP_Post $event Event.
 * @return string
 */
function hydraluxe_home_event_row( $event ) {
	$url   = get_permalink( $event );
	$title = get_the_title( $event );

	if ( tribe_event_is_multiday( $event ) ) {
		$when = tribe_get_start_date( $event, false, 'M j' ) . ' – ' . tribe_get_end_date( $event, false, 'M j' );
	} else {
		$when = tribe_get_start_date( $event, false, 'l' );
		if ( tribe_event_is_all_day( $event ) ) {
			$when .= ' · ' . __( 'All day', 'hydraluxe-theme' );
		} else {
			$start = tribe_get_start_date( $event, false, 'g:i a' );
			$end   = tribe_get_end_date( $event, false, 'g:i a' );
			$when .= ' · ' . ( $start === $end ? $start : $start . ' – ' . $end );
		}
	}

	$text = has_excerpt( $event ) ? $event->post_excerpt : excerpt_remove_blocks( strip_shortcodes( $event->post_content ) );
	$text = wp_trim_words( $text, 24, '…' );

	return '<div class="hl-event-row" role="listitem">'
		. '<div class="hl-date">'
		. '<p class="hl-date-month">' . esc_html( tribe_get_start_date( $event, false, 'M' ) ) . '</p>'
		. '<p class="hl-date-day">' . esc_html( tribe_get_start_date( $event, false, 'j' ) ) . '</p>'
		. '</div>'
		. '<div class="hl-event-text">'
		. '<p class="hl-event-meta">' . esc_html( $when ) . '</p>'
		. '<h3 class="wp-block-heading">' . wp_kses_post( $title ) . '</h3>'
		. ( '' !== $text ? '<p>' . esc_html( $text ) . '</p>' : '' )
		. '</div>'
		. '<p class="hl-event-link"><a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: event title. */ __( 'Details: %s', 'hydraluxe-theme' ), wp_strip_all_tags( $title ) ) ) . '">' . esc_html__( 'Details →', 'hydraluxe-theme' ) . '</a></p>'
		. '</div>';
}

/**
 * Page cache: when an event is published, edited, unpublished or deleted, refresh the page that lists events.
 * Does nothing when LiteSpeed Cache is off.
 *
 * @param int $post_id Event ID.
 */
function hydraluxe_purge_home_events( $post_id ) {
	if ( 'tribe_events' === get_post_type( $post_id ) && ! wp_is_post_revision( $post_id ) ) {
		do_action( 'litespeed_purge', 'hydraluxe_events' );
	}
}
add_action( 'save_post_tribe_events', 'hydraluxe_purge_home_events', 99 );
add_action( 'tribe_events_update_meta', 'hydraluxe_purge_home_events', 99 );
add_action( 'before_delete_post', 'hydraluxe_purge_home_events' );

/**
 * Events pages (0.6.5): The Events Calendar's templates have no <main> element, so WordPress leaves out its
 * "Skip to content" link. This marks the calendar as the link's target and prints the same link WordPress uses.
 * If the plugin ever adds a <main>, WordPress adds its own link and this one stays off.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function hydraluxe_events_skip_target( $block_content ) {
	if ( false !== stripos( $block_content, '<main' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content;
	}
	$tags = new WP_HTML_Tag_Processor( $block_content );
	// The plugin's own wrapper; it stays in place when visitors switch between List, Month and Day.
	if ( ! $tags->next_tag( array( 'class_name' => 'tribe-block' ) ) ) {
		return $block_content;
	}
	$tags->set_attribute( 'id', 'hl-events-content' );
	$tags->set_attribute( 'tabindex', '-1' );
	add_action( 'wp_body_open', 'hydraluxe_events_skip_link', 5 );
	return $tags->get_updated_html();
}
add_filter( 'render_block_tec/archive-events', 'hydraluxe_events_skip_target' );
add_filter( 'render_block_tec/single-event', 'hydraluxe_events_skip_target' );

/**
 * Print the Events pages' "Skip to content" link (styled by WordPress, visible only on keyboard focus).
 */
function hydraluxe_events_skip_link() {
	echo '<a class="skip-link screen-reader-text" id="wp-skip-link" href="#hl-events-content">' . esc_html__( 'Skip to content', 'hydraluxe-theme' ) . '</a>';
}

/**
 * Events pages, page cache (0.6.5): the calendar's List / Month / Day buttons and search use a security code that
 * WordPress expires within a day. A page cached for longer keeps the old code and those buttons stop working for
 * visitors, so the Events pages are cached for 6 hours at most. Does nothing when LiteSpeed Cache is off.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function hydraluxe_events_cache_time( $block_content ) {
	do_action( 'litespeed_control_set_ttl', 6 * HOUR_IN_SECONDS, 'events calendar nonce' );
	return $block_content;
}
add_filter( 'render_block_tec/archive-events', 'hydraluxe_events_cache_time' );
