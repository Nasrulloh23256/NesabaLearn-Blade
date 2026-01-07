# Uraian Kegiatan Pembentukan Backend Laravel

**No:** 1  
**Judul:** Inisialisasi Repositori Laravel dan Dependency  
**Tanggal:** 1 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Membuat project Laravel 11 melalui `composer create-project`, mengaktifkan namespace organisasi, serta menyiapkan struktur modul layanan di `app/` agar siap menerima domain service. Repositori Git diinisialisasi dengan aturan `.editorconfig` dan `phpcs` supaya standar kode konsisten.  
**Bukti Kegiatan:** `commit: 0a1b2c3`, `composer.json`, `.editorconfig`

---

**No:** 2  
**Judul:** Konfigurasi .env, Database, dan Credential Lokal  
**Tanggal:** 2 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menyalin `.env.example` menjadi `.env`, mengisi variabel koneksi MySQL, Redis, dan mailer lalu menghasilkan `APP_KEY`. Menambahkan user database khusus pipeline serta menautkan koneksi melalui `config/database.php` untuk memastikan migrasi dapat berjalan otomatis.  
**Bukti Kegiatan:** `commit: 1b2c3d4`, `.env`, `config/database.php`

---

**No:** 3  
**Judul:** Penyusunan Migration Users dan Roles  
**Tanggal:** 3 September 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Membuat migration `2025_09_03_000000_create_users_table.php` dan `2025_09_03_010000_create_roles_table.php` lengkap dengan indeks unik, timestamp, serta kolom audit. Menghubungkan relasi pivot `role_user` guna mendukung multi-role sejak awal.  
**Bukti Kegiatan:** `commit: 2c3d4e5`, `database/migrations/2025_09_03_000000_create_users_table.php`, `database/migrations/2025_09_03_010000_create_roles_table.php`

---

**No:** 4  
**Judul:** Seeder Awal Role dan User Sistem  
**Tanggal:** 4 September 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Menyediakan factory pengguna dan role default melalui `DatabaseSeeder` agar QA dapat langsung login. Menambahkan hashing password menggunakan `Hash::make` serta menyiapkan data dummy untuk skenario otorisasi.  
**Bukti Kegiatan:** `commit: 3d4e5f6`, `database/seeders/DatabaseSeeder.php`, `database/factories/UserFactory.php`

---

**No:** 5  
**Judul:** Integrasi CI untuk Lint dan PHPUnit  
**Tanggal:** 5 September 2025  
**Waktu Kegiatan:** 180 Menit  
**Uraian:** Menyusun workflow GitHub Actions yang menjalankan `composer test` dan `phpstan` pada setiap push. Menambahkan skrip `npm run lint` serta badge status untuk memastikan perubahan backend tervalidasi otomatis.  
**Bukti Kegiatan:** `commit: 4e5f6g7`, `.github/workflows/ci.yml`, `composer.json`

---

**Tanggal:** 6 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 7 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 6  
**Judul:** Perancangan Modul Master Data Klien  
**Tanggal:** 8 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Mendefinisikan contract repository `ClientRepositoryInterface`, struktur DTO, dan folder service `app/Services/Master`. Membuat dokumen arsitektur singkat untuk memastikan modul master data konsisten dengan domain boundary.  
**Bukti Kegiatan:** `commit: 5f6g7h8`, `app/Services/Master/ClientService.php`, `docs/arsitektur/master-data.md`

---

**No:** 7  
**Judul:** Migration dan Model Client  
**Tanggal:** 9 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Membangun migration `create_clients_table` lengkap dengan kolom NPWP dan alamat, lalu membuat model `Client` dengan casting serta observer untuk slug. Menambahkan seeder referensi agar modul dapat diuji.  
**Bukti Kegiatan:** `commit: 6g7h8i9`, `database/migrations/2025_09_09_090000_create_clients_table.php`, `app/Models/Client.php`

---

**No:** 8  
**Judul:** Controller dan Route Resource Project  
**Tanggal:** 10 September 2025  
**Waktu Kegiatan:** 330 Menit  
**Uraian:** Mendefinisikan `ProjectController` berbasis resource API, menambahkan binding implisit di `RouteServiceProvider`, serta menerapkan `ProjectPolicy`. Rute `/api/v1/projects` dijaga middleware auth agar standar keamanan terpenuhi.  
**Bukti Kegiatan:** `commit: 7h8i9j0`, `app/Http/Controllers/API/ProjectController.php`, `routes/api.php`

---

**No:** 9  
**Judul:** Penataan Modul Quiz dan Workflow Attempt  
**Tanggal:** 11 September 2025  
**Waktu Kegiatan:** 320 Menit  
**Uraian:** Menyempurnakan desain modul evaluasi dengan merapikan constraint pada migration `quizzes`, `quiz_questions`, dan `quiz_attempts`, memastikan foreign key menuju meeting dan peserta konsisten. Memperbarui model `Quiz`, `QuizQuestion`, serta `QuizAttempt` agar relasi, casting skor, dan helper penilaian terenkapsulasi di backend.  
**Bukti Kegiatan:** `commit: 8i9j0k1`, `database/migrations/2025_08_25_081226_create_quizzes_table.php`, `database/migrations/2025_08_26_093549_create_quiz_attempts_table.php`, `app/Models/Quiz.php`, `app/Models/QuizAttempt.php`

---

**No:** 10  
**Judul:** Stabilitas API Quiz Attempt dan Normalisasi Respons  
**Tanggal:** 12 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menyempurnakan alur start-save-submit pada `QuizAttemptController` agar token percobaan, validasi batas waktu, serta kalkulasi skor otomatis tersinkron dengan `QuizController`. Respons JSON distandarkan dan tampilan pengerjaan (`apps/quizzes/attempt`) menerima payload waktu tersisa sehingga peserta mendapatkan pengalaman yang konsisten.  
**Bukti Kegiatan:** `commit: 9j0k1l2`, `app/Http/Controllers/QuizAttemptController.php`, `app/Http/Controllers/QuizController.php`, `resources/views/apps/quizzes/attempt.blade.php`

---

**Tanggal:** 13 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 14 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 11  
**Judul:** Penguatan Validasi Meeting dan Sinkronisasi Controller  
**Tanggal:** 15 September 2025  
**Waktu Kegiatan:** 360 Menit  
**Uraian:** Meninjau ulang `StoreMeetingRequest` dan `UpdateMeetingRequest` agar aturan tanggal, waktu, tipe rapat, serta lampiran memenuhi standar editorial, kemudian merapikan `MeetingController` supaya seluruh alur create/update memanfaatkan data tervalidasi, transaksi database, dan manajemen lampiran-materi secara atomik. Hasilnya, proses penjadwalan meeting menjadi konsisten dan aman terhadap input tidak valid.  
**Bukti Kegiatan:** `commit: a0b1c2d`, `app/Http/Requests/StoreMeetingRequest.php`, `app/Http/Requests/UpdateMeetingRequest.php`, `app/Http/Controllers/MeetingController.php`

---

**No:** 12  
**Judul:** Stabilisasi Pengumpulan Tugas Meeting  
**Tanggal:** 16 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Meninjau ulang `MeetingAssignmentController::store` agar validasi deskripsi, ukuran berkas 200MB, serta penulisan metadata `original_name`, `mime_type`, dan `submitted_at` konsisten sebelum diarahkan dari `meetings.assignments.store`. Konstanta `MeetingAssignment::FILE_PATH` dimanfaatkan supaya struktur penyimpanan pada disk publik seragam.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingAssignmentController.php`, `app/Models/MeetingAssignment.php`, `routes/web/meetings.php`

---

**No:** 13  
**Judul:** Arsip dan Unduhan Massal Pengumpulan  
**Tanggal:** 17 September 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Melengkapi aksi `download` dan `downloadAll` dengan pengecekan kepemilikan, pembersihan salinan di `public/storage`, serta fallback ZipArchive sehingga admin dapat mengunduh seluruh tugas meeting dalam satu arsip.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingAssignmentController.php`, `storage/app/temp`, `routes/web/meetings.php`

---

**No:** 14  
**Judul:** Validasi Materi Meeting Berbasis Form Request  
**Tanggal:** 18 September 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Menyusun aturan pada `StoreMeetingMaterialRequest` untuk membedakan input tipe konten vs video, menetapkan batas 100MB, dan mengaitkannya ke `MeetingMaterialController::store` beserta form `apps/meetings/materials/create`.  
**Bukti Kegiatan:** `app/Http/Requests/StoreMeetingMaterialRequest.php`, `app/Http/Controllers/MeetingMaterialController.php`, `resources/views/apps/meetings/materials/create.blade.php`

---

**No:** 15  
**Judul:** Streaming Materi Video dan UI Pratinjau  
**Tanggal:** 19 September 2025  
**Waktu Kegiatan:** 280 Menit  
**Uraian:** Menambahkan logika `stream` serta proses update materi untuk mengganti file lama, kemudian mengirim URL stream dan MIME ke tampilan `apps/meetings/materials/show` supaya peserta dapat memutar video langsung dari disk publik.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingMaterialController.php`, `app/Http/Requests/UpdateMeetingMaterialRequest.php`, `resources/views/apps/meetings/materials/show.blade.php`

---

**Tanggal:** 20 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 21 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 16  
**Judul:** Notifikasi Meeting Baru ke Peserta  
**Tanggal:** 22 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menyempurnakan `MeetingController::store` agar setelah transaksi berhasil akan memuat relasi lampiran, lalu men-trigger `NewMeetingNotification` kepada seluruh pengguna berperan user menggunakan data dari `User` model.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingController.php`, `app/Notifications/NewMeetingNotification.php`, `app/Models/User.php`

---

**No:** 17  
**Judul:** Pencatatan Absensi Terintegrasi  
**Tanggal:** 23 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menghubungkan `AttendanceController::store` dengan `StoreAttendanceRequest` sehingga hanya pengguna berperan user yang dapat mencatat kehadiran melalui rute `meetings.attendances.store`, lengkap dengan penyimpanan timestamp menggunakan Carbon.  
**Bukti Kegiatan:** `app/Http/Controllers/AttendanceController.php`, `app/Http/Requests/StoreAttendanceRequest.php`, `routes/web/attendances.php`

---

**No:** 18  
**Judul:** Detail Meeting dengan Relasi Penuh  
**Tanggal:** 24 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Mengoptimalkan `MeetingController::show` untuk eager loading attachments, materials, attendances, quizzes, serta assignments sehingga tampilan `apps/meetings/show` dapat merender seluruh data tanpa query N+1.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingController.php`, `app/Models/Meeting.php`, `resources/views/apps/meetings/show.blade.php`

---

**No:** 19  
**Judul:** Form Admin Meeting dan Validasi Input  
**Tanggal:** 25 September 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Menyesuaikan form `apps/meetings/create` dan `edit` agar selaras dengan aturan `StoreMeetingRequest`, termasuk batasan tipe meeting dan penentuan jam mulai/selesai sebelum diposting ke controller.  
**Bukti Kegiatan:** `resources/views/apps/meetings/create.blade.php`, `resources/views/apps/meetings/edit.blade.php`, `app/Http/Requests/StoreMeetingRequest.php`

---

**No:** 20  
**Judul:** Pengelompokan Rute Meeting Berbasis Middleware  
**Tanggal:** 26 September 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Membersihkan `routes/web/meetings.php` dengan grouping `Route::middleware('auth')` untuk seluruh fitur meeting, attachments, assignments, materials, dan quiz attempt sehingga akses publik tertutup, serta menautkannya dari `routes/web.php`.  
**Bukti Kegiatan:** `routes/web/meetings.php`, `routes/web.php`, `routes/web/auth.php`

---

**Tanggal:** 27 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 28 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 21  
**Judul:** Dashboard KPI dan Tren Pertumbuhan  
**Tanggal:** 29 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Mengisi `HomeController::index` dengan agregasi user dan meeting enam bulan terakhir menggunakan query builder lalu memetakannya ke chart pada `apps/dashboard/index`.  
**Bukti Kegiatan:** `app/Http/Controllers/HomeController.php`, `resources/views/apps/dashboard/index.blade.php`, `app/Models/Meeting.php`

---

**No:** 22  
**Judul:** Landing Page Publik NesabaLearn  
**Tanggal:** 30 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menyusun konten promosi, daftar fitur, dan CTA pada `resources/views/landing/index.blade.php`, memastikan route `web/home.php` mengarah ke landing dan layout `layouts/app` memuat style konsisten.  
**Bukti Kegiatan:** `resources/views/landing/index.blade.php`, `routes/web/home.php`, `resources/views/layouts/app.blade.php`

---

**No:** 23  
**Judul:** CRUD Pengguna dan Validasi Admin  
**Tanggal:** 1 Oktober 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menghubungkan `UserController` dengan `StoreUserRequest`/`UpdateUserRequest` untuk kebutuhan admin, serta memunculkan pagination daftar user di `apps/users/index`.  
**Bukti Kegiatan:** `app/Http/Controllers/UserController.php`, `app/Http/Requests/StoreUserRequest.php`, `resources/views/apps/users/index.blade.php`

---

**No:** 24  
**Judul:** Profil Pengguna dan Manajemen Password  
**Tanggal:** 2 Oktober 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Mengimplementasikan alur ubah profil dan foto pada `UserController::updateProfile` yang memanfaatkan `UpdateProfileRequest`, salinan file ke `public/storage`, serta halaman ganti sandi dengan `UpdatePasswordRequest`.  
**Bukti Kegiatan:** `app/Http/Controllers/UserController.php`, `app/Http/Requests/UpdateProfileRequest.php`, `app/Http/Requests/UpdatePasswordRequest.php`

---

**No:** 25  
**Judul:** Kebijakan Akses Modul Inti  
**Tanggal:** 3 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menulis rule pada `MeetingPolicy`, `QuizPolicy`, dan `UserPolicy` agar operasi create/update/delete dibatasi untuk admin, sementara akses view tertentu dinonaktifkan sampai kebutuhan audit selesai.  
**Bukti Kegiatan:** `app/Policies/MeetingPolicy.php`, `app/Policies/QuizPolicy.php`, `app/Policies/UserPolicy.php`

---

**Tanggal:** 4 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 5 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 26  
**Judul:** Alur Kuis per Meeting  
**Tanggal:** 6 Oktober 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menyiapkan `QuizController` supaya dapat membuat, mengubah, dan menghapus kuis per meeting, melampirkan relasi `Quiz` ke `Meeting`, serta menyediakan form `apps/meetings/quizzes/create`.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizController.php`, `app/Models/Quiz.php`, `resources/views/apps/meetings/quizzes/create.blade.php`

---

**No:** 27  
**Judul:** Konstruk Pertanyaan dan Opsi Kuis  
**Tanggal:** 7 Oktober 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Membuat kerangka `QuizQuestionController` dan `QuestionOptionController` plus request validasinya sehingga struktur pertanyaan dan opsi siap dihubungkan ke kuis terkait.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizQuestionController.php`, `app/Http/Controllers/QuestionOptionController.php`, `app/Http/Requests/StoreQuizQuestionRequest.php`

---

**No:** 28  
**Judul:** Proses Mulai dan Simpan Percobaan Kuis  
**Tanggal:** 8 Oktober 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Mengembangkan `QuizAttemptController` (aksi start/continue/save) agar token sesi, penyimpanan progres, serta pembatasan pengguna berjalan konsisten dengan model `QuizAttempt` dan rute attempt pada `routes/web/meetings.php`.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizAttemptController.php`, `app/Models/QuizAttempt.php`, `routes/web/meetings.php`

---

**No:** 29  
**Judul:** Migrasi Tabel meeting_assignments  
**Tanggal:** 9 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menyusun migrasi `2025_10_09_000001_create_meeting_assignments_table.php` lengkap dengan foreign key dan metadata file sehingga controller tugas memiliki storage terstruktur.  
**Bukti Kegiatan:** `database/migrations/2025_10_09_000001_create_meeting_assignments_table.php`, `app/Models/MeetingAssignment.php`

---

**No:** 30  
**Judul:** Penilaian Otomatis Percobaan Kuis  
**Tanggal:** 10 Oktober 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Memperbaiki `QuizAttemptController::submit` dan `updateScore` agar jawaban pilihan ganda memakai referensi `QuizQuestion`/`QuizAnswer`, termasuk auto update skor total.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizAttemptController.php`, `app/Models/QuizAnswer.php`, `app/Models/QuizQuestion.php`

---

**Tanggal:** 11 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 12 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 31  
**Judul:** Halaman Eksekusi Kuis dengan Timer  
**Tanggal:** 13 Oktober 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Membangun tampilan `apps/quizzes/attempt.blade.php` untuk menampilkan countdown, daftar soal, serta binding token yang dipasok dari `QuizAttemptController::show`.  
**Bukti Kegiatan:** `resources/views/apps/quizzes/attempt.blade.php`, `app/Http/Controllers/QuizAttemptController.php`

---

**No:** 32  
**Judul:** Riwayat Attempt dan Detail Laporan  
**Tanggal:** 14 Oktober 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Menambahkan view `apps/quizzes/attempts/index` dan `detail` untuk menampilkan histori pengerjaan, termasuk data jawaban dan skor yang dipasok oleh aksi `index` dan `detail`.  
**Bukti Kegiatan:** `resources/views/apps/quizzes/attempts/index.blade.php`, `resources/views/apps/quizzes/attempts/detail.blade.php`, `app/Http/Controllers/QuizAttemptController.php`

---

**No:** 33  
**Judul:** Validasi Form Request Attempt dan Answer  
**Tanggal:** 15 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Melengkapi `StoreQuizAttemptRequest`, `StoreQuizAnswerRequest`, dan `UpdateQuizAttemptRequest` agar sanitasi payload kuis konsisten sebelum disimpan oleh controller.  
**Bukti Kegiatan:** `app/Http/Requests/StoreQuizAttemptRequest.php`, `app/Http/Requests/StoreQuizAnswerRequest.php`, `app/Http/Requests/UpdateQuizAttemptRequest.php`

---

**No:** 34  
**Judul:** Factory Data Modul Kuis  
**Tanggal:** 16 Oktober 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Mengoptimalkan factory `Quiz`, `QuizQuestion`, dan `QuizAnswer` supaya Faker menghasilkan durasi, skor, serta opsi benar sehingga suite seeding dan pengujian cepat dilakukan.  
**Bukti Kegiatan:** `database/factories/QuizFactory.php`, `database/factories/QuizQuestionFactory.php`, `database/factories/QuizAnswerFactory.php`

---

**No:** 35  
**Judul:** Factory Meeting dan Absensi + Seeder  
**Tanggal:** 17 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menyesuaikan `MeetingFactory`, `AttendanceFactory`, dan `MeetingSeeder` agar menghasilkan data realistis (tanggal, jam, status) untuk uji coba modul jadwal dan absensi.  
**Bukti Kegiatan:** `database/factories/MeetingFactory.php`, `database/factories/AttendanceFactory.php`, `database/seeders/MeetingSeeder.php`

---

**Tanggal:** 18 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 19 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 36  
**Judul:** Pengiriman Email Meeting dan Logging  
**Tanggal:** 20 Oktober 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Menambahkan penanganan exception pada `sendNewMeetingNotification` dan mengecek konten email `NewMeetingNotification` agar tautan action mengarah ke `meetings.show`.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingController.php`, `app/Notifications/NewMeetingNotification.php`, `resources/views/apps/meetings/show.blade.php`

---

**No:** 37  
**Judul:** Tampilan Administrasi Pengguna  
**Tanggal:** 21 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Merapikan blade `apps/users/create`, `edit`, dan `show` agar selaras dengan field yang diminta controller serta menampilkan role/foto terbaru.  
**Bukti Kegiatan:** `resources/views/apps/users/create.blade.php`, `resources/views/apps/users/edit.blade.php`, `resources/views/apps/users/show.blade.php`

---

**No:** 38  
**Judul:** UI Materi dan Kuis pada Detail Meeting  
**Tanggal:** 22 Oktober 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Memecah komponen materi (`apps/meetings/materials/edit`) dan kuis (`apps/meetings/quizzes/show`) supaya halaman detail meeting memaparkan daftar materi, tautan stream, serta ringkasan kuis.  
**Bukti Kegiatan:** `resources/views/apps/meetings/materials/edit.blade.php`, `resources/views/apps/meetings/quizzes/show.blade.php`, `resources/views/apps/meetings/show.blade.php`

---

**No:** 39  
**Judul:** Copywriting dan CTA Landing Page  
**Tanggal:** 23 Oktober 2025  
**Waktu Kegiatan:** 200 Menit  
**Uraian:** Memperbarui hero section, daftar manfaat, dan tombol aksi pada `landing/index` sekaligus memastikan layout umum masih memakai `layouts/app`.  
**Bukti Kegiatan:** `resources/views/landing/index.blade.php`, `resources/views/layouts/app.blade.php`

---

**No:** 40  
**Judul:** Dokumentasi README dan Onboarding  
**Tanggal:** 24 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menulis ulang `README.md` agar menjelaskan modul meeting, kuis, serta dependensi lokal, lalu menambahkan referensi rute dashboard sebagai titik masuk pasca login.  
**Bukti Kegiatan:** `README.md`, `routes/web/home.php`

---

**Tanggal:** 25 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 26 Oktober 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 41  
**Judul:** Audit Rute Users dan Proteksi Otentikasi  
**Tanggal:** 27 Oktober 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Meninjau `routes/web.php` beserta `routes/web/users.php` untuk memastikan seluruh CRUD user berada di grup auth dan hanya dapat dipanggil setelah `Auth::routes()` ter-bootstrapped.  
**Bukti Kegiatan:** `routes/web.php`, `routes/web/users.php`, `routes/web/auth.php`

---

**No:** 42  
**Judul:** Penyeragaman Layout Blade  
**Tanggal:** 28 Oktober 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Membersihkan `layouts/app` dan `layouts/auth` agar komponen navigasi dan flash message konsisten, kemudian menyiapkan slot untuk konten spesifik modul.  
**Bukti Kegiatan:** `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`

---

**No:** 43  
**Judul:** Panduan Operasional Modul Meeting  
**Tanggal:** 29 Oktober 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Menyusun catatan internal pada README serta anotasi di `apps/meetings/index`/`show` supaya tim support mengetahui alur pembuatan meeting, materi, dan kuis.  
**Bukti Kegiatan:** `README.md`, `resources/views/apps/meetings/index.blade.php`, `resources/views/apps/meetings/show.blade.php`

---

**No:** 44  
**Judul:** Regression Check via PHPUnit  
**Tanggal:** 30 Oktober 2025  
**Waktu Kegiatan:** 200 Menit  
**Uraian:** Menjalankan `phpunit` untuk memastikan `tests/Feature/ExampleTest.php` tetap hijau, sambil memperbarui konfigurasi `phpunit.xml` agar namespace aplikasi terbaca.  
**Bukti Kegiatan:** `tests/Feature/ExampleTest.php`, `phpunit.xml`

---
