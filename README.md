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

### 🔐 1. Autentikasi & Multi-Role

* [x] Login dengan validasi database
* [x] Password di-hash menggunakan **bcrypt**
* [x] Session-based authentication
* [x] Role pengguna: **Admin** dan **Mahasiswa**
* [x] Redirect otomatis jika sudah login
* [x] Pembatasan akses berdasarkan role

### 📝 2. CRUD Kegiatan + Upload Multiple File

* [x] Tambah, edit, dan hapus kegiatan
* [x] Upload banyak dokumen sekaligus per kegiatan
* [x] Penyimpanan file pada folder `uploads/`
* [x] Integrasi **DataTables** (pencarian, pagination, sorting)

### ✍️ 3. Tanda Tangan Digital (Canvas)

* [x] TTD menggunakan **HTML5 Canvas**
* [x] Fitur **Undo** dan **Clear**
* [x] Penyimpanan TTD sebagai gambar PNG
* [x] Menampilkan TTD pada detail kegiatan

### 🎬 4. Manajemen Media

* [x] Upload video (MP4), audio (MP3), dan animasi (GIF)
* [x] Preview media melalui modal
* [x] DataTables untuk pengelolaan media
* [x] Hapus media dari database dan server

### 👥 5. Manajemen User (Admin Panel)

* [x] Halaman khusus admin (`users.php`)
* [x] CRUD pengguna
* [x] Pengaturan role admin/mahasiswa
* [x] Password hashing saat penyimpanan
* [x] Proteksi agar admin tidak dapat menghapus akun sendiri

### 📊 6. Dashboard Interaktif

* [x] Statistik ringkas dengan 4 kartu informasi
* [x] Grafik batang kegiatan per bulan (**Chart.js**)
* [x] Grafik donat distribusi media
* [x] Grafik garis dokumen per kegiatan
* [x] Daftar kegiatan terbaru
* [x] Sidebar dinamis berdasarkan role

### 📄 7. Export Laporan

* [x] Export PDF menggunakan **Dompdf**
* [x] Export CSV (kompatibel dengan Excel)
* [x] Tombol export pada halaman laporan

### 🎓 8. Fitur Mahasiswa

* [x] Pendaftaran kegiatan
* [x] Upload tugas/laporan kegiatan
* [x] Riwayat partisipasi kegiatan

### 🎨 9. UI/UX Modern & Responsif

* [x] Desain modern dengan palet biru/teal
* [x] Sidebar desktop dan mobile
* [x] Modal untuk preview media dan dokumen
* [x] Animasi transisi dan fade-in
* [x] Mobile responsive dengan hamburger menu

### 🛡️ 10. Keamanan Dasar

* [x] Password hashing
* [x] Validasi session di setiap halaman
* [x] Validasi role pengguna
* [x] Prepared statements untuk mencegah SQL Injection

---

## 📈 Progress Pengembangan

| Fitur                    | Status    |
| ------------------------ | --------- |
| Autentikasi & Multi-Role | ✅ Selesai |
| CRUD Kegiatan            | ✅ Selesai |
| Upload Multiple File     | ✅ Selesai |
| Tanda Tangan Digital     | ✅ Selesai |
| Manajemen Media          | ✅ Selesai |
| Manajemen User           | ✅ Selesai |
| Dashboard Interaktif     | ✅ Selesai |
| Export PDF & CSV         | ✅ Selesai |
| Fitur Mahasiswa          | ✅ Selesai |
| UI/UX Responsif          | ✅ Selesai |
| Keamanan Dasar           | ✅ Selesai |

### 🔄 Pengembangan Selanjutnya

* [ ] Implementasi CSRF Token
* [ ] Notifikasi real-time
* [ ] Export Excel menggunakan PhpSpreadsheet
* [ ] API REST untuk integrasi aplikasi mobile
* [ ] Email notification dan reset password
* [ ] Audit log aktivitas pengguna

---

## 🗄️ Database

Database menggunakan MySQL dengan nama:

```sql
simaka_db
```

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
