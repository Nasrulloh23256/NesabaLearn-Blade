# Fitur LMS NesabaLearn (Detail)

Dokumen ini merangkum fitur yang benar-benar ditemukan pada project LMS NesabaLearn berdasarkan kode di repositori. Jika ada fitur yang tidak ditemukan, akan diberi label "Belum ditemukan di project".

## 1. Fitur Inti (Fungsional)

### 1.1 Autentikasi dan Akun
- Registrasi akun pengguna baru melalui halaman `Auth/Register`.
- Login dengan session-based auth dan proteksi rate limit (5 percobaan).
- Lupa password, reset password, dan konfirmasi password.
- Verifikasi email sebelum akses penuh (middleware `verified`).
- Logout dari sesi aktif.

**Bukti teknis:**
- Routes: `routes/auth.php`
- Controllers: `app/Http/Controllers/Auth/*`
- Request: `app/Http/Requests/Auth/LoginRequest.php`
- View: `resources/js/Pages/Auth/*`

### 1.2 Role-Based Access (Admin vs Pengguna)
- Role `Admin` dan `Pengguna` untuk memisahkan akses.
- Redirect otomatis setelah login ke dashboard sesuai role.
- Middleware `role` untuk proteksi rute.

**Bukti teknis:**
- Middleware: `app/Http/Middleware/EnsureRole.php`
- Routing: `routes/web.php` (group `role:Admin` dan `role:Pengguna`)

### 1.3 Manajemen Pertemuan (Meeting)
- Admin dapat membuat, mengedit, menghapus, dan membatalkan pertemuan.
- Data pertemuan mencakup judul, tipe (Editorial/Artikel), deskripsi, tanggal, waktu, dan link meeting.
- Admin dapat melihat detail pertemuan lengkap beserta materi, lampiran, tugas, absensi, quiz, dan tugas terkumpul.
- Pengguna dapat melihat daftar pertemuan dan detail pertemuan.

**Bukti teknis:**
- Model: `app/Models/Meeting.php`
- Migration: `database/migrations/2025_12_18_193213_create_meetings_table.php`
- Controller: `app/Http/Controllers/Admin/MeetingController.php`, `app/Http/Controllers/User/MeetingController.php`
- UI: `resources/js/Pages/Admin/Meetings.jsx`, `resources/js/Pages/User/Meetings/Meetings.jsx`

### 1.4 Materi Pertemuan
- Admin dapat menambahkan materi pertemuan berupa konten teks atau video.
- Penyimpanan video menggunakan storage disk `public`.
- Admin dapat menghapus materi.

**Bukti teknis:**
- Model: `app/Models/MeetingMaterial.php`
- Migration: `database/migrations/2025_12_18_193735_create_meeting_materials_table.php`
- Controller: `app/Http/Controllers/Admin/MeetingMaterialController.php`
- UI: `resources/js/Pages/Admin/MeetingMaterialCreate.jsx`

### 1.5 Lampiran Pertemuan
- Admin dapat mengunggah lampiran pertemuan (PDF, DOC, PPT, gambar).
- Admin dapat menghapus lampiran.

**Bukti teknis:**
- Model: `app/Models/MeetingAttachment.php`
- Migration: `database/migrations/2025_12_18_193801_create_meeting_attachments_table.php`
- Controller: `app/Http/Controllers/Admin/MeetingAttachmentController.php`

### 1.6 Tugas Pertemuan
- Admin membuat tugas pertemuan dengan tipe konten atau file.
- Admin menentukan waktu buka dan deadline tugas.
- Admin bisa memperbarui atau menghapus tugas.
- Pengguna mengunggah tugas dengan file dan deskripsi.

**Bukti teknis:**
- Model: `app/Models/MeetingTask.php`, `app/Models/MeetingAssignment.php`
- Migration: `database/migrations/2025_12_20_000002_create_meeting_tasks_table.php`, `database/migrations/2025_12_18_193829_create_meeting_assignments_table.php`
- Controller: `app/Http/Controllers/Admin/MeetingTaskController.php`, `app/Http/Controllers/User/MeetingController.php`
- UI: `resources/js/Pages/Admin/MeetingAssignmentCreate.jsx`, `resources/js/Pages/User/Meetings/MeetingDetail.jsx`

### 1.7 Penilaian Tugas (Rubrik)
- Admin memberikan rubrik penilaian dan feedback mentor.
- Sistem menghitung total skor otomatis.
- Riwayat penilaian tersimpan di tabel tugas.

**Bukti teknis:**
- Migration: `database/migrations/2025_12_21_000001_add_review_fields_to_meeting_assignments_table.php`
- Controller: `app/Http/Controllers/Admin/MeetingAssignmentReviewController.php`
- UI: `resources/js/Pages/Admin/MeetingAssignmentReview.jsx`

### 1.8 Absensi Pertemuan
- Pengguna dapat absen hanya setelah waktu pertemuan dimulai.
- Status absensi disimpan dengan timestamp.

**Bukti teknis:**
- Model: `app/Models/Attendance.php`
- Migration: `database/migrations/2025_12_18_193706_create_attendances_table.php`
- Controller: `app/Http/Controllers/User/MeetingController.php`

### 1.9 Quiz
- Admin membuat quiz per pertemuan, lengkap dengan soal essay dan pilihan ganda.
- Admin mengatur waktu mulai, deadline, skor minimum, dan durasi.
- Pengguna hanya dapat mengerjakan quiz satu kali.
- Skor pilihan ganda dihitung otomatis, esai disimpan untuk penilaian manual.

**Bukti teknis:**
- Models: `app/Models/Quiz.php`, `QuizQuestion.php`, `QuestionOption.php`, `QuizAttempt.php`, `QuizAnswer.php`
- Migrations: `database/migrations/2025_12_18_193858_create_quizzes_table.php` hingga `2025_12_18_194059_create_quiz_answers_table.php`
- Controllers: `app/Http/Controllers/Admin/MeetingQuizController.php`, `app/Http/Controllers/User/QuizController.php`
- UI: `resources/js/Pages/Admin/MeetingQuizCreate.jsx`, `resources/js/Pages/User/Meetings/QuizTake.jsx`

### 1.10 Chatbot Pendamping
- Pengguna dapat bertanya seputar artikel ilmiah, jurnal, dan OJS.
- Sistem menyimpan riwayat percakapan.
- Chatbot dapat memakai Gemini API jika `GEMINI_API_KEY` disediakan.

**Bukti teknis:**
- Models: `app/Models/ChatbotConversation.php`, `ChatbotMessage.php`
- Migration: `database/migrations/2025_12_18_194127_create_chatbot_tables.php`
- Controller: `app/Http/Controllers/ChatbotController.php`
- UI: `resources/js/Pages/User/Meetings/Chatbot.jsx`
- Config: `config/services.php` (Gemini API)

### 1.11 Notifikasi Email
- Email notifikasi untuk meeting baru, tugas baru, quiz baru.
- Reminder meeting/tugas/quiz H-1 dan H-1 jam.
- Email hasil quiz dikirim ke pengguna.
- Log notifikasi disimpan untuk mencegah duplikasi.

**Bukti teknis:**
- Service: `app/Services/NotificationService.php`
- Mail: `app/Mail/NotificationMail.php`, `resources/views/emails/notification.blade.php`
- Migration: `database/migrations/2025_12_21_000003_create_notification_logs_table.php`
- Scheduler: `routes/console.php`

## 2. Fitur Administrasi

### 2.1 Dashboard Admin
- Statistik pengguna, jumlah meeting bulan ini, dan attendance rate.
- Alert otomatis (meeting terdekat, deadline tugas, pengguna baru).

**Bukti teknis:**
- Controller: `app/Http/Controllers/Admin/DashboardController.php`
- UI: `resources/js/Pages/Admin/Dashboard.jsx`

### 2.2 Manajemen Pengguna
- Admin dapat membuat, melihat, mengedit, dan menghapus user.
- Admin dapat impersonate (masuk sebagai pengguna).
- Status aktivitas dihitung dari last_login_at.

**Bukti teknis:**
- Controller: `app/Http/Controllers/Admin/UserController.php`
- UI: `resources/js/Pages/Admin/Users.jsx`, `UserCreate.jsx`, `UserEdit.jsx`, `UserDetail.jsx`
- Model: `app/Models/User.php`
- Migration: `database/migrations/2025_12_21_000002_add_last_login_at_to_users_table.php`

## 3. Fitur Profil dan Pengaturan

### 3.1 Profil Pengguna
- Pengguna dapat memperbarui nama, email, dan avatar.
- Email di-reset verifikasinya jika berubah.

**Bukti teknis:**
- Controller: `app/Http/Controllers/AccountProfileController.php`
- UI: `resources/js/Pages/Admin/Profile.jsx`, `resources/js/Pages/User/Meetings/Profile.jsx`

### 3.2 Ganti Password
- Tersedia untuk admin dan pengguna.

**Bukti teknis:**
- Controller: `app/Http/Controllers/Auth/PasswordController.php`
- UI: `resources/js/Pages/Admin/ChangePassword.jsx`, `resources/js/Pages/User/Meetings/ChangePassword.jsx`

### 3.3 Tema (Dark/Light) dan Bahasa
- Toggle dark/light mode melalui state client.
- Toggle bahasa Indonesia dan Inggris untuk konten landing serta admin copy.

**Bukti teknis:**
- Theme: `resources/js/context/ThemeContext.js`, `resources/js/hooks/useThemeMode.js`
- Bahasa: `resources/js/context/LanguageContext.jsx`
- Layout: `resources/js/Layouts/AdminLayout.jsx`, `UserLayout.jsx`

## 4. Fitur Presentasi dan Landing Page
- Landing page dengan hero, deskripsi program, fitur, dan CTA.
- Animasi UI menggunakan framer-motion/GSAP.

**Bukti teknis:**
- UI: `resources/js/Pages/App.jsx`
- Animasi: `framer-motion`, `resources/js/Components/SplitText.jsx`

## 5. Infrastruktur Aplikasi

### 5.1 Routing dan Middleware
- Routing web dan auth terstruktur.
- Middleware Inertia dan role.

**Bukti teknis:**
- `routes/web.php`, `routes/auth.php`
- `bootstrap/app.php`

### 5.2 Build dan Asset
- Vite build menghasilkan asset di `public/build`.
- Asset publik di `public/`.

**Bukti teknis:**
- `vite.config.js`
- `public/build/*`

### 5.3 Storage File
- File upload disimpan di disk `public`.
- Symlink `public/storage` untuk akses file.

**Bukti teknis:**
- `config/filesystems.php`

## 6. Fitur yang Belum Ditemukan di Project
- Modul course/lesson/enroll khas LMS klasik.
- API REST terpisah (`routes/api.php` tidak ada).
- Dashboard laporan akademik/sertifikat (tidak ditemukan).

## 7. Ringkasan Fitur (Checklist)
- [x] Auth (login/register/forgot/reset/verify)
- [x] Role Admin & Pengguna
- [x] Meeting + cancel
- [x] Materi (konten/video)
- [x] Lampiran pertemuan
- [x] Tugas + pengumpulan
- [x] Penilaian rubrik
- [x] Absensi
- [x] Quiz + skor otomatis
- [x] Chatbot OJS
- [x] Notifikasi email + scheduler
- [x] Manajemen pengguna
- [x] Profil + ganti password
- [x] Dark/Light mode + bahasa ID/EN
