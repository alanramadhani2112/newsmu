# Phase 43 - Homepage Lead Bridge

Status: Implemented, build/lint validated, runtime screenshot blocked by local database  
Date: 2026-05-22  
Scope: Homepage hero and lead story cohesion after header refinement

## Problem

Setelah header dibuat lebih menyatu, area hero homepage masih terasa seperti section yang berdiri sendiri. Lead story, side stories, dan ranking populer masih memakai jarak serta border yang cukup kaku sehingga transisi dari topic/ticker news band ke konten utama belum terasa halus.

## Design Direction

- Lead section menjadi jembatan visual dari header/news band ke isi homepage.
- Tetap editorial dan content-first, bukan card-heavy.
- Brand Muhammadiyah masuk lewat surface wash hijau-biru tipis, bukan background besar.
- Hero memakai satu green structural rule sebagai entry point utama.
- Side stories dan ranking memakai divider yang lebih halus agar tidak terasa seperti kotak terpisah.

## Implementation

- Menambahkan subtle green wash pada `nm-page--front`.
- Merapikan grid `nm-home-hero` menjadi lead, side stories, dan ranking dengan gap yang lebih natural.
- Mengganti border hero penuh menjadi inset green rule dan bottom divider.
- Merapikan hero media dengan border hijau sangat tipis dan body text yang lebih lapang.
- Side stories memakai thumbnail square kecil di desktop untuk rhythm editorial yang padat.
- Home ranking populer dibuat lebih ringan: transparent/tinted surface, heading dengan green rule, dan list berbasis divider.
- Menambahkan responsive override untuk tablet dan mobile agar hero tetap satu kolom tanpa horizontal overflow.

## Key Files

- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/newsmu-v2-design-system.md`
- `docs/newsmu-v2-technical-design.md`
- `docs/newsmu-v2-implementation-log.md`

## Validation

- `npm run build` passed.
- Dist CSS copied from `style.css` to `app.css`.
- `node --check assets/dist/js/app.js` passed.
- `php -l template-parts/modules/home-editorial.php` passed.
- No-heavy Inter regex returned no matches.
- Runtime screenshot blocked because `http://newsmu.test/` refused connection and PHP built-in server reached WordPress but failed at database connection.

## Next Recommendation

Setelah local WordPress/database aktif kembali, ambil screenshot desktop/mobile untuk QA visual. Jika hasil hero sudah cocok, lanjutkan pass yang sama ke editor picks dan latest section agar ritme homepage sepenuhnya konsisten.
