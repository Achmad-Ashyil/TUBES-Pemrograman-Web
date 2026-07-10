<?php
// admin/layanan_hapus.php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: layanan.php"); exit; }

$sql = "DELETE FROM tb_layanan WHERE id_layanan = $id";
header("Location: layanan.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'hapus' : 'gagal'));
exit;
?>
