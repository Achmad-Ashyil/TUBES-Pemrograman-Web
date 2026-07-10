<?php
// admin/pasien_insert.php — Insert pasien walk-in (tanpa akun)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: pasien.php"); exit; }

$nama_pasien   = trim($_POST['nama_pasien']   ?? '');
$no_hp         = trim($_POST['no_hp']         ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
$alamat        = trim($_POST['alamat']        ?? '');

if (empty($nama_pasien)) { header("Location: pasien.php?pesan=gagal"); exit; }

$nama_aman = mysqli_real_escape_string($koneksi, $nama_pasien);
$nohp_aman = mysqli_real_escape_string($koneksi, $no_hp);
$tgl_aman  = mysqli_real_escape_string($koneksi, $tanggal_lahir);
$almt_aman = mysqli_real_escape_string($koneksi, $alamat);

// id_user = NULL karena pasien walk-in tidak punya akun
$tgl_val = $tgl_aman ?: 'NULL';
$sql = "INSERT INTO tb_pasien (id_user, nama_pasien, no_hp, tanggal_lahir, alamat)
        VALUES (NULL, '$nama_aman', '$nohp_aman', " . ($tgl_val == 'NULL' ? 'NULL' : "'$tgl_val'") . ", '$almt_aman')";

header("Location: pasien.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'tambah' : 'gagal'));
exit;
?>
