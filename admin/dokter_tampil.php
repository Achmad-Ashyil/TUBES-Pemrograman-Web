<?php
// admin/dokter_tampil.php — Detail profil satu dokter (Admin)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: dokter.php"); exit; }

$hasil = mysqli_query($koneksi, "SELECT * FROM tb_dokter WHERE id_dokter = $id LIMIT 1");
if (mysqli_num_rows($hasil) == 0) { header("Location: dokter.php"); exit; }
$d = mysqli_fetch_assoc($hasil);

// Hitung jumlah reservasi dokter ini
$total_reservasi = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tb_reservasi WHERE id_dokter = $id"
))[0];
$total_selesai = mysqli_fetch_row(mysqli_query($koneksi,
    "SELECT COUNT(*) FROM tb_reservasi WHERE id_dokter = $id AND status = 'Selesai'"
))[0];

$judul_halaman = 'Detail Dokter';
$halaman_aktif = 'dokter';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Profil Dokter</div>
            <div class="breadcrumb">Dashboard / Data Dokter / Detail</div>
        </div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div style="margin-bottom:16px; display:flex; gap:8px;">
                    <a href="dokter.php" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="dokter_edit.php?id=<?= $id ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-fill me-1"></i>Edit
                    </a>
                </div>

                <div class="kartu">
                    <!-- Profil dokter -->
                    <div style="display:flex; align-items:center; gap:20px; padding-bottom:20px; border-bottom:1px solid var(--abu-border); margin-bottom:20px;">
                        <?php if ($d['foto'] && file_exists('../assets/uploads/' . $d['foto'])): ?>
                        <img src="../assets/uploads/<?= htmlspecialchars($d['foto']) ?>"
                             alt="Foto Dokter"
                             style="width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid var(--tosca); flex-shrink:0;">
                        <?php else: ?>
                        <div style="width:90px; height:90px; border-radius:50%; background:linear-gradient(135deg,var(--tosca),var(--tosca-muda)); display:flex; align-items:center; justify-content:center; font-size:36px; font-weight:700; color:white; border:3px solid var(--tosca); flex-shrink:0;">
                            <?= strtoupper(substr($d['nama_dokter'], 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                        <div>
                            <h2 style="font-size:20px; font-weight:700; color:var(--biru-tua); margin-bottom:4px;">
                                dr. <?= htmlspecialchars($d['nama_dokter']) ?>
                            </h2>
                            <p style="font-size:13.5px; color:var(--tosca); font-weight:600; margin-bottom:6px;">
                                <?= htmlspecialchars($d['spesialisasi']) ?>
                            </p>
                            <?php if ($d['no_hp']): ?>
                            <p style="font-size:13px; color:var(--teks-abu); margin:0;">
                                <i class="bi bi-telephone-fill me-1"></i>
                                <?= htmlspecialchars($d['no_hp']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Statistik Dokter -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="kartu-stat">
                                <div class="stat-icon icon-biru">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </div>
                                <div>
                                    <div class="stat-angka"><?= $total_reservasi ?></div>
                                    <div class="stat-label">Total Reservasi</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="kartu-stat">
                                <div class="stat-icon icon-hijau">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="stat-angka"><?= $total_selesai ?></div>
                                    <div class="stat-label">Pasien Selesai</div>
                                </div>
                            </div>
                        </div>
                    </div>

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
