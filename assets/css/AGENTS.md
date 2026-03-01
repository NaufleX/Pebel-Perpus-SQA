# AGENTS.md — `css/`

## Overview
This folder contains all the stylesheet files that define the visual presentation layer of the application. Each CSS file is scoped to a specific page or feature area, following a modular approach where styles are separated by concern. Together, these files cover the full UI surface: authentication flows, dashboards, room management, booking, reporting, member management, settings, and user profiles. This separation makes it straightforward to locate and update styles for any given section without affecting unrelated parts of the application.

## Key Components

- **main.css**: Provides global/shared base styles used across the entire application. Likely includes resets, typography, color variables, utility classes, and layout primitives that other page-specific stylesheets build upon.

- **input.css**: Defines styles for form input elements such as text fields, selects, checkboxes, and buttons. Centralizes form control appearance to ensure consistency across all pages that contain user input.

- **dashboard.css**: Styles the main user-facing dashboard view, including layout grids, summary cards, and data widgets presented to regular users after login.

- **admin-dashboard.css**: Styles the administrative dashboard interface, covering admin-specific layout structures, stat panels, navigation sidebars, and control elements distinct from the user dashboard.

- **booking.css**: Handles the internal booking page presentation, including room selection layouts, date/time pickers, form sections, and booking confirmation UI components.

- **booking-external.css**: Styles the externally accessible booking interface, which may differ in branding or layout from the authenticated internal booking flow.

- **kelola-ruangan.css**: Styles the room management (kelola ruangan) admin page, covering room listing tables, add/edit form panels, status indicators, and action controls.

- **laporan.css**: Defines presentation styles for the reports (laporan) page, including data tables, filter controls, print-friendly layouts, and summary statistics displays.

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