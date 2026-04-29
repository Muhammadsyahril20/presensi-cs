<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PresensiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Route Halaman Utama otomatis ke login
Route::get('/', function () {
    // Jika user sudah berhasil login
    if (auth()->check()) {
        // Jika yang login admin, arahkan ke dashboard admin
        if (auth()->user()->email === 'admin@pelindo.com') {
            return redirect()->route('admin.dashboard');
        }
        // Jika yang login CS biasa, arahkan ke Beranda
        return redirect()->route('user.beranda');
    }
    
    // Jika belum login, baru lempar ke halaman login
    return redirect('/login');
});

// 2. ROUTE KHUSUS ADMIN
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Kelola User
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::post('/admin/tambah-user', [AdminController::class, 'storeUser'])->name('admin.users.store');    
    // Fitur Scan QR Admin
    Route::get('/admin/scan', [AdminController::class, 'scanQR'])->name('admin.scan');
    Route::post('/admin/scan/process', [AdminController::class, 'processScanQR'])->name('admin.scan.process');
    Route::get('/admin/izin', [App\Http\Controllers\AdminController::class, 'daftarIzin'])->name('admin.izin');
Route::post('/admin/izin/{id}/proses', [App\Http\Controllers\AdminController::class, 'prosesIzin'])->name('admin.izin.proses');
    // Rekap Data
    Route::get('/admin/rekap', [AdminController::class, 'rekap'])->name('admin.rekap');
    Route::get('/admin/rekap-bulanan', [App\Http\Controllers\AdminController::class, 'rekapBulanan'])->name('admin.rekap.bulanan');
    Route::get('/admin/rekap-bulanan/excel', [App\Http\Controllers\AdminController::class, 'exportExcel'])->name('admin.rekap.excel');
    Route::get('/admin/rekap-bulanan/{id}/detail', [App\Http\Controllers\AdminController::class, 'detailBulanan'])->name('admin.rekap.detail');
Route::post('/admin/rekap-bulanan/update', [App\Http\Controllers\AdminController::class, 'updateKehadiran'])->name('admin.rekap.update');
});

// 3. ROUTE KHUSUS USER (CS)
Route::middleware(['auth'])->group(function () {
    // Menu Sidebar & Beranda
    Route::get('/info-pelindo', function () {
        return view('user.info');
    })->name('user.info');
    Route::get('/beranda', [UserController::class, 'beranda'])->name('user.beranda');
    Route::get('/my-idcard', [UserController::class, 'idCard'])->name('user.idcard');
    
    // === ROUTE PROFIL & PASSWORD (YANG BARU) ===
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('user.profile.edit');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    
    // Rute Riwayat & Izin
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('user.riwayat');
    Route::get('/izin', [UserController::class, 'izin'])->name('user.izin');
    // Route untuk fitur Izin
    Route::get('/izin', [App\Http\Controllers\UserController::class, 'izin'])->name('user.izin');
    Route::post('/izin/submit', [App\Http\Controllers\UserController::class, 'submitIzin'])->name('user.izin.submit');
    // Route untuk Riwayat Izin User
    Route::get('/riwayat-izin', [App\Http\Controllers\UserController::class, 'riwayatIzin'])->name('user.riwayat-izin');
    Route::post('/izin/{id}/batalkan', [App\Http\Controllers\UserController::class, 'batalkanIzin'])->name('user.izin.batalkan');
    // Fitur Presensi & Selfie User
    Route::get('/presensi/selfie', [PresensiController::class, 'formSelfie'])->name('user.selfie');
    Route::post('/presensi/selfie/submit', [UserController::class, 'submitSelfie'])->name('user.selfie.submit');
});

// 4. INI BAGIAN PENTING DARI BREEZE (Jangan dihapus!)
// Memuat semua route login, logout, register bawaan Breeze
require __DIR__.'/auth.php';