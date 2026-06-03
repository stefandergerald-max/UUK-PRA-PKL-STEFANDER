<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Peminjam;

// Route untuk Halaman Utama/Dashboard (Bisa disesuaikan nanti)
Route::get('/', function () {
    return view('welcome');
});

// CRUD Barang (Fitur Wajib)
Route::resource('barang', BarangController::class);

// CRUD Peminjaman (Fitur Wajib)
Route::resource('peminjaman', PeminjamanController::class);

// Route Khusus untuk Aksi Pengembalian Barang
Route::post('peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

// =======================================================
// RUTE UNTUK GUEST (Hanya bisa diakses jika BELUM login)
// =======================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// =======================================================
// RUTE PROTECTED (Hanya bisa diakses jika SUDAH login)
// =======================================================
Route::middleware('auth')->group(function () {

    // Halaman Utama (Dashboard)
    Route::get('/', function () {
        $totalBarang = Barang::sum('stok');
        $barangRusak = Barang::where('kondisi_barang', '!=', 'Baik')->count();
        $totalDipinjam = Peminjaman::where('status_peminjaman', 'Dipinjam')->sum('jumlah_pinjam');
        $totalSiswa = Peminjam::count();

        return view('dashboard', compact('totalBarang', 'barangRusak', 'totalDipinjam', 'totalSiswa'));
    })->name('dashboard');

    // Resource CRUD
    Route::resource('barang', BarangController::class);
    Route::resource('peminjaman', PeminjamanController::class);

    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
