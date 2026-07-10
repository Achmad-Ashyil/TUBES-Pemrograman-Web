<?php
// admin/layanan.php — Halaman Data Layanan Klinik
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$data_layanan = mysqli_query($koneksi, "SELECT * FROM tb_layanan ORDER BY id_layanan DESC");

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = [
        'tambah' => 'Layanan berhasil ditambahkan!',
        'update' => 'Layanan berhasil diperbarui!',
        'hapus'  => 'Layanan berhasil dihapus!',
        'gagal'  => 'Terjadi kesalahan, coba lagi.',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'gagal') ? 'gagal' : 'sukses';
}

$judul_halaman = 'Data Layanan';
$halaman_aktif = 'layanan';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Data Layanan</div>
            <div class="breadcrumb">Dashboard / Data Layanan</div>
        </div>
        <div class="topbar-kanan"><span style="font-size:12px; color:var(--teks-abu);"><?= date('d F Y') ?></span></div>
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
            <!-- FORM TAMBAH -->
            <div class="col-lg-4">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-plus-circle-fill teks-tosca"></i> Tambah Layanan</div>
                    </div>
                    <form action="layanan_insert.php" method="POST" id="formTambahLayanan">
                        <div class="form-group">
                            <label for="nama_layanan">Nama Layanan <span class="wajib">*</span></label>
                            <input type="text" id="nama_layanan" name="nama_layanan"
                                   class="form-control-klinik"
                                   placeholder="Contoh: Scaling, Tambal Gigi"
                                   maxlength="50" required
                                   oninvalid="this.setCustomValidity('Nama layanan wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi"
                                      class="form-control-klinik"
                                      placeholder="Deskripsi singkat layanan"
                                      rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn-tosca w-100" style="justify-content:center;">
                            <i class="bi bi-plus-circle-fill"></i> Simpan Layanan
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL LAYANAN -->
            <div class="col-lg-8">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-list-ul teks-biru"></i> Daftar Layanan</div>
                        <span style="font-size:12.5px; color:var(--teks-abu);">
                            Total: <strong><?= mysqli_num_rows($data_layanan) ?></strong>
                        </span>
                    </div>
                    <div class="tabel-wrapper">
                        <?php if (mysqli_num_rows($data_layanan) == 0): ?>
                        <div class="pesan-kosong">
                            <span class="kosong-icon">🦷</span>
                            Belum ada data layanan.
                        </div>
                        <?php else: ?>
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($l = mysqli_fetch_assoc($data_layanan)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($l['nama_layanan']) ?></strong></td>
                                    <td style="color:var(--teks-abu); font-size:12.5px;">
                                        <?= htmlspecialchars($l['deskripsi'] ?: '-') ?>
                                    </td>
                                    <td style="text-align:center; white-space:nowrap;">
                                        <a href="layanan_edit.php?id=<?= $l['id_layanan'] ?>"
                                           class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="layanan_hapus.php?id=<?= $l['id_layanan'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin hapus layanan <?= addslashes($l['nama_layanan']) ?>?')">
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
