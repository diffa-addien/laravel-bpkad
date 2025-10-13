<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\LaporanKeuangan;
use App\Models\ProdukHukum;
use Illuminate\Http\Request;

class InformasiPublikController extends Controller
{
    /**
     * Menampilkan daftar semua produk hukum.
     */
    public function produkHukum()
    {
        $dokumen = ProdukHukum::latest()->paginate(10);
        return view('pages.informasi.produk_hukum', compact('dokumen'));
    }

    /**
     * Menampilkan daftar semua laporan keuangan.
     */
    public function laporanKeuangan()
    {
        $laporan = LaporanKeuangan::orderBy('tahun', 'desc')->latest()->paginate(10);
        return view('pages.informasi.laporan_keuangan', compact('laporan'));
    }

    /**
     * Menampilkan daftar semua agenda.
     */
    public function agenda()
    {
        $agenda = Agenda::orderBy('tanggal', 'desc')->paginate(10);
        return view('pages.informasi.agenda', compact('agenda'));
    }
}