# 3.2 Bentuk Penugasan

Pada proyek LMS NesabaLearn, saya **Muhammad Nasrulloh** berperan sebagai **Backend Developer** dan berkolaborasi dengan **Riefkika Martavia** sebagai **Frontend Developer**. Tugas saya berfokus pada perancangan arsitektur backend, pemodelan database, implementasi logika bisnis, integrasi modul pembelajaran, serta pengamanan dan validasi data. Dalam prosesnya, saya juga terlibat dalam perancangan **UI/UX** bersama Riefkika Martavia untuk memastikan alur fitur backend selaras dengan kebutuhan pengguna dan tampilan antarmuka.

Berikut bentuk penugasan yang saya kerjakan secara rinci pada pengembangan backend Laravel LMS NesabaLearn.

| No | Bentuk Penugasan | Uraian Kegiatan | Output |
| --- | --- | --- | --- |
| 1 | Analisis Kebutuhan Sistem | Menganalisis kebutuhan fungsional LMS (meeting, materi, kuis, absensi, tugas, chatbot) dan memetakan alur data agar siap diimplementasikan ke backend. | Dokumen kebutuhan dan pemetaan modul backend |
| 2 | Perancangan Skema Database | Mendesain struktur tabel dan relasi inti (users, meetings, materials, attachments, assignments, attendances, quizzes, attempts, answers, chatbot) agar konsisten dengan kebutuhan LMS. | Skema database dan migration Laravel |
| 3 | Implementasi Autentikasi & Role | Mengaktifkan autentikasi Laravel, mengatur role `admin` dan `user`, serta menyiapkan pembatasan akses pada rute penting. | Sistem login, register, dan kontrol akses |
| 4 | CRUD Meeting | Mengimplementasikan CRUD meeting lengkap dengan pencarian, filter tipe meeting, dan penjadwalan untuk kebutuhan editorial/artikel. | MeetingController, route resource, dan halaman meeting |
| 5 | Manajemen Lampiran Meeting | Menangani upload, penyimpanan, dan pengunduhan lampiran meeting secara aman dengan validasi konteks meeting. | Modul lampiran meeting dan endpoint download |
| 6 | Manajemen Materi Meeting | Menyediakan CRUD materi meeting dengan dukungan konten teks maupun video, termasuk streaming video dari storage. | MeetingMaterialController dan halaman materi |
| 7 | Pengumpulan Tugas Meeting | Mengatur proses upload tugas, pembaruan file, penghapusan, dan unduh massal ZIP untuk admin. | MeetingAssignmentController dan manajemen file tugas |
| 8 | Modul Absensi | Menyusun pencatatan kehadiran peserta pada meeting tertentu dengan timestamp dan status kehadiran. | AttendanceController dan tabel attendances |
| 9 | Modul Kuis & Bank Soal | Membuat struktur kuis, pertanyaan, dan opsi jawaban; termasuk validasi skor dan tipe soal (essay/multiple choice). | QuizController, QuizQuestion, QuestionOption |
| 10 | Alur Pengerjaan Kuis | Mengimplementasikan alur attempt (start, continue, save, submit) serta perhitungan skor otomatis dan penilaian esai. | QuizAttemptController dan QuizAnswer |
| 11 | Integrasi Chatbot AI | Menyediakan endpoint tanya jawab, menyimpan percakapan dan pesan, serta mengelola riwayat (rename, delete, search). | ChatbotController dan tabel chatbot_conversations/messages |
| 12 | Validasi & Keamanan Input | Menggunakan Form Request untuk validasi data penting (meeting, materi, kuis, profil) dan transaksi database agar data konsisten. | Store/Update Request dan logika transaksi |
| 13 | Notifikasi Sistem | Mengirim notifikasi meeting baru ke pengguna sesuai role agar informasi jadwal tersampaikan. | NewMeetingNotification dan integrasi controller |
| 14 | Integrasi Backend ke UI | Menyelaraskan output backend dengan kebutuhan tampilan, memastikan data terload dengan eager loading dan format siap render. | Controller + relasi model untuk view Blade |
| 15 | UI/UX Collaboration | Berkolaborasi dengan frontend untuk menyusun wireframe alur fitur, menentukan kebutuhan data, dan menyesuaikan struktur UI agar sesuai flow backend. | Rancangan alur UI/UX dan daftar kebutuhan data |
| 16 | Pengujian & Debugging | Melakukan uji fungsional, memeriksa error alur kuis/tugas, serta memastikan konfigurasi PHPUnit tetap berjalan. | Stabilitas modul inti dan konfigurasi testing |
| 17 | Dokumentasi Teknis | Menulis dokumentasi instalasi dan modul pada README agar tim mudah melakukan setup dan pemeliharaan. | README dan panduan instalasi |

Catatan: Seluruh pekerjaan backend diimplementasikan dengan Laravel dan diselaraskan dengan kebutuhan antarmuka bersama Riefkika Martavia agar proses pembelajaran di LMS NesabaLearn berjalan stabil, terstruktur, dan mudah digunakan.
