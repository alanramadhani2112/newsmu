# Phase 14 Homepage Customizer Controls

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Menambahkan kontrol Customizer untuk label ticker homepage.
- Menambahkan kontrol Customizer untuk judul ranking homepage.
- Menambahkan kontrol Customizer untuk jumlah category block homepage.
- Menambahkan kontrol Customizer untuk jumlah kategori fallback navigation.
- Menambahkan kontrol `layout.editorial_density` untuk rhythm spacing `comfortable`, `default`, dan `dense`.
- Menghubungkan kontrol baru ke `home-editorial.php`, header fallback nav, mobile drawer fallback, body class, dan CSS frontend.
- Memperbaiki selector live preview copyright footer setelah markup footer Phase 13 berubah.
- Mengunci pilihan font Customizer ke Inter/system dan membuat nilai lama `serif` fallback ke Inter.

## Key Files

- `app/Customizer/SettingsRegistry.php`
- `app/Design/BrandTokens.php`
- `app/Design/DesignServiceProvider.php`
- `template-parts/modules/home-editorial.php`
- `template-parts/header/site-header.php`
- `assets/src/css/app.css`
- `assets/src/js/customizer-preview.js`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `assets/dist/js/customizer-preview.js`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-14-homepage-customizer-controls.md`

## Decisions

- Kontrol density hanya mengubah rhythm spacing, bukan ukuran/weight font, agar tetap patuh no-heavy Inter rule.
- Font family frontend tetap Inter; Customizer tidak lagi menawarkan pilihan serif untuk body/heading.
- `homepage.fallback_nav_count` dipakai untuk desktop fallback category nav dan mobile drawer fallback agar fresh install tetap navigable.
- Homepage label/count tetap refresh-based, bukan live DOM replacement, karena perubahan tersebut mengubah query dan struktur module.
- Customizer preview copyright tetap `postMessage`, tetapi selector diperbarui ke `.nm-footer__legal span:first-child`.

## Validation

- PHP lint passed for changed PHP files.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- `package.json`, `theme.json`, and `assets/dist/manifest.json` parsed successfully as JSON.
- `npm run build` passed.
- `assets/dist/css/style.css` copied to fallback `assets/dist/css/app.css`.
- `npm audit` returned 0 vulnerabilities.
- No-heavy Inter CSS check returned no matches.
- `BrandTokens::fontStack( 'serif' )` now resolves to the Inter/system stack.
- New Customizer paths are registered in `SettingsRegistry`.
- `http://newsmu.test/` returned HTTP 200 and rendered `newsmu-v2-density-default`, `In The News`, and `Populer`.
- `http://newsmu.test/?p=7` returned HTTP 200.
- Playwright screenshots captured:
  - `output/playwright/newsmu-phase-14-home-customizer-desktop.png`
  - `output/playwright/newsmu-phase-14-home-customizer-mobile.png`
