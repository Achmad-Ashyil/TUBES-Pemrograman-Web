<?php
// admin/dokter_insert.php — Proses insert data dokter baru
// Dipanggil dari form di dokter.php via POST (multipart/form-data)

session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dokter.php"); exit;
}

$nama_dokter  = trim($_POST['nama_dokter']  ?? '');
$spesialisasi = trim($_POST['spesialisasi'] ?? '');
$no_hp        = trim($_POST['no_hp']        ?? '');

// Validasi data wajib
if (empty($nama_dokter) || empty($spesialisasi)) {
    header("Location: dokter.php?pesan=gagal"); exit;
}

$nama_aman  = mysqli_real_escape_string($koneksi, $nama_dokter);
$spek_aman  = mysqli_real_escape_string($koneksi, $spesialisasi);
$nohp_aman  = mysqli_real_escape_string($koneksi, $no_hp);
$nama_foto  = '';

// Proses upload foto (opsional)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $file     = $_FILES['foto'];
    $tipe_ok  = ['image/jpeg', 'image/jpg', 'image/png'];
    $ukuran_max = 1 * 1024 * 1024; // 1MB

    // Validasi tipe file
    if (!in_array($file['type'], $tipe_ok)) {
        header("Location: dokter.php?pesan=foto_err"); exit;
    }
    // Validasi ukuran file
    if ($file['size'] > $ukuran_max) {
        header("Location: dokter.php?pesan=foto_err"); exit;
    }

    // Rename file dengan timestamp supaya tidak konflik
    $ekstensi  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nama_foto = 'dokter_' . time() . '.' . $ekstensi;
    $tujuan    = '../assets/uploads/' . $nama_foto;

    // Pastikan folder uploads ada
    if (!is_dir('../assets/uploads/')) {
        mkdir('../assets/uploads/', 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        header("Location: dokter.php?pesan=foto_err"); exit;
    }
}

// Insert ke database
$foto_aman = mysqli_real_escape_string($koneksi, $nama_foto);
$sql = "INSERT INTO tb_dokter (nama_dokter, spesialisasi, no_hp, foto)
        VALUES ('$nama_aman', '$spek_aman', '$nohp_aman', '$foto_aman')";

if (mysqli_query($koneksi, $sql)) {
    header("Location: dokter.php?pesan=tambah");
} else {
    header("Location: dokter.php?pesan=gagal");
}
exit;
?>
