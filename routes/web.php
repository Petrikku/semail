<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProfileController;

// Routes untuk Guest (public access)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes untuk File Upload (bisa diakses guest)
Route::get('/files', [FileController::class, 'index'])->name('files.index');
Route::get('/files/create', [FileController::class, 'create'])->name('files.create');
Route::post('/files/store', [FileController::class, 'store'])->name('files.store');
Route::get('/files/download/{id}', [FileController::class, 'download'])->name('files.download');

// Routes yang memerlukan login
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    
    // File management (hanya user yang login bisa hapus)
    Route::delete('/files/delete/{id}', [FileController::class, 'destroy'])->name('files.destroy');
    
    // Schedule management (hanya user yang login)
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules/store', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::get('/schedules/edit/{id}', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('/schedules/update/{id}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/delete/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::post('/schedules/send-emails', [ScheduleController::class, 'sendEmails'])->name('schedules.send-emails');
});

// Authentication routes (dari Laravel UI)
Auth::routes();