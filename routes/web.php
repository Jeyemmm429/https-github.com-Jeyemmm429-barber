<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BarberDayOffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminRecordController;
use App\Http\Controllers\BarberRecordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customer routes
    Route::middleware('role:customer')->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::delete('appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    });

    // Admin (Barber) and Superadmin routes - update appointment status
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::patch('barber/records/{appointment}/status', [BarberRecordController::class, 'updateStatus'])->name('barber.records.updateStatus');
    });

    // Admin (Barber) routes
    Route::middleware('role:admin')->group(function () {
        Route::get('barber/records', [BarberRecordController::class, 'index'])->name('barber.records');
        Route::post('barber/day-offs', [BarberDayOffController::class, 'store'])->name('barber.day-offs.store');
        Route::delete('barber/day-offs/{dayOff}', [BarberDayOffController::class, 'destroy'])->name('barber.day-offs.destroy');
    });

    // Superadmin only routes
    Route::middleware('role:superadmin')->group(function () {
        Route::get('admin/records', [AdminRecordController::class, 'index'])->name('admin.records');
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::post('users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/settings.php';
