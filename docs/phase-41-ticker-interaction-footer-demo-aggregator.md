# Phase 41 - Ticker Interaction, Footer Polish, Demo Content, Aggregator Plan

Status: Implemented and locally validated

## Scope

- Merapikan `In The News` agar menjadi carousel editorial dengan arrow controls, thumbnail di bawah headline, dan tanpa scrollbar visual.
- Menghaluskan interaksi buka/tutup untuk subscribe modal, mobile drawer, dan header search.
- Merapikan footer newsletter agar field nama, email, dan tombol sejajar pada desktop.
- Mengubah treatment logo Muhammadiyah di footer menjadi putih tanpa block container.
- Menjawab policy `Sumber` pada single post: hanya tampil untuk konten impor/agregasi, tidak tampil untuk artikel original NewsMu.
- Menambahkan 10 artikel demo original NewsMu sebagai pembanding konten impor dari Muhammadiyah/media afiliasi.
- Menyusun rencana awal aggregator ringan untuk fase plugin berikutnya.

## Implementation

### News Ticker Carousel

- Template `template-parts/components/news-ticker.php` sekarang memakai wrapper `data-nm-carousel`.
- Kontrol menggunakan Lucide `arrow-left` dan `arrow-right` lewat helper icon lokal.
- Viewport horizontal tetap dapat di-scroll secara programmatic, tetapi scrollbar browser disembunyikan.
- Thumbnail berada di bawah teks headline sehingga area ticker terasa seperti editorial teaser, bukan text marquee.
- Script carousel mengatur disabled state tombol `prev/next` sesuai posisi scroll.

### Smooth Interaction Shell

- `assets/src/js/app.js` memperkenalkan target animasi untuk:
  - `nm-header-search`
  - `nm-mobile-drawer`
  - `nm-subscribe-modal`
- Toggle sekarang memakai class `is-open` dan `is-closing` supaya CSS transition bisa berjalan sebelum elemen diberi `hidden`.
- Focus restore, focus trap, Escape close, backdrop close, dan body scroll lock tetap dipertahankan.
- Reduced motion tetap dihormati melalui `prefers-reduced-motion`.

### Footer Polish

- Footer newsletter memakai layout dua kolom: copy di kiri, form sejajar di kanan.
- Field nama, email, dan submit berada pada baseline yang sama di desktop.
- Pada mobile form kembali stack satu kolom untuk menjaga target sentuh.
- Logo Muhammadiyah di footer diberi white treatment via CSS filter dan tidak lagi duduk di block putih.

### Source Attribution Policy

- `TemplateTags::sourceAttribution()` membaca:
  - `_newsmu_source_name`
  - `_newsmu_source_url`
  - fallback `_newsmu_demo_source_name`
  - fallback `_newsmu_demo_source_url`
- Imported/aggregated content wajib punya source metadata agar transparan untuk pembaca.
- Original NewsMu content tidak memakai source metadata, sehingga blok `Sumber` tidak muncul.

### Original Demo Posts

- Tool CLI ditambahkan:
  - `tools/seed-original-demo-posts.php`
- Script membuat atau memperbarui 10 artikel original dengan kategori editorial:
  - Kabar Persyarikatan
  - Aisyiyah
  - Pendidikan
  - Kesehatan
  - Tarjih
  - Ekonomi
- Semua artikel original diberi meta `_newsmu_demo_content = original-newsmu`.
- Source meta dihapus dari artikel original agar berbeda jelas dari konten impor/agregasi.
- Beberapa artikel original ditandai breaking agar ticker punya cukup item untuk carousel.

## Key Files

- `wp-content/themes/theme-newsmu-v.02/template-parts/components/news-ticker.php`
- `wp-content/themes/theme-newsmu-v.02/assets/src/js/app.js`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/js/app.js`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/app/Support/TemplateTags.php`
- `wp-content/themes/theme-newsmu-v.02/tools/seed-original-demo-posts.php`
- `wp-content/plugins/newsmu-core/assets/frontend/css/newsletter.css`
- `docs/newsmu-v2-lightweight-aggregator-plan.md`

## Aggregator Direction

- Aggregator sebaiknya menjadi module di plugin `newsmu-core`, bukan di theme.
- Import utama memakai RSS/feed agar ringan, legal, dan stabil.
- Full-content scraping tidak menjadi default.
- Konten luar masuk sebagai post biasa dengan source metadata dan status review.
- Deduplication memakai source URL/hash.
- Publishing flow default: fetch -> normalize -> save draft/pending -> editor review -> publish.
- Frontend tetap ringan karena render menggunakan post WordPress lokal, bukan live remote fetch.

## Validation

- `php -l` passed untuk file yang diubah.
- PHP lint passed untuk 67 file theme.
- PHP lint passed untuk 26 file plugin.
- `node --check` passed untuk source dan dist `app.js`.
- `npm run build` passed.
- No-heavy Inter regex returned no matches.
- Seed original demo posts result: `created=0 updated=10` setelah rerun, total original demo post 10.
- Runtime source check:
  - `?p=7` menampilkan source `Muhammadiyah.or.id`.
  - `?p=56` tidak menampilkan blok `Sumber`.
- Browser QA:
  - ticker memiliki 5 item;
  - scrollbar ticker tersembunyi;
  - arrow next menggeser carousel;
  - tidak ada horizontal overflow desktop;
  - subscribe modal, search panel, dan drawer terbuka tanpa console error selain favicon 404 sementara.

## Screenshot Artifacts

- `output/playwright/phase37-home-desktop-carousel.png`
- `output/playwright/phase37-home-mobile.png`
- `output/playwright/phase37-subscribe-modal.png`
- `output/playwright/phase37-search-open.png`
- `output/playwright/phase37-drawer-open.png`
