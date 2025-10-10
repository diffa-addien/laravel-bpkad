<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController; // <-- Tambahkan ini
use App\Http\Controllers\HomeController; // <-- Tambahkan ini


// Ubah rute ini
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- RUTE BARU UNTUK BERITA ---
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');