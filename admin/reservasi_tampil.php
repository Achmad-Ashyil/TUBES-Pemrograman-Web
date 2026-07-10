<?php
// admin/reservasi_tampil.php — Detail satu reservasi (Admin)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: reservasi.php"); exit; }

$hasil = mysqli_query($koneksi,
    "SELECT r.*, p.nama_pasien, p.no_hp, p.alamat, p.tanggal_lahir,
            d.nama_dokter, d.spesialisasi, l.nama_layanan, l.deskripsi AS deskripsi_layanan
     FROM tb_reservasi r
     JOIN tb_pasien  p ON r.id_pasien  = p.id_pasien
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     WHERE r.id_reservasi = $id LIMIT 1"
);
if (mysqli_num_rows($hasil) == 0) { header("Location: reservasi.php"); exit; }
$r = mysqli_fetch_assoc($hasil);

// Cek apakah sudah ada hasil pemeriksaan
$ada_hasil = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tb_hasil_pemeriksaan WHERE id_reservasi = $id"
))[0];

$judul_halaman = 'Detail Reservasi';
$halaman_aktif = 'reservasi';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Detail Reservasi</div>
            <div class="breadcrumb">Dashboard / Reservasi / Detail</div>
        </div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div style="margin-bottom:16px; display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="reservasi.php" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <?php if ($r['status'] == 'Menunggu'): ?>
                    <a href="reservasi_update_status.php?id=<?= $id ?>&aksi=konfirmasi"
                       class="btn btn-success btn-sm"
                       onclick="return confirm('Konfirmasi reservasi ini?')">
                        <i class="bi bi-check-lg me-1"></i>Konfirmasi
                    </a>
                    <a href="reservasi_update_status.php?id=<?= $id ?>&aksi=batal"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Batalkan reservasi ini?')">
                        <i class="bi bi-x-lg me-1"></i>Batalkan
                    </a>
                    <?php elseif ($r['status'] == 'Dikonfirmasi' && !$ada_hasil): ?>
                    <a href="hasil_pemeriksaan.php?id_reservasi=<?= $id ?>"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-file-earmark-plus-fill me-1"></i>Isi Hasil Pemeriksaan
                    </a>
                    <?php elseif ($r['status'] == 'Selesai'): ?>
                    <a href="hasil_tampil.php?id_reservasi=<?= $id ?>"
                       class="btn btn-info btn-sm">
                        <i class="bi bi-eye-fill me-1"></i>Lihat Hasil
                    </a>
                    <?php endif; ?>
                </div>

                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-calendar-event-fill teks-tosca"></i>
                            Reservasi #<?= $r['id_reservasi'] ?>
                        </div>
                        <?php
                        $s = $r['status'];
                        $kelas = ['Menunggu'=>'badge-menunggu','Dikonfirmasi'=>'badge-dikonfirmasi','Selesai'=>'badge-selesai','Dibatalkan'=>'badge-dibatalkan'][$s] ?? '';
                        ?>
                        <span class="badge-status <?= $kelas ?>"><?= $s ?></span>
                    </div>

                    <div class="row g-3">
                        <!-- Data Pasien -->
                        <div class="col-md-6">
                            <div style="background:var(--abu-muda); border-radius:10px; padding:16px; height:100%;">
                                <p style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--tosca); margin-bottom:10px;">
                                    <i class="bi bi-person-fill me-1"></i>Data Pasien
                                </p>
                                <table style="font-size:13px; width:100%; border-collapse:collapse;">
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0; width:100px;">Nama</td>
                                        <td style="padding:3px 0;">: <strong><?= htmlspecialchars($r['nama_pasien']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">No. HP</td>
                                        <td style="padding:3px 0;">: <?= htmlspecialchars($r['no_hp'] ?: '-') ?></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">Tgl. Lahir</td>
                                        <td style="padding:3px 0;">: <?= $r['tanggal_lahir'] ? date('d/m/Y', strtotime($r['tanggal_lahir'])) : '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0; vertical-align:top;">Alamat</td>
                                        <td style="padding:3px 0;">: <?= htmlspecialchars($r['alamat'] ?: '-') ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Data Kunjungan -->
                        <div class="col-md-6">
                            <div style="background:var(--abu-muda); border-radius:10px; padding:16px; height:100%;">
                                <p style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--tosca); margin-bottom:10px;">
                                    <i class="bi bi-clipboard2-pulse-fill me-1"></i>Detail Kunjungan
                                </p>
                                <table style="font-size:13px; width:100%; border-collapse:collapse;">
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0; width:100px;">Dokter</td>
                                        <td style="padding:3px 0;">: <strong>dr. <?= htmlspecialchars($r['nama_dokter']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">Spesialisasi</td>
                                        <td style="padding:3px 0;">: <?= htmlspecialchars($r['spesialisasi']) ?></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">Layanan</td>
                                        <td style="padding:3px 0;">: <?= htmlspecialchars($r['nama_layanan']) ?></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">Tanggal</td>
                                        <td style="padding:3px 0;">: <strong><?= date('d F Y', strtotime($r['tanggal_reservasi'])) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td style="color:var(--teks-abu); padding:3px 0;">Jam</td>
                                        <td style="padding:3px 0;">: <strong><?= substr($r['jam_reservasi'],0,5) ?> WIB</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <?php if ($ada_hasil): ?>
                    <div class="pesan-info pesan-sukses mt-3">
                        <i class="bi bi-check-circle-fill"></i>
                        Pasien ini sudah memiliki hasil pemeriksaan.
                        <a href="hasil_tampil.php?id_reservasi=<?= $id ?>" style="font-weight:700; margin-left:8px;">
                            Lihat Hasil →
                        </a>
                    </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>
</div>
</div>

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
</script>
</body>
</html>
