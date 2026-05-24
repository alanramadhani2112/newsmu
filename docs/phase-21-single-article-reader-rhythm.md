# Phase 21 Single Article Reader Rhythm

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Single post reading layout, mobile gutter, and article component rhythm

## Scope

- Fixed single article mobile padding so the `nm-content` wrapper no longer compounds with article header/content padding.
- Introduced article-level gutter tokens through CSS custom properties.
- Routed article header, dek, media caption, content, tags, Google News box, author box, post navigation, related posts, and single ad slots through the same gutter system.
- Kept the single page flat, divider-led, and Inter-only with no new decorative radius, shadows, or heavy font weights.

## Key Files

- `assets/src/css/app.css`
- `docs/phase-21-single-article-reader-rhythm.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- `.nm-article` owns `--nm-article-gutter` and `--nm-article-measure` so future single article modules can align without hard-coded side spacing.
- Mobile overrides use one article gutter instead of letting `.nm-content` add wrapper padding on top of inner article padding.
- Featured media remains full article width while text modules retain a readable measure.
- Existing PHP components remain unchanged because the issue was layout rhythm, not markup or query behavior.

## Validation Plan

- PHP lint for `single.php` and `template-parts/single/article.php`.
- JS syntax checks for existing frontend scripts.
- JSON parse checks for package, theme, and manifest files.
- `npm run build` and copy compiled CSS fallback.
- `npm audit`.
- No-heavy Inter CSS regex check.
- HTTP check for a sample single post.
- Mobile overflow check for a sample single post.
- Desktop and mobile screenshots for single post.

## Validation Results

- PHP lint passed for `single.php` and `template-parts/single/article.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Single post HTTP check returned `200` and rendered article, share links, and related posts.
- Mobile overflow check passed for a sample single post with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-21-single-desktop.png`
  - `output/playwright/newsmu-phase-21-single-mobile.png`
