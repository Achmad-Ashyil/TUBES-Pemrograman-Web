<?php
// admin/pasien.php — Halaman Data Pasien
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

// JOIN ke tb_users untuk ambil username (bisa NULL kalau walk-in)
$data_pasien = mysqli_query($koneksi,
    "SELECT p.*, u.username 
     FROM tb_pasien p 
     LEFT JOIN tb_users u ON p.id_user = u.id_user 
     ORDER BY p.id_pasien DESC"
);

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = [
        'tambah' => 'Data pasien berhasil ditambahkan!',
        'update' => 'Data pasien berhasil diperbarui!',
        'hapus'  => 'Data pasien berhasil dihapus!',
        'gagal'  => 'Terjadi kesalahan, coba lagi.',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'gagal') ? 'gagal' : 'sukses';
}

$judul_halaman = 'Data Pasien';
$halaman_aktif = 'pasien';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Data Pasien</div><div class="breadcrumb">Dashboard / Data Pasien</div></div>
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

        <div class="row g-3">
            <!-- FORM TAMBAH PASIEN WALK-IN -->
            <div class="col-lg-4">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-person-plus-fill teks-tosca"></i> Tambah Pasien Walk-in</div>
                    </div>
                    <p style="font-size:12px;color:var(--teks-abu);margin-bottom:14px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Pasien walk-in tidak memiliki akun login. ID User dibiarkan kosong.
                    </p>
                    <form action="pasien_insert.php" method="POST" id="formTambahPasien">
                        <div class="form-group">
                            <label for="nama_pasien">Nama Pasien <span class="wajib">*</span></label>
                            <input type="text" id="nama_pasien" name="nama_pasien"
                                   class="form-control-klinik" placeholder="Nama lengkap" maxlength="50"
                                   required oninvalid="this.setCustomValidity('Nama pasien wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="tel" id="no_hp" name="no_hp"
                                   class="form-control-klinik" placeholder="08xxxxxxxxxx" maxlength="15">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                   class="form-control-klinik">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat"
                                      class="form-control-klinik" rows="2"
                                      placeholder="Alamat lengkap"></textarea>
                        </div>
                        <button type="submit" class="btn-tosca w-100" style="justify-content:center;">
                            <i class="bi bi-person-plus-fill"></i> Simpan Pasien
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL PASIEN -->
            <div class="col-lg-8">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-people-fill teks-biru"></i> Daftar Pasien</div>
                        <span style="font-size:12.5px;color:var(--teks-abu);">
                            Total: <strong><?= mysqli_num_rows($data_pasien) ?></strong> pasien
                        </span>
                    </div>
                    <div class="tabel-wrapper">
                        <?php if (mysqli_num_rows($data_pasien) == 0): ?>
                        <div class="pesan-kosong">
                            <span class="kosong-icon">👥</span>
                            Belum ada data pasien.
                        </div>
                        <?php else: ?>
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Pasien</th>
                                    <th>No. HP</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Status Akun</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($p = mysqli_fetch_assoc($data_pasien)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($p['nama_pasien']) ?></strong>
                                        <?php if ($p['alamat']): ?>
                                        <div style="font-size:11.5px;color:var(--teks-abu);">
                                            <?= htmlspecialchars(substr($p['alamat'], 0, 40)) ?>...
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($p['no_hp'] ?: '-') ?></td>
                                    <td style="white-space:nowrap;">
                                        <?= $p['tanggal_lahir'] ? date('d/m/Y', strtotime($p['tanggal_lahir'])) : '-' ?>
                                    </td>
                                    <td>
                                        <?php if ($p['username']): ?>
                                        <span class="badge-status badge-dikonfirmasi">
                                            <i class="bi bi-person-check-fill"></i>
                                            <?= htmlspecialchars($p['username']) ?>
                                        </span>
                                        <?php else: ?>
                                        <span class="badge-status badge-menunggu">Walk-in</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;white-space:nowrap;">
                                        <a href="pasien_tampil.php?id=<?= $p['id_pasien'] ?>"
                                           class="btn btn-info btn-sm me-1" title="Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="pasien_edit.php?id=<?= $p['id_pasien'] ?>"
                                           class="btn btn-warning btn-sm me-1"><i class="bi bi-pencil-fill"></i></a>
                                        <a href="pasien_hapus.php?id=<?= $p['id_pasien'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin hapus pasien <?= addslashes($p['nama_pasien']) ?>?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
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
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function bukaSidebar() { document.getElementById('sidebar').classList.add('terbuka'); document.getElementById('sidebarOverlay').classList.add('aktif'); }
function tutupSidebar() { document.getElementById('sidebar').classList.remove('terbuka'); document.getElementById('sidebarOverlay').classList.remove('aktif'); }
window.addEventListener('resize', function() { if (window.innerWidth > 768) tutupSidebar(); });
</script>
</body></html>
