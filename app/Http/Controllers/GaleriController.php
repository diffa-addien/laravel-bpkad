<?php

namespace App\Http\Controllers;

use App\Models\GaleriFoto;
use App\Models\GaleriVideo;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Menampilkan halaman galeri foto.
     */
    public function fotoIndex()
    {
        $fotos = GaleriFoto::latest()->paginate(12); // Paginasi 12 item per halaman
        return view('pages.galeri.foto', compact('fotos'));
    }

    /**
     * Menampilkan halaman galeri video.
     */
    public function videoIndex()
    {
        $videos = GaleriVideo::latest()->paginate(9); // Paginasi 9 item per halaman
        return view('pages.galeri.video', compact('videos'));
    }
}