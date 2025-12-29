<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController; // <--- JANGAN LUPA IMPORT INI
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. AUTHENTICATION ROUTES (Bisa diakses tanpa login) ---
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- 2. FITUR UTAMA MAHASISWA (Harus Login) ---
Route::middleware('auth')->group(function () {
    Route::controller(ComplaintController::class)->group(function () {

        Route::get('/home', 'index')->name('home');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/track', 'track')->name('track');
        Route::get('/detail/{id}', 'show')->name('detail');
        Route::get('/profile', 'profile')->name('profile');
        Route::get('/profile/edit', 'editProfile')->name('profile.edit');
        Route::patch('/profile/update', 'updateProfile')->name('profile.update');
        Route::delete('/hapus/{id}', 'destroy')->name('destroy');
    });
});

Route::middleware(['auth', 'admin'])->group(function () {

    // Halaman Dashboard Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Proses Update Status Laporan
    Route::patch('/admin/update/{id}', [AdminController::class, 'updateStatus'])->name('admin.update');

    // Proses Hapus Laporan oleh Admin
    Route::delete('/admin/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});
