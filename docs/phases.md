# Implementation Roadmap — Kornika

## Phase 1: Foundation & Design System (Completed)
- Theme header and 16 CSS custom properties in `style.css`
- Google Fonts (`Anek Bangla`, `Noto Sans Bengali`, `Galada`) and `editor-style.css`
- Sticky header with pure PHP Bengali date strip, 9-item fallback nav (`inc/nav-fallback.php`), search overlay, and "লেখা পাঠান" CTA
- Full-bleed dark navy footer with "আবার আসবেন" farewell and 3 navigation columns
- Customizer panel (`kornika_panel`) with 16 color controls and hero/label text controls

## Phase 2: Modular Homepage, Calendar & Legal Pages (Completed)
- West Bengal Bengali solar calendar (`wp_date()`, 1 Boishakh = 15 April in 2026)
- Hatpakha sky-blue hero panel, `Anek Bangla` wordmark with English caps
- `front-page.php` with 14 content sections + `আজকের খেলা` placeholder, dynamically ordered and toggleable via Customizer
- `index.php` converted to plain blog index (no hero)
- `single.php` centered `720px` reading layout (no sidebar) + reading toolbar & reactions
- `page-terms.php`, `page-privacy-policy.php`, `page-no-sidebar.php`, and `inc/legal-pages.php` with Bengali placeholder content
- `1200x900` PNG theme screenshot (`screenshot.png`)

## Phase 3: Interactive Games & Reader Engagement (Planned)
- Build interactive Bengali crossword (শব্দছক) and literary quiz in the `আজকের খেলা` section
- Dedicated frontend submission form for "লেখা পাঠান" (`/submit`) — completed Dec 25, 2026: `page-submit.php` + `inc/submissions.php`, private editor-only পাণ্ডুলিপি list, email notification and writer receipt, paste-text only (no uploads)

## Phase 4: Production Polish & Distribution (Planned)
- Add `languages/kornika.pot` translation template
- Browser accessibility & Lighthouse performance audit across desktop and mobile
- Package release ZIP via `.agents/skills/kornika-release/SKILL.md`
