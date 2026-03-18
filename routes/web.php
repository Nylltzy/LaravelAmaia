<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/forgot-password', function () {
        return view('forgotpassword');
    })->name('password.request');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard.index');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/owner', function () {
        return view('owner');
    })->name('owner.index');

    Route::get('/reports', function () {
        return view('reports');
    })->name('reports.index');

    Route::get('/tenant', function () {
        return view('tenant');
    })->name('tenant.index');

    Route::get('/units', function () {
        return view('units');
    })->name('units.index');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/email', [SettingsController::class, 'updateEmail'])->name('settings.email.update');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');

    // API endpoints used by web forms
    Route::post('/api/tenants', [TenantController::class, 'store'])->name('api.tenants.store');
    Route::post('/api/owners', [OwnerController::class, 'store'])->name('api.owners.store');
});



