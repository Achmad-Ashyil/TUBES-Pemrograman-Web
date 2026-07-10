<?php
// admin/dashboard.php — Dashboard utama Admin
session_start();

// Cek session: harus login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config.php';

// Query COUNT untuk statistik ringkas
$total_dokter  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_dokter"))[0];
$total_pasien  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_pasien"))[0];
$total_reservasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi"))[0];
$total_menunggu  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi WHERE status = 'Menunggu'"))[0];
$total_selesai   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi WHERE status = 'Selesai'"))[0];

// 5 reservasi terbaru untuk tabel ringkas
$reservasi_terbaru = mysqli_query($koneksi,
    "SELECT r.id_reservasi, p.nama_pasien, d.nama_dokter, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi, r.status
     FROM tb_reservasi r
     JOIN tb_pasien  p ON r.id_pasien  = p.id_pasien
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     ORDER BY r.id_reservasi DESC
     LIMIT 5"
);

$judul_halaman = 'Dashboard Admin';
$halaman_aktif = 'dashboard';

include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<!-- Area Konten -->
<div class="konten-wrapper">
    <!-- Topbar -->
    <div class="topbar">
        <div>
            <button class="btn-toggle-sidebar" onclick="bukaSidebar()" id="btnToggleSidebar">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <div>
            <div class="judul-halaman"><?= $judul_halaman ?></div>
            <div class="breadcrumb">Beranda / Dashboard</div>
        </div>
        <div class="topbar-kanan">
            <span style="font-size:12px; color: var(--teks-abu);">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('l, d F Y') ?>
            </span>
        </div>
    </div>

    <!-- Konten Halaman -->
    <div class="halaman-konten">

        <!-- Sambutan -->
        <div style="margin-bottom: 24px;">
            <h2 style="font-size:20px; font-weight:700; color: var(--biru-tua); margin-bottom:4px;">
                Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?>! 👋
            </h2>
            <p style="color: var(--teks-abu); font-size:13.5px; margin:0;">
                Berikut ringkasan data Klinik Gigi SehatCeria hari ini.
            </p>
        </div>

        <!-- Kartu Statistik -->
        <div class="row g-3 mb-4">
            <!-- Total Dokter -->
            <div class="col-sm-6 col-xl-3">
                <div class="kartu-stat">
                    <div class="stat-icon icon-biru">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                        <div class="stat-angka"><?= $total_dokter ?></div>
                        <div class="stat-label">Total Dokter</div>
                    </div>
                </div>
            </div>

            <!-- Total Pasien -->
            <div class="col-sm-6 col-xl-3">
                <div class="kartu-stat">
                    <div class="stat-icon icon-tosca">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="stat-angka"><?= $total_pasien ?></div>
                        <div class="stat-label">Total Pasien</div>
                    </div>
                </div>
            </div>

            <!-- Total Reservasi -->
            <div class="col-sm-6 col-xl-3">
                <div class="kartu-stat">
                    <div class="stat-icon icon-kuning">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div>
                        <div class="stat-angka"><?= $total_reservasi ?></div>
                        <div class="stat-label">Total Reservasi</div>
                    </div>
                </div>
            </div>

            <!-- Reservasi Selesai -->
            <div class="col-sm-6 col-xl-3">
                <div class="kartu-stat">
                    <div class="stat-icon icon-hijau">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="stat-angka"><?= $total_selesai ?></div>
                        <div class="stat-label">Reservasi Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris kedua: Reservasi Menunggu + Tabel Terbaru -->
        <div class="row g-3">
            <!-- Info Menunggu -->
            <div class="col-lg-4">
                <div class="kartu h-100">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-hourglass-split teks-kuning"></i>
                            Perlu Dikonfirmasi
                        </div>
                    </div>
                    <div style="text-align:center; padding: 20px 0;">
                        <div style="font-size: 52px; font-weight:700; color: var(--kuning); line-height:1;">
                            <?= $total_menunggu ?>
                        </div>
                        <p style="color: var(--teks-abu); font-size:13px; margin-top:8px;">
                            Reservasi berstatus <strong>Menunggu</strong>
                        </p>
                        <?php if ($total_menunggu > 0): ?>
                        <a href="reservasi.php" class="btn-tosca mt-2" style="font-size:12px;">
                            <i class="bi bi-arrow-right-circle"></i>
                            Lihat Reservasi
                        </a>
                        <?php else: ?>
                        <p style="font-size:12px; color: var(--hijau); font-weight:600;">
                            <i class="bi bi-check-all"></i> Semua sudah dikonfirmasi
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tabel 5 Reservasi Terbaru -->
            <div class="col-lg-8">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-clock-history teks-tosca"></i>
                            Reservasi Terbaru
                        </div>
                        <a href="reservasi.php" style="font-size:12.5px; font-weight:600;">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="tabel-wrapper">
                        <?php if (mysqli_num_rows($reservasi_terbaru) == 0): ?>
                        <div class="pesan-kosong">
                            <span class="kosong-icon">📋</span>
                            Belum ada data reservasi
                        </div>
                        <?php else: ?>
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($r = mysqli_fetch_assoc($reservasi_terbaru)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($r['nama_pasien']) ?></td>
                                    <td>
                                        <span style="font-size:12px; color: var(--teks-abu);">dr.</span>
                                        <?= htmlspecialchars($r['nama_dokter']) ?>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <?= date('d/m/Y', strtotime($r['tanggal_reservasi'])) ?>
                                        <span style="color: var(--teks-abu);">
                                            <?= substr($r['jam_reservasi'], 0, 5) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $s = $r['status'];
                                        $kelas = [
                                            'Menunggu'    => 'badge-menunggu',
                                            'Dikonfirmasi'=> 'badge-dikonfirmasi',
                                            'Selesai'     => 'badge-selesai',
                                            'Dibatalkan'  => 'badge-dibatalkan',
                                        ][$s] ?? '';
                                        ?>
                                        <span class="badge-status <?= $kelas ?>"><?= $s ?></span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.halaman-konten -->
</div><!-- /.konten-wrapper -->
</div><!-- /.wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
function bukaSidebar() {
    document.getElementById('sidebar').classList.add('terbuka');
    document.getElementById('sidebarOverlay').classList.add('aktif');
}
function tutupSidebar() {
    document.getElementById('sidebar').classList.remove('terbuka');
    document.getElementById('sidebarOverlay').classList.remove('aktif');
}
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) tutupSidebar();
});
</script>
</body>
</html>
