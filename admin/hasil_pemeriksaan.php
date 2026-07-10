<?php
// admin/hasil_pemeriksaan.php — Halaman Input & Daftar Hasil Pemeriksaan
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') { header("Location: ../login.php"); exit; }
require_once '../config.php';

// Reservasi yang bisa diisi hasil (status Dikonfirmasi, belum ada hasil)
$reservasi_siap = mysqli_query($koneksi,
    "SELECT r.id_reservasi, p.nama_pasien, d.nama_dokter, l.nama_layanan,
            r.tanggal_reservasi, r.jam_reservasi
     FROM tb_reservasi r
     JOIN tb_pasien  p ON r.id_pasien  = p.id_pasien
     JOIN tb_dokter  d ON r.id_dokter  = d.id_dokter
     JOIN tb_layanan l ON r.id_layanan = l.id_layanan
     WHERE r.status = 'Dikonfirmasi'
       AND r.id_reservasi NOT IN (SELECT id_reservasi FROM tb_hasil_pemeriksaan)
     ORDER BY r.tanggal_reservasi ASC"
);

// Pre-select reservasi dari link tombol di halaman reservasi
$id_reservasi_terpilih = intval($_GET['id_reservasi'] ?? 0);

// Semua hasil pemeriksaan yang sudah ada
$data_hasil = mysqli_query($koneksi,
    "SELECT h.*, p.nama_pasien, d.nama_dokter, l.nama_layanan, r.tanggal_reservasi
     FROM tb_hasil_pemeriksaan h
     JOIN tb_reservasi r ON h.id_reservasi = r.id_reservasi
     JOIN tb_pasien    p ON r.id_pasien    = p.id_pasien
     JOIN tb_dokter    d ON r.id_dokter    = d.id_dokter
     JOIN tb_layanan   l ON r.id_layanan   = l.id_layanan
     ORDER BY h.id_hasil DESC"
);

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = [
        'tambah' => 'Hasil pemeriksaan berhasil disimpan!',
        'gagal'  => 'Terjadi kesalahan, coba lagi.',
        'sudah_ada' => 'Reservasi ini sudah memiliki hasil pemeriksaan!',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'tambah') ? 'sukses' : 'gagal';
}

$judul_halaman = 'Hasil Pemeriksaan';
$halaman_aktif = 'hasil';
include '../includes/header.php';
include '../includes/sidebar_admin.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Hasil Pemeriksaan</div><div class="breadcrumb">Dashboard / Hasil Pemeriksaan</div></div>
        <div class="topbar-kanan"></div>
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

            <!-- FORM INPUT HASIL -->
            <div class="col-lg-5">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-file-earmark-plus-fill teks-tosca"></i> Isi Hasil Pemeriksaan</div>
                    </div>

                    <?php if (mysqli_num_rows($reservasi_siap) == 0): ?>
                    <div class="pesan-kosong" style="padding:24px;">
                        <span class="kosong-icon">✅</span>
                        <p>Tidak ada reservasi yang perlu diisi hasil pemeriksaan.</p>
                        <p style="font-size:12px;">Konfirmasi reservasi terlebih dahulu dari halaman
                            <a href="reservasi.php">Reservasi</a>.
                        </p>
                    </div>
                    <?php else: ?>
                    <form action="hasil_insert.php" method="POST" id="formHasil">
                        <!-- Pilih Reservasi -->
                        <div class="form-group">
                            <label for="id_reservasi">Pilih Reservasi <span class="wajib">*</span></label>
                            <select id="id_reservasi" name="id_reservasi"
                                    class="form-control-klinik" required
                                    oninvalid="this.setCustomValidity('Pilih reservasi terlebih dahulu!')"
                                    oninput="this.setCustomValidity('')">
                                <option value="">-- Pilih Reservasi Pasien --</option>
                                <?php while ($rv = mysqli_fetch_assoc($reservasi_siap)): ?>
                                <option value="<?= $rv['id_reservasi'] ?>"
                                    <?= ($id_reservasi_terpilih == $rv['id_reservasi']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($rv['nama_pasien']) ?> —
                                    dr. <?= htmlspecialchars($rv['nama_dokter']) ?> |
                                    <?= date('d/m/Y', strtotime($rv['tanggal_reservasi'])) ?>
                                    <?= substr($rv['jam_reservasi'],0,5) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_periksa">Tanggal Periksa <span class="wajib">*</span></label>
                            <input type="date" id="tanggal_periksa" name="tanggal_periksa"
                                   class="form-control-klinik"
                                   value="<?= date('Y-m-d') ?>"
                                   required
                                   oninvalid="this.setCustomValidity('Tanggal periksa wajib diisi!')"
                                   oninput="this.setCustomValidity('')">
                        </div>

                        <div class="form-group">
                            <label for="diagnosa">Diagnosa <span class="wajib">*</span></label>
                            <textarea id="diagnosa" name="diagnosa"
                                      class="form-control-klinik" rows="3"
                                      placeholder="Tuliskan diagnosa dokter..."
                                      required
                                      oninvalid="this.setCustomValidity('Diagnosa wajib diisi!')"
                                      oninput="this.setCustomValidity('')"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="tindakan">Tindakan <span class="wajib">*</span></label>
                            <textarea id="tindakan" name="tindakan"
                                      class="form-control-klinik" rows="3"
                                      placeholder="Tindakan yang dilakukan..."
                                      required
                                      oninvalid="this.setCustomValidity('Tindakan wajib diisi!')"
                                      oninput="this.setCustomValidity('')"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="catatan_dokter">Catatan Dokter</label>
                            <textarea id="catatan_dokter" name="catatan_dokter"
                                      class="form-control-klinik" rows="2"
                                      placeholder="Catatan tambahan (opsional)"></textarea>
                        </div>

                        <button type="submit" class="btn-tosca w-100" style="justify-content:center;">
                            <i class="bi bi-floppy-fill"></i> Simpan Hasil Pemeriksaan
                        </button>
                        <p style="font-size:11.5px;color:var(--teks-abu);margin-top:8px;text-align:center;">
                            * Status reservasi akan otomatis berubah menjadi <strong>Selesai</strong>
                        </p>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TABEL RIWAYAT HASIL -->
            <div class="col-lg-7">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-file-earmark-medical-fill teks-biru"></i> Riwayat Hasil Pemeriksaan</div>
                        <span style="font-size:12.5px;color:var(--teks-abu);"><?= mysqli_num_rows($data_hasil) ?> data</span>
                    </div>
                    <div class="tabel-wrapper">
                        <?php if (mysqli_num_rows($data_hasil) == 0): ?>
                        <div class="pesan-kosong">
                            <span class="kosong-icon">🩺</span>
                            Belum ada hasil pemeriksaan.
                        </div>
                        <?php else: ?>
                        <table class="tabel-klinik">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Tgl. Periksa</th>
                                    <th>Diagnosa</th>
                                    <th style="text-align:center;">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($h = mysqli_fetch_assoc($data_hasil)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><strong><?= htmlspecialchars($h['nama_pasien']) ?></strong></td>
                                    <td style="font-size:12.5px;">dr. <?= htmlspecialchars($h['nama_dokter']) ?></td>
                                    <td style="white-space:nowrap;">
                                        <?= date('d/m/Y', strtotime($h['tanggal_periksa'])) ?>
                                    </td>
                                    <td style="font-size:12.5px;color:var(--teks-abu);">
                                        <?= htmlspecialchars(substr($h['diagnosa'], 0, 40)) ?>...
                                    </td>
                                    <td style="text-align:center;">
                                        <a href="hasil_tampil.php?id=<?= $h['id_hasil'] ?>"
                                           class="btn btn-info btn-sm">
                                            <i class="bi bi-eye-fill"></i>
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
