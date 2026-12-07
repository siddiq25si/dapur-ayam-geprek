<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPelangganController;
use App\Http\Controllers\AdminPengaturanController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PelangganPesananController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. ZONA PUBLIK / GUEST
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu.katalog');

// Keranjang Belanja (Session)
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{menu}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/update/{id_menu}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/hapus/{id_menu}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// Rute Autentikasi Pelanggan
Route::middleware('guest:pelanggan')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logoutPelanggan'])
    ->middleware(['auth:pelanggan', 'checkrole:pelanggan'])
    ->name('logout');

// ==========================================
// 2. ZONA PELANGGAN (Wajib Login & Role Pelanggan)
// ==========================================
Route::middleware(['auth:pelanggan', 'checkrole:pelanggan'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan-saya', [PelangganPesananController::class, 'index'])->name('pelanggan.pesanan.index');
    Route::get('/pesanan-saya/{pesanan}', [PelangganPesananController::class, 'show'])->name('pelanggan.pesanan.show');
    Route::post('/pesanan-saya/{pesanan}/pembayaran', [PelangganPesananController::class, 'uploadBukti'])->name('pelanggan.pembayaran.upload');
});

// ==========================================
// 3. ZONA ADMIN DASHBOARD (Wajib Login & Role Admin)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'loginAdmin'])->name('login.post');
    });

    Route::middleware(['auth:admin', 'checkrole:admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logoutAdmin'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('menu', AdminMenuController::class)->except(['show']);

        // Kelola Pesanan & Verifikasi Pembayaran
        Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
        Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.update-status');
        Route::patch('/pembayaran/{pembayaran}/verifikasi', [AdminPesananController::class, 'verifikasiPembayaran'])->name('pembayaran.verifikasi');

        // Data Pelanggan
        Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');

        Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/galeri', [AdminPengaturanController::class, 'uploadGaleri'])->name('pengaturan.galeri.upload');
        Route::delete('/pengaturan/galeri/{galeri}', [AdminPengaturanController::class, 'hapusGaleri'])->name('pengaturan.galeri.hapus');
    });
});
