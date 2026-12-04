<?php
/**
 * Title: Providers (homepage)
 * Slug: hydraluxe/providers
 * Categories: hydraluxe
 * Description: Textured charcoal section with Stephanie's functional medicine card and Melissa's IV card, including the IV menu.
 *
 * @package hydraluxe-theme
 */

$hl_meet_greet = 'https://my.practicebetter.io/#/6ac7ce55785cc4fc9e1b961a/forms?f=6aff8803393962cfba117e87';
$hl_iv_booking = 'https://booking.hydreight.com/widget-business/bd38d';
?>
<!-- wp:group {"metadata":{"name":"Providers"},"align":"full","className":"hl-providers","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"36px"},"background":{"backgroundImage":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/texture-charcoal-soft.webp' ) ); ?>","source":"file","title":"Charcoal texture"},"backgroundSize":"cover","backgroundPosition":"50% 50%"}},"backgroundColor":"charcoal","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hl-providers has-charcoal-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"metadata":{"name":"Stephanie card"},"className":"is-style-card-stephanie hl-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-stephanie hl-card">
<!-- wp:columns {"className":"hl-card-top hl-fade","style":{"spacing":{"blockGap":{"left":"52px","top":"32px"}}}} -->
<div class="wp-block-columns hl-card-top hl-fade">
<!-- wp:column {"width":"400px","className":"hl-card-portrait"} -->
<div class="wp-block-column hl-card-portrait" style="flex-basis:400px">
<!-- wp:image {"aspectRatio":"1","scale":"cover","className":"is-style-image-portrait"} -->
<figure class="wp-block-image is-style-image-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/stephanie-sines-cnp.webp' ) ); ?>" alt="Stephanie Sines, CNP, CFNMP" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"hl-card-text"} -->
<div class="wp-block-column hl-card-text">
<!-- wp:paragraph {"className":"is-style-text-eyebrow"} -->
<p class="is-style-text-eyebrow">Functional Medicine</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hl-with","textColor":"on-dark-muted","fontSize":"small"} -->
<p class="hl-with has-on-dark-muted-color has-text-color has-small-font-size">with <strong>Stephanie Sines, CNP, CFNMP</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xxx-large"} -->
<h2 class="wp-block-heading has-xxx-large-font-size">Find the root cause,<br><em>not just the symptoms.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Stephanie builds a holistic, personalized plan around you. She focuses on digestive issues, hormonal imbalances, weight and metabolic issues, and thyroid issues.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_meet_greet ); ?>">Book a free Meet &amp; Greet</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"hl-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity hl-rule"/>
<!-- /wp:separator -->

<!-- wp:group {"className":"hl-fade","layout":{"type":"default"}} -->
<div class="wp-block-group hl-fade"><!-- wp:paragraph {"className":"is-style-text-eyebrow"} -->
<p class="is-style-text-eyebrow">Her four-step approach</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"hl-steps4","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group hl-steps4">
<!-- wp:group {"className":"is-style-step-box","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-step-box"><!-- wp:paragraph {"className":"hl-num","fontSize":"x-large","fontFamily":"display"} -->
<p class="hl-num has-display-font-family has-x-large-font-size">01</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"limestone","style":{"typography":{"fontWeight":"500"}}} -->
<p class="has-limestone-color has-text-color" style="font-weight:500">Identify and resolve issues</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-step-box","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-step-box"><!-- wp:paragraph {"className":"hl-num","fontSize":"x-large","fontFamily":"display"} -->
<p class="hl-num has-display-font-family has-x-large-font-size">02</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"limestone","style":{"typography":{"fontWeight":"500"}}} -->
<p class="has-limestone-color has-text-color" style="font-weight:500">Tailored supplements</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-step-box","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-step-box"><!-- wp:paragraph {"className":"hl-num","fontSize":"x-large","fontFamily":"display"} -->
<p class="hl-num has-display-font-family has-x-large-font-size">03</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"limestone","style":{"typography":{"fontWeight":"500"}}} -->
<p class="has-limestone-color has-text-color" style="font-weight:500">Lifestyle health guidance</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-step-box","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-step-box"><!-- wp:paragraph {"className":"hl-num","fontSize":"x-large","fontFamily":"display"} -->
<p class="hl-num has-display-font-family has-x-large-font-size">04</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"limestone","style":{"typography":{"fontWeight":"500"}}} -->
<p class="has-limestone-color has-text-color" style="font-weight:500">Ongoing support</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hl-fade","style":{"typography":{"fontStyle":"italic"}},"textColor":"on-dark-muted","fontSize":"fine"} -->
<p class="hl-fade has-on-dark-muted-color has-text-color has-fine-font-size" style="font-style:italic">Stephanie does not currently treat pediatric patients, infertility, Lyme disease, heavy metals or chelation therapy, or PANS/PANDAS.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Melissa card"},"className":"is-style-card-melissa hl-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card-melissa hl-card">
<!-- wp:columns {"className":"hl-card-top hl-fade","style":{"spacing":{"blockGap":{"left":"52px","top":"32px"}}}} -->
<div class="wp-block-columns hl-card-top hl-fade">
<!-- wp:column {"width":"400px","className":"hl-card-portrait"} -->
<div class="wp-block-column hl-card-portrait" style="flex-basis:400px">
<!-- wp:image {"aspectRatio":"1","scale":"cover","className":"is-style-image-portrait"} -->
<figure class="wp-block-image is-style-image-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/melissa-schlachter-bsn.webp' ) ); ?>" alt="Melissa Schlachter, BSN, RNFA, CNOR" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"hl-card-text"} -->
<div class="wp-block-column hl-card-text">
<!-- wp:paragraph {"className":"is-style-text-eyebrow"} -->
<p class="is-style-text-eyebrow">IV Hydration &amp; Vitamin Therapy</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hl-with","textColor":"on-dark-muted","fontSize":"small"} -->
<p class="hl-with has-on-dark-muted-color has-text-color has-small-font-size">with <strong>Melissa Schlachter, BSN, RNFA, CNOR</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xxx-large"} -->
<h2 class="wp-block-heading has-xxx-large-font-size">Hydration with <em>a personal touch.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Take a seat, get comfortable, and let us walk you through your options. At HydraLuxe Wellness, we offer IV hydration and vitamin infusions in a relaxing setting. With 19 years of nursing experience, Melissa will answer your questions, explain what to expect, and guide you through your visit. Your appointment begins with a health screening to help determine which options are appropriate for you.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_iv_booking ); ?>">Explore &amp; Book IV Therapy</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"hl-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity hl-rule"/>
<!-- /wp:separator -->

<!-- wp:group {"className":"hl-fade","layout":{"type":"default"}} -->
<div class="wp-block-group hl-fade"><!-- wp:heading {"level":3,"fontSize":"xx-large"} -->
<h3 class="wp-block-heading has-xx-large-font-size">Explore Our <em>IV Therapy Menu</em></h3>
<!-- /wp:heading -->

<!-- wp:columns {"className":"hl-iv-menu","style":{"spacing":{"blockGap":{"top":"0","left":"56px"}}}} -->
<div class="wp-block-columns hl-iv-menu">
<!-- wp:column {"className":"hl-iv-col"} -->
<div class="wp-block-column hl-iv-col">
<!-- wp:details {"name":"iv-menu","anchor":"active-recovery-performance","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="active-recovery-performance" name="iv-menu"><summary>Active Recovery &amp; Performance</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Designed for athletes and fitness enthusiasts, this IV combines hydration and essential nutrients to support muscle function, energy metabolism, and post-workout recovery. Whether you’re preparing for your next challenge or recovering from a tough workout, stay hydrated and ready for what’s next!</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"immune-boost","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="immune-boost" name="iv-menu"><summary>Immune Boost</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">This IV is packed with essential vitamins, minerals and antioxidants to help support immune function, fight off illness and keep you feeling your best! Perfect during cold and flu season, before or after travel, or anytime you need an extra boost.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"hangover-hydrate","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="hangover-hydrate" name="iv-menu"><summary>Hangover Hydrate</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Your ultimate hangover rescue designed to rehydrate, replenish, and revive you after a night out. Whether it’s from travel, lack of sleep, or too many cocktails, we’ve got you covered!</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"energize","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="energize" name="iv-menu"><summary>Energize</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Combat fatigue, improves muscle recovery and assists in serotonin production!</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"beauty-blend","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="beauty-blend" name="iv-menu"><summary>Beauty Blend</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Provides essential nutrients, antioxidants and vitamins that support our hormone pathways, reduce oxidative stress, and nourish the body to produce fatty acids preventing premature and visible skin aging.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"hl-iv-col"} -->
<div class="wp-block-column hl-iv-col">
<!-- wp:details {"name":"iv-menu","anchor":"migraine-resolve","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="migraine-resolve" name="iv-menu"><summary>Migraine Resolve</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">This multifaceted HydraLuxe infusion will improve vascular function linked to migraine attacks and reduces nausea.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"mental-clarity","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="mental-clarity" name="iv-menu"><summary>Mental Clarity</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Too many tabs open? Close the laptop and take a hydration break. This HydraLuxe option pairs IV hydration with glutathione and a B-complex blend, plus a separate vitamin B1 &amp; B6 shot.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"rehydration-hero","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="rehydration-hero" name="iv-menu"><summary>Rehydration Hero</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Rehydrate and rejuvenate with our Hydration Hero service, a powerful IV infusion packed with essential fluids and nutrients to revitalize your body.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"prenatal","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="prenatal" name="iv-menu"><summary>Prenatal</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Baby on the way? Make a little time for you. This HydraLuxe option pairs IV fluids with Vitamin C, Vitamin B12, and a B-complex blend. Ask your prenatal care team if IV Hydration is right for your before booking.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"is-style-text-eyebrow hl-iv-label"} -->
<p class="is-style-text-eyebrow hl-iv-label">Injectables</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"hl-iv-menu","style":{"spacing":{"blockGap":{"top":"0","left":"56px"}}}} -->
<div class="wp-block-columns hl-iv-menu">
<!-- wp:column {"className":"hl-iv-col"} -->
<div class="wp-block-column hl-iv-col">
<!-- wp:details {"name":"iv-menu","anchor":"glutathione","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="glutathione" name="iv-menu"><summary>Glutathione</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Nourish your body with high dose glutathione IV therapy, a potent antioxidant treatment that supports detoxification, boosts immune function, and promotes overall wellness!</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"b12","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="b12" name="iv-menu"><summary>B12</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Revitalize your energy levels with our B-12 injections, specially formulated to enhance your well-being and metabolism for a healthier you.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:column -->

<!-- wp:column {"className":"hl-iv-col"} -->
<div class="wp-block-column hl-iv-col">
<!-- wp:details {"name":"iv-menu","anchor":"b-complex","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="b-complex" name="iv-menu"><summary>B Complex</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Boost your immune system, memory, mood and your heart health</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details {"name":"iv-menu","anchor":"zofran","className":"hl-iv"} -->
<details class="wp-block-details hl-iv" id="zofran" name="iv-menu"><summary>Zofran</summary><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">Experience relief from nausea and vomiting with our Ondansetron (Zofran) IV solution, providing fast and effective symptom management.</p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"hl-menu-cta hl-fade","style":{"spacing":{"blockGap":"22px","margin":{"top":"36px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group hl-menu-cta hl-fade" style="margin-top:36px"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $hl_iv_booking ); ?>">Explore &amp; Book IV Therapy</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fill","flexSize":null}},"textColor":"on-dark-muted","fontSize":"fine"} -->
<p class="has-on-dark-muted-color has-text-color has-fine-font-size">Every visit begins with a health screening. New clients complete a telehealth consult with Hydreight’s medical director first. Booking is online through Hydreight.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
