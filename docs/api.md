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
- When configured, submits `POST` with `email` field to the external newsletter provider.
- When empty, the form posts to `admin-post.php` with action `kornika_subscribe` and a nonce (`kornika_subscribe_nonce`), and the templates display success/invalid/error status messages from the `?newsletter=` query parameter. Subscriber emails are held in the `kornika_newsletter_subscribers` option, listed on the Newsletter Subscribers admin page with CSV export (`kornika_export_subscribers`).

## 3. Manuscript Submission Form (`/submit`)
- **Template**: `page-submit.php` (auto-matched to the `submit` slug, page auto-seeded by `inc/submissions.php`).
- **Handler**: form posts to `admin-post.php` with action `kornika_submit_manuscript` and nonce `kornika_submit_nonce` (public + authenticated).
- **Fields**: `author_name`, `author_email`, `category` (whitelist: `kobita`, `golpo`, `prabandha`, `bhraman`, `dharabahik`, `chotoder`, `other`), `title`, `content` (pasted text, 20–50,000 characters), optional `author_bio`, required `declaration` checkbox, plus a hidden honeypot (`kornika_website`) and a 5-per-hour per-visitor rate limit.
- **Storage**: private draft `kornika_submission` post (editor-only পাণ্ডুলিপি admin list); author name/email/category/bio/declaration in `_kornika_*` post meta.
- **Email**: editor notification to Customizer `kornika_submission_email` (fallback: site admin email) with Reply-To set to the writer, plus a receipt confirmation to the writer.
- **Status**: redirects back with `?submission=success|invalid|error`, displayed in Bengali by the template.

## 4. Customizer `postMessage` Bindings (`assets/js/customizer-preview.js`)
- `kornika_color_*` -> updates CSS custom properties `--color-*` on `document.documentElement`.
- `kornika_hero_*` -> scoped to `.hero__eyebrow`, `.hero__headline`, `.hero__intro`, `.hero__actions .btn-primary`, `.hero__actions .btn-secondary`.
- `kornika_label_submit` -> scoped to `.header-actions .btn-submit`.
- `kornika_label_signin` -> scoped to `.header-actions__signin-label`.
- `kornika_site_name_en` -> scoped to `.site-branding__name-en`.
