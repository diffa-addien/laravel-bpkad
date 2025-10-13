<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProdukHukum extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'produk_hukum';

    protected $fillable = [
        'judul',
    ];
}