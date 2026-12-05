# Endpoints, AJAX Actions & Customizer API — Kornika

## 1. WordPress AJAX Endpoints (`wp-admin/admin-ajax.php`)

### `kornika_ajker_pata` (Public + Authenticated)
- **Method**: `POST`
- **Action**: `kornika_ajker_pata`
- **Payload**: `{ action: 'kornika_ajker_pata', cat: '<slug|all>' }`
- **Response (`200 OK`)**:
  ```json
  {
    "success": true,
    "data": { "html": "<article class=\"card ajker-pata__featured ...\">...</article>" }
  }
  ```

### `kornika_reaction` (Public + Authenticated)
- **Method**: `POST`
- **Action**: `kornika_reaction`
- **Payload**: `{ action: 'kornika_reaction', post_id: 123, reaction: 'touch|think|laugh|wow|remember' }`
- **Response (`200 OK`)**:
  ```json
  {
    "success": true,
    "data": { "touch": 5, "think": 2, "laugh": 0, "wow": 3, "remember": 1 }
  }
  ```
- **Error (`200 OK`, `success: false`)**: `{ "success": false, "data": { "message": "invalid" } }`

### `kornika_reaction_counts` (Public + Authenticated)
- **Method**: `POST`
- **Action**: `kornika_reaction_counts`
- **Payload**: `{ action: 'kornika_reaction_counts', post_id: 123 }`
- **Response**: JSON map of current reaction counts for `post_id`.

## 2. Newsletter Form
- **Action URL**: Controlled by Customizer setting `kornika_newsletter_action`.
- When empty, falls back to client-side confirmation alert; when configured, submits `POST` with `email` field to external newsletter provider.

## 3. Customizer `postMessage` Bindings (`assets/js/customizer-preview.js`)
- `kornika_color_*` -> updates CSS custom properties `--color-*` on `document.documentElement`.
- `kornika_hero_*` -> scoped to `.hero__eyebrow`, `.hero__headline`, `.hero__intro`, `.hero__actions .btn-primary`, `.hero__actions .btn-secondary`.
- `kornika_label_submit` -> scoped to `.header-actions .btn-submit`.
- `kornika_label_signin` -> scoped to `.header-actions__signin-label`.
- `kornika_site_name_en` / `kornika_issn` -> scoped to `.site-branding__name-en`, `.site-branding__issn`, `.footer-issn`.
