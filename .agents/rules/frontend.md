# Frontend & Design System Rules

1. **CSS Custom Properties Only**:
   - All colors must use `var(--color-paper)`, `var(--color-navy)`, `var(--color-sky)`, `var(--color-sky-light)`, `var(--color-sky-deep)`, `var(--color-sky-night)`, `var(--color-sky-tint)`, `var(--color-red)`, `var(--color-red-deep)`, `var(--color-red-dark)`, `var(--color-pink)`, `var(--color-peach)`, `var(--color-peach-light)`, `var(--color-peach-deep)`, `var(--color-ink2)`, `var(--color-hairline)`.
   - Never introduce raw hex values outside `:root` in `style.css` or `editor-style.css`.

2. **Typography Invariants**:
   - Headings (`--font-heading`): `"Anek Bangla", "Noto Sans Bengali", system-ui, sans-serif` (weight `800` for titles/wordmark/farewell).
   - Body (`--font-body`): `"Noto Serif Bengali", "Noto Serif", Georgia, serif` (`1.2rem`, line-height `1.95`).
   - Decorative (`--font-decorative`): `"Galada", cursive`.

3. **Links & Accessibility**:
   - Prose links inside `.post-content a` must be `var(--color-sky-night)` (`#12304A`) and underlined (`text-underline-offset: 3px`).
   - Focus rings (`:focus-visible`) must be `3px solid var(--color-sky-deep)` with `2px` offset.
   - Maintain WCAG AA contrast and keyboard navigation for menus, tabs, and the search overlay.

4. **Layout & Cards**:
   - Container max width is `1280px` (`.site-container`).
   - Single posts (`single.php`) and legal pages (`page-terms.php`, `page-privacy-policy.php`) use `.single-post-wrap` (`720px` centered, no sidebar).
   - Reuse existing classes (`card`, `grid-2`, `grid-3`, `grid-4`, `section-header__group`, `section-header__kicker`, `site-section--alt`, `site-section--peach`) before adding new ones.
