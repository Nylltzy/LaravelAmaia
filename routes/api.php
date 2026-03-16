<?php

use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth/password')->group(function (): void {
    Route::post('/code', [PasswordResetController::class, 'sendCode']);
    Route::post('/code/verify', [PasswordResetController::class, 'verifyCode']);
    Route::post('/reset', [PasswordResetController::class, 'resetWithCode']);
});
