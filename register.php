<?php
// register.php — Halaman registrasi akun pasien baru
session_start();

// Kalau sudah login, redirect langsung
if (isset($_SESSION['id_user'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit;
}

// Ambil pesan error dari redirect
$pesan_error = "";
if (isset($_GET['error'])) {
    $err = $_GET['error'];
    if ($err == 'username_ada')  $pesan_error = "Username sudah digunakan, pilih username lain!";
    if ($err == 'kosong')        $pesan_error = "Semua kolom wajib diisi!";
    if ($err == 'gagal_db')      $pesan_error = "Terjadi kesalahan saat menyimpan data. Coba lagi.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun pasien baru di Klinik Gigi SehatCeria.">
    <title>Daftar Akun Pasien — Klinik Gigi SehatCeria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <style>
        /* Perpanjang kotak register karena form lebih panjang */
        .kotak-auth { max-width: 500px; }
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }
        @media (max-width: 480px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }
        .garis-pemisah {
            border: none;
            border-top: 1px solid var(--abu-border);
            margin: 20px 0;
        }
        .label-seksi {
            font-size: 11px;
            font-weight: 700;
            color: var(--tosca);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
<div class="halaman-auth" style="padding: 40px 20px;">
    <div class="kotak-auth">
        <!-- Logo -->
        <div class="auth-logo">
            <div class="logo-bulat">🦷</div>
            <h1>Daftar Akun Pasien</h1>
            <p>Klinik Gigi SehatCeria</p>
        </div>

        <!-- Pesan Error -->
        <?php if ($pesan_error): ?>
        <div class="pesan-info pesan-gagal mb-3">
            <i class="bi bi-x-circle-fill"></i>
            <?= $pesan_error ?>
        </div>
        <?php endif; ?>

        <!-- Form Registrasi -->
        <form action="register_insert.php" method="POST" id="formRegister">

            <!-- Seksi: Data Diri -->
            <p class="label-seksi"><i class="bi bi-person me-1"></i>Data Diri</p>

            <div class="form-group">
                <label for="nama_pasien">Nama Lengkap <span class="wajib">*</span></label>
                <input type="text"
                       id="nama_pasien"
                       name="nama_pasien"
                       class="form-control-klinik"
                       placeholder="Nama lengkap"
                       maxlength="50"
                       required
                       oninvalid="this.setCustomValidity('Nama lengkap wajib diisi!')"
                       oninput="this.setCustomValidity('')">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="no_hp">No. HP <span class="wajib">*</span></label>
                    <input type="tel"
                           id="no_hp"
                           name="no_hp"
                           class="form-control-klinik"
                           placeholder="08xxxxxxxxxx"
                           maxlength="15"
                           required
                           oninvalid="this.setCustomValidity('Nomor HP wajib diisi!')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir <span class="wajib">*</span></label>
                    <input type="date"
                           id="tanggal_lahir"
                           name="tanggal_lahir"
                           class="form-control-klinik"
                           required
                           oninvalid="this.setCustomValidity('Tanggal lahir wajib diisi!')"
                           oninput="this.setCustomValidity('')">
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat <span class="wajib">*</span></label>
                <textarea id="alamat"
                          name="alamat"
                          class="form-control-klinik"
                          placeholder="Alamat lengkap"
                          rows="2"
                          required
                          oninvalid="this.setCustomValidity('Alamat wajib diisi!')"
                          oninput="this.setCustomValidity('')"></textarea>
            </div>

            <hr class="garis-pemisah">

            <!-- Seksi: Akun Login -->
            <p class="label-seksi"><i class="bi bi-shield-lock me-1"></i>Data Akun</p>

            <div class="form-group">
                <label for="username">Username <span class="wajib">*</span></label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control-klinik"
                       placeholder="Username unik (maks. 30 karakter)"
                       maxlength="30"
                       required
                       oninvalid="this.setCustomValidity('Username wajib diisi!')"
                       oninput="this.setCustomValidity('')">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="password">Password <span class="wajib">*</span></label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control-klinik"
                           placeholder="Password"
                           required
                           oninvalid="this.setCustomValidity('Password wajib diisi!')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="form-group">
                    <label for="konfirmasi_pass">Konfirmasi Password <span class="wajib">*</span></label>
                    <input type="password"
                           id="konfirmasi_pass"
                           name="konfirmasi_pass"
                           class="form-control-klinik"
                           placeholder="Ulangi password"
                           required
                           oninvalid="this.setCustomValidity('Konfirmasi password wajib diisi!')"
                           oninput="validasiKonfirmasi()">
                </div>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" id="btnDaftar" class="btn-tosca w-100 mt-2" style="padding:11px; font-size:14px; justify-content:center;">
                <i class="bi bi-person-plus-fill"></i>
                Buat Akun
            </button>
        </form>

        <!-- Link ke Login -->
        <p style="text-align:center; margin-top:18px; font-size:13px; color: var(--teks-abu);">
            Sudah punya akun? <a href="login.php" style="font-weight:600;">Login di sini</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Validasi konfirmasi password
function validasiKonfirmasi() {
    var pass    = document.getElementById('password').value;
    var konfirm = document.getElementById('konfirmasi_pass');
    if (konfirm.value !== pass) {
        konfirm.setCustomValidity('Password tidak cocok!');
    } else {
        konfirm.setCustomValidity('');
    }
}
</script>
</body>
</html>
