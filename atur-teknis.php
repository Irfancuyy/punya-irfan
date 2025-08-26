<?php
// File ini akan mengatur akun pegawai Teknis secara otomatis.
// Cukup jalankan file ini sekali di browser Anda.

require_once "config.php";

// --- Data Pegawai yang Diinginkan ---
$pegawai_email = "teknis@gmail.com";
$pegawai_password_polos = "123456";
$pegawai_nama = "Pegawai Teknis";
$pegawai_ruangan = "Teknis";

// Enkripsi password
$pegawai_password_hash = password_hash($pegawai_password_polos, PASSWORD_DEFAULT);

// Cek apakah pegawai sudah ada di database
$sql_cek = "SELECT id FROM users WHERE email = ?";
if ($stmt_cek = mysqli_prepare($link, $sql_cek)) {
    mysqli_stmt_bind_param($stmt_cek, "s", $pegawai_email);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
        // Jika sudah ada, UPDATE datanya
        $sql_update = "UPDATE users SET password = ?, nama = ?, ruangan = ? WHERE email = ?";
        if ($stmt_update = mysqli_prepare($link, $sql_update)) {
            mysqli_stmt_bind_param($stmt_update, "ssss", $pegawai_password_hash, $pegawai_nama, $pegawai_ruangan, $pegawai_email);
            if (mysqli_stmt_execute($stmt_update)) {
                echo "Berhasil! Akun pegawai Teknis telah diperbarui. Silakan coba login.";
            } else {
                echo "Gagal memperbarui akun pegawai Teknis.";
            }
            mysqli_stmt_close($stmt_update);
        }
    } else {
        // Jika belum ada, INSERT data baru
        $sql_insert = "INSERT INTO users (email, password, nama, ruangan) VALUES (?, ?, ?, ?)";
        if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "ssss", $pegawai_email, $pegawai_password_hash, $pegawai_nama, $pegawai_ruangan);
            if (mysqli_stmt_execute($stmt_insert)) {
                echo "Berhasil! Akun pegawai Teknis telah dibuat. Silakan coba login.";
            } else {
                echo "Gagal membuat akun pegawai Teknis.";
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
    mysqli_stmt_close($stmt_cek);
}

mysqli_close($link);
?>
