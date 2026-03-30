# AGENTS.md

## Overview
This is the root folder of **BookEZ (PBL-Perpustakaan)**, a PHP-based MVC web application for library room booking and management at PNJ (Politeknik Negeri Jakarta). The application provides authentication, room booking (for members and external users), check-in workflows, reporting, feedback, and admin management features. It follows a classic MVC architecture with `controller/`, `model/`, and `view/` folders, supported by client-side assets and centralized configuration. Tailwind CSS is used for styling (built via CLI), and the project is served from an Apache-compatible `htdocs` directory with URL routing handled through `.htaccess` and a single `index.php` entry point.

## Key Components

- **index.php**: The application's single entry point (front controller). All HTTP requests are routed through this file (via `.htaccess` rewriting), which dispatches to the appropriate controller and action. It bootstraps configuration, session handling, and request routing for the entire application.

- **.htaccess**: Apache URL rewrite configuration that directs all incoming requests to `index.php`, enabling clean URLs and centralized routing. Critical for the front-controller pattern used by the application.

- **.gitignore**: Version control exclusion rules for the project, filtering out environment-specific and generated files from the repository.

- **.hintrc**: Linting/hint configuration file for the project, likely used for code quality tooling in the development environment.

- **package.json**: Node.js project manifest defining the project as `pbl-perpustakaan` v1.0.0. It declares `tailwindcss` and `@tailwindcss/cli` as dependencies, and provides two npm scripts: `build:css` (minified Tailwind build from `assets/css/input.css` to `assets/css/main.css`) and `watch:css` (continuous rebuild during development).

- **FLOW_FITUR.md**: Comprehensive feature-flow documentation mapping each application feature (Login/Register, Booking, Dashboard, Admin, Feedback, etc.) to its corresponding View, Controller, Model, and JS/CSS files. Serves as a developer guide for understanding end-to-end data flow across the MVC layers.

- **.codex/skills/bookez-ez/SKILL.md**: Local repository skill configuration for deep BookEZ task execution. It is designed to trigger on explicit skill calls or `EZ:` prefixed requests and guides end-to-end analysis across MVC, assets, and documentation updates.

- **.codex/skills/mccabe-complexity/SKILL.md**: Repo-local McCabe/cyclomatic complexity skill for JavaScript and TypeScript analysis. It provides BookEZ-ready commands for scanning `assets/js`, ships the bundled `mccabe-scan.js` analyzer, and documents repo-safe usage that excludes `.codex` from root-level hotspot summaries.

- **favicon.ico**: The browser tab icon for the application.

## Sub-folders

- **assets/**: Client-side static resources including JavaScript files for admin UI interactions, authentication, and booking check-in workflows, bundled CAPTCHA font assets, as well as CSS assets built with Tailwind CSS.

- **assets/fonts/**: Bundled font assets used by the server-rendered CAPTCHA endpoint so distorted glyphs render consistently across environments.

- **config/**: Infrastructure configuration files for email settings and database connectivity (with an example/template connection file).

- **controller/**: PHP controller files organized by feature domain (Admin, Account, Booking, Dashboard, Login, Profile, Register), handling request routing and coordinating model/view interactions.

- **model/**: PHP model-layer files for data access across core entities — accounts, bookings (internal and external), members, rooms, schedules, reports, feedback, and application settings.

- **view/**: Page-level PHP view files for the presentation layer, including authentication pages, dashboard, feedback, error handling, and organized sub-folders for admin, booking, profile, and shared components.

- **sql/**: Database schema or migration SQL files for the application's data layer. No AGENTS.md documentation exists for this sub-folder.

- **.github/**: GitHub-specific configuration (e.g., workflows, issue templates, PR templates) for CI/CD and repository management.

- **.vscode/**: VS Code workspace settings for consistent editor configuration across developers.

- **.codex/**: Repository-local Codex skill storage. Contains project-specific automation guidance and references under `.codex/skills/` so skills are versioned with this codebase instead of global user scope.

## For More Details
- For client-side JavaScript and CSS assets: See [assets/AGENTS.md](assets/AGENTS.md)
- For application configuration (email, database): See [config/AGENTS.md](config/AGENTS.md)
- For request handling and routing logic: See [controller/AGENTS.md](controller/AGENTS.md)
- For data access and domain models: See [model/AGENTS.md](model/AGENTS.md)
- For UI templates and page views: See [view/AGENTS.md](view/AGENTS.md)
- For local project skill behavior: See [.codex/skills/bookez-ez/SKILL.md](.codex/skills/bookez-ez/SKILL.md)
- For local JS/TS complexity analysis skill behavior: See [.codex/skills/mccabe-complexity/SKILL.md](.codex/skills/mccabe-complexity/SKILL.md)

## Related Folders/Files
- **assets/css/input.css → assets/css/main.css**: Tailwind CSS build pipeline defined in `package.json`; the `build:css` and `watch:css` scripts transform the input CSS into the production stylesheet consumed by views.
- **FLOW_FITUR.md**: Documents the complete feature-to-file mapping across controller, model, view, and JS layers — essential reference when tracing end-to-end feature flows.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.

---
