<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup Database - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-6 text-center">
    <div class="bg-gray-800 border border-gray-700 p-8 rounded-3xl shadow-2xl max-w-md w-full">
        <?php
        include 'config/db_config.php';
        $sql = "CREATE TABLE IF NOT EXISTS dokumentasi (
            id INT AUTO_INCREMENT PRIMARY KEY,
            judul VARCHAR(255) NOT NULL,
            deskripsi TEXT NOT NULL,
            tanggal DATE NOT NULL,
            foto VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        if ($conn->query($sql) === TRUE) {
            // Also try to add the column if the table already exists but lacks it
            $conn->query("ALTER TABLE dokumentasi ADD COLUMN IF NOT EXISTS foto VARCHAR(255) DEFAULT NULL AFTER tanggal");
            
            echo '<div class="text-orange-500 mb-6">';
            echo '  <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold">';
            echo '    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />';
            echo '  </svg>';
            echo '  <h1 class="text-2xl font-bold">Tabel Berhasil Dibuat!</h1>';
            echo '  <p class="text-gray-400 mt-2">Database siap untuk digunakan.</p>';
            echo '</div>';
            echo '<a href="pages/dokumentasi/dokumentasiKegiatan.php" class="inline-block bg-orange-600 hover:bg-orange-500 text-white font-bold py-3 px-8 rounded-xl transition-all">Kembali ke Dokumentasi</a>';
        } else {
            echo '<div class="text-red-500 mb-6">';
            echo '  <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold">';
            echo '    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />';
            echo '  </svg>';
            echo '  <h1 class="text-2xl font-bold">Gagal Membuat Tabel</h1>';
            echo '  <p class="text-gray-400 mt-2">' . $conn->error . '</p>';
            echo '</div>';
            echo '<a href="pages/dokumentasi/dokumentasiKegiatan.php" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-xl transition-all">Kembali</a>';
        }
        ?>
    </div>
</body>
</html>

