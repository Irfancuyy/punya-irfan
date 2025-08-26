<?php
session_start();
require_once "config.php";

// Cek jika pengguna belum login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Logika untuk menangani form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Aksi Hapus
    if (isset($_POST['delete_id'])) {
        $id_to_delete = $_POST['delete_id'];
        $sql_select_file = "SELECT file_surat FROM surat_masuk WHERE id = ?";
        if($stmt_select = mysqli_prepare($link, $sql_select_file)){
            mysqli_stmt_bind_param($stmt_select, "i", $id_to_delete);
            if(mysqli_stmt_execute($stmt_select)){
                $result = mysqli_stmt_get_result($stmt_select);
                if($row = mysqli_fetch_assoc($result)){
                    if(!empty($row['file_surat']) && file_exists("uploads/" . $row['file_surat'])){
                        unlink("uploads/" . $row['file_surat']);
                    }
                }
            }
            mysqli_stmt_close($stmt_select);
        }
        $sql = "DELETE FROM surat_masuk WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id_to_delete);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    // Aksi Tambah atau Edit
    elseif (isset($_POST['nomor_surat'])) {
        $id = $_POST['letter_id'];
        $nomor_surat = $_POST['nomor_surat'];
        $tanggal_surat = $_POST['tanggal_surat'];
        $asal_surat = $_POST['asal_surat'];
        $perihal = $_POST['perihal'];
        $ruangan = $_POST['ruangan'];
        $deskripsi = $_POST['deskripsi'];
        $id_kategori = $_POST['kategori'];
        $nama_file = $_POST['existing_file'];

        if (isset($_FILES["file_surat"]) && $_FILES["file_surat"]["error"] == 0) {
            $target_dir = "uploads/";
            $nama_file = time() . "_" . basename($_FILES["file_surat"]["name"]);
            $target_file = $target_dir . $nama_file;
            move_uploaded_file($_FILES["file_surat"]["tmp_name"], $target_file);
        }

        if (empty($id)) { // Tambah data baru
            $sql = "INSERT INTO surat_masuk (nomor_surat, tanggal_surat, asal_surat, perihal, ruangan, deskripsi, id_kategori, file_surat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssssis", $nomor_surat, $tanggal_surat, $asal_surat, $perihal, $ruangan, $deskripsi, $id_kategori, $nama_file);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else { // Edit data yang ada
            $sql = "UPDATE surat_masuk SET nomor_surat=?, tanggal_surat=?, asal_surat=?, perihal=?, ruangan=?, deskripsi=?, id_kategori=?, file_surat=? WHERE id=?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssssisi", $nomor_surat, $tanggal_surat, $asal_surat, $perihal, $ruangan, $deskripsi, $id_kategori, $nama_file, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
    header("location: surat-masuk.php");
    exit;
}

// Ambil data kategori untuk dropdown
$kategori_list = [];
$sql_kategori = "SELECT id, nama_kategori FROM kategori";
if ($result_kategori = mysqli_query($link, $sql_kategori)) {
    while ($row_kategori = mysqli_fetch_assoc($result_kategori)) {
        $kategori_list[] = $row_kategori;
    }
}

// Logika Pencarian
$search_term = "";
$sql = "SELECT sm.id, sm.nomor_surat, sm.tanggal_surat, sm.asal_surat, sm.perihal, sm.ruangan, sm.deskripsi, sm.id_kategori, sm.file_surat, k.nama_kategori 
        FROM surat_masuk sm 
        LEFT JOIN kategori k ON sm.id_kategori = k.id";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = $_GET['search'];
    $sql .= " WHERE sm.nomor_surat LIKE ? OR sm.asal_surat LIKE ? OR sm.perihal LIKE ? OR sm.ruangan LIKE ?";
}
$sql .= " ORDER BY sm.tanggal_surat DESC";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk - Aplikasi Surat</title>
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
                <a href="dashboard.php" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 rounded-lg">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>
                <p class="px-4 pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase">Menu Utama</p>
                <a href="surat-masuk.php" class="flex items-center px-4 py-3 bg-gray-700 text-white font-semibold rounded-lg">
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
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Surat Masuk</h2>
                        <p class="text-sm text-gray-500">Kelola surat masuk, upload file, edit, dan hapus.</p>
                    </div>
                    <button id="open-modal-button" class="bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700">Tambah Surat</button>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4">
                        <form action="surat-masuk.php" method="GET">
                            <input type="text" name="search" placeholder="Cari surat..." class="w-full pl-4 pr-4 py-2 border border-gray-300 rounded-lg" value="<?php echo htmlspecialchars($search_term); ?>">
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                                <tr>
                                    <th class="px-6 py-3">Nomor Surat</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Asal Surat</th>
                                    <th class="px-6 py-3">Perihal</th>
                                    <th class="px-6 py-3">Ruangan</th>
                                    <th class="px-6 py-3">File</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($stmt = mysqli_prepare($link, $sql)) {
                                    if (!empty($search_term)) {
                                        $param_search = "%" . $search_term . "%";
                                        mysqli_stmt_bind_param($stmt, "ssss", $param_search, $param_search, $param_search, $param_search);
                                    }
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['nomor_surat']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . $row['tanggal_surat'] . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['asal_surat']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['perihal']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['ruangan']) . "</td>";
                                            echo "<td class='px-6 py-4'>";
                                            if (!empty($row['file_surat'])) {
                                                echo "<a href='uploads/" . htmlspecialchars($row['file_surat']) . "' target='_blank' class='text-blue-600 hover:underline'>Unduh</a>";
                                            }
                                            echo "</td>";
                                            echo "<td class='px-6 py-4 flex space-x-2'>";
                                            echo "<button class='edit-btn text-yellow-500 hover:underline' data-id='" . $row['id'] . "' data-nomor='" . htmlspecialchars($row['nomor_surat']) . "' data-tanggal='" . $row['tanggal_surat'] . "' data-asal='" . htmlspecialchars($row['asal_surat']) . "' data-perihal='" . htmlspecialchars($row['perihal']) . "' data-ruangan='" . htmlspecialchars($row['ruangan']) . "' data-deskripsi='" . htmlspecialchars($row['deskripsi']) . "' data-kategori_id='" . $row['id_kategori'] . "' data-file='" . htmlspecialchars($row['file_surat']) . "'>Edit</button>";
                                            echo "<form method='post' action='surat-masuk.php' onsubmit='return confirm(\"Yakin?\");'><input type='hidden' name='delete_id' value='" . $row['id'] . "'><button type='submit' class='text-red-600 hover:underline'>Hapus</button></form>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else { echo "<tr><td colspan='7' class='text-center py-4'>Tidak ada data.</td></tr>"; }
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

    <!-- Modal -->
    <div id="letter-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-6">
            <form id="letter-form" method="post" action="surat-masuk.php" enctype="multipart/form-data">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 id="modal-title" class="text-xl font-semibold">Tambah Surat Masuk</h3>
                    <button type="button" id="close-modal-button" class="text-gray-500">&times;</button>
                </div>
                <input type="hidden" name="letter_id" id="letter-id">
                <input type="hidden" name="existing_file" id="existing-file">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div><label for="nomor_surat" class="block text-sm font-medium mb-1">Nomor Surat</label><input type="text" name="nomor_surat" id="nomor_surat" class="w-full border rounded-lg px-3 py-2" required></div>
                    <div><label for="tanggal_surat" class="block text-sm font-medium mb-1">Tanggal Surat</label><input type="date" name="tanggal_surat" id="tanggal_surat" class="w-full border rounded-lg px-3 py-2" required></div>
                    <div><label for="asal_surat" class="block text-sm font-medium mb-1">Asal Surat</label><input type="text" name="asal_surat" id="asal_surat" class="w-full border rounded-lg px-3 py-2" required></div>
                    <div><label for="perihal" class="block text-sm font-medium mb-1">Perihal</label><input type="text" name="perihal" id="perihal" class="w-full border rounded-lg px-3 py-2" required></div>
                    <div><label for="ruangan" class="block text-sm font-medium mb-1">Ruangan</label><select name="ruangan" id="ruangan" class="w-full border rounded-lg px-3 py-2"><option value="">-- Pilih Ruangan --</option><option value="Program">Program</option><option value="Umum">Umum</option><option value="PSDM">PSDM</option><option value="Teknis">Teknis</option></select></div>
                    <div><label for="kategori" class="block text-sm font-medium mb-1">Kategori</label><select name="kategori" id="kategori" class="w-full border rounded-lg px-3 py-2"><option value="">-- Pilih Kategori --</option><?php foreach ($kategori_list as $kategori) { echo "<option value='" . $kategori['id'] . "'>" . htmlspecialchars($kategori['nama_kategori']) . "</option>"; } ?></select></div>
                    <div class="md:col-span-2"><label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label><textarea name="deskripsi" id="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea></div>
                    <div class="md:col-span-2"><label for="file_surat" class="block text-sm font-medium mb-1">File Surat</label><input type="file" name="file_surat" id="file_surat" class="w-full text-sm"><span id="file-info" class="text-xs text-gray-500"></span></div>
                </div>
                <div class="flex justify-end items-center border-t pt-4 mt-6 space-x-3">
                    <button type="button" id="cancel-button" class="bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('letter-modal');
        const openBtn = document.getElementById('open-modal-button');
        const closeBtn = document.getElementById('close-modal-button');
        const cancelBtn = document.getElementById('cancel-button');
        const modalTitle = document.getElementById('modal-title');
        const letterForm = document.getElementById('letter-form');
        const letterIdInput = document.getElementById('letter-id');
        const fileInfo = document.getElementById('file-info');

        const openModal = (data = {}) => {
            letterForm.reset();
            fileInfo.textContent = '';
            if (data.id) {
                modalTitle.textContent = 'Edit Surat Masuk';
                letterIdInput.value = data.id;
                document.getElementById('nomor_surat').value = data.nomor;
                document.getElementById('tanggal_surat').value = data.tanggal;
                document.getElementById('asal_surat').value = data.asal;
                document.getElementById('perihal').value = data.perihal;
                document.getElementById('ruangan').value = data.ruangan;
                document.getElementById('deskripsi').value = data.deskripsi;
                document.getElementById('kategori').value = data.kategori_id;
                document.getElementById('existing-file').value = data.file;
                if(data.file) { fileInfo.textContent = 'File saat ini: ' + data.file; }
            } else {
                modalTitle.textContent = 'Tambah Surat Masuk';
                letterIdInput.value = '';
                document.getElementById('existing-file').value = '';
            }
            modal.classList.remove('hidden');
        };

        const closeModal = () => modal.classList.add('hidden');

        openBtn.addEventListener('click', () => openModal());
        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', () => {
                const data = {
                    id: button.dataset.id,
                    nomor: button.dataset.nomor,
                    tanggal: button.dataset.tanggal,
                    asal: button.dataset.asal,
                    perihal: button.dataset.perihal,
                    ruangan: button.dataset.ruangan,
                    deskripsi: button.dataset.deskripsi,
                    kategori_id: button.dataset.kategori_id,
                    file: button.dataset.file,
                };
                openModal(data);
            });
        });
    });
    </script>
</body>
</html>
