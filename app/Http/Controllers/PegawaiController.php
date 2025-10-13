<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // Tentukan urutan kelembagaan agar konsisten
    private const KELEMBAGAAN_ORDER = [
        'Sekretariat',
        'Bidang Anggaran',
        'Bidang Akuntansi',
        'Bidang Aset',
        'Bidang Pendapatan',
    ];

    /**
     * Menampilkan halaman profil pegawai dengan tab.
     */
    public function index()
    {
        // Ambil semua pegawai dan kelompokkan berdasarkan kelembagaan
        $pegawaiGrouped = Pegawai::all()->groupBy('kelembagaan');

        // Urutkan grup berdasarkan urutan yang sudah kita tentukan
        $pegawaiByKelembagaan = collect(self::KELEMBAGAAN_ORDER)
            ->mapWithKeys(function ($kelembagaan) use ($pegawaiGrouped) {
                return [$kelembagaan => $pegawaiGrouped->get($kelembagaan, collect())];
            })
            ->filter(fn ($group) => $group->isNotEmpty()); // Opsional: Hapus tab jika tidak ada pegawai

        return view('pages.pegawai.index', [
            'pegawaiByKelembagaan' => $pegawaiByKelembagaan,
            'kelembagaanOrder' => self::KELEMBAGAAN_ORDER
        ]);
    }
}