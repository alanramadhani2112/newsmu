# Phase 16 Sidebar And Widget Refinement

Status: Implemented and locally validated

Date: 2026-05-20

## Scope

- Merework fallback sidebar agar berisi ranking, latest posts, dan kategori dengan count.
- Menambahkan class state `.nm-sidebar--widgets` dan `.nm-sidebar--fallback`.
- Menambahkan latest-post fallback sidebar memakai existing post card `compact` variant.
- Mengganti fallback kategori dari `wp_list_categories()` mentah menjadi list custom dengan jumlah post.
- Memperkuat styling widget bawaan WordPress: lists, latest posts, latest comments, search, tag cloud, select, dan calendar.
- Menambahkan color override untuk dynamic footer widgets agar tetap cocok dengan dark footer.
- Menjaga semua widget tetap square, border-led, no shadow, dan no-heavy Inter.

## Key Files

- `sidebar.php`
- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-16-sidebar-widget-refinement.md`

## Decisions

- Fallback sidebar tetap memakai `ranking-list.php` untuk popular content agar tidak membuat komponen ranking baru.
- Latest fallback memakai post card component `compact`, bukan markup khusus yang bercabang.
- Category fallback dibuat custom agar count bisa punya span sendiri dan lebih mudah distyling.
- Widget bawaan WordPress distyling lewat `.nm-widget` supaya admin tetap bisa memakai block/widget standar.
- Footer widget overrides ditempatkan di area footer CSS supaya dynamic widgets tidak membawa warna terang ke dark footer.

## Validation

- PHP lint passed for `sidebar.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- Homepage, category, and single URLs returned HTTP 200.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-16-category-sidebar-desktop.png`
  - `output/playwright/newsmu-phase-16-single-sidebar-desktop.png`
  - `output/playwright/newsmu-phase-16-category-sidebar-mobile.png`
