<?php

use App\Http\Controllers\Api\TenantController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::post('/tenants', [TenantController::class, 'store'])->name('api.tenants.store');
});
