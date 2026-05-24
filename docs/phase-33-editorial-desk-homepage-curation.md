# Phase 33 Editorial Desk Homepage Curation

Status: Implemented and locally validated  
Date: 2026-05-21  
Scope: Menghubungkan homepage NewsMu V2 ke curated data dari NewsMu Core Editorial Desk

## Scope

- Menambahkan query helper untuk post curated by IDs.
- Menambahkan query helper untuk featured, editor picks, breaking/ticker, dan category blocks by IDs.
- Mengubah homepage module agar membaca `editorial_desk.*` dari `newsmu_v2_options`.
- Menjaga fallback otomatis untuk semua slot jika curated data kosong atau post tidak publish.

## Key Files

- `app/Query/PostQueryService.php`
- `template-parts/modules/home-editorial.php`
- `../../plugins/newsmu-core/app/Admin/EditorialDeskPage.php`
- `../../plugins/newsmu-core/app/Content/EditorialMeta.php`

## Implementation Decisions

- Theme tetap tidak bergantung keras pada plugin; ia hanya membaca option contract yang sama.
- Manual lead story dan hero side stories digabung ke struktur `featured_posts` supaya markup homepage tidak berubah.
- Ticker memakai manual IDs, lalu `_newsmu_is_breaking`, lalu latest posts.
- Editor picks memakai manual IDs, lalu `_newsmu_is_editor_pick`, lalu latest posts.
- Category rail dan channel index memakai manual category IDs, lalu kategori teraktif.

## Validation Results

- PHP lint passed untuk file theme yang berubah.
- Runtime query helper check returned `curation query helpers ok`.
- Temporary option render test returned `curated homepage render ok` dan mengembalikan option lama setelah test.
- Homepage HTTP check returned clean tanpa `Fatal error`, `Parse error`, `Warning:`, atau critical error.
