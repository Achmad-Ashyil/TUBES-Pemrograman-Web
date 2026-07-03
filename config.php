<?php
// config.php — Koneksi database klinik gigi
// Sesuai pola Modul 6 Praktikum Pemrograman Web

$host   = "localhost";
$user   = "root";
$pass   = "";
$db     = "db_klinikgigi";

// Buat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset supaya karakter Indonesia tampil benar
mysqli_set_charset($koneksi, "utf8");
?>
