# Phase 7 - Demo Content Importer And Editorial Categories

Status: Implemented, imported locally, and validated

## Scope

- Menambahkan importer demo content berbasis feed resmi `https://muhammadiyah.or.id/feed/`.
- Menambahkan halaman admin `Appearance > NewsMu Demo Content`.
- Membuat kategori editorial awal untuk kebutuhan homepage news/magazine.
- Mengimpor 10 post terbaru dari feed resmi Muhammadiyah sebagai demo lokal.
- Menyimpan attribution source URL pada post meta `_newsmu_demo_source_url`.
- Mengisi konten demo hanya dengan excerpt dan link ke artikel asli, bukan full article.
- Membuat featured image lokal berbasis visual brand agar homepage tidak terlihat kosong.
- Mengubah default post `Hello world!` menjadi draft jika masih berupa konten bawaan WordPress.

## Admin Workflow

1. Buka `Appearance > NewsMu Demo Content`.
2. Klik `Import Demo Posts`.
3. Importer akan:
   - mengambil feed resmi Muhammadiyah,
   - membuat kategori dasar bila belum ada,
   - membuat atau memperbarui post berdasarkan source URL,
   - membuat featured image lokal,
   - menonaktifkan default `Hello world!` bila belum diedit.

## Editorial Categories

- `Kabar Persyarikatan`
- `Pendidikan`
- `Kesehatan`
- `Tarjih`
- `Aisyiyah`
- `Ekonomi`

Mapping kategori memakai kombinasi kategori dari feed dan keyword judul. Contoh: `TK ABA`, `PTMA`, dan `kampus` masuk `Pendidikan`; `RS`, `Rumah Sakit`, dan `sehat` masuk `Kesehatan`; `Puasa`, `Arafah`, dan `Zulhijah` masuk `Tarjih`; `UMKM`, `syariah`, dan `perbankan` masuk `Ekonomi`.

## Local Import Result

Run date: 2026-05-19

- Created on first run: 10 posts
- Updated on second normalization run: 10 posts
- Skipped: 0 posts
- Published posts after import: 10
- Draft posts after import: 1 (`Hello world!`)
- Generated local featured images under `wp-content/uploads/newsmu-demo/`

Imported categories with post count:

- `Aisyiyah`: 5
- `Pendidikan`: 2
- `Kesehatan`: 1
- `Tarjih`: 1
- `Ekonomi`: 1
- `Kabar Persyarikatan`: 0 base category, ready for future feed items

## Content Policy

The importer intentionally stores excerpt-level demo content plus attribution link to the original article. It does not copy full article bodies from the source site. This keeps the demo useful for layout testing while respecting editorial ownership.

## Key Files

- `app/DemoContent/OfficialFeedImporter.php`
- `app/DemoContent/DemoContentAdminPage.php`
- `app/DemoContent/DemoContentServiceProvider.php`
- `app/Kernel.php`

## Validation

- PHP lint passed for all PHP files in `theme-newsmu-v.02`.
- JS syntax checks passed for source and dist scripts.
- `theme.json` and `package.json` parsed successfully as JSON.
- Local import executed through WordPress bootstrap with `WP_CLI` defined.
- `http://newsmu.test/` returned HTTP 200 after import.
- Browser automation screenshot was not run because the local Node environment does not have the `playwright` package installed.
