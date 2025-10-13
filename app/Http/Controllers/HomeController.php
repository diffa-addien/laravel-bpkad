<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Halaman;
use App\Models\Slider; // <-- Tambahkan ini
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 berita terbaru
        $beritaTerbaru = Berita::latest()->take(3)->get();

        // Ambil konten halaman "Sambutan"
        $sambutan = Halaman::where('slug', 'sambutan')->first();

        $agendaTerbaru = Agenda::where('tanggal', '>=', now()->toDateString())
                            ->orderBy('tanggal', 'asc')
                            ->take(5)
                            ->get();

        // --- LOGIKA BARU UNTUK SLIDER ---
        // Ambil semua slider yang statusnya visible/aktif, urutkan berdasarkan urutan
        $sliders = Slider::where('is_visible', true)->orderBy('urutan', 'asc')->get();

        // Kirim semua data ke view
        return view('pages.home', compact('beritaTerbaru', 'sambutan', 'sliders', 'agendaTerbaru'));
    }
}