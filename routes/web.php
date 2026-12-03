<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Sign in and sign up
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Admin pages
Route::prefix('admin')->group(function () {
    Route::redirect('/', '/admin/overview');
    Route::get('/overview', fn () => view('admin.overview'));
    Route::get('/scan-qr', fn () => view('admin.scan-qr'));
    Route::get('/members', fn () => view('admin.members'));
    Route::get('/payments', fn () => view('admin.payments'));
    Route::get('/coaches', fn () => view('admin.coaches'));
    Route::get('/attendance', fn () => view('admin.attendance'));
    Route::get('/history', fn () => view('admin.history'));
});

// Coach pages
Route::prefix('coach')->group(function () {
    Route::redirect('/', '/coach/home');
    Route::get('/home', fn () => view('coach.mymembers'));
    Route::get('/schedule', fn () => view('coach.schedule'));
    Route::get('/contact', fn () => view('coach.contactmembers'));
});

// Member pages
Route::prefix('member')->group(function () {
    Route::redirect('/', '/member/home');
    Route::get('/home', fn () => view('member.pass'));
    Route::get('/coach', fn () => view('member.coach'));
    Route::get('/me', fn () => view('member.me'));
});