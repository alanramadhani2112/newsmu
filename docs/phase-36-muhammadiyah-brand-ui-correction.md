# Phase 36 - Muhammadiyah Brand UI Correction

Status: Implemented and locally validated

## Scope

- Mengurangi tampilan homepage yang terlalu plain dan terlalu banyak kotak berat.
- Menggeser struktur visual dari dominasi hitam ke brand guideline Muhammadiyah: hijau `#01A54D`, biru `#2C368B`, dan aksen kuning `#FAED21`.
- Menjaga Inter tanpa heavy/bold style.
- Mempertahankan arah editorial flat, tetapi dengan rasa institusional Muhammadiyah yang lebih jelas.

## Design Decisions

- `ink` tidak lagi dipakai sebagai warna struktur utama; perannya dipersempit menjadi warna teks dan kontras editorial terbatas.
- Topbar, label kanal, ranking header, footer, dan CTA subscribe memakai biru/hijau Muhammadiyah.
- Border hitam pada ad placeholder, ranking, widget, menu, dan section diganti menjadi divider hijau/netral yang lebih ringan.
- Editor picks dan widget sidebar tidak lagi terasa seperti card besar; keduanya memakai divider/border-top.
- Background global memakai green-tinted neutral agar halaman tidak terasa dingin/abu-abu SaaS.

## Key Files

- `app/Design/BrandTokens.php`
- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `docs/phase-36-muhammadiyah-brand-ui-correction.md`
- `docs/newsmu-v2-design-system.md`

## Validation

- `npm run build` passed.
- PHP lint passed untuk `app/Design/BrandTokens.php`.
- No-heavy Inter regex returned no matches.
- Runtime homepage returned clean and rendered updated brand tokens.
- Browser QA confirmed primary `#01a54d`, secondary `#2c368b`, ink `#20304f`, blue topbar/menu label, green hero rule, and no horizontal overflow.
- Homepage screenshots generated:
  - `output/playwright/brand-pass-after-desktop-v2.png`
  - `output/playwright/brand-pass-after-mobile-v2.png`
