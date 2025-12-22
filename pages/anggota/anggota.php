<?php
require_once __DIR__ . '/../../config/db_config.php'; // DB connection
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/anggota_helpers.php';

requireAuth(); // Ensure user is logged in
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex flex-col">
<?php include '../../layout/header.php'; ?>
<div class="container mx-auto px-4 py-8 flex-1">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-orange-500 tracking-tight">Data Anggota</h2>
            <p class="text-gray-400 mt-2 text-lg">Manajemen database seluruh anggota organisasi</p>
        </div>
        <a href="anggota_tambah.php" class="mt-4 md:mt-0 flex items-center gap-2 px-6 py-3 bg-orange-600 text-white font-semibold rounded-xl hover:bg-orange-500 transition-all duration-300 shadow-lg hover:shadow-orange-500/20 transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Anggota
        </a>
    </div>
    <div class="bg-gray-800/50 backdrop-blur-md border border-gray-700 rounded-3xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <?php
            $anggotaList = getAllAnggota();
            ?>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-orange-500 uppercase text-sm font-bold tracking-wider">
                        <th class="px-6 py-4 border-b border-gray-700 text-center">No</th>
                        <th class="px-6 py-4 border-b border-gray-700">NIM</th>
                        <th class="px-6 py-4 border-b border-gray-700">Nama Lengkap</th>
                        <th class="px-6 py-4 border-b border-gray-700">Jurusan</th>
                        <th class="px-6 py-4 border-b border-gray-700">Angkatan</th>
                        <th class="px-6 py-4 border-b border-gray-700">Kontak</th>
                        <th class="px-6 py-4 border-b border-gray-700 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-gray-300">
                    <?php if (!empty($anggotaList)): ?>
                        <?php $no = 1; foreach ($anggotaList as $row): ?>
                        <tr class="hover:bg-gray-700/30 transition-colors duration-200">
                            <td class="px-6 py-4 text-center text-gray-500 font-medium"><?= $no++ ?></td>
                            <td class="px-6 py-4 font-mono text-orange-400/80"><?= htmlspecialchars($row['nim']) ?></td>
                            <td class="px-6 py-4"><a href="anggota_detail.php?id=<?= $row['id'] ?>" class="text-white font-semibold hover:text-orange-500 transition-colors"><?= htmlspecialchars($row['nama']) ?></a></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($row['jurusan']) ?></td>
                            <td class="px-6 py-4"><span class="bg-gray-700 px-3 py-1 rounded-full text-xs font-bold text-gray-300 uppercase"><?= htmlspecialchars($row['angkatan']) ?></span></td>
                            <td class="px-6 py-4">
                                <div class="space-y-1 text-sm">
                                    <?php if (!empty($row['telepon'])): ?>
                                        <div class="flex items-center gap-2 text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                            <span><?= htmlspecialchars($row['telepon']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($row['email'])): ?>
                                        <div class="flex items-center gap-2 text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            <span class="truncate max-w-[150px]"><?= htmlspecialchars($row['email']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (empty($row['telepon']) && empty($row['email'])): ?>
                                        <span class="text-gray-600 text-xs italic">Tidak ada</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">
                                    <a href="anggota_detail.php?id=<?= $row['id'] ?>" class="p-2 bg-green-500/10 text-green-400 rounded-lg hover:bg-green-500 hover:text-white transition-all duration-300" title="Lihat Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="anggota_edit.php?id=<?= $row['id'] ?>" class="p-2 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500 hover:text-white transition-all duration-300" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <a href="anggota_hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus anggota ini?')" class="p-2 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500 hover:text-white transition-all duration-300" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <h3 class="text-xl font-bold text-gray-400">Belum ada data anggota</h3>
                                    <p class="text-gray-500 mt-2">Daftarkan anggota baru untuk melihat data di sini.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../layout/footer.php'; ?>
</body>
</html>
