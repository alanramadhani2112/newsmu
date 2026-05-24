# Phase 19 Homepage Module Customizer Controls

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Customizer controls for the Phase 18 homepage modules

## Scope

- Added Customizer controls for showing/hiding the homepage topic rail.
- Added Customizer controls for topic rail label and item count.
- Added Customizer controls for showing/hiding editor picks.
- Added Customizer controls for editor-pick title and item count.
- Added Customizer controls for showing/hiding flash feed.
- Added Customizer controls for flash feed title and item count.
- Added Customizer controls for latest section title and item count.
- Updated homepage module queries to consume the new options safely.

## Key Files

- `app/Customizer/SettingsRegistry.php`
- `template-parts/modules/home-editorial.php`
- `docs/phase-19-homepage-customizer-modules.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- New homepage module settings use `refresh` transport because label/count/toggle changes can alter queries and markup.
- Numeric settings are clamped through existing Customizer number sanitization.
- The homepage module only runs editor-pick and flash-feed queries when those modules are enabled.
- Latest post fallback remains in place so small demo datasets do not render an empty latest module.
- Font choices and font weights remain unchanged; these controls affect module presence, labels, and counts only.

## Validation

- PHP lint passed for `app/Customizer/SettingsRegistry.php` and `template-parts/modules/home-editorial.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS regex check returned no matches.
- Homepage returned HTTP 200 and rendered `nm-topic-rail`, `nm-editor-picks`, and `nm-text-feed`.
- Single article returned HTTP 200 and rendered `nm-share-links`.
- Homepage did not render `No posts found`.
- Mobile overflow check passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-19-home-desktop.png`
  - `output/playwright/newsmu-phase-19-home-mobile.png`
