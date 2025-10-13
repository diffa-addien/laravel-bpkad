<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\InformasiPublikController;
use App\Http\Controllers\GaleriController; 
use App\Http\Controllers\PegawaiController; 


// Ubah rute ini
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- RUTE BARU UNTUK BERITA ---
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/halaman/{slug}', [HalamanController::class, 'show'])->name('halaman.show');

Route::get('/produk-hukum', [InformasiPublikController::class, 'produkHukum'])->name('informasi.produk_hukum');
Route::get('/laporan-keuangan', [InformasiPublikController::class, 'laporanKeuangan'])->name('informasi.laporan_keuangan');
Route::get('/agenda', [InformasiPublikController::class, 'agenda'])->name('informasi.agenda');

Route::get('/galeri/foto', [GaleriController::class, 'fotoIndex'])->name('galeri.foto');
Route::get('/galeri/video', [GaleriController::class, 'videoIndex'])->name('galeri.video');
Route::get('/profil-pegawai', [PegawaiController::class, 'index'])->name('profil.pegawai');
