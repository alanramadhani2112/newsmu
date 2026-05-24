# Phase 18 Homepage Tirto-Inspired Refinement

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Homepage editorial density and reusable components

## Scope

- Added reusable `topic-rail` component for issue/category links above the homepage flow.
- Added reusable `editor-picks` component for a bordered editor-pick strip.
- Added reusable `text-feed` component for dense flash/latest headlines.
- Refined homepage hero into a divider-led lead + side story grid.
- Added responsive behavior for the new homepage components.
- Added safer latest-post fallback so the homepage does not show an empty "No posts found" module on small demo datasets.
- Updated post card media loading so hero cards can load eager with high fetch priority.
- Tightened global container width against grid min-content overflow on mobile.
- Styled native single article share links that were introduced before this phase, so single posts do not expose unstyled share actions.

## Key Files

- `template-parts/modules/home-editorial.php`
- `template-parts/components/topic-rail.php`
- `template-parts/components/editor-picks.php`
- `template-parts/components/text-feed.php`
- `template-parts/posts/card.php`
- `assets/src/css/app.css`
- `docs/phase-18-homepage-tirto-refinement.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- The Tirto reference is translated into density and divider rhythm only. No Tirto code, classes, assets, fonts, or colors are copied.
- Homepage still uses existing `PostQueryService` and existing post card variants before adding new query logic.
- Topic rail receives supplied category terms/items and does not own a query.
- Editor picks reuse `template-parts/posts/card.php` with the `compact` variant.
- Flash news is text-first to increase scan density without adding visual clutter.
- Mobile editor picks become a contained horizontal rail; body-level horizontal overflow should not appear.
- Container width is viewport-based at the unlayered CSS level so nested grid items cannot force desktop-width overflow on mobile.
- Hero cards default to eager/high-priority media loading; non-hero cards stay lazy.
- Share links use square, border-led controls and local Lucide icons through `Icons::svg()`.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for existing frontend scripts.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS regex check returned no matches.
- Homepage returned HTTP 200 and rendered `nm-topic-rail`, `nm-editor-picks`, and `nm-text-feed`.
- Homepage no longer rendered "No posts found" in the latest section.
- Mobile overflow check passed with document/body `scrollWidth` equal to viewport width.
- Screenshots captured:
  - `output/playwright/newsmu-phase-18-home-desktop.png`
  - `output/playwright/newsmu-phase-18-home-mobile.png`
  - `output/playwright/newsmu-phase-18-single-share-desktop.png`
