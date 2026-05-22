<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\PatientProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if (! $request->user()) {
        return redirect()->route('login');
    }

    if (! $request->user()->hasVerifiedEmail()) {
        return redirect()->route('verification.notice');
    }

    if (! (bool) $request->session()->get('two_factor_confirmed', false)) {
        return redirect()->route('two-factor.show');
    }

    return redirect()->route('patient.profile.edit');
});

Route::middleware('guest')->group(function (): void {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('email/verify', fn () => view('auth.verify-email'))
        ->name('verification.notice');

    Route::get('email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.show');
    Route::post('two-factor-challenge', [TwoFactorChallengeController::class, 'store'])->name('two-factor.store');
    Route::post('two-factor-challenge/resend', [TwoFactorChallengeController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('two-factor.resend');

    Route::middleware(['verified', 'twofactor'])->group(function (): void {
        Route::get('patient/profile', [PatientProfileController::class, 'edit'])->name('patient.profile.edit');
        Route::post('patient/profile', [PatientProfileController::class, 'update'])->name('patient.profile.update');
        Route::get('patient/{sickness}', [PatientProfileController::class, 'show'])->name('patient.sickness.show');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    });
});
