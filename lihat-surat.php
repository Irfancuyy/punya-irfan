<?php
session_start();
require_once "config.php";

// Cek jika pengguna belum login, atau bukan pegawai
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || empty($_SESSION["ruangan"]) || $_SESSION["ruangan"] == 'Admin') {
    header("location: login.php");
    exit;
}
$ruangan_pegawai = $_SESSION["ruangan"];

// --- UPDATE STATUS OTOMATIS ---
// Ubah status surat dari 'Pending' menjadi 'Dilihat' saat halaman ini dibuka
$sql_update_status = "UPDATE surat_masuk SET status = 'Dilihat' WHERE ruangan = ? AND status = 'Pending'";
if($stmt_update = mysqli_prepare($link, $sql_update_status)){
    mysqli_stmt_bind_param($stmt_update, "s", $ruangan_pegawai);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Surat - Aplikasi Surat</title>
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
                <a href="dashboard-pegawai.php" class="flex items-center px-4 py-3 hover:bg-gray-700 rounded-lg">Dashboard</a>
                <a href="lihat-surat.php" class="flex items-center px-4 py-3 bg-gray-700 rounded-lg">Lihat Surat</a>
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
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Data Surat Masuk</h2>
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                                <tr>
                                    <th class="px-6 py-3">No</th>
                                    <th class="px-6 py-3">Nomor Surat</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Asal Surat</th>
                                    <th class="px-6 py-3">Perihal</th>
                                    <th class="px-6 py-3">Deskripsi</th>
                                    <th class="px-6 py-3">File</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT id, nomor_surat, tanggal_surat, asal_surat, perihal, deskripsi, file_surat FROM surat_masuk WHERE ruangan = ? ORDER BY tanggal_surat DESC";
                                if ($stmt = mysqli_prepare($link, $sql)) {
                                    mysqli_stmt_bind_param($stmt, "s", $ruangan_pegawai);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    if (mysqli_num_rows($result) > 0) {
                                        $i = 1;
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td class='px-6 py-4'>" . $i++ . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['nomor_surat']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . $row['tanggal_surat'] . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['asal_surat']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['perihal']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . (empty($row['deskripsi']) ? '-' : htmlspecialchars($row['deskripsi'])) . "</td>";
                                            echo "<td class='px-6 py-4 flex space-x-4'>";
                                            if (!empty($row['file_surat'])) {
                                                echo "<a href='uploads/" . htmlspecialchars($row['file_surat']) . "' target='_blank' class='text-blue-600 hover:underline'>Melihat</a>";
                                                echo "<a href='uploads/" . htmlspecialchars($row['file_surat']) . "' download class='text-green-600 hover:underline'>Unduh</a>";
                                            }
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' class='text-center py-4'>Tidak ada surat untuk ruangan Anda.</td></tr>";
                                    }
                                    mysqli_stmt_close($stmt);
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
