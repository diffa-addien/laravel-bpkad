<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Berita extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * Tentukan nama tabel secara eksplisit.
     */
    protected $table = 'berita';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'judul',
        'slug',
        'isi_berita',
        'user_id',
    ];

    /**
     * Relasi ke model User (Penulis).
     */
    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}