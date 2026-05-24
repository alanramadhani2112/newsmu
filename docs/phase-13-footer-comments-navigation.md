# Phase 13 Footer, Comments, And Post Navigation

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Merework footer agar lebih terasa sebagai infrastruktur publikasi: dark editorial footer, green top rule, title kolom, dan daftar fallback.
- Menambahkan fallback footer untuk identity, pages/menu, kategori, dan post terbaru saat widget area belum diisi.
- Menambahkan reusable component `post-navigation.php` untuk artikel sebelumnya/berikutnya pada halaman single.
- Merework comments template menjadi section editorial dengan heading reusable, list komentar yang flat, form square, dan copy Bahasa Indonesia.
- Menambahkan Lucide `arrow-left` ke whitelist icon theme.
- Memperkuat CSS post navigation, comments, footer lists, dan responsive stacking tanpa rounded/card dashboard styling.
- Mengupdate UI technical spec agar footer, post navigation, dan comments menjadi kontrak implementasi.

## Key Files

- `template-parts/footer/site-footer.php`
- `template-parts/components/post-navigation.php`
- `template-parts/single/article.php`
- `comments.php`
- `app/Support/Icons.php`
- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-13-footer-comments-navigation.md`

## Decisions

- Footer tetap native/widget-friendly, tetapi fresh install tidak tampil kosong karena ada fallback pages, kategori, dan latest posts.
- Footer fallback latest posts memakai `PostQueryService::latest()` agar query module tetap konsisten dengan theme.
- Post navigation dibuat sebagai component template part karena pola ini bisa dipakai ulang atau diperluas untuk custom post type di fase berikutnya.
- Comments tidak memakai card terpisah; komentar dan form dibangun dengan border/divider agar selaras dengan homepage, archive, dan single article.
- Comment form copy dipaksa Bahasa Indonesia supaya tidak bergantung pada locale WordPress lokal.
- Empty previous/next slot tetap menjaga layout desktop, lalu disembunyikan saat mobile.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- `http://newsmu.test/` returned HTTP 200.
- `http://newsmu.test/?p=7` returned HTTP 200.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-13-single-desktop.png`
  - `output/playwright/newsmu-phase-13-single-mobile.png`
  - `output/playwright/newsmu-phase-13-single-mobile-full.png`
  - `output/playwright/newsmu-phase-13-home-footer-full.png`
