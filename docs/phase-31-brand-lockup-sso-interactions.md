# Phase 31 Brand Lockup, SSO CTA, And Subtle Interactions

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Add official Muhammadiyah lockup, improve account CTA copy/SSO readiness, and add lightweight frontend interactions

## Scope

- Added the official Muhammadiyah horizontal PNG asset to the theme package.
- Added a configurable Muhammadiyah lockup to the masthead left identity area and footer first column.
- Added Customizer identity settings for lockup visibility, logo image URL, and destination URL.
- Added matching NewsMu Core settings so admins can manage the same values from the companion plugin.
- Changed the account CTA default from `Login` to `Masuk WargaMu`.
- Kept login and subscription actions side-by-side, including compact mobile icon mode.
- Added SSO readiness through the `newsmu_v2_muhammadiyah_sso_url` and `newsmu_v2_muhammadiyah_sso_label` filters.
- Added subtle JavaScript enhancements: scroll state on the sticky header and reveal motion for editorial modules/cards outside article body copy.

## Key Files

- `template-parts/header/site-header.php`
- `template-parts/footer/site-footer.php`
- `app/Customizer/SettingsRegistry.php`
- `assets/src/css/app.css`
- `assets/src/js/app.js`
- `assets/images/brand/logo-muhammadiyah-horizontal.png`
- `C:/laragon/www/newsmu/wp-content/plugins/newsmu-core/app/Admin/AdminPage.php`
- `docs/phase-31-brand-lockup-sso-interactions.md`

## Implementation Decisions

- The empty desktop masthead-left area is now used for the official Muhammadiyah lockup because it communicates institutional ownership without competing with the centered NewsMu masthead.
- `Masuk WargaMu` was chosen over a longer sentence because it is short, action-led, and aligned with the Muhammadiyah community voice.
- The SSO URL is filter-based so the future Muhammadiyah ID plugin can override the login target without editing theme templates.
- The packaged logo remains replaceable through Customizer/plugin settings for deployment flexibility.
- Motion is intentionally limited to scroll affordance and content reveal; article body paragraphs are excluded so reading remains stable.

## Validation Results

- PHP lint passed for changed theme/plugin PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage, category, search, and single HTTP checks returned `200` and rendered the Muhammadiyah logo plus `Masuk WargaMu`.
- Playwright desktop check at `1366x900` confirmed no horizontal overflow, header lockup visible at `214x63`, two masthead CTAs aligned on one row, and CTA text transform set to `none`.
- Playwright scroll check confirmed `nm-has-scrolled` body state and sticky header shadow after scroll.
- Playwright mobile check at `390x844` confirmed no horizontal overflow, two compact CTAs aligned on one row, and the desktop lockup hidden to protect mobile space.
- Screenshots:
  - `C:/laragon/www/newsmu/output/playwright/newsmu-phase-31-desktop-header.png`
  - `C:/laragon/www/newsmu/output/playwright/newsmu-phase-31-mobile-header.png`
