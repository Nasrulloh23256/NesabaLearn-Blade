<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel quiz_questions untuk menampung pertanyaan kuis.
     */
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id(); // Primary key pertanyaan.
            $table->foreignId('quiz_id')->constrained()->onDelete('cascade'); // Relasi ke kuis induk.
            $table->string('question'); // Teks pertanyaan.
            $table->enum('type', ['essay', 'multiple_choice']); // Jenis pertanyaan (esai atau pilihan ganda).
            $table->string('score')->nullable(); // Skor untuk pertanyaan, opsional.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel quiz_questions saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
