<?php
// admin/pasien_edit.php — Form edit data pasien
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: pasien.php"); exit; }

$hasil = mysqli_query($koneksi, "SELECT * FROM tb_pasien WHERE id_pasien = $id LIMIT 1");
if (mysqli_num_rows($hasil) == 0) { header("Location: pasien.php"); exit; }
$p = mysqli_fetch_assoc($hasil);

$judul_halaman = 'Edit Pasien';
$halaman_aktif = 'pasien';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>
<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Edit Pasien</div><div class="breadcrumb">Dashboard / Data Pasien / Edit</div></div>
        <div class="topbar-kanan"></div>
    </div>
    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-pencil-square teks-tosca"></i> Edit Data Pasien</div>
                        <a href="pasien.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>
                    <form action="pasien_update.php" method="POST">
                        <input type="hidden" name="id_pasien" value="<?= $p['id_pasien'] ?>">
                        <div class="form-group">
                            <label for="nama_pasien">Nama Pasien <span class="wajib">*</span></label>
                            <input type="text" id="nama_pasien" name="nama_pasien"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($p['nama_pasien']) ?>"
                                   maxlength="50" required
                                   oninvalid="this.setCustomValidity('Nama pasien wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="tel" id="no_hp" name="no_hp"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($p['no_hp']) ?>"
                                   maxlength="15">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                   class="form-control-klinik"
                                   value="<?= $p['tanggal_lahir'] ?>">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat"
                                      class="form-control-klinik" rows="3"><?= htmlspecialchars($p['alamat']) ?></textarea>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-tosca flex-fill" style="justify-content:center;">
                                <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                            </button>
                            <a href="pasien.php" class="btn btn-outline-secondary">Batal</a>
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
