# Phase 47 - Single Post Reading Continuity

Status: Implemented and build/lint validated  
Date: 2026-05-22  
Scope: Single article reading experience alignment with homepage/archive visual system

## Problem

Homepage, archive, dan search sudah memakai bahasa visual editorial Muhammadiyah yang lebih konsisten. Single post perlu mengikuti sistem yang sama tanpa mengorbankan kenyamanan membaca. Area source, share, TOC, inline ads, author box, related posts, dan comments masih perlu dibuat lebih halus agar tidak terasa seperti panel kaku.

## Design Direction

- Artikel harus tenang, readable, dan lebih editorial daripada dashboard.
- Muhammadiyah brand hadir sebagai structural rule, source/share marker, subtle wash, dan CTA color.
- Body copy tetap punya measure yang nyaman.
- Source/share/TOC/ads/author/related/comments memakai divider-led layout, bukan heavy card wrapper.
- Comments tetap jelas sebagai area interaksi, tapi tidak menjadi box gelap/kaku.

## Implementation

- Menambahkan CSS continuity layer untuk `.nm-article`, `.nm-article__header`, `.nm-source`, `.nm-share-links`, `.nm-article-toc`, `.entry-content`, `.nm-google-news`, `.nm-author-box`, `.nm-post-navigation`, `.nm-related-posts`, dan `.nm-comments`.
- Article wrapper memakai green top structural rule dan subtle green wash.
- Reading progress memakai green-to-blue gradient.
- Source/share labels memakai small green marker dan blue label text.
- Share buttons diberi border hijau/biru halus dan hover green surface.
- Featured media diberi green-tinted border.
- TOC diganti dari hard box menjadi border-block surface dengan inset green rule.
- Entry headings dan blockquote dibuat lebih brand-aware tanpa heavy font.
- Single ads memakai dashed green divider sebagai editorial separator.
- Tags, Google News, author box, post navigation, related posts, dan comments dirapikan agar mengikuti rhythm homepage/archive.
- Comment form focus state memakai brand green border dan yellow focus halo.

## Key Files

- `assets/src/css/app.css`
- `assets/dist/css/style.css`
- `assets/dist/css/app.css`
- `single.php`
- `template-parts/single/article.php`
- `comments.php`
- `template-parts/components/post-navigation.php`
- `docs/newsmu-v2-design-system.md`
- `docs/newsmu-v2-technical-design.md`
- `docs/newsmu-v2-implementation-log.md`

## Validation

- `npm run build` passed.
- Dist CSS copied from `style.css` to `app.css`.
- `node --check assets/dist/js/app.js` passed.
- `php -l single.php` passed.
- `php -l template-parts/single/article.php` passed.
- `php -l comments.php` passed.
- `php -l template-parts/components/post-navigation.php` passed.
- No-heavy Inter regex returned no matches.

## Runtime Note

Visual browser screenshot still depends on local WordPress/database service. The latest checks show `http://newsmu.test/` refusing connection.

## Next Recommendation

Setelah local WordPress aktif, QA visual harus mengecek single post desktop/mobile: header artikel, source/share, TOC, inline ads, long paragraph rhythm, related posts, comments form, and sidebar alignment.
