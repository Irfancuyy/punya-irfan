<?php
session_start();
require_once "config.php";

// Cek jika pengguna belum login, ATAU jika pengguna bukan 'Admin'
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION['ruangan']) || $_SESSION['ruangan'] !== 'Admin') {
    header("location: login.php");
    exit;
}

// --- Logika untuk mengambil data statistik ---
$sql_masuk_hari_ini = "SELECT COUNT(id) AS total FROM surat_masuk WHERE DATE(tanggal_surat) = CURDATE()";
$hasil_masuk_hari_ini = mysqli_query($link, $sql_masuk_hari_ini);
$jumlah_masuk_hari_ini = mysqli_fetch_assoc($hasil_masuk_hari_ini)['total'];

$sql_keluar_bulan_ini = "SELECT COUNT(id) AS total FROM surat_keluar WHERE MONTH(tanggal_surat) = MONTH(CURDATE()) AND YEAR(tanggal_surat) = YEAR(CURDATE())";
$hasil_keluar_bulan_ini = mysqli_query($link, $sql_keluar_bulan_ini);
$jumlah_keluar_bulan_ini = mysqli_fetch_assoc($hasil_keluar_bulan_ini)['total'];

$sql_total_kategori = "SELECT COUNT(id) AS total FROM kategori";
$hasil_total_kategori = mysqli_query($link, $sql_total_kategori);
$jumlah_total_kategori = mysqli_fetch_assoc($hasil_total_kategori)['total'];

$sql_pending = "SELECT COUNT(id) AS total FROM surat_masuk WHERE status = 'Pending'";
$hasil_pending = mysqli_query($link, $sql_pending);
$jumlah_pending = mysqli_fetch_assoc($hasil_pending)['total'];

// --- Logika untuk mengambil Aktivitas Terbaru ---
$aktivitas_terbaru = [];
$sql_aktivitas = "(SELECT perihal, created_at, 'Surat Masuk' as tipe FROM surat_masuk)
                  UNION ALL
                  (SELECT perihal, created_at, 'Surat Keluar' as tipe FROM surat_keluar)
                  ORDER BY created_at DESC
                  LIMIT 5";
if ($result_aktivitas = mysqli_query($link, $sql_aktivitas)) {
    while ($row_aktivitas = mysqli_fetch_assoc($result_aktivitas)) {
        $aktivitas_terbaru[] = $row_aktivitas;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Surat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <div class="flex h-screen bg-white">
        <!-- Sidebar -->
        <aside class="w-64 flex-shrink-0 bg-gray-800 text-white flex flex-col">
            <div class="h-16 flex items-center justify-center px-4 border-b border-gray-700">
                <div class="flex items-center">
                    <img src="img/logokpu.png" alt="Logo" class="w-8 h-8 mr-3">
                    <span class="font-bold text-lg">Sub Umum</span>
                </div>
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="dashboard.php" class="flex items-center px-4 py-3 bg-gray-700 text-white font-semibold rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase">Menu Utama</p>
                <a href="surat-masuk.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0l-8-4-8 4"></path></svg>
                    <span>Surat Masuk</span>
                </a>
                <a href="surat-keluar.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span>Surat Keluar</span>
                </a>
                <a href="kategori-surat.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h2zm0 0V3m0 0h.01M17 17h.01M17 13h5a2 2 0 012 2v5a2 2 0 01-2 2h-5a2 2 0 01-2-2v-5a2 2 0 012-2h2zm0 0V13m0 0h.01"></path></svg>
                    <span>Kategori Surat</span>
                </a>
                <a href="laporan-surat.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Laporan</span>
                </a>
                <a href="biodata-pegawai.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Biodata Pegawai</span>
                </a>
            </nav>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 flex items-center justify-between px-6 bg-white border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-800">Aplikasi Surat</h1>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">Logout</a>
            </header>
            
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
                    <p class="text-sm text-gray-500">Terakhir diperbarui: <?php echo date('l, d F Y'); ?></p>
                </div>

                <!-- Kartu Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-5 rounded-lg shadow">
                        <p class="text-sm text-gray-500">Surat Masuk Hari Ini</p>
                        <div class="flex items-center mt-2">
                            <p class="text-3xl font-bold text-gray-800"><?php echo $jumlah_masuk_hari_ini; ?></p>
                            <div class="ml-auto text-blue-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-lg shadow">
                        <p class="text-sm text-gray-500">Surat Keluar Bulan Ini</p>
                        <div class="flex items-center mt-2">
                            <p class="text-3xl font-bold text-gray-800"><?php echo $jumlah_keluar_bulan_ini; ?></p>
                            <div class="ml-auto text-green-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg></div>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-lg shadow">
                        <p class="text-sm text-gray-500">Total Kategori</p>
                        <div class="flex items-center mt-2">
                            <p class="text-3xl font-bold text-gray-800"><?php echo $jumlah_total_kategori; ?></p>
                            <div class="ml-auto text-purple-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h2zm0 0V3m0 0h.01M17 17h.01M17 13h5a2 2 0 012 2v5a2 2 0 01-2 2h-5a2 2 0 01-2-2v-5a2 2 0 012-2h2zm0 0V13m0 0h.01"></path></svg></div>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-lg shadow">
                        <p class="text-sm text-gray-500">Pending Approval</p>
                        <div class="flex items-center mt-2">
                            <p class="text-3xl font-bold text-gray-800"><?php echo $jumlah_pending; ?></p>
                            <div class="ml-auto text-red-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        </div>
                    </div>
                </div>
                <div class="mt-8 bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                    <div>
                        <?php
                        if (!empty($aktivitas_terbaru)) {
                            foreach ($aktivitas_terbaru as $aktivitas) {
                                echo "<div class='border-b border-gray-200 py-3'>";
                                echo "<p class='font-semibold text-gray-700'>" . htmlspecialchars($aktivitas['perihal']) . "</p>";
                                echo "<p class='text-sm text-gray-500'>" . htmlspecialchars($aktivitas['tipe']) . " - " . date('d M Y H:i', strtotime($aktivitas['created_at'])) . "</p>";
                                echo "</div>";
                            }
                        } else {
                            echo "<p class='text-gray-500'>Tidak ada aktivitas terbaru.</p>";
                        }
                        ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
