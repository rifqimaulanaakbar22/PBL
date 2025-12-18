<?php
if (!isset($conn)) {
    include '../config/db_config.php';
}

$sql = "SELECT * FROM anggota ORDER BY nama ASC";
$result = $conn->query($sql);
?>
 <script src="https://cdn.tailwindcss.com"></script>
<h2 class="text-5xl font-bold px-6 py-12 text-orange-500 text-center">Pencatatan Kehadiran Anggota</h2>

<div class="bg-orange-500 max-w-6xl mx-auto p-6 rounded-xl shadow-lg">
    <table class="w-full">
        <thead class="bg-orange-500 text-black">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">NIM</th>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-left">Status</th>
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
                    <td class="px-4 py-3"><?= $row['nama'] ?></td>
                    <td class="px-4 py-3"><?= $row['nim'] ?></td>
                    <td class="px-4 py-3"><?= $row['jurusan'] ?></td>
                    <td class="px-4 py-3"><?= $row['angkatan'] ?></td>
                    <td class="px-4 py-3 text-center">
                     <button href="anggota_edit.php?id=<?= $row['id'] ?>" 
                        class="px-4 py-1 text-sm rounded-lg bg-blue-800 text-white hover:bg-gray-200 transition"> Hadir
                    </button>
                    <button href="anggota_hapus.php?id=<?= $row['id'] ?>" 
                        onclick="return confirm('Yakin hapus?')" 
                        class="px-4 py-1 text-sm rounded-lg bg-red-600 text-white hover:bg-gray-200 transition"> Tidak Hadir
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
</div>
<?php include '../layout/footer.php'; ?>
