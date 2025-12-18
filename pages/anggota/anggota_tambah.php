<?php
include 'db_config.php';
$action = $_GET['action'] ?? '';

if ($action == 'insert') {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    $tgl_dibuat = $_POST['tgl_dibuat'];
    $conn->query("INSERT INTO anggota (nama, nim, jurusan, angkatan, telepon, email, tgl_dibuat) VALUES ('$nama', '$nim', '$jurusan', '$angkatan', '$telepon', '$email' , '$tgl_dibuat')");
    header("Location: index.php?page=anggota");
}

if ($action == 'update') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $conn->query("UPDATE anggota SET nama='$nama', nim='$nim', jurusan='$jurusan', angkatan='$angkatan' WHERE id=$id");
    header("Location: index.php?page=anggota");
}

if ($action == 'delete') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM anggota WHERE id=$id");
    header("Location: index.php?page=anggota");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-lg w-full max-w-md p-6">
        <h1 class="text-2xl font-bold text-gray-700 mb-6 text-center">
            Tambah Anggota
        </h1>

        <form action="../anggota_tambah.php" method="POST" class="space-y-4">

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Nama Anggota
                </label>
                <input type="text" name="nama" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- NIM -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    NIM
                </label>
                <input type="text" name="nim" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Jurusan -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Jurusan
                </label>
                <input type="text" name="jurusan" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tombol -->
            <div class="flex justify-between pt-4">
                <a href="pages/anggota/anggota.php"
                   class="px-4 py-2 rounded-md bg-gray-400 text-white hover:bg-gray-500">
                    Kembali
                </a>

                <button type="submit"
                        class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</body>
</html>
