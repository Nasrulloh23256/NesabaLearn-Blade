# NesabaLearn

Platform pembelajaran internal untuk mendampingi dosen, guru, dan mahasiswa menguasai penulisan artikel ilmiah serta pengelolaan jurnal berbasis OJS. Aplikasi ini menyediakan portal publik, dashboard terproteksi, dan serangkaian modul meeting yang kaya fitur.

## Daftar Isi
1. [Ringkasan](#ringkasan)
2. [Fitur Utama](#fitur-utama)
3. [Teknologi](#teknologi)
4. [Prasyarat](#prasyarat)
5. [Instalasi & Setup](#instalasi--setup)
6. [Akun Demo](#akun-demo)
7. [Struktur Direktori Penting](#struktur-direktori-penting)
8. [Testing & Kualitas Kode](#testing--kualitas-kode)
9. [Build Produksi](#build-produksi)
10. [Lisensi](#lisensi)

## Ringkasan
- Landing page publik menyampaikan value proposition NesabaLearn lengkap dengan CTA pendaftaran pelatihan.
- Dashboard internal menampilkan statistik pengguna dan aktivitas meeting selama enam bulan terakhir dengan Chart.js.
- Modul meeting mengatur agenda pembelajaran, materi pendukung, absensi, pengumpulan tugas, serta evaluasi kuis.
- Sistem peran membedakan akses admin (pengelola) dan user (peserta) dengan antarmuka yang konsisten.

## Fitur Utama
- **Manajemen Meeting**: CRUD meeting dengan tipe kegiatan, jadwal, lampiran file, dan notifikasi email ke peserta.
- **Materi & Konten**: Unggah dokumen atau video materi, streaming video langsung dari storage publik, dan editor CKEditor 5 untuk konten teks.
- **Tugas Peserta**: Peserta mengunggah tugas hingga 200 MB, admin dapat mengunduh per tugas atau arsip ZIP (memerlukan ekstensi PHP `ext-zip`).
- **Absensi**: Rekap kehadiran per meeting dengan validasi akses pengguna terautentikasi.
- **Kuis Interaktif**: Buat soal pilihan ganda & esai, atur skor minimal, batas waktu, serta simpan progres percobaan kuis peserta.
- **Penilaian & Monitoring**: Auto-grading untuk pilihan ganda, dukungan penilaian manual esai, dan riwayat percobaan kuis.
- **Manajemen Pengguna**: Admin mengelola akun, sementara setiap pengguna dapat memperbarui profil dan foto (disalin otomatis ke `public/storage`).
- **Dev Experience**: Vite + Tailwind CSS untuk asset pipeline, Alpine.js untuk interaksi ringan, dan script dev gabungan melalui `composer run dev`.

## Teknologi
- **Backend**: Laravel 12, PHP 8.2, database default SQLite (bisa diganti MySQL/PostgreSQL).
- **Frontend**: Tailwind CSS v4 (via plugin Vite), Alpine.js 3, CKEditor 5, Font Awesome 7, Chart.js 4.
- **Build Tooling**: Vite 6, Laravel Vite Plugin, Sass.
- **Dev Utilities**: Laravel Pint untuk formatting, PHPUnit 11 & Laravel Test Runner, Laravel Sail (opsional), Queue database driver.

## Prasyarat
- PHP >= 8.2 beserta ekstensi standar (`pdo`, `mbstring`, `openssl`, `fileinfo`, `ext-zip` untuk arsip tugas).
- Composer >= 2.6
- Node.js >= 20 & npm >= 10
- SQLite bawaan atau server database lain sesuai kebutuhan
- Git (opsional, untuk clone repo)

## Instalasi & Setup
1. **Clone repo & masuk folder proyek**
   ```bash
   git clone <url-repo-anda> nesabalearn
   cd nesabalearn
   ```
2. **Salin file environment**
   ```bash
   cp .env.example .env
   ```
   - Secara default aplikasi memakai SQLite (`DB_CONNECTION=sqlite`). Untuk database lain, ubah konfigurasi `DB_*` di `.env`.
3. **Instal dependensi backend & frontend**
   ```bash
   composer install
   npm install
   ```
4. **Generate key aplikasi**
   ```bash
   php artisan key:generate
   ```
5. **Migrasi & seed database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   - Seeder menyiapkan akun admin & user contoh. Tambahkan seeder lain di `DatabaseSeeder` bila diperlukan.
6. **Siapkan storage publik**
   ```bash
   php artisan storage:link
   ```
   - Aplikasi juga otomatis membuat salinan file ke `public/storage` untuk memastikan akses asset tanpa symlink.
7. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   npm run dev
   ```
   atau gunakan script gabungan yang menyalakan server, queue listener, pail, dan Vite sekaligus:
   ```bash
   composer run dev
   ```
8. **Konfigurasi tambahan**
   - **Mail**: ganti `MAIL_MAILER=log` ke driver pilihan untuk mengaktifkan email notifikasi meeting baru.
   - **Queue**: `QUEUE_CONNECTION=database`. Jalankan `php artisan queue:work` jika pekerjaan antrian digunakan secara asynchronous.

## Akun Demo
| Role  | Email               | Password |
|-------|---------------------|----------|
| Admin | admin@example.com   | password |
| User  | user@example.com    | password |

> Kredensial ini berasal dari `database/seeders/UserSeeder.php`. Ubah setelah deployment produksi.

## Struktur Direktori Penting
- `resources/views/landing` - halaman marketing publik NesabaLearn.
- `resources/views/apps` - modul dashboard (dashboard, meeting, kuis, pengguna).
- `app/Http/Controllers` - logika modul meeting, tugas, kuis, absensi, dan profil.
- `app/Models` - definisi relasi Eloquent (meeting, materi, assignment, quiz, dsb).
- `storage/app/public` - penyimpanan lampiran, materi, dan foto profil.
- `database/migrations` - skema tabel untuk user, meeting, materi, kuis, tugas, dan queue.

## Testing & Kualitas Kode
- Jalankan seluruh pengujian:
  ```bash
  php artisan test
  ```
- Formatter:
  ```bash
  ./vendor/bin/pint
  ```
- Pastikan lint/test dijalankan sebelum melakukan commit atau deployment.

## Build Produksi
- Build asset produksi:
  ```bash
  npm run build
  ```
- Optimasi Laravel (opsional):
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```

## Lisensi
Proyek ini mengikuti lisensi MIT sebagaimana lisensi default Laravel.
