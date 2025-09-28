<?php

use CNT\User\Http\Controllers\AuthUserController;
use CNT\User\Http\Controllers\UserController;
use CNT\User\Http\Controllers\UserPanelController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth.manager'])->name('manager.')->prefix('manager')->group(function () {
    Route::resource('users', UserController::class);
});

Route::middleware(['web', 'guest'])->name('auth.')->prefix('auth')->group(function () {
    // Registration
    Route::get('register', [AuthUserController::class, 'showRegister'])->name('show-register');
    Route::post('register', [AuthUserController::class, 'register'])->name('register');

    // Login
    Route::get('login', [AuthUserController::class, 'showLogin'])->name('show-login');
    Route::post('login', [AuthUserController::class, 'login'])->name('login');

    Route::get('forgot-password', [AuthUserController::class, 'showResetPassword'])->name('show-forget-password');
    Route::post('forgot-password', [AuthUserController::class, 'forgotPassword'])->name('forgot-password');
    Route::get('show-forgot-password/{key}', [AuthUserController::class, 'confirmForgotPassword'])->name('confirm-forgot-password');
});

// ==========================
// Verification & Resend Code Routes
// ==========================
Route::middleware('web')->name('auth.')->prefix('auth')->group(function () {
    Route::get('verify/{key}', [AuthUserController::class, 'showVerify'])->name('show-verify');
    Route::post('verify/{key}', [AuthUserController::class, 'verify'])->name('verify');

    // Limit resend attempts with throttle middleware (2 requests per minute)
    Route::post('resend-code', [AuthUserController::class, 'resendCode'])
        ->middleware('throttle:2,1')
        ->name('resend-code');
});


Route::middleware(['web', 'auth', 'verified'])->name('dashboard.')->prefix('dashboard')->group(function () {
    Route::get('/', [UserPanelController::class, 'index'])->name('user-index');
    Route::get('/profile', [UserPanelController::class, 'profile'])->name('user-profile');
});
