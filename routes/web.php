<?php

use App\Http\Controllers\ActivityGuideController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AmbalanMediaController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BroadcastingController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FieldGuideController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HealthSafetyController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPositionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageSettingController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SanggaController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkuController;
use App\Http\Controllers\SystemPointController;
use App\Http\Controllers\SystemToolController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TkkPointController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserPermissionController;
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
// Digunakan saat klik link aktivasi dari email. Setelah verifikasi,
// diarahkan ke halaman login.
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

    // Public read materials
    Route::get('/materials', [LearningMaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}', [LearningMaterialController::class, 'show'])->name('materials.show');
    Route::get('/materials/{material}/download', [LearningMaterialController::class, 'download'])->name('materials.download');

    // Activity guides
    Route::get('/guides', [ActivityGuideController::class, 'index'])->name('guides.index');
    Route::get('/guides/{guide}', [ActivityGuideController::class, 'show'])->name('guides.show');

    // Media
    Route::get('/medias', [AmbalanMediaController::class, 'index'])->name('medias.index');
    Route::get('/medias/{media}', [AmbalanMediaController::class, 'show'])->name('medias.show');

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index')->middleware('page.enabled:announcements');

    // Map
    Route::get('/peta', [MapController::class, 'index'])->name('peta.index');
    Route::get('/peta/kontur', [MapController::class, 'kontur'])->name('peta.kontur');

    // Attendance (read)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('page.enabled:attendance');
    Route::get('/attendance/{attendanceSession}', [AttendanceController::class, 'show'])->name('attendance.show')->middleware('page.enabled:attendance');
    Route::get('/attendance/{attendanceSession}/materi', [AttendanceController::class, 'downloadMateri'])->name('attendance.materi.download')->middleware('page.enabled:attendance');

    // Finance (read + store own)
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

        Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');
        Route::post('/letters', [LetterController::class, 'store'])->name('letters.store')->middleware('throttle:10,1');
        Route::get('/letters/templates', [LetterController::class, 'templates'])->name('letters.templates');
        Route::post('/letters/templates', [LetterController::class, 'storeTemplate'])->name('letters.templates.store')->middleware('throttle:5,1');
        Route::get('/letters/templates/{template}/download', [LetterController::class, 'downloadTemplate'])->name('letters.templates.download');
        Route::delete('/letters/templates/{template}', [LetterController::class, 'destroyTemplate'])->name('letters.templates.destroy')->middleware('throttle:5,1');
        Route::get('/letters/{letter}', [LetterController::class, 'show'])->name('letters.show');
        Route::patch('/letters/{letter}', [LetterController::class, 'update'])->name('letters.update')->middleware('throttle:20,1');
        Route::delete('/letters/{letter}', [LetterController::class, 'destroy'])->name('letters.destroy')->middleware('throttle:10,1');
        Route::get('/letters/{letter}/print', [LetterController::class, 'print'])->name('letters.print');
        Route::get('/letters/{letter}/download', [LetterController::class, 'download'])->name('letters.download');
        Route::get('/letters/{letter}/generate', [LetterController::class, 'generate'])->name('letters.generate')->middleware('throttle:20,1');
        Route::post('/letters/preview', [LetterController::class, 'preview'])->name('letters.preview')->middleware('throttle:20,1');

        Route::post('/members/{member}/position', [MemberPositionController::class, 'store'])->name('members.position.store')->middleware('throttle:10,1');
        Route::delete('/members/{member}/position/{position}', [MemberPositionController::class, 'destroy'])->name('members.position.destroy')->middleware('throttle:10,1');

        Route::get('/events', [EventController::class, 'index'])->name('events.index')->middleware('page.enabled:events');
        Route::post('/events', [EventController::class, 'store'])->name('events.store')->middleware('throttle:10,1');
        Route::patch('/events/{event}', [EventController::class, 'update'])->name('events.update')->middleware('throttle:20,1');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->middleware('throttle:10,1');
        Route::post('/events/{event}/join', [EventController::class, 'join'])->name('events.join')->middleware(['role:Anggota,Admin,Pembina,Pengurus', 'throttle:10,1']);

        Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
        Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store')->middleware('throttle:10,1');
        Route::patch('/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update')->middleware('throttle:20,1');
        Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy')->middleware('throttle:10,1');

        Route::post('/teams/{team}/task', [TeamController::class, 'createTask'])->name('teams.task.store')->middleware('throttle:10,1');
        Route::patch('/teams/task/{task}', [TeamController::class, 'updateTask'])->name('teams.task.update')->middleware('throttle:20,1');

        // Teams
        Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
        Route::post('/teams', [TeamController::class, 'store'])->name('teams.store')->middleware('throttle:10,1');
        Route::patch('/teams/{team}', [TeamController::class, 'update'])->name('teams.update')->middleware('throttle:20,1');
        Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy')->middleware('throttle:10,1');
        Route::post('/teams/{team}/member', [TeamController::class, 'addMember'])->name('teams.member.store')->middleware('throttle:10,1');
        Route::delete('/teams/{team}/member/{teamMember}', [TeamController::class, 'removeMember'])->name('teams.member.destroy')->middleware('throttle:10,1');

        // Sangga
        Route::get('/sanggas', [SanggaController::class, 'index'])->name('sanggas.index');
        Route::get('/sanggas/create', [SanggaController::class, 'create'])->name('sanggas.create');
        Route::post('/sanggas', [SanggaController::class, 'store'])->name('sanggas.store')->middleware('throttle:10,1');
        Route::get('/sanggas/{sangga}', [SanggaController::class, 'show'])->name('sanggas.show');
        Route::get('/sanggas/{sangga}/edit', [SanggaController::class, 'edit'])->name('sanggas.edit');
        Route::patch('/sanggas/{sangga}', [SanggaController::class, 'update'])->name('sanggas.update')->middleware('throttle:20,1');
        Route::delete('/sanggas/{sangga}', [SanggaController::class, 'destroy'])->name('sanggas.destroy')->middleware('throttle:10,1');
        Route::post('/sanggas/{sangga}/members', [SanggaController::class, 'assignMember'])->name('sanggas.members.assign')->middleware('throttle:10,1');
        Route::delete('/sanggas/{sangga}/members/{member}', [SanggaController::class, 'unassignMember'])->name('sanggas.members.unassign')->middleware('throttle:10,1');

        Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
        Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store')->middleware('throttle:10,1');
        Route::patch('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update')->middleware('throttle:20,1');
        Route::delete('/assessments/{assessment}', [AssessmentController::class, 'destroy'])->name('assessments.destroy')->middleware('throttle:10,1');
        Route::post('/assessments/{assessment}/detail', [AssessmentController::class, 'storeDetail'])->name('assessments.detail.store')->middleware('throttle:10,1');

        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store')->middleware('throttle:10,1');
        Route::patch('/certificates/{certificate}', [CertificateController::class, 'update'])->name('certificates.update')->middleware('throttle:20,1');
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');

        Route::get('/field-guides', [FieldGuideController::class, 'index'])->name('field-guides.index');
        Route::post('/field-guides', [FieldGuideController::class, 'store'])->name('field-guides.store')->middleware('throttle:10,1');
        Route::patch('/field-guides/{guide}', [FieldGuideController::class, 'update'])->name('field-guides.update')->middleware('throttle:20,1');
        Route::delete('/field-guides/{guide}', [FieldGuideController::class, 'destroy'])->name('field-guides.destroy')->middleware('throttle:10,1');

        Route::get('/health/safety/records', [HealthSafetyController::class, 'healthRecords'])->name('health.records.index');
        Route::post('/health/safety/records', [HealthSafetyController::class, 'storeHealthRecord'])->name('health.records.store')->middleware('throttle:10,1');
        Route::patch('/health/safety/records/{record}', [HealthSafetyController::class, 'updateHealthRecord'])->name('health.records.update')->middleware('throttle:20,1');
        Route::delete('/health/safety/records/{record}', [HealthSafetyController::class, 'destroyHealthRecord'])->name('health.records.destroy')->middleware('throttle:10,1');

        Route::get('/system/points', [SystemPointController::class, 'index'])->name('system.points.index');
        Route::post('/system/points', [SystemPointController::class, 'store'])->name('system.points.store')->middleware('throttle:10,1');
        Route::delete('/system/points/{point}', [SystemPointController::class, 'destroy'])->name('system.points.destroy')->middleware('throttle:10,1');

        Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');
        Route::post('/trainings', [TrainingController::class, 'store'])->name('trainings.store')->middleware('throttle:10,1');
        Route::patch('/trainings/{training}', [TrainingController::class, 'update'])->name('trainings.update')->middleware('throttle:20,1');
        Route::delete('/trainings/{training}', [TrainingController::class, 'destroy'])->name('trainings.destroy')->middleware('throttle:10,1');

        Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
        Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store')->middleware('throttle:10,1');
        Route::patch('/candidates/{candidate}', [CandidateController::class, 'update'])->name('candidates.update')->middleware('throttle:20,1');
        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy')->middleware('throttle:10,1');
    });

    // Articles — accessible to all authenticated users (no role restriction)
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index')->middleware('auth');
    Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show')->middleware('auth');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store')->middleware(['auth', 'throttle:10,1']);
    Route::patch('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update')->middleware(['auth', 'throttle:20,1']);
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy')->middleware(['auth', 'throttle:10,1']);

    // Juru Uang (finance post/reverse, categories, periods)
    Route::middleware(['juru-uang'])->group(function () {
        Route::post('/finance/{finance}/post', [FinanceController::class, 'post'])->name('finance.post')->middleware('throttle:10,1');
        Route::post('/finance/{finance}/reverse', [FinanceController::class, 'reverse'])->name('finance.reverse')->middleware('throttle:10,1');

        Route::get('/finance/categories', [FinanceController::class, 'categories'])->name('finance.categories.index');
        Route::post('/finance/categories', [FinanceController::class, 'storeCategory'])->name('finance.categories.store')->middleware('throttle:10,1');
        Route::patch('/finance/categories/{category}', [FinanceController::class, 'updateCategory'])->name('finance.categories.update')->middleware('throttle:20,1');
        Route::patch('/finance/categories/{category}/toggle', [FinanceController::class, 'toggleCategory'])->name('finance.categories.toggle')->middleware('throttle:10,1');
        Route::delete('/finance/categories/{category}', [FinanceController::class, 'destroyCategory'])->name('finance.categories.destroy')->middleware('throttle:10,1');

        Route::get('/finance/periods', [FinanceController::class, 'periods'])->name('finance.periods.index');
        Route::post('/finance/periods', [FinanceController::class, 'storePeriod'])->name('finance.periods.store')->middleware('throttle:10,1');
        Route::patch('/finance/periods/{period}', [FinanceController::class, 'updatePeriod'])->name('finance.periods.update')->middleware('throttle:20,1');
        Route::patch('/finance/periods/{period}/close', [FinanceController::class, 'closePeriod'])->name('finance.periods.close')->middleware('throttle:10,1');
        Route::delete('/finance/periods/{period}', [FinanceController::class, 'destroyPeriod'])->name('finance.periods.destroy')->middleware('throttle:10,1');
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

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Broadcasting (real-time notifications)
    Route::post('/broadcasting/auth', [BroadcastingController::class, 'authenticate'])->name('broadcasting.auth')->middleware('throttle:30,1');

    // Settings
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

    // Global search
    Route::get('/search', [SearchController::class, 'index'])->name('search.index')->middleware('throttle:30,1');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('page.enabled:reports');
    Route::get('/reports/finance/pdf', [ReportController::class, 'financePdf'])->name('reports.finance.pdf');
    Route::get('/reports/members/csv', [ReportController::class, 'membersCsv'])->name('reports.members.csv');
    Route::get('/reports/attendance/pdf', [ReportController::class, 'attendancePdf'])->name('reports.attendance.pdf');
    Route::get('/reports/sku/pdf', [ReportController::class, 'skuPdf'])->name('reports.sku.pdf');

    // User Permissions (Admin only)
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/permissions', [UserPermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [UserPermissionController::class, 'store'])->name('permissions.store');
        Route::post('/permissions/sync', [UserPermissionController::class, 'sync'])->name('permissions.sync');
        Route::delete('/permissions/{permission}', [UserPermissionController::class, 'destroy'])->name('permissions.destroy');
    });

    // Audit Logs (Admin only)
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    // System Tools (Admin only)
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/system/tools/backups', [SystemToolController::class, 'backups'])->name('system.backups.index');
        Route::post('/system/tools/backup', [SystemToolController::class, 'createBackup'])->name('system.backups.create');
        Route::get('/system/tools/backups/{backupLog}/download', [SystemToolController::class, 'downloadBackup'])->name('system.backups.download');
        Route::get('/system/tools/webhooks', [SystemToolController::class, 'webhooks'])->name('system.webhooks.index');
        Route::post('/system/tools/webhooks', [SystemToolController::class, 'storeWebhook'])->name('system.webhooks.store');
        Route::post('/system/tools/webhooks/{webhook}/trigger', [SystemToolController::class, 'triggerWebhook'])->name('system.webhooks.trigger');
        Route::delete('/system/tools/webhooks/{webhook}', [SystemToolController::class, 'deleteWebhook'])->name('system.webhooks.destroy');
    });

    // Gallery
    Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::post('/galleries', [GalleryController::class, 'store'])->name('galleries.store')->middleware('throttle:10,1');
    Route::patch('/galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update')->middleware('throttle:20,1');
    Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy')->middleware('throttle:10,1');

    // Reminders
    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store')->middleware('throttle:10,1');
    Route::patch('/reminders/{reminder}', [ReminderController::class, 'update'])->name('reminders.update')->middleware('throttle:20,1');
    Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy')->middleware('throttle:10,1');
    Route::post('/reminders/{reminder}/sent', [ReminderController::class, 'markAsSent'])->name('reminders.sent')->middleware('throttle:10,1');
});

// Alumni routes
Route::middleware(['auth', 'approved', 'verified', 'role:Alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniController::class, 'dashboard'])->name('dashboard');
    Route::get('/direktori', [AlumniController::class, 'directory'])->name('directory');
    Route::get('/arsip-kepengurusan', [AlumniController::class, 'history'])->name('history');
    Route::patch('/profile', [AlumniController::class, 'updateProfile'])->name('profile.update')->middleware('throttle:10,1');
    Route::post('/donations', [AlumniController::class, 'storeDonation'])->name('donations.store')->middleware('throttle:5,1');
    Route::post('/donations/{donation}/cancel', [AlumniController::class, 'cancelDonation'])->name('donations.cancel')->middleware('throttle:5,1');
});
