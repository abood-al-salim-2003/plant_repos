<?php
use App\Http\Controllers\Auth\PasswordOtpController;
use Illuminate\Support\Facades\Route;

Route::prefix('user/auth/password/otp')->group(function () {
    Route::get('/', [PasswordOtpController::class, 'showForm'])
        ->middleware('guest')
        ->name('password.otp.form');

    Route::post('/reset', [PasswordOtpController::class, 'resetFromBlade'])
        ->middleware('guest')
        ->name('password.otp.reset.web');
});
