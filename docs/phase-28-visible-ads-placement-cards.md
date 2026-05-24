# Phase 28 Visible Ads Placement Cards

Status: Implemented and locally validated with HTTP/build checks  
Date: 2026-05-20  
Scope: Make homepage, category/archive/search, and single post ad placements visible before ad content is configured

## Scope

- Changed the ads system default to enabled for new installs/theme previews.
- Added `ads.show_empty_placeholders` Customizer toggle.
- Updated `AdsManager` so empty slots render visible placement cards when placeholders are enabled.
- Added placement metadata for each slot: name and recommended size.
- Added `archive_after_header` placement to archive/category/search templates so category pages show a top ad card immediately.
- Added Customizer controls for `archive_after_header`.
- Styled placeholder cards as flat editorial inventory blocks, not rounded marketing cards.

## Key Files

- `app/Ads/AdsManager.php`
- `app/Customizer/SettingsRegistry.php`
- `archive.php`
- `search.php`
- `assets/src/css/app.css`
- `docs/phase-28-visible-ads-placement-cards.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ads-placement-plan.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-technical-design.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Placeholder rendering is controlled by `ads.show_empty_placeholders`.
- Filled shortcode/HTML still wins over image fallback and placeholder output.
- Image/link fallback still wins over placeholder output.
- Placeholder cards use the same `.nm-ad-slot` wrapper so filled ads keep identical placement geometry.
- `archive_after_header` is placed after the archive/search header and topic rail, before spotlight/index content.
- Default visible placeholders help stakeholders review inventory placement before advertiser assets are available.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP checks for homepage, category, search, and single post.
- Confirm visible placeholder selectors render on homepage/category/single.
- Mobile overflow checks if browser automation is available.

## Validation Results

- PHP lint passed for `app/Ads/AdsManager.php`, `app/Customizer/SettingsRegistry.php`, `archive.php`, and `search.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage HTTP check returned `200`, rendered visible ad placeholders, rendered homepage ad wrappers, and did not include PHP warning text.
- Category HTTP check returned `200`, rendered visible ad placeholders including `archive_after_header`, and did not include PHP warning text.
- Search HTTP check returned `200`, rendered visible ad placeholders including `archive_after_header`, and did not include PHP warning text.
- Single post HTTP check returned `200`, rendered visible ad placeholders including inline single ad classes, and did not include PHP warning text.
