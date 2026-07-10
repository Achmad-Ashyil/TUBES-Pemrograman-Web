<?php
// user/reservasi_baru.php — Form buat reservasi baru (pasien)
session_start();
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'pasien') { header("Location: ../login.php"); exit; }
require_once '../config.php';

// Ambil data dokter dan layanan untuk dropdown
$data_dokter  = mysqli_query($koneksi, "SELECT id_dokter, nama_dokter, spesialisasi FROM tb_dokter ORDER BY nama_dokter ASC");
$data_layanan = mysqli_query($koneksi, "SELECT id_layanan, nama_layanan, deskripsi FROM tb_layanan ORDER BY nama_layanan ASC");

$pesan = '';
if (isset($_GET['pesan'])) {
    $map = [
        'sukses'  => 'Reservasi berhasil dibuat! Menunggu konfirmasi dari admin.',
        'gagal'   => 'Terjadi kesalahan, coba lagi.',
        'dobel'   => 'Jadwal dokter tersebut sudah penuh pada jam yang dipilih!',
        'kosong'  => 'Semua kolom wajib diisi!',
    ];
    $pesan      = $map[$_GET['pesan']] ?? '';
    $tipe_pesan = ($_GET['pesan'] == 'sukses') ? 'sukses' : 'gagal';
}

$judul_halaman = 'Buat Reservasi Baru';
$halaman_aktif = 'reservasi_baru';
include '../includes/header.php';
include '../includes/sidebar_pasien.php';
?>

<div class="konten-wrapper">
    <div class="topbar">
        <div><button class="btn-toggle-sidebar" onclick="bukaSidebar()"><i class="bi bi-list"></i></button></div>
        <div><div class="judul-halaman">Buat Reservasi Baru</div><div class="breadcrumb">Beranda / Buat Reservasi</div></div>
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

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="kartu">
                    <div class="kartu-header">
                        <div class="kartu-judul"><i class="bi bi-calendar-plus-fill teks-tosca"></i> Form Reservasi</div>
                        <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
                    </div>

                    <!-- Cek dokter dan layanan tersedia -->
                    <?php if (mysqli_num_rows($data_dokter) == 0 || mysqli_num_rows($data_layanan) == 0): ?>
                    <div class="pesan-info pesan-gagal">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Data dokter atau layanan belum tersedia. Hubungi admin klinik.
                    </div>
                    <?php else: ?>
                    <form action="reservasi_baru_insert.php" method="POST" id="formReservasi">

                        <div class="form-group">
                            <label for="id_dokter">Pilih Dokter <span class="wajib">*</span></label>
                            <select id="id_dokter" name="id_dokter" class="form-control-klinik"
                                    required oninvalid="this.setCustomValidity('Pilih dokter terlebih dahulu!')"
                                    oninput="this.setCustomValidity('')">
                                <option value="">-- Pilih Dokter --</option>
                                <?php while ($d = mysqli_fetch_assoc($data_dokter)): ?>
                                <option value="<?= $d['id_dokter'] ?>">
                                    dr. <?= htmlspecialchars($d['nama_dokter']) ?> — <?= htmlspecialchars($d['spesialisasi']) ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="id_layanan">Pilih Layanan <span class="wajib">*</span></label>
                            <select id="id_layanan" name="id_layanan" class="form-control-klinik"
                                    required oninvalid="this.setCustomValidity('Pilih layanan terlebih dahulu!')"
                                    oninput="this.setCustomValidity('')">
                                <option value="">-- Pilih Layanan --</option>
                                <?php while ($l = mysqli_fetch_assoc($data_layanan)): ?>
                                <option value="<?= $l['id_layanan'] ?>">
                                    <?= htmlspecialchars($l['nama_layanan']) ?>
                                    <?= $l['deskripsi'] ? ' — ' . htmlspecialchars(substr($l['deskripsi'], 0, 50)) : '' ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-7">
                                <div class="form-group">
                                    <label for="tanggal_reservasi">Tanggal Kunjungan <span class="wajib">*</span></label>
                                    <input type="date" id="tanggal_reservasi" name="tanggal_reservasi"
                                           class="form-control-klinik"
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                           required
                                           oninvalid="this.setCustomValidity('Tanggal kunjungan wajib diisi!')"
                                           oninput="this.setCustomValidity('')">
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label for="jam_reservasi">Jam Kunjungan <span class="wajib">*</span></label>
                                    <select id="jam_reservasi" name="jam_reservasi" class="form-control-klinik"
                                            required oninvalid="this.setCustomValidity('Pilih jam kunjungan!')"
                                            oninput="this.setCustomValidity('')">
                                        <option value="">-- Pilih Jam --</option>
                                        <?php
                                        // Jam operasional klinik: 08.00 - 17.00, per 30 menit
                                        $jam_mulai = strtotime('08:00');
                                        $jam_selesai = strtotime('17:00');
                                        $interval = 30 * 60; // 30 menit
                                        for ($j = $jam_mulai; $j < $jam_selesai; $j += $interval) {
                                            $jam_str = date('H:i', $j);
                                            echo "<option value=\"$jam_str:00\">$jam_str</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Info tambahan -->
                        <div style="background:var(--abu-muda); border-radius:10px; padding:14px; margin-bottom:16px;">
                            <p style="font-size:12px; color:var(--teks-abu); margin:0;">
                                <i class="bi bi-info-circle-fill me-1" style="color:var(--tosca);"></i>
                                Jam operasional klinik: <strong>08.00 — 17.00 WIB</strong>. 
                                Reservasi akan dikonfirmasi oleh admin dalam 1×24 jam.
                            </p>
                        </div>

                        <button type="submit" class="btn-tosca w-100" style="padding:11px;font-size:14px;justify-content:center;">
                            <i class="bi bi-calendar-check-fill"></i> Buat Reservasi
                        </button>
                    </form>
                    <?php endif; ?>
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
