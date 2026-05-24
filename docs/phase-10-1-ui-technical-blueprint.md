# Phase 10.1 UI Technical Blueprint Detail

Status: Documented

Date: 2026-05-19

## Scope

- Memperluas `docs/newsmu-v2-ui-technical-spec.md` agar lebih siap dipakai sebagai kontrak implementasi.
- Menambahkan traceability matrix dari design system ke file kode.
- Menambahkan blueprint API component untuk section heading, post card, news ticker, dan ranking list.
- Menambahkan page implementation blueprint untuk homepage, archive/category, search, single, page, 404, sidebar, dan footer.
- Menambahkan data/query contract, Customizer implementation contract, CSS/build governance, dan documentation update protocol.

## Key Files

- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
- `wp-content/themes/theme-newsmu-v.02/docs/phase-10-1-ui-technical-blueprint.md`

## Decisions

- Homepage tetap menjadi canonical UI source untuk halaman lain.
- Technical spec sekarang wajib menjawab: file owner, component API, page translation plan, query ownership, Customizer mapping, dan QA expectation.
- Customizer controls berikutnya diprioritaskan untuk label/count/density homepage sebelum UI archive/single diperluas.
- Plugin `newsmu-core` tetap optional; theme hanya membaca meta plugin jika tersedia dan harus punya fallback.

## Validation

- Documentation-only phase.
- Existing design system and UI technical spec references were audited before updating.
- Added sections preserve the current theme/plugin file ownership.
