## Overview
This `components` folder contains PHP view fragments used to assemble shared UI sections across the application. Based on the provided filenames, it covers common layout elements (`head`, `Footer`), admin navigation, authentication-related modals, CAPTCHA rendering, and pagination UI. These files appear to be reusable include-level building blocks rather than standalone pages. In the larger project, this folder likely supports consistent rendering and reduces duplication in page templates.

## Key Components
- **captcha.php**: Dynamic CAPTCHA image endpoint for login and registration forms. It generates a six-character PNG challenge with bundled TTF font rendering, stores the active challenge in `$_SESSION['captcha_challenge']`, and sends no-cache headers so refresh actions always issue a new one-time CAPTCHA.

- **Footer.php**: Shared footer component for consistent page-ending markup and possibly common scripts/content placement. No explicit function/class names were provided in the available code context.

- **head.php**: Shared document head partial, likely used for metadata, styles, and other `<head>`-level includes. No explicit function/class names were provided in the available code context.

- **modal_change_password.php**: Modal UI partial for change-password interactions. No explicit function/class names were provided in the available code context.

- **modal_reset_password.php**: Modal UI partial for password reset flows. No explicit function/class names were provided in the available code context.

- **navbar_admin.php**: Admin navigation bar partial used to keep admin-area navigation consistent. No explicit function/class names were provided in the available code context.

- **pagination.php**: Reusable pagination UI component for list/table navigation. No explicit function/class names were provided in the available code context.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
