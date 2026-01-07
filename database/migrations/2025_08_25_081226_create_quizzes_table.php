<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel quizzes sebagai induk data kuis.
     */
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id(); // Primary key kuis.
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade'); // Relasi ke meeting, hapus berantai.
            $table->string('title'); // Judul kuis.
            $table->text('description'); // Deskripsi ringkas kuis.
            $table->timestamp('start_time')->nullable(); // Waktu mulai kuis (opsional).
            $table->timestamp('end_time')->nullable(); // Waktu berakhir kuis (opsional).
            $table->string('minimum_score')->nullable(); // Skor minimum kelulusan kuis.
            $table->integer('time_limit')->nullable(); // Batas waktu pengerjaan dalam menit.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel quizzes saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
