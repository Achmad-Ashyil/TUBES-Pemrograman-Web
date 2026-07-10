<?php
// includes/sidebar_admin.php — Sidebar menu untuk halaman admin
// Variabel $halaman_aktif harus tersedia dari halaman pemanggil
$aktif = $halaman_aktif ?? '';
?>
<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="tutupSidebar()"></div>

<!-- Sidebar Admin -->
<aside class="sidebar" id="sidebar">
    <!-- Brand / Logo -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            <div class="logo-icon">🦷</div>
            <div>
                <div class="brand-nama">Klinik Gigi SehatCeria</div>
                <div class="brand-sub">Panel Administrasi</div>
            </div>
        </div>
    </div>

    <!-- Info User yang Login -->
    <div class="sidebar-profil">
        <div class="avatar"><?= strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)) ?></div>
        <div class="info-user">
            <div class="nama-role">Admin</div>
            <div class="nama-user"><?= htmlspecialchars($_SESSION['username'] ?? '') ?></div>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="dashboard.php" class="<?= $aktif == 'dashboard' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-grid-fill"></i></span>
            Dashboard
        </a>

        <div class="nav-label">Data Master</div>

        <a href="dokter.php" class="<?= $aktif == 'dokter' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-person-badge-fill"></i></span>
            Data Dokter
        </a>

        <a href="pasien.php" class="<?= $aktif == 'pasien' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
            Data Pasien
        </a>

        <a href="layanan.php" class="<?= $aktif == 'layanan' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span>
            Data Layanan
        </a>

        <div class="nav-label">Operasional</div>

        <a href="reservasi.php" class="<?= $aktif == 'reservasi' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-calendar-check-fill"></i></span>
            Reservasi
        </a>

        <a href="hasil_pemeriksaan.php" class="<?= $aktif == 'hasil' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-file-earmark-medical-fill"></i></span>
            Hasil Pemeriksaan
        </a>
    </nav>

    <!-- Tombol Logout -->
    <div class="sidebar-footer">
        <a href="../logout.php" onclick="return confirm('Yakin ingin keluar?')">
            <i class="bi bi-box-arrow-left"></i>
            Logout
        </a>
    </div>
</aside>
