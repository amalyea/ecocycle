<?php

use App\Http\Controllers\AdminDonationController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\CraftsmanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UpcycleController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authenticated
Route::middleware('auth')->group(function () {

    // Dashboards (role-based)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware('role:donor,craftsman')->name('dashboard.user');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('dashboard.admin');
    Route::get('/dashboard/impact', [ImpactController::class, 'index'])->name('dashboard.impact');

    // Upload clothes + AI classification (wearable -> donation, damaged -> upcycle)
    Route::middleware('role:donor')->controller(DonationController::class)->group(function () {
        Route::get('/donate', 'create')->name('donations.create');
        Route::post('/donate', 'store')->name('donations.store');
        Route::get('/donate/{item}', 'show')->name('donations.show');
    });

    // Upcycle page: login required. Guests are sent to /login first,
    // then returned here automatically after logging in (redirect()->intended()).
    Route::get('/upcycle', [UpcycleController::class, 'index'])->name('upcycle.index');
    Route::get('/upcycle/craftsmen/{craftsman}', [UpcycleController::class, 'show'])->name('upcycle.craftsman');
    
    // Old upcycle upload link -> shared AI upload form
    Route::get('/upcycle/start', [UpcycleController::class, 'create'])->name('upcycle.create');

    // Craftsman: workshop profile + upcycle queue
    Route::middleware('role:craftsman')->prefix('craftsman')->name('craftsman.')
        ->controller(CraftsmanController::class)->group(function () {
            Route::get('/profile', 'editProfile')->name('profile.edit');
            Route::put('/profile', 'updateProfile')->name('profile.update');
            Route::get('/requests', 'index')->name('requests.index');
            Route::post('/requests/{upcycleRequest}/accept', 'accept')->name('requests.accept');
            Route::post('/requests/{upcycleRequest}/start', 'start')->name('requests.start');
            Route::post('/requests/{upcycleRequest}/complete', 'complete')->name('requests.complete');
        });

    // Admin review of items flagged by the AI
    Route::middleware('role:admin')->controller(AdminReviewController::class)->group(function () {
        Route::get('/admin/review/{item}', 'show')->name('admin.review.show');
        Route::post('/admin/review/{item}', 'update')->name('admin.review.update');
    });

    // Admin: donation handover (schedule + complete)
    Route::middleware('role:admin')->prefix('admin/donations')->name('admin.donations.')
        ->controller(AdminDonationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{item}/schedule', 'schedule')->name('schedule');
            Route::post('/{item}/complete', 'complete')->name('complete');
        });

    // Profile (personal data + tracking) and Settings (password, delete account)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';