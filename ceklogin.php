<?php
// ceklogin.php — Proses autentikasi login
// Dipanggil dari form login.php via POST

session_start();
require_once 'config.php';

// Hanya terima metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$ingat    = isset($_POST['ingat_saya']) ? true : false;

// Validasi input tidak kosong
if (empty($username) || empty($password)) {
    header("Location: login.php?error=kosong");
    exit;
}

// Cari user di database, cocokkan dengan md5 password
$username_aman = mysqli_real_escape_string($koneksi, $username);
$pass_md5      = md5($password);

$sql  = "SELECT id_user, username, role FROM tb_users 
         WHERE username = '$username_aman' AND password = '$pass_md5' LIMIT 1";
$hasil = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($hasil) == 1) {
    $data = mysqli_fetch_assoc($hasil);

    // Simpan session login
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];

    // Kalau role pasien, simpan id_pasien dan nama_pasien di session
    if ($data['role'] == 'pasien') {
        $uid = $data['id_user'];
        // Ambil id_pasien dan nama_pasien dalam satu query
        $q = mysqli_query($koneksi, "SELECT id_pasien, nama_pasien FROM tb_pasien WHERE id_user = $uid LIMIT 1");
        if ($row = mysqli_fetch_assoc($q)) {
            $_SESSION['id_pasien']   = $row['id_pasien'];
            $_SESSION['nama_pasien'] = $row['nama_pasien'];
        }
    }

    // Proses cookie "Ingat Saya"
    if ($ingat) {
        // Simpan username ke cookie selama 7 hari
        setcookie('ingat_username', $username, time() + (7 * 24 * 60 * 60), '/');
    } else {
        // Hapus cookie jika tidak dicentang
        setcookie('ingat_username', '', time() - 3600, '/');
    }

    // Redirect sesuai role
    if ($data['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;

} else {
    // Username/password tidak cocok
    header("Location: login.php?error=salah");
    exit;
}

mysqli_close($koneksi);
?>
