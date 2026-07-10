<?php
// user/reservasi_batal.php — Pasien batalkan reservasi miliknya sendiri
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id_reservasi = intval($_GET['id'] ?? 0);
$id_pasien    = intval($_SESSION['id_pasien'] ?? 0);

if ($id_reservasi == 0 || $id_pasien == 0) {
    header("Location: reservasi_saya.php"); exit;
}

// Pastikan reservasi ini milik pasien yang login dan masih berstatus Menunggu
$cek = mysqli_query($koneksi,
    "SELECT id_reservasi, status FROM tb_reservasi
     WHERE id_reservasi = $id_reservasi
       AND id_pasien = $id_pasien
       AND status = 'Menunggu'
     LIMIT 1"
);

if (mysqli_num_rows($cek) == 0) {
    // Reservasi bukan miliknya atau sudah tidak bisa dibatalkan
    header("Location: reservasi_saya.php?pesan=gagal"); exit;
}

// Update status menjadi Dibatalkan
$sql = "UPDATE tb_reservasi SET status = 'Dibatalkan' WHERE id_reservasi = $id_reservasi";
header("Location: reservasi_saya.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'batal' : 'gagal'));
exit;
?>
