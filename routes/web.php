<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketTypeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FacilityController::class, 'landing'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');

    // Rute bawaan Breeze untuk menu dropdown profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:owner,staff'])->group(function () {
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    });

    Route::middleware(['role:owner'])->group(function () {
        Route::resource('facilities', FacilityController::class)->except(['create', 'show', 'edit']);
        Route::resource('ticket-types', TicketTypeController::class)->only(['index', 'update']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    });
});

require __DIR__.'/auth.php';