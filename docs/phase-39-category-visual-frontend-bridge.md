# Phase 39 - Category Visual Frontend Bridge

Status: Implemented and locally validated

## Scope

- Menghubungkan metadata visual kategori CP-15 ke komponen frontend theme.
- Menampilkan accent color kategori di archive header kategori.
- Menampilkan short label dan accent color kategori di topic rail.
- Menampilkan short label dan accent color kategori di channel index homepage.
- Menampilkan accent color kategori di kicker post card dan single post.
- Menjaga semua styling tetap melalui CSS variable `--nm-term-accent` agar markup tetap ringan dan reusable.

## Key Files

- `wp-content/themes/theme-newsmu-v.02/app/Support/TemplateTags.php`
- `wp-content/themes/theme-newsmu-v.02/archive.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/components/archive-header.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/components/topic-rail.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/components/channel-index.php`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-39-category-visual-frontend-bridge.md`

## Implementation Decisions

- Helper public `TemplateTags::termAccentColor()`, `termShortLabel()`, dan `termStyleAttribute()` menjadi satu pintu untuk membaca visual kategori.
- Komponen frontend menerima CSS variable inline, bukan class generated per kategori, supaya tidak perlu menulis CSS dinamis.
- Archive header hanya menerima visual kategori saat archive aktif adalah category archive.
- Topic rail memakai short label bila tersedia agar item rail tetap pendek dan scan-friendly.
- Channel index menambahkan eyebrow kecil per kanal, memakai short label kategori dan accent color.
- Kicker card/single tetap menampilkan nama kategori penuh, tetapi warnanya mengikuti accent kategori.

## Validation

- PHP lint passed untuk file yang diubah.
- PHP lint passed untuk semua file PHP theme.
- PHP lint passed untuk semua file PHP plugin.
- `npm run build` passed.
- Dist CSS fallback `assets/dist/css/app.css` disinkronkan dari `style.css`.
- No-heavy Inter regex returned no matches.
- Runtime component render confirmed archive header, topic rail, channel row, dan kicker membaca `--nm-term-accent`.
- Homepage HTTP check returned clean tanpa fatal/warning/maintenance mode.
