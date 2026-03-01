## Overview
The `model` folder contains the data-access layer for core BookEZ domains: accounts, bookings, members, rooms, schedules, reports, feedback, and settings. Models in this folder encapsulate SQL queries and return normalized arrays that are consumed by controllers and rendered in views. The folder is structured per domain so each module keeps query logic scoped to one feature area (authentication, booking lifecycle, reporting, etc.).

## Key Components
- **AkunModel.php**: Account and identity data access (user/admin profile, status, authentication-related retrieval).
- **BookingExternalModel.php**: External booking persistence and listing logic for super-admin external reservation workflows.
- **BookingListModel.php**: Query module for booking list pages (filtering, pagination, and status-oriented read models).
- **BookingModel.php**: Core booking lifecycle persistence for internal bookings and booking metadata.
- **FeedbackModel.php**: Feedback storage and retrieval used after booking completion.
- **LaporanModel.php**: Reporting query hub for all report periods. Includes:
  - daily/weekly/monthly/yearly statistics (`total_booking`, `total_durasi`, `rata_rata_durasi`)
  - period detail queries (`getDaily`, `getWeeklyDetail`, `getMonthlyDetail`, `getYearlyDetail`)
  - yearly monthly summary aggregation (`getYearly`)
  - room usage statistics constrained by selected period (`getRuanganUsageStats`)
  - available year extraction for filter dropdown (`getAvailableYears`)
- **MemberModel.php**: Member profile and membership-related data retrieval/update operations.
- **PengaturanModel.php**: System settings data access (operational time, holidays, and configuration records).
- **RuanganModel.php**: Room master data and room-status persistence for booking availability workflows.
- **ScheduleModel.php**: Schedule-level data operations, including date/time slot records tied to booking lifecycle.

---

## 📝 Maintenance Instructions
**When making changes to this folder, please update this AGENTS.md file:**
- Add new files to the Key Components section
- Update descriptions if file responsibilities change significantly
- Document new sub-folders when they are added
- Keep the overview current with architectural changes

This documentation helps future developers (and AI agents) understand the codebase quickly.
