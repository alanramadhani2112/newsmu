# Phase 17 Tirto Reference Audit

Status: Reference direction documented  
Date: 2026-05-20  
Scope: Design and technical alignment before the next homepage refinement

## Reference

- Tirto: `https://tirto.id/`
- Desktop screenshot: `output/playwright/tirto-reference-desktop.png`
- Mobile screenshot: `output/playwright/tirto-reference-mobile.png`

This audit uses Tirto only as a UX/editorial reference. NewsMu V2 must not copy Tirto code, CSS class names, images, font service, colors, or pixel-perfect layout.

## Key Observations

- Header is compact, black, and utility-first: logo, search, category links, and menu action sit in one strong row.
- A topic rail appears directly below the header with short issue links.
- The hero area is divider-led: one dominant lead story and side stories separated by thin vertical/horizontal rules.
- Cards are not decorative containers. Most story units are image + kicker/time + title with minimal chrome.
- Editor picks use a bordered strip and tight headline cards.
- Flash/latest sections are text-first and dense, using multi-column lists on desktop.
- Section headings are compact with a small right-aligned "Lebih banyak" action.
- Mobile prioritizes fast scanning but the reference also shows horizontal content risk; NewsMu should adapt the idea with controlled snap rails and no body overflow.

## NewsMu Translation

- Keep Inter self-hosted and the no-heavy Inter rule. Tirto currently uses Public Sans and heavier weights in places; NewsMu does not inherit that.
- Keep Lucide inline SVG helper for all UI icons.
- Use Muhammadiyah green/blue/yellow tokens for category, active, and focus states. Do not copy Tirto blue literally.
- Keep the NewsMu masthead identity, but allow a more compact black utility layer where appropriate.
- Rework homepage first, then let archive, single, page, search, and widgets inherit the same vocabulary.

## Recommended Next Homepage Work

1. Add or refine a topic rail above the homepage hero.
2. Tighten `.nm-home-hero` into a clearer lead + side grid with divider-led columns.
3. Add an editor-pick strip using existing compact post card output.
4. Add a text-first flash/latest feed for dense headlines.
5. Reduce any remaining rounded/card-like surfaces that fight the editorial grid.
6. Capture desktop and mobile screenshots after implementation and re-check no-heavy Inter output.

## Documentation Updated

- `docs/newsmu-v2-prd.md`
- `docs/newsmu-v2-design-system.md`
- `docs/newsmu-v2-technical-design.md`
- `docs/newsmu-v2-ui-technical-spec.md`
- `docs/newsmu-v2-implementation-log.md`
