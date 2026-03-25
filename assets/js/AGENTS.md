# AGENTS.md — `js/`

## Overview

This folder contains all client-side JavaScript modules for the PBL-Perpustakaan (Library Booking) web application. Each file is scoped to a specific page or feature, following a strict separation-of-concerns architecture where global scope pollution is minimized via IIFEs and module patterns. The modules handle UI interactions (modals, tabs, form toggling), AJAX communication with PHP controllers, real-time validation, and authentication flows. `auth.js` is the only file loaded globally; all other modules are conditionally included per page.

---

## Key Components

- **auth.js**: Global authentication module wrapped in an IIFE. Attaches a click handler to `#btn-logout` and redirects to `index.php?page=login&action=logout`. Handles both `loading` and already-loaded DOM states via `document.readyState` check.

- **admin.js**: Admin-specific UI logic for booking external and reports pages. Implements `toggleForm()` (switch between booking card and form view) and `gantiTabLaporan()` (switch report period tabs). Booking External tab navigation (`upcoming/history`) is server-side via URL links, not client-side tab toggling. Reads `ASSET_BASE_PATH` from data attributes on `#booking-external-data` and `#profile-data`.

- **booking.js**: The most complex module, managing the full booking creation form. Key responsibilities include `tambahAnggota()` / `hapusAnggota()` for dynamic anggota card management, NIM auto-fill via AJAX (`?page=booking&action=get_user_by_nim`), `loadBookedTimeslots()` for fetching occupied slots, `renderTimeline()` for visual display, `validateTimeConflict()` using `checkTimeOverlap()` and `convertTimeToMinutes()`, and `copyCode()` for clipboard interaction.

- **booking-list.js**: Admin booking list module with check-in functionality. Implements `openCheckinModal()` (fetches booking detail via `?page=admin&action=get_booking_checkin`), `closeCheckinModal()`, `renderCheckinModal()` (populates anggota list with check-in status), and `checkinAnggota()` (POSTs to `?page=admin&action=checkin_anggota`). Includes hari-H date validation to restrict check-in to the booking date only.

- **dashboard.js**: Handles the user dashboard booking finish flow and room description modals. Uses `initDashboard()` to wire `#btn-finish`, `#btn-confirm-no`, `#btn-confirm-yes`, and `#form-selesai`. Room detail modals use event delegation on buttons with `data-room-*` attributes. Contains legacy rating code disabled with an `if(false)` guard, kept for reference.

- **feedback.js**: Emoji-based rating form handler for post-booking feedback. Manages click events on `.rating-btn` elements, writes the selected value (1 or 5) to `#rating-input`, toggles the `ring-4 ring-blue-400` highlight class, and enables `#submit-btn`. Validates that a rating is selected before form submission.

- **kelola-ruangan.js**: Room CRUD management for admin/super-admin pages. Provides `openAddModal()`, `openEditModal()` (reads from `window.ROOMS_DATA`), `openDeleteModal()`, `previewImage()` (uses `FileReader` API), and `setupFormValidation()` (checks required fields, capacity min < max, image file type and size ≤ 5 MB). Data initialized from `#rooms-data` div via `data-rooms` and `data-base-path` attributes.

- **laporan.js**: Reports page module with multi-period tab management. Implements `showTab()` / `gantiTabLaporan()` for switching between `harian`, `mingguan`, `bulanan`, and `tahunan` tabs, `setupFilterListeners()` for attaching `change` handlers to period-specific filter inputs (`#filter-tanggal`, `#filter-bulan`, `#filter-tahun-tahunan`, etc.), `applyFilter()` for constructing and navigating to filtered URLs, and `downloadLaporan()` for triggering export redirects.

- **captcha.js**: IIFE module for CAPTCHA image refresh with cache-busting. The `refresh()` function extracts the base URL (stripping existing query params), appends `?r={timestamp}`, updates `img.src`, clears `#captcha`, and stores the base in `data-src`. Attaches handlers to both `#captchaImage` (click) and `#refresh-captcha` (button click) without auto-refreshing on first load.

- **main.js**: Currently an intentional empty placeholder for future global utilities. All page-specific logic is separated into dedicated modules; this file exists as an architectural anchor for truly cross-page functionality if needed.

- **startpage.js**: Landing page navigation scripts (file provided but content truncated; handles navigation interactions on the start/landing page).

- **regis.js**: Registration form scripts (file provided but content truncated).

- **reset-password.js**: Password reset flow scripts (file provided but content truncated).

- **profile.js**: Profile page tab management scripts (file provided but content truncated).

- **member-list.js**: Member management list scripts for admin pages (file provided but content truncated).

- **pengaturan.js**: System settings page scripts (file provided but content truncated).

---

## Related Folders/Files

- **index.php / PHP Controllers**: All AJAX endpoints consumed by these modules (`?page=booking&action=get_user_by_nim`, `?page=admin&action=checkin_anggota`, `?page=admin&action=get_booking_checkin`, `?page=login&action=logout`) are handled by server-side PHP controllers in the MVC layer.
- **view/components/**: PHP view components (e.g., `navbar_admin.php`, `captcha.php`) render the DOM elements (`#btn-logout`, `#captchaImage`) that these JS modules target.
- **view/admin/**, **view/**: PHP page views that conditionally include these JS files and supply data via `data-*` attributes on container elements (e.g., `#rooms-data`, `#booking-external-data`, `#dashboard-data`).

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
