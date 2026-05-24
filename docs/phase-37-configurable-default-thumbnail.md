# Phase 37 - Configurable Default Thumbnail

Status: Implemented and locally validated

## Scope

- Membuat default post thumbnail bisa diatur dari dashboard plugin NewsMu Core.
- Membuat default post thumbnail bisa diatur dari WordPress Customizer.
- Menghubungkan helper theme agar membaca opsi `identity.default_thumbnail_image_url` sebelum memakai asset bawaan.
- Menjaga fallback asset bawaan tetap aktif ketika admin belum mengisi gambar custom.
- Menambahkan media/image picker untuk field default thumbnail pada dashboard plugin dan Customizer.

## Key Files

- `wp-content/plugins/newsmu-core/app/Settings/SettingsSchema.php`
- `wp-content/plugins/newsmu-core/app/Settings/ThemeOptionsRepository.php`
- `wp-content/themes/theme-newsmu-v.02/app/Customizer/SettingsRegistry.php`
- `wp-content/themes/theme-newsmu-v.02/app/Customizer/CustomizerServiceProvider.php`
- `wp-content/themes/theme-newsmu-v.02/app/Support/TemplateTags.php`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-37-configurable-default-thumbnail.md`

## Implementation Decisions

- Option path memakai `identity.default_thumbnail_image_url` agar dashboard plugin, Customizer, template card, single post, schema, dan Builder Kit memakai sumber yang sama.
- Default value tetap memakai asset packaged `assets/images/defaults/default-post-thumbnail.png` supaya theme langsung rapi setelah aktif.
- Plugin dashboard memakai field URL dengan preview dan WordPress media picker melalui nama field `image_url`.
- Customizer memakai `WP_Customize_Image_Control` agar admin bisa memilih/upload gambar tanpa menyalin URL manual.
- Repository option plugin membaca key direct dan nested agar nilai dari Customizer tetap terlihat di dashboard plugin.
- Saat dashboard plugin menyimpan field, direct key lama dengan path yang sama dihapus agar nested value terbaru menjadi source of truth.
- Helper `TemplateTags::defaultThumbnailUrl()` tetap menyediakan filter `newsmu_v2_default_thumbnail_url` untuk integrasi lanjutan.

## Validation

- PHP lint passed untuk semua file PHP theme.
- PHP lint passed untuk semua file PHP plugin.
- `npm run build` passed.
- Dist CSS fallback `assets/dist/css/app.css` disinkronkan dari `style.css`.
- No-heavy Inter regex returned no matches.
- Runtime helper check returned configured default thumbnail URL.
- Homepage HTTP check returned clean tanpa fatal/warning/maintenance mode.
