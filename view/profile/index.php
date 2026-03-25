<?php

/**
 * ============================================================================
 * PROFILE/INDEX.PHP - User Profile Page
 * ============================================================================
 * 
 * Comprehensive profile page dengan 2 layouts berbeda:
 * 1. REGULAR USER: 3-tab layout (Kode Booking, History, Pelanggaran)
 * 2. ADMIN/SUPER ADMIN: Dashboard-style grid layout
 * 
 * FEATURES (Regular User):
 * 1. PROFILE SIDEBAR (Left Column)
 *    - Avatar dengan hover overlay (click to upload photo)
 *    - Username dan NIM display
 *    - Contact info: Email, Jurusan (if mahasiswa), Prodi
 *    - Action buttons:
 *      * Ganti Password (opens modal)
 *      * Keluar (logout)
 * 
 * 2. TAB 1: KODE BOOKING (Active Bookings)
 *    - Shows all AKTIF bookings
 *    - Booking cards dengan details:
 *      * Kode Booking
 *      * Ruangan name
 *      * Tanggal
 *      * Waktu (mulai - selesai)
 *      * Check-in status indicator
 *      * Action button: "Ubah Jadwal" (reschedule)
 * 
 * 3. TAB 2: HISTORY (Past Bookings)
 *    - Shows bookings dengan status: SELESAI, DIBATALKAN, HANGUS
 *    - Paginated: 6 records per page
 *    - Booking cards sama format dengan Tab 1
 *    - No action buttons (read-only history)
 * 
 * 4. TAB 3: PELANGGARAN (Violations/Suspensions)
 *    - Shows suspension records dari pelanggaran_suspensi table
 *    - Displays:
 *      * Tanggal Mulai & Tanggal Selesai
 *      * Durasi suspension (calculated)
 *      * Keterangan (reason)
 *      * Status: Aktif (red) or Selesai (green)
 *    - Empty state: "Tidak Ada Pelanggaran" dengan green checkmark
 * 
 * 5. FOTO UPLOAD MODAL
 *    - Triggered by clicking avatar
 *    - File input: Accept images only (JPEG, PNG, WebP)
 *    - Max size: 25MB (enforced server-side)
 *    - Preview: Shows selected image before upload
 *    - Storage: assets/uploads/images/
 *    - Action: ?page=profile&action=upload_foto
 * 
 * 6. PASSWORD CHANGE MODAL
 *    - Component: modal_change_password.php
 *    - 3 fields: Old password, New password, Confirm password
 *    - Validation: Min 8 chars, must match
 *    - Action: ?page=profile&action=change_password
 * 
 * FEATURES (Admin/Super Admin):
 * - DASHBOARD GRID LAYOUT
 *   * No tabs - shows admin dashboard grid instead
 *   * 7 feature cards (same as admin dashboard)
 *   * Card sizes: Different widths (1-3 columns)
 *   * Links to admin actions
 *   * Booking Eksternal & Pengaturan: Super Admin only
 * 
 * TAB SWITCHING (User):
 * - JavaScript: assets/js/profile.js
 * - Default tab: Kode Booking
 * - Active state: Blue underline (border-b-2 border-blue-600)
 * - Hidden state: hidden class on tab content
 * - Smooth transitions
 * 
 * DATA FROM CONTROLLER (ProfileController::index()):
 * - $booking_aktif (array): Active bookings (status AKTIF)
 * - $booking_history (array): Past bookings (SELESAI, DIBATALKAN, HANGUS)
 * - $pelanggaran (array): Suspension records
 * - $paginationData (array): Pagination info for history tab
 *   * currentPage, totalPages, totalRecords, perPage
 * 
 * BOOKING DATA STRUCTURE:
 * $booking = [
 *   'id_booking' => int,
 *   'kode_booking' => string,
 *   'id_ruangan' => int,
 *   'nama_ruangan' => string,
 *   'tanggal' => string (YYYY-MM-DD),
 *   'waktu_mulai' => string (HH:MM:SS),
 *   'waktu_selesai' => string (HH:MM:SS),
 *   'id_status' => int,
 *   'nama_status' => string ('AKTIF', 'SELESAI', 'DIBATALKAN', 'HANGUS'),
 *   'check_in_count' => int (number of checked-in members),
 *   'total_anggota' => int (total booking members including ketua)
 * ];
 * 
 * PELANGGARAN DATA STRUCTURE:
 * $pelanggaran = [
 *   'id' => int,
 *   'nomor_induk' => string,
 *   'tanggal_mulai' => string (YYYY-MM-DD),
 *   'tanggal_selesai' => string (YYYY-MM-DD),
 *   'keterangan' => string (reason text),
 *   'status_aktif' => bool (1 = active suspension, 0 = completed)
 * ];
 * 
 * CHECK-IN STATUS INDICATOR:
 * - Format: "X/Y Anggota Check-in"
 * - X: check_in_count (members who checked in)
 * - Y: total_anggota (total members including ketua)
 * - Example: "3/5 Anggota Check-in"
 * - Color: Green if all checked in, Gray otherwise
 * 
 * STATUS BADGES:
 * - AKTIF: Green (bg-green-100 text-green-800)
 * - SELESAI: Blue (bg-blue-100 text-blue-800)
 * - DIBATALKAN: Gray (bg-gray-100 text-gray-800)
 * - HANGUS: Red (bg-red-100 text-red-800)
 * 
 * PAGINATION (History Tab):
 * - Records per page: 6
 * - URL parameter: pg (not 'page' - conflicts with routing)
 * - Pattern: ?page=profile&pg=2
 * - Inline pagination UI (not using component file)
 * - Previous/Next buttons + page numbers
 * 
 * TARGET ELEMENTS:
 * - #avatarContainer: Avatar with upload trigger
 * - #modalUploadFoto: Photo upload modal
 * - #modalChangePassword: Password change modal (component)
 * - #btn-change-password: Trigger password change modal
 * - #btn-logout: Logout button
 * - [data-tab]: Tab buttons (kode-booking, history, pelanggaran)
 * - .tab-content: Tab content containers
 * - #profile-data: Data container for JavaScript (data-base-path)
 * 
 * JAVASCRIPT:
 * - assets/js/profile.js: Tab switching, modals, photo upload preview
 * - Event delegation pattern
 * - NO inline onclick handlers
 * 
 * FORM SUBMISSIONS:
 * - Upload foto: POST to ?page=profile&action=upload_foto (multipart/form-data)
 * - Change password: POST to ?page=profile&action=change_password
 * - Reschedule: Link to ?page=booking&action=reschedule&id={id_booking}
 * 
 * RESPONSIVE DESIGN:
 * - Mobile: Single column, tabs stack vertically
 * - Tablet (md): Sidebar 1/3, content 2/3
 * - Desktop (lg): Sidebar 1/4, content 3/4
 * - Admin grid: 2 cols (sm), 3 cols (md), 4 cols (lg), 7 cols (xl)
 * 
 * ROLE-BASED RENDERING:
 * - Check: $_SESSION['user']['role']
 * - If Admin or Super Admin: Show dashboard grid
 * - If User: Show 3-tab layout
 * - Pattern: <?php if (in_array($_SESSION['user']['role'], ['Admin', 'Super Admin'])): ?>
 * 
 * ADMIN DASHBOARD CARDS (7 cards):
 * 1. Booking Eksternal (Super Admin only, col-span-2)
 * 2. Kelola Ruangan (col-span-1)
 * 3. Laporan Peminjaman (col-span-2)
 * 4. Booking-List (col-span-2)
 * 5. Member-List (col-span-2)
 * 6. Pengaturan (Super Admin only, col-span-2)
 * 7. Dashboard Admin (col-span-2)
 * 
 * EMPTY STATES:
 * - No active bookings: "Tidak Ada Booking Aktif" dengan info icon
 * - No history: "Belum Ada Riwayat Booking" dengan clock icon
 * - No violations: "Tidak Ada Pelanggaran" dengan green checkmark
 * 
 * CSS:
 * - External: assets/css/profile.css
 * - Tab animations
 * - Card hover effects (admin grid)
 * - Logo scale animation
 * - Modal transitions
 * 
 * FOTO UPLOAD FLOW:
 * 1. Click avatar → Open upload modal
 * 2. Select image → Preview displayed
 * 3. Submit form → Upload to server
 * 4. Server validates: MIME type, size (max 25MB)
 * 5. Generate unique filename: foto_{timestamp}_{random}.{ext}
 * 6. Move to: assets/uploads/images/
 * 7. Update akun.foto_profil in DB
 * 8. Update $_SESSION['user']['foto_profil']
 * 9. Reload page to show new photo
 * 
 * PASSWORD CHANGE FLOW:
 * 1. Click "Ganti Password" → Open modal
 * 2. Enter: Old password, New password, Confirm
 * 3. Validate: Old password correct, New >= 8 chars, Match confirm
 * 4. Hash new password: password_hash()
 * 5. Update akun.password in DB
 * 6. Alert success, close modal
 * 
 * RESCHEDULE FLOW:
 * 1. Click "Ubah Jadwal" on active booking
 * 2. Redirect: ?page=booking&action=reschedule&id={id_booking}
 * 3. Show reschedule form (view/booking/reskedul_booking.php)
 * 4. Submit new date/time request
 * 5. Creates schedule record (pending admin approval - PLANNED)
 * 
 * SECURITY:
 * - Session check: User must be logged in
 * - Photo upload: MIME type validation, size limit
 * - Password change: Current password verification
 * - XSS prevention: htmlspecialchars() on all user data
 * - File upload: Unique filenames prevent overwrites
 * 
 * INTEGRATION:
 * - Controller: ProfileController (index, upload_foto, change_password)
 * - Model: BookingModel (getActiveByUser, getHistoryByUser)
 * - Model: PelanggaranSuspensiModel (getByUser)
 * - Model: AkunModel (updateFoto, verifyPassword, updatePassword)
 * - Database: akun, booking, pelanggaran_suspensi tables
 * - Components: modal_change_password.php, navbar
 * - Assets: profile.css, profile.js
 * 
 * @package BookEZ
 * @subpackage Views\Profile
 * @version 1.0
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../components/head.php';

$user = $_SESSION['user'] ?? null;
$isAdminView = $user && in_array($user['role'], ['Admin', 'Super Admin'], true);
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$userName = $user['username'] ?? 'Guest';
$nomorInduk = $user['nomor_induk'] ?? '-';
$email = $user['email'] ?? '-';
$role = $user['role'] ?? '-';
$profilePhotoUrl = !empty($user['foto_profil']) ? $escape($asset($user['foto_profil'])) : null;
$historyTotal = isset($paginationHistory['totalRecords']) ? (int) $paginationHistory['totalRecords'] : count($history_bookings ?? []);
$pelanggaranTotal = isset($paginationPelanggaran['totalRecords']) ? (int) $paginationPelanggaran['totalRecords'] : count($pelanggaran_list ?? []);
$activeTotal = $active_booking ? 1 : 0;
$institutionName = 'Politeknik Negeri Jakarta';

$buildInitials = static function (string $label): string {
    $parts = preg_split('/\s+/', trim($label));
    $initials = '';

    foreach (array_slice($parts ?: [], 0, 2) as $part) {
        if ($part === '') {
            continue;
        }

        $initials .= strtoupper(substr($part, 0, 1));
    }

    return $initials !== '' ? $initials : 'BK';
};

$statusPillClass = static function (string $status): string {
    return match ($status) {
        'AKTIF' => 'profile-pill profile-pill-success',
        'SELESAI' => 'profile-pill profile-pill-info',
        'HANGUS' => 'profile-pill profile-pill-danger',
        'DIBATALKAN' => 'profile-pill profile-pill-muted',
        default => 'profile-pill profile-pill-muted',
    };
};

$canReschedule = false;
$isKetuaBooking = false;
$checkInLabel = null;

if ($active_booking) {
    $waktuMulai = new DateTime($active_booking['tanggal_schedule'] . ' ' . $active_booking['waktu_mulai']);
    $sekarang = new DateTime();
    $diffHours = ($waktuMulai->getTimestamp() - $sekarang->getTimestamp()) / 3600;
    $canReschedule = $diffHours >= 1;
    $isKetuaBooking = isset($active_booking['is_ketua']) && (int) $active_booking['is_ketua'] === 1;

    if (isset($active_booking['check_in_count'], $active_booking['total_anggota'])) {
        $checkInLabel = $active_booking['check_in_count'] . '/' . $active_booking['total_anggota'] . ' Anggota Check-in';
    }
}

$renderPagination = static function (array $pagination, string $queryKey) use ($escape): void {
    $currentPage = (int) ($pagination['currentPage'] ?? 1);
    $totalPages = (int) ($pagination['totalPages'] ?? 1);

    if ($totalPages <= 1) {
        return;
    }

    $range = 2;
    $startPage = max(1, $currentPage - $range);
    $endPage = min($totalPages, $currentPage + $range);
    ?>
    <div class="profile-pagination">
        <nav class="profile-pagination-nav" aria-label="Pagination">
            <?php if ($currentPage > 1): ?>
                <a href="?page=profile&<?= $escape($queryKey) ?>=<?= $currentPage - 1 ?>" class="profile-pagination-link">
                    &laquo; Prev
                </a>
            <?php else: ?>
                <span class="profile-pagination-link is-disabled">&laquo; Prev</span>
            <?php endif; ?>

            <?php for ($page = $startPage; $page <= $endPage; $page++): ?>
                <?php if ($page === $currentPage): ?>
                    <span class="profile-pagination-link is-active"><?= $page ?></span>
                <?php else: ?>
                    <a href="?page=profile&<?= $escape($queryKey) ?>=<?= $page ?>" class="profile-pagination-link">
                        <?= $page ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=profile&<?= $escape($queryKey) ?>=<?= $currentPage + 1 ?>" class="profile-pagination-link">
                    Next &raquo;
                </a>
            <?php else: ?>
                <span class="profile-pagination-link is-disabled">Next &raquo;</span>
            <?php endif; ?>
        </nav>
    </div>
    <?php
};
?>

<title>BookEZ - Profil User</title>
<link rel="stylesheet" href="<?= $escape($asset('assets/css/profile.css')) ?>">
</head>

<body class="<?= $isAdminView ? 'bg-gray-50 min-h-screen' : 'profile-page min-h-screen' ?>">
    <?php if ($isAdminView): ?>
        <!-- ADMIN/SUPERADMIN DASHBOARD LAYOUT -->
        <?php include __DIR__ . '/../components/navbar_admin.php'; ?>
    <?php else: ?>
        <nav class="profile-topbar">
            <div class="profile-topbar-inner">
                <a href="?page=dashboard" class="profile-brand">
                    <img loading="lazy" src="<?= $escape($asset('/assets/image/logo.png')) ?>" alt="BookEZ Logo" class="profile-brand-logo">
                    <span class="profile-brand-text">BookEZ</span>
                </a>
                <a href="?page=profile" class="profile-user-prompt" aria-label="Buka profil <?= $escape($userName) ?>">
                    <span class="profile-user-prompt-copy">
                        <strong><?= $escape($userName) ?></strong>
                        <small><?= $escape($role) ?></small>
                    </span>
                    <span class="profile-user-prompt-avatar" aria-hidden="true">
                        <?php if ($profilePhotoUrl): ?>
                            <img loading="lazy" src="<?= $profilePhotoUrl ?>" alt="" class="profile-user-prompt-image">
                        <?php else: ?>
                            <?= $escape($buildInitials($userName)) ?>
                        <?php endif; ?>
                    </span>
                </a>
            </div>
        </nav>
    <?php endif; ?>

    <!-- MAIN CONTAINER -->
    <main class="max-w-7xl mx-auto p-6 md:p-10 flex flex-col md:flex-row gap-8">

        <aside class="w-full md:w-1/3 lg:w-1/4">
            <div class="profile-panel profile-account-panel h-fit">
                <div class="profile-account-header">
                    <button type="button" id="avatarContainer" class="profile-avatar-button" aria-label="Ubah foto profil">
                        <?php if ($profilePhotoUrl): ?>
                            <img loading="lazy" src="<?= $profilePhotoUrl ?>" alt="Foto Profil" class="profile-avatar-image">
                        <?php else: ?>
                            <span class="profile-avatar-fallback"><?= $escape($buildInitials($userName)) ?></span>
                        <?php endif; ?>
                        <span class="profile-avatar-overlay">Ubah Foto</span>
                    </button>

                    <div class="profile-account-copy">
                        <h2><?= $escape($userName) ?></h2>
                        <p><?= $escape($email) ?></p>
                    </div>
                </div>

                <div class="profile-account-meta">
                    <div class="profile-meta-item">
                        <span class="profile-meta-label">Nomor Induk</span>
                        <strong><?= $escape($nomorInduk) ?></strong>
                    </div>
                    <div class="profile-meta-item">
                        <span class="profile-meta-label">Peran Akun</span>
                        <strong><?= $escape($role) ?></strong>
                    </div>
                    <div class="profile-meta-item">
                        <span class="profile-meta-label">Instansi</span>
                        <strong><?= $institutionName ?></strong>
                    </div>
                </div>

                <div class="profile-account-actions">
                    <button id="btn-change-password" class="profile-action-button profile-action-button-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="profile-action-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Ganti Password</span>
                    </button>
                    <button id="btn-logout" class="profile-action-button profile-action-button-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" class="profile-action-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- KONTEN TAB (KANAN) -->
        <div class="w-full md:w-2/3 lg:w-3/4">

            <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['Admin', 'Super Admin'])): ?>
                <!-- ADMIN/SUPERADMIN DASHBOARD CONTENT -->
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-6 lg:p-10">
                    <!-- Grid Layout -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-6">

                        <!-- ROW 1: Booking Eksternal -->
                        <?php if ($_SESSION['user']['role'] === 'Super Admin'): ?>
                            <a href="?page=admin&action=booking_external" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer col-span-1 lg:col-span-4 h-84 lg:h-35">
                                <div class="absolute inset-0 bg-gray-200">
                                    <img loading="lazy" src="<?= $asset('/assets/image/thumb_handshake.png') ?>"
                                        alt="Booking Eksternal"
                                        class="card-zoom-image w-full h-full object-cover">
                                </div>
                                <!-- Label Button -->
                                <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                    <div class="bg-sky-400/90 backdrop-blur-sm px-8 py-3 rounded-lg shadow-lg">
                                        <span class="text-slate-900 font-bold text-lg lg:text-xl whitespace-nowrap">Booking Eksternal</span>
                                    </div>
                                </div>
                            </a>
                        <?php endif; ?>

                        <!-- ROW 1: Kelola Ruangan -->
                        <a href="?page=admin&action=kelola_ruangan" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer col-span-1 lg:col-span-3 h-84 lg:h-35">
                            <div class="absolute inset-0 bg-gray-200">
                                <img loading="lazy" src="<?= $asset('/assets/image/room.png') ?>"
                                    alt="Kelola Ruangan"
                                    class="card-zoom-image w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                <div class="bg-sky-400/90 backdrop-blur-sm px-8 py-3 rounded-lg shadow-lg">
                                    <span class="text-slate-900 font-bold text-lg lg:text-xl whitespace-nowrap">Kelola Ruangan</span>
                                </div>
                            </div>
                        </a>

                        <!-- ROW 2: Laporan Peminjaman -->
                        <a href="?page=admin&action=laporan" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer <?= ($_SESSION['user']['role'] === 'Super Admin') ? "col-span-2 lg:col-span-3 h-56 lg:h-64" : "col-span-3 lg:col-span-4 h-86 lg:h-94" ?>">
                            <div class="absolute inset-0 bg-gray-200">
                                <img loading="lazy" src="<?= $asset('/assets/image/thumb_laporan.png') ?>"
                                    alt="Laporan Peminjaman"
                                    class="card-zoom-image w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                <div class="bg-sky-400/90 backdrop-blur-sm px-6 py-2 rounded-lg shadow-lg">
                                    <span class="text-slate-900 font-bold text-base lg:text-lg whitespace-nowrap">Laporan Peminjaman</span>
                                </div>
                            </div>
                        </a>

                        <!-- ROW 2: Booking-List -->
                        <a href="?page=admin&action=booking_list" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer col-span-1 lg:col-span-2 h-56 lg:h-64 <?= ($_SESSION['user']['role'] === 'Super Admin') ? "col-span-1 lg:col-span-2 h-56 lg:h-64" : "col-span-3 lg:col-span-4 h-86 lg:h-94" ?>">
                            <div class="absolute inset-0 bg-gray-200">
                                <img loading="lazy" src="<?= $asset('/assets/image/thumb_booking.png') ?>"
                                    alt="Booking List"
                                    class="card-zoom-image w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                <div class="bg-sky-400/90 backdrop-blur-sm px-6 py-2 rounded-lg shadow-lg">
                                    <span class="text-slate-900 font-bold text-base lg:text-lg whitespace-nowrap">Booking-List</span>
                                </div>
                            </div>
                        </a>

                        <!-- ROW 2: Member-List -->
                        <a href="?page=admin&action=member_list" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer <?= ($_SESSION['user']['role'] === 'Super Admin') ? "col-span-1 lg:col-span-2 h-56 lg:h-64" : "col-span-2 lg:col-span-3 h-86 lg:h-94" ?>">
                            <div class="absolute inset-0 bg-gray-200">
                                <img loading="lazy" src="<?= $asset('/assets/image/thumb_member.png') ?>"
                                    alt="Member List"
                                    class="card-zoom-image w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                <div class="bg-sky-400/90 backdrop-blur-sm px-6 py-2 rounded-lg shadow-lg">
                                    <span class="text-slate-900 font-bold text-base lg:text-lg whitespace-nowrap">Member-List</span>
                                </div>
                            </div>
                        </a>

                        <!-- ROW 3: Pengaturan (Super Admin Only) -->
                        <?php if ($_SESSION['user']['role'] === 'Super Admin'): ?>
                            <a href="?page=admin&action=pengaturan" class="relative group overflow-hidden rounded-2xl shadow-sm hover:shadow-md cursor-pointer col-span-1 lg:col-span-7 h-48 lg:h-56">
                                <div class="absolute inset-0 bg-linear-to-r from-sky-500 to-blue-600">
                                    <div class="absolute inset-0 opacity-10">
                                        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white">
                                            <path d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                                    <div class="bg-white/95 backdrop-blur-sm px-10 py-4 rounded-lg shadow-lg">
                                        <div class="flex items-center gap-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                            </svg>
                                            <span class="text-slate-900 font-bold text-lg lg:text-xl whitespace-nowrap">Pengaturan Sistem</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            <?php else: ?>
                <section class="profile-panel profile-intro-panel">
                    <p class="profile-eyebrow">BookEz Control Panel</p>
                    <div class="profile-intro-heading">
                        <div>
                            <h1><?= $escape($userName) ?></h1>
                            <p>Kelola akun, booking aktif, histori peminjaman, dan catatan pelanggaran dalam satu panel yang lebih rapi dan lebih mudah dipindai.</p>
                        </div>
                        <div class="profile-focus-card">
                            <span class="profile-focus-label">Fokus Hari Ini</span>
                            <strong><?= $active_booking ? $escape($active_booking['nama_ruangan']) : 'Belum Ada Booking Aktif' ?></strong>
                            <small><?= $active_booking ? date('d M Y, H:i', strtotime($active_booking['tanggal_schedule'] . ' ' . $active_booking['waktu_mulai'])) . ' WIB' : 'Buat booking baru langsung dari dashboard.' ?></small>
                        </div>
                    </div>

                    <div class="profile-chip-row">
                        <span class="profile-chip">NIM <?= $escape($nomorInduk) ?></span>
                        <span class="profile-chip"><?= $escape($role) ?></span>
                        <span class="profile-chip"><?= $institutionName ?></span>
                    </div>
                </section>

                <section class="profile-stats-grid" aria-label="Ringkasan aktivitas">
                    <article class="profile-panel profile-stat-card">
                        <span class="profile-stat-label">Booking Aktif</span>
                        <strong><?= $activeTotal ?></strong>
                        <p><?= $active_booking ? 'Ada jadwal ruang yang masih berjalan atau menunggu digunakan.' : 'Belum ada booking aktif saat ini.' ?></p>
                    </article>

                    <article class="profile-panel profile-stat-card">
                        <span class="profile-stat-label">Riwayat Peminjaman</span>
                        <strong><?= $historyTotal ?></strong>
                        <p>Total histori booking yang sudah selesai, dibatalkan, atau hangus.</p>
                    </article>

                    <article class="profile-panel profile-stat-card">
                        <span class="profile-stat-label">Catatan Pelanggaran</span>
                        <strong><?= $pelanggaranTotal ?></strong>
                        <p><?= $pelanggaranTotal > 0 ? 'Periksa detail sanksi atau pelanggaran pada tab terkait.' : 'Akun Anda saat ini bersih tanpa pelanggaran aktif.' ?></p>
                    </article>
                </section>

                <section class="profile-panel profile-tabs-panel">
                    <div class="profile-section-header">
                        <div>
                            <p class="profile-section-eyebrow">Aktivitas Profil</p>
                            <h2>Panel peminjaman dan histori</h2>
                        </div>
                        <!-- <p class="profile-section-note">Flow lama tetap dipertahankan, tetapi sekarang tampil seperti dashboard personal yang lebih tertata.</p> -->
                    </div>

                    <div class="profile-tab-list" role="tablist" aria-label="Navigasi profil">
                        <button data-tab-switch data-tab-name="booking" id="tab-booking" class="profile-tab is-active" type="button" aria-selected="true">
                            <span>Kode Booking</span>
                            <small><?= $activeTotal ?></small>
                        </button>
                        <button data-tab-switch data-tab-name="history" id="tab-history" class="profile-tab" type="button" aria-selected="false">
                            <span>History Peminjaman</span>
                            <small><?= $historyTotal ?></small>
                        </button>
                        <button data-tab-switch data-tab-name="pelanggaran" id="tab-pelanggaran" class="profile-tab" type="button" aria-selected="false">
                            <span>Pelanggaran</span>
                            <small><?= $pelanggaranTotal ?></small>
                        </button>
                    </div>

                    <div class="profile-tab-panels">
                        <div id="content-booking" class="tab-content">
                            <?php if ($active_booking): ?>
                                <article class="profile-booking-hero">
                                    <div class="profile-booking-main">
                                        <div class="profile-booking-header">
                                            <div class="profile-booking-badges">
                                                <span class="<?= $statusPillClass($active_booking['nama_status']) ?>"><?= $escape($active_booking['nama_status']) ?></span>
                                                <?php if ($isKetuaBooking): ?>
                                                    <span class="profile-pill profile-pill-outline">Ketua Booking</span>
                                                <?php else: ?>
                                                    <span class="profile-pill profile-pill-soft">Anggota Booking</span>
                                                <?php endif; ?>
                                            </div>

                                            <div>
                                                <h3><?= $escape($active_booking['nama_ruangan']) ?></h3>
                                                <p class="profile-booking-code">Kode <?= $escape($active_booking['kode_booking'] ?? ('BOOK-' . $active_booking['id_booking'])) ?></p>
                                            </div>
                                        </div>

                                        <div class="profile-booking-grid">
                                            <div class="profile-booking-detail-card">
                                                <span class="profile-detail-label">Tanggal Booking</span>
                                                <strong><?= date('d F Y', strtotime($active_booking['tanggal_schedule'])) ?></strong>
                                                <small>Jadwal yang sedang aktif di akun Anda.</small>
                                            </div>
                                            <div class="profile-booking-detail-card">
                                                <span class="profile-detail-label">Jam Pemakaian</span>
                                                <strong><?= date('H:i', strtotime($active_booking['waktu_mulai'])) ?> - <?= date('H:i', strtotime($active_booking['waktu_selesai'])) ?> WIB</strong>
                                                <small>Durasi <?= $escape($active_booking['durasi_penggunaan']) ?> menit.</small>
                                            </div>
                                            <div class="profile-booking-detail-card">
                                                <span class="profile-detail-label">Kapasitas Ruang</span>
                                                <strong><?= $escape($active_booking['minimal_kapasitas_ruangan']) ?> - <?= $escape($active_booking['maksimal_kapasitas_ruangan']) ?> orang</strong>
                                                <small>Rentang kapasitas ruangan yang dipinjam.</small>
                                            </div>
                                            <div class="profile-booking-detail-card">
                                                <span class="profile-detail-label">Status Kehadiran</span>
                                                <strong><?= $checkInLabel ? $escape($checkInLabel) : 'Belum ada data check-in' ?></strong>
                                                <small><?= $isKetuaBooking ? 'Anda memegang kontrol jadwal booking ini.' : 'Kontrol reschedule dan batal ada di ketua booking.' ?></small>
                                            </div>
                                        </div>
                                    </div>

                                    <aside class="profile-booking-side">
                                        <span class="profile-side-kicker">Ringkasan Cepat</span>
                                        <strong><?= $isKetuaBooking ? 'Aksi booking tersedia' : 'Monitoring booking' ?></strong>
                                        <p><?= $canReschedule ? 'Booking masih berada dalam batas aman untuk reschedule.' : 'Reschedule hanya bisa dilakukan minimal 1 jam sebelum waktu mulai.' ?></p>
                                        <div class="profile-side-meta">
                                            <span>ID <?= $escape($active_booking['id_booking']) ?></span>
                                            <span><?= $escape($active_booking['nama_status']) ?></span>
                                        </div>
                                    </aside>
                                </article>

                                <div class="profile-action-row">
                                    <a href="?page=booking&action=kode_booking&id=<?= $active_booking['id_booking'] ?>" class="profile-cta profile-cta-primary">
                                        Lihat Kode Booking
                                    </a>

                                    <?php if ($isKetuaBooking): ?>
                                        <?php if ($canReschedule): ?>
                                            <a href="?page=booking&action=reschedule&id=<?= $active_booking['id_booking'] ?>" class="profile-cta profile-cta-secondary" title="Hanya ketua yang bisa reschedule">
                                                Reschedule
                                            </a>
                                        <?php else: ?>
                                            <button type="button" disabled class="profile-cta profile-cta-disabled" title="Reschedule hanya bisa dilakukan minimal 1 jam sebelum waktu mulai">
                                                Reschedule Tidak Tersedia
                                            </button>
                                        <?php endif; ?>

                                        <a href="?page=booking&action=hapus_booking&id=<?= $active_booking['id_booking'] ?>" class="profile-cta profile-cta-danger" title="Hanya ketua yang bisa batalkan booking">
                                            Batalkan Booking
                                        </a>
                                    <?php else: ?>
                                        <button type="button" disabled class="profile-cta profile-cta-disabled" title="Hanya ketua yang bisa reschedule booking">
                                            Reschedule Khusus Ketua
                                        </button>
                                        <button type="button" disabled class="profile-cta profile-cta-disabled" title="Hanya ketua yang bisa batalkan booking">
                                            Batal Khusus Ketua
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="profile-empty-state">
                                    <div class="profile-empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="profile-empty-icon-svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3>Tidak Ada Booking Aktif</h3>
                                        <p>Halaman profil tetap menampilkan panel kontrol, tetapi saat ini belum ada jadwal ruang yang aktif di akun Anda.</p>
                                    </div>
                                    <a href="?page=dashboard" class="profile-cta profile-cta-primary">
                                        Buat Booking Baru
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                    <!-- 2. TAB HISTORY PEMINJAMAN CONTENT -->
                    <div id="content-history" class="tab-content hidden">
                        <div class="profile-tab-copy">
                            <h3>History peminjaman</h3>
                            <p>Riwayat aktivitas booking Anda ditampilkan sebagai kartu ringkas agar lebih cepat dipindai.</p>
                        </div>

                        <div class="profile-records-grid">
                            <?php if (!empty($history_bookings)): ?>
                                <?php foreach ($history_bookings as $booking): ?>
                                    <article class="profile-record-card">
                                        <div class="profile-record-mark" aria-hidden="true"><?= $escape($buildInitials($booking['nama_ruangan'])) ?></div>
                                        <div class="profile-record-body">
                                            <div class="profile-record-top">
                                                <div>
                                                    <h4><?= $escape($booking['nama_ruangan']) ?></h4>
                                                    <p><?= date('d F Y', strtotime($booking['tanggal_schedule'])) ?> • <?= date('H:i', strtotime($booking['waktu_mulai'])) ?> - <?= date('H:i', strtotime($booking['waktu_selesai'])) ?> WIB</p>
                                                </div>
                                                <span class="<?= $statusPillClass($booking['nama_status']) ?>"><?= $escape($booking['nama_status']) ?></span>
                                            </div>
                                            <div class="profile-record-meta">
                                                <span>Durasi <?= $escape($booking['durasi_penggunaan']) ?> menit</span>
                                                <span>Kode <?= $escape($booking['kode_booking'] ?? ('BOOK-' . $booking['id_booking'])) ?></span>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="profile-empty-state profile-empty-state-inline">
                                    <div>
                                        <h3>Belum Ada Riwayat Booking</h3>
                                        <p>Begitu booking selesai, dibatalkan, atau hangus, datanya akan muncul di sini.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (isset($paginationHistory)): ?>
                            <?php $renderPagination($paginationHistory, 'pg_history'); ?>
                        <?php endif; ?>
                    </div>

                    <div id="content-pelanggaran" class="tab-content hidden">
                        <div class="profile-tab-copy">
                            <h3>Catatan pelanggaran</h3>
                            <p>Jika ada pelanggaran atau masa suspensi, detailnya ditampilkan dengan status yang lebih jelas.</p>
                        </div>

                        <div class="profile-records-grid">
                            <?php if (!empty($pelanggaran_list)): ?>
                                <?php foreach ($pelanggaran_list as $pelanggaran): ?>
                                    <?php
                                    $tanggalMulai = new DateTime($pelanggaran['tanggal_mulai']);
                                    $tanggalSelesai = !empty($pelanggaran['tanggal_selesai']) ? new DateTime($pelanggaran['tanggal_selesai']) : null;
                                    $hariIni = new DateTime();
                                    $isPelanggaranAktif = $tanggalSelesai ? $hariIni <= $tanggalSelesai : true;
                                    $durasiPelanggaran = $tanggalSelesai ? $tanggalMulai->diff($tanggalSelesai)->days + 1 : null;
                                    ?>
                                    <article class="profile-record-card profile-record-card-danger">
                                        <div class="profile-record-mark profile-record-mark-danger" aria-hidden="true">!</div>
                                        <div class="profile-record-body">
                                            <div class="profile-record-top">
                                                <div>
                                                    <h4><?= $escape($pelanggaran['jenis_pelanggaran']) ?></h4>
                                                    <p><?= date('d M Y', strtotime($pelanggaran['tanggal_mulai'])) ?><?= $tanggalSelesai ? ' - ' . date('d M Y', strtotime($pelanggaran['tanggal_selesai'])) : '' ?></p>
                                                </div>
                                                <span class="profile-pill <?= $isPelanggaranAktif ? 'profile-pill-danger' : 'profile-pill-info' ?>">
                                                    <?= $isPelanggaranAktif ? 'Aktif' : 'Selesai' ?>
                                                </span>
                                            </div>
                                            <div class="profile-record-meta">
                                                <?php if ($durasiPelanggaran !== null): ?>
                                                    <span>Durasi <?= $durasiPelanggaran ?> hari</span>
                                                <?php endif; ?>
                                                <?php if (!empty($pelanggaran['alasan_suspensi'])): ?>
                                                    <span><?= $escape($pelanggaran['alasan_suspensi']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="profile-empty-state profile-empty-state-inline is-positive">
                                    <div>
                                        <h3>Tidak Ada Pelanggaran</h3>
                                        <p>Selamat, akun Anda saat ini tidak memiliki catatan pelanggaran atau suspensi.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if (isset($paginationPelanggaran)): ?>
                            <?php $renderPagination($paginationPelanggaran, 'pg_pelanggaran'); ?>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <!-- Include Ganti Password Modal Component -->
    <?php require __DIR__ . '/../components/modal_change_password.php'; ?>

    <!-- Modal Upload Foto Profil -->
    <div id="modalUploadFoto" class="fixed inset-0 bg-white/60 z-50 items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 transform transition-all">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Upload Foto Profil</h3>
                <button id="closeModalFoto" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="index.php?page=profile&action=upload_foto" method="post" enctype="multipart/form-data" id="formUploadFoto">
                <!-- Preview Image -->
                <div class="mb-6">
                    <div id="previewContainer" class="w-48 h-48 rounded-full bg-gray-100 mx-auto flex items-center justify-center overflow-hidden border-4 border-gray-200">
                        <?php if ($profilePhotoUrl): ?>
                            <img loading="lazy" id="previewImage" src="<?= $profilePhotoUrl ?>"
                                alt="Preview"
                                class="w-full h-full object-cover">
                        <?php else: ?>
                            <svg id="previewIcon" xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- File Input -->
                <div class="mb-6">
                    <label for="fotoProfil" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Foto (JPEG, PNG, WebP - Max 25MB)
                    </label>
                    <input type="file"
                        name="foto_profil"
                        id="fotoProfil"
                        accept="image/jpeg,image/png,image/webp"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button type="button" id="cancelUploadFoto" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="<?= $escape($asset('/assets/js/profile.js')) ?>" defer></script>
    <script src="<?= $escape($asset('/assets/js/auth.js')) ?>" defer></script>

    <?php if ($isAdminView): ?>
        <link rel="stylesheet" href="<?= $escape($asset('assets/css/admin-dashboard.css')) ?>">
        <div id="profile-data" data-base-path="<?= $escape($basePath) ?>" style="display:none;"></div>
        <script src="<?= $escape($asset('/assets/js/admin.js')) ?>" defer></script>
    <?php endif; ?>
</body>

</html>
