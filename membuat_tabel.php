<?php
// membuat_tabel.php — Membuat semua tabel db_klinikgigi
// Dijalankan setelah membuat_db.php berhasil

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_klinikgigi";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$berhasil = 0;
$gagal    = 0;
$pesan    = [];

// =============================================
// 1. Tabel tb_users (akun login admin & pasien)
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_users (
    id_user  INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin', 'pasien') NOT NULL DEFAULT 'pasien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_users</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_users gagal: " . mysqli_error($koneksi);
    $gagal++;
}

// =============================================
// 2. Tabel tb_dokter
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_dokter (
    id_dokter    INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter  VARCHAR(50) NOT NULL,
    spesialisasi VARCHAR(50) NOT NULL,
    no_hp        VARCHAR(15),
    foto         VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_dokter</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_dokter gagal: " . mysqli_error($koneksi);
    $gagal++;
}

// =============================================
// 3. Tabel tb_pasien
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_pasien (
    id_pasien     INT AUTO_INCREMENT PRIMARY KEY,
    id_user       INT NULL,
    nama_pasien   VARCHAR(50) NOT NULL,
    no_hp         VARCHAR(15),
    alamat        TEXT,
    tanggal_lahir DATE,
    FOREIGN KEY (id_user) REFERENCES tb_users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_pasien</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_pasien gagal: " . mysqli_error($koneksi);
    $gagal++;
}

// =============================================
// 4. Tabel tb_layanan
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_layanan (
    id_layanan   INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(50) NOT NULL,
    deskripsi    TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_layanan</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_layanan gagal: " . mysqli_error($koneksi);
    $gagal++;
}

// =============================================
// 5. Tabel tb_reservasi
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_reservasi (
    id_reservasi     INT AUTO_INCREMENT PRIMARY KEY,
    id_pasien        INT NOT NULL,
    id_dokter        INT NOT NULL,
    id_layanan       INT NOT NULL,
    tanggal_reservasi DATE NOT NULL,
    jam_reservasi    TIME NOT NULL,
    status           ENUM('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    FOREIGN KEY (id_pasien)  REFERENCES tb_pasien(id_pasien)  ON DELETE CASCADE,
    FOREIGN KEY (id_dokter)  REFERENCES tb_dokter(id_dokter)  ON DELETE CASCADE,
    FOREIGN KEY (id_layanan) REFERENCES tb_layanan(id_layanan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_reservasi</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_reservasi gagal: " . mysqli_error($koneksi);
    $gagal++;
}

// =============================================
// 6. Tabel tb_hasil_pemeriksaan
// =============================================
$sql = "CREATE TABLE IF NOT EXISTS tb_hasil_pemeriksaan (
    id_hasil       INT AUTO_INCREMENT PRIMARY KEY,
    id_reservasi   INT NOT NULL,
    diagnosa       TEXT NOT NULL,
    tindakan       TEXT NOT NULL,
    catatan_dokter TEXT,
    tanggal_periksa DATE NOT NULL,
    FOREIGN KEY (id_reservasi) REFERENCES tb_reservasi(id_reservasi) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8";

if (mysqli_query($koneksi, $sql)) {
    $pesan[] = "✅ Tabel <strong>tb_hasil_pemeriksaan</strong> berhasil dibuat.";
    $berhasil++;
} else {
    $pesan[] = "❌ tb_hasil_pemeriksaan gagal: " . mysqli_error($koneksi);
    $gagal++;
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Membuat Tabel — Klinik Gigi</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        h2   { color: #0d6efd; }
        p    { margin: 8px 0; }
        a    { color: #0d6efd; font-weight: bold; }
    </style>
</head>
<body>
    <h2>🦷 Setup Database Klinik Gigi</h2>
    <p>Hasil pembuatan tabel:</p>
    <?php foreach ($pesan as $p): ?>
        <p><?= $p ?></p>
    <?php endforeach; ?>
    <hr>
    <p>Berhasil: <strong><?= $berhasil ?></strong> tabel | Gagal: <strong><?= $gagal ?></strong></p>
    <?php if ($gagal == 0): ?>
        <p>✅ Semua tabel siap! <a href="seed_admin.php">Lanjut: Buat Akun Admin &rarr;</a></p>
    <?php else: ?>
        <p>⚠️ Ada tabel yang gagal dibuat. Periksa konfigurasi MySQL.</p>
    <?php endif; ?>
</body>
</html>
