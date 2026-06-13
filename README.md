# SIMAKA - Sistem Informasi Manajemen Kegiatan Mahasiswa

## 📌 Deskripsi Project

SIMAKA (Sistem Informasi Manajemen Kegiatan Mahasiswa) adalah aplikasi berbasis web yang digunakan untuk membantu pengelolaan data kegiatan mahasiswa secara digital. Sistem ini menyediakan fitur pengelolaan kegiatan, dokumen pendukung, media kegiatan, serta tanda tangan digital untuk mempermudah administrasi dan dokumentasi kegiatan.

Aplikasi dikembangkan menggunakan **PHP Native** dan **MySQL** dengan koneksi database menggunakan **PDO**.

---

## 🚀 Teknologi yang Digunakan

* PHP Native
* MySQL
* PDO (PHP Data Objects)
* HTML5
* CSS3
* JavaScript

---

## ✨ Fitur Aplikasi

### ✅ Fitur yang Sudah Selesai

* [x] Login dan Logout berbasis session
* [x] Dashboard statistik kegiatan
* [x] Manajemen data kegiatan
* [x] Detail kegiatan
* [x] Upload dokumen kegiatan
* [x] Upload media kegiatan
* [x] Tanda tangan digital (TTD)
* [x] Laporan kegiatan
* [x] Integrasi database MySQL menggunakan PDO

### 🔄 Pengembangan Selanjutnya

### 1. 👥 Manajemen User (Admin Panel)

* [ ] Membuat halaman `users.php` untuk CRUD pengguna (khusus admin).
* [ ] Menambahkan tabel `users` pada database.
* [ ] Mengubah sistem login agar menggunakan tabel `users`.
* [ ] Mengimplementasikan `password_hash()` dan `password_verify()` untuk keamanan password.
* [ ] Menambahkan `session role` (admin dan mahasiswa).
* [ ] Membatasi akses halaman dan menu berdasarkan role pengguna.

### 2. 📄 Export Laporan PDF & Excel

* [ ] Menambahkan fitur export data kegiatan ke format Excel menggunakan **PhpSpreadsheet**.
* [ ] Menambahkan fitur export laporan PDF menggunakan **Dompdf** atau **TCPDF**.
* [ ] Menambahkan tombol **Export PDF** dan **Export Excel** pada halaman laporan.

### 3. 🔐 Peningkatan Keamanan & User Experience

* [ ] Mengimplementasikan hash password saat registrasi pengguna.
* [ ] Menambahkan validasi **CSRF Token** pada form.
* [ ] Membatasi tipe dan ukuran file upload.
* [ ] Menambahkan log aktivitas pengguna.
* [ ] Menambahkan notifikasi sistem menggunakan session alert atau real-time notification.

### 4. 📊 Dashboard Interaktif

* [ ] Mengintegrasikan **Chart.js** untuk visualisasi data.
* [ ] Menampilkan grafik kegiatan per bulan.
* [ ] Menampilkan statistik kegiatan berdasarkan kategori atau tipe.

### 5. 🎓 Fitur Mahasiswa (Frontend)

* [ ] Pendaftaran kegiatan oleh mahasiswa.
* [ ] Upload tugas atau dokumen kegiatan.
* [ ] Menampilkan riwayat partisipasi kegiatan mahasiswa.


---

## 🗄️ Database

Database menggunakan MySQL dengan nama:

```sql
simaka_db
```

### Tabel Database

| Tabel              | Deskripsi                            |
| ------------------ | ------------------------------------ |
| `kegiatan`         | Menyimpan data kegiatan mahasiswa    |
| `dokumen_kegiatan` | Menyimpan dokumen pendukung kegiatan |
| `media`            | Menyimpan media kegiatan             |

---

## ⚙️ Cara Menjalankan Project

1. Clone repository.
2. Import file `simaka_db.sql` ke MySQL.
3. Atur konfigurasi database pada `includes/config.php`.
4. Jalankan Apache dan MySQL.
5. Akses melalui browser.

---

## 📈 Progress Pengembangan

| Modul                | Status    |
| -------------------- | --------- |
| Login & Logout       | ✅ Selesai |
| Dashboard            | ✅ Selesai |
| Manajemen Kegiatan   | ✅ Selesai |
| Dokumen Kegiatan     | ✅ Selesai |
| Media Kegiatan       | ✅ Selesai |
| Tanda Tangan Digital | ✅ Selesai |
| Laporan              | ✅ Selesai |

---

## 👨‍💻 Developer

Dikembangkan untuk keperluan pembelajaran dan implementasi Sistem Informasi Manajemen Kegiatan Mahasiswa (SIMAKA).
