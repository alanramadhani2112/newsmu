# Phase 12 Single Article UI

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Menerapkan visual vocabulary homepage/archive ke halaman single post.
- Memperkuat article header dengan top rule, title scale, metadata, dek, dan source attribution.
- Membaca meta sumber dari `newsmu-core`/demo importer tanpa membuat theme bergantung penuh ke plugin.
- Membuat editorial label dari `_newsmu_editorial_label` bisa menggantikan kicker kategori.
- Mengubah related posts agar memakai `section-heading.php` dan card variants yang sudah ada.
- Memperbaiki content typography: line-height baca, heading, blockquote, link, caption, dan spacing.
- Menjaga author box, Google News CTA, tags, dan related section tetap square, flat, dan border-led.

## Key Files

- `app/Support/TemplateTags.php`
- `template-parts/single/article.php`
- `assets/src/css/app.css`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-12-single-article-ui.md`

## Decisions

- `TemplateTags::sourceAttribution()` menjadi helper theme untuk membaca `_newsmu_source_name`, `_newsmu_source_url`, dan fallback `_newsmu_demo_source_url`.
- `TemplateTags::primaryCategoryLink()` sekarang memakai `_newsmu_editorial_label` sebagai kicker jika tersedia, lalu fallback ke kategori utama.
- Related posts tetap memakai `template-parts/posts/card.php`; tidak membuat card language baru.
- Article content dibuat lebih nyaman dibaca daripada homepage/archive, tetapi masih memakai token dan no-heavy Inter rule yang sama.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- Single post URL returned HTTP 200.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-12-single-desktop.png`
  - `output/playwright/newsmu-phase-12-single-mobile.png`
