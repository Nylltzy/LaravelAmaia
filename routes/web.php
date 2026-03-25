<?php

use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\TenantController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\SettingsController;
use App\Models\Owner;
use App\Models\Tenant;
use Illuminate\Http\Request;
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
        return view('dashboard', [
            'ownerCount' => Owner::query()->count(),
            'tenantCount' => Tenant::query()->count(),
        ]);
    })->name('dashboard.index');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/owner', function () {
        return view('owner');
    })->name('owner.index');

    Route::get('/owner/print/{id}', function (Request $request, string $id) {
        return view('owner-print', [
            'owner' => (object) array_merge(['id' => $id], $request->query()),
        ]);
    })->name('owner.print');

    Route::get('/reports', function () {
        $user = auth()->user();
        return view('reports', compact('user'));
    })->name('reports.index');

    Route::get('/tenant', function () {
        return view('tenant');
    })->name('tenant.index');

    Route::get('/tenant/print/{id}', function (Request $request, string $id) {
        return view('tenant-print', [
            'tenant' => (object) array_merge(['id' => $id], $request->query()),
        ]);
    })->name('tenant.print');

    Route::get('/units', function () {
        return view('units');
    })->name('units.index');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/email', [SettingsController::class, 'updateEmail'])->name('settings.email.update');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');

    // API endpoints used by web forms
    Route::get('/api/tenants', [TenantController::class, 'index'])->name('api.tenants.index');
    Route::post('/api/tenants', [TenantController::class, 'store'])->name('api.tenants.store');
    Route::put('/api/tenants/{tenant}', [TenantController::class, 'update'])->name('api.tenants.update');
    Route::delete('/api/tenants/{tenant}', [TenantController::class, 'destroy'])->name('api.tenants.destroy');
    Route::get('/api/owners', [OwnerController::class, 'index'])->name('api.owners.index');
    Route::post('/api/owners', [OwnerController::class, 'store'])->name('api.owners.store');
    Route::put('/api/owners/{owner}', [OwnerController::class, 'update'])->name('api.owners.update');
    Route::delete('/api/owners/{owner}', [OwnerController::class, 'destroy'])->name('api.owners.destroy');
});
