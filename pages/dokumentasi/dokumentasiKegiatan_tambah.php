<?php
// Include database connection
if (!isset($conn)) {
    include '../../config/db_config.php';
}

// Include helper functions
require_once 'dokumentasi_helpers.php';

// Initialize variables
$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'judul' => trim($_POST['judul'] ?? ''),
        'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        'tanggal' => $_POST['tanggal'] ?? ''
    ];
    
    // Validate data
    $validation = validateDokumentasiData($formData);
    
    if ($validation['valid']) {
        $fotoFilename = null;
        
        // Handle file upload if provided
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadFotoDokumentasi($_FILES['foto']);
            
            if ($uploadResult['success']) {
                $fotoFilename = $uploadResult['filename'];
            } else {
                $errors['foto'] = $uploadResult['error'];
            }
        }
        
        // Insert to database if no upload errors
        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO dokumentasi (judul, deskripsi, tanggal, foto) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $formData['judul'], $formData['deskripsi'], $formData['tanggal'], $fotoFilename);
            
            if ($stmt->execute()) {
                $stmt->close();
                // Redirect to list page
                header('Location: dokumentasiKegiatan.php?success=tambah');
                exit;
            } else {
                $errors['database'] = 'Gagal menyimpan data: ' . $conn->error;
                $stmt->close();
            }
        }
    } else {
        $errors = array_merge($errors, $validation['errors']);
    }
}
?>
<?php include '../../layout/header.php'; ?>
<script src="https://cdn.tailwindcss.com"></script>

<div class="container mx-auto px-4 py-8">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="dokumentasiKegiatan.php" class="inline-flex items-center gap-2 text-gray-400 hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali ke Daftar Dokumentasi</span>
        </a>
    </div>

    <div class="max-w-3xl mx-auto">
        <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700 shadow-2xl rounded-3xl p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-orange-500 tracking-tight">Tambah Dokumentasi</h1>
                <p class="text-gray-400 mt-2">Arsip baru untuk kegiatan organisasi</p>
            </div>

            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="mb-6 bg-red-500/10 border border-red-500 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-red-500 font-bold mb-2">Terjadi Kesalahan:</h3>
                            <ul class="text-red-400 text-sm space-y-1">
                                <?php foreach ($errors as $error): ?>
                                    <li>• <?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <!-- Judul -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">
                        Judul Kegiatan <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="judul" 
                        value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>"
                        required 
                        placeholder="Contoh: Rapat Kerja 2024..."
                        class="w-full bg-gray-900/50 border <?= isset($errors['judul']) ? 'border-red-500' : 'border-gray-700' ?> rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">
                        Deskripsi Kegiatan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        name="deskripsi" 
                        required 
                        rows="5" 
                        placeholder="Jelaskan detail kegiatan di sini..."
                        class="w-full bg-gray-900/50 border <?= isset($errors['deskripsi']) ? 'border-red-500' : 'border-gray-700' ?> rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all resize-none"><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">
                            Tanggal Kegiatan <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date" 
                            name="tanggal" 
                            value="<?= htmlspecialchars($_POST['tanggal'] ?? '') ?>"
                            required
                            max="<?= date('Y-m-d') ?>"
                            class="w-full bg-gray-900/50 border <?= isset($errors['tanggal']) ? 'border-red-500' : 'border-gray-700' ?> rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:border-orange-500 transition-all">
                    </div>

                    <!-- Foto -->
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 ml-1 uppercase tracking-wider text-xs">
                            Foto Kegiatan (Opsional)
                        </label>
                        <div class="relative">
                            <input type="file" name="foto" id="foto" accept="image/*" class="hidden">
                            <label for="foto" class="flex items-center justify-center w-full bg-gray-900/50 border <?= isset($errors['foto']) ? 'border-red-500' : 'border-gray-700' ?> border-dashed rounded-xl px-4 py-3 text-gray-400 cursor-pointer hover:border-orange-500 hover:text-orange-500 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span id="file-label">Pilih Foto</span>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF, WEBP. Maksimal 5MB</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-4 pt-4 border-t border-gray-700">
                    <a href="dokumentasiKegiatan.php"
                       class="flex-1 text-center px-6 py-3 rounded-xl border border-gray-700 text-gray-400 font-bold hover:bg-gray-700 hover:text-white transition-all">
                        Batal
                    </a>

                    <button type="submit"
                            class="flex-[2] bg-orange-600 text-white font-bold py-3 rounded-xl hover:bg-orange-500 transition-all shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-0.5">
                        <span class="flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Dokumentasi
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // File input preview
    document.getElementById('foto').addEventListener('change', function(e) {
        const fileLabel = document.getElementById('file-label');
        const label = this.nextElementSibling;
        
        if (e.target.files[0]) {
            const fileName = e.target.files[0].name;
            const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2); // MB
            
            fileLabel.innerHTML = `${fileName.substring(0, 20)}${fileName.length > 20 ? '...' : ''} (${fileSize}MB)`;
            label.classList.add('text-orange-500', 'border-orange-500');
            label.classList.remove('border-gray-700', 'text-gray-400');
        } else {
            fileLabel.textContent = 'Pilih Foto';
            label.classList.remove('text-orange-500', 'border-orange-500');
            label.classList.add('border-gray-700', 'text-gray-400');
        }
    });
</script>

<?php include '../../layout/footer.php'; ?>
