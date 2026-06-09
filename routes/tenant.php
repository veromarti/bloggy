<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantBlogController;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', [TenantBlogController::class, 'show'])->name('tenant.blog');
    Route::get('/dashboard', [TenantBlogController::class, 'dashboard'])->name('tenant.dashboard');
    Route::get('/dashboard/settings', [TenantBlogController::class, 'settings'])->name('tenant.settings');
    Route::put('/dashboard/settings', [TenantBlogController::class, 'updateSettings'])->name('tenant.settings.update');
    Route::post('/posts', [TenantBlogController::class, 'store'])->name('tenant.posts.store');
    Route::get('/posts/{post}/edit', [TenantBlogController::class, 'edit'])->name('tenant.posts.edit');
    Route::put('/posts/{post}', [TenantBlogController::class, 'update'])->name('tenant.posts.update');
    Route::delete('/posts/{post}', [TenantBlogController::class, 'destroy'])->name('tenant.posts.destroy');
});
