# Phase 42 - Header Cohesion UI

Status: Implemented and locally validated  
Date: 2026-05-22  
Scope: Visual cohesion for the primary header area

## Problem

Header sebelumnya terasa seperti beberapa section yang berdiri sendiri: topbar, masthead, nav, topic rail, dan `In The News` punya warna serta jarak yang tidak saling mengikat. Akibatnya area utama halaman kehilangan rasa editorial dan brand Muhammadiyah belum terasa cukup kuat.

## Design Direction

- Jadikan header sebagai satu editorial masthead, bukan kumpulan toolbar.
- Pakai biru Muhammadiyah untuk lapisan institusional paling atas.
- Pakai hijau Muhammadiyah sebagai structural rule yang mengikat masthead, nav, topic rail, dan ticker.
- Hindari blok hitam/rounded card yang terasa generik.
- Biarkan layout tetap padat seperti portal berita, tetapi dengan divider dan surface wash yang lebih halus.
- Topik dan `In The News` diperlakukan sebagai satu news band yang berada di bawah nav, bukan dua komponen terpisah.

## UI Decisions

- Topbar memakai blue institutional gradient agar utility, tanggal, dan language gateway terasa sebagai satu lapisan resmi.
- Masthead memakai surface putih dengan wash hijau-biru tipis agar logo/brand tetap dominan tanpa terasa polos.
- Menu bar ditempel ke masthead dengan border hijau tegas sebagai garis editorial utama.
- Label `Kanal` diganti dari hard block menjadi tinted blue surface supaya tidak terasa seperti tombol dekoratif.
- Nav, topic rail, dan ticker disetel tanpa scrollbar visual untuk menjaga kesan bersih.
- Topic rail dan `In The News` disambungkan memakai border/surface yang sama.
- Mobile ticker menampilkan satu item penuh per slide agar headline dan thumbnail tidak saling bertabrakan.

## Technical Files

- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/newsmu-v2-design-system.md`
- `docs/newsmu-v2-technical-design.md`
- `docs/newsmu-v2-implementation-log.md`

## Validation

- `npm run build` passed.
- `php -l template-parts/header/site-header.php` passed.
- `node --check assets/dist/js/app.js` passed.
- No-heavy Inter regex returned no matches.
- Browser QA confirmed no horizontal overflow on homepage.
- Topic/ticker visual scrollbar hidden on desktop and mobile.
- Console clean on homepage.

## Screenshots

- `output/playwright/header-cohesion-pass-desktop-v2.png`
- `output/playwright/header-cohesion-pass-mobile-v2.png`

## Next Recommendation

Header sudah lebih menyatu, tetapi fase berikutnya sebaiknya merapikan hero/homepage lead section agar ritmenya mengikuti bahasa visual header: lebih editorial, lebih brand-aware, dan lebih sedikit framed container yang terasa seperti dashboard.
