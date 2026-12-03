<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------
// PUBLIK (tanpa login)
// ---------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');

// URL lama pertemuan 9. Form dummy diganti form enrollment yang memakai database.
Route::redirect('/pendaftaran', '/enrollments/create');

// Sisa kursi untuk Ajax (dipakai form staff dan form registrasi visitor).
Route::get('/courses/{course}/availability', [CourseController::class, 'availability'])
    ->name('courses.availability');

// UAS 15: registrasi visitor ke course.
Route::get('/registrasi', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/registrasi', [RegistrationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('registration.store');

// ---------------------------------------------------------------
// LOGIN, DAFTAR AKUN, LUPA PASSWORD (UAS 14)
// ---------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// ---------------------------------------------------------------
// SEMUA PENGGUNA YANG SUDAH LOGIN: logout, profil sendiri
// ---------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ---------------------------------------------------------------
// STAFF (Admin dan Operator): lihat, tambah, edit
// ---------------------------------------------------------------
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('courses', CourseController::class)->except(['destroy']);
    Route::resource('participants', ParticipantController::class)->except(['destroy']);
    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);
});

// ---------------------------------------------------------------
// KHUSUS ADMIN: hapus data dan kelola akun staff
// ---------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::resource('staff', StaffController::class)
        ->parameters(['staff' => 'user'])
        ->except(['show']);
});
