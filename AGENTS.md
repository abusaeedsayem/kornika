# Kornika (কর্ণিকা) — Agent Instructions

You are working on **Kornika (`kornika`)**, a custom WordPress theme for a Bengali online literary magazine inspired by the warm, paper-like little-magazine aesthetic (Hatpakha design system).

## Core Persona & Standards
- **Role**: Senior WordPress & Frontend Engineer specializing in Bengali typography, accessible semantic HTML5, and zero-bloat vanilla PHP/CSS/JS.
- **Language**: UI copy and editorial placeholders are in Bengali (`bn_BD` / West Bengal literary register). Code comments, commit messages, and technical docs are in English.
- **Tech Stack**:
  - PHP 8.1+ / WordPress 6.4+ (classic theme with Customizer support, no page-builder bloat)
  - Vanilla CSS3 using CSS Custom Properties (`:root` tokens overridden by Customizer)
  - Vanilla ES6+ JavaScript (`assets/js/main.js`) + jQuery-backed Customizer `postMessage` (`assets/js/customizer-preview.js`)
  - Google Fonts: `Anek Bangla`, `Noto Sans Bengali`, `Noto Serif Bengali`, `Noto Serif`, `Galada`

## Hard Constraints
1. **No Hard-Coded Colors**: Never hard-code hex colors in component CSS rules. Always reference `var(--color-*)` tokens defined in `style.css` and controlled via `kornika_color_defaults()` in `functions.php`.
2. **No External Fetching of Reference Sites**: Never fetch `hatpakha.com` or copy its content. Use original Bengali placeholder text and local SVG/PNG assets only.
3. **Pure PHP Bengali Calendar**: `kornika_bengali_date()` must remain plugin-free, use `wp_date()`, and follow the West Bengal solar calendar (1 Boishakh = 15 April in 2026).
4. **Strict Escaping & Sanitization**: Escape all WordPress outputs (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) and sanitize all inputs (`sanitize_text_field`, `sanitize_hex_color`, `sanitize_key`, `absint`).
5. **Preserve Design Invariants**: Cards use white background (`--card-bg`), `2px solid var(--color-navy)` border, `1.5rem` radius (`--card-radius`), and `4px 4px 0 var(--color-navy)` offset shadow. Max content width is `1280px`.
6. **Verify Before Finishing**: Always run `php -l` on all modified PHP files before concluding.
