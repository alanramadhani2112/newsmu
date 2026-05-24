# Phase 4 SEO And Ads Integrations

Status: Implemented and locally validated

## Purpose

Phase 4 menambahkan fondasi integrasi yang penting untuk theme berita: SEO plugin compatibility, breadcrumb rendering, fallback `NewsArticle` schema, dan Ads Manager dasar. Fase ini menjaga prinsip bahwa theme memberi fallback native, tetapi tidak menduplikasi output plugin SEO populer.

## Implemented

- Menambahkan SEO plugin detector untuk:
  - Yoast SEO
  - Rank Math
  - AIOSEO
  - SEOPress
- Menambahkan breadcrumb provider:
  - `auto`: memakai plugin SEO jika tersedia, fallback ke native.
  - `native`: memaksa breadcrumb native NewsMu.
  - `off`: mematikan breadcrumb.
- Menambahkan fallback `NewsArticle` schema:
  - aktif pada single post.
  - mode `auto` tidak output schema jika plugin SEO terdeteksi.
  - mode `fallback` memaksa output schema NewsMu.
  - mode `off` mematikan schema theme.
- Menambahkan `SeoServiceProvider` untuk output schema di `wp_head`.
- Menambahkan Ads Manager dasar:
  - global enable/disable.
  - sponsored label toggle.
  - slot content via Customizer textarea.
  - shortcode `[newsmu_ad slot="..."]`.
  - action `do_action( 'newsmu_v2_ad_slot', 'slot_name' )`.
- Menambahkan slot awal:
  - `header_leaderboard`
  - `homepage_after_hero`
  - `archive_infeed`
  - `single_before_content`
  - `single_before_related`
  - `footer_leaderboard`
- Menambahkan sanitizer HTML untuk slot ads:
  - user dengan `unfiltered_html` dapat menyimpan raw trusted ad HTML/script.
  - user tanpa capability tersebut dibatasi `wp_kses_post`.
- Menghubungkan breadcrumbs ke archive, search, dan single article.
- Menghubungkan ad slots ke header, footer, homepage, archive/search/index loop, dan single article.
- Menambahkan CSS untuk native/plugin breadcrumbs dan ad slot wrappers.

## Key Files

- `app/SEO/PluginDetector.php`
- `app/SEO/BreadcrumbProvider.php`
- `app/SEO/SchemaProvider.php`
- `app/SEO/SeoServiceProvider.php`
- `app/Ads/AdsManager.php`
- `app/Ads/AdsServiceProvider.php`
- `app/Kernel.php`
- `app/Customizer/SettingsRegistry.php`
- `app/Customizer/Sanitizers.php`
- `app/Customizer/CustomizerServiceProvider.php`
- `app/Support/TemplateTags.php`
- `template-parts/header/site-header.php`
- `template-parts/footer/site-footer.php`
- `template-parts/modules/home-editorial.php`
- `template-parts/single/article.php`
- `archive.php`
- `search.php`
- `index.php`
- `assets/src/css/app.css`
- `assets/dist/css/app.css`

## Implementation Decisions

- SEO plugin detection memakai feature detection defensif, bukan hard dependency.
- Schema fallback sengaja tidak berjalan saat plugin SEO terdeteksi pada mode `auto`, untuk mencegah duplicate structured data.
- Breadcrumb provider mencoba output plugin lebih dulu pada mode `auto`, lalu fallback native jika plugin tidak tersedia.
- Ads Manager phase ini belum menjadi UI slot manager penuh; slot content disimpan sebagai Customizer textarea.
- Raw ad script hanya aman untuk user dengan `unfiltered_html`.
- Slot kosong tidak dirender agar tidak menciptakan ruang kosong di frontend.
- Shortcode dan action disediakan agar slot bisa dipakai ulang oleh widget, Elementor HTML block, atau template custom.

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- `node --check` passed for frontend and Customizer JS files.
- `theme.json` parsed successfully as JSON.
- `package.json` parsed successfully as JSON.
- WP-CLI activation test was not run because the local `wp` command is unavailable.
- Browser QA and real plugin compatibility QA were not run because there is no confirmed active local WordPress URL/theme activation in this environment.
- Vite build was not run because `node_modules` is not installed in the theme directory; dist fallback assets were updated manually.

## Follow-Up

- Test with active Yoast SEO, Rank Math, AIOSEO, and SEOPress on a WordPress instance.
- Add visual Customizer controls for image/link ads.
- Add device targeting per ad slot.
- Add paragraph-based inline ad insertion for article bodies.
- Add cache/performance plugin compatibility guards.
- Add Elementor widgets or companion plugin integration for NewsMu modules and ad slots.
