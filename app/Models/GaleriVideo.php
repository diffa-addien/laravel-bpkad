<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriVideo extends Model
{
    use HasFactory;

    protected $table = 'galeri_videos';

    protected $fillable = [
        'judul',
        'youtube_url',
        'deskripsi',
    ];

    // Tambahkan properti ini untuk menyertakan accessor di output JSON/array
    protected $appends = ['embed_url'];

    /**
     * Accessor untuk mendapatkan URL embed YouTube.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function embedUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $url = $this->youtube_url;
                if (!$url) {
                    return null;
                }

                // Ekstrak ID video dari berbagai format URL YouTube
                preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);

                if (isset($matches[1])) {
                    return "https://www.youtube.com/embed/{$matches[1]}";
                }

                return null; // Kembalikan null jika URL tidak valid
            },
        );
    }
}