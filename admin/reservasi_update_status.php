<?php
// admin/reservasi_update_status.php — Update status reservasi
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id_reservasi = intval($_GET['id']   ?? 0);
$aksi         = $_GET['aksi']        ?? '';

if ($id_reservasi == 0 || !in_array($aksi, ['konfirmasi', 'batal'])) {
    header("Location: reservasi.php"); exit;
}

// Tentukan status baru berdasarkan aksi
$status_baru = ($aksi == 'konfirmasi') ? 'Dikonfirmasi' : 'Dibatalkan';

// Cek status saat ini sebelum update
$cek = mysqli_query($koneksi, "SELECT status FROM tb_reservasi WHERE id_reservasi = $id_reservasi LIMIT 1");
if (mysqli_num_rows($cek) == 0) { header("Location: reservasi.php"); exit; }
$data_cek = mysqli_fetch_assoc($cek);

// Validasi: hanya bisa konfirmasi jika Menunggu; batal jika Menunggu atau Dikonfirmasi
if ($aksi == 'konfirmasi' && $data_cek['status'] !== 'Menunggu') {
    header("Location: reservasi.php?pesan=gagal"); exit;
}
if ($aksi == 'batal' && !in_array($data_cek['status'], ['Menunggu', 'Dikonfirmasi'])) {
    header("Location: reservasi.php?pesan=gagal"); exit;
}

$sql = "UPDATE tb_reservasi SET status = '$status_baru' WHERE id_reservasi = $id_reservasi";
$pesan_key = ($aksi == 'konfirmasi') ? 'konfirmasi' : 'batal';

header("Location: reservasi.php?pesan=" . (mysqli_query($koneksi, $sql) ? $pesan_key : 'gagal'));
exit;
?>
