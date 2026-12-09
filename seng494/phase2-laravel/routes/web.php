<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('doctors.index'));

// Breeze sends users here after login.
Route::get('/dashboard', fn () => redirect()->route('appointments.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Admin only: add, edit and delete doctors.
    // Registered before the public doctor routes so /doctors/create is not read as /doctors/{doctor}.
    Route::middleware('admin')->group(function () {
        Route::resource('doctors', DoctorController::class)->except(['index', 'show']);
    });

    // Every logged-in user: browse doctors, live search (AJAX).
    Route::get('/doctors/search', [DoctorController::class, 'search'])->name('doctors.search');
    Route::resource('doctors', DoctorController::class)->only(['index', 'show']);

    // Every logged-in user: book and manage appointments.
    // Users only see their own; admins see all (checked in the controller).
    Route::resource('appointments', AppointmentController::class)->except(['show']);

    // Breeze profile routes.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
