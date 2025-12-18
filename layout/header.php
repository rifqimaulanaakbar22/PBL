<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi HMJ-Tekinfo</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .tab-active {
            color: #f97316; /* orange-500 */
            border-bottom: 3px solid #f97316;
        }
        .hidden {
            display: none;
        }
        html { scroll-behavior: smooth; }
    </style>
</head>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (localStorage.getItem('isLoggedIn') === 'true') {
        showMainApp();
    } else {
        showLoginPage();
    }
});

function handleLogin() {
    const user = document.getElementById('loginUsername').value;
    const pass = document.getElementById('loginPassword').value;

    if (user === 'admin' && pass === 'admin123') {
        localStorage.setItem('isLoggedIn', 'true');
        showMainApp();
    } else {
        alert('Login Gagal!');
    }
}

function handleLogout() {
    if (confirm('Yakin ingin logout?')) {
        localStorage.removeItem('isLoggedIn');
        showLoginPage();
    }
}

function showMainApp() {
    document.getElementById('loginPage').classList.add('hidden');
    document.getElementById('mainApp').classList.remove('hidden');
}

function showLoginPage() {
    document.getElementById('loginPage').classList.remove('hidden');
    document.getElementById('mainApp').classList.add('hidden');
}
</script>

<body class="min-h-screen bg-gray-900 text-gray-200">

<?php include 'login.php'; ?>

<div id="mainApp" class="hidden">

<div class="bg-gradient-to-r from-black to-gray-900 text-orange-500 shadow-lg">
    <div class="container mx-auto px-6 py-5 flex justify-between items-center">
        <div class="flex items-center">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center mr-4">
                <img src="/webpbl/hmjnobg.png" alt="Logo" class="w-20 h-20 object-contain">
            </div>
            <div>
                <h1 class="text-4xl font-bold">Sistem Informasi HMJ-Tekinfo</h1>
                <p class="text-gray-400">Loyalitas Tanpa Batas</p>
            </div>
        </div>

    <div class="flex items-center gap-3">

  <!-- Gambar / Icon -->
    <img
        src="/webpbl/nobgadmin.png"
        alt="User"
        class="w-10 h-10 rounded-full border-2 border-orange-500 object-cover"
    />

  <!-- Tombol Logout -->
  <form action="../login.php">
    <button href="../login.php"
      class="px-5 py-2 bg-orange-500 text-black font-medium rounded-lg
             hover:bg-orange-600 transition">
      Logout
    </button>
  </form>
</div>

    </div>
</div>

<!-- NAVBAR -->
<div class="bg-gray-950 shadow-md sticky top-1 z-20">
    <div class="container mx-auto px-4 flex space-x-2 justify-center overflow-x-auto">
        <a href="/webpbl/index.php#overview-perform"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500">
           Dashboard
        </a>
        <a href="pages/anggota/anggota.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500">
           Data Anggota
        </a>
        <a href="pages/kehadiran.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500">
           Kehadiran
        </a>
        <a href="pages/dokumentasi/dokumentasiKegiatan.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500">
           Dokumentasi Kegiatan
        </a>
    </div>
</div>

</body>
</html>
