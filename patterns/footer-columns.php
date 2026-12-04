<?php
/**
 * Title: Footer
 * Slug: hydraluxe/footer-columns
 * Categories: hydraluxe
 * Inserter: no
 * Description: Coming soon footer: Visit us, logo with client links, Stay in touch, and the bottom row.
 *
 * @package hydraluxe-theme
 */

$hl_maps = 'https://www.google.com/maps/search/?api=1&query=525+Winzeler+Dr+Suite+5+Bryan+OH+43506';
?>
<!-- wp:group {"metadata":{"name":"Footer"},"align":"full","className":"is-style-section-charcoal hl-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"40px"},"margin":{"top":"0"}}},"fontSize":"small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-charcoal hl-footer has-small-font-size" style="margin-top:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:40px">
<!-- wp:columns {"className":"hl-footer-cols hl-stagger","style":{"spacing":{"blockGap":{"left":"56px","top":"44px"}}}} -->
<div class="wp-block-columns hl-footer-cols hl-stagger">
<!-- wp:column {"className":"hl-footer-visit"} -->
<div class="wp-block-column hl-footer-visit"><!-- wp:paragraph {"className":"is-style-text-eyebrow"} -->
<p class="is-style-text-eyebrow">Visit us</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-xx-large-font-size">Located in<br><em>Bryan, Ohio</em></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"base"} -->
<p class="has-base-font-size">525 Winzeler Dr, Suite 5<br>Bryan, Ohio 43506</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-button-ghost"} -->
<div class="wp-block-button is-style-button-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_maps ); ?>">Get directions →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"320px","className":"hl-footer-brand"} -->
<div class="wp-block-column hl-footer-brand" style="flex-basis:320px"><!-- wp:image {"width":"215px","align":"center","className":"hl-footer-logo"} -->
<figure class="wp-block-image aligncenter is-resized hl-footer-logo"><img src="<?php echo esc_url( content_url( '/uploads/2026/11/hydraluxe-wellness-logo-metallic.png' ) ); ?>" alt="HydraLuxe Wellness" style="width:215px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","className":"is-style-text-eyebrow"} -->
<p class="has-text-align-center is-style-text-eyebrow">Resources for existing clients</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"hl-footer-links","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group hl-footer-links"><!-- wp:paragraph -->
<p><a href="https://client.practicebetter.io/#/signin">Client Portal ↗</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="https://us.fullscript.com/s/ssines/shop">Shop Supplements ↗</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"hl-footer-touch"} -->
<div class="wp-block-column hl-footer-touch"><!-- wp:paragraph {"align":"right","className":"is-style-text-eyebrow"} -->
<p class="has-text-align-right is-style-text-eyebrow">Stay in touch</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"right","level":3,"fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-text-align-right has-xx-large-font-size">New website<br><em>coming soon.</em></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"right"} -->
<p class="has-text-align-right">Team bios, treatment details and more coming soon. Follow along for updates.</p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"limestone","iconColorValue":"#F2F1EE","size":"has-normal-icon-size","className":"is-style-logos-only hl-social-circles","layout":{"type":"flex","justifyContent":"right"}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only hl-social-circles"><!-- wp:social-link {"url":"https://www.instagram.com/hydraluxewellnessohio/","service":"instagram","label":"HydraLuxe Wellness on Instagram"} /-->

<!-- wp:social-link {"url":"https://www.facebook.com/profile.php?id=61573302850273","service":"facebook","label":"HydraLuxe Wellness on Facebook"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"hl-footer-bottom hl-fade","style":{"spacing":{"padding":{"top":"28px"},"margin":{"top":"var:preset|spacing|70"}},"border":{"top":{"color":"var(--wp--custom--line-dark)","style":"solid","width":"1px"}}},"fontSize":"fine","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group hl-footer-bottom hl-fade has-fine-font-size" style="border-top-color:var(--wp--custom--line-dark);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--70);padding-top:28px"><!-- wp:paragraph {"className":"hl-footer-disclaimer"} -->
<p class="hl-footer-disclaimer">The information on this website is general education, not medical advice. Please talk with a qualified provider about your own health.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"hl-footer-legal","style":{"spacing":{"blockGap":"10px 28px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group hl-footer-legal"><!-- wp:paragraph -->
<p><a href="/privacy-policy/">Privacy Policy</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/terms-and-conditions/">Terms &amp; Conditions</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/medical-disclaimer/">Medical Disclaimer</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="/accessibility/">Accessibility</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>© 2026 HydraLuxe Wellness</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
