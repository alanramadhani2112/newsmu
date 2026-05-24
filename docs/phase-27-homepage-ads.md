# Phase 27 Homepage Ads Placement

Status: Implemented and locally validated with HTTP/build checks  
Date: 2026-05-20  
Scope: Add 3-4 homepage ad placements with recommended campaign sizes

## Scope

- Added `homepage_after_ticker` placement after the topic/ticker area and before the hero.
- Preserved and refined `homepage_after_hero` as the premium homepage billboard placement.
- Added `homepage_after_editor_picks` placement after the editor-pick strip.
- Added `homepage_before_channels` placement before the channel/category index.
- Added Customizer controls for shortcode/trusted HTML plus image URL, link URL, and alt text for the three new homepage slots.
- Added size-oriented CSS modifiers for homepage leaderboard and billboard ad slots.
- Updated the ads placement plan with recommended desktop/mobile sizes.

## Recommended Sizes

| Slot | Desktop | Mobile | Notes |
| --- | --- | --- | --- |
| `homepage_after_ticker` | `970x90` | `320x100` | Early but lightweight visibility before hero. |
| `homepage_after_hero` | `970x250` | `336x280` or `320x100` | Premium billboard after the main editorial entry point. |
| `homepage_after_editor_picks` | `970x90` | `320x100` | Keeps rhythm between editor picks and flash/latest feed. |
| `homepage_before_channels` | `970x90` | `320x100` | Section sponsor before the long channel index. |

## Key Files

- `template-parts/modules/home-editorial.php`
- `app/Customizer/SettingsRegistry.php`
- `assets/src/css/app.css`
- `docs/phase-27-homepage-ads.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ads-placement-plan.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-technical-design.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- Homepage ads render only when their slot has configured shortcode/HTML or image fallback content.
- The after-hero placement is treated as a billboard; the other three are leaderboard placements.
- Ads stay inside `.nm-container` so they align with homepage editorial modules.
- Empty slots do not render wrappers and do not create visual gaps.
- Direct image ads continue to inherit the AdsManager image/link fallback behavior.

## Validation Plan

- PHP lint for changed PHP files.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- Homepage HTTP check.
- Homepage desktop and mobile overflow checks.
- Screenshot QA for homepage desktop/mobile.

## Validation Results

- PHP lint passed for `template-parts/modules/home-editorial.php` and `app/Customizer/SettingsRegistry.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage HTTP check returned `200` and did not include PHP warning text.
- Empty homepage ad slots rendered no `.nm-home-ad` wrappers on the current local site because ads are not configured.
- Playwright screenshot/overflow QA could not complete in this phase because Chromium navigation to `http://newsmu.test/` timed out before DOM ready, even though the HTTP request succeeded.
