# Phase 2 Customizer Core

Status: Implemented and locally validated

## Purpose

Phase 2 mengubah fondasi Customizer dari sekadar panel awal menjadi pusat konfigurasi yang benar-benar memengaruhi tampilan theme. Fokus fase ini adalah brand token Muhammadiyah, header, footer, layout global, dan preview ringan di Customizer.

## Implemented

- Menambahkan `SettingsRegistry` sebagai daftar canonical section dan setting Customizer.
- Menambahkan sanitizer untuk checkbox, text, URL, color, select, dan number.
- Mengubah `CustomizerServiceProvider` agar registry-driven.
- Menambahkan transport `postMessage` untuk token visual yang aman di-live-preview.
- Menambahkan script `customizer-preview.js` untuk update CSS variables dan copyright tanpa reload penuh.
- Mengganti default brand token ke palet resmi Muhammadiyah dari brand guideline:
  - Primary: `#01a54d`
  - Secondary: `#2c3688`
  - Accent: `#faed21`
- Menyinkronkan token ke `theme.json`, editor CSS, frontend CSS variables, dan Customizer defaults.
- Menambahkan pilihan font stack untuk body, heading, dan Arabic content.
- Menambahkan body classes untuk scheme, header mode, sticky mode, homepage mode, dan footer columns.
- Menghubungkan opsi header ke template:
  - `header.layout`
  - `header.show_topbar`
  - `header.show_date`
  - `header.sticky`
  - `header.show_search`
  - `header.mobile_drawer`
- Menghubungkan opsi footer ke template:
  - `footer.columns`
  - `footer.show_newsletter`
  - `footer.copyright_text`
- Menambahkan mobile drawer, search dropdown, close action, Escape-to-close, focus target, dan scroll lock.
- Menambahkan responsive CSS untuk header variants, submenu dasar, search, mobile drawer, footer columns, dan widget footer.
- Menyinkronkan `assets/src` dan `assets/dist` agar theme tetap tampil tanpa build step.

## Key Files

- `app/Customizer/SettingsRegistry.php`
- `app/Customizer/CustomizerServiceProvider.php`
- `app/Customizer/Sanitizers.php`
- `app/Design/BrandTokens.php`
- `app/Design/CssVariables.php`
- `app/Design/DesignServiceProvider.php`
- `template-parts/header/site-header.php`
- `template-parts/footer/site-footer.php`
- `assets/src/css/app.css`
- `assets/dist/css/app.css`
- `assets/src/js/app.js`
- `assets/dist/js/app.js`
- `assets/src/js/customizer-preview.js`
- `assets/dist/js/customizer-preview.js`
- `theme.json`
- `vite.config.js`

## Implementation Decisions

- Opsi struktural seperti header layout dan drawer tetap memakai refresh agar markup WordPress tidak berada dalam state setengah berubah.
- Opsi visual seperti warna, font, radius, container width, dan copyright memakai `postMessage`.
- Header native tetap menjadi default; Elementor location support masih opsional melalui integration provider.
- Footer newsletter hanya dirender jika opsi aktif dan widget area `newsmu-footer-newsletter` berisi widget.
- Fallback CSS di `assets/dist` tetap dipertahankan supaya theme bisa dipakai sebelum pipeline Vite/Tailwind dijalankan.
- Reference Soledad/JNews tetap hanya dipakai sebagai benchmark UX; implementasi markup, class, CSS, dan JS dibuat original.

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend and Customizer JS files.
- `theme.json` parsed successfully as JSON.
- `package.json` parsed successfully as JSON.
- WP-CLI activation test was not run because the local `wp` command is unavailable.
- Vite build was not run because `node_modules` is not installed in the theme directory; dist fallback assets were updated manually.

## Follow-Up

- Build Milestone 3 editorial templates: homepage modules, archive layouts, and single article UX.
- Add query services before adding complex homepage/trending/related post queries.
- Add SEO bridge, breadcrumb fallback, and schema fallback in the integration phase.
- Add browser QA after the theme is activated in the local WordPress instance.
