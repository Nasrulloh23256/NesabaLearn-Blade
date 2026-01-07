<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel meeting_attachments untuk menyimpan lampiran meeting.
     */
    public function up(): void
    {
        Schema::create('meeting_attachments', function (Blueprint $table) {
            $table->id(); // Primary key lampiran.
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete(); // Relasi ke meetings dengan hapus berantai.
            $table->string('title'); // Judul lampiran yang akan ditampilkan.
            $table->string('type')->default('file'); // Jenis lampiran, default file.
            $table->longText('path'); // Lokasi penyimpanan file pada storage.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel meeting_attachments saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_attachments');
    }
};
