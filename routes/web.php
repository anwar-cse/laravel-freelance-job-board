<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect home to jobs list
Route::get('/', [JobController::class, 'index']);

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public job routes (accessible without authentication)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/high-value', [JobController::class, 'highValue'])->name('jobs.high-value');

// Profile routes (requires authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Protected job creation routes with profile completeness check
// IMPORTANT: Must come BEFORE /jobs/{job} to avoid route conflict
Route::middleware(['ensure.profile.complete'])->group(function () {
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
});

// Job detail route - must come AFTER /jobs/create
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
