## Overview
This `view` folder contains page-level PHP files that appear to serve the application’s user-facing interface layer. Based on the provided context, it includes core entry and account-related pages (start, login, register), operational pages (dashboard, feedback), and an error page. The structure suggests a page-oriented architecture where each PHP file represents a route/view endpoint. It also contains multiple sub-folders for domain-specific views, with `admin/` already documented separately. Within the broader project, this folder likely acts as the presentation layer coordinating user flows.

## Key Components
- **dashboard.php**: Page-level view file for dashboard-related UI flow. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It appears to be a top-level user interface endpoint in this folder.
- **error.php**: Page-level view file for error display/handling scenarios. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It likely serves as a fallback or error-facing page in the view layer.
- **feedback.php**: Page-level view file related to feedback interactions. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It appears to support a user feedback-facing workflow.
- **login.php**: Page-level view file for authentication entry. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It likely represents the login screen/controller page for users.
- **register.php**: Page-level view file for account registration flow. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It appears to support user onboarding.
- **startpage.php**: Page-level view file likely used as a landing or initial navigation page. No code body was provided, so specific functions, classes, or exports cannot be confirmed. It appears to be an entry-point view in this folder.
- **profile/index.php**: Profile route view for logged-in users. Regular users get a control-panel style layout for account summary, booking aktif, history, and pelanggaran, while admin/super-admin users retain dashboard shortcuts from the same page.

## Sub-folders
- **admin/**: Contains admin interface pages for booking operations, room management, reporting, member administration, dashboard access, and settings/configuration. It is documented in its own `AGENTS.md`.
- **profile/**: Contains profile-facing presentation for account information, booking monitoring, and account action entry points such as upload foto and change password.

## For More Details
- For admin operations and management pages: See `admin/AGENTS.md`
- For profile rendering and account-facing presentation: See `profile/index.php`

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
