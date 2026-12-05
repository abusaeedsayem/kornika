# QA, Testing & Edge Cases — Kornika

## 1. Automated Terminal Checks
Run from the `kornika/` theme root:

```bash
# 1. PHP Syntax Lint (must report 0 errors)
find . -name "*.php" | sort | xargs -I{} php -l "{}"

# 2. Verify required assets exist
test -f inc/nav-fallback.php && test -f inc/legal-pages.php && test -f screenshot.png

# 3. Verify screenshot dimensions (must be 1200x900 PNG)
file screenshot.png
```

## 2. Bengali Calendar Edge Cases (`kornika_bengali_date()`)
- **Year Rollover (Chaitra -> Boishakh)**:
  - `2026-04-14` -> `৩০ চৈত্র ১৪৩২` (মঙ্গলবার)
  - `2026-04-15` -> `১ বৈশাখ ১৪৩৩` (বুধবার)
- **Leap Year Chaitra (31 days)**:
  - `2024-04-13` -> `৩০ চৈত্র ১৪৩০`
  - `2024-04-14` -> `৩১ চৈত্র ১৪৩০`
  - `2024-04-15` -> `১ বৈশাখ ১৪৩১`
- **Reference Date**:
  - `2026-11-29` -> `১৪ অগ্রহায়ণ ১৪৩৩` (রবিবার)

## 3. Critical User Journeys & Visual Checks
1. **Empty Categories**: Load `front-page.php` on a fresh WordPress install with 0 posts; confirm all 14 sections + games placeholder render Bengali fallback cards cleanly without PHP notices.
2. **আজকের পাতা Tabs**: Click `কবিতা`, `গল্প`, `প্রবন্ধ`, `ভ্রমণ`, `ধারাবাহিক`, and `সব`; confirm active state and filtered items update.
3. **গল্পের পাতা Scroll**: Click `‹` and `›` arrows; confirm smooth horizontal scroll.
4. **No-Sidebar Reading Pages**: Open a single post (`single.php`), `/terms` (`page-terms.php`), and `/privacy-policy` (`page-privacy-policy.php`); confirm centered `720px` layout and zero `<aside class="sidebar">`.
5. **Mobile Breakpoints (`<= 900px`, `<= 480px`)**: Confirm hero illustration stacks below headline (not hidden), hamburger menu toggles cleanly, and body text scales to `1.12rem`.
