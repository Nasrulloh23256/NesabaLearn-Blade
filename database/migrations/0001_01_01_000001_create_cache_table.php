<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel cache dan cache_locks bawaan Laravel.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary(); // Kunci cache utama.
            $table->mediumText('value'); // Nilai yang disimpan.
            $table->integer('expiration'); // Waktu kedaluwarsa cache (detik).
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary(); // Kunci cache utama.
            $table->string('owner'); // Identitas pemilik lock.
            $table->integer('expiration'); // Waktu kedaluwarsa cache (detik).
        });
    }

    /**
     * Menghapus tabel cache dan cache_locks saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
