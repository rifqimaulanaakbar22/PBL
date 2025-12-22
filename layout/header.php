<?php
// Include auth system
require_once __DIR__ . '/../config/auth.php';

// Require authentication for all pages using this header
requireAuth();

// Get current user
$currentUser = getCurrentUser();
?>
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
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="min-h-screen bg-gray-900 text-gray-200">

<!-- HEADER -->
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

        <div class="flex items-center gap-4">
            <!-- User Info -->
            <div class="text-right hidden md:block">
                <p class="text-sm text-gray-400">Selamat datang,</p>
                <p class="font-bold text-orange-500"><?= htmlspecialchars($currentUser['nama_lengkap']) ?></p>
                <p class="text-xs text-gray-500 uppercase"><?= htmlspecialchars($currentUser['role']) ?></p>
            </div>

            <!-- User Icon -->
            <img
                src="/webpbl/nobgadmin.png"
                alt="User"
                class="w-12 h-12 rounded-full border-2 border-orange-500 object-cover"
                title="<?= htmlspecialchars($currentUser['nama_lengkap']) ?>"
            />

            <!-- Logout Button -->
            <a href="/webpbl/logout.php"
               onclick="return confirm('Yakin ingin logout?')"
               class="px-5 py-2 bg-orange-500 text-black font-medium rounded-lg
                      hover:bg-orange-600 transition-all shadow-lg hover:shadow-orange-500/30">
                <span class="hidden md:inline">Logout</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </a>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<div class="bg-gray-950 shadow-md sticky top-0 z-20">
    <div class="container mx-auto px-4 flex space-x-2 justify-center overflow-x-auto">
        <a href="/webpbl/index.php#overview-perform"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500 transition-colors">
           Dashboard
        </a>
        <a href="/webpbl/pages/anggota/anggota.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500 transition-colors">
           Data Anggota
        </a>
        <a href="/webpbl/pages/kehadiran.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500 transition-colors">
           Kehadiran
        </a>
        <a href="/webpbl/pages/dokumentasi/dokumentasiKegiatan.php"
           class="tab-btn px-6 py-4 text-gray-400 hover:text-orange-500 transition-colors">
           Dokumentasi Kegiatan
        </a>
    </div>
</div>
