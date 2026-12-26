# Product Requirements Document (PRD) — Kornika (কর্ণিকা)

## 1. Problem Statement
Bengali online literary magazines often suffer from cluttered news-portal layouts, heavy third-party plugins, inconsistent Bengali typography, and rigid templates that cannot be customized without editing code. **Kornika** solves this by providing a lightweight, plugin-free WordPress theme tailored specifically for Bengali literature—combining warm editorial aesthetics with full Customizer control.

## 2. Target Users
- **Readers (পাঠক)**: Literary enthusiasts reading poetry, short stories, essays, travelogues, and serialized fiction on desktop and mobile.
- **Writers & Contributors (লেখক)**: Poets and authors submitting original Bengali manuscripts via the "লেখা পাঠান" workflow.
- **Editors & Publishers (সম্পাদক)**: Magazine administrators who manage sections, reorder the homepage, customize colors/headings, and publish issues without touching PHP.

## 3. Core User Stories
1. As a **reader**, I want to see today's Bengali calendar date (West Bengal solar calendar) alongside the English date at the top of every page.
2. As a **reader**, I want to filter "আজকের পাতা" by literary genre (`সব`, `কবিতা`, `গল্প`, `প্রবন্ধ`, `ভ্রমণ`, `ধারাবাহিক`) and browse stories smoothly.
3. As a **reader**, I want a distraction-free, centered reading experience on single articles (`760px`, `.single-article-wrap`) and legal pages (`720px`, `.single-post-wrap`) (`ব্যবহারের শর্তাবলী`, `গোপনীয়তা নীতি`), with optional night mode and font-size controls.
4. As an **editor**, I want to toggle any of the 15 homepage sections on/off, edit every kicker and heading, change the section order, and customize all 16 design color tokens directly from WordPress Customizer.
5. As an **editor**, I want empty categories to display graceful Bengali placeholder content so the layout never breaks during initial setup.

## 4. MVP Feature Scope
- **Header & Navigation**: Peach-light date strip (pure PHP Bengali date), red `Anek Bangla` wordmark + English caps subtitle, 9-item Bengali primary nav, search overlay, sign-in link, red pill "লেখা পাঠান" CTA.
- **Modular Homepage (`front-page.php`)**: 14 content sections + 1 games placeholder (`আজকের খেলা`), dynamically ordered via Customizer.
- **Single Post & Legal Pages**: Centered single-column reading layout (`single.php`, `page-terms.php`, `page-privacy-policy.php`, `page-no-sidebar.php`) with no sidebar.
- **Blog & Archives**: Plain blog index (`index.php`), category/tag/author archives (`archive.php`), search (`search.php`), 404 (`404.php`), and Bengali comments (`comments.php`).
- **Footer**: Full-bleed navy block, giant sky-blue "আবার আসবেন" farewell, since/free-publishing sub-line, 3 menu columns, and app-install bottom bar.

## 5. Out of Scope (Current Phase)
- Interactive crossword/quiz engine in `আজকের খেলা` (reserved for Phase 3).
- Paid subscriptions or paywalls (publishing is free: "লেখা প্রকাশ সবসময় বিনামূল্যে").
