# HydraLuxe theme

Block theme for hydraluxe-wellness.com (HydraLuxe Wellness, Bryan, Ohio), built with WordPress blocks and Create Block Theme. Restarted Dec 4, 2026 (Step 6A) for the Option C design; the old navy landing theme (0.1.x) is in this repo's history only.

## What's where

- theme.json: every design token from 03-build/build-spec.md (colors, fonts, fluid type sizes, spacing, widths, shadows, button and link styles).
- styles/: block style variations (Section: Panel, Section: Charcoal, Card: Stephanie, Card: Melissa, Step box, Eyebrow, Oval, Portrait, Ghost).
- templates/: front-page, page-home (same layout, for previewing the draft Home page), page, page-legal (760px reading column), index, 404.
- parts/: header (top bar + logo + Meet & Greet button) and footer (loads the hydraluxe/footer-columns pattern).
- patterns/: hydraluxe/homepage (the whole coming soon homepage for a page), hydraluxe/hero, hydraluxe/providers (both cards and the IV menu), hydraluxe/how-it-works, hydraluxe/footer-columns. All unsynced.
- assets/images/: optimized starter images for the patterns (hero WebP 880 × 1140, portraits 800 × 800, charcoal texture 1920 wide, white footer logo). Each one is a normal Image block or background, so it can be replaced in the editor.
- assets/js/fade-in.js: the E2 calm fade-in (C4).
- assets/js/iv-menu.js: the responsive IV menu (M1). Loaded only on pages with an hl-ivc Details block; desktop cards open, tablet and phone rows one at a time.
- assets/fonts/: Cormorant Garamond (upright and italic) and DM Sans, subset to Latin with accents and trimmed to the weights used (Cormorant 400-500, DM Sans 400-600).
- assets/css/theme.css: approved custom items only (build-spec.md section 9). functions.php: setup, pattern category, stylesheet, font preload (C8).

Homepage content lives in a normal WordPress page built from the theme's patterns, not in the template, so it stays editable and theme updates never overwrite it.

## Deploy

Git Updater (premium) pulls main into wp-content/themes/hydraluxe-theme (Dashboard > Updates; run the update check by hand if it's slow). Fallback: upload a zip of main. Every merge must bump Version in style.css. Before each merge, save any Site Editor changes with Create Block Theme ("Save changes to theme") and commit them in a pull request, or they're lost. One pull request at a time.

Never put passwords, tokens or keys in this repo. .htaccess blocks web access to the .md files.
