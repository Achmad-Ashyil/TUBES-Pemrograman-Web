<?php
// admin/dokter_edit.php — Form edit data dokter
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit;
}
require_once '../config.php';

$id = intval($_GET['id'] ?? 0);
if ($id == 0) { header("Location: dokter.php"); exit; }

// Ambil data dokter yang akan diedit
$hasil = mysqli_query($koneksi, "SELECT * FROM tb_dokter WHERE id_dokter = $id LIMIT 1");
if (mysqli_num_rows($hasil) == 0) { header("Location: dokter.php"); exit; }
$d = mysqli_fetch_assoc($hasil);

$judul_halaman = 'Edit Data Dokter';
$halaman_aktif = 'dokter';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div>
            <div class="judul-halaman">Edit Dokter</div>
            <div class="breadcrumb">Dashboard / Data Dokter / Edit</div>
        </div>
        <div class="topbar-kanan"></div>
    </div>

    <div class="halaman-konten">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-pencil-square teks-tosca"></i>
                            Edit Data Dokter
                        </div>
                        <a href="dokter.php" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>

                    <form action="dokter_update.php" method="POST" enctype="multipart/form-data" id="formEditDokter">
                        <input type="hidden" name="id_dokter" value="<?= $d['id_dokter'] ?>">
                        <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($d['foto']) ?>">

                        <!-- Preview foto saat ini -->
                        <?php if ($d['foto'] && file_exists('../assets/uploads/' . $d['foto'])): ?>
                        <div class="form-group" style="text-align:center;">
                            <img src="../assets/uploads/<?= htmlspecialchars($d['foto']) ?>"
                                 alt="Foto Dokter"
                                 id="previewImg"
                                 style="width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid var(--tosca);">
                        </div>
                        <?php else: ?>
                        <div style="text-align:center; margin-bottom:16px;">
                            <div class="foto-placeholder" style="width:90px; height:90px; font-size:32px; margin:auto;"
                                 id="previewImg">
                                <?= strtoupper(substr($d['nama_dokter'], 0, 1)) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="nama_dokter">Nama Dokter <span class="wajib">*</span></label>
                            <input type="text" id="nama_dokter" name="nama_dokter"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($d['nama_dokter']) ?>"
                                   maxlength="50" required
                                   oninvalid="this.setCustomValidity('Nama dokter wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>

                        <div class="form-group">
                            <label for="spesialisasi">Spesialisasi <span class="wajib">*</span></label>
                            <input type="text" id="spesialisasi" name="spesialisasi"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($d['spesialisasi']) ?>"
                                   maxlength="50" required
                                   oninvalid="this.setCustomValidity('Spesialisasi wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="tel" id="no_hp" name="no_hp"
                                   class="form-control-klinik"
                                   value="<?= htmlspecialchars($d['no_hp']) ?>"
                                   maxlength="15">
                        </div>

                        <div class="form-group">
                            <label for="foto">Ganti Foto <small style="font-weight:400; color:var(--teks-abu);">(kosongkan jika tidak diganti)</small></label>
                            <input type="file" id="foto" name="foto"
                                   class="form-control-klinik"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewFoto(this)">
                            <small style="color: var(--teks-abu); font-size:11.5px;">
                                Format: JPG/JPEG/PNG, maks. 1MB
                            </small>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn-tosca flex-fill" style="justify-content:center;">
                                <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                            </button>
                            <a href="dokter.php" class="btn btn-outline-secondary">Batal</a>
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
function previewFoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('previewImg');
            img.src = e.target.result;
            img.style.cssText = 'width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--tosca);';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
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
