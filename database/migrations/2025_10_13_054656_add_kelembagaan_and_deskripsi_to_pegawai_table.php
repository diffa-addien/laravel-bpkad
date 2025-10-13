<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            // Tambahkan kolom kelembagaan setelah kolom 'jabatan'
            $table->string('kelembagaan')->after('jabatan')->nullable();
            // Tambahkan kolom deskripsi setelah kolom 'kelembagaan'
            $table->longText('deskripsi')->after('kelembagaan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropColumn(['kelembagaan', 'deskripsi']);
        });
    }
};