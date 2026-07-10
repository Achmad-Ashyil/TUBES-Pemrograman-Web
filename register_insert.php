<?php
// register_insert.php — Proses penyimpanan registrasi pasien baru
// Dipanggil dari register.php via POST

session_start();
require_once 'config.php';

// Hanya terima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

// Ambil dan bersihkan input
$nama_pasien   = trim($_POST['nama_pasien']    ?? '');
$no_hp         = trim($_POST['no_hp']          ?? '');
$tanggal_lahir = trim($_POST['tanggal_lahir']  ?? '');
$alamat        = trim($_POST['alamat']         ?? '');
$username      = trim($_POST['username']       ?? '');
$password      = trim($_POST['password']       ?? '');
$konfirmasi    = trim($_POST['konfirmasi_pass'] ?? '');

// Validasi tidak ada yang kosong
if (empty($nama_pasien) || empty($no_hp) || empty($tanggal_lahir) ||
    empty($alamat) || empty($username) || empty($password)) {
    header("Location: register.php?error=kosong");
    exit;
}

// Escape untuk keamanan SQL
$nama_aman     = mysqli_real_escape_string($koneksi, $nama_pasien);
$nohp_aman     = mysqli_real_escape_string($koneksi, $no_hp);
$tgl_aman      = mysqli_real_escape_string($koneksi, $tanggal_lahir);
$alamat_aman   = mysqli_real_escape_string($koneksi, $alamat);
$user_aman     = mysqli_real_escape_string($koneksi, $username);
$pass_md5      = md5($password);

// Cek apakah username sudah dipakai
$cek_user = mysqli_query($koneksi, "SELECT id_user FROM tb_users WHERE username = '$user_aman' LIMIT 1");
if (mysqli_num_rows($cek_user) > 0) {
    header("Location: register.php?error=username_ada");
    exit;
}

// Insert ke tb_users dulu (role = pasien)
$sql_user = "INSERT INTO tb_users (username, password, role) 
             VALUES ('$user_aman', '$pass_md5', 'pasien')";

if (!mysqli_query($koneksi, $sql_user)) {
    header("Location: register.php?error=gagal_db");
    exit;
}

// Ambil id_user yang baru saja diinsert
$id_user_baru = mysqli_insert_id($koneksi);

// Insert ke tb_pasien, hubungkan dengan id_user
$sql_pasien = "INSERT INTO tb_pasien (id_user, nama_pasien, no_hp, alamat, tanggal_lahir)
               VALUES ($id_user_baru, '$nama_aman', '$nohp_aman', '$alamat_aman', '$tgl_aman')";

if (!mysqli_query($koneksi, $sql_pasien)) {
    // Kalau insert pasien gagal, hapus user yang sudah dibuat supaya konsisten
    mysqli_query($koneksi, "DELETE FROM tb_users WHERE id_user = $id_user_baru");
    header("Location: register.php?error=gagal_db");
    exit;
}

mysqli_close($koneksi);

// Redirect ke login dengan pesan sukses
header("Location: login.php?sukses=daftar");
exit;
?>
