<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel meetings.
     */
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id(); // Primary key meeting.
            $table->string('title'); // Judul pertemuan.
            $table->enum('type', ['editorial', 'article']); // Kategori jenis meeting.
            $table->longText('description')->nullable(); // Deskripsi panjang, opsional.
            $table->date('meeting_date'); // Tanggal pelaksanaan meeting.
            $table->time('start_time'); // Waktu mulai meeting.
            $table->time('end_time'); // Waktu selesai meeting.
            $table->longText('meeting_url')->nullable(); // Tautan meeting online bila ada.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel meetings.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
