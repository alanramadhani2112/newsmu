# Phase 1 Foundation

Status: Implemented and locally validated

## Purpose

Phase 1 membuat fondasi theme NewsMu V2 sebagai WordPress classic/hybrid theme original. Tujuan fase ini adalah memastikan WordPress dapat mengenali theme, bootstrap modular berjalan, asset dasar tersedia, dan template dasar bisa dirender sebelum fitur editorial yang lebih kompleks dibangun.

## Implemented

- Theme metadata di `style.css`.
- Bootstrap tipis di `functions.php`.
- Autoloader namespace `NewsMuV2`.
- `Kernel` untuk mendaftarkan service providers.
- Setup provider untuk theme support, menus, sidebars, image sizes, dan editor style.
- Asset provider untuk frontend dan editor CSS/JS.
- Design provider dan CSS variables.
- Customizer provider awal.
- Migration provider awal untuk legacy options.
- Elementor integration provider awal.
- Template dasar dan template parts dasar.
- Vite/Tailwind/PostCSS config.
- `theme.json` awal untuk Gutenberg/editor tokens.

## Not Implemented Yet

- Full Customizer panel.
- Header builder lengkap.
- Footer builder lengkap.
- Homepage editorial modules.
- Ads manager.
- SEO/schema/breadcrumb bridge.
- Full Elementor widgets.
- Migration UI.
- Security hardening.
- Performance tuning lengkap.

## Notes

Brand values in this phase are placeholders. Final values must be extracted from the official Muhammadiyah brand guideline before visual QA.

## Validation

- PHP lint passed for all PHP files in this theme.
- `theme.json` and `package.json` are valid JSON.
- WP-CLI activation test was not run because the local `wp` command is unavailable.
