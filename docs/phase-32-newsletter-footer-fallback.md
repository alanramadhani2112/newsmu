# Phase 32 Newsletter Footer Fallback

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Menghubungkan footer NewsMu V2 ke renderer newsletter dari plugin NewsMu Core

## Scope

- Menjaga widget area `newsmu-footer-newsletter` sebagai prioritas utama.
- Menambahkan fallback render shortcode `[newsmu_newsletter source="footer" variant="footer"]` ketika widget area kosong dan NewsMu Core aktif.
- Memastikan footer newsletter tetap dikontrol oleh option `footer.show_newsletter`.

## Key Files

- `template-parts/footer/site-footer.php`
- `../plugins/newsmu-core/app/Engagement/NewsletterRenderer.php`

## Implementation Decisions

- Theme tidak menyimpan logic newsletter; theme hanya memanggil shortcode jika plugin menyediakannya.
- Widget manual dari admin tetap menang atas fallback agar tidak terjadi output ganda.
- Integrasi memakai `shortcode_exists()` sehingga theme tetap aman ketika NewsMu Core nonaktif.

## Validation Results

- PHP lint passed untuk `template-parts/footer/site-footer.php`.
- Homepage HTTP check returned clean tanpa `Fatal error`, `Parse error`, atau `Warning:`.
