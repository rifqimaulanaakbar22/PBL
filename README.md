# WebPBL - Sistem Informasi Himpunan Mahasiswa

![Status](https://img.shields.io/badge/Status-Development-yellow)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![Database](https://img.shields.io/badge/Database-MySQL-orange)

Selamat datang di repository **WebPBL**. Aplikasi ini adalah Sistem Informasi manajemen untuk Himpunan Mahasiswa yang dirancang untuk memudahkan administrasi anggota, absensi, dan kegiatan himpunan.

---

## ✨ Fitur Utama

Berikut adalah modul dan fitur yang tersedia dalam aplikasi:

*   **🔐 Autentikasi**: Sistem login aman untuk admin dan pengurus.
*   **👥 Manajemen Anggota**: Pengelolaan data anggota himpunan (CRUD).
*   **📅 Presensi/Kehadiran**: Sistem pencatatan kehadiran untuk rapat atau kegiatan.
*   **📊 Dashboard**: Ringkasan data dan statistik himpunan.
*   **📂 Dokumentasi**: Galeri atau penyimpanan dokumen kegiatan.

## 🛠️ Teknologi yang Digunakan

*   **Backend**: PHP Native
*   **Frontend**: HTML5, CSS3, (Framework CSS jika ada, misal Bootstrap/Tailwind)
*   **Database**: MySQL / MariaDB
*   **Web Server**: Apache

## 📂 Struktur Direktori

Penjelasan singkat mengenai struktur folder dalam proyek ini:

```
webpbl/
├── .gitignore              # Daftar file yang diabaikan oleh Git
├── README.md               # Dokumentasi proyek ini
├── index.php               # Entry point aplikasi
│
├── config/                 # Konfigurasi aplikasi
│   ├── db_config.php       # Konfigurasi koneksi database (Jangan di-commit!)
│   └── ...
│
├── layout/                 # Komponen tampilan yang digunakan ulang
│   ├── header.php          # Bagian atas halaman (Navigasi)
│   ├── footer.php          # Bagian bawah halaman
│   └── ...
│
├── pages/                  # Halaman-halaman utama aplikasi
│   ├── dashboard.php       # Halaman dashboard user
│   ├── kehadiran.php       # Halaman presensi
│   ├── anggota/            # Modul manajemen anggota
│   └── dokumentasi/        # Modul dokumentasi
│
└── assets/                 # File statis (Gambar, CSS, JS)
    ├── css/
    ├── js/
    └── img/
```

## 🚀 Panduan Instalasi & Penggunaan

### 1. Persiapan Lingkungan
Pastikan komputer Anda telah terinstall:
- [XAMPP](https://www.apachefriends.org/) (atau WAMP/Laragon) untuk Windows.
- Web Browser modern (Chrome, Firefox, Edge).

### 2. Clone atau Unduh
Buka terminal atau Git Bash, lalu jalankan:
```bash
git clone https://github.com/username-anda/webpbl.git
```
Atau unduh sebagai ZIP dan ekstrak di folder `htdocs` (misal: `C:\xampp\htdocs\webpbl`).

### 3. Konfigurasi Database
1. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
2. Buat database baru dengan nama `hima`.
3. Import file database yang disediakan (misal `hima.sql` jika ada) ke database tersebut.
4. **Penting**: Duplikasi file konfigurasi untuk pengaturan lokal.
   ```bash
   cp config/db_config.php.example config/db_config.php
   ```
5. Buka `config/db_config.php` dan sesuaikan username/password database Anda (default XAMPP user: `root`, pass: kosong).

### 4. Menjalankan Aplikasi
Buka browser dan akses alamat berikut:
```
http://localhost/webpbl
```

## 🤝 Berkontribusi
1. Fork repository ini.
2. Buat branch fitur baru (`git checkout -b fitur-keren`).
3. Commit perubahan Anda (`git commit -m 'Menambahkan fitur keren'`).
4. Push ke branch (`git push origin fitur-keren`).
5. Buat Pull Request.

---
*Dibuat untuk memenuhi tugas Project Based Learning (PBL).*
