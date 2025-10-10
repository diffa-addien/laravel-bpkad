<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Halaman;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda dengan data dinamis.
     */
    public function index()
    {
        // 1. Ambil 3 berita terbaru
        $beritaTerbaru = Berita::latest()->take(3)->get();

        // 2. Ambil konten halaman "Sambutan"
        $sambutan = Halaman::where('slug', 'sambutan')->first();

        // 3. Kirim data ke view
        return view('pages.home', compact('beritaTerbaru', 'sambutan'));
    }
}