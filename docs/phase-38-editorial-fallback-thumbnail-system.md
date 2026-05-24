# Phase 38 - Editorial Fallback Thumbnail System

Status: Implemented and locally validated

## Scope

- Menambahkan fallback thumbnail dinamis berbasis kanal/kategori untuk post tanpa featured image.
- Menambahkan pilihan style default thumbnail: Editorial Card atau Static Image.
- Menambahkan label brand fallback thumbnail yang bisa diatur dari dashboard plugin dan Customizer.
- Menjaga output fallback tetap berupa elemen `<img>` agar kompatibel dengan card, ticker, single article, Builder Kit, Elementor bridge, lazy loading, dan layout yang sudah ada.
- Menambahkan styling kecil agar fallback editorial terasa menyatu dengan sistem card NewsMu V2.

## Key Files

- `wp-content/themes/theme-newsmu-v.02/app/Support/TemplateTags.php`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/app/Customizer/SettingsRegistry.php`
- `wp-content/plugins/newsmu-core/app/Settings/SettingsSchema.php`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-38-editorial-fallback-thumbnail-system.md`

## Implementation Decisions

- Default style baru adalah `editorial`, sehingga post tanpa featured image langsung mendapat thumbnail fallback yang lebih editorial.
- Static image tetap tersedia untuk site owner yang ingin memakai satu gambar fallback tetap.
- SVG fallback dibuat sebagai data URI dalam `<img>` agar tidak perlu menulis file per post dan tetap kompatibel dengan markup existing.
- Palette fallback dipilih deterministik dari ID kategori utama agar kanal yang sama terasa konsisten.
- Generated SVG memakai Inter/Arial fallback, bobot maksimum 600, layout flat, square, dan border-led.
- Schema SEO tetap memakai `TemplateTags::defaultThumbnailUrl()` berbasis URL asset/static image, bukan data URI.

## Validation

- PHP lint passed untuk file yang diubah.
- PHP lint passed untuk semua file PHP theme.
- PHP lint passed untuk semua file PHP plugin.
- `npm run build` passed.
- Dist CSS fallback `assets/dist/css/app.css` disinkronkan dari `style.css`.
- No-heavy Inter regex returned no matches.
- Runtime fallback render check confirmed generated editorial SVG data URI for a post without featured image.
- Runtime static image mode check confirmed fallback can still use configured image URL.
- Homepage HTTP check returned clean tanpa fatal/warning/maintenance mode.
