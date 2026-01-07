<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel users beserta pendukung autentikasi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Primary key pengguna.
            $table->longText('photo')->nullable(); // Path foto profil, opsional.
            $table->string('name'); // Nama lengkap pengguna.
            $table->string('email')->unique(); // Email unik untuk login.
            $table->timestamp('email_verified_at')->nullable(); // Waktu verifikasi email, opsional.
            $table->string('password'); // Hash kata sandi.
            $table->enum('role', ['user', 'admin']); // Peran pengguna dalam sistem.
            $table->rememberToken(); // Token remember me.
            $table->timestamps(); // Kolom created_at dan updated_at.
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email sebagai identitas token reset.
            $table->string('token'); // Token reset password.
            $table->timestamp('created_at')->nullable(); // Waktu token dibuat.
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID sesi sebagai primary key.
            $table->foreignId('user_id')->nullable()->index(); // Relasi opsional ke user pemilik sesi.
            $table->string('ip_address', 45)->nullable(); // Alamat IP terakhir.
            $table->text('user_agent')->nullable(); // Informasi perangkat, opsional.
            $table->longText('payload'); // Data payload sesi.
            $table->integer('last_activity')->index(); // Timestamp aktivitas terakhir.
        });
    }

    /**
     * Menghapus tabel users, password_reset_tokens, dan sessions.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
