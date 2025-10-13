<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Pegawai extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'kelembagaan', // <-- Tambahkan ini
        'deskripsi',   // <-- Tambahkan ini
    ];
}