<?php

use Illuminate\Support\Facades\Route;
use Webkul\StudentPortal\Http\Controllers\AdmissionController;
use Webkul\StudentPortal\Http\Controllers\AdminController;
use Webkul\StudentPortal\Http\Controllers\AuthController;
use Webkul\StudentPortal\Http\Controllers\ChatController;
use Webkul\StudentPortal\Http\Controllers\ConsentController;
use Webkul\StudentPortal\Http\Controllers\CounselorController;
use Webkul\StudentPortal\Http\Controllers\DocumentController;
use Webkul\StudentPortal\Http\Controllers\NotificationController;
use Webkul\StudentPortal\Http\Controllers\SettingsController;
use Webkul\StudentPortal\Http\Controllers\StudentController;
use Webkul\StudentPortal\Http\Controllers\SuperAdminController;

Route::group(['middleware' => ['web']], function () {
    Route::get('/', function () {
        if (auth()->guard('portal')->check()) {
            $user = auth()->guard('portal')->user();
            return match ($user->role) {
                'super_admin' => redirect()->route('super-admin.dashboard'),
                'admin'       => redirect()->route('portal-admin.dashboard'),
                'counselor'   => redirect()->route('counselor.dashboard'),
                default       => $user->consent_accepted_at ? redirect()->route('student.dashboard') : redirect()->route('consent.show'),
            };
        }
        return redirect()->route('login');
    });

    // Auth
    Route::middleware('guest:portal')->group(function () {
        Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/signup',  [AuthController::class, 'showSignup'])->name('signup');
        Route::post('/signup', [AuthController::class, 'signup']);
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Consent (after signup, before dashboard) — student only
    Route::middleware(['auth:portal', 'role:student'])->group(function () {
        Route::get('/consent',  [ConsentController::class, 'show'])->name('consent.show');
        Route::post('/consent', [ConsentController::class, 'accept'])->name('consent.accept');
    });

    // Student area
    Route::middleware(['auth:portal', 'role:student', 'consent'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard',  [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/lead-status',[StudentController::class, 'leadStatus'])->name('lead-status');

        // Multi-stage admission
        Route::get('/admission',            [AdmissionController::class, 'index'])->name('admission');
        Route::get('/admission/stage/{n}',  [AdmissionController::class, 'stage'])->name('admission.stage');
        Route::post('/admission/stage/{n}', [AdmissionController::class, 'saveStage']);

        // Documents
        Route::get('/documents',           [DocumentController::class, 'index'])->name('documents');
        Route::post('/documents/upload',   [DocumentController::class, 'upload'])->name('documents.upload');
        Route::delete('/documents/{doc}',  [DocumentController::class, 'destroy'])->name('documents.destroy');

        // Notifications + chat
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::get('/chat',          [ChatController::class, 'index'])->name('chat');
        Route::post('/chat/send',    [ChatController::class, 'send'])->name('chat.send');
    });

    // Counselor area
    Route::middleware(['auth:portal', 'role:counselor'])->prefix('counselor')->name('counselor.')->group(function () {
        Route::get('/dashboard',          [CounselorController::class, 'dashboard'])->name('dashboard');
        Route::get('/students',           [CounselorController::class, 'students'])->name('students');
        Route::get('/students/create',    [CounselorController::class, 'create'])->name('student.create');
        Route::post('/students',          [CounselorController::class, 'store'])->name('student.store');
        Route::get('/students/{user}',    [CounselorController::class, 'show'])->name('student.show');
        Route::get('/students/{user}/edit',    [CounselorController::class, 'edit'])->name('student.edit');
        Route::put('/students/{user}',    [CounselorController::class, 'update'])->name('student.update');
        Route::delete('/students/{user}', [CounselorController::class, 'destroy'])->name('student.destroy');
        Route::get('/students/{user}/admission', [CounselorController::class, 'admission'])->name('student.admission');
        Route::get('/students/{user}/documents', [CounselorController::class, 'documents'])->name('student.documents');
        Route::post('/students/{user}/documents/upload', [CounselorController::class, 'uploadDocument'])->name('student.documents.upload');
        Route::delete('/students/{user}/documents/{doc}', [CounselorController::class, 'destroyDocument'])->name('student.documents.destroy');
        Route::post('/students/{user}/status', [CounselorController::class, 'updateStatus'])->name('student.status');
        Route::post('/students/{user}/tag',    [CounselorController::class, 'addTag'])->name('student.tag');
        Route::delete('/students/{user}/tag/{tag}', [CounselorController::class, 'deleteTag'])->name('student.tag.delete');
        Route::get('/chat/{user}',        [ChatController::class, 'thread'])->name('chat.thread');
        Route::post('/chat/{user}/send',  [ChatController::class, 'sendToStudent'])->name('chat.send');
    });

    // Admin area
    Route::middleware(['auth:portal', 'role:admin'])->prefix('portal-admin')->name('portal-admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users',     [AdminController::class, 'users'])->name('users');
        Route::get('/counselors', [AdminController::class, 'counselors'])->name('counselors');
        Route::get('/counselors/create', [AdminController::class, 'createCounselor'])->name('counselors.create');
        Route::post('/counselors', [AdminController::class, 'storeCounselor'])->name('counselors.store');
        Route::post('/users/{user}/assign', [AdminController::class, 'assignCounselor'])->name('users.assign');
    });

    // Super Admin area
    Route::middleware(['auth:portal', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        
        // Portal Admins
        Route::get('/portal-admins',           [SuperAdminController::class, 'portalAdmins'])->name('portal-admins');
        Route::get('/portal-admins/create',    [SuperAdminController::class, 'createPortalAdmin'])->name('portal-admins.create');
        Route::post('/portal-admins',          [SuperAdminController::class, 'storePortalAdmin'])->name('portal-admins.store');
        Route::get('/portal-admins/{admin}/edit',   [SuperAdminController::class, 'editPortalAdmin'])->name('portal-admins.edit');
        Route::put('/portal-admins/{admin}',   [SuperAdminController::class, 'updatePortalAdmin'])->name('portal-admins.update');
        Route::delete('/portal-admins/{admin}',[SuperAdminController::class, 'destroyPortalAdmin'])->name('portal-admins.destroy');
        Route::post('/portal-admins/{admin}/toggle-status', [SuperAdminController::class, 'togglePortalAdminStatus'])->name('portal-admins.toggle-status');
        Route::post('/portal-admins/{admin}/reset-password', [SuperAdminController::class, 'resetPortalAdminPassword'])->name('portal-admins.reset-password');

        // Counselors
        Route::get('/counselors',           [SuperAdminController::class, 'counselors'])->name('counselors');
        Route::get('/counselors/create',    [SuperAdminController::class, 'createCounselor'])->name('counselors.create');
        Route::post('/counselors',          [SuperAdminController::class, 'storeCounselor'])->name('counselors.store');
        Route::get('/counselors/{counselor}/edit',   [SuperAdminController::class, 'editCounselor'])->name('counselors.edit');
        Route::put('/counselors/{counselor}',   [SuperAdminController::class, 'updateCounselor'])->name('counselors.update');
        Route::delete('/counselors/{counselor}',[SuperAdminController::class, 'destroyCounselor'])->name('counselors.destroy');
        Route::post('/counselors/{counselor}/toggle-status', [SuperAdminController::class, 'toggleCounselorStatus'])->name('counselors.toggle-status');
        Route::post('/counselors/{counselor}/reset-password', [SuperAdminController::class, 'resetCounselorPassword'])->name('counselors.reset-password');
        Route::post('/counselors/{counselor}/assign', [SuperAdminController::class, 'assignCounselorToAdmin'])->name('counselors.assign');
    });

    // Shared settings
    Route::middleware('auth:portal')->prefix('settings')->name('settings.')->group(function () {
        Route::get('/',                [SettingsController::class, 'index'])->name('index');
        Route::post('/profile',        [SettingsController::class, 'updateProfile'])->name('profile');
        Route::post('/password',       [SettingsController::class, 'updatePassword'])->name('password');
    });
});