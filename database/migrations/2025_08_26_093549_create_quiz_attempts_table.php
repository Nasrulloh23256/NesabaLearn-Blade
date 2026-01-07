<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel quiz_attempts untuk percobaan pengerjaan kuis.
     */
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id(); // Primary key percobaan kuis.
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi ke pengguna peserta kuis.
            $table->foreignId('quiz_id')->constrained('quizzes')->onDelete('cascade'); // Relasi ke kuis yang dikerjakan.
            $table->string('token')->unique(); // Token unik untuk identifikasi percobaan.
            $table->timestamp('started_at')->nullable(); // Waktu mulai pengerjaan (opsional).
            $table->timestamp('submitted_at')->nullable(); // Waktu submit akhir (opsional).
            $table->float('total_score', 2)->nullable(); // Total skor akhir percobaan.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel quiz_attempts saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
