<?php
// File ini akan mengatur akun admin secara otomatis.
// Cukup jalankan file ini sekali di browser Anda.

require_once "config.php";

// --- Data Admin yang Diinginkan ---
$admin_email = "admin@gmail.com";
$admin_password_polos = "123456";

// Enkripsi password
$admin_password_hash = password_hash($admin_password_polos, PASSWORD_DEFAULT);

// Cek apakah admin sudah ada di database
$sql_cek = "SELECT id FROM users WHERE email = ?";
if ($stmt_cek = mysqli_prepare($link, $sql_cek)) {
    mysqli_stmt_bind_param($stmt_cek, "s", $admin_email);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
        // Jika sudah ada, UPDATE passwordnya
        $sql_update = "UPDATE users SET password = ? WHERE email = ?";
        if ($stmt_update = mysqli_prepare($link, $sql_update)) {
            mysqli_stmt_bind_param($stmt_update, "ss", $admin_password_hash, $admin_email);
            if (mysqli_stmt_execute($stmt_update)) {
                echo "Berhasil! Akun admin telah diperbarui. Silakan coba login.";
            } else {
                echo "Gagal memperbarui akun admin.";
            }
            mysqli_stmt_close($stmt_update);
        }
    } else {
        // Jika belum ada, INSERT data baru
        $sql_insert = "INSERT INTO users (email, password, nama) VALUES (?, ?, ?)";
        if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
            $nama_admin = "Administrator";
            mysqli_stmt_bind_param($stmt_insert, "sss", $admin_email, $admin_password_hash, $nama_admin);
            if (mysqli_stmt_execute($stmt_insert)) {
                echo "Berhasil! Akun admin telah dibuat. Silakan coba login.";
            } else {
                echo "Gagal membuat akun admin.";
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
    mysqli_stmt_close($stmt_cek);
}

mysqli_close($link);
?>
