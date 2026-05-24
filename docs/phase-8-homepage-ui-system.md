# Phase 8 Homepage UI System Rework

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Memfokuskan rework frontend pada homepage sebagai sumber gaya untuk category, archive, single post, dan halaman lain.
- Mengubah header menjadi pola editorial magazine: topbar, masthead brand tengah, menu row, search action, dan fallback category nav jika menu WordPress belum di-assign.
- Mengubah homepage ke layout Times Magazine inspired: In The News ticker, hero lead, side story stack, ranking/trending panel, latest grid, dan category rails.
- Mengurangi gaya rounded/card dashboard. Komponen homepage dibuat flat, tajam, border-led, dan lebih dekat ke pola editorial news site.
- Menambahkan reusable template components:
  - `template-parts/components/section-heading.php`
  - `template-parts/components/news-ticker.php`
  - `template-parts/components/ranking-list.php`
- Membuat plugin pendamping `newsmu-core` untuk metadata editorial dan fondasi integrasi builder.
- Mengubah Tailwind/Vite ke setup Tailwind v4 dengan `@tailwindcss/vite`, `@import "tailwindcss"`, dan `@source` untuk file WordPress.
- Memastikan Inter tetap menjadi font default dan Lucide tetap dipakai melalui inline SVG helper.

## Key Files

- `front-page.php`
- `template-parts/header/site-header.php`
- `template-parts/modules/home-editorial.php`
- `template-parts/components/section-heading.php`
- `template-parts/components/news-ticker.php`
- `template-parts/components/ranking-list.php`
- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `vite.config.js`
- `package.json`
- `package-lock.json`
- `wp-content/plugins/newsmu-core/newsmu-core.php`
- `wp-content/plugins/newsmu-core/app/Content/EditorialMeta.php`
- `wp-content/plugins/newsmu-core/app/Admin/AdminPage.php`
- `wp-content/plugins/newsmu-core/app/Integrations/ElementorBridge.php`

## UI Decisions

- Homepage menjadi canonical UI direction sebelum category/single/archive di-polish.
- Header tidak lagi terasa seperti app toolbar; brand diberi masthead area yang kuat, lalu navigasi dipisah ke menu row.
- Jika belum ada menu di Appearance > Menus, header menampilkan kategori aktif sebagai fallback agar site tetap terlihat seperti portal berita.
- Post card homepage tidak lagi memakai radius besar. Border, spacing, dan hierarchy dipakai untuk membentuk ritme editorial.
- Ranking panel memakai box square dengan header gelap, nomor hijau Muhammadiyah, dan list dense.
- Mobile homepage mempertahankan compact story rows agar pembaca tidak harus melewati gambar penuh berulang-ulang.
- Link underline dari global styles WordPress dioverride khusus area theme agar headline tidak terlihat seperti default browser link.

## Companion Plugin Decisions

- `newsmu-core` dibuat sebagai plugin pendamping, bukan dependency keras theme.
- Data editorial yang harus portable ditempatkan di plugin:
  - `_newsmu_source_url`
  - `_newsmu_demo_source_url`
  - `_newsmu_source_name`
  - `_newsmu_editorial_label`
  - `_newsmu_is_featured`
- Plugin menambahkan meta box post editor dan expose meta melalui REST API.
- Plugin menambahkan admin page ringan di Settings > NewsMu Core.
- Plugin menambahkan Elementor category hook sebagai fondasi widget NewsMu berikutnya.

## Tailwind/Vite Decisions

- Referensi official: `https://tailwindcss.com/docs/installation/using-vite`.
- CSS entry memakai `@import "tailwindcss";`.
- WordPress PHP/JS source dihubungkan memakai `@source`.
- Vite memakai `@tailwindcss/vite`.
- `base: './'` dipakai agar generated font URL relatif terhadap CSS dist WordPress.
- `manifest: 'manifest.json'` dipakai agar existing `Manifest.php` tetap bisa membaca `assets/dist/manifest.json`.
- Vite dinaikkan ke `^8.0.13` setelah `npm audit` menemukan vulnerability dev-server pada versi lama.

## Validation

- `npm install` completed.
- `npm run build` passed with Tailwind v4 and Vite 8.
- `npm audit` returned 0 vulnerabilities.
- PHP lint passed for all theme and `newsmu-core` plugin PHP files.
- JS syntax checks passed for source and dist scripts.
- JSON parse passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `newsmu-core` activated locally through WordPress bootstrap.
- Active theme confirmed as `theme-newsmu-v.02`.
- `http://newsmu.test/` returned HTTP 200.
- Homepage HTML contains `nm-masthead`, `nm-menu-bar`, `nm-news-ticker`, `nm-home-hero--with-rank`, `nm-ranking`, `css/style.css`, and `Inter`.
- Playwright screenshots captured:
  - `output/playwright/newsmu-home-phase-8-final.png`
  - `output/playwright/newsmu-home-phase-8-mobile-final.png`

## Follow-Up

- Apply the same homepage UI vocabulary to archive/category templates.
- Rework single article after homepage direction is approved.
- Move richer newsroom features into `newsmu-core`: editorial picks, source display, Elementor widgets, REST query helpers, and migration from demo source meta to canonical source meta.
- Add Customizer controls for homepage density, ticker label, ranking title, and category fallback count.
