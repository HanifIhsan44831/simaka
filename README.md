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

* [ ] Registrasi pengguna
* [ ] Hak akses multi-role
* [ ] Export laporan PDF/Excel
* [ ] Responsive design untuk mobile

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
