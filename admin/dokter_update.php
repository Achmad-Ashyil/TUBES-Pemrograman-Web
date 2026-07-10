<?php
// admin/dokter_update.php — Proses update data dokter
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dokter.php"); exit;
}

$id_dokter    = intval($_POST['id_dokter']    ?? 0);
$nama_dokter  = trim($_POST['nama_dokter']    ?? '');
$spesialisasi = trim($_POST['spesialisasi']   ?? '');
$no_hp        = trim($_POST['no_hp']          ?? '');
$foto_lama    = trim($_POST['foto_lama']      ?? '');

if ($id_dokter == 0 || empty($nama_dokter) || empty($spesialisasi)) {
    header("Location: dokter.php?pesan=gagal"); exit;
}

$nama_aman = mysqli_real_escape_string($koneksi, $nama_dokter);
$spek_aman = mysqli_real_escape_string($koneksi, $spesialisasi);
$nohp_aman = mysqli_real_escape_string($koneksi, $no_hp);
$nama_foto  = $foto_lama; // default pakai foto lama

// Proses upload foto baru jika ada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $file      = $_FILES['foto'];
    $tipe_ok   = ['image/jpeg', 'image/jpg', 'image/png'];
    $ukuran_max = 1 * 1024 * 1024;

    if (!in_array($file['type'], $tipe_ok)) {
        header("Location: dokter_edit.php?id=$id_dokter&pesan=foto_err"); exit;
    }
    if ($file['size'] > $ukuran_max) {
        header("Location: dokter_edit.php?id=$id_dokter&pesan=foto_err"); exit;
    }

    $ekstensi  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nama_foto = 'dokter_' . time() . '.' . $ekstensi;
    $tujuan    = '../assets/uploads/' . $nama_foto;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        header("Location: dokter_edit.php?id=$id_dokter&pesan=foto_err"); exit;
    }

    // Hapus foto lama dari server
    if ($foto_lama && file_exists('../assets/uploads/' . $foto_lama)) {
        unlink('../assets/uploads/' . $foto_lama);
    }
}

$foto_aman = mysqli_real_escape_string($koneksi, $nama_foto);
$sql = "UPDATE tb_dokter 
        SET nama_dokter='$nama_aman', spesialisasi='$spek_aman', 
            no_hp='$nohp_aman', foto='$foto_aman'
        WHERE id_dokter = $id_dokter";

if (mysqli_query($koneksi, $sql)) {
    header("Location: dokter.php?pesan=update");
} else {
    header("Location: dokter.php?pesan=gagal");
}
exit;
?>
