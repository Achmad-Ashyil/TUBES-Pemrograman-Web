<?php
// admin/hasil_tampil.php — Detail hasil pemeriksaan
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

// Bisa query via id_hasil atau id_reservasi
$id_hasil      = intval($_GET['id']           ?? 0);
$id_reservasi  = intval($_GET['id_reservasi'] ?? 0);

if ($id_hasil > 0) {
    $hasil = mysqli_query($koneksi,
        "SELECT h.*, p.nama_pasien, p.no_hp, p.tanggal_lahir, p.alamat,
                d.nama_dokter, d.spesialisasi, l.nama_layanan,
                r.tanggal_reservasi, r.jam_reservasi
         FROM tb_hasil_pemeriksaan h
         JOIN tb_reservasi r ON h.id_reservasi = r.id_reservasi
         JOIN tb_pasien    p ON r.id_pasien    = p.id_pasien
         JOIN tb_dokter    d ON r.id_dokter    = d.id_dokter
         JOIN tb_layanan   l ON r.id_layanan   = l.id_layanan
         WHERE h.id_hasil = $id_hasil LIMIT 1"
    );
} elseif ($id_reservasi > 0) {
    $hasil = mysqli_query($koneksi,
        "SELECT h.*, p.nama_pasien, p.no_hp, p.tanggal_lahir, p.alamat,
                d.nama_dokter, d.spesialisasi, l.nama_layanan,
                r.tanggal_reservasi, r.jam_reservasi
         FROM tb_hasil_pemeriksaan h
         JOIN tb_reservasi r ON h.id_reservasi = r.id_reservasi
         JOIN tb_pasien    p ON r.id_pasien    = p.id_pasien
         JOIN tb_dokter    d ON r.id_dokter    = d.id_dokter
         JOIN tb_layanan   l ON r.id_layanan   = l.id_layanan
         WHERE h.id_reservasi = $id_reservasi LIMIT 1"
    );
} else {
    header("Location: hasil_pemeriksaan.php"); exit;
}

if (mysqli_num_rows($hasil) == 0) { header("Location: hasil_pemeriksaan.php"); exit; }
$h = mysqli_fetch_assoc($hasil);

$judul_halaman = 'Detail Hasil Pemeriksaan';
$halaman_aktif = 'hasil';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Detail Hasil Pemeriksaan</div><div class="breadcrumb">Dashboard / Hasil Pemeriksaan / Detail</div></div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div style="margin-bottom:16px;">
                    <a href="hasil_pemeriksaan.php" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>

                <!-- Kartu Hasil Pemeriksaan -->
                <div class="kartu">
                    <!-- Header cetak -->
                    <div style="text-align:center; border-bottom:2px solid var(--tosca); padding-bottom:16px; margin-bottom:20px;">
                        <div style="font-size:28px; margin-bottom:6px;">🦷</div>
                        <h1 style="font-size:18px; font-weight:700; color:var(--biru-tua);">Klinik Gigi SehatCeria</h1>
                        <p style="font-size:12px; color:var(--teks-abu);">Hasil Pemeriksaan Pasien</p>
                    </div>

                    <!-- Info Pasien & Dokter -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div style="background:var(--abu-muda); border-radius:10px; padding:16px;">
                                <p style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--tosca); margin-bottom:10px;">
                                    <i class="bi bi-person-fill me-1"></i>Data Pasien
                                </p>
                                <table style="font-size:13px; width:100%;">
                                    <tr><td style="color:var(--teks-abu); width:110px;">Nama</td><td>: <strong><?= htmlspecialchars($h['nama_pasien']) ?></strong></td></tr>
                                    <tr><td style="color:var(--teks-abu);">No. HP</td><td>: <?= htmlspecialchars($h['no_hp'] ?: '-') ?></td></tr>
                                    <tr><td style="color:var(--teks-abu);">Tgl. Lahir</td><td>: <?= $h['tanggal_lahir'] ? date('d/m/Y', strtotime($h['tanggal_lahir'])) : '-' ?></td></tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background:var(--abu-muda); border-radius:10px; padding:16px;">
                                <p style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--tosca); margin-bottom:10px;">
                                    <i class="bi bi-calendar-event me-1"></i>Info Kunjungan
                                </p>
                                <table style="font-size:13px; width:100%;">
                                    <tr><td style="color:var(--teks-abu); width:110px;">Dokter</td><td>: <strong>dr. <?= htmlspecialchars($h['nama_dokter']) ?></strong></td></tr>
                                    <tr><td style="color:var(--teks-abu);">Spesialisasi</td><td>: <?= htmlspecialchars($h['spesialisasi']) ?></td></tr>
                                    <tr><td style="color:var(--teks-abu);">Layanan</td><td>: <?= htmlspecialchars($h['nama_layanan']) ?></td></tr>
                                    <tr><td style="color:var(--teks-abu);">Tgl. Reservasi</td><td>: <?= date('d/m/Y', strtotime($h['tanggal_reservasi'])) ?> <?= substr($h['jam_reservasi'],0,5) ?></td></tr>
                                    <tr><td style="color:var(--teks-abu);">Tgl. Periksa</td><td>: <strong><?= date('d/m/Y', strtotime($h['tanggal_periksa'])) ?></strong></td></tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Hasil Pemeriksaan -->
                    <div class="mb-3">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-search me-1"></i>Diagnosa
                        </p>
                        <div style="background:#fff3cd; border-left:4px solid var(--kuning); padding:14px; border-radius:6px; font-size:13.5px;">
                            <?= nl2br(htmlspecialchars($h['diagnosa'])) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-tools me-1"></i>Tindakan
                        </p>
                        <div style="background:#d1ecf1; border-left:4px solid var(--tosca); padding:14px; border-radius:6px; font-size:13.5px;">
                            <?= nl2br(htmlspecialchars($h['tindakan'])) ?>
                        </div>
                    </div>

                    <?php if ($h['catatan_dokter']): ?>
                    <div class="mb-3">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-journal-text me-1"></i>Catatan Dokter
                        </p>
                        <div style="background:var(--abu-muda); border-left:4px solid var(--abu-border); padding:14px; border-radius:6px; font-size:13.5px;">
                            <?= nl2br(htmlspecialchars($h['catatan_dokter'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div style="text-align:right; margin-top:24px; padding-top:16px; border-top:1px solid var(--abu-border);">
                        <p style="font-size:12px; color:var(--teks-abu);">
                            Dokumen dicetak pada <?= date('d F Y, H:i') ?> WIB
                        </p>
                        <button onclick="window.print()" class="btn-biru" style="font-size:12px;">
                            <i class="bi bi-printer-fill"></i> Cetak
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function bukaSidebar() { document.getElementById('sidebar').classList.add('terbuka'); document.getElementById('sidebarOverlay').classList.add('aktif'); }
function tutupSidebar() { document.getElementById('sidebar').classList.remove('terbuka'); document.getElementById('sidebarOverlay').classList.remove('aktif'); }
</script>
</body></html>
