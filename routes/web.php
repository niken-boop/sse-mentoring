<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\MenteeController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MentorDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    return view('home');
})->name('home');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Khusus Admin HSE
Route::middleware(['auth', 'role:admin_hse'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/mentees', [MenteeController::class, 'index'])->name('mentees.index');
    Route::post('/mentees', [MenteeController::class, 'store'])->name('mentees.store');
    Route::put('/mentees/{id}', [MenteeController::class, 'update'])->name('mentees.update');
    Route::delete('/mentees/{id}', [MenteeController::class, 'destroy'])->name('mentees.destroy');

    Route::get('/mentors', [MentorController::class, 'index'])->name('mentors.index');
    Route::post('/mentors', [MentorController::class, 'store'])->name('mentors.store');
    Route::put('/mentors/{id}', [MentorController::class, 'update'])->name('mentors.update');
    Route::delete('/mentors/{id}', [MentorController::class, 'destroy'])->name('mentors.destroy');
});

// Khusus Mentor
Route::middleware(['auth', 'role:mentor'])->group(function () {
    Route::get('/mentor/dashboard', [MentorDashboardController::class, 'index'])->name('mentor.dashboard');
});

// Evaluasi F002 (Admin HSE & Mentor dengan otorisasi di controller)
Route::middleware(['auth', 'role:admin_hse,mentor'])->group(function () {
    Route::get('/evaluasi-sse/{id?}', [EvaluasiController::class, 'show'])->name('evaluasi.sse');
    Route::post('/evaluasi-sse/{id}', [EvaluasiController::class, 'store'])->name('evaluasi.sse.store');
});
