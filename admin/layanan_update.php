<?php
// admin/layanan_update.php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: layanan.php"); exit; }

$id_layanan   = intval($_POST['id_layanan']   ?? 0);
$nama_layanan = trim($_POST['nama_layanan']   ?? '');
$deskripsi    = trim($_POST['deskripsi']      ?? '');

if ($id_layanan == 0 || empty($nama_layanan)) { header("Location: layanan.php?pesan=gagal"); exit; }

$nama_aman = mysqli_real_escape_string($koneksi, $nama_layanan);
$desk_aman = mysqli_real_escape_string($koneksi, $deskripsi);
$sql = "UPDATE tb_layanan SET nama_layanan='$nama_aman', deskripsi='$desk_aman' WHERE id_layanan=$id_layanan";
header("Location: layanan.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'update' : 'gagal'));
exit;
?>
