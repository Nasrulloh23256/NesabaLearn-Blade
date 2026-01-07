# Uraian Kegiatan Pembentukan Frontend Laravel

**No:** 1  
**Judul:** Standarisasi Layout Utama Blade  
**Tanggal:** 1 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menyusun struktur `@yield` dan slot komponen pada layout utama sehingga semua halaman administratif dan publik mewarisi header/footer yang konsisten, sekaligus membersihkan deklarasi aset agar mudah dipaketkan via Vite.  
**Bukti Kegiatan:** `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`

---

**No:** 2  
**Judul:** Penyempurnaan Hero Landing dan CTA  
**Tanggal:** 2 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Mengatur ulang section hero, konten manfaat, dan tombol ajakan bertindak menggunakan ilustrasi aktual supaya landing page merepresentasikan brand NesabaLearn dan tetap ringan di perangkat mobile.  
**Bukti Kegiatan:** `resources/views/landing/index.blade.php`, `public/img/placeholder/landing1.jpg`, `public/img/logo/nesabalearn-logo.png`

---

**No:** 3  
**Judul:** Widget Statistik Dashboard  
**Tanggal:** 3 September 2025  
**Waktu Kegiatan:** 270 Menit  
**Uraian:** Menyambungkan data pengguna dan meeting ke kartu ringkasan serta grafik pertumbuhan sehingga admin langsung melihat KPI begitu masuk dashboard tanpa melakukan refresh manual.  
**Bukti Kegiatan:** `resources/views/apps/dashboard/index.blade.php`, `resources/js/app.js`

---

**No:** 4  
**Judul:** Komponen Navigasi Global  
**Tanggal:** 4 September 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Mendesain ulang topbar, sidebar, dan breadcrumb supaya state menu aktif mengikuti rute Laravel serta mendukung collapsible menu ketika layar menyempit.  
**Bukti Kegiatan:** `resources/views/components/app/topbar.blade.php`, `resources/views/components/app/sidebar.blade.php`, `resources/views/components/app/breadcrumb.blade.php`

---

**Tanggal:** 5 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 6 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 7 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 5  
**Judul:** Daftar Meeting Responsif  
**Tanggal:** 8 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Mengimplementasikan tabel meeting dengan filter dan pagination yang tetap terbaca pada layar kecil, termasuk penyelarasan breadcrumb dan footer agar halaman index rapih.  
**Bukti Kegiatan:** `resources/views/apps/meetings/index.blade.php`, `resources/views/components/app/footer.blade.php`

---

**No:** 6  
**Judul:** Halaman Detail Meeting & Materi  
**Tanggal:** 9 September 2025  
**Waktu Kegiatan:** 320 Menit  
**Uraian:** Menyatukan panel detail meeting, daftar materi, serta status tugas dalam satu tampilan dengan card responsif sehingga peserta hanya perlu satu halaman untuk memantau kebutuhan.  
**Bukti Kegiatan:** `resources/views/apps/meetings/show.blade.php`, `resources/views/apps/meetings/materials/show.blade.php`

---

**No:** 7  
**Judul:** Formulir Meeting Baru  
**Tanggal:** 10 September 2025  
**Waktu Kegiatan:** 250 Menit  
**Uraian:** Memperbaiki form create meeting dengan validasi visual, grouping field waktu, serta helper upload lampiran untuk memastikan admin tidak salah input sebelum submit.  
**Bukti Kegiatan:** `resources/views/apps/meetings/create.blade.php`, `resources/views/components/app/toast.blade.php`

---

**No:** 8  
**Judul:** Pembaruan Meeting dan Materi  
**Tanggal:** 11 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Mengoptimalkan tampilan edit meeting dan edit materi agar perubahan konten, tipe video, dan re-upload file memiliki indikator status yang jelas.  
**Bukti Kegiatan:** `resources/views/apps/meetings/edit.blade.php`, `resources/views/apps/meetings/materials/edit.blade.php`

---

**No:** 9  
**Judul:** Builder Kuis per Meeting  
**Tanggal:** 12 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menyusun ulang form pembuatan/penyuntingan kuis beserta daftar pertanyaan supaya admin dapat menambah soal, skor, dan tipe pilihan ganda secara bertahap.  
**Bukti Kegiatan:** `resources/views/apps/meetings/quizzes/create.blade.php`, `resources/views/apps/meetings/quizzes/edit.blade.php`

---

**Tanggal:** 13 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 14 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 10  
**Judul:** Halaman Eksekusi Kuis dengan Timer  
**Tanggal:** 15 September 2025  
**Waktu Kegiatan:** 330 Menit  
**Uraian:** Merancang layout pengerjaan kuis, timer, navigasi soal, serta indikator sisa waktu agar peserta nyaman mengisi dan bisa menyimpan progres berkala.  
**Bukti Kegiatan:** `resources/views/apps/quizzes/attempt.blade.php`, `resources/js/bootstrap.js`

---

**No:** 11  
**Judul:** Riwayat Attempt dan Detail Penilaian  
**Tanggal:** 16 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Membuat tabel riwayat attempt dan halaman detail skor dengan breakdown jawaban benar/salah sehingga peserta dan admin dapat meninjau performa.  
**Bukti Kegiatan:** `resources/views/apps/quizzes/attempts/index.blade.php`, `resources/views/apps/quizzes/attempts/detail.blade.php`

---

**No:** 12  
**Judul:** CRUD Pengguna untuk Admin  
**Tanggal:** 17 September 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Menyelaraskan tampilan daftar, form buat, dan form edit user agar validasi role, unggah foto, serta aksi hapus tampil jelas bagi admin.  
**Bukti Kegiatan:** `resources/views/apps/users/index.blade.php`, `resources/views/apps/users/create.blade.php`, `resources/views/apps/users/edit.blade.php`

---

**No:** 13  
**Judul:** Profil dan Ganti Password Pengguna  
**Tanggal:** 18 September 2025  
**Waktu Kegiatan:** 230 Menit  
**Uraian:** Memoles halaman profil pribadi serta form ubah kata sandi dengan preview foto dan feedback kesalahan supaya pengguna mudah melakukan pembaruan data.  
**Bukti Kegiatan:** `resources/views/apps/users/profile.blade.php`, `resources/views/apps/users/change-password.blade.php`

---

**No:** 14  
**Judul:** Konsolidasi Halaman Autentikasi  
**Tanggal:** 19 September 2025  
**Waktu Kegiatan:** 250 Menit  
**Uraian:** Menyeragamkan tema login, register, reset password, dan verifikasi email agar pengalaman autentikasi terasa satu napas dengan dashboard.  
**Bukti Kegiatan:** `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/auth/passwords/reset.blade.php`

---

**Tanggal:** 20 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 21 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 15  
**Judul:** Panel Pengumpulan Tugas Meeting  
**Tanggal:** 22 September 2025  
**Waktu Kegiatan:** 300 Menit  
**Uraian:** Menambahkan daftar status unggah, tombol download, dan helper ukuran file pada section tugas sehingga peserta tahu apakah submission mereka berhasil.  
**Bukti Kegiatan:** `resources/views/apps/meetings/show.blade.php`, `resources/views/apps/meetings/index.blade.php`

---

**No:** 16  
**Judul:** Interaksi Absensi dan Notifikasi Toast  
**Tanggal:** 23 September 2025  
**Waktu Kegiatan:** 220 Menit  
**Uraian:** Memberi feedback visual ketika peserta mencatat kehadiran dengan memanfaatkan komponen toast Bootstrap, termasuk pesan sukses/gagal yang konsisten.  
**Bukti Kegiatan:** `resources/views/apps/meetings/show.blade.php`, `resources/views/components/app/toast.blade.php`

---

**No:** 17  
**Judul:** Integrasi Asset Pipeline Vite  
**Tanggal:** 24 September 2025  
**Waktu Kegiatan:** 260 Menit  
**Uraian:** Menata ulang import CSS dan JavaScript, memecah modul ke `resources/js/app.js`, serta mengatur alias di konfigurasi Vite agar build front-end lebih stabil.  
**Bukti Kegiatan:** `vite.config.js`, `resources/js/app.js`, `resources/css/app.css`

---

**No:** 18  
**Judul:** Optimasi Bagian Testimoni Landing  
**Tanggal:** 25 September 2025  
**Waktu Kegiatan:** 240 Menit  
**Uraian:** Menambahkan carousel testimoni ringan dengan gambar aktual sehingga landing menampilkan bukti sosial namun tetap cepat dimuat.  
**Bukti Kegiatan:** `resources/views/landing/index.blade.php`, `public/img/placeholder/landing2.jpg`

---

**No:** 19  
**Judul:** Audit Aksesibilitas Navigasi  
**Tanggal:** 26 September 2025  
**Waktu Kegiatan:** 210 Menit  
**Uraian:** Memastikan struktur heading, fokus keyboard, dan kontras warna pada layout utama memenuhi standar AA terutama untuk sidebar dan topbar.  
**Bukti Kegiatan:** `resources/views/layouts/app.blade.php`, `resources/views/components/app/topbar.blade.php`

---

**Tanggal:** 27 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**Tanggal:** 28 September 2025  
**Keterangan:** Hari libur (tidak ada kegiatan)

---

**No:** 20  
**Judul:** Dokumentasi Gaya Antarmuka  
**Tanggal:** 29 September 2025  
**Waktu Kegiatan:** 230 Menit  
**Uraian:** Menambahkan catatan penggunaan komponen UI pada README agar developer lanjutan mengetahui guideline warna, tipografi, dan contoh markup.  
**Bukti Kegiatan:** `README.md`, `resources/css/app.css`

---

**No:** 21  
**Judul:** Smoke Test UI bersama PHPUnit  
**Tanggal:** 30 September 2025  
**Waktu Kegiatan:** 220 Menit  
**Uraian:** Menjalankan ExampleTest untuk memastikan view utama dapat di-render, lalu menyesuaikan konfigurasi PHPUnit agar memuat namespace dan asset terbaru.  
**Bukti Kegiatan:** `tests/Feature/ExampleTest.php`, `phpunit.xml`, `resources/views/layouts/app.blade.php`

---
