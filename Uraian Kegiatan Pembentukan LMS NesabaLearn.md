# Uraian Kegiatan Pembentukan LMS NesabaLearn

**No:** 1  
**Judul:** Inisialisasi Project Laravel dan Struktur Repositori  
**Tanggal:** 1 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membuat proyek Laravel, menyiapkan struktur folder utama, serta menyiapkan berkas konfigurasi awal agar onboarding environment konsisten.  
**Bukti Kegiatan:** `composer.json`, `artisan`, `.env.example`

---

**Tanggal:** 2 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 3 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 2  
**Judul:** Konfigurasi Autentikasi dan Halaman Login  
**Tanggal:** 4 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengaktifkan rute autentikasi standar dan menyiapkan halaman login/register agar alur akses pengguna dapat diuji sejak awal.  
**Bukti Kegiatan:** `routes/web/auth.php`, `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`

---

**No:** 3  
**Judul:** Migrasi Tabel Pengguna dan Sesi  
**Tanggal:** 5 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun migration users, password reset, dan sessions untuk kebutuhan autentikasi, termasuk kolom role serta indeks email unik.  
**Bukti Kegiatan:** `database/migrations/0001_01_01_000000_create_users_table.php`

---

**No:** 4  
**Judul:** Pemodelan User dan Atribut Akses  
**Tanggal:** 6 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menetapkan atribut fillable/hidden, casting password, serta accessor foto profil agar data pengguna terkelola dengan aman.  
**Bukti Kegiatan:** `app/Models/User.php`

---

**No:** 5  
**Judul:** Profil Pengguna dan Manajemen Password  
**Tanggal:** 7 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun alur update profil dan password menggunakan form request agar validasi konsisten dan keamanan kata sandi terjaga.  
**Bukti Kegiatan:** `app/Http/Controllers/UserController.php`, `app/Http/Requests/UpdateProfileRequest.php`, `app/Http/Requests/UpdatePasswordRequest.php`, `resources/views/apps/users/profile.blade.php`

---

**No:** 6  
**Judul:** CRUD Pengguna untuk Admin  
**Tanggal:** 8 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membuat halaman daftar, tambah, edit, dan detail pengguna dengan validasi role serta unggah foto agar admin dapat mengelola akun.  
**Bukti Kegiatan:** `app/Http/Controllers/UserController.php`, `resources/views/apps/users/index.blade.php`, `resources/views/apps/users/create.blade.php`, `resources/views/apps/users/edit.blade.php`

---

**Tanggal:** 9 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 10 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 7  
**Judul:** Standarisasi Layout dan Komponen Navigasi  
**Tanggal:** 11 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menata layout app/auth dan komponen topbar, sidebar, serta breadcrumb agar navigasi konsisten di seluruh modul.  
**Bukti Kegiatan:** `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`, `resources/views/components/app/topbar.blade.php`

---

**No:** 8  
**Judul:** Dashboard Internal dan Ringkasan KPI  
**Tanggal:** 12 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyiapkan halaman dashboard agar siap menampilkan ringkasan pengguna dan meeting dari controller.  
**Bukti Kegiatan:** `routes/web/home.php`, `app/Http/Controllers/HomeController.php`, `resources/views/apps/dashboard/index.blade.php`

---

**No:** 9  
**Judul:** Landing Page Publik NesabaLearn  
**Tanggal:** 13 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun landing page publik dengan struktur section dan CTA untuk promosi fitur LMS.  
**Bukti Kegiatan:** `resources/views/landing/index.blade.php`, `routes/web/home.php`

---

**No:** 10  
**Judul:** Integrasi Asset Vite dan Frontend Bundle  
**Tanggal:** 14 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengatur pipeline asset Vite untuk CSS dan JavaScript agar build front-end stabil dan terstruktur.  
**Bukti Kegiatan:** `vite.config.js`, `resources/js/app.js`, `resources/css/app.css`

---

**No:** 11  
**Judul:** Desain Skema Meeting  
**Tanggal:** 15 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun tabel meetings dengan field jadwal, tipe, dan URL rapat untuk mendukung aktivitas editorial maupun artikel.  
**Bukti Kegiatan:** `database/migrations/2025_08_23_100819_create_meetings_table.php`, `app/Models/Meeting.php`

---

**Tanggal:** 16 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 17 Agustus 2025  
**Keterangan:** Hari libur (tanggal merah)

---

**No:** 12  
**Judul:** CRUD Meeting dan Routing  
**Tanggal:** 18 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membangun controller meeting dan rute resource agar proses create/update/delete terpusat serta mendukung pencarian.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingController.php`, `routes/web/meetings.php`

---

**No:** 13  
**Judul:** UI Daftar Meeting  
**Tanggal:** 19 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun halaman list meeting dengan pagination dan filter agar admin dapat mengelola jadwal secara efisien.  
**Bukti Kegiatan:** `resources/views/apps/meetings/index.blade.php`

---

**No:** 14  
**Judul:** Form Create dan Edit Meeting  
**Tanggal:** 20 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyelaraskan form create/edit meeting dengan kebutuhan input tanggal, jam, tipe, dan deskripsi.  
**Bukti Kegiatan:** `resources/views/apps/meetings/create.blade.php`, `resources/views/apps/meetings/edit.blade.php`

---

**No:** 15  
**Judul:** Lampiran Meeting dan Penyimpanan File  
**Tanggal:** 21 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyiapkan tabel lampiran dan model attachment untuk menyimpan metadata file serta mengintegrasikannya pada proses pembuatan meeting.  
**Bukti Kegiatan:** `database/migrations/2025_08_23_104756_create_meeting_attachments_table.php`, `app/Models/MeetingAttachment.php`, `app/Http/Controllers/MeetingController.php`

---

**No:** 16  
**Judul:** Endpoint Unduh Lampiran Meeting  
**Tanggal:** 22 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyediakan endpoint download lampiran dengan validasi meeting agar akses file terkontrol.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingAttachmentController.php`, `routes/web/meetings.php`

---

**Tanggal:** 23 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 24 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 17  
**Judul:** Skema Materi Meeting  
**Tanggal:** 25 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun tabel meeting_materials dan relasi ke meeting untuk mendukung konten teks maupun video.  
**Bukti Kegiatan:** `database/migrations/2025_08_25_041704_create_meeting_materials_table.php`, `app/Models/MeetingMaterial.php`

---

**No:** 18  
**Judul:** CRUD Materi Meeting  
**Tanggal:** 26 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengimplementasikan controller materi dan halaman create/edit/show serta menangani upload video ke storage publik.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingMaterialController.php`, `resources/views/apps/meetings/materials/create.blade.php`, `resources/views/apps/meetings/materials/show.blade.php`

---

**No:** 19  
**Judul:** Absensi Meeting  
**Tanggal:** 27 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyediakan tabel attendances dan endpoint pencatatan kehadiran dengan timestamp untuk setiap meeting.  
**Bukti Kegiatan:** `database/migrations/2025_08_23_110106_create_attendances_table.php`, `app/Http/Controllers/AttendanceController.php`, `routes/web/attendances.php`

---

**No:** 20  
**Judul:** Pengumpulan Tugas Meeting  
**Tanggal:** 28 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membangun modul assignment untuk upload tugas, menyimpan metadata file, serta menandai waktu pengumpulan.  
**Bukti Kegiatan:** `app/Models/MeetingAssignment.php`, `app/Http/Controllers/MeetingAssignmentController.php`

---

**No:** 21  
**Judul:** Unduh Tugas dan Arsip ZIP  
**Tanggal:** 29 Agustus 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menambahkan fitur unduh per peserta dan unduh massal ZIP dengan kontrol akses admin.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingAssignmentController.php`, `routes/web/meetings.php`

---

**Tanggal:** 30 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 31 Agustus 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 22  
**Judul:** Skema Kuis  
**Tanggal:** 1 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun tabel quizzes terkait meeting dan menyiapkan model Quiz dengan casting waktu dan batas skor.  
**Bukti Kegiatan:** `database/migrations/2025_08_25_081226_create_quizzes_table.php`, `app/Models/Quiz.php`

---

**No:** 23  
**Judul:** Pertanyaan dan Opsi Kuis  
**Tanggal:** 2 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyusun tabel quiz_questions serta question_options untuk mendukung soal esai dan pilihan ganda.  
**Bukti Kegiatan:** `database/migrations/2025_08_25_081419_create_quiz_questions_table.php`, `database/migrations/2025_08_25_081558_create_question_options_table.php`, `app/Models/QuizQuestion.php`

---

**No:** 24  
**Judul:** Percobaan Kuis (Attempt)  
**Tanggal:** 3 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menetapkan tabel quiz_attempts dan model QuizAttempt untuk mencatat sesi pengerjaan kuis berikut token dan skor.  
**Bukti Kegiatan:** `database/migrations/2025_08_26_093549_create_quiz_attempts_table.php`, `app/Models/QuizAttempt.php`

---

**No:** 25  
**Judul:** Jawaban Kuis  
**Tanggal:** 4 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membuat tabel quiz_answers untuk menyimpan jawaban per soal dan mengaitkannya ke attempt serta pertanyaan.  
**Bukti Kegiatan:** `database/migrations/2025_08_26_093857_create_quiz_answers_table.php`, `app/Models/QuizAnswer.php`

---

**Tanggal:** 5 September 2025  
**Keterangan:** Hari libur (tanggal merah)

---

**Tanggal:** 6 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 7 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 26  
**Judul:** CRUD Kuis per Meeting  
**Tanggal:** 8 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengimplementasikan pembuatan, pembaruan, dan penghapusan kuis beserta pertanyaan melalui QuizController.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizController.php`, `resources/views/apps/meetings/quizzes/create.blade.php`, `resources/views/apps/meetings/quizzes/edit.blade.php`

---

**No:** 27  
**Judul:** Pengerjaan Kuis dengan Timer  
**Tanggal:** 9 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menghubungkan start/continue/show attempt agar peserta mengerjakan kuis dengan countdown waktu.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizAttemptController.php`, `resources/views/apps/quizzes/attempt.blade.php`

---

**No:** 28  
**Judul:** Penyimpanan Progres dan Submit Kuis  
**Tanggal:** 10 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyediakan endpoint save/submit untuk menyimpan jawaban dan menghitung skor otomatis pada akhir attempt.  
**Bukti Kegiatan:** `app/Http/Controllers/QuizAttemptController.php`

---

**No:** 29  
**Judul:** Riwayat Attempt dan Detail Nilai  
**Tanggal:** 11 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyiapkan halaman history attempt dan detail skor agar peserta dapat meninjau performa kuis.  
**Bukti Kegiatan:** `resources/views/apps/quizzes/attempts/index.blade.php`, `resources/views/apps/quizzes/attempts/detail.blade.php`

---

**No:** 30  
**Judul:** Validasi Form Request Modul Inti  
**Tanggal:** 12 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menerapkan form request untuk meeting, materi, dan kuis agar sanitasi input konsisten dan error terstruktur.  
**Bukti Kegiatan:** `app/Http/Requests/StoreMeetingRequest.php`, `app/Http/Requests/UpdateMeetingRequest.php`, `app/Http/Requests/StoreQuizRequest.php`, `app/Http/Requests/UpdateQuizRequest.php`

---

**Tanggal:** 13 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 14 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 31  
**Judul:** Skema Chatbot dan Riwayat Percakapan  
**Tanggal:** 15 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membuat tabel chatbot_conversations dan chatbot_messages untuk menyimpan sesi tanya jawab pengguna.  
**Bukti Kegiatan:** `database/migrations/2025_11_12_000000_create_chatbot_tables.php`, `app/Models/ChatbotConversation.php`, `app/Models/ChatbotMessage.php`

---

**No:** 32  
**Judul:** Integrasi Chatbot Gemini  
**Tanggal:** 16 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menghubungkan ChatbotController ke API Gemini dan menyimpan pesan user/assistant ke database.  
**Bukti Kegiatan:** `app/Http/Controllers/ChatbotController.php`, `config/services.php`

---

**No:** 33  
**Judul:** UI Chatbot dan Riwayat Chat  
**Tanggal:** 17 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Membangun halaman chatbot dengan area percakapan, daftar riwayat, dan input pertanyaan yang mendukung submit via enter.  
**Bukti Kegiatan:** `resources/views/apps/chatbot/index.blade.php`

---

**No:** 34  
**Judul:** Manajemen Riwayat Chat  
**Tanggal:** 18 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menambahkan fitur rename, hapus, dan pencarian riwayat pada sidebar percakapan.  
**Bukti Kegiatan:** `resources/views/apps/chatbot/index.blade.php`, `routes/web/users.php`

---

**No:** 35  
**Judul:** Polishing Tampilan Chatbot  
**Tanggal:** 19 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Merapikan format jawaban AI, spacing paragraf, serta menampilkan status loading pada tombol submit.  
**Bukti Kegiatan:** `resources/views/apps/chatbot/index.blade.php`

---

**Tanggal:** 20 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 21 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 36  
**Judul:** Penguatan Middleware Auth  
**Tanggal:** 22 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengelompokkan route meeting, user, dan chatbot di bawah middleware auth agar akses internal terlindungi.  
**Bukti Kegiatan:** `routes/web/meetings.php`, `routes/web/users.php`, `routes/web/home.php`

---

**No:** 37  
**Judul:** Notifikasi Meeting Baru  
**Tanggal:** 23 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengaktifkan notifikasi meeting baru untuk seluruh pengguna role user melalui NewMeetingNotification.  
**Bukti Kegiatan:** `app/Notifications/NewMeetingNotification.php`, `app/Http/Controllers/MeetingController.php`

---

**No:** 38  
**Judul:** Manajemen File dan Public Storage  
**Tanggal:** 24 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyiapkan mekanisme penyalinan file ke public/storage untuk foto profil dan tugas agar dapat diakses front-end.  
**Bukti Kegiatan:** `app/Http/Controllers/UserController.php`, `app/Http/Controllers/MeetingAssignmentController.php`

---

**No:** 39  
**Judul:** Optimasi Eager Loading Meeting  
**Tanggal:** 25 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Mengoptimalkan MeetingController::show dengan eager loading relasi utama untuk menghindari query N+1.  
**Bukti Kegiatan:** `app/Http/Controllers/MeetingController.php`, `app/Models/Meeting.php`

---

**No:** 40  
**Judul:** Konsistensi Layout dan Komponen UI  
**Tanggal:** 26 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menyelaraskan layout app/auth serta komponen topbar, sidebar, footer, dan toast agar antarmuka konsisten.  
**Bukti Kegiatan:** `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`, `resources/views/components/app/footer.blade.php`

---

**Tanggal:** 27 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 28 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 41  
**Judul:** Dokumentasi Proyek  
**Tanggal:** 29 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Memperbarui README untuk menjelaskan modul meeting, kuis, absensi, dan chatbot serta alur instalasi lokal.  
**Bukti Kegiatan:** `README.md`

---

**No:** 42  
**Judul:** Regression Test dan Konfigurasi PHPUnit  
**Tanggal:** 30 September 2025  
**Waktu Kegiatan:** 540 Menit  
**Uraian:** Menjalankan ExampleTest dan memastikan konfigurasi PHPUnit tetap selaras dengan struktur aplikasi.  
**Bukti Kegiatan:** `tests/Feature/ExampleTest.php`, `phpunit.xml`

---

**Total Waktu Kegiatan:** 22680 Menit  
**Total Waktu:** 378 Jam