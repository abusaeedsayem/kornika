# UI/UX Design Guidelines — Kornika (কর্ণিকা)

## 1. Color Palette (16 Customizer-Controlled Tokens)

| Token | CSS Variable | Default Hex | Role |
|---|---|---|---|
| Paper | `--color-paper` | `#FFFBF4` | Primary warm cream page background |
| Navy | `--color-navy` | `#13212C` | Primary ink, card borders, hard shadows, dark bands |
| Sky | `--color-sky` | `#2DAAE2` | Hero panel primary, farewell text |
| Sky Light | `--color-sky-light` | `#7CCBEE` | Hero gradient highlight, dark-band links |
| Sky Deep | `--color-sky-deep` | `#1A86C2` | Hover states, `:focus-visible` ring (`3px solid`) |
| Sky Night | `--color-sky-night` | `#12304A` | Body prose links (`.post-content a`), farewell band |
| Sky Tint | `--color-sky-tint` | `#DDF1FA` | Alt sections, newsletter panel, poetry CTA |
| Red | `--color-red` | `#CB1B32` | Wordmark, kickers, eyebrows, CTA buttons |
| Red Deep | `--color-red-deep` | `#B0162B` | Red button hover state |
| Red Dark | `--color-red-dark` | `#7A1022` | Deep accent |
| Pink | `--color-pink` | `#F08D90` | Dark-band kickers, writer ring |
| Peach | `--color-peach` | `#EFC08D` | Warm accent |
| Peach Light | `--color-peach-light` | `#FBEBD8` | Date strip, warm alternating bands |
| Peach Deep | `--color-peach-deep` | `#E39A6A` | Secondary warm accent |
| Ink 2 | `--color-ink2` | `#4D5A63` | Muted metadata, excerpts, captions |
| Hairline | `--color-hairline` | `#E8DCCB` | Subtle dividers & header borders |

## 2. Typography
- **Headings (`--font-heading`)**: `"Anek Bangla", "Noto Sans Bengali", system-ui, sans-serif` (Extra-bold `800` for titles, wordmark, section headers, and footer farewell).
- **Body (`--font-body`)**: `"Noto Serif Bengali", "Noto Serif", Georgia, serif` (`1.2rem` base size, `1.95` line-height; `1.12rem / 1.9` below `480px`).
- **Decorative (`--font-decorative`)**: `"Galada", cursive`.

## 3. Core Component Patterns
- **Cards (`.card`)**: `#ffffff` background, `2px solid var(--color-navy)` border, `1.5rem` border-radius (`--card-radius`), `4px 4px 0 var(--color-navy)` hard offset shadow; lifts `(-2px, -2px)` on hover.
- **Section Headers**: Stacked `.section-header__group` with small uppercase red `.section-header__kicker` above `Anek Bangla` navy `.section-header__title`, separated by a `2px solid var(--color-navy)` bottom rule.
- **Hero Panel (`.hero__panel`)**: Rounded `1.5rem` sky-blue radial gradient panel with red pill eyebrow, large navy headline, navy "গল্প পড়ুন →" pill, red "কবিতা পড়ুন" pill, and stacked illustration on mobile.
- **Article Reading Layout (`.single-article-wrap`)**: Centered `760px` single column without sidebar for `single.php`.
- **Legal Page Layout (`.single-post-wrap`)**: Centered `720px` single column without sidebar for `page-terms.php`, `page-privacy-policy.php`, and `page-no-sidebar.php`.
