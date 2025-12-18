<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_config.php';

if (isset($conn)) {
    echo "<p style='color:green;'>✅ Koneksi database berhasil!</p>";
    $result = $conn->query("SHOW TABLES LIKE 'anggota'");
    
    if ($result && $result->num_rows > 0) {
        echo "<p style='color:green;'>✅ Tabel 'anggota' ditemukan!</p>";
        
        echo "<h3>3. Struktur tabel 'anggota':</h3>";
        $columns = $conn->query("DESCRIBE anggota");
        if ($columns) {
            echo "<table border='1' cellpadding='5'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
            while ($col = $columns->fetch_assoc()) {
                echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
            }
            echo "</table>";
        }
        
        echo "<h3>4. Mencoba SELECT dari tabel anggota:</h3>";
        $data = $conn->query("SELECT id, nim, nama, jurusan, angkatan FROM anggota LIMIT 5");
            if ($data) {
                echo "<p style='color:green;'>✅ Query berhasil! Jumlah baris: " . $data->num_rows . "</p>";
                if ($data->num_rows > 0) {
                    echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th></tr>";
                    while ($row = $data->fetch_assoc()) {
                        echo "<tr><td>{$row['id']}</td><td>{$row['nim']}</td><td>{$row['nama']}</td><td>{$row['jurusan']}</td><td>{$row['angkatan']}</td></tr>";
                    }
                    echo "</table>";
                }
            } else {
                echo "<p style='color:red;'>❌ Query gagal: " . $conn->error . "</p>";
            }
            
        } else {
            echo "<p style='color:red;'>❌ Tabel 'anggota' TIDAK ditemukan!</p>";
            echo "<p>Silahkan buat tabel dengan SQL berikut:</p>";
            echo "<pre>
                CREATE TABLE anggota (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nim VARCHAR(50) NOT NULL,
                    nama VARCHAR(100) NOT NULL,
                    jurusan VARCHAR(100) NOT NULL,
                    angkatan VARCHAR(10) NOT NULL );
                </pre>";
        }  
    } else {
    echo "<p style='color:red;'>❌ Koneksi gagal!</p>";
}
?>
