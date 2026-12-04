<?php
/**
 * Title: Hero (homepage)
 * Slug: hydraluxe/hero
 * Categories: hydraluxe
 * Description: SEO heading, "You deserve to feel this good." line, subhead, lead, two buttons, note and the front desk photo in the oval.
 *
 * @package hydraluxe-theme
 */

$hl_meet_greet = 'https://my.practicebetter.io/#/6ac7ce55785cc4fc9e1b961a/forms?f=6aff8803393962cfba117e87';
$hl_iv_booking = 'https://booking.hydreight.com/widget-business/bd38d';
?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","className":"hl-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"gradient":"hero-fade","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hl-hero has-hero-fade-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"verticalAlignment":"center","className":"hl-hero-cols","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center hl-hero-cols">
<!-- wp:column {"verticalAlignment":"center","width":"58%","className":"hl-hero-copy"} -->
<div class="wp-block-column is-vertically-aligned-center hl-hero-copy" style="flex-basis:58%">
<!-- wp:heading {"level":1,"className":"is-style-text-eyebrow hl-hero-h1"} -->
<h1 class="wp-block-heading is-style-text-eyebrow hl-hero-h1">Functional Medicine &amp; IV Therapy in Bryan, Ohio</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hl-hero-display","style":{"typography":{"lineHeight":"1","letterSpacing":"-0.03em"}},"textColor":"charcoal","fontSize":"display","fontFamily":"display"} -->
<p class="hl-hero-display has-charcoal-color has-text-color has-display-font-family has-display-font-size" style="letter-spacing:-0.03em;line-height:1">You deserve to feel <em>this good.</em></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hl-hero-sub","textColor":"charcoal","fontSize":"medium"} -->
<p class="hl-hero-sub has-charcoal-color has-text-color has-medium-font-size">Led by two nurses with nearly 40 years of combined nursing experience.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hl-hero-lead","fontSize":"medium"} -->
<p class="hl-hero-lead has-medium-font-size">When traditional care leaves you exhausted and unsure you’ll ever feel like yourself again, we look deeper. HydraLuxe Wellness pairs root-cause functional medicine with IV therapy to help you get your vitality back.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hl-hero-ctas","style":{"spacing":{"blockGap":{"left":"14px","top":"14px"},"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-buttons hl-hero-ctas" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_meet_greet ); ?>">Book a free Meet &amp; Greet</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_iv_booking ); ?>">Explore &amp; Book IV Therapy</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"hl-hero-note","textColor":"muted","fontSize":"small"} -->
<p class="hl-hero-note has-muted-color has-text-color has-small-font-size">The Meet &amp; Greet is a free 15-minute call with Stephanie Sines, CNP, CFNMP.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"42%","className":"hl-hero-art"} -->
<div class="wp-block-column is-vertically-aligned-center hl-hero-art" style="flex-basis:42%">
<!-- wp:image {"width":"420px","aspectRatio":"420/538","scale":"cover","align":"center","className":"is-style-image-oval hl-hero-photo"} -->
<figure class="wp-block-image aligncenter is-resized is-style-image-oval hl-hero-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hydraluxe-front-desk-bryan-ohio.webp' ) ); ?>" alt="HydraLuxe Wellness front desk and logo sign in Bryan, Ohio" style="aspect-ratio:420/538;object-fit:cover;width:420px"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
