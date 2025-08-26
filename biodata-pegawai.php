<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || !isset($_SESSION['ruangan']) || $_SESSION['ruangan'] !== 'Admin') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['delete_id'])) {
        $id_to_delete = $_POST['delete_id'];
        $sql = "DELETE FROM pegawai WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id_to_delete);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    elseif (isset($_POST['nama'])) {
        $id = $_POST['pegawai_id'];
        $nama = $_POST['nama'];
        $nip = $_POST['nip'];
        $jabatan = $_POST['jabatan'];
        $email = $_POST['email'];
        $no_hp = $_POST['no_hp'];

        if (empty($id)) {
            $sql = "INSERT INTO pegawai (nama, nip, jabatan, email, no_hp) VALUES (?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "sssss", $nama, $nip, $jabatan, $email, $no_hp);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $sql = "UPDATE pegawai SET nama=?, nip=?, jabatan=?, email=?, no_hp=? WHERE id=?";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "sssssi", $nama, $nip, $jabatan, $email, $no_hp, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
    header("location: biodata-pegawai.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pegawai - Aplikasi Surat</title>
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
                <a href="biodata-pegawai.php" class="flex items-center px-4 py-3 bg-gray-700 text-white font-semibold rounded-lg">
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
                        <h2 class="text-2xl font-bold text-gray-800">Biodata Pegawai</h2>
                    </div>
                    <button id="open-modal-button" class="bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-700">Tambah Pegawai</button>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                                <tr>
                                    <th class="px-6 py-3">#</th>
                                    <th class="px-6 py-3">Nama</th>
                                    <th class="px-6 py-3">NIP</th>
                                    <th class="px-6 py-3">Jabatan</th>
                                    <th class="px-6 py-3">Email</th>
                                    <th class="px-6 py-3">No HP</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT id, nama, nip, jabatan, email, no_hp FROM pegawai ORDER BY nama ASC";
                                if ($result = mysqli_query($link, $sql)) {
                                    if (mysqli_num_rows($result) > 0) {
                                        $i = 1;
                                        while ($row = mysqli_fetch_array($result)) {
                                            echo "<tr>";
                                            echo "<td class='px-6 py-4'>" . $i++ . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['nama']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['nip']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['jabatan']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['email']) . "</td>";
                                            echo "<td class='px-6 py-4'>" . htmlspecialchars($row['no_hp']) . "</td>";
                                            echo "<td class='px-6 py-4 flex space-x-2'>";
                                            echo "<button class='edit-btn text-yellow-500 hover:underline' data-id='" . $row['id'] . "' data-nama='" . htmlspecialchars($row['nama']) . "' data-nip='" . htmlspecialchars($row['nip']) . "' data-jabatan='" . htmlspecialchars($row['jabatan']) . "' data-email='" . htmlspecialchars($row['email']) . "' data-no_hp='" . htmlspecialchars($row['no_hp']) . "'>Edit</button>";
                                            echo "<form method='post' action='biodata-pegawai.php' onsubmit='return confirm(\"Yakin ingin hapus?\");'><input type='hidden' name='delete_id' value='" . $row['id'] . "'><button type='submit' class='text-red-600 hover:underline'>Hapus</button></form>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' class='text-center py-4'>Tidak ada data.</td></tr>";
                                    }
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
    <div id="pegawai-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
            <form id="pegawai-form" method="post" action="biodata-pegawai.php">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 id="modal-title" class="text-xl font-semibold">Tambah Pegawai</h3>
                    <button type="button" id="close-modal-button" class="text-gray-500">&times;</button>
                </div>
                <input type="hidden" name="pegawai_id" id="pegawai-id">
                <div class="space-y-4">
                    <div>
                        <label for="nama" class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text" name="nama" id="nama" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label for="nip" class="block text-sm font-medium mb-1">NIP</label>
                        <input type="text" name="nip" id="nip" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label for="jabatan" class="block text-sm font-medium mb-1">Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" id="email" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label for="no_hp" class="block text-sm font-medium mb-1">No HP</label>
                        <input type="tel" name="no_hp" id="no_hp" class="w-full border rounded-lg px-3 py-2" required>
                    </div>
                </div>
                <div class="flex justify-end items-center border-t pt-4 mt-6 space-x-3">
                    <button type="button" id="cancel-button" class="bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('pegawai-modal');
        const openBtn = document.getElementById('open-modal-button');
        const closeBtn = document.getElementById('close-modal-button');
        const cancelBtn = document.getElementById('cancel-button');
        const modalTitle = document.getElementById('modal-title');
        const pegawaiForm = document.getElementById('pegawai-form');
        const pegawaiIdInput = document.getElementById('pegawai-id');

        const openModal = (data = {}) => {
            pegawaiForm.reset();
            if (data.id) {
                modalTitle.textContent = 'Edit Pegawai';
                pegawaiIdInput.value = data.id;
                document.getElementById('nama').value = data.nama;
                document.getElementById('nip').value = data.nip;
                document.getElementById('jabatan').value = data.jabatan;
                document.getElementById('email').value = data.email;
                document.getElementById('no_hp').value = data.no_hp;
            } else {
                modalTitle.textContent = 'Tambah Pegawai';
                pegawaiIdInput.value = '';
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
                    nama: button.dataset.nama,
                    nip: button.dataset.nip,
                    jabatan: button.dataset.jabatan,
                    email: button.dataset.email,
                    no_hp: button.dataset.no_hp,
                };
                openModal(data);
            });
        });
    });
    </script>

</body>
</html>
