<?php
// login.php — Halaman login untuk admin dan pasien
session_start();

// Kalau sudah login, langsung redirect sesuai role
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}

// Baca cookie "Ingat Saya" untuk pre-fill username
$username_cookie = "";
if (isset($_COOKIE['ingat_username'])) {
    $username_cookie = htmlspecialchars($_COOKIE['ingat_username']);
}

// Ambil pesan error dari redirect ceklogin.php
$pesan_error = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'salah')    $pesan_error = "Username atau password salah!";
    if ($_GET['error'] == 'kosong')   $pesan_error = "Username dan password wajib diisi!";
}

$pesan_sukses = "";
if (isset($_GET['sukses']) && $_GET['sukses'] == 'daftar') {
    $pesan_sukses = "Registrasi berhasil! Silakan login.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Informasi Administrasi Klinik Gigi — masuk sebagai admin atau pasien.">
    <title>Login — Klinik Gigi SehatCeria</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Kustom -->
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="halaman-auth">
    <div class="kotak-auth">
        <!-- Logo & Judul -->
        <div class="auth-logo">
            <div class="logo-bulat">🦷</div>
            <h1>Klinik Gigi SehatCeria</h1>
            <p>Sistem Informasi Administrasi</p>
        </div>

        <!-- Pesan sukses registrasi -->
        <?php if ($pesan_sukses): ?>
        <div class="pesan-info pesan-sukses mb-3">
            <i class="bi bi-check-circle-fill"></i>
            <?= $pesan_sukses ?>
        </div>
        <?php endif; ?>

        <!-- Pesan error login -->
        <?php if ($pesan_error): ?>
        <div class="pesan-info pesan-gagal mb-3">
            <i class="bi bi-x-circle-fill"></i>
            <?= $pesan_error ?>
        </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="ceklogin.php" method="POST" id="formLogin">
            <!-- Username -->
            <div class="form-group">
                <label for="username">
                    <i class="bi bi-person-fill me-1"></i>Username
                    <span class="wajib">*</span>
                </label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control-klinik"
                       placeholder="Masukkan username"
                       value="<?= $username_cookie ?>"
                       required
                       oninvalid="this.setCustomValidity('Username wajib diisi!')"
                       oninput="this.setCustomValidity('')">
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">
                    <i class="bi bi-lock-fill me-1"></i>Password
                    <span class="wajib">*</span>
                </label>
                <div style="position: relative;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control-klinik"
                           placeholder="Masukkan password"
                           style="padding-right: 42px;"
                           required
                           oninvalid="this.setCustomValidity('Password wajib diisi!')"
                           oninput="this.setCustomValidity('')">
                    <!-- Toggle tampilkan password -->
                    <button type="button"
                            id="btnTogglePass"
                            onclick="togglePassword()"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#6c757d;cursor:pointer;font-size:16px;">
                        <i class="bi bi-eye" id="ikonMata"></i>
                    </button>
                </div>
            </div>

            <!-- Ingat Saya -->
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox"
                       id="ingat_saya"
                       name="ingat_saya"
                       value="1"
                       style="width:16px;height:16px;cursor:pointer;"
                       <?= $username_cookie ? 'checked' : '' ?>>
                <label for="ingat_saya" style="margin:0; font-weight:400; cursor:pointer; color: var(--teks-abu);">
                    Ingat Saya (7 hari)
                </label>
            </div>

            <!-- Tombol Login -->
            <button type="submit" id="btnLogin" class="btn-tosca w-100 mt-2" style="padding: 11px; font-size:14px; justify-content:center;">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk
            </button>
        </form>

        <!-- Link ke Registrasi -->
        <p style="text-align:center; margin-top:20px; font-size:13px; color: var(--teks-abu);">
            Belum punya akun pasien?
            <a href="register.php" style="font-weight:600;">Daftar di sini</a>
        </p>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fungsi toggle tampil/sembunyikan password
function togglePassword() {
    var input = document.getElementById('password');
    var ikon  = document.getElementById('ikonMata');
    if (input.type === 'password') {
        input.type = 'text';
        ikon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        ikon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
