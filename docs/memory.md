# Working Memory & Architectural Log — Kornika

## Completed Milestones
- **2026-11-29 (Phase 1)**: Initial theme scaffold, 16 CSS tokens, Customizer color/text controls, header, footer, archive, search, 404, comments.
- **2026-11-29 (Phase 1 Fixes)**: Fixed Bengali calendar to West Bengal standard using `wp_date()` (`2026-11-29` -> `১৪ অগ্রহায়ণ ১৪৩৩`); updated hero to Hatpakha sky-blue panel; scoped `customizer-preview.js` selectors; centered `single.php` at `720px` without sidebar; generated `1200x900` `screenshot.png`.
- **2026-11-29 (Phase 2)**: Built 15-section reorderable `front-page.php`, converted `index.php` to plain blog list, set `--card-radius: 1.5rem`, removed duplicate color bindings from `main.js`.
- **2026-12-05 (Legal Pages & Docs)**: Created no-sidebar Bengali `page-terms.php`, `page-privacy-policy.php`, `page-no-sidebar.php`, and `inc/legal-pages.php` auto-seeder; added `.post-content ul/ol` list styles; added Antigravity config, `/docs` blueprints, safety files, and downloadable PDF blueprint.

## Key Architectural Decisions
- **3-Layer CSS Cascade**: `style.css` `:root` -> `functions.php` `wp_add_inline_style` -> `customizer-preview.js` `postMessage`.
- **Underscore vs Hyphen Mapping**: Customizer IDs use underscores (`kornika_color_sky_light`), CSS vars use hyphens (`--color-sky-light`). Keep `customizer-preview.js` in sync.
- **No-Sidebar Legal Pages**: Both `page-terms.php` and `page-privacy-policy.php` match `/terms` and `/privacy-policy` by WordPress slug and use `.single-post-wrap`.

- **2026-12-25 (Phase 3)**: Manuscript submission form (`/submit`, private পাণ্ডুলিপি admin list, email notifications).

## Active / Open Items
- `languages/` directory `.pot` file is not yet generated (`load_theme_textdomain` is non-fatal).
