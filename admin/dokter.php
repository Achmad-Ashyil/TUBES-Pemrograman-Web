<?php
// admin/dokter.php — Halaman utama Data Dokter
// Menampilkan form tambah dan tabel data dokter
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config.php';

// Ambil semua data dokter
$data_dokter = mysqli_query($koneksi, "SELECT * FROM tb_dokter ORDER BY id_dokter DESC");

// Pesan dari proses insert/update/hapus
$pesan = '';
if (isset($_GET['pesan'])) {
    $tipe = $_GET['tipe'] ?? 'sukses';
    $map  = [
        'tambah'   => 'Data dokter berhasil ditambahkan!',
        'update'   => 'Data dokter berhasil diperbarui!',
        'hapus'    => 'Data dokter berhasil dihapus!',
        'foto_err' => 'Upload foto gagal! Pastikan format jpg/jpeg/png dan ukuran < 1MB.',
        'gagal'    => 'Terjadi kesalahan, coba lagi.',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'foto_err' || $_GET['pesan'] == 'gagal') ? 'gagal' : 'sukses';
}

$judul_halaman = 'Data Dokter';
$halaman_aktif = 'dokter';

include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <!-- Topbar -->
    <div class="topbar">
        <div>
            <button class="btn-toggle-sidebar" onclick="bukaSidebar()">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <div>
            <div class="judul-halaman">Data Dokter</div>
            <div class="breadcrumb">Dashboard / Data Dokter</div>
        </div>
        <div class="topbar-kanan">
            <span style="font-size:12px; color: var(--teks-abu);"><?= date('d F Y') ?></span>
        </div>
    </div>

    <div class="halaman-konten">

        <!-- Pesan Notifikasi -->
        <?php if ($pesan): ?>
        <div class="pesan-info pesan-<?= $tipe_pesan ?? 'sukses' ?> mb-3" id="pesanNotif">
            <i class="bi bi-<?= ($tipe_pesan ?? 'sukses') == 'sukses' ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
            <?= $pesan ?>
            <button onclick="document.getElementById('pesanNotif').style.display='none'"
                    style="margin-left:auto; background:none; border:none; font-size:16px; cursor:pointer; color:inherit;">
                ×
            </button>
        </div>
        <?php endif; ?>

        <div class="row g-3">

            <!-- FORM TAMBAH DOKTER -->
            <div class="col-lg-4">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-person-plus-fill teks-tosca"></i>
                            Tambah Dokter Baru
                        </div>
                    </div>
                    <form action="dokter_insert.php" method="POST" enctype="multipart/form-data" id="formTambahDokter">
                        <div class="form-group">
                            <label for="nama_dokter">Nama Dokter <span class="wajib">*</span></label>
                            <input type="text"
                                   id="nama_dokter"
                                   name="nama_dokter"
                                   class="form-control-klinik"
                                   placeholder="Nama lengkap dokter"
                                   maxlength="50"
                                   required
                                   oninvalid="this.setCustomValidity('Nama dokter wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="spesialisasi">Spesialisasi <span class="wajib">*</span></label>
                            <input type="text"
                                   id="spesialisasi"
                                   name="spesialisasi"
                                   class="form-control-klinik"
                                   placeholder="Contoh: Dokter Gigi Umum"
                                   maxlength="50"
                                   required
                                   oninvalid="this.setCustomValidity('Spesialisasi wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>
                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input type="tel"
                                   id="no_hp"
                                   name="no_hp"
                                   class="form-control-klinik"
                                   placeholder="08xxxxxxxxxx"
                                   maxlength="15">
                        </div>
                        <div class="form-group">
                            <label for="foto">Foto Dokter</label>
                            <input type="file"
                                   id="foto"
                                   name="foto"
                                   class="form-control-klinik"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewFoto(this)">
                            <small style="color: var(--teks-abu); font-size:11.5px;">
                                Format: JPG/JPEG/PNG, maks. 1MB
                            </small>
                            <!-- Preview foto -->
                            <div id="previewContainer" style="margin-top:8px; display:none;">
                                <img id="previewImg" src="" alt="Preview"
                                     style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid var(--abu-border);">
                            </div>
                        </div>
                        <button type="submit" class="btn-tosca w-100" style="justify-content:center;">
                            <i class="bi bi-plus-circle-fill"></i>
                            Simpan Data Dokter
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL DATA DOKTER -->
            <div class="col-lg-8">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul">
                            <i class="bi bi-list-ul teks-biru"></i>
                            Daftar Dokter
                        </div>
                        <span style="font-size:12.5px; color: var(--teks-abu);">
                            Total: <strong><?= mysqli_num_rows($data_dokter) ?></strong> dokter
                        </span>
                    </div>
                    <div class="tabel-wrapper">
                        <?php if (mysqli_num_rows($data_dokter) == 0): ?>
                        <div class="pesan-kosong">
                            <span class="kosong-icon">👨‍⚕️</span>
                            Belum ada data dokter. Tambahkan menggunakan form di samping.
                        </div>
                        <?php else: ?>
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th style="width:40px;">#</th>
                                    <th>Foto</th>
                                    <th>Nama Dokter</th>
                                    <th>Spesialisasi</th>
                                    <th>No. HP</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($d = mysqli_fetch_assoc($data_dokter)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if ($d['foto'] && file_exists('../assets/uploads/' . $d['foto'])): ?>
                                        <img src="../assets/uploads/<?= htmlspecialchars($d['foto']) ?>"
                                             alt="Foto" class="foto-kecil">
                                        <?php else: ?>
                                        <div class="foto-placeholder">
                                            <?= strtoupper(substr($d['nama_dokter'], 0, 1)) ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($d['nama_dokter']) ?></strong>
                                    </td>
                                    <td>
                                        <span style="font-size:12.5px; color: var(--teks-abu);">
                                            <?= htmlspecialchars($d['spesialisasi']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($d['no_hp'] ?: '-') ?></td>
                                    <td style="text-align:center; white-space:nowrap;">
                                        <a href="dokter_edit.php?id=<?= $d['id_dokter'] ?>"
                                           class="btn btn-warning btn-sm me-1"
                                           title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="dokter_hapus.php?id=<?= $d['id_dokter'] ?>"
                                           class="btn btn-danger btn-sm"
                                           title="Hapus"
                                           onclick="return confirm('Yakin hapus dokter <?= addslashes($d['nama_dokter']) ?>?')">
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

        </div><!-- /.row -->
    </div><!-- /.halaman-konten -->
</div><!-- /.konten-wrapper -->
</div><!-- /.wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Preview foto sebelum upload
function previewFoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewContainer').style.display = 'block';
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
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) tutupSidebar();
});
</script>
</body>
</html>
