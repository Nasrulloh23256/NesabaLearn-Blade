<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel meeting_materials untuk materi pendukung meeting.
     */
    public function up(): void
    {
        Schema::create('meeting_materials', function (Blueprint $table) {
            $table->id(); // Primary key materi.
            $table->foreignId('meeting_id')->constrained()->onDelete('cascade'); // Relasi ke meeting dengan hapus berantai.
            $table->enum('type', ['content', 'video']); // Jenis materi: konten teks atau video.
            $table->string('name'); // Nama materi yang ditampilkan.
            $table->longText('content'); // Isi materi atau path video.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel meeting_materials saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_materials');
    }
};
