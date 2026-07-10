<?php
// includes/sidebar_pasien.php — Sidebar menu untuk halaman pasien/user
// Variabel $halaman_aktif harus tersedia dari halaman pemanggil
$aktif = $halaman_aktif ?? '';
$nama_tampil = $_SESSION['nama_pasien'] ?? $_SESSION['username'] ?? 'Pasien';
?>
<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="tutupSidebar()"></div>

<!-- Sidebar Pasien -->
<aside class="sidebar" id="sidebar">
    <!-- Brand / Logo -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            <div class="logo-icon">🦷</div>
            <div>
                <div class="brand-nama">Klinik Gigi SehatCeria</div>
                <div class="brand-sub">Portal Pasien</div>
            </div>
        </div>
    </div>

    <!-- Info Pasien yang Login -->
    <div class="sidebar-profil">
        <div class="avatar"><?= strtoupper(substr($nama_tampil, 0, 1)) ?></div>
        <div class="info-user">
            <div class="nama-role">Pasien</div>
            <div class="nama-user"><?= htmlspecialchars($nama_tampil) ?></div>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="dashboard.php" class="<?= $aktif == 'dashboard' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-house-fill"></i></span>
            Dashboard
        </a>

        <div class="nav-label">Layanan Saya</div>

        <a href="reservasi_baru.php" class="<?= $aktif == 'reservasi_baru' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-calendar-plus-fill"></i></span>
            Buat Reservasi
        </a>

        <a href="reservasi_saya.php" class="<?= $aktif == 'reservasi_saya' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-calendar2-check-fill"></i></span>
            Riwayat Reservasi
        </a>

        <a href="hasil_saya.php" class="<?= $aktif == 'hasil_saya' ? 'aktif' : '' ?>">
            <span class="nav-icon"><i class="bi bi-file-earmark-text-fill"></i></span>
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
