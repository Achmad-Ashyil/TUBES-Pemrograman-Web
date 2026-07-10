<?php
// user/dashboard.php — Dashboard Pasien
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id_pasien   = $_SESSION['id_pasien'] ?? 0;
$nama_pasien = $_SESSION['nama_pasien'] ?? $_SESSION['username'];

// Reservasi terbaru milik pasien ini (5 terakhir)
$reservasi_terbaru = mysqli_query($koneksi,
    "SELECT r.id_reservasi, d.nama_dokter, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi, r.status
     FROM tb_reservasi r
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     WHERE r.id_pasien = $id_pasien
     ORDER BY r.id_reservasi DESC
     LIMIT 5"
);

// Statistik ringkas milik pasien ini
$total_reservasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi WHERE id_pasien = $id_pasien"))[0];
$total_menunggu  = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi WHERE id_pasien = $id_pasien AND status = 'Menunggu'"))[0];
$total_selesai   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM tb_reservasi WHERE id_pasien = $id_pasien AND status = 'Selesai'"))[0];

$judul_halaman = 'Dashboard Pasien';
$halaman_aktif = 'dashboard';
include '../includes/header.php';
include '../includes/sidebar_pasien.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Dashboard Pasien</div>
            <div class="breadcrumb">Beranda / Dashboard</div>
        </div>
        <div class="topbar-kanan">
            <span style="font-size:12px;color:var(--teks-abu);">
                <i class="bi bi-calendar3 me-1"></i><?= date('l, d F Y') ?>
            </span>
        </div>
    </div>

    <div class="halaman-konten">

        <!-- Sambutan Pasien -->
        <div style="margin-bottom:24px;">
            <h2 style="font-size:20px;font-weight:700;color:var(--biru-tua);margin-bottom:4px;">
                Halo, <?= htmlspecialchars($nama_pasien) ?>! 👋
            </h2>
            <p style="color:var(--teks-abu);font-size:13.5px;margin:0;">
                Selamat datang di portal pasien Klinik Gigi SehatCeria.
            </p>
        </div>

        <!-- Statistik Ringkas Pasien -->
        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="kartu-stat">
                    <div class="stat-icon icon-biru"><i class="bi bi-calendar-check-fill"></i></div>
                    <div>
                        <div class="stat-angka"><?= $total_reservasi ?></div>
                        <div class="stat-label">Total Reservasi</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="kartu-stat">
                    <div class="stat-icon icon-kuning"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="stat-angka"><?= $total_menunggu ?></div>
                        <div class="stat-label">Menunggu Konfirmasi</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="kartu-stat">
                    <div class="stat-icon icon-hijau"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <div class="stat-angka"><?= $total_selesai ?></div>
                        <div class="stat-label">Selesai Diperiksa</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aksi Cepat -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="kartu" style="padding:20px 24px;">
                    <div class="kartu-header" style="margin-bottom:14px;">
                        <div class="kartu-judul"><i class="bi bi-lightning-fill teks-tosca"></i> Aksi Cepat</div>
                    </div>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="reservasi_baru.php" class="btn-tosca">
                            <i class="bi bi-calendar-plus-fill"></i> Buat Reservasi Baru
                        </a>
                        <a href="reservasi_saya.php" class="btn-biru">
                            <i class="bi bi-calendar2-check-fill"></i> Riwayat Reservasi
                        </a>
                        <a href="hasil_saya.php" style="background:linear-gradient(135deg,#6c757d,#495057);color:#fff;border:none;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:all 0.2s;">
                            <i class="bi bi-file-earmark-text-fill"></i> Hasil Pemeriksaan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Reservasi Terbaru -->
        <div class="kartu">
            <div class="kartu-header">
                <div class="kartu-judul"><i class="bi bi-clock-history teks-tosca"></i> Reservasi Terbaru Saya</div>
                <a href="reservasi_saya.php" style="font-size:12.5px;font-weight:600;">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="tabel-wrapper">
                <?php if (mysqli_num_rows($reservasi_terbaru) == 0): ?>
                <div class="pesan-kosong">
                    <span class="kosong-icon">📅</span>
                    <p>Belum ada reservasi. <a href="reservasi_baru.php">Buat reservasi sekarang →</a></p>
                </div>
                <?php else: ?>
                <table class="tabel-klinik">
                    <thead>
                        <tr>
                            <th>Dokter</th>
                            <th>Layanan</th>
                            <th>Tanggal & Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($reservasi_terbaru)): ?>
                        <tr>
                            <td>dr. <?= htmlspecialchars($r['nama_dokter']) ?></td>
                            <td style="font-size:12.5px;"><?= htmlspecialchars($r['nama_layanan']) ?></td>
                            <td style="white-space:nowrap;">
                                <strong><?= date('d/m/Y', strtotime($r['tanggal_reservasi'])) ?></strong>
                                <span style="color:var(--teks-abu);"> <?= substr($r['jam_reservasi'],0,5) ?></span>
                            </td>
                            <td>
                                <?php
                                $s = $r['status'];
                                $kelas = ['Menunggu'=>'badge-menunggu','Dikonfirmasi'=>'badge-dikonfirmasi','Selesai'=>'badge-selesai','Dibatalkan'=>'badge-dibatalkan'][$s] ?? '';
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
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function bukaSidebar() { document.getElementById('sidebar').classList.add('terbuka'); document.getElementById('sidebarOverlay').classList.add('aktif'); }
function tutupSidebar() { document.getElementById('sidebar').classList.remove('terbuka'); document.getElementById('sidebarOverlay').classList.remove('aktif'); }
window.addEventListener('resize', function() { if (window.innerWidth > 768) tutupSidebar(); });
</script>
</body></html>
