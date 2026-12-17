<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageSettingController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkuController;
use App\Http\Controllers\TkkPointController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPositionController;
use App\Models\Gallery;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/up', fn () => response()->json(['status' => 'ok', 'time' => now()]))->name('up');

Route::get('/favicon.ico', function () {
    return response()->noContent(204);
})->name('favicon');

// Landing page (guest)
Route::get('/', GuestController::class)->name('home');

// Public informational pages
Route::get('/tentang', [GuestController::class, 'about'])->name('guest.about');
Route::get('/adat-sandi', [GuestController::class, 'adatSandi'])->name('guest.adat-sandi');

// Public articles & gallery (read-only, no login)
Route::get('/berita', [ArticleController::class, 'publicIndex'])->name('articles.public.index');
Route::get('/berita/{article}', [ArticleController::class, 'publicShow'])->name('articles.public.show');
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('galleries.public.index');
Route::get('/galeri/{gallery}', [GalleryController::class, 'publicShow'])->name('galleries.public.show');

// Open recruitment (public registration)
Route::get('/daftar', [RegistrationController::class, 'publicForm'])->name('registration.public');
Route::post('/daftar', [RegistrationController::class, 'publicStore'])->name('registration.public.store')->middleware('throttle:5,1');

// Public API v1 — guest-facing JSON endpoints.
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/guest/home', [App\Http\Controllers\Api\GuestController::class, 'home'])->name('guest.home');
    Route::post('/guest/newsletter', [App\Http\Controllers\Api\GuestController::class, 'newsletter'])->name('guest.newsletter')->middleware('throttle:8,1');
});

// ============================================================================
// Authentication — simple, no Fortify, no 2FA, no Passkeys
// ============================================================================

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('throttle:3,1');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('throttle:3,1');

// Password reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request')->middleware('throttle:3,1');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:3,1');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset')->middleware('throttle:3,1');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('throttle:3,1');

// Email verification (resend for guests)
Route::post('/email/resend-activation', [AuthController::class, 'resendActivationLink'])
    ->name('verification.resend.guest')
    ->middleware('throttle:5,5');

// Email verification link (public — signed URL, tidak memerlukan login)
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])->name('verification.verify')->middleware('throttle:6,1');

// Authenticated: verification notice, resend, pending approval
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::post('/email/verification-notification', [AuthController::class, 'sendVerificationEmail'])->name('verification.send')->middleware('throttle:6,1');
    Route::get('/pending-approval', [AuthController::class, 'pendingApproval'])->name('pending-approval');

    Route::middleware('role:Admin,Pembina')->group(function () {
        Route::get('/members/pending', [RegistrationController::class, 'pendingUsers'])->name('members.pending');
        Route::post('/members/pending/{user}/approve', [RegistrationController::class, 'approve'])->name('members.pending.approve');
        Route::post('/members/pending/{user}/reject', [RegistrationController::class, 'reject'])->name('members.pending.reject');
    });
});

// Protected application area — auth + approved + verified + not-alumni
Route::middleware(['auth', 'approved', 'verified', 'not-alumni'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard')->middleware('page.enabled:dashboard');

    // Announcements (supporting feature, minimal)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index')->middleware('page.enabled:announcements');

    // Attendance (read)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('page.enabled:attendance');
    Route::get('/attendance/{attendanceSession}', [AttendanceController::class, 'show'])->name('attendance.show')->middleware('page.enabled:attendance');
    Route::get('/attendance/{attendanceSession}/materi', [AttendanceController::class, 'downloadMateri'])->name('attendance.materi.download')->middleware('page.enabled:attendance');

    // Finance (read + store own — basic only, no complex juru-uang flow)
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::post('/finance', [FinanceController::class, 'store'])->name('finance.store')->middleware('throttle:20,1');

    // QR scan for Anggota
    Route::middleware(['role:Anggota'])->group(function () {
        Route::get('/attendance/scan/{qr_token}', [AttendanceController::class, 'scanPage'])->name('attendance.scan');
    });

    // Admin, Pembina, Pengurus
    Route::middleware(['role:Admin,Pembina,Pengurus'])->group(function () {
        Route::get('/members', [MemberController::class, 'index'])->name('members.index')->middleware('page.enabled:members');
        Route::post('/members', [MemberController::class, 'store'])->name('members.store')->middleware('throttle:10,1');
        Route::patch('/members/{member}', [MemberController::class, 'update'])->name('members.update')->middleware('throttle:20,1');
        Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy')->middleware('throttle:10,1');

        Route::get('/angkatan', [MemberController::class, 'angkatanIndex'])->name('angkatan.index');
        Route::post('/angkatan', [MemberController::class, 'angkatanStore'])->name('angkatan.store')->middleware('throttle:10,1');
        Route::patch('/angkatan/{angkatan}', [MemberController::class, 'angkatanUpdate'])->name('angkatan.update')->middleware('throttle:10,1');
        Route::delete('/angkatan/{angkatan}', [MemberController::class, 'angkatanDestroy'])->name('angkatan.destroy')->middleware('throttle:5,1');

        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store')->middleware('throttle:20,1', 'page.enabled:attendance');
        Route::patch('/attendance/{attendanceSession}', [AttendanceController::class, 'update'])->name('attendance.update')->middleware('throttle:20,1', 'page.enabled:attendance');
        Route::delete('/attendance/{attendanceSession}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->middleware('throttle:10,1', 'page.enabled:attendance');
        Route::post('/attendance/{attendanceSession}/records', [AttendanceController::class, 'storeAttendance'])->name('attendance.records.store')->middleware('throttle:20,1');
        Route::patch('/attendance-records/{attendance}', [AttendanceController::class, 'updateAttendance'])->name('attendance.records.update')->middleware('throttle:20,1');
        Route::delete('/attendance-records/{attendance}', [AttendanceController::class, 'destroyAttendance'])->name('attendance.records.destroy')->middleware('throttle:10,1');
        Route::post('/attendance-records/bulk', [AttendanceController::class, 'bulkAttendance'])->name('attendance.records.bulk')->middleware('throttle:10,1');
        Route::post('/attendance/{attendanceSession}/refresh-qr', [AttendanceController::class, 'refreshQrToken'])->name('attendance.refresh-qr')->middleware('throttle:10,1');
        Route::get('/attendance/{attendanceSession}/qr-token', [AttendanceController::class, 'qrToken'])->name('attendance.qr-token')->middleware('throttle:30,1');
        Route::post('/attendance/bulk-destroy', [AttendanceController::class, 'bulkDestroySessions'])->name('attendance.bulk.destroy')->middleware('throttle:10,1');

        Route::patch('/finance/{finance}', [FinanceController::class, 'update'])->name('finance.update')->middleware('throttle:20,1');
        Route::delete('/finance/{finance}', [FinanceController::class, 'destroy'])->name('finance.destroy')->middleware('throttle:10,1');

        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index')->middleware('page.enabled:inventory');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store')->middleware('throttle:10,1', 'page.enabled:inventory');
        Route::patch('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update')->middleware('throttle:20,1', 'page.enabled:inventory');
        Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy')->middleware('throttle:10,1', 'page.enabled:inventory');
        Route::get('/inventory/{inventory}/movements', [InventoryController::class, 'movements'])->name('inventory.movements')->middleware('page.enabled:inventory');
        Route::post('/inventory-loans', [InventoryController::class, 'loan'])->name('inventory.loans.store')->middleware('throttle:10,1', 'page.enabled:inventory');
        Route::patch('/inventory-loans/{inventoryLoan}/return', [InventoryController::class, 'returnLoan'])->name('inventory.loans.return')->middleware('throttle:10,1', 'page.enabled:inventory');

        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store')->middleware('throttle:10,1');
        Route::patch('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update')->middleware('throttle:20,1');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy')->middleware('throttle:10,1');

        Route::post('/members/{member}/position', [MemberPositionController::class, 'store'])->name('members.position.store')->middleware('throttle:10,1');
        Route::delete('/members/{member}/position/{position}', [MemberPositionController::class, 'destroy'])->name('members.position.destroy')->middleware('throttle:10,1');
    });

    // SKU & TKK (Anggota submit, Admin/Pembina/Pengurus approve)
    Route::middleware(['role:Anggota,Admin,Pembina,Pengurus'])->group(function () {
        Route::get('/sku', [SkuController::class, 'index'])->name('sku.index')->middleware('page.enabled:sku');
        Route::post('/sku', [SkuController::class, 'store'])->name('sku.store')->middleware('throttle:10,1');

        Route::middleware(['role:Admin,Pembina,Pengurus'])->group(function () {
            Route::post('/sku/{skuSubmission}/approve', [SkuController::class, 'approve'])->name('sku.approve')->middleware('throttle:20,1');
            Route::post('/sku/{skuSubmission}/reject', [SkuController::class, 'reject'])->name('sku.reject')->middleware('throttle:20,1');
        });

        Route::post('/tkk/points', [TkkPointController::class, 'store'])->name('tkk.points.store')->middleware('throttle:10,1');
        Route::patch('/tkk/points/{tkkPoint}', [TkkPointController::class, 'update'])->name('tkk.points.update')->middleware('throttle:20,1');
    });

    // Member self check-in
    Route::middleware(['role:Anggota'])->group(function () {
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.member.check-in')->middleware('throttle:30,1');
    });

    // Profile
    Route::get('/profile', [MemberController::class, 'profile'])->name('member.profile.show')->middleware('page.enabled:profile');
    Route::patch('/profile', [MemberController::class, 'updateProfile'])->name('member.profile.update')->middleware('throttle:10,1', 'page.enabled:profile');

    // PWA
    Route::post('/pwa/devices', [PwaController::class, 'registerDevice'])->name('pwa.devices.store')->middleware('throttle:20,1');

    // Notifications (supporting feature, minimal)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Settings (supporting feature, minimal)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/ambalan', [SettingsController::class, 'index'])->name('ambalan.index');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update')->middleware('throttle:10,1');
    Route::patch('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update')->middleware('throttle:5,1');

    // Kontrol ketersediaan halaman (Coming Soon) — hanya Admin
    Route::middleware(['role:Admin'])->prefix('page-settings')->name('page-settings.')->group(function () {
        Route::get('/', [PageSettingController::class, 'index'])->name('index');
        Route::patch('/{pageSetting}', [PageSettingController::class, 'update'])->name('update')->middleware('throttle:10,1');
        Route::delete('/{pageSetting}', [PageSettingController::class, 'destroy'])->name('destroy')->middleware('throttle:10,1');
    });

    // Reports (core module)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('page.enabled:reports');
    Route::get('/reports/finance/pdf', [ReportController::class, 'financePdf'])->name('reports.finance.pdf');
    Route::get('/reports/members/csv', [ReportController::class, 'membersCsv'])->name('reports.members.csv');
    Route::get('/reports/attendance/pdf', [ReportController::class, 'attendancePdf'])->name('reports.attendance.pdf');
    Route::get('/reports/sku/pdf', [ReportController::class, 'skuPdf'])->name('reports.sku.pdf');
});

// Alumni routes (in scope — alumni portal)
Route::middleware(['auth', 'approved', 'verified', 'role:Alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniController::class, 'dashboard'])->name('dashboard');
    Route::get('/direktori', [AlumniController::class, 'directory'])->name('directory');
    Route::get('/arsip-kepengurusan', [AlumniController::class, 'history'])->name('history');
    Route::patch('/profile', [AlumniController::class, 'updateProfile'])->name('profile.update')->middleware('throttle:10,1');
    Route::post('/donations', [AlumniController::class, 'storeDonation'])->name('donations.store')->middleware('throttle:5,1');
    Route::post('/donations/{donation}/cancel', [AlumniController::class, 'cancelDonation'])->name('donations.cancel')->middleware('throttle:5,1');
});
