<?php
// admin/layanan_edit.php — Form edit layanan
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: layanan.php"); exit; }

$hasil = mysqli_query($koneksi, "SELECT * FROM tb_layanan WHERE id_layanan = $id LIMIT 1");
if (mysqli_num_rows($hasil) == 0) { header("Location: layanan.php"); exit; }
$l = mysqli_fetch_assoc($hasil);

$judul_halaman = 'Edit Layanan';
$halaman_aktif = 'layanan';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>
<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Edit Layanan</div><div class="breadcrumb">Dashboard / Data Layanan / Edit</div></div>
        <div class="topbar-kanan"></div>
    </div>
    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-pencil-square teks-tosca"></i> Edit Layanan</div>
                        <a href="layanan.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                    <form action="layanan_update.php" method="POST">
                        <input type="hidden" name="id_layanan" value="<?= $l['id_layanan'] ?>">
                        <div class="form-group">
                            <label for="nama_layanan">Nama Layanan <span class="wajib">*</span></label>
                            <input type="text" id="nama_layanan" name="nama_layanan"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($l['nama_layanan']) ?>"
                                   maxlength="50" required
                                   oninvalid="this.setCustomValidity('Nama layanan wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi"
                                      class="form-control-klinik" rows="4"
                                      placeholder="Deskripsi layanan"><?= htmlspecialchars($l['deskripsi']) ?></textarea>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-tosca flex-fill" style="justify-content:center;">
                                <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                            </button>
                            <a href="layanan.php" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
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
