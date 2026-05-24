# Phase 11 Archive, Category, And Search UI

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Menerapkan arah visual homepage ke archive, category, search, dan index loop.
- Menambahkan reusable `archive-header.php` untuk page title, eyebrow, meta count, breadcrumbs, dan description.
- Menambahkan `searchform.php` global dengan layout editorial, tombol Lucide search, dan label unik.
- Menambahkan section heading reusable sebelum daftar hasil archive/search.
- Menambahkan fallback sidebar editorial bila widget belum diisi: ranking list dan daftar kategori.
- Memperkuat CSS archive/search agar lebih flat, border-led, square, dan konsisten dengan no-heavy Inter rule.

## Key Files

- `archive.php`
- `category.php`
- `index.php`
- `search.php`
- `sidebar.php`
- `searchform.php`
- `template-parts/components/archive-header.php`
- `assets/src/css/app.css`
- `docs/newsmu-v2-ui-technical-spec.md`

## Decisions

- Archive header owns the page `h1`; post cards inside archive loops use `h2` even when the first card uses the `hero` variant.
- Search page now keeps the query in the editorial header and provides a reusable search form below it.
- Sidebar no longer disappears on fresh installs with empty widgets; it falls back to trending posts and active categories.
- Search form is global so header search, search page, and 404 share one controlled UI pattern.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- Category and search URLs returned HTTP 200.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-11-category-desktop.png`
  - `output/playwright/newsmu-phase-11-category-mobile.png`
  - `output/playwright/newsmu-phase-11-search-desktop.png`
  - `output/playwright/newsmu-phase-11-search-mobile.png`
