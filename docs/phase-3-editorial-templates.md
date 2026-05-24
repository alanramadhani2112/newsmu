# Phase 3 Editorial Templates

Status: Implemented and locally validated

## Purpose

Phase 3 mulai mengubah NewsMu V2 dari theme foundation menjadi theme berita/magazine yang usable. Fokusnya adalah query service reusable, homepage editorial modules, archive/search layouts, dan single article experience.

## Implemented

- Menambahkan `PostQueryService` untuk query post reusable:
  - latest posts
  - trending posts berbasis `comment_count` + date fallback
  - related posts berbasis kategori
  - category block source
- Menambahkan `TemplateTags` untuk:
  - reading time
  - primary category link
  - native/load-more pagination fallback
- Mengubah `front-page.php` agar membaca `homepage.mode`:
  - `modules`: render homepage editorial
  - `builder`: render page content untuk Elementor/builder
  - `latest`: render latest post list
- Menambahkan homepage editorial module:
  - news ticker
  - hero lead grid
  - latest news list
  - trending sidebar
  - category blocks
  - ads placeholder untuk `homepage_after_hero`
- Mengembangkan post card agar mendukung variant:
  - default
  - hero
  - compact
  - list
  - no-media fallback
- Menghubungkan `archive.layout` ke archive, search, dan index:
  - list
  - grid
  - hero-grid
- Menghubungkan `archive.pagination`:
  - native pagination
  - load-more fallback button berbasis next posts link
- Menghubungkan `single.layout`:
  - right sidebar
  - left sidebar
  - full width
- Mengembangkan single article:
  - category kicker
  - title/dek/meta editorial
  - reading time
  - featured media caption
  - tags
  - Google News CTA
  - author box
  - related posts
- Menambahkan responsive CSS untuk homepage, archive, cards, pagination, single article, author box, related posts, dan category blocks.
- Menyinkronkan source dan dist CSS agar theme tetap berjalan tanpa build step.

## Key Files

- `app/Query/PostQueryService.php`
- `app/Support/TemplateTags.php`
- `front-page.php`
- `index.php`
- `archive.php`
- `search.php`
- `single.php`
- `template-parts/modules/home-editorial.php`
- `template-parts/modules/home-foundation.php`
- `template-parts/posts/card.php`
- `template-parts/single/article.php`
- `assets/src/css/app.css`
- `assets/dist/css/app.css`

## Implementation Decisions

- Query homepage dan related posts dipusatkan di `PostQueryService` agar modul berikutnya tidak mengulang `WP_Query`.
- Trending phase awal memakai `comment_count` karena belum ada analytics/popularity table.
- Load-more mode belum AJAX; fallback memakai link WordPress agar tetap aksesibel dan aman.
- Homepage builder mode dipertahankan untuk Elementor Free/Pro compatibility.
- Hero grid mengikuti pola editorial magazine, tetapi markup, class, styling, dan behavior dibuat original.
- Ads system belum penuh; phase ini hanya menyiapkan placeholder slot ketika `ads.enabled` aktif.

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend and Customizer JS files.
- `theme.json` parsed successfully as JSON.
- `package.json` parsed successfully as JSON.
- WP-CLI activation test was not run because the local `wp` command is unavailable.
- Browser QA was not run because the theme has not been activated/served through a confirmed local WordPress URL in this environment.
- Vite build was not run because `node_modules` is not installed in the theme directory; dist fallback assets were updated manually.

## Follow-Up

- Add proper Ads Manager slots and rendering rules.
- Add SEO bridge, breadcrumb provider, and NewsArticle schema fallback.
- Add Elementor widgets or companion plugin decision.
- Add migration preview/import tool for legacy NewsMu V1 options and widget areas.
- Run browser QA after activating the theme in WordPress.
