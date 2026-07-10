<?php
// admin/layanan_insert.php — Proses insert layanan baru
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: layanan.php"); exit; }

$nama_layanan = trim($_POST['nama_layanan'] ?? '');
$deskripsi    = trim($_POST['deskripsi']    ?? '');

if (empty($nama_layanan)) { header("Location: layanan.php?pesan=gagal"); exit; }

$nama_aman = mysqli_real_escape_string($koneksi, $nama_layanan);
$desk_aman = mysqli_real_escape_string($koneksi, $deskripsi);

$sql = "INSERT INTO tb_layanan (nama_layanan, deskripsi) VALUES ('$nama_aman', '$desk_aman')";
header("Location: layanan.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'tambah' : 'gagal'));
exit;
?>
