<?php
// admin/pasien_tampil.php — Detail lengkap satu pasien (Admin)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: pasien.php"); exit; }

// Ambil data pasien + username jika punya akun
$hasil = mysqli_query($koneksi,
    "SELECT p.*, u.username, u.role
     FROM tb_pasien p
     LEFT JOIN tb_users u ON p.id_user = u.id_user
     WHERE p.id_pasien = $id LIMIT 1"
);
if (mysqli_num_rows($hasil) == 0) { header("Location: pasien.php"); exit; }
$p = mysqli_fetch_assoc($hasil);

// Riwayat reservasi pasien ini
$riwayat = mysqli_query($koneksi,
    "SELECT r.id_reservasi, d.nama_dokter, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi, r.status
     FROM tb_reservasi r
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     WHERE r.id_pasien = $id
     ORDER BY r.tanggal_reservasi DESC
     LIMIT 10"
);

// Statistik ringkas
$total_reservasi = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tb_reservasi WHERE id_pasien = $id"))[0];
$total_selesai   = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tb_reservasi WHERE id_pasien = $id AND status = 'Selesai'"))[0];

$judul_halaman = 'Detail Pasien';
$halaman_aktif = 'pasien';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Detail Pasien</div>
            <div class="breadcrumb">Dashboard / Data Pasien / Detail</div>
        </div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">

        <!-- Tombol Aksi Atas -->
        <div style="margin-bottom:16px; display:flex; gap:8px; flex-wrap:wrap;">
            <a href="pasien.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <a href="pasien_edit.php?id=<?= $id ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-fill me-1"></i>Edit Data
            </a>
            <a href="pasien_hapus.php?id=<?= $id ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus data pasien <?= addslashes($p['nama_pasien']) ?>?')">
                <i class="bi bi-trash-fill me-1"></i>Hapus
            </a>
        </div>

        <div class="row g-3">

            <!-- Kartu Profil Pasien -->
            <div class="col-lg-4">
                <div class="kartu">
                    <!-- Avatar & Nama -->
                    <div style="text-align:center; padding-bottom:20px; border-bottom:1px solid var(--abu-border); margin-bottom:20px;">
                        <div style="width:80px; height:80px; border-radius:50%; background:linear-gradient(135deg, var(--tosca), var(--biru-sedang)); display:flex; align-items:center; justify-content:center; font-size:30px; font-weight:700; color:white; margin:0 auto 14px;">
                            <?= strtoupper(substr($p['nama_pasien'], 0, 1)) ?>
                        </div>
                        <h2 style="font-size:17px; font-weight:700; color:var(--biru-tua); margin-bottom:4px;">
                            <?= htmlspecialchars($p['nama_pasien']) ?>
                        </h2>
                        <?php if ($p['username']): ?>
                        <span class="badge-status badge-dikonfirmasi">
                            <i class="bi bi-person-check-fill me-1"></i>
                            @<?= htmlspecialchars($p['username']) ?>
                        </span>
                        <?php else: ?>
                        <span class="badge-status badge-menunggu">Pasien Walk-in</span>
                        <?php endif; ?>
                    </div>

                    <!-- Data Diri -->
                    <table style="font-size:13.5px; width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="color:var(--teks-abu); padding:6px 0; width:110px;">
                                <i class="bi bi-telephone-fill me-1 teks-tosca"></i>No. HP
                            </td>
                            <td style="padding:6px 0;">: <?= htmlspecialchars($p['no_hp'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td style="color:var(--teks-abu); padding:6px 0;">
                                <i class="bi bi-calendar3 me-1 teks-tosca"></i>Tgl. Lahir
                            </td>
                            <td style="padding:6px 0;">:
                                <?= $p['tanggal_lahir'] ? date('d F Y', strtotime($p['tanggal_lahir'])) : '-' ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="color:var(--teks-abu); padding:6px 0; vertical-align:top;">
                                <i class="bi bi-geo-alt-fill me-1 teks-tosca"></i>Alamat
                            </td>
                            <td style="padding:6px 0;">: <?= nl2br(htmlspecialchars($p['alamat'] ?: '-')) ?></td>
                        </tr>
                        <tr>
                            <td style="color:var(--teks-abu); padding:6px 0;">
                                <i class="bi bi-person-badge me-1 teks-tosca"></i>ID Pasien
                            </td>
                            <td style="padding:6px 0;">: #<?= $p['id_pasien'] ?></td>
                        </tr>
                    </table>

                    <!-- Statistik pasien -->
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div style="background:var(--abu-muda); border-radius:10px; padding:12px; text-align:center;">
                                <div style="font-size:22px; font-weight:700; color:var(--biru-tua);"><?= $total_reservasi ?></div>
                                <div style="font-size:11px; color:var(--teks-abu);">Total Reservasi</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background:#d4edda; border-radius:10px; padding:12px; text-align:center;">
                                <div style="font-size:22px; font-weight:700; color:#155724;"><?= $total_selesai ?></div>
                                <div style="font-size:11px; color:#155724;">Selesai Diperiksa</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Reservasi -->
            <div class="col-lg-8">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-clock-history teks-tosca"></i>
                            Riwayat Reservasi (10 Terakhir)
                        </div>
                        <?php if ($total_reservasi > 10): ?>
                        <span style="font-size:12px; color:var(--teks-abu);">Menampilkan 10 dari <?= $total_reservasi ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (mysqli_num_rows($riwayat) == 0): ?>
                    <div class="pesan-kosong">
                        <span class="kosong-icon">📋</span>
                        <p>Pasien ini belum pernah membuat reservasi.</p>
                    </div>
                    <?php else: ?>
                    <div class="tabel-wrapper">
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Dokter</th>
                                    <th>Layanan</th>
                                    <th>Tanggal & Jam</th>
                                    <th>Status</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($r = mysqli_fetch_assoc($riwayat)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <span style="font-size:12px; color:var(--teks-abu);">dr.</span>
                                        <?= htmlspecialchars($r['nama_dokter']) ?>
                                    </td>
                                    <td style="font-size:12.5px;">
                                        <?= htmlspecialchars($r['nama_layanan']) ?>
                                    </td>
                                    <td style="white-space:nowrap; font-size:12.5px;">
                                        <strong><?= date('d/m/Y', strtotime($r['tanggal_reservasi'])) ?></strong>
                                        <span style="color:var(--teks-abu);"> <?= substr($r['jam_reservasi'],0,5) ?></span>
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
                                    <td style="text-align:center;">
                                        <a href="reservasi_tampil.php?id=<?= $r['id_reservasi'] ?>"
                                           class="btn btn-info btn-sm"
                                           title="Detail Reservasi">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /.row -->
    </div><!-- /.halaman-konten -->
</div><!-- /.konten-wrapper -->
</div><!-- /.wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
