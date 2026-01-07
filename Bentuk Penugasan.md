# 3.2 Bentuk Penugasan (Proyek Rebuild LMS NesabaLearn)

Pada proyek rebuild LMS NesabaLearn, sistem lama berbasis Laravel + Blade + MySQL direstrukturisasi menjadi arsitektur baru dengan **React.js** sebagai frontend, **Laravel** sebagai backend, **Inertia.js** sebagai penghubung antara React dan Laravel dalam satu repository, serta **PostgreSQL** sebagai basis data. Rebuild ini bertujuan meningkatkan modularitas, skalabilitas, dan pengalaman pengguna.

- **Muhammad Nasrulloh:** Fullstack Developer (frontend dan backend).
- **Riefkika Martavia:** UI/UX Designer menggunakan Figma.
- **Kolaborasi:** Desain UI/UX dirancang bersama agar alur tampilan selaras dengan kebutuhan backend dan alur data.

Berikut rincian bentuk penugasan pada proyek rebuild, mencakup sisi frontend dan backend secara detail.

| No | Bentuk Penugasan | Uraian Kegiatan | Output |
| --- | --- | --- | --- |
| 1 | Analisis Kebutuhan Rebuild | Meninjau proses bisnis LMS lama, memetakan modul yang dipertahankan/ditingkatkan, serta menyusun backlog kebutuhan rebuild. | Dokumen kebutuhan dan daftar prioritas fitur |
| 2 | Perancangan UI/UX (Kolaborasi) | Menyusun wireframe, flow pengguna, dan design system bersama Riefkika Martavia untuk seluruh modul utama LMS. | Figma wireframe, mockup, dan panduan UI |
| 3 | Setup Stack Rebuild | Menyiapkan project Laravel + Inertia + React + Vite agar frontend dan backend berada dalam satu repository. | Scaffold project, konfigurasi Vite dan Inertia |
| 4 | Konfigurasi PostgreSQL | Mengubah konfigurasi database dari MySQL ke PostgreSQL serta menyesuaikan driver, koneksi, dan environment. | Konfigurasi koneksi PostgreSQL pada Laravel |
| 5 | Migrasi Skema Database | Menyesuaikan migration agar kompatibel dengan PostgreSQL, termasuk tipe data, enum, dan constraint. | Migration terbaru untuk PostgreSQL |
| 6 | Pemodelan Data dan Relasi | Menyusun ulang model Eloquent, relasi, serta casting untuk modul inti (users, meetings, materials, quizzes, assignments, chatbot). | Model Eloquent dan relasi data |
| 7 | Autentikasi dan Role | Mengintegrasikan autentikasi Laravel dan menerapkan kontrol akses berbasis role (admin/user) pada rute dan modul sensitif. | Sistem login, role, dan middleware akses |
| 8 | Backend Modul Meeting | Mengimplementasikan CRUD meeting, termasuk jadwal, tipe meeting, dan penyimpanan metadata. | MeetingController, routes, dan validasi |
| 9 | Backend Materi dan Lampiran | Menyediakan modul materi (konten/video), upload lampiran, serta endpoint download/streaming. | MeetingMaterialController dan attachment handler |
| 10 | Backend Tugas dan Absensi | Mengimplementasikan upload tugas, pembaruan tugas, penghapusan, serta pencatatan absensi peserta. | MeetingAssignmentController dan AttendanceController |
| 11 | Backend Kuis dan Penilaian | Membangun alur kuis (quiz, question, option, attempt, answer) termasuk autosave, submit, dan skor otomatis. | QuizController dan QuizAttemptController |
| 12 | Backend Chatbot dan Riwayat | Menyusun penyimpanan riwayat chat, endpoint tanya jawab, serta manajemen rename/hapus percakapan. | ChatbotController dan tabel chatbot |
| 13 | Validasi dan Keamanan Input | Menggunakan Form Request, transaksi DB, serta sanitasi input agar data konsisten dan aman. | Store/Update Request dan logika validasi |
| 14 | Integrasi Inertia ke Frontend | Menghubungkan data backend ke halaman React melalui Inertia, termasuk props, pagination, dan error handling. | Page props stabil dan integrasi data |
| 15 | Rebuild Layout React | Membangun layout global (topbar, sidebar, breadcrumb) agar konsisten di seluruh halaman. | Komponen layout React |
| 16 | Implementasi Halaman React | Membuat ulang halaman dashboard, meeting, kuis, pengguna, dan chatbot sesuai desain baru. | Halaman React per modul |
| 17 | Pengelolaan Form dan State | Menangani form dan state menggunakan Inertia form helpers, validasi error, dan feedback UI. | Form interaktif dan UX konsisten |
| 18 | Testing dan Debugging | Melakukan uji fungsional, memperbaiki bug integrasi React-Inertia, serta memastikan alur backend stabil. | Sistem stabil dan minim error kritis |
| 19 | Dokumentasi Teknis | Menulis panduan setup, struktur modul, dan catatan integrasi backend-frontend. | README dan dokumentasi proyek |

Keseluruhan penugasan di atas memastikan proyek rebuild LMS NesabaLearn berjalan terstruktur dari sisi frontend dan backend, dengan desain UI/UX yang selaras kebutuhan pengguna akhir.
