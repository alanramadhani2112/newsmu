# Phase 45 - Homepage Channel And Ads Continuity

Status: Implemented and build/lint validated  
Date: 2026-05-22  
Scope: Homepage channel index and ad placement visual refinement

## Problem

Bagian bawah homepage perlu mengikuti bahasa visual header, hero, editor picks, flash feed, dan latest news. Channel index harus terasa sebagai indeks redaksi yang rapi, sementara slot iklan harus tetap terlihat jelas tanpa menjadi kotak yang mengganggu ritme membaca.

## Design Direction

- Channel index tetap editorial: summary kanal di kiri, daftar berita di kanan, dan divider halus.
- Jangan menambah wrapper card besar.
- Gunakan aksen hijau untuk kanal/active rhythm dan biru untuk struktur section.
- Slot iklan homepage dibuat lebih menyatu dengan surface editorial, tetapi tetap recognizable sebagai placement ads.
- Mobile harus tetap satu kolom dan tidak memunculkan horizontal overflow.

## Implementation

- Menambahkan scoped CSS untuk `.nm-channel-index`, `.nm-channel-row`, dan `.nm-card--channel-index`.
- Channel index diberi blue top rule dan border atas hijau tipis.
- Channel row memakai surface wash hijau tipis, divider biru/hijau rendah, dan summary yang lebih padat.
- Eyebrow kanal memakai green marker, bukan underline keras.
- Arrow kanal diberi micro movement saat hover/focus.
- Post pertama di setiap channel row diberi sedikit bobot visual melalui grid width dan title scale.
- Homepage ad slot diberi dashed green divider, subtle green/blue wash, dan ukuran billboard mobile/desktop yang lebih tenang.
- Image ads tetap memakai solid clean surface.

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
- `php -l template-parts/components/channel-index.php` passed.
- `php -l app/Ads/AdsManager.php` passed.
- No-heavy Inter regex returned no matches.

## Runtime Note

Visual browser screenshot still depends on the local WordPress/database service. The latest check still shows `http://newsmu.test/` refusing connection.

## Next Recommendation

Setelah homepage visual language lengkap, lanjutkan QA visual ketika local site hidup: desktop/mobile homepage screenshot, body horizontal overflow, dan component scan untuk header, hero, editor picks, latest, channel index, ads, footer.
