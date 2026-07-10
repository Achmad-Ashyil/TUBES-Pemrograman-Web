<?php
// includes/header.php — HTML head + pembuka body + wrapper
// Di-include di setiap halaman setelah cek session.
// Variabel yang harus tersedia saat include:
//   $judul_halaman (string) — judul yang muncul di topbar & <title>
//   $halaman_aktif (string) — nama menu yang sedang aktif (untuk highlight sidebar)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Administrasi Klinik Gigi SehatCeria.">
    <title><?= htmlspecialchars($judul_halaman ?? 'Klinik Gigi') ?> — Klinik Gigi SehatCeria</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Kustom (path relatif dari folder admin/ atau user/) -->
    <link href="../assets/style.css" rel="stylesheet">
</head>
<body>
<div class="wrapper">
