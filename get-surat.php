<?php
require_once "config.php";

$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$data = [];

if ($tipe == 'masuk') {
    $sql = "SELECT id, nomor_surat, perihal FROM surat_masuk ORDER BY tanggal_surat DESC";
} elseif ($tipe == 'keluar') {
    $sql = "SELECT id, nomor_surat, perihal FROM surat_keluar ORDER BY tanggal_surat DESC";
} else {
    echo json_encode($data);
    exit;
}

if ($result = mysqli_query($link, $sql)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

// Set header ke JSON dan kirimkan data
header('Content-Type: application/json');
echo json_encode($data);

mysqli_close($link);
?>
