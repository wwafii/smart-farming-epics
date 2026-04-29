<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Routes (Pengguna Disabilitas)
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/tutorial', [PublicController::class, 'tutorial'])->name('tutorial');
Route::get('/guide', [PublicController::class, 'guide'])->name('guide');
Route::get('/status-tanaman', [PublicController::class, 'plantStatus'])->name('plant-status');

// Protected Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Pengelola & Developer
    Route::middleware(['can:access-admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/sensors', [AdminController::class, 'sensors'])->name('admin.sensors');
        Route::get('/admin/control', [AdminController::class, 'control'])->name('admin.control');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
        Route::get('/admin/sales', [AdminController::class, 'sales'])->name('admin.sales');
        Route::post('/admin/sales', [AdminController::class, 'storeSale'])->name('admin.sales.store');
        Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('/admin/reports/export', [AdminController::class, 'exportMonthlyReport'])->name('admin.reports.export');
    });

    // Developer Only
    Route::middleware(['can:access-developer'])->group(function () {
        Route::get('/developer/logs', [DeveloperController::class, 'logs'])->name('developer.logs');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
