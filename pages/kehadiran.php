<?php
require_once __DIR__ . '/../config/db_config.php'; // DB connection
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/kehadiran/kehadiran_helpers.php';

requireAuth(); // Ensure user is logged in

// Handle attendance actions
if (isset($_GET['action']) && isset($_GET['anggota_id'])) {
    $anggota_id = (int)$_GET['anggota_id'];
    $status = $_GET['action']; // hadir, tidak_hadir, izin, sakit
    $tanggal = date('Y-m-d');

    // Validate status
    $validStatuses = ['hadir', 'tidak_hadir', 'izin', 'sakit'];
    if (in_array($status, $validStatuses)) {
        // Check if record exists for today
        $check = $conn->prepare("SELECT id FROM kehadiran WHERE anggota_id = ? AND tanggal = ?");
        $check->bind_param('is', $anggota_id, $tanggal);
        $check->execute();
        $result_check = $check->get_result();
        if ($result_check->num_rows > 0) {
            // Update existing
            $stmt = $conn->prepare("UPDATE kehadiran SET status = ? WHERE anggota_id = ? AND tanggal = ?");
            $stmt->bind_param('sis', $status, $anggota_id, $tanggal);
            $stmt->execute();
            $stmt->close();
        } else {
            // Insert new using helper
            insertKehadiran([
                'anggota_id' => $anggota_id,
                'tanggal' => $tanggal,
                'status' => $status
            ]);
        }
        $check->close();
    }
    header('Location: kehadiran.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kehadiran - HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 min-h-screen flex flex-col">
<?php include '../layout/header.php'; ?>
<div class="container mx-auto px-4 py-8 flex-1">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10">
        <div>
            <h2 class="text-4xl font-extrabold text-orange-500 tracking-tight">Pencatatan Kehadiran</h2>
            <p class="text-gray-400 mt-2 text-lg">Kelola kehadiran anggota secara real-time</p>
        </div>
        <div class="mt-4 md:mt-0 px-6 py-3 bg-gray-800 border border-gray-700 rounded-2xl text-orange-500 font-bold shadow-xl">
            <?= date('l, d F Y') ?>
        </div>
    </div>
    <div class="bg-gray-800/50 backdrop-blur-md border border-gray-700 rounded-3xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <?php
            $anggotaList = getAllKehadiran(); // This returns all attendance records, but we need members list with latest status
            // We'll reuse the original query for members with status
            $today = date('Y-m-d');
            $sql = "SELECT a.id, a.nim, a.nama, a.jurusan, a.angkatan,
                       k_today.status as status_today,
                       k_last.tanggal as last_date,
                       k_last.status as last_status
                    FROM anggota a
                    LEFT JOIN kehadiran k_today ON a.id = k_today.anggota_id AND k_today.tanggal = '$today'
                    LEFT JOIN (
                        SELECT anggota_id, tanggal, status,
                               ROW_NUMBER() OVER (PARTITION BY anggota_id ORDER BY tanggal DESC) as rn
                        FROM kehadiran
                        WHERE tanggal < '$today'
                    ) k_last ON a.id = k_last.anggota_id AND k_last.rn = 1
                    ORDER BY a.nama ASC";
            $result = $conn->query($sql);
            ?>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900/50 text-orange-500 uppercase text-sm font-bold tracking-wider">
                        <th class="px-6 py-4 border-b border-gray-700 text-center">No</th>
                        <th class="px-6 py-4 border-b border-gray-700">Nama Lengkap</th>
                        <th class="px-6 py-4 border-b border-gray-700">NIM</th>
                        <th class="px-6 py-4 border-b border-gray-700">Status Terakhir</th>
                        <th class="px-6 py-4 border-b border-gray-700 text-center">Presensi Hari Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700 text-gray-300">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-700/30 transition-colors duration-200">
                            <td class="px-6 py-4 text-center text-gray-500 font-medium"><?= $no++ ?></td>
                            <td class="px-6 py-4"><a href="anggota_detail.php?id=<?= $row['id'] ?>" class="text-white font-semibold hover:text-orange-500 transition-colors"><?= htmlspecialchars($row['nama']) ?></a></td>
                            <td class="px-6 py-4 font-mono text-orange-400/80"><?= htmlspecialchars($row['nim']) ?></td>
                            <td class="px-6 py-4">
                                <?php
                                if ($row['last_status']) {
                                    $classMap = [
                                        'hadir' => 'bg-green-500/20 text-green-400 border-green-500/30',
                                        'tidak_hadir' => 'bg-red-500/20 text-red-400 border-red-500/30',
                                        'izin' => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                                        'sakit' => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
                                    ];
                                    $class = $classMap[$row['last_status']] ?? 'bg-gray-900/50 text-gray-400 border-gray-700';
                                    $statusText = ucfirst(str_replace('_', ' ', $row['last_status']));
                                    $dateText = date('d/m', strtotime($row['last_date']));
                                    echo "<span class='px-3 py-1 text-xs rounded-full border $class'>$statusText ($dateText)</span>";
                                } else {
                                    echo "<span class='px-3 py-1 bg-gray-900/50 text-xs rounded-full border border-gray-700 text-gray-400'>Belum Ada Data</span>";
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($row['status_today']): ?>
                                    <div class="flex justify-center items-center gap-3">
                                        <?php
                                        $displayMap = [
                                            'hadir' => ['text' => 'Hadir', 'class' => 'bg-green-500 text-white', 'icon' => 'M5 13l4 4L19 7'],
                                            'tidak_hadir' => ['text' => 'Tidak Hadir', 'class' => 'bg-red-500 text-white', 'icon' => 'M6 18L18 6M6 6l12 12'],
                                            'izin' => ['text' => 'Izin', 'class' => 'bg-blue-500 text-white', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                                            'sakit' => ['text' => 'Sakit', 'class' => 'bg-yellow-500 text-white', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                                        ];
                                        $disp = $displayMap[$row['status_today']];
                                        ?>
                                        <span class="px-4 py-2 rounded-xl <?= $disp['class'] ?> font-bold flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $disp['icon'] ?>"/></svg>
                                            <?= $disp['text'] ?>
                                        </span>
                                        <a href="kehadiran.php?action=hadir&anggota_id=<?= $row['id'] ?>" class="text-xs text-gray-500 hover:text-orange-500 underline">Ubah</a>
                                    </div>
                                <?php else: ?>
                                    <div class="flex justify-center gap-2">
                                        <a href="kehadiran.php?action=hadir&anggota_id=<?= $row['id'] ?>" class="px-3 py-1.5 bg-green-500/10 text-green-400 rounded-lg hover:bg-green-500 hover:text-white font-bold transition-all duration-300 flex items-center gap-1.5 border border-green-500/20 text-sm">Hadir</a>
                                        <a href="kehadiran.php?action=tidak_hadir&anggota_id=<?= $row['id'] ?>" class="px-3 py-1.5 bg-red-500/10 text-red-400 rounded-lg hover:bg-red-500 hover:text-white font-bold transition-all duration-300 flex items-center gap-1.5 border border-red-500/20 text-sm">Tidak</a>
                                        <a href="kehadiran.php?action=izin&anggota_id=<?= $row['id'] ?>" class="px-3 py-1.5 bg-blue-500/10 text-blue-400 rounded-lg hover:bg-blue-500 hover:text-white font-bold transition-all duration-300 text-sm border border-blue-500/20">Izin</a>
                                        <a href="kehadiran.php?action=sakit&anggota_id=<?= $row['id'] ?>" class="px-3 py-1.5 bg-yellow-500/10 text-yellow-400 rounded-lg hover:bg-yellow-500 hover:text-white font-bold transition-all duration-300 text-sm border border-yellow-500/20">Sakit</a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <h3 class="text-xl font-bold text-gray-400">Belum ada data anggota</h3>
                                    <p class="text-gray-500 mt-2">Daftarkan anggota terlebih dahulu untuk mulai mencatat kehadiran.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../layout/footer.php'; ?>
</body>
</html>
