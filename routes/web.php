<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Petugas\PetugasDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Petugas\BarangMasukController as PetugasBarangMasukController;
use App\Http\Controllers\Petugas\AjuanBarangController;
use App\Http\Controllers\Petugas\PetugasProfilController;
use App\Http\Controllers\Petugas\PengambilanController;
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\ValidasiAjuanController;
use App\Http\Controllers\Admin\RakController;
use App\Http\Controllers\Admin\BarangMasukController as AdminBarangMasukController;
use App\Http\Controllers\Admin\BarangKeluarController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\LogPengambilanController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. RUTE UTK LEVEL ADMIN (Form Login & Aksi Login)
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin']);

// 3. RUTE UTK LEVEL PETUGAS (Form Login & Aksi Login)
Route::get('/petugas/login', [LoginController::class, 'showPetugasLoginForm'])->name('petugas.login');
Route::post('/petugas/login', [LoginController::class, 'petugasLogin']);

// 4. RUTE LOGOUT (Dipakai bersama)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// ==========================================================================
// 5. Area Dashboard Petugas (Proteksi Login Petugas)
// ==========================================================================
// ==========================================================================
// 5. Area Dashboard Petugas (Proteksi Login Petugas)
// ==========================================================================
Route::middleware('auth:petugas')->group(function () {
    
    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->name('petugas.dashboard');

    Route::get('/petugas/barang-masuk', [PetugasBarangMasukController::class, 'index'])
        ->name('petugas.barang-masuk.index');

    Route::get('/petugas/ajuan', [AjuanBarangController::class, 'index'])
        ->name('petugas.ajuan.index');
    
    Route::get('/petugas/profil', [PetugasProfilController::class, 'index'])->name('petugas.profil.index');
    Route::put('/petugas/profil/update', [PetugasProfilController::class, 'update'])->name('petugas.profil.update');
    
    // ====== TAMBAHKAN RUTE BARU INI DI SISI PETUGAS ======
    // Fitur Pengambilan Mandiri / Instan (Menggunakan Controller Barang Keluar Petugas)
    Route::get('/petugas/pengambilan', [App\Http\Controllers\Petugas\PengambilanController::class, 'index'])->name('petugas.pengambilan.index');
    Route::post('/petugas/pengambilan/store', [App\Http\Controllers\Petugas\PengambilanController::class, 'store'])->name('petugas.pengambilan.store');

    // Fitur Peminjaman Aset (Internal Kantor)
    Route::get('/petugas/peminjaman', [App\Http\Controllers\Petugas\PeminjamanController::class, 'index'])->name('petugas.peminjaman.index');
    Route::post('/petugas/peminjaman/store', [App\Http\Controllers\Petugas\PeminjamanController::class, 'store'])->name('petugas.peminjaman.store');
    Route::post('/petugas/peminjaman/kembali/{id}', [App\Http\Controllers\Petugas\PeminjamanController::class, 'kembalikan'])->name('petugas.peminjaman.kembalikan');
    // Fitur Chatbot Asisten Gudang
    Route::get('/petugas/chatbot', [App\Http\Controllers\Petugas\ChatbotController::class, 'index'])->name('petugas.chatbot.index');
    Route::post('/petugas/chatbot/send', [App\Http\Controllers\Petugas\ChatbotController::class, 'sendMessage'])->name('petugas.chatbot.send');
    Route::post('/ajuan/store', [AjuanBarangController::class, 'store'])->name('petugas.ajuan.store');
    });


// ==========================================================================
// 6. Area Dashboard Admin (Proteksi Login Admin)
// ==========================================================================
Route::middleware('auth:admin')->group(function () {
    
    // Halaman Utama Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Data Supplier
    Route::get('/admin/supplier', [SupplierController::class, 'index'])->name('admin.supplier.index');
    Route::post('/admin/supplier/store', [SupplierController::class, 'store'])->name('admin.supplier.store');
    Route::put('/admin/supplier/update/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');
    Route::delete('/admin/supplier/delete/{id}', [SupplierController::class, 'destroy'])->name('admin.supplier.destroy');

    // CRUD Data Akun Petugas
    Route::get('/admin/petugas', [PetugasController::class, 'index'])->name('admin.petugas.index');
    Route::post('/admin/petugas/store', [PetugasController::class, 'store'])->name('admin.petugas.store');
    Route::put('/admin/petugas/update/{id}', [PetugasController::class, 'update'])->name('admin.petugas.update');
    Route::delete('/admin/petugas/delete/{id}', [PetugasController::class, 'destroy'])->name('admin.petugas.destroy');

    // CRUD Data Master Barang
    Route::get('/admin/barang', [BarangController::class, 'index'])->name('admin.barang.index');
    Route::post('/admin/barang/store', [BarangController::class, 'store'])->name('admin.barang.store');
    Route::put('/admin/barang/update/{kode_brg}', [BarangController::class, 'update'])->name('admin.barang.update');
    Route::delete('/admin/barang/delete/{kode_brg}', [BarangController::class, 'destroy'])->name('admin.barang.destroy');

    // Validasi & Potong Stok Ajuan Barang Keluar
    Route::get('/admin/validasi', [ValidasiAjuanController::class, 'index'])->name('admin.validasi.index');
    Route::post('/admin/validasi/proses/{no_ajuan}', [ValidasiAjuanController::class, 'validasi'])->name('admin.validasi.proses');
    
    // Rute Data Rak Mandiri untuk Admin
    Route::get('/rak', [RakController::class, 'index'])->name('admin.rak.index');
    Route::post('/rak', [RakController::class, 'store'])->name('admin.rak.store');
    Route::put('/rak/{id}', [RakController::class, 'update'])->name('admin.rak.update');
    Route::delete('/rak/{id}', [RakController::class, 'destroy'])->name('admin.rak.destroy');

    // Rute Monitoring Barang Masuk untuk Admin
    Route::get('/admin/barang-masuk', [AdminBarangMasukController::class, 'index'])->name('admin.barang-masuk.index');
    Route::post('/admin/barang-masuk/store', [AdminBarangMasukController::class, 'store'])->name('admin.barang-masuk.store');
    Route::put('/admin/barang-masuk/update/{id}', [AdminBarangMasukController::class, 'update'])->name('admin.barang-masuk.update');
    Route::delete('/admin/barang-masuk/delete/{id}', [AdminBarangMasukController::class, 'destroy'])->name('admin.barang-masuk.destroy');
    
    // Data Barang Keluar
    Route::get('/admin/barang-keluar', [BarangKeluarController::class, 'index'])->name('admin.barang_keluar.index');
    Route::post('/admin/barang-keluar/store', [BarangKeluarController::class, 'store'])->name('admin.barang_keluar.store');
    Route::delete('/admin/barang-keluar/delete/{id}', [BarangKeluarController::class, 'destroy'])->name('admin.barang_keluar.destroy');
    Route::get('/admin/barang-keluar/cetak', [BarangKeluarController::class, 'cetakLaporan'])->name('admin.barang_keluar.cetak');
    
    // Profil Admin
    Route::get('/admin/profil', [ProfilController::class, 'index'])->name('admin.profil.index');
    Route::put('/admin/profil/update', [ProfilController::class, 'update'])->name('admin.profil.update');
   // Tambahkan ::class di belakang nama Controller
    Route::get('/admin/log-pengambilan', [App\Http\Controllers\Admin\LogPengambilanController::class, 'index'])->name('admin.log-pengambilan.index');
    Route::get('/admin/peminjaman', [App\Http\Controllers\Admin\PeminjamanAsetController::class, 'index'])->name('admin.peminjaman.index');
    Route::post('/admin/peminjaman/kembalikan/{id_peminjaman}', [App\Http\Controllers\Admin\PeminjamanAsetController::class, 'kembalikan'])->name('admin.peminjaman.kembalikan');
    // Route untuk menampilkan halaman utama chat (GET)
    Route::get('/admin/chatbot', [App\Http\Controllers\Admin\ChatbotController::class, 'index'])->name('admin.chatbot.index');

    // UBAH NAMA ROUTE DI SINI: Ganti ujungnya jadi .tanyakan agar tidak bentrok
    Route::post('/admin/chatbot/tanyakan', [App\Http\Controllers\Admin\ChatbotController::class, 'tanyakan'])->name('admin.chatbot.tanyakan');
  });