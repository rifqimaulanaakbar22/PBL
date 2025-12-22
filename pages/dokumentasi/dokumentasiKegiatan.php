<?php
if (!isset($conn)) {
    include '../../config/db_config.php';
}

// Fetch all documentation records
$result = false;
try {
    $result = $conn->query('SELECT id, judul, deskripsi, tanggal, foto FROM dokumentasi ORDER BY tanggal DESC');
} catch (Exception $e) {
    // Table doesn't exist
}

// Get success/error messages from URL
$successMsg = '';
$errorMsg = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'tambah':
            $successMsg = 'Dokumentasi berhasil ditambahkan!';
            break;
        case 'edit':
            $successMsg = 'Dokumentasi berhasil diperbarui!';
            break;
        case 'hapus':
            $successMsg = 'Dokumentasi berhasil dihapus!';
            break;
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'notfound':
            $errorMsg = 'Data dokumentasi tidak ditemukan!';
            break;
        case 'invalid_id':
            $errorMsg = 'ID tidak valid!';
            break;
        case 'delete_failed':
            $errorMsg = 'Gagal menghapus dokumentasi!';
            break;
    }
}
?>
<?php include '../../layout/header.php'; ?>
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-orange-500 tracking-tight">Kelola Dokumentasi</h2>
            <p class="text-gray-400 mt-2 text-lg">Manajemen arsip kegiatan dan dokumentasi organisasi</p>
        </div>
        <a href="dokumentasiKegiatan_tambah.php" class="mt-4 md:mt-0 flex items-center gap-2 px-6 py-3 bg-orange-600 text-white font-semibold rounded-xl hover:bg-orange-500 transition-all duration-300 shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Dokumentasi
        </a>
    </div>

    <!-- Success Message -->
    <?php if ($successMsg): ?>
        <div class="mb-6 bg-green-500/10 border border-green-500 rounded-xl p-4 animate-fade-in">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-green-500 font-medium"><?= htmlspecialchars($successMsg) ?></p>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Error Message -->
    <?php if ($errorMsg): ?>
        <div class="mb-6 bg-red-500/10 border border-red-500 rounded-xl p-4 animate-fade-in">
            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-red-500 font-medium"><?= htmlspecialchars($errorMsg) ?></p>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="bg-gray-800/50 backdrop-blur-md border border-gray-700 rounded-3xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-orange-500 uppercase text-sm font-bold tracking-wider">
                        <th class="px-6 py-4 border-b border-gray-700">No</th>
                        <th class="px-6 py-4 border-b border-gray-700">Foto</th>
                        <th class="px-6 py-4 border-b border-gray-700">Kegiatan</th>
                        <th class="px-6 py-4 border-b border-gray-700">Deskripsi</th>
                        <th class="px-6 py-4 border-b border-gray-700">Tanggal</th>
                        <th class="px-6 py-4 border-b border-gray-700 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php
                    if ($result && $result->num_rows > 0) {
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            $foto_path = !empty($row['foto']) ? "../../assets/uploads/dokumentasi/" . $row['foto'] : null;
                    ?>
                        <tr class="hover:bg-gray-700/30 transition-colors duration-200">
                            <td class="px-6 py-4 text-gray-400 font-medium text-sm"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <?php if ($foto_path && file_exists($foto_path)): ?>
                                    <img src="<?= $foto_path ?>" alt="Foto" class="w-36 h-18 object-cover rounded-xl border-2 border-gray-700 shadow-lg hover:scale-105 hover:shadow-orange-500/20 transition-all cursor-pointer" onclick="showImageModal('<?= $foto_path ?>')">
                                <?php else: ?>
                                    <div class="w-36 h-18 bg-gray-900/50 rounded-xl border-2 border-gray-700 border-dashed flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-white font-semibold"><?= htmlspecialchars($row['judul']) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-400 line-clamp-2 max-w-xs"><?= htmlspecialchars($row['deskripsi']) ?></p>
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">
                                    <a href="dokumentasiKegiatan_edit.php?id=<?= $row['id'] ?>" class="p-2 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500 hover:text-white transition-all duration-300" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button onclick="confirmDelete(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['judul'])) ?>')" class="p-2 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500 hover:text-white transition-all duration-300" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="6" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <h3 class="text-xl font-bold text-gray-400">Belum ada data dokumentasi</h3>
                                    <?php if (!$result): ?>
                                        <p class="text-red-400 mt-2">Error: Tabel database 'dokumentasi' belum dibuat.</p>
                                        <a href="../../create_dokumentasi_table.php" class="mt-4 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-500 transition-colors">Buat Tabel Otomatis</a>
                                    <?php else: ?>
                                        <p class="text-gray-500 mt-2">Klik tombol "Tambah Dokumentasi" untuk mulai mengarsipkan.</p>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeImageModal()">
    <div class="relative max-w-4xl max-h-[90vh]">
        <button onclick="closeImageModal()" class="absolute -top-10 right-0 text-white hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl">
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script>
    function confirmDelete(id, judul) {
        if (confirm(`Yakin ingin menghapus dokumentasi "${judul}"?\n\nData yang dihapus tidak dapat dikembalikan!`)) {
            window.location.href = `dokumentasiKegiatan_hapus.php?id=${id}`;
        }
    }

    function showImageModal(imageSrc) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = imageSrc;
        modal.classList.remove('hidden');
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
    }

    // Auto-hide success/error messages after 5 seconds
    setTimeout(() => {
        const messages = document.querySelectorAll('.animate-fade-in');
        messages.forEach(msg => {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        });
    }, 5000);
</script>

<?php include '../../layout/footer.php'; ?>
