# Phase 9 Design System And Typography Hierarchy

Status: Implemented and locally validated

Date: 2026-05-19

## Scope

- Membuat dokumen desain sebagai landasan sebelum technical refinement berikutnya.
- Mengunci aturan typography Inter tanpa bold/heavy style.
- Mendefinisikan struktur visual header, footer, card, sidebar, icon, component, spacing, dan brand color.
- Menurunkan aturan no-heavy Inter ke CSS frontend.
- Menghapus Tailwind preflight dari CSS entry agar build output tidak membawa reset `strong/bolder` bawaan.

## Design Source

- `docs/newsmu-v2-design-system.md`

## Typography Decision

Inter tetap menjadi default font, tetapi tidak boleh dipakai dengan bobot berat.

Rules:

- Tidak memakai `font-weight: 700`, `800`, `900`, atau `bold` pada frontend.
- Maksimum weight adalah `600`.
- Body text memakai `400`.
- Metadata dan support labels memakai `500`.
- Headline dan masthead memakai `560-600`.
- `strong` dan `b` dirender maksimal `600`.

## Key Files

- `docs/newsmu-v2-design-system.md`
- `wp-content/themes/theme-newsmu-v.02/assets/src/css/app.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/style.css`
- `wp-content/themes/theme-newsmu-v.02/assets/dist/css/app.css`

## Validation

- CSS source no longer contains frontend `font-weight: 700`, `800`, `900`, or `bold`.
- Build output regenerated through Vite/Tailwind.
- Build output no longer contains `font-weight: 700`, `800`, `900`, `bold`, `bolder`, or `100 900`.
- Playwright screenshots captured:
  - `output/playwright/newsmu-home-phase-9-typography.png`
  - `output/playwright/newsmu-home-phase-9-typography-mobile.png`
