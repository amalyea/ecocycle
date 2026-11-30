<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware('role:donor,craftsman')->get('/dashboard/user', [DashboardController::class, 'user'])->name('dashboard.user');
    Route::middleware('role:admin')->get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    // Donation module: upload clothes + AI classification
    Route::middleware('role:donor')->controller(DonationController::class)->group(function () {
        Route::get('/donate', 'create')->name('donations.create');
        Route::post('/donate', 'store')->name('donations.store');
        Route::get('/donate/{item}', 'show')->name('donations.show');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';