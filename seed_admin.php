<?php
// seed_admin.php — Membuat akun admin default
// Dijalankan SEKALI saat setup. Jangan jalankan ulang jika sudah ada.

require_once 'config.php';

// Cek apakah admin sudah ada
$cek = mysqli_query($koneksi, "SELECT id_user FROM tb_users WHERE username = 'admin' LIMIT 1");

if (mysqli_num_rows($cek) > 0) {
    echo "⚠️ Akun admin sudah ada, tidak perlu dijalankan lagi.<br>";
    echo "<a href='login.php'>Pergi ke Login &rarr;</a>";
    exit;
}

// Data admin default
$username = "admin";
$password = md5("admin123"); // sesuai pola Modul 5
$role     = "admin";

$sql = "INSERT INTO tb_users (username, password, role) 
        VALUES ('$username', '$password', '$role')";

if (mysqli_query($koneksi, $sql)) {
    echo "✅ Akun admin berhasil dibuat!<br>";
    echo "<strong>Username:</strong> admin<br>";
    echo "<strong>Password:</strong> admin123<br><br>";
    echo "<a href='login.php'>Pergi ke Login &rarr;</a>";
} else {
    echo "❌ Gagal membuat akun admin: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
