# Phase 5 - Legacy Migration

Status: Implemented and locally validated

## Scope

- Memperluas legacy fallback `newsmu_options` menjadi mapping berbasis definisi.
- Menambahkan migrator V1 ke V2 dengan preview, status per field, dan kontrol overwrite.
- Menambahkan halaman admin `Appearance > NewsMu V2 Migration`.
- Menambahkan migrasi aman untuk opsi V2 yang target fiturnya sudah tersedia.
- Menambahkan migrasi media untuk logo dan site icon jika URL lama bisa dicocokkan ke attachment WordPress.
- Menampilkan daftar key legacy yang belum punya target V2 agar menjadi backlog rework berikutnya.

## Automatic Mapping

| V1 Source | V2 Target | Notes |
| --- | --- | --- |
| `primary_color`, `h_c1`, `h_c2` | `brand.color_scheme` | Diubah ke `custom` supaya warna lama aktif di CSS variables V2. |
| `primary_color`, `h_c1` | `brand.primary_color` | Sanitized sebagai hex color. |
| `h_c2` | `brand.secondary_color` | Sanitized sebagai hex color. |
| `m_hov`, `foot_link_hov` | `brand.accent_color` | Optional legacy fallback bila datanya ada. |
| `header_mode` | `layout.container_width` | `full` menjadi `1440`, selain itu `1180`. |
| `enable_sticky` | `header.sticky` | Sanitized sebagai boolean. |
| `single_layout` | `single.layout` | `right`, `left`, `full` dimapping ke layout V2. |
| `google_news_url` | `single.google_news_url` | Sanitized sebagai URL. |
| `copy_text` | `footer.copyright_text` | Sanitized sebagai text. |
| `ad_head`, `ad_foot` | `ads.enabled` | Aktif jika salah satu slot lama berisi konten. |
| `ad_head` | `ads.header_leaderboard` | Sanitized sebagai HTML sesuai capability user. |
| `ad_foot` | `ads.footer_leaderboard` | Sanitized sebagai HTML sesuai capability user. |
| `opt_lcp`, `enable_speed` | `performance.lazyload` | Boolean fallback untuk strategi lazy loading. |
| `logo_url`, `h_logo` | `theme_mod.custom_logo` | Hanya otomatis bila URL cocok dengan attachment ID. |
| `fav_url` | `core.site_icon` | Hanya otomatis bila URL cocok dengan attachment ID. |

## Admin Workflow

1. Buka `Appearance > NewsMu V2 Migration`.
2. Review tabel mapping:
   - `Ready`: bisa dimigrasikan.
   - `Preserved`: V2 sudah punya value dan tidak akan ditimpa.
   - `Will overwrite`: akan menimpa jika checkbox overwrite aktif.
   - `Manual`: data ditemukan, tapi butuh tindakan manual, biasanya URL media tidak cocok dengan attachment ID.
   - `No legacy data`: key lama tidak ditemukan.
3. Jalankan `Run Migration`.
4. Pakai opsi `Overwrite existing NewsMu V2 values` hanya ketika memang ingin mengganti konfigurasi V2 yang sudah disimpan.

## Legacy Keys Deferred

Key lama yang belum dimigrasikan otomatis tetap ditampilkan di halaman migrasi. Kategori yang sengaja ditunda:

- Social links dan language switcher: butuh desain Customizer V2 agar tidak sekadar memindahkan URL.
- Login page branding: sebaiknya menjadi modul admin branding terpisah.
- Security toggles seperti XML-RPC dan WP version hiding: sebaiknya dipindah ke plugin/security module, bukan theme display layer.
- Custom CSS: tidak otomatis dipindahkan karena CSS lama berisiko mematahkan layout V2.
- Footer micro styling lama: V2 perlu token footer resmi sebelum mapping detail.

## Key Files

- `app/Migration/LegacyOptions.php`
- `app/Migration/OptionsMigrator.php`
- `app/Migration/MigrationAdminPage.php`
- `app/Migration/MigrationServiceProvider.php`

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend and Customizer JS source files.
- `theme.json` and `package.json` parsed successfully as JSON.
- WP-CLI activation test was not run because `wp` command is not available in this environment.
- Browser/admin QA was not run because there is no confirmed active local WordPress URL/theme activation in this environment.
