-- ============================================
-- Database Schema untuk Sistem Informasi HMJ-Tekinfo
-- ============================================

-- Tabel Anggota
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

-- Tabel Dokumentasi Kegiatan
CREATE TABLE IF NOT EXISTS `dokumentasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `tanggal` DATE NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Kehadiran
CREATE TABLE IF NOT EXISTS `kehadiran` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `anggota_id` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `status` ENUM('hadir', 'tidak_hadir', 'izin', 'sakit') NOT NULL DEFAULT 'hadir',
  `keterangan` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`anggota_id`) REFERENCES `anggota`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_attendance` (`anggota_id`, `tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Users (untuk sistem login)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'member', 'komdis') NOT NULL DEFAULT 'member',
  `anggota_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`anggota_id`) REFERENCES `anggota`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE username=username;

-- Sample data untuk testing (optional)
INSERT INTO `anggota` (`nim`, `nama`, `jurusan`, `angkatan`) VALUES
('2101010001', 'Ahmad Fauzi', 'Teknik Informatika', '2021'),
('2101010002', 'Siti Nurhaliza', 'Teknik Informatika', '2021'),
('2201010003', 'Budi Santoso', 'Teknik Informatika', '2022'),
('2201010004', 'Dewi Lestari', 'Teknik Informatika', '2022'),
('2301010005', 'Eko Prasetyo', 'Teknik Informatika', '2023')
ON DUPLICATE KEY UPDATE nim=nim;
