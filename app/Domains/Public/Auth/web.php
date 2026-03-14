<?php

use Illuminate\Support\Facades\Route;

use App\Domains\Public\Auth\Http\Controllers\AuthenticatedSessionController;
use App\Domains\Public\Auth\Http\Controllers\ConfirmablePasswordController;
use App\Domains\Public\Auth\Http\Controllers\EmailVerificationController;
use App\Domains\Public\Auth\Http\Controllers\EmailVerificationNotificationController;
use App\Domains\Public\Auth\Http\Controllers\EmailVerificationPromptController;
use App\Domains\Public\Auth\Http\Controllers\NewPasswordController;
use App\Domains\Public\Auth\Http\Controllers\PasswordResetLinkController;
use App\Domains\Public\Auth\Http\Controllers\RegisteredUserController;
use App\Domains\Public\Auth\Http\Controllers\VerifyEmailController;
use App\Domains\Public\Auth\Http\Controllers\RoleSelectionController;


Route::get('verify-email', [EmailVerificationController::class, 'verify'])->name('verification.verify');
Route::post('resend-email-verification', [EmailVerificationController::class, 'resendEmailVerification'])->name('verification.resend');
Route::get('verification-notice', [EmailVerificationController::class, 'notice'])->name('verification.notice');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])
        ->middleware('throttle:6,1');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/select-role', [RoleSelectionController::class, 'show'])->name('role.selection');
    Route::post('/select-role', [RoleSelectionController::class, 'store'])->name('role.store');
    Route::post('/clear-role', [RoleSelectionController::class, 'clear'])->name('role.clear');
});