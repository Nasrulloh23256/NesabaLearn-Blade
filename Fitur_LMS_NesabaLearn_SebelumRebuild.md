# Fitur LMS NesabaLearn (Detail)

Dokumen ini merangkum fitur yang benar-benar ditemukan pada project LMS NesabaLearn (versi sebelum rebuild) berdasarkan kode di repositori. Jika ada fitur yang tidak ditemukan, akan diberi label "Belum ditemukan di project".

## 1. Fitur Inti (Fungsional)

### 1.1 Autentikasi dan Akun
- Registrasi akun pengguna baru melalui halaman `Auth/Register`.
- Login dengan session-based auth.
- Lupa password, reset password, dan konfirmasi password.
- Logout dari sesi aktif.
- Verifikasi email (Belum ditemukan di project; rute verifikasi belum diaktifkan).

**Bukti teknis:**
- Routes: `routes/web/auth.php`
- Controllers: `app/Http/Controllers/Auth/*`
- View: `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/auth/passwords/*`

### 1.2 Role-Based Access (Admin vs Pengguna)
- Role `admin` dan `user` disimpan di tabel users.
- Role otomatis diset ke `user` saat registrasi.
- Pembatasan akses dilakukan manual di controller (contoh: detail quiz, unduh tugas).
- Middleware role khusus (Belum ditemukan di project).

**Bukti teknis:**
- Migration: `database/migrations/0001_01_01_000000_create_users_table.php`
- Controller: `app/Http/Controllers/Auth/RegisterController.php`, `app/Http/Controllers/QuizController.php`, `app/Http/Controllers/MeetingAssignmentController.php`

### 1.3 Manajemen Pertemuan (Meeting)
- CRUD pertemuan dengan filter tipe dan pencarian.
- Data pertemuan mencakup judul, tipe (editorial/article), deskripsi, tanggal, jam mulai/selesai, dan URL meeting.
- Detail pertemuan menampilkan lampiran, materi, absensi, tugas, dan quiz.

**Bukti teknis:**
- Model: `app/Models/Meeting.php`
- Migration: `database/migrations/2025_08_23_100819_create_meetings_table.php`
- Controller: `app/Http/Controllers/MeetingController.php`
- Request: `app/Http/Requests/StoreMeetingRequest.php`, `app/Http/Requests/UpdateMeetingRequest.php`
- UI: `resources/views/apps/meetings/index.blade.php`, `resources/views/apps/meetings/show.blade.php`

### 1.4 Materi Pertemuan
- Materi berupa konten teks atau video.
- Upload video ke storage disk `public`, tersedia streaming.
- CRUD materi per meeting.

**Bukti teknis:**
- Model: `app/Models/MeetingMaterial.php`
- Migration: `database/migrations/2025_08_25_041704_create_meeting_materials_table.php`
- Controller: `app/Http/Controllers/MeetingMaterialController.php`
- UI: `resources/views/apps/meetings/materials/*.blade.php`

### 1.5 Lampiran Pertemuan
- Lampiran meeting diunggah saat create/update meeting (PDF, DOC, XLS, PPT, gambar).
- Lampiran dapat diunduh dari halaman meeting.

**Bukti teknis:**
- Model: `app/Models/MeetingAttachment.php`
- Migration: `database/migrations/2025_08_23_104756_create_meeting_attachments_table.php`
- Controller: `app/Http/Controllers/MeetingController.php`, `app/Http/Controllers/MeetingAttachmentController.php`
- Request: `app/Http/Requests/StoreMeetingRequest.php`
- UI: `resources/views/apps/meetings/edit.blade.php`, `resources/views/apps/meetings/show.blade.php`

### 1.6 Tugas Pertemuan
- Pengguna mengunggah tugas meeting berupa file dan deskripsi.
- Pengumpulan dapat diperbarui dengan mengganti file lama.
- Admin dapat mengunduh tugas per peserta maupun semua tugas dalam arsip ZIP.

**Bukti teknis:**
- Model: `app/Models/MeetingAssignment.php`
- Migration: `database/migrations/2025_10_09_000001_create_meeting_assignments_table.php`
- Controller: `app/Http/Controllers/MeetingAssignmentController.php`
- UI: `resources/views/apps/meetings/show.blade.php`

### 1.7 Penilaian Tugas (Rubrik)
- Belum ditemukan di project.

**Bukti teknis:**
- Migration tugas tidak memiliki kolom penilaian: `database/migrations/2025_10_09_000001_create_meeting_assignments_table.php`

### 1.8 Absensi Pertemuan
- Pencatatan absensi dengan timestamp dan status "present".
- Endpoint absensi per meeting.

**Bukti teknis:**
- Model: `app/Models/Attendance.php`
- Migration: `database/migrations/2025_08_23_110106_create_attendances_table.php`
- Controller: `app/Http/Controllers/AttendanceController.php`
- Route: `routes/web/attendances.php`

### 1.9 Quiz
- Admin membuat quiz per meeting dengan soal essay dan pilihan ganda.
- Quiz memiliki skor minimum dan batas waktu pengerjaan.
- Peserta mengerjakan quiz dengan timer, simpan progres, dan submit otomatis saat waktu habis.
- Skor pilihan ganda dihitung otomatis, esai dinilai manual lewat update skor.
- Riwayat attempt tersimpan dan dapat dilihat.

**Bukti teknis:**
- Models: `app/Models/Quiz.php`, `QuizQuestion.php`, `QuestionOption.php`, `QuizAttempt.php`, `QuizAnswer.php`
- Migrations: `database/migrations/2025_08_25_081226_create_quizzes_table.php` hingga `2025_08_26_093857_create_quiz_answers_table.php`
- Controllers: `app/Http/Controllers/QuizController.php`, `app/Http/Controllers/QuizAttemptController.php`
- UI: `resources/views/apps/meetings/quizzes/*.blade.php`, `resources/views/apps/quizzes/attempt.blade.php`, `resources/views/apps/quizzes/attempts/*.blade.php`

### 1.10 Chatbot Pendamping
- Pengguna membuat percakapan baru, rename, hapus, dan melihat riwayat chat.
- Pesan dikirim ke Gemini API dan disimpan ke database.
- Sistem prompt diarahkan untuk topik artikel ilmiah dan OJS.

**Bukti teknis:**
- Models: `app/Models/ChatbotConversation.php`, `ChatbotMessage.php`
- Migration: `database/migrations/2025_11_12_000000_create_chatbot_tables.php`
- Controller: `app/Http/Controllers/ChatbotController.php`
- UI: `resources/views/apps/chatbot/index.blade.php`
- Config: `config/services.php` (Gemini API)

### 1.11 Notifikasi Email
- Email notifikasi meeting baru ke pengguna role `user`.
- Reminder otomatis dan notifikasi tugas/quiz (Belum ditemukan di project).

**Bukti teknis:**
- Notification: `app/Notifications/NewMeetingNotification.php`
- Controller: `app/Http/Controllers/MeetingController.php`
- Scheduler: `routes/console.php` (tidak ada scheduler khusus)

## 2. Fitur Administrasi

### 2.1 Dashboard Admin
- Statistik total pengguna dan total meeting bulan berjalan.
- Grafik tren pertumbuhan pengguna dan meeting 6 bulan terakhir.

**Bukti teknis:**
- Controller: `app/Http/Controllers/HomeController.php`
- UI: `resources/views/apps/dashboard/index.blade.php`
- Route: `routes/web/home.php`

### 2.2 Manajemen Pengguna
- Admin membuat, melihat, mengedit, dan menghapus user.
- Role pengguna dapat diatur saat create/edit.
- Impersonate dan status aktivitas (Belum ditemukan di project).

**Bukti teknis:**
- Controller: `app/Http/Controllers/UserController.php`
- Requests: `app/Http/Requests/StoreUserRequest.php`, `app/Http/Requests/UpdateUserRequest.php`
- UI: `resources/views/apps/users/*.blade.php`
- Route: `routes/web/users.php`

## 3. Fitur Profil dan Pengaturan

### 3.1 Profil Pengguna
- Pengguna memperbarui nama, email, dan foto profil.
- Foto disimpan di disk `public` dan disalin ke `public/storage`.

**Bukti teknis:**
- Controller: `app/Http/Controllers/UserController.php`
- Request: `app/Http/Requests/UpdateProfileRequest.php`
- UI: `resources/views/apps/users/profile.blade.php`

### 3.2 Ganti Password
- Tersedia untuk pengguna yang login melalui halaman profil.

**Bukti teknis:**
- Controller: `app/Http/Controllers/UserController.php`
- Request: `app/Http/Requests/UpdatePasswordRequest.php`
- UI: `resources/views/apps/users/change-password.blade.php`

### 3.3 Tema (Dark/Light) dan Bahasa
- Belum ditemukan di project.

**Bukti teknis:**
- UI/JS tidak menampilkan toggle tema/bahasa di `resources/js/app.js` dan layout `resources/views/layouts/app.blade.php`

## 4. Fitur Presentasi dan Landing Page
- Landing page publik dengan hero, highlight program, fitur, dan CTA.
- Animasi/efek visual berbasis CSS (kelas motion-*).

**Bukti teknis:**
- UI: `resources/views/landing/index.blade.php`
- Route: `routes/web/home.php`

## 5. Infrastruktur Aplikasi

### 5.1 Routing dan Middleware
- Routing web terpisah per modul (home, auth, users, meetings, attendances).
- Middleware `auth` untuk membatasi akses modul internal.

**Bukti teknis:**
- `routes/web.php`, `routes/web/*.php`

### 5.2 Build dan Asset
- Vite untuk asset pipeline (CSS/JS).
- Aset front-end pada `resources/js` dan `resources/css`, output publik di `public/`.

**Bukti teknis:**
- `vite.config.js`
- `resources/js/app.js`
- `resources/css/app.css`

### 5.3 Storage File
- Upload file menggunakan disk `public`.
- Symlink `public/storage` disiapkan di konfigurasi.

**Bukti teknis:**
- `config/filesystems.php`
- `app/Http/Controllers/UserController.php`, `app/Http/Controllers/MeetingAssignmentController.php`

## 6. Fitur yang Belum Ditemukan di Project
- Modul course/lesson/enroll khas LMS klasik.
- API REST terpisah (`routes/api.php` tidak ada).
- Dashboard laporan akademik/sertifikat.
- Role middleware khusus (misal `role:admin/user`) dan redirect berbeda per role.
- Penjadwalan tugas/quiz dengan jadwal buka/deadline dan reminder otomatis.
- Penilaian rubrik untuk tugas meeting.
- Toggle tema dark/light dan bahasa ID/EN.
- Impersonate user oleh admin.

## 7. Ringkasan Fitur (Checklist)
- [x] Auth (login/register/forgot/reset; verify Belum ditemukan di project)
- [x] Role Admin & Pengguna (manual checks; tanpa middleware role)
- [x] Meeting (CRUD; cancel Belum ditemukan di project)
- [x] Materi (konten/video)
- [x] Lampiran pertemuan
- [x] Tugas + pengumpulan (tanpa jadwal buka/deadline)
- [ ] Penilaian rubrik (Belum ditemukan di project)
- [x] Absensi
- [x] Quiz + skor otomatis (essay manual)
- [x] Chatbot OJS
- [ ] Notifikasi email + scheduler (hanya meeting baru)
- [x] Manajemen pengguna (tanpa impersonate)
- [x] Profil + ganti password
- [ ] Dark/Light mode + bahasa ID/EN (Belum ditemukan di project)
