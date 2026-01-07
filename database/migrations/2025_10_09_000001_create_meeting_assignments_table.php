<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Menjalankan proses migrasi untuk membuat tabel meeting_assignments.
     */
    public function up(): void
    {
        Schema::create('meeting_assignments', function (Blueprint $table) {
            // Membuat kolom ID auto increment sebagai primary key.
            $table->id();
            // Relasi ke tabel meetings, otomatis menghapus data jika meeting terkait dihapus.
            $table->foreignId('meeting_id')->constrained()->cascadeOnDelete();
            // Relasi ke tabel users untuk menyimpan penanggung jawab tugas.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Nama file asli yang diunggah oleh pengguna.
            $table->string('original_name');
            // Lokasi penyimpanan file pada sistem.
            $table->string('file_path');
            // Jenis MIME file, opsional karena tidak semua file memiliki tipe tertentu.
            $table->string('mime_type')->nullable();
            // Ukuran file dalam satuan byte, boleh kosong jika tidak tersedia.
            $table->unsignedBigInteger('file_size')->nullable();
            // Penjelasan tambahan mengenai file atau tugas, opsional.
            $table->text('description')->nullable();
            // Waktu pengumpulan tugas, null jika belum dikumpulkan.
            $table->timestamp('submitted_at')->nullable();
            // Kolom created_at dan updated_at untuk pencatatan waktu otomatis.
            $table->timestamps();
        });
    }

    /**
     * Membatalkan perubahan dengan menghapus tabel meeting_assignments.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_assignments');
    }
};
