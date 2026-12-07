
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboard;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ROUTE UNTUK PENGGUNA YANG SUDAH LOGIN
Route::middleware(['auth'])->group(function () {

    // REDIRECT DASHBOARD BERDASARKAN ROLE
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');

    // PROFILE BAWAAN LARAVEL BREEZE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // DASHBOARD CUSTOMER
    Route::middleware('role:customer')
        ->prefix('customer')
        ->name('customer.')
        ->group(function () {

            Route::get('/dashboard', [CustomerDashboard::class, 'index'])
                ->name('dashboard');

        });

    // DASHBOARD EMPLOYEE
    Route::middleware('role:employee')
        ->prefix('employee')
        ->name('employee.')
        ->group(function () {

            Route::get('/dashboard', [EmployeeDashboard::class, 'index'])
                ->name('dashboard');

        });

    // DASHBOARD OWNER
    Route::middleware('role:owner')
        ->prefix('owner')
        ->name('owner.')
        ->group(function () {

            Route::get('/dashboard', [OwnerDashboard::class, 'index'])
                ->name('dashboard');

        });

});

// AUTHENTICATION LARAVEL BREEZE
require __DIR__.'/auth.php';
