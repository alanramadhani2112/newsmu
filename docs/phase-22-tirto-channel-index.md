# Phase 22 Tirto-Inspired Channel Index

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Homepage category/program rows inspired by Tirto index pages

## Scope

- Added a reusable `channel-index.php` component for category/program rows.
- Reworked homepage category sections so the default style becomes a Tirto-inspired channel index: channel summary on the left, three compact stories on the right.
- Added Customizer controls for category section title, section style, category count, and posts per channel row.
- Preserved the previous classic category grid as a selectable style.
- Kept NewsMu brand tokens, Inter weight limits, Lucide icons, flat borders, and responsive one-column mobile behavior.

## Key Files

- `template-parts/components/channel-index.php`
- `template-parts/modules/home-editorial.php`
- `app/Customizer/SettingsRegistry.php`
- `assets/src/css/app.css`
- `docs/phase-22-tirto-channel-index.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Tirto's useful pattern is the information architecture, not its brand styling.
- WordPress categories become editorial channels/programs for this phase.
- Category descriptions are used as channel summaries; empty descriptions fall back to a short generated channel sentence.
- The component accepts supplied terms and query service so it can be reused later in archive or page templates.
- The homepage Customizer can switch between `channel-index` and `classic-grid` without removing the previous implementation.

## Validation Plan

- PHP lint for the changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP check for homepage channel index markup.
- Mobile overflow check for homepage.
- Desktop and mobile screenshots for homepage.

## Validation Results

- PHP lint passed for `template-parts/components/channel-index.php`, `template-parts/modules/home-editorial.php`, `app/Customizer/SettingsRegistry.php`, `single.php`, and `template-parts/single/article.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage HTTP check returned `200`, rendered `nm-channel-index`, rendered `nm-channel-row`, and did not render the classic category grid in default mode.
- Homepage mobile overflow check passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-22-home-desktop.png`
  - `output/playwright/newsmu-phase-22-home-mobile.png`
  - `output/playwright/newsmu-phase-22-channel-index-desktop-clean.png`
  - `output/playwright/newsmu-phase-22-channel-index-mobile-clean.png`
