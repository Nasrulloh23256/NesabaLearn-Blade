<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel quiz_answers untuk menyimpan jawaban peserta.
     */
    public function up(): void
    {
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id(); // Primary key jawaban.
            $table->foreignId('quiz_attempt_id')->constrained('quiz_attempts')->onDelete('cascade'); // Relasi ke percobaan kuis.
            $table->foreignId('quiz_question_id')->constrained('quiz_questions')->onDelete('cascade'); // Relasi ke pertanyaan yang dijawab.
            $table->foreignId('question_option_id')->nullable()->constrained('question_options')->onDelete('cascade'); // Untuk pertanyaan pilihan ganda.
            $table->text('answer')->nullable(); // Jawaban teks untuk pertanyaan esai.
            $table->boolean('score')->nullable(); // Skor per pertanyaan, boleh kosong.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel quiz_answers saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};
