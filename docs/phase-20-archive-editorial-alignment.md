# Phase 20 Archive Editorial Alignment

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Archive, category, and search UI alignment with the refined homepage vocabulary

## Scope

- Reused the topic rail component inside archive/category/search pages without nested page container width.
- Added archive/category topic rail terms using active categories, excluding the current category when relevant.
- Promoted the first archive list item into a stronger editorial lead story.
- Added optional extra class support to the reusable post card component.
- Refined archive list CSS with divider-led rhythm, stronger first story, and tighter list rows.
- Added search page topic rail below the search form to guide readers back into main channels.

## Key Files

- `archive.php`
- `search.php`
- `template-parts/components/topic-rail.php`
- `template-parts/posts/card.php`
- `assets/src/css/app.css`
- `docs/phase-20-archive-editorial-alignment.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- `topic-rail.php` now accepts `container => false` so it can be reused inside existing page grids.
- Archive/category pages use the topic rail as "Kanal Lain" when on a category archive and "Topik" elsewhere.
- Search uses the same topic rail as a channel recovery path after the search form.
- The first post in list/hero-grid archives uses the existing `hero` card variant plus `nm-card--archive-lead`.
- The post card component now accepts sanitized extra classes through the `class` arg.
- No new font weights, rounded containers, shadows, or copied reference assets were introduced.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP checks for category and search pages.
- Mobile overflow checks for category/search.
- Desktop and mobile screenshots for category and search pages.

## Validation Results

- PHP lint passed for `archive.php`, `search.php`, `template-parts/components/topic-rail.php`, and `template-parts/posts/card.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Category and search HTTP checks returned `200` and rendered the expected topic rail.
- Mobile overflow checks passed for category and search with document/body `scrollWidth` equal to the viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-20-category-desktop.png`
  - `output/playwright/newsmu-phase-20-category-mobile.png`
  - `output/playwright/newsmu-phase-20-search-desktop.png`
  - `output/playwright/newsmu-phase-20-search-mobile.png`
