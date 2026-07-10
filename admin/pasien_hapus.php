<?php
// admin/pasien_hapus.php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: pasien.php"); exit; }

$sql = "DELETE FROM tb_pasien WHERE id_pasien = $id";
header("Location: pasien.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'hapus' : 'gagal'));
exit;
?>
