<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard pakai UploadController
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UploadController::class, 'index'])->name('dashboard');
});

// Semua route ini hanya bisa diakses user yang login
Route::middleware(['auth'])->group(function () {

    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Hapus user
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Upload file
    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
    Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])->name('upload.destroy');
});

require __DIR__.'/auth.php';
