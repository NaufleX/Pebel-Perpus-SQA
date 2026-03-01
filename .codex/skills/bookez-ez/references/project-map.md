# Project Map

Use this file to choose the minimum set of files to inspect for BookEZ tasks.

## Core Architecture

- Entry point: `index.php` (front controller)
- Routing rewrite: `.htaccess`
- Main layers:
- `controller/` for request orchestration
- `model/` for data access and domain persistence
- `view/` for rendering and page templates
- Assets:
- `assets/js/` for behavior and AJAX flows
- `assets/css/` for page-scoped styles and shared stylesheet output
- Config:
- `config/Email.php`
- `config/koneksi.example.php` (template)

## Fast Flow Tracing

1. Start from user route (`page` + `action` in URL).
2. Locate controller method handling the route.
3. Locate model calls and required fields.
4. Locate rendered view and included components.
5. Locate connected JS handlers and CSS files.
6. Verify role checks and session guard behavior.

## Feature-to-File Anchors

- Authentication:
- Views: `view/login.php`, `view/register.php`
- Controllers: `controller/LoginController.php`, `controller/RegisterController.php`
- Model: `model/AkunModel.php`
- JS: `assets/js/auth.js`, `assets/js/regis.js`, `assets/js/reset-password.js`, `assets/js/captcha.js`

- Booking (member):
- Views: `view/booking/index.php` and related booking detail pages
- Controller: `controller/BookingController.php`
- Models: `model/BookingModel.php`, `model/ScheduleModel.php`, `model/RuanganModel.php`, `model/PengaturanModel.php`
- JS: `assets/js/booking.js`
- CSS: `assets/css/booking.css`

- Admin booking and check-in:
- View: `view/admin/booking_list.php`
- Controller: `controller/AdminController.php`
- Models: `model/BookingListModel.php`, `model/RuanganModel.php`
- JS: `assets/js/booking-list.js`

- Admin external booking:
- View: `view/admin/booking_external.php`
- Controller: `controller/AdminController.php`
- Models: `model/BookingExternalModel.php`, `model/RuanganModel.php`, `model/PengaturanModel.php`
- JS: `assets/js/admin.js`
- CSS: `assets/css/booking-external.css`

- Admin room management:
- View: `view/admin/kelola_ruangan.php`
- Controller: `controller/AdminController.php`
- Model: `model/RuanganModel.php`
- JS: `assets/js/kelola-ruangan.js`
- CSS: `assets/css/kelola-ruangan.css`

- Admin reports:
- View: `view/admin/laporan.php`
- Controller: `controller/AdminController.php`
- Models: `model/LaporanModel.php`, `model/FeedbackModel.php`, `model/RuanganModel.php`, `model/BookingListModel.php`
- JS: `assets/js/laporan.js`
- CSS: `assets/css/laporan.css`

- Member management:
- View: `view/admin/member_list.php`
- Controller: `controller/AdminController.php`
- Models: `model/MemberModel.php`, `model/AkunModel.php`
- JS: `assets/js/member-list.js`
- CSS: `assets/css/member-list.css`

- Dashboard:
- Views: `view/dashboard.php`, `view/admin/dashboard.php`
- Controllers: `controller/DashboardController.php`, `controller/AdminController.php`
- Models: `model/BookingModel.php`, `model/RuanganModel.php`, `model/BookingListModel.php`
- JS: `assets/js/dashboard.js`, `assets/js/admin.js`

## Shared Components

- `view/components/head.php`
- `view/components/navbar_admin.php`
- `view/components/Footer.php`
- `view/components/captcha.php`
- `view/components/pagination.php`
- `view/components/modal_change_password.php`
- `view/components/modal_reset_password.php`

## Documentation Sources

- Primary architecture and maintenance notes:
- `AGENTS.md` at root and folder level
- Flow mapping:
- `FLOW_FITUR.md`
