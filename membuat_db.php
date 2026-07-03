<?php
// membuat_db.php — Membuat database db_klinikgigi
// Dijalankan sekali saat setup awal

$host = "localhost";
$user = "root";
$pass = "";

// Koneksi tanpa pilih database dulu
$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query buat database
$sql = "CREATE DATABASE IF NOT EXISTS db_klinikgigi 
        CHARACTER SET utf8 COLLATE utf8_general_ci";

if (mysqli_query($koneksi, $sql)) {
    echo "Database <strong>db_klinikgigi</strong> berhasil dibuat!<br>";
    echo "<a href='membuat_tabel.php'>Lanjut: Buat Tabel &rarr;</a>";
} else {
    echo "Gagal membuat database: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
