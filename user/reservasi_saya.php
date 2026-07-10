<?php
// user/reservasi_saya.php — Riwayat reservasi milik pasien yang login
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id_pasien = intval($_SESSION['id_pasien'] ?? 0);

$data_reservasi = mysqli_query($koneksi,
    "SELECT r.id_reservasi, d.nama_dokter, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi, r.status
     FROM tb_reservasi r
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     WHERE r.id_pasien = $id_pasien
     ORDER BY r.tanggal_reservasi DESC, r.jam_reservasi DESC"
);

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = ['batal' => 'Reservasi berhasil dibatalkan.', 'gagal' => 'Gagal membatalkan reservasi.'];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'batal') ? 'sukses' : 'gagal';
}

$judul_halaman = 'Riwayat Reservasi Saya';
$halaman_aktif = 'reservasi_saya';
include '../includes/header.php';
include '../includes/sidebar_pasien.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Riwayat Reservasi Saya</div><div class="breadcrumb">Beranda / Riwayat Reservasi</div></div>
        <div class="topbar-kanan">
            <a href="reservasi_baru.php" class="btn-tosca" style="font-size:12px;">
                <i class="bi bi-calendar-plus-fill"></i> Buat Baru
            </a>
        </div>
    </div>

    <div class="halaman-konten">

        <?php if ($pesan): ?>
        <div class="pesan-info pesan-<?= $tipe_pesan ?> mb-3" id="pesanNotif">
            <i class="bi bi-<?= $tipe_pesan == 'sukses' ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
            <?= $pesan ?>
            <button onclick="this.parentElement.style.display='none'" style="margin-left:auto;background:none;border:none;font-size:16px;cursor:pointer;color:inherit;">×</button>
        </div>
        <?php endif; ?>

        <div class="kartu">
            <div class="kartu-header">
                <div class="kartu-judul"><i class="bi bi-calendar2-check-fill teks-tosca"></i> Semua Reservasi Saya</div>
                <span style="font-size:12.5px;color:var(--teks-abu);">
                    <?= mysqli_num_rows($data_reservasi) ?> reservasi
                </span>
            </div>
            <div class="tabel-wrapper">
                <?php if (mysqli_num_rows($data_reservasi) == 0): ?>
                <div class="pesan-kosong">
                    <span class="kosong-icon">📅</span>
                    <p>Belum ada reservasi. <a href="reservasi_baru.php">Buat reservasi sekarang →</a></p>
                </div>
                <?php else: ?>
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
                        <?php $no = 1; while ($r = mysqli_fetch_assoc($data_reservasi)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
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
                            <td style="text-align:center;">
                                <!-- Pasien hanya bisa batalkan jika masih Menunggu -->
                                <?php if ($r['status'] == 'Menunggu'): ?>
                                <a href="reservasi_batal.php?id=<?= $r['id_reservasi'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">
                                    <i class="bi bi-x-circle-fill"></i> Batalkan
                                </a>
                                <?php elseif ($r['status'] == 'Selesai'): ?>
                                <a href="hasil_saya.php" class="btn btn-info btn-sm">
                                    <i class="bi bi-file-earmark-text"></i> Lihat Hasil
                                </a>
                                <?php else: ?>
                                <span style="font-size:12px;color:var(--teks-abu);">—</span>
                                <?php endif; ?>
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
