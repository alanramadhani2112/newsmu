# Phase 35 Archive Discovery Polish

Status: Implemented and statically validated  
Date: 2026-05-21  
Scope: Meningkatkan discovery UX pada archive, category, tag, author, date, dan search pages

## Scope

- Menambahkan reusable component `archive-discovery`.
- Menampilkan total artikel/hasil, update terbaru, RSS feed, dan kanal/topik terkait.
- Menghubungkan category archive ke child categories, sibling categories, lalu fallback kategori teraktif.
- Menghubungkan tag archive ke tag terkait dari post hasil archive, lalu fallback kategori teraktif.
- Menghubungkan author/date archive ke panel discovery generik.
- Menghubungkan search page ke panel discovery dengan kanal populer.
- Menambahkan Lucide `rss` icon ke helper icon lokal.
- Menambahkan responsive CSS untuk desktop, tablet, dan mobile.
- Menambahkan archive discovery ke motion reveal target tanpa mengganggu `prefers-reduced-motion`.

## Key Files

- `archive.php`
- `search.php`
- `template-parts/components/archive-discovery.php`
- `app/Support/Icons.php`
- `assets/src/css/app.css`
- `assets/src/js/app.js`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `assets/dist/js/app.js`
- `assets/dist/manifest.json`

## Implementation Decisions

- Discovery panel dibuat sebagai component terpisah agar archive/search tetap tipis dan reusable.
- Panel tetap editorial, flat, square, dan border-led seperti homepage/single post.
- Tidak ada fake sorting/filter. Semua link mengarah ke archive/feed asli WordPress.
- Category discovery memprioritaskan child categories karena lebih berguna untuk kanal yang punya subkanal.
- Jika tidak ada child category, fallback ke sibling category agar pembaca tetap punya jalur eksplorasi.
- Search discovery memakai kanal populer untuk memperluas pencarian tanpa membuat query UI tambahan.
- No-heavy Inter rule tetap dijaga.

## Validation Results

- PHP lint passed untuk semua file PHP theme.
- `node --check` passed untuk source dan dist JS.
- `npm run build` passed.
- `npm audit --audit-level=moderate` returned 0 vulnerabilities.
- `assets/dist/manifest.json` parsed successfully.
- No-heavy Inter CSS regex returned no matches untuk source, build, dan fallback CSS.
- Isolated component render returned `archive discovery isolated render ok`.
- Runtime WordPress/browser validation pending karena local service masih unavailable:
  - `http://newsmu.test/` timed out/refused connection during validation.
  - Previous `wp-load.php` check returned `Error establishing a database connection`.
