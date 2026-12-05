# System Architecture — Kornika WordPress Theme

## 1. High-Level Tech Stack
- **CMS / Runtime**: WordPress 6.4+ on PHP 8.1+ (Local by Flywheel development environment)
- **Templating**: Classic WordPress PHP Template Hierarchy (`front-page.php`, `index.php`, `single.php`, `page-*.php`, `archive.php`, `search.php`, `404.php`, `comments.php`)
- **Styling**: Pure CSS3 with `:root` Design Tokens (`style.css` + `editor-style.css`), dynamically overridden via `wp_add_inline_style()` in `functions.php`
- **Client-Side Interactivity**: Vanilla ES6+ (`assets/js/main.js`) for navigation, search overlay, tabs, and horizontal scroll; jQuery + `wp.customize` (`assets/js/customizer-preview.js`) for live Customizer `postMessage` updates
- **Typography**: Google Fonts (`Anek Bangla`, `Noto Sans Bengali`, `Noto Serif Bengali`, `Noto Serif`, `Galada`)

## 2. Three-Layer Token & Customizer Data Flow
1. **Layer 1 — Static Defaults (`style.css`)**: `:root` defines all 16 `--color-*` tokens, font stacks, `--max-width: 1280px`, and `--card-radius: 1.5rem`.
2. **Layer 2 — Server-Side Override (`functions.php`)**: `kornika_customizer_css()` reads `get_theme_mod('kornika_color_*')` and injects an inline `:root` block via `wp_add_inline_style('kornika-style', ...)`.
3. **Layer 3 — Live Preview (`assets/js/customizer-preview.js`)**: Listens to `wp.customize(...)` changes via `postMessage` and updates `document.documentElement.style.setProperty()` or scoped DOM nodes in real time without page reload.

## 3. Bengali Calendar Engine
- Implemented in `kornika_bengali_date()` inside `functions.php` using `wp_date()` and `DateTimeImmutable`.
- Follows the **West Bengal solar calendar** (1 Boishakh = 15 April in 2026), with rollover handling for leap years and end-of-year Chaitra transitions.

## 4. Complete File Structure
```text
kornika/
├── AGENTS.md                        # Antigravity master instructions
├── .agents/
│   ├── rules/
│   │   ├── frontend.md              # CSS tokens, typography, a11y invariants
│   │   └── wordpress-php.md         # PHP escaping, wp_date, template rules
│   └── skills/
│       ├── kornika-verify/SKILL.md  # Lint, Bengali date, structure checks
│       └── kornika-release/SKILL.md # Release packaging workflow
├── docs/
│   ├── prd.md                       # Product Requirements Document
│   ├── architecture.md              # System architecture & data flow
│   ├── design.md                    # UI/UX design tokens & components
│   ├── phases.md                    # Implementation roadmap
│   ├── memory.md                    # Persistent working scratchpad
│   ├── schema.md                    # WP data models, meta, theme_mods
│   ├── api.md                       # AJAX endpoints & Customizer bindings
│   ├── testing.md                   # QA checklist & terminal test commands
│   └── pdf/                         # Downloadable PDF blueprints
├── inc/
│   ├── nav-fallback.php             # 9-item Bengali fallback navigation
│   └── legal-pages.php              # Default Bengali Terms & Privacy content
├── assets/
│   ├── images/hero-placeholder.svg  # Hero literary artwork SVG
│   └── js/
│       ├── main.js                  # Nav, search overlay, tabs, scroll
│       └── customizer-preview.js    # Scoped postMessage bindings
├── front-page.php                   # 15-section reorderable homepage
├── index.php                        # Plain blog post list (no hero)
├── single.php                       # Centered 720px single article
├── page.php                         # Standard page with sidebar
├── page-terms.php                   # Terms of Use (no sidebar)
├── page-privacy-policy.php          # Privacy Policy (no sidebar)
├── page-no-sidebar.php              # General no-sidebar page template
├── archive.php                      # Category/tag/author archive grid
├── search.php                       # Search results grid
├── comments.php                     # Bengali comments & reply form
├── 404.php                          # Bengali 404 page
├── header.php                       # Date strip, wordmark, nav, search
├── footer.php                       # Navy farewell footer & 3 columns
├── functions.php                    # Setup, Customizer, Bengali date, AJAX
├── style.css                        # Theme header, tokens, all styles
├── editor-style.css                 # Block editor mirrored styles
├── screenshot.png                   # 1200x900 WP theme picker preview
├── composer.json                    # PHP/theme metadata & lint script
├── .env.example                     # Environment variable template
├── .gitignore                       # Git safety exclusions
└── README.md                        # Setup & documentation
```

## 5. Global Workstation Config Reference (`~/.gemini/settings.json`)
For reference, Antigravity's global workstation configuration lives at `~/.gemini/settings.json` outside the repository and typically specifies context filenames (`AGENTS.md`, `GEMINI.md`), default model preferences, and MCP servers:
```json
{
  "contextFileName": ["AGENTS.md", "GEMINI.md"],
  "mcpServers": {}
}
```
