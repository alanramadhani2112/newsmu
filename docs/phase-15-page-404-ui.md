# Phase 15 Page And 404 UI

Status: Implemented and locally validated

Date: 2026-05-20

## Scope

- Menambahkan reusable component `template-parts/components/page-header.php`.
- Merework `page.php` agar memakai page header, content shell yang mengikuti single article rhythm, page links, dan optional comments.
- Merework `404.php` agar memakai page header, search form editorial, dan latest compact editorial links.
- Menambahkan CSS `.nm-page-header`, `.nm-page-shell`, `.nm-page-content`, `.nm-error-search`, dan `.nm-error-suggestions`.
- Menjaga page/404 tetap flat, square, border-led, dan mengikuti no-heavy Inter rule.
- Mengupdate UI technical spec agar page header dan page/404 shell menjadi kontrak implementasi.

## Key Files

- `page.php`
- `404.php`
- `template-parts/components/page-header.php`
- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-15-page-404-ui.md`

## Decisions

- Page header owns the visible `h1`; page content no longer repeats the title.
- Page body reuses `.entry-content` typography so static pages align with single article reading rhythm.
- 404 stays content-first: search form first, then latest posts, no decorative marketing hero.
- 404 latest links use existing post card component with `compact` variant.
- Breadcrumbs are shown on normal pages and disabled on 404.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- Page and 404 URLs returned HTTP 200/404 as expected.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-15-page-desktop.png`
  - `output/playwright/newsmu-phase-15-page-mobile.png`
  - `output/playwright/newsmu-phase-15-404-desktop.png`
  - `output/playwright/newsmu-phase-15-404-mobile.png`
