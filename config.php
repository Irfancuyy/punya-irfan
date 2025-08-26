<?php
/*
File ini berisi kredensial untuk koneksi ke database.
Pastikan Anda mengubahnya sesuai dengan pengaturan server MySQL Anda.
*/

// --- PENGATURAN DATABASE ---
define('DB_SERVER', 'localhost'); // Server database Anda, biasanya 'localhost'
define('DB_USERNAME', 'root');    // Username database Anda, defaultnya 'root'
define('DB_PASSWORD', '');        // Password database Anda, defaultnya kosong
define('DB_NAME', 'db_surat');    // Nama database yang sudah Anda buat di phpMyAdmin

/* Mencoba untuk terhubung ke database MySQL */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($link === false){
    // Jika koneksi gagal, hentikan skrip dan tampilkan pesan error
    die("ERROR: Tidak dapat terhubung ke database. " . mysqli_connect_error());
}
?>
