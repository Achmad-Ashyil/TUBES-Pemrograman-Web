<?php
// user/hasil_saya.php — Hasil pemeriksaan milik pasien (read-only)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id_pasien = intval($_SESSION['id_pasien'] ?? 0);

// Ambil hasil pemeriksaan milik pasien ini lewat relasi ke tb_reservasi
$data_hasil = mysqli_query($koneksi,
    "SELECT h.id_hasil, h.diagnosa, h.tindakan, h.catatan_dokter, h.tanggal_periksa,
            d.nama_dokter, d.spesialisasi, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi
     FROM tb_hasil_pemeriksaan h
     JOIN tb_reservasi r ON h.id_reservasi = r.id_reservasi
     JOIN tb_dokter    d ON r.id_dokter    = d.id_dokter
     JOIN tb_layanan   l ON r.id_layanan   = l.id_layanan
     WHERE r.id_pasien = $id_pasien
     ORDER BY h.tanggal_periksa DESC, h.id_hasil DESC"
);

// Detail satu hasil jika di-klik
$detail = null;
$id_detail = intval($_GET['id'] ?? 0);
if ($id_detail > 0) {
    $q = mysqli_query($koneksi,
        "SELECT h.*, d.nama_dokter, d.spesialisasi, l.nama_layanan,
                r.tanggal_reservasi, r.jam_reservasi
         FROM tb_hasil_pemeriksaan h
         JOIN tb_reservasi r ON h.id_reservasi = r.id_reservasi
         JOIN tb_dokter    d ON r.id_dokter    = d.id_dokter
         JOIN tb_layanan   l ON r.id_layanan   = l.id_layanan
         WHERE h.id_hasil = $id_detail AND r.id_pasien = $id_pasien
         LIMIT 1"
    );
    if (mysqli_num_rows($q) > 0) {
        $detail = mysqli_fetch_assoc($q);
    }
}

$judul_halaman = 'Hasil Pemeriksaan Saya';
$halaman_aktif = 'hasil_saya';
include '../includes/header.php';
include '../includes/sidebar_pasien.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Hasil Pemeriksaan Saya</div>
            <div class="breadcrumb">Beranda / Hasil Pemeriksaan</div>
        </div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">

        <?php if ($detail): ?>
        <!-- ==================== MODE DETAIL ==================== -->
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div style="margin-bottom:16px;">
                    <a href="hasil_saya.php" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
                    </a>
                </div>

                <div class="kartu">
                    <!-- Header surat -->
                    <div style="text-align:center; border-bottom:2px solid var(--tosca); padding-bottom:16px; margin-bottom:20px;">
                        <div style="font-size:28px; margin-bottom:6px;">🦷</div>
                        <h1 style="font-size:18px; font-weight:700; color:var(--biru-tua);">Klinik Gigi SehatCeria</h1>
                        <p style="font-size:12px; color:var(--teks-abu);">Hasil Pemeriksaan Pasien</p>
                    </div>

                    <!-- Info Kunjungan -->
                    <div style="background:var(--abu-muda); border-radius:10px; padding:16px; margin-bottom:20px;">
                        <p style="font-size:11px; font-weight:700; text-transform:uppercase; color:var(--tosca); margin-bottom:10px;">
                            <i class="bi bi-calendar-event me-1"></i>Info Kunjungan
                        </p>
                        <div class="row g-2" style="font-size:13.5px;">
                            <div class="col-sm-6">
                                <span style="color:var(--teks-abu);">Dokter:</span>
                                <strong> dr. <?= htmlspecialchars($detail['nama_dokter']) ?></strong>
                                <span style="color:var(--teks-abu); font-size:12px;"> (<?= htmlspecialchars($detail['spesialisasi']) ?>)</span>
                            </div>
                            <div class="col-sm-6">
                                <span style="color:var(--teks-abu);">Layanan:</span>
                                <strong> <?= htmlspecialchars($detail['nama_layanan']) ?></strong>
                            </div>
                            <div class="col-sm-6">
                                <span style="color:var(--teks-abu);">Tgl. Reservasi:</span>
                                <strong> <?= date('d F Y', strtotime($detail['tanggal_reservasi'])) ?>
                                    <?= substr($detail['jam_reservasi'],0,5) ?> WIB</strong>
                            </div>
                            <div class="col-sm-6">
                                <span style="color:var(--teks-abu);">Tgl. Periksa:</span>
                                <strong> <?= date('d F Y', strtotime($detail['tanggal_periksa'])) ?></strong>
                            </div>
                        </div>
                    </div>

                    <!-- Diagnosa -->
                    <div class="mb-4">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-search me-1"></i>Diagnosa
                        </p>
                        <div style="background:#fff3cd; border-left:4px solid var(--kuning); padding:14px; border-radius:6px; font-size:14px; line-height:1.7;">
                            <?= nl2br(htmlspecialchars($detail['diagnosa'])) ?>
                        </div>
                    </div>

                    <!-- Tindakan -->
                    <div class="mb-4">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-tools me-1"></i>Tindakan yang Dilakukan
                        </p>
                        <div style="background:#d1ecf1; border-left:4px solid var(--tosca); padding:14px; border-radius:6px; font-size:14px; line-height:1.7;">
                            <?= nl2br(htmlspecialchars($detail['tindakan'])) ?>
                        </div>
                    </div>

                    <!-- Catatan Dokter -->
                    <?php if ($detail['catatan_dokter']): ?>
                    <div class="mb-4">
                        <p style="font-size:12px; font-weight:700; text-transform:uppercase; color:var(--biru-tua); margin-bottom:8px;">
                            <i class="bi bi-journal-text me-1"></i>Catatan Dokter
                        </p>
                        <div style="background:var(--abu-muda); border-left:4px solid var(--abu-border); padding:14px; border-radius:6px; font-size:14px; line-height:1.7;">
                            <?= nl2br(htmlspecialchars($detail['catatan_dokter'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Catatan read-only -->
                    <div style="background:#fff3cd; border-radius:8px; padding:12px 14px; margin-bottom:16px;">
                        <p style="font-size:12px; color:#856404; margin:0;">
                            <i class="bi bi-lock-fill me-1"></i>
                            Dokumen ini hanya dapat dibaca. Hubungi klinik jika ada pertanyaan.
                        </p>
                    </div>

                    <div style="text-align:right;">
                        <button onclick="window.print()" class="btn-biru" style="font-size:12px;">
                            <i class="bi bi-printer-fill"></i> Cetak
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <?php else: ?>
        <!-- ==================== MODE DAFTAR ==================== -->
        <div class="kartu">
            <div class="kartu-header">
                <div class="kartu-judul">
                    <i class="bi bi-file-earmark-text-fill teks-tosca"></i>
                    Semua Hasil Pemeriksaan
                </div>
                <span style="font-size:12.5px; color:var(--teks-abu);">
                    <?= mysqli_num_rows($data_hasil) ?> rekam medis
                </span>
            </div>

            <?php if (mysqli_num_rows($data_hasil) == 0): ?>
            <div class="pesan-kosong">
                <span class="kosong-icon">🩺</span>
                <p>Belum ada hasil pemeriksaan.</p>
                <p style="font-size:12.5px;">Setelah Anda selesai diperiksa, hasilnya akan muncul di sini.</p>
                <a href="reservasi_baru.php" class="btn-tosca mt-2" style="font-size:12px;">
                    <i class="bi bi-calendar-plus-fill"></i> Buat Reservasi
                </a>
            </div>
            <?php else: ?>
            <div class="tabel-wrapper">
                <table class="tabel-klinik">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Dokter</th>
                            <th>Layanan</th>
                            <th>Tgl. Periksa</th>
                            <th>Diagnosa (ringkas)</th>
                            <th style="text-align:center;">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($h = mysqli_fetch_assoc($data_hasil)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong>dr. <?= htmlspecialchars($h['nama_dokter']) ?></strong>
                                <div style="font-size:11.5px; color:var(--teks-abu);"><?= htmlspecialchars($h['spesialisasi']) ?></div>
                            </td>
                            <td style="font-size:12.5px;"><?= htmlspecialchars($h['nama_layanan']) ?></td>
                            <td style="white-space:nowrap;">
                                <strong><?= date('d/m/Y', strtotime($h['tanggal_periksa'])) ?></strong>
                            </td>
                            <td style="font-size:12.5px; color:var(--teks-abu);">
                                <?= htmlspecialchars(substr($h['diagnosa'], 0, 50)) ?>
                                <?= strlen($h['diagnosa']) > 50 ? '...' : '' ?>
                            </td>
                            <td style="text-align:center;">
                                <a href="hasil_saya.php?id=<?= $h['id_hasil'] ?>"
                                   class="btn btn-info btn-sm">
                                    <i class="bi bi-eye-fill"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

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
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) tutupSidebar();
});
</script>
</body>
</html>
