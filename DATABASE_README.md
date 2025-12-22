# Database Schema - Sistem Informasi HMJ-Tekinfo

## Cara Setup Database

### Metode 1: Menggunakan Setup Otomatis (Recommended)
1. Buka browser dan akses: `http://localhost/webpbl/setup_database.php`
2. Script akan otomatis membuat semua tabel yang diperlukan
3. Selesai! Database siap digunakan

### Metode 2: Import Manual via phpMyAdmin
1. Buka phpMyAdmin di browser (`http://localhost/phpmyadmin`)
2. Buat database baru dengan nama yang sesuai (misal: `hmj_tekinfo`)
3. Pilih database tersebut
4. Klik tab "Import"
5. Pilih file `database_schema.sql`
6. Klik "Go" untuk mengeksekusi

### Metode 3: Via Command Line
```bash
mysql -u root -p nama_database < database_schema.sql
```

## Struktur Database

### 1. Tabel `anggota`
Menyimpan data seluruh anggota organisasi.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| nim | VARCHAR(50) | NIM mahasiswa (unique) |
| nama | VARCHAR(100) | Nama lengkap |
| jurusan | VARCHAR(100) | Jurusan/program studi |
| angkatan | VARCHAR(10) | Tahun angkatan |
| telepon | VARCHAR(20) | Nomor telepon (optional) |
| email | VARCHAR(100) | Email (optional) |
| created_at | TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | Waktu update terakhir |

### 2. Tabel `dokumentasi`
Menyimpan dokumentasi kegiatan organisasi.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| judul | VARCHAR(255) | Judul kegiatan |
| deskripsi | TEXT | Deskripsi lengkap kegiatan |
| tanggal | DATE | Tanggal pelaksanaan |
| foto | VARCHAR(255) | Nama file foto (optional) |
| created_at | TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | Waktu update terakhir |

### 3. Tabel `kehadiran`
Menyimpan data presensi/kehadiran anggota.

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| anggota_id | INT | Foreign key ke tabel anggota |
| tanggal | DATE | Tanggal presensi |
| status | ENUM | hadir/tidak_hadir/izin/sakit |
| keterangan | TEXT | Keterangan tambahan (optional) |
| created_at | TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | Waktu update terakhir |

**Constraint:**
- Foreign key: `anggota_id` → `anggota(id)` dengan ON DELETE CASCADE
- Unique key: Kombinasi `anggota_id` + `tanggal` (satu anggota hanya bisa presensi sekali per hari)

### 4. Tabel `users`
Menyimpan data pengguna sistem (untuk login).

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary key, auto increment |
| username | VARCHAR(50) | Username login (unique) |
| password | VARCHAR(255) | Password (hashed) |
| nama_lengkap | VARCHAR(100) | Nama lengkap user |
| role | ENUM | admin/member/komdis |
| anggota_id | INT | Foreign key ke tabel anggota (optional) |
| created_at | TIMESTAMP | Waktu pembuatan record |
| updated_at | TIMESTAMP | Waktu update terakhir |

**Default User:**
- Username: `admin`
- Password: `admin123`
- Role: `admin`

## Sample Data

File SQL sudah menyertakan 5 data anggota contoh untuk testing:
- Ahmad Fauzi (2101010001) - Angkatan 2021
- Siti Nurhaliza (2101010002) - Angkatan 2021
- Budi Santoso (2201010003) - Angkatan 2022
- Dewi Lestari (2201010004) - Angkatan 2022
- Eko Prasetyo (2301010005) - Angkatan 2023

## Catatan Penting

1. **Backup Database**: Selalu backup database sebelum menjalankan script setup jika database sudah berisi data
2. **Keamanan Password**: Ubah password default admin setelah setup pertama kali
3. **Folder Upload**: Pastikan folder `assets/uploads/dokumentasi/` memiliki permission write (777 atau 755)
4. **Database Config**: Update file `config/db_config.php` dengan kredensial database yang benar

## Troubleshooting

**Error: Table already exists**
- Ini normal jika tabel sudah ada sebelumnya. Script menggunakan `CREATE TABLE IF NOT EXISTS` sehingga aman dijalankan berulang kali.

**Error: Access denied**
- Periksa kredensial database di `config/db_config.php`
- Pastikan user MySQL memiliki privilege CREATE TABLE

**Error: Foreign key constraint fails**
- Pastikan tabel parent (anggota) dibuat terlebih dahulu sebelum tabel child (kehadiran, users)
