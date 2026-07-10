<?php
// logout.php — Menghapus session login
session_start();
session_destroy(); // Hapus semua session

// Cookie "Ingat Saya" sengaja TIDAK dihapus,
// supaya username tetap terisi otomatis di halaman login berikutnya.

header("Location: login.php");
exit;
?>
