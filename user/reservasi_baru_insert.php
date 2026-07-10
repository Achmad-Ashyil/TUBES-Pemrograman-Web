<?php
// user/reservasi_baru_insert.php — Proses insert reservasi baru oleh pasien
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') { header("Location: ../login.php"); exit; }
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: reservasi_baru.php"); exit; }

$id_pasien        = intval($_SESSION['id_pasien'] ?? 0);
$id_dokter        = intval($_POST['id_dokter']        ?? 0);
$id_layanan       = intval($_POST['id_layanan']       ?? 0);
$tanggal_reservasi = trim($_POST['tanggal_reservasi'] ?? '');
$jam_reservasi    = trim($_POST['jam_reservasi']      ?? '');

// Validasi semua wajib isi
if ($id_pasien == 0 || $id_dokter == 0 || $id_layanan == 0 ||
    empty($tanggal_reservasi) || empty($jam_reservasi)) {
    header("Location: reservasi_baru.php?pesan=kosong"); exit;
}

// Validasi tanggal tidak boleh kurang dari hari ini
if ($tanggal_reservasi <= date('Y-m-d')) {
    header("Location: reservasi_baru.php?pesan=kosong"); exit;
}

// Cegah reservasi dobel: dokter yang sama, tanggal dan jam yang sama
$tgl_aman = mysqli_real_escape_string($koneksi, $tanggal_reservasi);
$jam_aman = mysqli_real_escape_string($koneksi, $jam_reservasi);

$cek_dobel = mysqli_query($koneksi,
    "SELECT id_reservasi FROM tb_reservasi
     WHERE id_dokter = $id_dokter
       AND tanggal_reservasi = '$tgl_aman'
       AND jam_reservasi = '$jam_aman'
       AND status NOT IN ('Dibatalkan')
     LIMIT 1"
);

if (mysqli_num_rows($cek_dobel) > 0) {
    header("Location: reservasi_baru.php?pesan=dobel"); exit;
}

// Insert reservasi dengan status awal Menunggu
$sql = "INSERT INTO tb_reservasi (id_pasien, id_dokter, id_layanan, tanggal_reservasi, jam_reservasi, status)
        VALUES ($id_pasien, $id_dokter, $id_layanan, '$tgl_aman', '$jam_aman', 'Menunggu')";

header("Location: reservasi_baru.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'sukses' : 'gagal'));
exit;
?>
