# Phase 30 Dynamic Top Menu And Navigation Actions

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Make topbar language gateway, masthead actions, navigation drawer, and In The News ticker more dynamic

## Scope

- Added date and time output in the topbar using the WordPress site timezone and date/time formats.
- Enabled the language switcher by default with three flag slots: ID, EN, and AR.
- Added local SVG fallback flag assets under `assets/images/flags/`.
- Kept ID linked to the main site by default and allowed EN/AR to stay as visible slots until destination URLs are configured.
- Replaced the masthead search icon with dynamic Login and Berlangganan buttons.
- Added Customizer controls for login and subscribe labels/URLs plus a subscribe fallback email.
- Added matching NewsMu Core plugin settings for language URLs/flags and header action links.
- Added a desktop hamburger button in the nav row that opens the same left-side drawer used by mobile.
- Changed the drawer to a fixed left overlay with scroll lock and backdrop-click close support.
- Added thumbnail support to the `In The News` ticker.

## Key Files

- `template-parts/header/site-header.php`
- `template-parts/components/news-ticker.php`
- `app/Customizer/SettingsRegistry.php`
- `app/Support/TemplateTags.php`
- `assets/src/css/app.css`
- `assets/src/js/app.js`
- `assets/images/flags/id.svg`
- `assets/images/flags/en.svg`
- `assets/images/flags/ar.svg`
- `C:/laragon/www/newsmu/wp-content/plugins/newsmu-core/app/Admin/AdminPage.php`
- `docs/phase-30-dynamic-top-menu-navigation.md`

## Implementation Decisions

- Search remains available from the nav row and mobile drawer; the masthead right side is now reserved for account/subscription actions.
- Subscribe uses a configured URL first. If empty, it falls back to `mailto:` using the configured subscribe email or WordPress admin email.
- EN and AR language slots render as disabled flag slots until admins provide URLs.
- The companion plugin writes to the same `newsmu_v2_options` option used by the theme and Customizer.
- The left drawer uses the same menu sources as Phase 29 to avoid desktop/mobile navigation drift.

## Validation Results

- PHP lint passed for changed theme and plugin PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage, category, search, and single HTTP checks returned `200`.
- Homepage HTML rendered topbar date/time, ID/EN/AR flags, login action, subscribe action, nav drawer toggle, and ticker thumbnails.
- Playwright desktop check confirmed 3 language slots, 2 masthead CTAs, 5 ticker thumbnails, no horizontal overflow, and a left drawer width of `420px`.
- Playwright mobile check at `390x844` confirmed no horizontal overflow and a left drawer width of `366px`.
- Screenshot copied to `C:/laragon/www/newsmu/output/playwright/newsmu-phase-30-desktop-drawer.png`.
