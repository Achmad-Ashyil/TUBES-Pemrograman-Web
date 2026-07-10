<?php
// admin/reservasi.php — Halaman Manajemen Reservasi Admin
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

// Filter status (opsional)
$filter_status = $_GET['status'] ?? 'semua';
$where = "";
if ($filter_status !== 'semua') {
    $fs    = mysqli_real_escape_string($koneksi, $filter_status);
    $where = "WHERE r.status = '$fs'";
}

$data_reservasi = mysqli_query($koneksi,
    "SELECT r.*, p.nama_pasien, d.nama_dokter, l.nama_layanan
     FROM tb_reservasi r
     JOIN tb_pasien  p ON r.id_pasien  = p.id_pasien
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     $where
     ORDER BY r.tanggal_reservasi DESC, r.jam_reservasi ASC"
);

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = [
        'konfirmasi' => 'Reservasi berhasil dikonfirmasi!',
        'batal'      => 'Reservasi berhasil dibatalkan!',
        'gagal'      => 'Terjadi kesalahan, coba lagi.',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'gagal') ? 'gagal' : 'sukses';
}

$judul_halaman = 'Manajemen Reservasi';
$halaman_aktif = 'reservasi';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Manajemen Reservasi</div><div class="breadcrumb">Dashboard / Reservasi</div></div>
        <div class="topbar-kanan"><span style="font-size:12px;color:var(--teks-abu);"><?= date('d F Y') ?></span></div>
    </div>

    <div class="halaman-konten">

        <?php if ($pesan): ?>
        <div class="pesan-info pesan-<?= $tipe_pesan ?> mb-3" id="pesanNotif">
            <i class="bi bi-<?= $tipe_pesan == 'sukses' ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
            <?= $pesan ?>
            <button onclick="this.parentElement.style.display='none'" style="margin-left:auto;background:none;border:none;font-size:16px;cursor:pointer;color:inherit;">×</button>
        </div>
        <?php endif; ?>

        <!-- Filter Status -->
        <div class="kartu mb-3" style="padding: 16px 20px;">
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <span style="font-size:13px; font-weight:600; color:var(--biru-tua);">
                    <i class="bi bi-funnel-fill me-1"></i>Filter:
                </span>
                <?php
                $status_list = ['semua' => 'Semua', 'Menunggu' => 'Menunggu', 'Dikonfirmasi' => 'Dikonfirmasi', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'];
                foreach ($status_list as $val => $label):
                    $aktif_filter = ($filter_status == $val) ? 'btn-tosca' : 'btn btn-outline-secondary btn-sm';
                ?>
                <a href="reservasi.php?status=<?= $val ?>"
                   class="<?= $aktif_filter ?>"
                   style="<?= $filter_status == $val ? 'font-size:12px;' : 'font-size:12px;' ?>">
                    <?= $label ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tabel Reservasi -->
        <div class="kartu">
            <div class="kartu-header">
                <div class="kartu-judul">
                    <i class="bi bi-calendar-check-fill teks-tosca"></i>
                    Daftar Reservasi
                    <?php if ($filter_status !== 'semua'): ?>
                    <span class="badge-status badge-<?= strtolower($filter_status) ?> ms-1">
                        <?= $filter_status ?>
                    </span>
                    <?php endif; ?>
                </div>
                <span style="font-size:12.5px;color:var(--teks-abu);">
                    <?= mysqli_num_rows($data_reservasi) ?> data
                </span>
            </div>
            <div class="tabel-wrapper">
                <?php if (mysqli_num_rows($data_reservasi) == 0): ?>
                <div class="pesan-kosong">
                    <span class="kosong-icon">📅</span>
                    Belum ada data reservasi<?= $filter_status !== 'semua' ? " dengan status \"$filter_status\"" : '' ?>.
                </div>
                <?php else: ?>
                <table class="tabel-klinik">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pasien</th>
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
                            <td><strong><?= htmlspecialchars($r['nama_pasien']) ?></strong></td>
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
                            <td style="text-align:center; white-space:nowrap;">
                                <!-- Konfirmasi hanya jika masih Menunggu -->
                                <?php if ($r['status'] == 'Menunggu'): ?>
                                <a href="reservasi_update_status.php?id=<?= $r['id_reservasi'] ?>&aksi=konfirmasi"
                                   class="btn btn-success btn-sm me-1"
                                   onclick="return confirm('Konfirmasi reservasi ini?')">
                                    <i class="bi bi-check-lg"></i>
                                </a>
                                <?php endif; ?>

                                <!-- Batal hanya jika Menunggu atau Dikonfirmasi -->
                                <?php if (in_array($r['status'], ['Menunggu', 'Dikonfirmasi'])): ?>
                                <a href="reservasi_update_status.php?id=<?= $r['id_reservasi'] ?>&aksi=batal"
                                   class="btn btn-danger btn-sm me-1"
                                   onclick="return confirm('Batalkan reservasi ini?')">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                                <?php endif; ?>

                                <!-- Detail/Isi hasil pemeriksaan jika Dikonfirmasi -->
                                <?php if ($r['status'] == 'Dikonfirmasi'): ?>
                                <a href="hasil_pemeriksaan.php?id_reservasi=<?= $r['id_reservasi'] ?>"
                                   class="btn btn-primary btn-sm"
                                   title="Isi Hasil Pemeriksaan">
                                    <i class="bi bi-file-earmark-plus-fill"></i>
                                </a>
                                <?php endif; ?>

                                <?php if ($r['status'] == 'Selesai'): ?>
                                <a href="hasil_tampil.php?id_reservasi=<?= $r['id_reservasi'] ?>"
                                   class="btn btn-info btn-sm"
                                   title="Lihat Hasil">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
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
