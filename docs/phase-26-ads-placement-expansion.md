# Phase 26 Ads Placement Expansion

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Expand planned ads slots into real template placements and inline article insertion

## Scope

- Added real `after_header` placement below the global header.
- Added `sidebar_top` and `sidebar_middle` placements inside the editorial sidebar.
- Added content filter insertion for `single_after_paragraph_1` and `single_after_paragraph_3` on single posts.
- Added Customizer controls for shortcode/trusted HTML plus image URL, link URL, and alt text for the new slots.
- Updated AdsManager class handling so ad slots can receive multiple CSS classes safely.
- Added CSS for after-header, sidebar, and inline article ad contexts.
- Updated the ads placement plan so implemented slots are no longer listed as future-only work.

## Key Files

- `header.php`
- `app/Ads/AdsManager.php`
- `app/Ads/AdsServiceProvider.php`
- `app/Customizer/SettingsRegistry.php`
- `template-parts/components/sidebar-editorial.php`
- `assets/src/css/app.css`
- `docs/phase-26-ads-placement-expansion.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ads-placement-plan.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-technical-design.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Inline article ads are inserted through `the_content` only on single post main loops.
- Inline insertion is paragraph-based and only runs when the slot has configured content.
- If an article has fewer than the required paragraph count, the slot does not render.
- Sidebar slots live inside the editorial sidebar component so widget-mode sidebars remain under admin control.
- `after_header` lives in `header.php` after the native header template so it can serve global campaigns without being part of the masthead.
- Multiple ad slot classes are sanitized one by one to preserve both context and modifier classes.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP checks for homepage, search, category, and single pages.
- Mobile overflow checks for homepage, search, category, and single pages.
- Screenshot QA for homepage/header and single article after the slot expansion.

## Validation Results

- PHP lint passed for `header.php`, `app/Ads/AdsManager.php`, `app/Ads/AdsServiceProvider.php`, `app/Customizer/SettingsRegistry.php`, and `template-parts/components/sidebar-editorial.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage, category, search, and single HTTP checks returned `200` and did not include PHP warning text.
- Empty ad slots rendered no after-header wrapper or visual gap on the current local site because ads are not configured.
- Homepage, category, search, and single desktop/mobile overflow checks passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-26-home-desktop.png`
  - `output/playwright/newsmu-phase-26-home-mobile.png`
  - `output/playwright/newsmu-phase-26-category-mobile.png`
  - `output/playwright/newsmu-phase-26-search-mobile.png`
  - `output/playwright/newsmu-phase-26-single-desktop.png`
  - `output/playwright/newsmu-phase-26-single-mobile.png`
