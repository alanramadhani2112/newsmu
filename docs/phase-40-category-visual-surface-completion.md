# Phase 40 - Category Visual Surface Completion

Status: Implemented and locally validated

## Scope

- Meratakan visual identity kategori ke surface frontend yang belum tersambung.
- Menambahkan short label dan accent color pada archive discovery term chips.
- Menambahkan accent marker dan short label pada sidebar kanal.
- Mengganti fallback footer category list agar dapat membaca short label dan accent color.
- Menambahkan short label dan accent color pada fallback primary nav dan mobile drawer nav.
- Menjaga navigasi WordPress custom menu tetap aman; styling term hanya otomatis aktif untuk fallback category menus.

## Key Files

- `wp-content/themes/theme-newsmu-v.02/template-parts/components/archive-discovery.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/components/sidebar-editorial.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/footer/site-footer.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/header/site-header.php`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-40-category-visual-surface-completion.md`

## Implementation Decisions

- Archive discovery memakai short label agar chip tetap ringkas.
- Sidebar dan footer memakai marker kecil berbasis `--nm-term-accent`, bukan mengubah seluruh teks, supaya tetap tenang dan mudah dibaca.
- Footer category fallback diganti dari `wp_list_categories()` ke loop `get_categories()` agar tiap link dapat menerima style attribute term.
- Header fallback category nav memakai short label kategori. Custom WordPress menus tetap tidak dimodifikasi karena item menu bisa berasal dari page/custom URL.
- CSS hover/current nav memakai `--nm-term-accent` bila tersedia, lalu fallback ke brand primary.

## Validation

- PHP lint passed untuk file yang diubah.
- PHP lint passed untuk semua file PHP theme.
- PHP lint passed untuk semua file PHP plugin.
- `npm run build` passed.
- Dist CSS fallback `assets/dist/css/app.css` disinkronkan dari `style.css`.
- No-heavy Inter regex returned no matches.
- Runtime component render confirmed archive discovery, sidebar channels, footer category fallback, dan header fallback nav membaca short label/accent color.
- Homepage HTTP check returned clean tanpa fatal/warning/maintenance mode.
