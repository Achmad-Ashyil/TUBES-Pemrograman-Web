<?php
// admin/hasil_insert.php — Simpan hasil pemeriksaan + update status reservasi
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: hasil_pemeriksaan.php"); exit; }

$id_reservasi    = intval($_POST['id_reservasi']    ?? 0);
$diagnosa        = trim($_POST['diagnosa']          ?? '');
$tindakan        = trim($_POST['tindakan']          ?? '');
$catatan_dokter  = trim($_POST['catatan_dokter']    ?? '');
$tanggal_periksa = trim($_POST['tanggal_periksa']   ?? '');

if ($id_reservasi == 0 || empty($diagnosa) || empty($tindakan) || empty($tanggal_periksa)) {
    header("Location: hasil_pemeriksaan.php?pesan=gagal"); exit;
}

// Cek apakah reservasi sudah punya hasil pemeriksaan
$cek = mysqli_query($koneksi, "SELECT id_hasil FROM tb_hasil_pemeriksaan WHERE id_reservasi = $id_reservasi LIMIT 1");
if (mysqli_num_rows($cek) > 0) {
    header("Location: hasil_pemeriksaan.php?pesan=sudah_ada"); exit;
}

// Cek status reservasi harus Dikonfirmasi
$cek_r = mysqli_query($koneksi, "SELECT status FROM tb_reservasi WHERE id_reservasi = $id_reservasi AND status = 'Dikonfirmasi' LIMIT 1");
if (mysqli_num_rows($cek_r) == 0) {
    header("Location: hasil_pemeriksaan.php?pesan=gagal"); exit;
}

$diag_aman = mysqli_real_escape_string($koneksi, $diagnosa);
$tind_aman = mysqli_real_escape_string($koneksi, $tindakan);
$cat_aman  = mysqli_real_escape_string($koneksi, $catatan_dokter);
$tgl_aman  = mysqli_real_escape_string($koneksi, $tanggal_periksa);

// Insert hasil pemeriksaan
$sql_hasil = "INSERT INTO tb_hasil_pemeriksaan (id_reservasi, diagnosa, tindakan, catatan_dokter, tanggal_periksa)
              VALUES ($id_reservasi, '$diag_aman', '$tind_aman', '$cat_aman', '$tgl_aman')";

if (!mysqli_query($koneksi, $sql_hasil)) {
    header("Location: hasil_pemeriksaan.php?pesan=gagal"); exit;
}

// Otomatis update status reservasi menjadi Selesai
mysqli_query($koneksi, "UPDATE tb_reservasi SET status = 'Selesai' WHERE id_reservasi = $id_reservasi");

header("Location: hasil_pemeriksaan.php?pesan=tambah");
exit;
?>
