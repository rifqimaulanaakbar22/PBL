<?php
require_once __DIR__ . '/../../core/validation.php';
require_once __DIR__ . '/anggota_helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $data = [
        'nama'     => sanitizeString($_POST['nama'] ?? ''),
        'nim'      => sanitizeString($_POST['nim'] ?? ''),
        'jurusan'  => sanitizeString($_POST['jurusan'] ?? ''),
        'angkatan' => sanitizeString($_POST['angkatan'] ?? ''),
        'telepon'  => sanitizeString($_POST['telepon'] ?? ''),
        'email'    => sanitizeString($_POST['email'] ?? '')
    ];

    if (insertAnggota($data)) {
        header('Location: anggota.php');
        exit;
    } else {
        $error = 'Gagal menyimpan data. Pastikan semua field wajib terisi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700 shadow-2xl rounded-3xl w-full max-w-lg p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-orange-500 tracking-tight">Tambah Anggota Baru</h1>
            <p class="text-gray-400 mt-2">Lengkapi formulir di bawah untuk mendaftarkan anggota</p>
        </div>
        <?php if (isset($error)): ?>
            <div class="mb-4 bg-red-500/10 border border-red-500 text-red-500 rounded-xl p-3">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-400 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap..."
                       class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-400 mb-2">NIM (Nomor Induk Mahasiswa)</label>
                <input type="text" name="nim" required placeholder="Contoh: 21XXXXXX"
                       class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white font-mono placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2">Jurusan</label>
                    <input type="text" name="jurusan" required placeholder="Teknik Informatika"
                           class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2">Angkatan</label>
                    <input type="text" name="angkatan" required placeholder="2024"
                           class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2">Telepon (Opsional)</label>
                    <input type="tel" name="telepon" placeholder="08XXXXXXXXXX"
                           class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="email@example.com"
                           class="w-full bg-gray-900/50 border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>
            </div>
            <div class="flex items-center gap-4 pt-4">
                <a href="anggota.php" class="flex-1 text-center px-6 py-3 rounded-xl border border-gray-700 text-gray-400 font-bold hover:bg-gray-700 hover:text-white transition-all">Batal</a>
                <button type="submit" class="flex-[2] bg-orange-600 text-white font-bold py-3 rounded-xl hover:bg-orange-500 transition-all shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5">Simpan Anggota</button>
            </div>
        </form>
    </div>
</body>
</html>
