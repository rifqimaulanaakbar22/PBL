<?php
if (!isset($conn)) {
    include '../../config/db_config.php';
}

// Get anggota ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM anggota WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$anggota = $result->fetch_assoc();
$stmt->close();

if (!$anggota) {
    header("Location: anggota.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $telepon = $_POST['telepon'] ?? '';
    $email = $_POST['email'] ?? '';
    
    $stmt = $conn->prepare("UPDATE anggota SET nama = ?, nim = ?, jurusan = ?, angkatan = ?, telepon = ?, email = ? WHERE id = ?");
    $stmt->bind_param('ssssssi', $nama, $nim, $jurusan, $angkatan, $telepon, $email, $id);
    
    if ($stmt->execute()) {
        header("Location: anggota.php");
        exit;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700 shadow-2xl rounded-3xl w-full max-w-2xl p-8 transform transition-all">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-orange-500 tracking-tight">Edit Data Anggota</h1>
            <p class="text-gray-400 mt-2">Perbarui informasi anggota organisasi</p>
        </div>

        <form method="POST" class="space-y-6">
            <!-- Nama -->
            <div>
                <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap..." 
                    value="<?= htmlspecialchars($anggota['nama']) ?>"
                    class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
            </div>

            <!-- NIM -->
            <div>
                <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">NIM (Nomor Induk Mahasiswa)</label>
                <input type="text" name="nim" required placeholder="Contoh: 21XXXXXX"
                    value="<?= htmlspecialchars($anggota['nim']) ?>"
                    class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white font-mono placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Jurusan -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">Jurusan</label>
                    <input type="text" name="jurusan" required placeholder="Teknik Informatika"
                        value="<?= htmlspecialchars($anggota['jurusan']) ?>"
                        class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>

                <!-- Angkatan -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">Angkatan</label>
                    <input type="text" name="angkatan" required placeholder="2024"
                        value="<?= htmlspecialchars($anggota['angkatan']) ?>"
                        class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Telepon -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">Telepon (Opsional)</label>
                    <input type="tel" name="telepon" placeholder="08XXXXXXXXXX"
                        value="<?= htmlspecialchars($anggota['telepon'] ?? '') ?>"
                        class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="email@example.com"
                        value="<?= htmlspecialchars($anggota['email'] ?? '') ?>"
                        class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
            </div>

            <!-- Info Metadata -->
            <div class="bg-gray-900/30 border border-gray-700/50 rounded-xl p-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 uppercase text-xs tracking-wider">Dibuat</span>
                        <p class="text-gray-300 mt-1 font-medium"><?= date('d M Y H:i', strtotime($anggota['created_at'])) ?></p>
                    </div>
                    <div>
                        <span class="text-gray-500 uppercase text-xs tracking-wider">Terakhir Diubah</span>
                        <p class="text-gray-300 mt-1 font-medium"><?= date('d M Y H:i', strtotime($anggota['updated_at'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex items-center gap-4 pt-4">
                <a href="anggota.php"
                   class="flex-1 text-center px-6 py-3 rounded-xl border border-gray-700 text-gray-400 font-bold hover:bg-gray-700 hover:text-white transition-all">
                    Batal
                </a>

                <button type="submit"
                        class="flex-[2] bg-orange-600 text-white font-bold py-3 rounded-xl hover:bg-orange-500 transition-all shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</body>
</html>
