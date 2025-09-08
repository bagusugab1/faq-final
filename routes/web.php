<?php

use App\Http\Controllers\Admin\SubLayananController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MasukanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// --- RUTE HALAMAN UTAMA & OTENTIKASI ---
Route::get('/', [LandingPageController::class, 'index']);
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Rute untuk menerima masukan dari landing page
Route::post('/masukan', [MasukanController::class, 'store'])->name('masukan.store');

// --- GRUP RUTE PANEL ADMIN (Membutuhkan Autentikasi) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Rute Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Grup Rute HANYA untuk SUPER ADMIN
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('unit_kerja', UnitKerjaController::class);
    });

    // Grup Rute HANYA untuk ADMIN BIDANG
    Route::middleware(['role:admin_bidang'])->group(function () {
        Route::resource('masukan', MasukanController::class);
        Route::resource('layanan', LayananController::class);
        Route::resource('faq', FaqController::class);
        Route::resource('sublayanan', SubLayananController::class);
    });

    // Rute AJAX untuk Layanan dan Sub Layanan
    // Rute ini tidak memiliki awalan 'admin' tambahan.
    Route::get('faq/get-layanan/{unitKerjaId}', [FaqController::class, 'getLayananByUnitKerja'])->name('faq.get-layanan');
    Route::get('faq/get-sublayanan/{layananId}', [FaqController::class, 'getSublayananByLayanan'])->name('faq.get-sublayanan');
});
Route::get('/search-faq', [LandingPageController::class, 'search'])->name('faq.search');

