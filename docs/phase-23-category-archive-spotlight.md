# Phase 23 Category Archive Spotlight

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Tirto-inspired category archive spotlight and index rhythm

## Scope

- Added a reusable `archive-spotlight.php` component for category archive pages.
- Updated `archive.php` so category archives can render a top spotlight area before the long index list.
- Added Customizer controls for showing category spotlight and controlling spotlight item count.
- Kept archive pagination and the native WordPress main query intact.
- Preserved the existing archive list and hero/grid behavior for non-category archives.
- Kept NewsMu visual rules: Inter max `600`, Lucide icons through existing helpers, flat dividers, no decorative radius or shadow.

## Key Files

- `archive.php`
- `template-parts/components/archive-spotlight.php`
- `app/Customizer/SettingsRegistry.php`
- `assets/src/css/app.css`
- `docs/phase-23-category-archive-spotlight.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Category archive pages adopt Tirto's information architecture: lead story, compact related stories, then an index list.
- The spotlight is limited to the first page of category archives so paged archive views remain simple lists.
- When a category has only a small number of posts, the theme reduces the spotlight count so the index area still has items.
- Non-category archives keep their existing Phase 20 behavior.
- The component accepts a supplied post array, so future archive or landing templates can reuse it without changing query ownership.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP check for category archive spotlight and index markup.
- Mobile overflow check for category archive.
- Desktop and mobile screenshots for category archive.

## Validation Results

- PHP lint passed for `archive.php`, `category.php`, `template-parts/components/archive-spotlight.php`, and `app/Customizer/SettingsRegistry.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Category archive HTTP check returned `200`, rendered `nm-archive-spotlight`, rendered `Indeks Aisyiyah`, and did not include PHP warning text.
- Category archive desktop and mobile overflow checks passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-23-category-desktop.png`
  - `output/playwright/newsmu-phase-23-category-mobile.png`
