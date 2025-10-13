<?php

namespace App\Http\Controllers;

use App\Models\Halaman;
use Illuminate\Http\Request;

class HalamanController extends Controller
{
    /**
     * Menampilkan konten halaman statis berdasarkan slug.
     */
    public function show(string $slug)
    {
        // Cari halaman berdasarkan slug. Jika tidak ditemukan, tampilkan error 404.
        // Pastikan data 'sambutan' dan 'kontak' juga bisa diakses via halaman ini jika perlu.
        $halaman = Halaman::where('slug', $slug)->firstOrFail();

        return view('pages.halaman.show', compact('halaman'));
    }
}