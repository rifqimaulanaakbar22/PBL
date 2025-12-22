<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup Database - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-6">
    <div class="bg-gray-800 border border-gray-700 p-8 rounded-3xl shadow-2xl max-w-2xl w-full">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-orange-500 mb-2">Setup Database</h1>
            <p class="text-gray-400">Inisialisasi database untuk Sistem Informasi HMJ-Tekinfo</p>
        </div>

        <?php
        include 'config/db_config.php';
        
        // Read SQL file
        $sql_file = file_get_contents('database_schema.sql');
        
        // Split queries by semicolon
        $queries = array_filter(array_map('trim', explode(';', $sql_file)));
        
        $success_count = 0;
        $error_count = 0;
        $errors = [];
        
        echo '<div class="space-y-3 mb-6">';
        
        foreach ($queries as $query) {
            if (empty($query) || strpos($query, '--') === 0) continue;
            
            if ($conn->query($query) === TRUE) {
                $success_count++;
                // Extract table name from query
                if (preg_match('/CREATE TABLE.*?`(\w+)`/i', $query, $matches)) {
                    echo '<div class="flex items-center gap-3 text-green-400 text-sm">';
                    echo '  <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                    echo '  <span>Tabel <strong>' . $matches[1] . '</strong> berhasil dibuat</span>';
                    echo '</div>';
                }
            } else {
                $error_count++;
                $errors[] = $conn->error;
            }
        }
        
        echo '</div>';
        
        if ($error_count === 0) {
            echo '<div class="bg-green-500/10 border border-green-500/30 rounded-xl p-6 mb-6">';
            echo '  <div class="flex items-center gap-3 mb-2">';
            echo '    <svg class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            echo '    <h2 class="text-xl font-bold text-green-400">Setup Berhasil!</h2>';
            echo '  </div>';
            echo '  <p class="text-gray-300">Semua tabel database telah berhasil dibuat (' . $success_count . ' query dijalankan)</p>';
            echo '</div>';
            
            echo '<div class="bg-gray-900/50 rounded-xl p-4 mb-6">';
            echo '  <h3 class="font-bold text-orange-500 mb-3">Tabel yang dibuat:</h3>';
            echo '  <ul class="grid grid-cols-2 gap-2 text-sm text-gray-400">';
            echo '    <li>✓ anggota</li>';
            echo '    <li>✓ dokumentasi</li>';
            echo '    <li>✓ kehadiran</li>';
            echo '    <li>✓ users</li>';
            echo '  </ul>';
            echo '</div>';
            
            echo '<div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-4 mb-6">';
            echo '  <h3 class="font-bold text-blue-400 mb-2">Default Login:</h3>';
            echo '  <p class="text-gray-300 text-sm">Username: <code class="bg-gray-900 px-2 py-1 rounded">admin</code></p>';
            echo '  <p class="text-gray-300 text-sm">Password: <code class="bg-gray-900 px-2 py-1 rounded">admin123</code></p>';
            echo '</div>';
        } else {
            echo '<div class="bg-red-500/10 border border-red-500/30 rounded-xl p-6 mb-6">';
            echo '  <h2 class="text-xl font-bold text-red-400 mb-2">Terjadi Error</h2>';
            echo '  <p class="text-gray-300 mb-3">' . $error_count . ' query gagal dijalankan</p>';
            echo '  <div class="bg-gray-900 rounded p-3 text-xs text-red-300 overflow-auto max-h-40">';
            foreach ($errors as $error) {
                echo htmlspecialchars($error) . '<br>';
            }
            echo '  </div>';
            echo '</div>';
        }
        ?>

        <div class="flex gap-4">
            <a href="index.php" class="flex-1 text-center bg-orange-600 hover:bg-orange-500 text-white font-bold py-3 px-6 rounded-xl transition-all">
                Kembali ke Dashboard
            </a>
            <a href="pages/dokumentasi/dokumentasiKegiatan.php" class="flex-1 text-center bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl transition-all">
                Lihat Dokumentasi
            </a>
        </div>
    </div>
</body>
</html>
