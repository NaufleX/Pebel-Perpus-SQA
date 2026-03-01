# AGENTS.md — `css/`

## Overview
This folder contains page/feature-level stylesheets for the BookEZ UI layer. Styling is split per module so each feature can be maintained independently (dashboard, booking, reports, admin pages, profile, settings). In practice, many pages also use Tailwind utility classes directly in view files, while CSS files in this folder provide feature-specific behavior and custom overrides.

## Key Components

- **main.css**: Provides global/shared base styles used across the application and acts as the primary compiled stylesheet consumed by common views.

- **input.css**: Defines styles for form input elements such as text fields, selects, checkboxes, and buttons. Centralizes form control appearance to ensure consistency across all pages that contain user input.

- **dashboard.css**: Styles the main user-facing dashboard view, including layout grids, summary cards, and data widgets presented to regular users after login.

- **admin-dashboard.css**: Styles the administrative dashboard interface, covering admin-specific layout structures, stat panels, navigation sidebars, and control elements distinct from the user dashboard.

- **booking.css**: Handles the internal booking page presentation, including room selection layouts, date/time pickers, form sections, and booking confirmation UI components.

- **booking-external.css**: Styles the externally accessible booking interface, which may differ in branding or layout from the authenticated internal booking flow.

- **kelola-ruangan.css**: Styles the room management (kelola ruangan) admin page, covering room listing tables, add/edit form panels, status indicators, and action controls.

- **laporan.css**: Styles behavior-level UI for the reports page, focused on tab visibility and active-tab state (`.tab-content`, `.tab-btn.active`). Report cards and table visual styling are largely handled via Tailwind classes inside `view/admin/laporan.php`.

- **member-list.css**: Styles the member listing page, covering tabular member data, search/filter UI, pagination controls, and member status badges.

- **pengaturan.css**: Styles the settings (pengaturan) page, including configuration form layouts, toggle switches, section groupings, and save/cancel action areas.

- **profile.css**: Styles the user profile page, covering avatar display, personal information fields, editable form sections, and profile action buttons.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
