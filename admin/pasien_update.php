<?php
// admin/pasien_update.php
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: pasien.php"); exit; }

$id_pasien     = intval($_POST['id_pasien']     ?? 0);
$nama_pasien   = trim($_POST['nama_pasien']     ?? '');
$no_hp         = trim($_POST['no_hp']           ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir']   ?? '');
$alamat        = trim($_POST['alamat']          ?? '');

if ($id_pasien == 0 || empty($nama_pasien)) { header("Location: pasien.php?pesan=gagal"); exit; }

$nama_aman = mysqli_real_escape_string($koneksi, $nama_pasien);
$nohp_aman = mysqli_real_escape_string($koneksi, $no_hp);
$almt_aman = mysqli_real_escape_string($koneksi, $alamat);
$tgl_sql   = $tanggal_lahir ? "'$tanggal_lahir'" : 'NULL';

$sql = "UPDATE tb_pasien SET nama_pasien='$nama_aman', no_hp='$nohp_aman',
        tanggal_lahir=$tgl_sql, alamat='$almt_aman'
        WHERE id_pasien=$id_pasien";

header("Location: pasien.php?pesan=" . (mysqli_query($koneksi, $sql) ? 'update' : 'gagal'));
exit;
?>
