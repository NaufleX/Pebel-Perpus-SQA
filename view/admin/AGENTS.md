## Overview
Folder `admin` contains server-rendered PHP views for admin and super-admin operational workflows. Pages in this folder cover room management, booking monitoring, reporting, member administration, external booking, and system settings. Each file maps to a feature surface in `AdminController` and is usually paired with feature JS/CSS assets.

## Key Components
- **booking_external.php**: Admin page for external booking input and listing.
- **booking_list.php**: Admin page for booking list, filters, and booking check-in workflows.
- **dashboard.php**: Main admin dashboard entry page and feature navigation surface.
- **fitur admin dan super admin**: Role-scope file describing admin vs super-admin feature boundaries.
- **kelola_ruangan.php**: Admin CRUD interface for room management.
- **laporan.php**: Admin reporting page with four period tabs (`harian`, `mingguan`, `bulanan`, `tahunan`), each with period-specific filter controls and download action. Current behavior:
  - statistics cards follow design with 2 metrics (Total Booking + Ruangan Paling Sering Dibooking)
  - yearly table is synchronized to record-level booking detail (Tanggal, Ruangan, Waktu, Peminjam, Status), aligned with yearly detail export
  - tab interactions and filter reload handled by `assets/js/laporan.js`, tab visibility/active state supported by `assets/css/laporan.css`
- **member_list.php**: Admin page for user/admin member management and pagination.
- **pengaturan.php**: Super-admin settings page for operational configuration.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
