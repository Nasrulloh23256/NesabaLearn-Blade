<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel question_options untuk opsi jawaban kuis.
     */
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id(); // Primary key opsi.
            $table->foreignId('question_id')->constrained('quiz_questions')->onDelete('cascade'); // Relasi ke pertanyaan induk.
            $table->string('option'); // Teks opsi jawaban.
            $table->boolean('is_correct')->default(false); // Penanda apakah opsi merupakan jawaban benar.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel question_options saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
