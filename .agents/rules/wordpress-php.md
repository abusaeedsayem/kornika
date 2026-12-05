# WordPress & PHP Rules

1. **Security & Escaping**:
   - Every template file must start with `<?php` and `functions.php` / `inc/*.php` must guard against direct access via `defined( 'ABSPATH' ) || exit;`.
   - Escape every dynamic output: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
   - Sanitize all `$_POST` / `$_GET` inputs before use (`sanitize_key()`, `absint()`, `wp_unslash()`).

2. **Dates & Timezones**:
   - Always use `wp_date()` for site-timezone-aware dates. Never mix `current_time('timestamp')` with `gmdate()`.

3. **Customizer Consistency**:
   - Every Customizer setting ID in `functions.php` must match its `postMessage` binding in `assets/js/customizer-preview.js` (e.g., `kornika_color_sky_light` -> `--color-sky-light`).
   - Keep `main.js` free of `wp.customize` bindings; all live preview bindings belong in `assets/js/customizer-preview.js`.

4. **Template Hierarchy**:
   - `front-page.php` renders the modular magazine homepage.
   - `index.php` serves as the plain blog index (no hero).
   - `page-terms.php` and `page-privacy-policy.php` must never include a sidebar.
