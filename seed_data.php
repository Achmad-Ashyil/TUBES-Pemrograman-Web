<?php
// seed_data.php — Insert data sampel: dokter dan layanan
// Dijalankan SETELAH seed_admin.php
// Aman dijalankan berkali-kali (INSERT IGNORE / cek duplikat)

require_once 'config.php';

$berhasil = 0;
$lewati   = 0;
$pesan    = [];

// =============================================
// Data Sampel Dokter
// =============================================
$dokter_list = [
    ['drg. Anisa Rahayu',   'Dokter Gigi Umum',    '081234567801'],
    ['drg. Budi Santoso',   'Ortodonti',            '081234567802'],
    ['drg. Clara Dewi',     'Bedah Mulut',          '081234567803'],
    ['drg. Dani Pratama',   'Dokter Gigi Anak',     '081234567804'],
    ['drg. Eka Wulandari',  'Prostodontik',         '081234567805'],
];

foreach ($dokter_list as $dk) {
    $nama = mysqli_real_escape_string($koneksi, $dk[0]);
    $spek = mysqli_real_escape_string($koneksi, $dk[1]);
    $hp   = mysqli_real_escape_string($koneksi, $dk[2]);

    // Cek apakah sudah ada
    $cek = mysqli_query($koneksi, "SELECT id_dokter FROM tb_dokter WHERE nama_dokter = '$nama' LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        $pesan[] = "⏭️ Dokter <strong>$nama</strong> sudah ada, dilewati.";
        $lewati++;
        continue;
    }

    $sql = "INSERT INTO tb_dokter (nama_dokter, spesialisasi, no_hp, foto)
            VALUES ('$nama', '$spek', '$hp', '')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan[] = "✅ Dokter <strong>$nama</strong> berhasil ditambahkan.";
        $berhasil++;
    } else {
        $pesan[] = "❌ Gagal tambah $nama: " . mysqli_error($koneksi);
    }
}

// =============================================
// Data Sampel Layanan
// =============================================
$layanan_list = [
    ['Scaling (Pembersihan Karang Gigi)', 'Prosedur pembersihan plak dan karang gigi menggunakan alat ultrasonic scaler untuk menjaga kebersihan gigi dan gusi.'],
    ['Tambal Gigi (Komposit)',            'Penambalan gigi berlubang menggunakan bahan komposit sewarna gigi untuk hasil estetik yang alami.'],
    ['Cabut Gigi',                        'Ekstraksi gigi yang rusak parah, gigi susu yang belum lepas, atau gigi bungsu bermasalah.'],
    ['Bleaching (Pemutihan Gigi)',         'Prosedur pemutihan gigi profesional menggunakan bahan hydrogen peroxide untuk hasil lebih cerah.'],
    ['Pemasangan Kawat Gigi (Behel)',      'Perawatan ortodonti untuk meratakan susunan gigi yang tidak teratur menggunakan bracket dan kawat.'],
    ['Perawatan Saluran Akar (PSA)',       'Prosedur membersihkan dan mengisi saluran akar gigi yang terinfeksi untuk menyelamatkan gigi dari pencabutan.'],
    ['Veneer Gigi',                       'Pemasangan lapisan tipis porselen atau komposit di permukaan gigi untuk memperbaiki bentuk dan warna gigi.'],
    ['Konsultasi & Pemeriksaan Awal',     'Pemeriksaan kondisi gigi dan mulut secara menyeluruh beserta konsultasi rencana perawatan.'],
];

foreach ($layanan_list as $lv) {
    $nama = mysqli_real_escape_string($koneksi, $lv[0]);
    $desk = mysqli_real_escape_string($koneksi, $lv[1]);

    $cek = mysqli_query($koneksi, "SELECT id_layanan FROM tb_layanan WHERE nama_layanan = '$nama' LIMIT 1");
    if (mysqli_num_rows($cek) > 0) {
        $pesan[] = "⏭️ Layanan <strong>$nama</strong> sudah ada, dilewati.";
        $lewati++;
        continue;
    }

    $sql = "INSERT INTO tb_layanan (nama_layanan, deskripsi) VALUES ('$nama', '$desk')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan[] = "✅ Layanan <strong>$nama</strong> berhasil ditambahkan.";
        $berhasil++;
    } else {
        $pesan[] = "❌ Gagal tambah $nama: " . mysqli_error($koneksi);
    }
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Seed Data — Klinik Gigi</title>
    <style>
        body  { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; background: #f4f7fb; }
        .kotak { background: #fff; border-radius: 12px; padding: 28px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        h2    { color: #1a3c5e; margin-bottom: 6px; }
        p     { margin: 8px 0; font-size: 14px; }
        hr    { border: none; border-top: 1px solid #dee2e6; margin: 16px 0; }
        a     { color: #0e9aa7; font-weight: bold; }
        .ringkas { display: flex; gap: 16px; margin-top: 16px; }
        .angka { background: #d4edda; border-radius: 8px; padding: 10px 16px; font-size: 14px; }
        .angka.lewat { background: #fff3cd; }
    </style>
</head>
<body>
<div class="kotak">
    <h2>🦷 Seed Data Sampel — Klinik Gigi SehatCeria</h2>
    <p style="color:#6c757d;">Menambahkan data dokter dan layanan untuk kebutuhan pengujian.</p>
    <hr>

    <?php foreach ($pesan as $pm): ?>
    <p><?= $pm ?></p>
    <?php endforeach; ?>

    <hr>
    <div class="ringkas">
        <div class="angka">✅ Berhasil: <strong><?= $berhasil ?></strong></div>
        <div class="angka lewat">⏭️ Dilewati: <strong><?= $lewati ?></strong></div>
    </div>

    <div style="margin-top:20px;">
        <a href="login.php">→ Pergi ke Halaman Login</a>
        &nbsp;|&nbsp;
        <a href="admin/dokter.php">→ Lihat Data Dokter</a>
        &nbsp;|&nbsp;
        <a href="admin/layanan.php">→ Lihat Data Layanan</a>
    </div>
</div>
</body>
</html>
