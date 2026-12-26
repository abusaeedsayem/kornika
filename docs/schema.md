# Data Models & WordPress Schema — Kornika

Kornika relies on WordPress core tables (`wp_posts`, `wp_postmeta`, `wp_terms`, `wp_term_taxonomy`, `wp_options`, `wp_users`) without creating custom SQL tables.

## 1. Categories (Taxonomy: `category`)
Expected category slugs used by `front-page.php` and `inc/nav-fallback.php`:
- `kobita` (কবিতা) — Poetry section & `কবিতার পাতা`
- `golpo` (গল্প) — Short stories & `গল্পের পাতা`
- `prabandha` (প্রবন্ধ) — Essays
- `bhraman` (ভ্রমণ) — Travelogues & `ভ্রমণের ডাকটিকিট`
- `sankhya` (সংখ্যা) — Magazine issues
- `dharabahik` (ধারাবাহিক) — Serialized fiction
- `khela` (খেলা) — Games & puzzles
- `pathaker-kalam` (পাঠকের কলম) — Reader letters & columns

## 2. Pages (`wp_posts` where `post_type = 'page'`)
Auto-seeded on activation via `inc/legal-pages.php`:
- `terms` (`ব্যবহারের শর্তাবলী`) — Rendered by `page-terms.php` (no sidebar)
- `privacy-policy` (`গোপনীয়তা নীতি`) — Rendered by `page-privacy-policy.php` (no sidebar)
- `submit` (`লেখা পাঠান`) — Auto-seeded via `inc/submissions.php`, rendered by `page-submit.php` (manuscript submission form)

## 3. Custom Post Meta (`wp_postmeta`)
| Meta Key | Type | Purpose |
|---|---|---|
| `kornika_episode` | `string` | Episode badge on serialized posts (`ধারাবাহিক`, e.g., `পর্ব ১২`) |
| `kornika_reaction_touch` | `int` | Count for "মন ছুঁয়ে গেল" reaction |
| `kornika_reaction_think` | `int` | Count for "ভাবিয়ে তুলল" reaction |
| `kornika_reaction_laugh` | `int` | Count for "হাসি পেল" reaction |
| `kornika_reaction_wow` | `int` | Count for "চমকে দিল" reaction |
| `kornika_reaction_remember` | `int` | Count for "মনে থেকে যাবে" reaction |
| `_kornika_author_name` | `string` | Submitting writer's name (`kornika_submission` posts) |
| `_kornika_author_email` | `string` | Submitting writer's email |
| `_kornika_category` | `string` | Submission category slug (whitelist in `kornika_submission_categories()`) |
| `_kornika_author_bio` | `string` | Optional short author bio |
| `_kornika_declaration` | `int` | `1` when the writer declared the work original and unpublished |

## 4. Theme Options (`wp_options` / `theme_mods_kornika`)
- `kornika_color_{token}` (16 hex colors)
- `kornika_hero_eyebrow`, `kornika_hero_headline`, `kornika_hero_intro`, `kornika_hero_btn_primary`, `kornika_hero_btn_secondary`
- `kornika_site_name_en`, `kornika_since_year`, `kornika_label_submit`, `kornika_label_signin`
- `kornika_homepage_section_order` (comma-separated section IDs)
- `kornika_show_{section}`, `kornika_kicker_{section}`, `kornika_heading_{section}`
- `kornika_show_reading_toolbar`, `kornika_show_reactions`, `kornika_show_author_box` (article-page toggles)
- `kornika_next_story_count` (next-story count on single articles)
- `kornika_newsletter_action` (external newsletter provider URL; empty uses the theme's own subscribe form)
- `kornika_farewell_line` (footer farewell text)
- `kornika_legal_pages_created` (`wp_options` flag `1` once `terms` and `privacy-policy` are seeded)
- `kornika_newsletter_subscribers` (`wp_options` array of subscriber emails, shown on the Newsletter Subscribers admin page)
- `kornika_submit_heading`, `kornika_submit_intro` (submission page heading and guidelines)
- `kornika_submission_email` (editor notification address for new manuscripts; empty uses the site admin email)
- `kornika_submit_page_created` (`wp_options` flag `1` once the `submit` page is seeded)

## 5. Security & Access Model
- Standard WordPress roles apply (`administrator`, `editor`, `author`, `contributor`, `subscriber`).
- Public AJAX endpoints (`wp_ajax_nopriv_*`) only read published posts or increment bounded reaction keys (`$allowed` whitelist).
- Manuscript submissions (`kornika_submission`) are private, editor-only (`manage_options`) draft posts; the public form is nonce-checked, honeypot-filtered, category-whitelisted, and rate-limited.
