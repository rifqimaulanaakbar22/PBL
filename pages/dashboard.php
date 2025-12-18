<?php
if (!isset($conn)) {
    include '../config/db_config.php';
}
$total_anggota = 0;
$total_kegiatan = 0;
if (isset($conn)) {
    $query_anggota = "SELECT COUNT(id) as total FROM anggota";
    $result_anggota = $conn->query($query_anggota);
    if ($result_anggota && $row = $result_anggota->fetch_assoc()) { $total_anggota = $row['total']; }

    $query_kegiatan = "SELECT COUNT(id) as total FROM kegiatan";
    $result_kegiatan = $conn->query($query_kegiatan);
    if ($result_kegiatan && $row = $result_kegiatan->fetch_assoc()) { $total_kegiatan = $row['total']; }
}
?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="py-6"></div>

<!-- Overview Perform -->
<h2  id="overview-perform"  class="scroll-mt-24 text-5xl font-bold px-6 py-6 text-orange-500 text-center">Overview Perform</h2>
<div class="grid grid-cols-1 p-6 md:grid-cols-4 gap-5">
    <div class="bg-gray-700 border-2 border-orange-500 rounded-2xl p-5 shadow-lg ">
        <p class="text-xl font-bold text-white">Total Anggota</p>
        <p class="text-4xl font-bold text-white mt-2"><?= $total_anggota ?></p>
        <p class="text-sm text-gray-300 mt-2">Anggota aktif</p>
    </div>
    <div class="bg-gray-700 border-2 border-orange-500 rounded-2xl p-5 shadow-lg ">
        <p class="text-xl font-bold text-white">Total Kegiatan</p>
        <p class="text-4xl font-bold text-white mt-2"><?= $total_kegiatan ?></p>
        <p class="text-sm text-gray-300 mt-2">Kegiatan tercatat</p>
    </div>
    <div class="bg-gray-700 border-2 border-orange-500 rounded-2xl p-5 shadow-lg ">
        <p class="text-xl font-bold text-white">Avg. Kehadiran</p>
        <p class="text-3xl font-bold text-white mt-2">N/A</p>
    </div>
    <div class="bg-gray-700 border-2 border-orange-500 rounded-2xl p-5 shadow-lg ">
        <p class="text-xl font-bold text-white">Total Dokumentasi</p>
        <p class="text-4xl font-bold text-white mt-2">0</p>
    </div>
</div>

<!-- Kegiatan Mendatang -->
<h2 class="text-5xl font-bold px-6 py-12 text-orange-500 text-center">Kegiatan Mendatang</h2>
<div class="bg-gray-700  border-2 border-orange-500 rounded-2xl p-5 shadow-lg max-w-6xl mx-auto p-6 rounded-xl shadow-lg">
    <p class="text-gray-100 gap-6 font-bold text-4xl text-center">TI CUP 2025</p>
        <div class="grid grid-cols-1 p-6 md:grid-cols-3 gap-5">
        <div class="p-5 rounded-xl bg-white shadow-lg">
            
        </div>
        <div class="p-5 rounded-xl bg-white shadow-lg">

        </div>
        <div class="p-5 rounded-xl bg-white shadow-lg">

        </div>
</div>
</div>

<!-- Ringkasan Kegiatan Resmi -->
<h2 class="text-5xl font-bold px-6 py-12 text-orange-500 text-center">Ringkasan Kegiatan Resmi</h2>
<div class="bg-gray-700  border-2 border-orange-500 rounded-2xl p-4 max-w-6xl mx-auto divide-y divide-gray-600">
    <?php
    $kegiatan_resmi = [
        [
            'judul' => 'Rapat Koordinasi Bulanan',
            'deskripsi' => 'Pembahasan program kerja dan evaluasi kegiatan sebelumnya.',
            'tanggal' => '12 Juni 2025'
        ],
        [
            'judul' => 'Workshop UI/UX',
            'deskripsi' => 'Pelatihan dasar desain antarmuka untuk anggota baru.',
            'tanggal' => '8 Juni 2025'
        ],
        [
            'judul' => 'Workshop AI & Machine Learning',
            'deskripsi' => 'Pelatihan dasar AI & Machine Learning untuk anggota baru.',
            'tanggal' => '18 Juli 2025'
        ]
    ];

    foreach ($kegiatan_resmi as $item):
    ?>
    <div class="flex justify-between items-start py-4 first:pt-0 last:pb-0">
        <div>
            <h3 class="text-base font-semibold text-gray-100">
                <?= $item['judul'] ?>
            </h3>
            <p class="text-sm text-gray-100 mt-1">
                <?= $item['deskripsi'] ?>
            </p>
        </div>

        <span class="text-xs text-gray-100">
            <?= $item['tanggal'] ?>
        </span>
    </div>

    <?php endforeach; ?>
</div>
