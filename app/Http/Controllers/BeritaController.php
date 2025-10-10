<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Menampilkan halaman daftar semua berita.
     */
    public function index()
    {
        // Ambil semua data berita, urutkan dari yang terbaru, dan gunakan paginasi
        $berita = Berita::with('penulis')->latest()->paginate(9);

        return view('pages.berita.index', compact('berita'));
    }

    /**
     * Menampilkan halaman detail satu berita berdasarkan slug.
     */
    public function show(string $slug)
    {
        // Cari berita berdasarkan slug, jika tidak ada maka akan menampilkan halaman 404
        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('pages.berita.show', compact('berita'));
    }
}