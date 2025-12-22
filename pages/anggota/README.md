# CRUD Data Anggota - Dokumentasi

## 📋 Overview
Sistem CRUD (Create, Read, Update, Delete) lengkap untuk manajemen data anggota organisasi HMJ-Tekinfo dengan UI premium dark mode yang selaras dengan tema aplikasi.

## 🎨 Fitur UI/UX

### Tema & Desain
- **Dark Mode Premium**: Background gradient hitam-abu dengan efek glassmorphism
- **Warna Aksen**: Orange (#f97316) sebagai warna utama, konsisten dengan tema aplikasi
- **Animasi Halus**: Hover effects, transitions, dan transform animations
- **Responsive Design**: Optimal di desktop, tablet, dan mobile
- **Icons**: Heroicons SVG untuk visual yang konsisten

### Komponen Visual
1. **Backdrop Blur**: Efek blur pada card untuk tampilan modern
2. **Shadow Effects**: Shadow dengan warna aksen untuk depth
3. **Rounded Corners**: Border radius 3xl untuk tampilan soft
4. **Gradient Buttons**: Tombol dengan gradient dan hover effects
5. **Badge & Tags**: Untuk menampilkan angkatan dan status

## 📁 File Structure

```
pages/anggota/
├── anggota.php              # Halaman utama - List semua anggota
├── anggota_tambah.php       # Form tambah anggota baru
├── anggota_edit.php         # Form edit data anggota
├── anggota_detail.php       # Halaman detail anggota
└── anggota_hapus.php        # Handler untuk hapus anggota
```

## 🔧 Fitur CRUD

### 1. **Create (Tambah Anggota)**
**File**: `anggota_tambah.php`

**Field yang tersedia**:
- Nama Lengkap (Required)
- NIM (Required, Unique)
- Jurusan (Required)
- Angkatan (Required)
- Telepon (Optional)
- Email (Optional)

**Fitur**:
- Form validation
- Prepared statements untuk keamanan
- Auto-redirect setelah sukses
- UI centered dengan glassmorphism effect

### 2. **Read (Lihat Data)**

#### a. List View - `anggota.php`
**Fitur**:
- Tabel responsif dengan 7 kolom
- Kolom: No, NIM, Nama, Jurusan, Angkatan, Kontak, Aksi
- Sorting by nama (ASC)
- Hover effects pada rows
- Icons untuk telepon dan email
- Empty state dengan ilustrasi
- 3 tombol aksi: Lihat Detail, Edit, Hapus

**Kolom Kontak**:
- Menampilkan telepon dengan icon phone
- Menampilkan email dengan icon mail
- Truncate email jika terlalu panjang
- Menampilkan "Tidak ada" jika kosong

#### b. Detail View - `anggota_detail.php`
**Fitur**:
- Layout 2 kolom (Profile Card + Details Card)
- Avatar dengan initial nama
- Badge angkatan
- Informasi lengkap dengan icons
- Metadata (created_at, updated_at)
- Quick actions: Edit & Delete
- Back button ke list
- Clickable contact info (tel: dan mailto:)

### 3. **Update (Edit Anggota)**
**File**: `anggota_edit.php`

**Fitur**:
- Pre-filled form dengan data existing
- Semua field dapat diedit
- Menampilkan metadata (created_at, updated_at)
- Prepared statements untuk keamanan
- Validation untuk NIM unique
- Auto-redirect setelah sukses

### 4. **Delete (Hapus Anggota)**
**File**: `anggota_hapus.php`

**Fitur**:
- Confirmation dialog sebelum hapus
- Validasi ID sebelum delete
- Prepared statements untuk keamanan
- Auto-redirect ke list setelah hapus
- Cascade delete untuk relasi (via foreign key)

## 🗄️ Database Schema

```sql
CREATE TABLE IF NOT EXISTS `anggota` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nim` VARCHAR(50) NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `jurusan` VARCHAR(100) NOT NULL,
  `angkatan` VARCHAR(10) NOT NULL,
  `telepon` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 🎯 Navigasi & Interaksi

### Dari List View (anggota.php):
1. **Klik Nama** → Detail View
2. **Tombol Hijau (Eye)** → Detail View
3. **Tombol Biru (Pencil)** → Edit Form
4. **Tombol Merah (Trash)** → Hapus (dengan konfirmasi)
5. **Tombol "Tambah Anggota"** → Form Tambah

### Dari Detail View (anggota_detail.php):
1. **Tombol "Edit Data"** → Edit Form
2. **Tombol "Hapus"** → Hapus (dengan konfirmasi)
3. **Link "Kembali"** → List View
4. **Klik Telepon** → Buka dialer
5. **Klik Email** → Buka email client

### Dari Form (Tambah/Edit):
1. **Tombol "Batal"** → Kembali ke List
2. **Tombol "Simpan"** → Submit & redirect ke List

## 🔒 Keamanan

1. **Prepared Statements**: Semua query menggunakan prepared statements
2. **Input Sanitization**: `htmlspecialchars()` untuk output
3. **Type Casting**: ID di-cast ke integer
4. **Confirmation Dialog**: Untuk aksi delete
5. **Validation**: Required fields dan unique constraints

## 🎨 Konsistensi Tema

### Warna:
- **Background**: `bg-gray-900`, `bg-gray-800/50`
- **Border**: `border-gray-700`
- **Text Primary**: `text-white`
- **Text Secondary**: `text-gray-400`
- **Accent**: `text-orange-500`, `bg-orange-600`
- **Success**: `text-green-400`, `bg-green-500/10`
- **Info**: `text-blue-400`, `bg-blue-500/10`
- **Danger**: `text-red-400`, `bg-red-500/10`

### Typography:
- **Heading**: `font-extrabold`, `tracking-tight`
- **Label**: `font-bold`, `uppercase`, `tracking-wider`, `text-xs`
- **Body**: `font-medium`, `font-semibold`
- **Mono**: `font-mono` untuk NIM

### Spacing:
- **Container**: `px-4 py-8`
- **Card Padding**: `p-8`
- **Gap**: `gap-3`, `gap-4`, `gap-6`
- **Rounded**: `rounded-xl`, `rounded-3xl`

## 📱 Responsive Breakpoints

- **Mobile**: Default (< 768px)
- **Tablet**: `md:` (≥ 768px)
- **Desktop**: `lg:` (≥ 1024px)

### Adaptasi:
- Grid layout berubah dari 1 kolom ke 2 kolom
- Button stack vertical di mobile, horizontal di desktop
- Table scroll horizontal di mobile
- Font size adjustment

## ✨ Micro-interactions

1. **Hover Effects**:
   - Button: `hover:bg-orange-500`, `hover:-translate-y-1`
   - Row: `hover:bg-gray-700/30`
   - Link: `hover:text-orange-500`

2. **Transitions**:
   - `transition-all duration-300`
   - `transition-colors duration-200`

3. **Shadows**:
   - Default: `shadow-2xl`
   - Hover: `hover:shadow-orange-500/20`

## 🚀 Cara Penggunaan

### Menambah Anggota Baru:
1. Klik tombol "Tambah Anggota" (orange, dengan icon +)
2. Isi form (minimal: Nama, NIM, Jurusan, Angkatan)
3. Klik "Simpan Anggota"

### Melihat Detail:
1. Dari list, klik nama anggota ATAU tombol hijau (eye icon)
2. Lihat informasi lengkap
3. Gunakan quick actions jika perlu edit/hapus

### Mengedit Data:
1. Dari list, klik tombol biru (pencil icon) ATAU
2. Dari detail, klik tombol "Edit Data"
3. Ubah data yang diperlukan
4. Klik "Simpan Perubahan"

### Menghapus Anggota:
1. Dari list, klik tombol merah (trash icon) ATAU
2. Dari detail, klik tombol "Hapus"
3. Konfirmasi penghapusan
4. Data akan terhapus dan redirect ke list

## 📊 Fitur Tambahan

### Empty State:
- Icon ilustrasi (users group)
- Pesan informatif
- Call-to-action untuk tambah data

### Contact Display:
- Icon phone & email
- Clickable links (tel: & mailto:)
- Truncate untuk email panjang
- Fallback "Tidak ada" jika kosong

### Metadata Display:
- Created timestamp
- Updated timestamp
- Format: "dd Month YYYY, HH:mm WIB"

## 🔄 Integrasi dengan Sistem

File ini terintegrasi dengan:
- `config/db_config.php` - Database connection
- `layout/header.php` - Header & navigation
- `layout/footer.php` - Footer
- `database_schema.sql` - Database schema

## 🎓 Best Practices yang Diterapkan

1. ✅ Separation of Concerns
2. ✅ DRY (Don't Repeat Yourself)
3. ✅ Consistent Naming Convention
4. ✅ Security First (Prepared Statements)
5. ✅ User Experience Focus
6. ✅ Responsive Design
7. ✅ Accessibility (title attributes, semantic HTML)
8. ✅ Error Handling
9. ✅ Code Comments
10. ✅ Consistent Styling

## 🐛 Error Handling

- Database connection check
- Query error handling
- Invalid ID handling
- Empty result handling
- Redirect on error

## 📝 Notes

- Semua file menggunakan TailwindCSS via CDN
- Icons menggunakan Heroicons (SVG inline)
- Database charset: utf8mb4
- Timezone: WIB (untuk display)
- Auto-timestamps: created_at & updated_at

---

**Created**: 2025-12-22  
**Version**: 1.0  
**Author**: Antigravity AI  
**Theme**: Premium Dark Mode with Orange Accent
