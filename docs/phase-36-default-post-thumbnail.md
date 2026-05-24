# Phase 36 - Default Post Thumbnail Fallback

Status: Implemented and runtime validated

## Scope

- Generate default post thumbnail branded NewsMu/Muhammadiyah.
- Menambahkan helper `TemplateTags::defaultThumbnailUrl()` dan `TemplateTags::postThumbnail()`.
- Mengganti behavior card post: post tanpa featured image tetap memiliki visual fallback, bukan layout kosong.
- Menghubungkan fallback thumbnail ke news ticker.
- Menghubungkan fallback thumbnail ke single post hero media.
- Menggunakan fallback image untuk NewsArticle schema saat post belum memiliki featured image.
- Menghubungkan Builder Kit `[newsmu_posts]` ke fallback thumbnail theme.

## Key Files

- `wp-content/themes/theme-newsmu-v.02/assets/images/defaults/default-post-thumbnail.png`
- `wp-content/themes/theme-newsmu-v.02/app/Support/TemplateTags.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/posts/card.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/components/news-ticker.php`
- `wp-content/themes/theme-newsmu-v.02/template-parts/single/article.php`
- `wp-content/themes/theme-newsmu-v.02/app/SEO/SchemaProvider.php`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`
- `wp-content/plugins/newsmu-core/app/Frontend/BuilderShortcodes.php`

## Implementation Decisions

- Default thumbnail dibuat sebagai PNG 1200x675 agar aman untuk card, hero, ticker, schema, dan social preview.
- Fallback dipusatkan di helper theme agar semua template memakai asset yang sama.
- Card tidak lagi memakai `nm-card--no-media` saat tidak ada featured image; sebagai gantinya memakai `nm-card--fallback-media`.
- Builder Kit memakai helper theme bila theme NewsMu V2 aktif, sehingga shortcode dan Elementor output ikut bersih.
- Schema fallback memakai URL default thumbnail supaya artikel tanpa featured image tetap punya `image` di NewsArticle schema.

## Validation

- PHP lint passed untuk semua file PHP theme.
- PHP lint passed untuk semua file PHP plugin.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `node --check` passed untuk source dan dist JS.
- No-heavy Inter regex returned no matches untuk source, build, dan fallback CSS.
- Runtime helper check returned `default thumbnail url ok`.
- Runtime fallback markup check returned `fallback thumbnail html ok`.
- Homepage HTTP check returned clean tanpa `Fatal error`, `Parse error`, `Warning:`, critical error, atau maintenance mode.
