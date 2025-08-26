<?php
session_start();
require_once "config.php";

// Cek jika pengguna belum login, atau bukan pegawai (tidak punya ruangan dan bukan admin)
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || empty($_SESSION["ruangan"])) {
    header("location: login.php");
    exit;
}

// Jika admin mencoba mengakses halaman ini, arahkan ke dashboard admin yang benar
if ($_SESSION["ruangan"] == 'Admin') {
    header("location: dashboard.php");
    exit;
}

$ruangan_pegawai = $_SESSION["ruangan"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - Aplikasi Surat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen bg-white">
        <!-- Sidebar Pegawai -->
        <aside class="w-64 flex-shrink-0 bg-gray-800 text-white flex flex-col">
            <div class="h-16 flex items-center justify-center px-4">
                <h1 class="font-bold text-lg">Pegawai KPU</h1>
            </div>
            <nav class="flex-1 p-4">
                <a href="dashboard-pegawai.php" class="flex items-center px-4 py-3 bg-gray-700 rounded-lg">Dashboard</a>
                <a href="lihat-surat.php" class="flex items-center px-4 py-3 hover:bg-gray-700 rounded-lg">Lihat Surat</a>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 flex items-center justify-between px-6 bg-white border-b">
                <h1 class="text-xl font-bold text-gray-800">Aplikasi Surat</h1>
                <div class="flex items-center space-x-4">
                    <p class="text-sm">Halo, <b><?php echo htmlspecialchars($_SESSION["email"]); ?></b></p>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-sm font-semibold">Logout</a>
                </div>
            </header>
            <main class="flex-1 p-6">
                <h2 class="text-2xl font-bold text-gray-800">Selamat Datang di Dashboard Pegawai</h2>
                <p class="mt-2 text-gray-600">Anda dapat melihat surat yang ditujukan untuk ruangan Anda melalui menu "Lihat Surat".</p>
            </main>
        </div>
    </div>
</body>
</html>
