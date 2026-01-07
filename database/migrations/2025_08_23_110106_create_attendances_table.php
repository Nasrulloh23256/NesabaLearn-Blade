<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel attendances untuk pencatatan kehadiran.
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id(); // Primary key absensi.
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relasi ke pengguna, hapus berantai.
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade'); // Relasi ke meeting terkait.
            $table->datetime('datetime'); // Waktu absensi dicatat.
            $table->string('status')->default('absent'); // Status kehadiran default tidak hadir.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });
    }

    /**
     * Menghapus tabel attendances saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
