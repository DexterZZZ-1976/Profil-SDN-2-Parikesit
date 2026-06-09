<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PrestasiSiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\AuthController;

// ===================================
// ALL USER (PUBLIK)
// ===================================

Route::get('/', [BerandaController::class, 'index']);
Route::get('/profil', [\App\Http\Controllers\ProfilController::class, 'index']);

// Guru
Route::get('/guru', [GuruController::class, 'index']);
Route::get('/guru/detail/{id}', [GuruController::class, 'show'])->name('guru.show');

// Siswa
Route::get('/siswa', [SiswaController::class, 'publicIndex'])->name('siswa.public');
Route::get('/siswa/detail/{id}', [SiswaController::class, 'show'])->name('siswa.show');

// Fasilitas
Route::get('/fasilitas', [FasilitasController::class, 'publicIndex']);

// Galeri & Prestasi Publik
Route::get('/galeri', [GaleriController::class, 'galeriUtama']);
Route::get('/galeri/prestasi', [GaleriController::class, 'prestasi']);
Route::get('/galeri/kegiatan', [GaleriController::class, 'kegiatan']);

// Kontak Publik
Route::get('/kontak', [KontakController::class, 'index']);
Route::post('/kontak/kirim', [PesanController::class, 'store'])->name('pesan.store');


// ===================================
// ADMIN PANEL
// ===================================

// Rute Login & Logout (Diletakkan di luar prefix admin agar URL tidak double)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- GRUP PREFIX ADMIN ---
// Semua rute di dalam grup ini otomatis diawali dengan "/admin"
Route::prefix('admin')->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', function () { return view('admin.dashboard'); });

    // BERANDA (Sudah disesuaikan menjadi /beranda agar cocok dengan sidebar)
    Route::get('/beranda-edit', [BerandaController::class, 'edit'])->name('beranda.edit');
    Route::put('/beranda/update', [BerandaController::class, 'update'])->name('beranda.update');

    // PROFIL
    Route::get('/profil-edit', [\App\Http\Controllers\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update', [\App\Http\Controllers\ProfilController::class, 'update'])->name('profil.update');

    // GURU
    Route::get('/guru', [GuruController::class, 'adminIndex'])->name('guru.index');
    Route::get('/guru/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');

    // SISWA
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // FASILITAS (Sudah disesuaikan menjadi /fasilitas agar cocok dengan sidebar)
    Route::get('/fasilitas', [FasilitasController::class, 'index']);
    Route::post('/fasilitas', [FasilitasController::class, 'store']);
    Route::get('/fasilitas/create', [FasilitasController::class, 'create']);
    Route::put('/fasilitas/update-header', [FasilitasController::class, 'updateHeader']);
    Route::get('/fasilitas/{id}/edit', [FasilitasController::class, 'edit']);
    Route::put('/fasilitas/{id}/update-foto', [FasilitasController::class, 'updateFoto']);
    Route::put('/fasilitas/{id}', [FasilitasController::class, 'update']);
    Route::delete('/fasilitas/{id}', [FasilitasController::class, 'destroy']);

    // GALERI UTAMA
    Route::get('/galeri', function () { return view('admin.galeri-edit'); });

    // PRESTASI
    Route::get('/prestasi', [GaleriController::class, 'adminPrestasi'])->name('prestasi.index');
    Route::get('/prestasi/create', [GaleriController::class, 'createPrestasi'])->name('prestasi.create');
    Route::post('/prestasi', [GaleriController::class, 'storePrestasi'])->name('prestasi.store');
    Route::get('/prestasi/{id}/edit', [GaleriController::class, 'editPrestasi'])->name('prestasi.edit');
    Route::put('/prestasi/{id}', [GaleriController::class, 'updatePrestasi'])->name('prestasi.update');
    Route::delete('/prestasi/{id}', [GaleriController::class, 'destroyPrestasi'])->name('prestasi.destroy');

    // KEGIATAN
    Route::get('/kegiatan', [GaleriController::class, 'adminKegiatan'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [GaleriController::class, 'createKegiatan'])->name('kegiatan.create');
    Route::post('/kegiatan', [GaleriController::class, 'storeKegiatan'])->name('kegiatan.store');
    Route::get('/kegiatan/{id}/edit', [GaleriController::class, 'editKegiatan'])->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [GaleriController::class, 'updateKegiatan'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [GaleriController::class, 'destroyKegiatan'])->name('kegiatan.destroy');

    // KONTAK
    Route::get('/kontak', [KontakController::class, 'edit'])->name('kontak.edit');
    Route::put('/kontak/update', [KontakController::class, 'update'])->name('kontak.update');
    
    // PESAN
    Route::get('/pesan', [PesanController::class, 'adminIndex'])->name('pesan.index');
    Route::delete('/pesan/{id}', [PesanController::class, 'destroy'])->name('pesan.destroy');

    // PENGATURAN
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
});