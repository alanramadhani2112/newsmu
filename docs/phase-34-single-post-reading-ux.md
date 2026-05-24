# Phase 34 Single Post Reading UX

Status: Implemented and statically validated  
Date: 2026-05-21  
Scope: Meningkatkan UX membaca artikel single post NewsMu V2

## Scope

- Menambahkan reading progress bar non-intrusive pada single article.
- Menambahkan parser artikel berbasis `DOMDocument` untuk memberi anchor ID pada heading `h2` dan `h3`.
- Menambahkan table of contents otomatis jika artikel memiliki minimal dua heading.
- Menampilkan modified-date note saat artikel diperbarui setelah publish.
- Menjaga share links, source attribution, Google News CTA, author box, post navigation, related posts, dan ad slots tetap kompatibel.
- Menambahkan JavaScript reading progress yang ringan dan tidak mengubah UX membaca.
- Menambahkan Lucide `list` icon ke helper icon lokal.
- Menyinkronkan source CSS, build CSS, fallback CSS, dan JS dist.

## Key Files

- `app/Support/TemplateTags.php`
- `app/Support/Icons.php`
- `template-parts/single/article.php`
- `assets/src/css/app.css`
- `assets/src/js/app.js`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `assets/dist/js/app.js`
- `assets/dist/manifest.json`

## Implementation Decisions

- TOC memakai `DOMDocument`, bukan string splitting manual, agar heading ID dan output HTML lebih stabil.
- TOC hanya muncul bila artikel punya minimal dua heading supaya artikel pendek tidak diberi UI tambahan yang tidak perlu.
- Heading anchor memakai prefix post ID agar menghindari collision antar artikel.
- Reading progress memakai CSS custom property `--nm-reading-progress` yang diupdate saat scroll.
- Progress bar diletakkan sticky di dalam article agar tidak mengganggu header/nav utama.
- No-heavy Inter rule tetap dijaga; tidak ada `700`, `800`, `900`, `bold`, `bolder`, atau `100 900`.

## Validation Results

- PHP lint passed untuk semua file PHP theme.
- `node --check` passed untuk source dan dist JS.
- `npm run build` passed.
- `npm audit --audit-level=moderate` returned 0 vulnerabilities.
- `assets/dist/manifest.json` parsed successfully.
- No-heavy Inter CSS regex returned no matches untuk source, build, dan fallback CSS.
- Isolated helper check returned `article toc helper ok`.
- Runtime WordPress/browser validation pending karena local service sedang unavailable:
  - `http://newsmu.test/` refused connection.
  - `wp-load.php` returned `Error establishing a database connection`.
