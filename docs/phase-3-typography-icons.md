# Phase 3 Typography And Icon Adjustment

Status: Implemented and locally validated

## Purpose

Adjustment ini menyesuaikan keputusan visual setelah Milestone 3: font default theme diganti ke Inter/system stack, dan icon system dipindahkan ke Lucide SVG.

## Implemented

- Mengubah `system` font stack menjadi `"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif`.
- Mengubah default body font dan heading font ke `system`, sehingga Inter menjadi default untuk body, headline, card title, section title, dan single article title.
- Menyinkronkan font Inter ke:
  - `BrandTokens`
  - `CssVariables`
  - Customizer defaults
  - Customizer live preview
  - `theme.json`
  - editor CSS fallback
- Menambahkan `NewsMuV2\Support\Icons` sebagai helper inline SVG untuk subset Lucide icons.
- Mengganti ikon manual CSS di header dengan Lucide:
  - `menu`
  - `search`
  - `x`
- Menambahkan Lucide icons pada post metadata, category kicker, Google News CTA, author CTA, section links, dan load-more fallback.
- Menghapus styling pseudo-element manual untuk ikon search/menu/close agar tidak bentrok dengan SVG Lucide.

## Source Reference

- Lucide icon library: https://lucide.dev/icons/

## Key Files

- `app/Design/BrandTokens.php`
- `app/Design/CssVariables.php`
- `app/Customizer/SettingsRegistry.php`
- `app/Support/Icons.php`
- `app/Support/TemplateTags.php`
- `template-parts/header/site-header.php`
- `template-parts/posts/card.php`
- `template-parts/single/article.php`
- `template-parts/modules/home-editorial.php`
- `assets/src/css/app.css`
- `assets/dist/css/app.css`
- `assets/src/js/customizer-preview.js`
- `assets/dist/js/customizer-preview.js`
- `theme.json`
- `assets/dist/css/editor.css`

## Implementation Decisions

- Lucide dipakai sebagai inline SVG helper agar tidak bergantung CDN atau runtime JavaScript tambahan.
- Hanya subset icon yang dipakai theme saat ini yang dimasukkan ke helper.
- Inter tidak diload dari CDN pada adjustment ini; stack disiapkan untuk local/system Inter dan fallback system font. Font bundling lokal bisa ditambahkan pada performance phase.

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend and Customizer JS files.
- `theme.json` parsed successfully as JSON.
- `package.json` parsed successfully as JSON.
