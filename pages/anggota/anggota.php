<?php
// Cek apakah $conn tersedia, jika tidak (akses langsung), include db_config
if (!isset($conn)) {
    // File ini ada di pages/anggota/, jadi perlu naik 2 level untuk ke folder config
    include '../../config/db_config.php';
}

// Pastikan $conn ada sebelum query untuk menghindari Fatal Error
if (!isset($conn) || $conn === null) {
    echo "<div class='text-red-500 p-4'>Error: Koneksi database tidak tersedia.</div>";
    exit;
}

$sql = "SELECT * FROM anggota ORDER BY nama ASC";
$result = $conn->query($sql);
?>
 <script src="https://cdn.tailwindcss.com"></script>
    <div class="mb-6">    </div>
<h2 class="text-5xl font-bold px-6 py-10 text-orange-500 text-center">Data Anggota</h2>

<div class="bg-orange-500 max-w-6xl mx-auto p-6 rounded-xl shadow-lg">
    <table class="w-full">
        <thead class="bg-orange-500 text-black">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">NIM</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Jurusan</th>
                <th class="px-4 py-3 text-left">Angkatan</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                <tr class="border-b hover:bg-orange-150">
                    <td class="px-4 py-3"><?= $no++ ?></td>
                    <td class="px-4 py-3"><?= $row['nim'] ?></td>
                    <td class="px-4 py-3"><?= $row['nama'] ?></td>
                    <td class="px-4 py-3"><?= $row['jurusan'] ?></td>
                    <td class="px-4 py-3"><?= $row['angkatan'] ?></td>
                    <td class="px-4 py-3 text-right">
                        
                    <button href="anggota_edit.php?id=<?= $row['id'] ?>" 
                        class="px-4 py-1 text-sm rounded-lg bg-blue-800 text-white hover:bg-gray-200 transition"> Edit
                    </button>
                    <button href="anggota_hapus.php?id=<?= $row['id'] ?>" 
                        onclick="return confirm('Yakin hapus?')" 
                        class="px-4 py-1 text-sm rounded-lg bg-red-600 text-white hover:bg-gray-200 transition"> Hapus
                    </button>
                    </td>
                </tr>
            <?php 
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data anggota</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="flex justify-end mt-4">
    <button href="anggota_tambah.php" 
        class="px-4 py-2 text-3xl rounded-lg bg-orange-700 text-white hover:bg-orange-400 transition">+ 
    </button>   
    </div>     
    </div>
    
<?php include '../../layout/footer.php'; ?>

