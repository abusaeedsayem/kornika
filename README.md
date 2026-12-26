# Kornika (কর্ণিকা) — WordPress Literary Magazine Theme

A warm, paper-inspired WordPress theme built for Bengali online literary magazines (`কবিতা`, `গল্প`, `প্রবন্ধ`, `ভ্রমণ`, `সংখ্যা`, `ধারাবাহিক`, `খেলা`, `পাঠকের কলম`).

## Features
- **Zero-Plugin Bengali Solar Calendar**: Built-in `kornika_bengali_date()` using `wp_date()` (West Bengal calendar standard).
- **16 Customizer Design Tokens**: Full live-preview color control (`--color-paper`, `--color-navy`, `--color-sky`, `--color-red`, `--color-peach`, etc.) with zero hard-coded component colors.
- **Modular 15-Section Homepage (`front-page.php`)**: Reorderable and toggleable sections with editable Bengali kickers and headings from **Appearance → Customize → Kornika Theme Options**.
- **Distraction-Free Reading**: Centered `720px` single-column layout for articles (`single.php`) and legal pages (`page-terms.php`, `page-privacy-policy.php`, `page-no-sidebar.php`).
- **Manuscript Submissions (`/submit`)**: Bengali লেখা পাঠান form storing private draft পাণ্ডুলিপি entries for the editor, with email notification, writer receipt, honeypot spam filter, and rate limiting — no plugins, no file uploads.
- **Typography**: `Anek Bangla` (headings), `Noto Serif Bengali` (prose), `Galada` (decorative).

## Installation & Setup
1. Place the `kornika/` folder in `wp-content/themes/kornika/`.
2. Activate **Kornika** in **WordPress Admin → Appearance → Themes**.
3. On activation, the theme automatically seeds **ব্যবহারের শর্তাবলী** (`/terms`), **গোপনীয়তা নীতি** (`/privacy-policy`), and **লেখা পাঠান** (`/submit`) pages.
4. Set **Settings → Reading → Your homepage displays** to **Your latest posts** or a static page (WordPress automatically uses `front-page.php`).
5. Configure colors, hero copy, and homepage section order in **Appearance → Customize → Kornika Theme Options**.

## Development & Verification
```bash
# Lint all PHP files
composer lint
# or:
find . -name "*.php" | sort | xargs -I{} php -l "{}"
```

## Documentation
Full architecture, design guidelines, schema, API specs, and downloadable PDF blueprints are available in [`docs/`](docs/).
