---
name: kornika-verify
description: Run PHP syntax linting, Bengali calendar date verification, and asset structure checks for the Kornika WordPress theme.
---

# Kornika Theme Verification Skill

Use this skill after making any PHP, CSS, or JS changes to the Kornika theme.

## Steps

1. **PHP Syntax Lint**:
   Run `php -l` across all PHP files in the theme root, `inc/`, and subdirectories:
   ```bash
   find . -name "*.php" | sort | xargs -I{} php -l "{}"
   ```
   Confirm zero syntax errors.

2. **Bengali Date Logic Check**:
   Verify `kornika_bengali_date()` handles:
   - West Bengal 1 Boishakh (15 April in 2026)
   - Chaitra rollover (14 April -> ৩০ চৈত্র ১৪৩২, 15 April -> ১ বৈশাখ ১৪৩৩)
   - Target check date (29 Nov 2026 -> ১৪ অগ্রহায়ণ ১৪৩৩)

3. **Asset & File Structure Check**:
   Confirm required files exist at their expected paths:
   - `inc/nav-fallback.php`
   - `inc/legal-pages.php`
   - `assets/js/main.js`
   - `assets/js/customizer-preview.js`
   - `assets/images/hero-placeholder.svg`
   - `screenshot.png` (1200x900 PNG)

4. **CSS Token Audit**:
   Check that `style.css` defines all 16 `--color-*` tokens in `:root` and `--card-radius: 1.5rem`.
