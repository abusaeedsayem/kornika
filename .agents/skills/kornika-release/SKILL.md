---
name: kornika-release
description: Package and validate the Kornika WordPress theme for deployment or ZIP distribution.
---

# Kornika Theme Release Skill

Use this skill when preparing a release archive of the Kornika theme.

## Steps

1. Run the `kornika-verify` skill first to confirm all PHP files pass `php -l` and `screenshot.png` is valid (`1200x900`).
2. Verify `style.css` header `Version:` matches `KORNIKA_VERSION` in `functions.php`.
3. Create a clean ZIP archive excluding `.git`, `.DS_Store`, `.env`, and scratch files:
   ```bash
   zip -r ../kornika-theme.zip . -x "*.DS_Store" ".git/*" ".env"
   ```
4. Report the archive path and file size to the user.
