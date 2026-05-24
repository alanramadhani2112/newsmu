# Phase 25 Ads Planning, Search Page, And Navbar

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Ads placement plan, image/link ads fallback, search result rhythm, and editorial navbar refinement

## Scope

- Added ads placement plan documentation for shortcode/code ads and image/link ads.
- Enhanced `AdsManager` so each existing slot can render image/link fallback when the shortcode/HTML textarea is empty.
- Added Customizer URL/text controls for image URL, link URL, and alt text per existing ad slot.
- Added reusable `search-brief.php` for the search form and search metadata summary.
- Reworked `search.php` with a main result lead, search index list, channel recovery rail, and no-result editorial fallback.
- Reworked navbar into a denser editorial channel strip with a `Kanal` label, active states, horizontal safety, and a secondary search trigger.
- Refined header search panel with a short editorial prompt while keeping the shared `searchform.php`.

## Key Files

- `app/Ads/AdsManager.php`
- `app/Customizer/SettingsRegistry.php`
- `template-parts/components/search-brief.php`
- `template-parts/header/site-header.php`
- `search.php`
- `assets/src/css/app.css`
- `docs/phase-25-ads-search-navbar.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ads-placement-plan.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-technical-design.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Slot textarea content remains the highest priority so existing shortcode/plugin integrations keep working.
- Image/link ads are a fallback mode, not a separate duplicate placement.
- Direct sponsor links output `rel="sponsored noopener noreferrer"`.
- Search result page now treats the first result as an editorial entry point on the first page only.
- Search empty state no longer uses a second `h1`; it uses a local `h2` and latest-news fallback cards.
- Navbar keeps the existing WordPress menu locations and fallback categories; the rework is structural/CSS, not a new menu system.
- New icons still go through `NewsMuV2\Support\Icons`.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP checks for search and homepage/header rendering.
- Search mobile overflow check.
- Screenshot QA for search desktop/mobile and homepage header desktop/mobile.

## Validation Results

- PHP lint passed for `search.php`, `template-parts/components/search-brief.php`, `template-parts/header/site-header.php`, `app/Ads/AdsManager.php`, and `app/Customizer/SettingsRegistry.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Search HTTP check returned `200`, rendered `nm-search-brief`, rendered the navbar label, and did not include PHP warning text.
- Homepage HTTP check returned `200`, rendered the navbar search trigger, and did not include PHP warning text.
- Search desktop/mobile overflow checks passed with document/body `scrollWidth` equal to viewport width.
- Homepage header desktop/mobile overflow checks passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-25-search-desktop.png`
  - `output/playwright/newsmu-phase-25-search-mobile.png`
  - `output/playwright/newsmu-phase-25-home-header-desktop.png`
  - `output/playwright/newsmu-phase-25-home-header-mobile.png`
