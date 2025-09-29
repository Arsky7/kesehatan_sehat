<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArticleController; // 1. Pastikan ArticleController di-import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// HALAMAN PUBLIK (Bisa diakses semua orang)
// =========================================================================

// Halaman Utama / Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Daftar Dokter
Route::get('/daftar-dokter', [DoctorController::class, 'index'])->name('doctors.index');

// Halaman Detail Dokter
Route::get('/doctors/{id}', [DoctorController::class, 'show'])->name('doctors.show');

// Halaman Artikel (SEKARANG MENGGUNAKAN CONTROLLER)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');


// =========================================================================
// RUTE AUTENTIKASI (Login, Register, Logout)
// =========================================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// =========================================================================
// HALAMAN DASHBOARD (Bisa diakses tanpa login)
// =========================================================================
Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');


// =========================================================================
// ROUTE FALLBACK (404)
// =========================================================================
Route::fallback(function () {
    return response('<h1>404 - Halaman Tidak Ditemukan</h1><p>Halaman yang Anda cari tidak ada.</p><a href="/">Kembali ke Beranda</a>', 404);
});

