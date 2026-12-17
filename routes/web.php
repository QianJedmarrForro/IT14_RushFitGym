<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\CoachController as AdminCoachController;
use App\Http\Controllers\Admin\CoachScheduleUpdateController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\MemberCredentialController;
use App\Http\Controllers\Admin\MemberImportController;
use App\Http\Controllers\Admin\OverviewController as AdminOverviewController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoachCalendarNoteController;
use App\Http\Controllers\CoachPortalController;
use App\Http\Controllers\MemberAvailabilityController;
use App\Http\Controllers\MemberOnboardingController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\MemberTransactionController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// Welcome, sign in, and sign up
Route::view('/', 'welcome')->name('welcome');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:registration')->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::middleware('role:member,coach')->group(function () {
        Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::get('/account/change-password', [AccountController::class, 'password'])->name('account.password.edit');
        Route::put('/account/change-password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    });
});

// Admin pages
Route::prefix('admin')->middleware(['auth', 'role:staff'])->group(function () {
    Route::redirect('/', '/admin/overview');
    Route::get('/overview', AdminOverviewController::class)->name('admin.overview');
    Route::get('/scan-qr', [AdminAttendanceController::class, 'scanner'])->name('admin.attendance.scanner');
    Route::post('/attendance/scan', [AdminAttendanceController::class, 'scan'])->name('admin.attendance.scan');
    Route::get('/members', [AdminMemberController::class, 'index'])->name('admin.members.index');
    Route::get('/members/import', [MemberImportController::class, 'create'])->name('admin.member-import.create');
    Route::post('/members/import', [MemberImportController::class, 'store'])->name('admin.member-import.store');
    Route::post('/members/{member}/approval', [AdminMemberController::class, 'approve'])->name('admin.members.approve');
    Route::post('/members/{member}/credentials', [MemberCredentialController::class, 'store'])->name('admin.members.credentials');
    Route::post('/members/{member}/decline', [AdminMemberController::class, 'decline'])->name('admin.members.decline');
    Route::post('/schedule-updates/{scheduleUpdate}/approve', [CoachScheduleUpdateController::class, 'approve'])->name('admin.schedule-updates.approve');
    Route::post('/schedule-updates/{scheduleUpdate}/decline', [CoachScheduleUpdateController::class, 'decline'])->name('admin.schedule-updates.decline');
    Route::get('/approval-reviews', [AdminMemberController::class, 'reviews'])->name('admin.reviews.index');
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::post('/payments/{transaction}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/payments/{transaction}/decline', [AdminPaymentController::class, 'decline'])->name('admin.payments.decline');
    Route::get('/coaches', [AdminCoachController::class, 'index'])->name('admin.coaches.index');
    Route::get('/coaches/create', [AdminCoachController::class, 'create'])->name('admin.coaches.create');
    Route::post('/coaches', [AdminCoachController::class, 'store'])->name('admin.coaches.store');
    Route::get('/plans', [AdminPlanController::class, 'index'])->name('admin.plans.index');
    Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('admin.plans.create');
    Route::post('/plans', [AdminPlanController::class, 'store'])->name('admin.plans.store');
    Route::match(['get', 'post'], '/contact', AdminContactController::class)->name('admin.contact');
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('admin.profile.show');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::get('/change-password', [AdminProfileController::class, 'editPassword'])->name('admin.password.edit');
    Route::put('/change-password', [AdminProfileController::class, 'updatePassword'])->name('admin.password.update');
    Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('admin.attendance.index');
    Route::redirect('/history', '/admin/attendance')->name('admin.history');
});

// Coach pages
Route::prefix('coach')->middleware(['auth', 'role:coach'])->group(function () {
    Route::redirect('/', '/coach/home');
    Route::get('/home', [CoachPortalController::class, 'index'])->name('coach.home');
    Route::get('/calendar/{date}/{member?}', [CoachCalendarNoteController::class, 'show'])
        ->where('date', '[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}')->whereNumber('member')->name('coach.calendar.show');
    Route::put('/calendar/{date}/{member}', [CoachCalendarNoteController::class, 'update'])
        ->where('date', '[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}')->whereNumber('member')->name('coach.calendar.update');
    Route::get('/clients', [CoachPortalController::class, 'clients'])->name('coach.clients');
    Route::get('/approvals', [CoachPortalController::class, 'approvals'])->name('coach.approvals');
    Route::post('/approvals/{coachRequest}/approve', [CoachPortalController::class, 'approve'])->name('coach.approvals.approve');
    Route::post('/approvals/{coachRequest}/decline', [CoachPortalController::class, 'decline'])->name('coach.approvals.decline');
    Route::get('/availability', [CoachPortalController::class, 'availability'])->name('coach.availability');
    Route::post('/availability', [CoachPortalController::class, 'updateAvailability'])->name('coach.availability.update');
    Route::redirect('/schedule', '/coach/availability');
    Route::get('/contact', [CoachPortalController::class, 'contacts'])->name('coach.contact');
});

// Member pages
Route::prefix('member')->middleware(['auth', 'role:member'])->group(function () {
    Route::redirect('/', '/member/home');
    Route::get('/onboarding', [MemberOnboardingController::class, 'show'])->name('member.onboarding.show');
    Route::post('/onboarding', [MemberOnboardingController::class, 'store'])->name('member.onboarding.store');
    Route::get('/home', [MemberPortalController::class, 'show'])->name('member.home');
    Route::post('/availability', MemberAvailabilityController::class)->middleware('approved')->name('member.availability.update');
    Route::get('/coach', [MemberPortalController::class, 'coach'])->name('member.coach');
    Route::get('/me', [MemberPortalController::class, 'profile'])->name('member.profile');
    Route::get('/attendance', [MemberPortalController::class, 'attendance'])->name('member.attendance');
    Route::get('/transactions', [MemberTransactionController::class, 'index'])->name('member.transactions');
    Route::post('/transactions/renew', [MemberTransactionController::class, 'renew'])->name('member.transactions.renew');
});
