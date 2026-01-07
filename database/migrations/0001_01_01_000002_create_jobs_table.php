<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel antrian pekerjaan (jobs, job_batches, failed_jobs).
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id(); // Primary key pekerjaan.
            $table->string('queue')->index(); // Nama antrian, dibuat index.
            $table->longText('payload'); // Data pekerjaan terserialisasi.
            $table->unsignedTinyInteger('attempts'); // Jumlah percobaan eksekusi.
            $table->unsignedInteger('reserved_at')->nullable(); // Waktu job sedang di-reserve, opsional.
            $table->unsignedInteger('available_at'); // Waktu job siap dijalankan.
            $table->unsignedInteger('created_at'); // Waktu job dibuat.
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary(); // ID batch sebagai primary key.
            $table->string('name'); // Nama batch pekerjaan.
            $table->integer('total_jobs'); // Total job dalam batch.
            $table->integer('pending_jobs'); // Sisa job yang belum selesai.
            $table->integer('failed_jobs'); // Jumlah job yang gagal.
            $table->longText('failed_job_ids'); // Daftar ID job gagal.
            $table->mediumText('options')->nullable(); // Konfigurasi tambahan batch.
            $table->integer('cancelled_at')->nullable(); // Waktu batch dibatalkan (opsional).
            $table->integer('created_at'); // Waktu batch dibuat.
            $table->integer('finished_at')->nullable(); // Waktu batch selesai (opsional).
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id(); // Primary key pekerjaan.
            $table->string('uuid')->unique(); // UUID job gagal.
            $table->text('connection'); // Nama koneksi queue.
            $table->text('queue'); // Nama antrian yang dipakai.
            $table->longText('payload'); // Data pekerjaan terserialisasi.
            $table->longText('exception'); // Detail pengecualian saat gagal.
            $table->timestamp('failed_at')->useCurrent(); // Waktu kegagalan dicatat.
        });
    }

    /**
     * Menghapus tabel jobs terkait saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
