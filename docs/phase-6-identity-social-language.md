# Phase 6 - Identity, Social Links, And Language Switcher

Status: Implemented and locally validated

## Scope

- Menambahkan section Customizer `Site Identity`, `Social Links`, dan `Language Switcher` di panel NewsMu V2.
- Menambahkan kontrol identity untuk logo max height, tagline header, footer logo, dan footer description.
- Memperbaiki rendering custom logo agar tidak membuat nested anchor dari output default `the_custom_logo()`.
- Menambahkan social links resmi untuk Facebook, Instagram, X/Twitter, YouTube, TikTok, dan WhatsApp.
- Menambahkan language switcher sederhana untuk ID, EN, dan AR, termasuk optional flag image URL.
- Menampilkan social/language di topbar, mobile drawer, dan footer sesuai setting.
- Menambahkan Lucide inline SVG untuk ikon social dan language tanpa dependency CDN.
- Memperluas legacy migrator agar social links dan language links dari `newsmu_options` berpindah ke option V2.
- Menyinkronkan CSS source dan fallback dist untuk tampilan header/footer baru.

## Customizer Settings

### Site Identity

- `identity.logo_max_height`
- `identity.show_tagline`
- `identity.show_footer_logo`
- `identity.footer_description`

Logo utama dan site icon tetap memakai kontrol core WordPress (`custom_logo` dan `site_icon`) agar kompatibel dengan plugin, block editor, dan WordPress media workflow.

### Social Links

- `social.show_header`
- `social.show_mobile`
- `social.show_footer`
- `social.open_new_tab`
- `social.facebook_url`
- `social.instagram_url`
- `social.x_url`
- `social.youtube_url`
- `social.tiktok_url`
- `social.whatsapp_url`

### Language Switcher

- `language.enabled`
- `language.placement`
- `language.id_label`
- `language.id_url`
- `language.id_flag_url`
- `language.en_label`
- `language.en_url`
- `language.en_flag_url`
- `language.ar_label`
- `language.ar_url`
- `language.ar_flag_url`

## Legacy Mapping Added

| V1 Source | V2 Target |
| --- | --- |
| `scfacebook`, `sc1` | `social.facebook_url` |
| `scinstagram`, `sc2` | `social.instagram_url` |
| `sctwitter`, `sc3` | `social.x_url` |
| `scyoutube`, `sc4` | `social.youtube_url` |
| `sctiktok`, `sc5` | `social.tiktok_url` |
| Any social URL above | `social.show_header`, `social.show_mobile`, `social.show_footer` |
| `lang_id` | `language.id_url` |
| `flag_id_img` | `language.id_flag_url` |
| `lang_en` | `language.en_url` |
| `flag_en_img` | `language.en_flag_url` |
| `lang_ar` | `language.ar_url` |
| `flag_ar_img` | `language.ar_flag_url` |
| Any language URL/flag above | `language.enabled`, `language.placement` |

## Key Files

- `app/Customizer/SettingsRegistry.php`
- `app/Customizer/CustomizerServiceProvider.php`
- `app/Design/CssVariables.php`
- `app/Support/Icons.php`
- `app/Support/TemplateTags.php`
- `app/Migration/LegacyOptions.php`
- `template-parts/header/site-header.php`
- `template-parts/footer/site-footer.php`
- `assets/src/css/app.css`
- `assets/dist/css/app.css`
- `assets/src/js/customizer-preview.js`
- `assets/dist/js/customizer-preview.js`

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend JS and Customizer preview JS in source/dist.
- `theme.json` and `package.json` parsed successfully as JSON.
- WP-CLI activation test was not run because `wp` command is not available in this environment.
- Browser/admin QA was not run because there is no confirmed active local WordPress URL/theme activation in this environment.
