<?php
if (!isset($conn)) {
    include '../../config/db_config.php';
}

// Get anggota ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch anggota data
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
?>
<?php include '../../layout/header.php'; ?>
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto px-4 py-8">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="anggota.php" class="inline-flex items-center gap-2 text-gray-400 hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Daftar Anggota</span>
        </a>
    </div>

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-orange-500 tracking-tight">Detail Anggota</h2>
            <p class="text-gray-400 mt-2 text-lg">Informasi lengkap anggota organisasi</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <a href="anggota_edit.php?id=<?= $anggota['id'] ?>" class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-500 transition-all duration-300 shadow-lg hover:shadow-blue-500/20 transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Data
            </a>
            <a href="anggota_hapus.php?id=<?= $anggota['id'] ?>" onclick="return confirm('Yakin hapus anggota ini?')" class="flex items-center gap-2 px-6 py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-500 transition-all duration-300 shadow-lg hover:shadow-red-500/20 transform hover:-translate-y-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-gray-800/50 backdrop-blur-md border border-gray-700 rounded-3xl overflow-hidden shadow-2xl p-8">
                <div class="text-center">
                    <!-- Avatar -->
                    <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center shadow-lg shadow-orange-500/30">
                        <span class="text-5xl font-bold text-white"><?= strtoupper(substr($anggota['nama'], 0, 1)) ?></span>
                    </div>
                    
                    <!-- Name -->
                    <h3 class="text-2xl font-bold text-white mb-2"><?= htmlspecialchars($anggota['nama']) ?></h3>
                    
                    <!-- NIM -->
                    <p class="text-orange-400 font-mono text-lg mb-4"><?= htmlspecialchars($anggota['nim']) ?></p>
                    
                    <!-- Badge -->
                    <div class="inline-block bg-gray-700 px-4 py-2 rounded-full">
                        <span class="text-gray-300 font-bold uppercase text-sm">Angkatan <?= htmlspecialchars($anggota['angkatan']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="lg:col-span-2">
            <div class="bg-gray-800/50 backdrop-blur-md border border-gray-700 rounded-3xl overflow-hidden shadow-2xl p-8">
                <h4 class="text-2xl font-bold text-orange-500 mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Informasi Detail
                </h4>

                <div class="space-y-6">
                    <!-- Jurusan -->
                    <div class="border-b border-gray-700 pb-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Jurusan</label>
                        <p class="text-white text-lg font-medium"><?= htmlspecialchars($anggota['jurusan']) ?></p>
                    </div>

                    <!-- Angkatan -->
                    <div class="border-b border-gray-700 pb-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Angkatan</label>
                        <p class="text-white text-lg font-medium"><?= htmlspecialchars($anggota['angkatan']) ?></p>
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Telepon -->
                        <div class="border-b border-gray-700 pb-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Telepon</label>
                            <?php if (!empty($anggota['telepon'])): ?>
                                <div class="flex items-center gap-2 text-white text-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <a href="tel:<?= htmlspecialchars($anggota['telepon']) ?>" class="hover:text-orange-500 transition-colors"><?= htmlspecialchars($anggota['telepon']) ?></a>
                                </div>
                            <?php else: ?>
                                <p class="text-gray-600 italic">Tidak tersedia</p>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div class="border-b border-gray-700 pb-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                            <?php if (!empty($anggota['email'])): ?>
                                <div class="flex items-center gap-2 text-white text-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <a href="mailto:<?= htmlspecialchars($anggota['email']) ?>" class="hover:text-orange-500 transition-colors truncate"><?= htmlspecialchars($anggota['email']) ?></a>
                                </div>
                            <?php else: ?>
                                <p class="text-gray-600 italic">Tidak tersedia</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="bg-gray-900/30 border border-gray-700/50 rounded-xl p-6 mt-6">
                        <h5 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Metadata</h5>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-600 uppercase tracking-wider mb-1">Dibuat Pada</label>
                                <p class="text-gray-300 font-medium"><?= date('d F Y, H:i', strtotime($anggota['created_at'])) ?> WIB</p>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-600 uppercase tracking-wider mb-1">Terakhir Diubah</label>
                                <p class="text-gray-300 font-medium"><?= date('d F Y, H:i', strtotime($anggota['updated_at'])) ?> WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>
