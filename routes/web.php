<?php

use App\Http\Controllers\UserTenantController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', [UserTenantController::class, 'create'])->name('users.create');
        Route::post('/users', [UserTenantController::class, 'store'])->name('users.store');
    });
}
