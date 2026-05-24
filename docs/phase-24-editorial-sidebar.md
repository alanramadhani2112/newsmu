# Phase 24 Editorial Sidebar

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Tirto-inspired editorial sidebar modules for archive and single templates

## Scope

- Added reusable `sidebar-editorial.php` for sidebar module rendering.
- Changed default sidebar mode from generic WordPress widgets to NewsMu editorial modules.
- Preserved WordPress widget output through the `sidebar.mode` Customizer setting.
- Added Customizer controls for sidebar mode, main news module, editor picks module, follow module, and channel list.
- Added sidebar follow links for Google News and WhatsApp when those URLs are configured.
- Refined CSS for ranking, editor picks, follow links, and channel lists.

## Key Files

- `sidebar.php`
- `template-parts/components/sidebar-editorial.php`
- `app/Customizer/SettingsRegistry.php`
- `assets/src/css/app.css`
- `docs/phase-24-editorial-sidebar.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- `sidebar.mode` defaults to `editorial` so default WordPress widgets no longer dominate the visual direction.
- `widgets` mode remains available for sites that intentionally manage sidebar content through WordPress widgets.
- The editorial sidebar uses existing query services and post card/ranking components instead of new query ownership.
- Single posts exclude the current post from sidebar editorial queries.
- Follow callouts render only when Google News or WhatsApp URLs exist.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP checks for category and single pages rendering editorial sidebar.
- Mobile overflow checks for category and single pages.
- Desktop and mobile screenshots for category and single pages.

## Validation Results

- PHP lint passed for `sidebar.php`, `template-parts/components/sidebar-editorial.php`, and `app/Customizer/SettingsRegistry.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Category and single HTTP checks returned `200` and rendered `nm-sidebar-editorial`.
- Category page no longer rendered the default widget search block in sidebar default mode.
- Single post sidebar did not include the current article in editorial sidebar links.
- Category and single desktop/mobile overflow checks passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-24-category-desktop.png`
  - `output/playwright/newsmu-phase-24-category-mobile.png`
  - `output/playwright/newsmu-phase-24-single-desktop.png`
  - `output/playwright/newsmu-phase-24-single-mobile.png`
