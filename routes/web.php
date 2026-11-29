<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/overview', fn () => view('admin.overview'));
    Route::get('/scan-qr', fn () => view('admin.scan-qr'));
    Route::get('/members', fn () => view('admin.members'));
    Route::get('/payments', fn () => view('admin.payments'));
    Route::get('/coaches', fn () => view('admin.coaches'));
    Route::get('/attendance', fn () => view('admin.attendance'));
    Route::get('/history', fn () => view('admin.history'));
});