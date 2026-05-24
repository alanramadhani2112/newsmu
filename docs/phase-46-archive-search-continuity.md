# Phase 46 - Archive And Search Continuity

Status: Implemented and build/lint validated  
Date: 2026-05-22  
Scope: Archive/category/tag/search visual alignment with the completed homepage system

## Problem

Homepage sudah memiliki bahasa visual yang lebih matang, tetapi archive/category/search masih memakai beberapa framed panels dan border keras. Halaman kategori dan pencarian perlu terasa sebagai turunan langsung dari homepage: editorial, brand-aware, padat, dan mudah dipindai.

## Design Direction

- Archive/search mewarisi ritme homepage: green structural rule, blue institutional accents, subtle green/blue wash, dan divider-led layout.
- Header archive bukan card/panel, melainkan editorial page masthead.
- Discovery dan search refinement harus informatif tanpa terasa seperti dashboard widget.
- Spotlight, search lead, dan result index memakai media border halus serta title color yang konsisten.
- Ads archive/search menjadi separator editorial, bukan box iklan berat.

## Implementation

- Menambahkan CSS continuity layer untuk `.nm-archive`, `.nm-archive-header`, `.nm-archive-discovery`, `.nm-search-brief`, `.nm-archive-spotlight`, `.nm-search-lead`, `.nm-archive__posts`, dan `.nm-ad-slot--archive`.
- Archive header diberi green top rule via inset shadow dan background wash tipis.
- Archive eyebrow memakai small green marker seperti channel/homepage section marker.
- Discovery/search brief diganti dari framed box ke border-block surface dengan inset brand rule.
- Search submit memakai green CTA agar konsisten dengan brand action.
- Topic rail archive memakai surface yang sama dengan homepage topic/news band.
- Spotlight/search lead/lead archive memakai border media hijau tipis dan title color yang konsisten.
- Archive list results memakai top border dan row dividers.
- Mobile discovery terms menjadi horizontal rail dengan hidden visual scrollbar.

## Key Files

- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `archive.php`
- `search.php`
- `template-parts/components/archive-header.php`
- `template-parts/components/archive-discovery.php`
- `template-parts/components/search-brief.php`
- `docs/newsmu-v2-design-system.md`
- `docs/newsmu-v2-technical-design.md`
- `docs/newsmu-v2-implementation-log.md`

## Validation

- `npm run build` passed.
- Dist CSS copied from `style.css` to `app.css`.
- `node --check assets/dist/js/app.js` passed.
- `php -l archive.php` passed.
- `php -l search.php` passed.
- `php -l template-parts/components/archive-header.php` passed.
- `php -l template-parts/components/archive-discovery.php` passed.
- `php -l template-parts/components/search-brief.php` passed.
- No-heavy Inter regex returned no matches.

## Runtime Note

Visual browser screenshot still depends on local WordPress/database service. The previous checks show `http://newsmu.test/` refusing connection.

## Next Recommendation

Lanjutkan ke single post reading continuity agar halaman artikel juga memakai bahasa visual yang sama: source block, article header, share/source actions, inline ads, related posts, and comments.
