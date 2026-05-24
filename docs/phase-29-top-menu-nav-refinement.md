# Phase 29 Top Menu And Nav Menu Refinement

Status: Implemented and locally validated  
Date: 2026-05-20  
Scope: Refine topbar, desktop primary navigation, and mobile drawer defaults for a fresh NewsMu V2 install

## Scope

- Added a structured topbar fallback menu when no `topbar` WordPress menu is assigned.
- Reworked primary fallback navigation to include `Beranda` before category links.
- Replaced raw category fallback output with explicit escaped menu item rendering and current-state classes.
- Expanded the mobile drawer into three editorial sections: search, kanal berita, and utility links.
- Added topbar menu reuse inside the mobile drawer when a `topbar` menu exists.
- Added visual active states using brand color and divider lines, not heavier Inter weights.
- Improved mobile drawer spacing, scroll behavior, and utility link layout.

## Key Files

- `template-parts/header/site-header.php`
- `assets/src/css/app.css`
- `docs/phase-29-top-menu-nav-refinement.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-design-system.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-technical-design.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-ui-technical-spec.md`
- `C:/laragon/www/newsmu/docs/newsmu-v2-implementation-log.md`

## Implementation Decisions

- `header.show_topbar` still controls the whole topbar.
- Assigned WordPress menus always win over fallback output.
- Topbar fallback links are utility-level links: `Beranda`, `Tentang`, `Redaksi`, `Kontak`, and `RSS`.
- Primary fallback links are content-navigation links: `Beranda` plus the most-used non-empty categories.
- Mobile drawer mirrors the primary navigation for kanal and uses the topbar/fallback links for utility links.
- Active states use `current-menu-item` and `current-cat` classes with color/border changes only.
- The mobile drawer has a max viewport height and internal scrolling so it does not force body overflow.

## Validation Results

- PHP lint passed for `template-parts/header/site-header.php`.
- JS syntax checks passed for `assets/src/js/app.js` and `assets/src/js/customizer-preview.js`.
- JSON parse checks passed for `package.json`, `theme.json`, and `assets/dist/manifest.json`.
- `npm run build` passed and compiled CSS fallback was copied from `assets/dist/css/style.css` to `assets/dist/css/app.css`.
- `npm audit` reported `found 0 vulnerabilities`.
- No-heavy Inter CSS regex returned no matches.
- Homepage, category, search, and single HTTP checks returned `200`.
- Homepage HTML rendered `nm-topbar-menu--fallback`, `nm-primary-menu--fallback`, `nm-mobile-drawer__search`, and `nm-mobile-utility-menu`.
- Homepage HTML did not include PHP warning text.
- Playwright mobile check at `390x844` opened the drawer successfully and confirmed body/document `scrollWidth` stayed equal to viewport width.
- Playwright console only reported a missing `/favicon.ico`, which is unrelated to this header/nav change and should be handled by setting a site icon.
- Screenshot copied to `C:/laragon/www/newsmu/output/playwright/newsmu-phase-29-mobile-drawer.png`.
