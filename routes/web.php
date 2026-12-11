<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpaRegistrationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::redirect('/', '/register-customer');

Route::view('/register-customer', 'register-customer')->name('customer.register');
Route::view('/register-business', 'register-business')->name('business.register');
Route::post('/register-business', [SpaRegistrationController::class, 'store'])->name('business.store');
Route::view('/register-business/completed', 'register-business-completed')->name('business.completed');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');

Route::prefix('admin')->name('admin.')->middleware(EnsureUserIsAdmin::class)->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/spa-approvals', [AdminController::class, 'spaApprovals'])->name('spa-approvals');
    Route::patch('/spas/{spa}/status', [AdminController::class, 'updateSpaStatus'])->name('spas.status');
    Route::get('/spas/{spa}/documents/{document}/{index?}', [AdminController::class, 'document'])
        ->whereNumber('index')
        ->name('spas.documents');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
