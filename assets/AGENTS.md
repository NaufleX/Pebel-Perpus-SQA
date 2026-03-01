## Overview
The `assets` folder contains client-side static resources, with the provided code focused on JavaScript behavior for admin workflows. The scripts handle admin UI state changes, logout interaction, and booking check-in flows with modal rendering and AJAX-driven updates. Functionality is centered on DOM event handling, tab/form toggling, and date-based validation for operational rules (for example, check-in on booking day only). In the larger project, this folder supports the front-end interaction layer used by admin views and shared layout components.

## Key Components
- **js/admin.js**: Manages admin dashboard interface transitions for booking external and laporan pages. Key functions documented in the file are `toggleForm(show)`, `switchTab(tabName)`, and `gantiTabLaporan(tabName)`. It updates active/inactive button styles and shows/hides corresponding content containers.

- **js/auth.js**: Implements global logout handling in an IIFE-style module with safe DOM-ready execution. Core behaviors present in the file comments are logout click handling on `#btn-logout`, ready-state branching (`DOMContentLoaded` or immediate execution), and redirecting to `index.php?page=login&action=logout`. It is a small client-side bridge to server-side session termination.

- **js/booking-list.js**: Controls admin booking list check-in workflows, including modal lifecycle and booking-type handling. Key functions documented are `openCheckinModal(idBooking)`, `closeCheckinModal()`, `renderCheckinModal(data)`, and `checkinAnggota(idBooking, nomorInduk)`. It validates “hari H” check-in timing and re-renders booking/check-in state after AJAX updates.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.