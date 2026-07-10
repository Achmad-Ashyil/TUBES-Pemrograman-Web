<?php
// admin/dokter_hapus.php — Hapus data dokter
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: dokter.php"); exit; }

// Ambil nama foto dokter dulu sebelum dihapus
$hasil = mysqli_query($koneksi, "SELECT foto FROM tb_dokter WHERE id_dokter = $id LIMIT 1");
if (mysqli_num_rows($hasil) == 0) { header("Location: dokter.php"); exit; }
$d = mysqli_fetch_assoc($hasil);

// Hapus dari database
$sql = "DELETE FROM tb_dokter WHERE id_dokter = $id";

if (mysqli_query($koneksi, $sql)) {
    // Hapus file foto dari server jika ada
    if ($d['foto'] && file_exists('../assets/uploads/' . $d['foto'])) {
        unlink('../assets/uploads/' . $d['foto']);
    }
    header("Location: dokter.php?pesan=hapus");
} else {
    header("Location: dokter.php?pesan=gagal");
}
exit;
?>
