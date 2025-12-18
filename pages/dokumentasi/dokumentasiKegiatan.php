<?php
if (!isset($conn)) {
    include '../../config/db_config.php';
}      
?>
 <script src="https://cdn.tailwindcss.com"></script>
<h2 class="text-5xl font-bold px-6 py-10 text-orange-500 text-center">Kelola Dokumentasi</h2>

<div class="bg-orange-500 max-w-6xl mx-auto p-6 rounded-xl shadow-lg">
    <p class="text-gray-200">Tabel data Dokumentasi</p>

<div class="flex justify-end mt-4">
    <button onclick="openModal('dokumentasi_tambah', null)" 
        class="px-4 py-2 text-3xl rounded-lg bg-orange-700 text-white hover:bg-orange-400 transition">+  
    </button>
</div>
</div>
<?php include '../../layout/footer.php'; ?>