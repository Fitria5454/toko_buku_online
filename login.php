<?php
/**
 * BookNest - Halaman Login
 * Autentikasi pengguna dengan validasi password hashing
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once 'includes/auth.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$error   = '';
$success = '';

// Pesan dari query string
$msgMap = [
    'logged_out'     => ['Anda berhasil logout. Sampai jumpa!', 'success'],
    'login_required' => ['Silakan login terlebih dahulu untuk mengakses halaman tersebut.', 'warning'],
];

if (isset($_GET['msg']) && isset($msgMap[$_GET['msg']])) {
    [$success, $type] = $msgMap[$_GET['msg']];
    if ($type === 'warning') { $error = $success; $success = ''; }
}

// Proses form login (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = loginUser($_POST['email'] ?? '', $_POST['password'] ?? '');

    if ($result['success']) {
        // Redirect ke halaman yang diminta sebelumnya, atau beranda
        $redirect = $_SESSION['redirect_after_login'] ?? '/index.php';
        unset($_SESSION['redirect_after_login']);

        // Admin diarahkan ke panel admin
        if (isAdmin()) $redirect = '/admin/index.php';

        header("Location: $redirect");
        exit;
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Login - BookNest';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login ke akun BookNest Anda dan nikmati ribuan pilihan buku.">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <link href="/assets/css/style.css" rel="stylesheet">
    <style>iconify-icon { display:inline-block; vertical-align:-0.15em; }</style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div class="auth-logo">
            <div style="font-size:3rem;"><iconify-icon icon="ph:book-open-text"></iconify-icon></div>
            <div class="auth-logo-text">BookNest</div>
        </div>

        <!-- Title -->
        <h1 class="auth-title">Selamat Datang!</h1>
        <p class="auth-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

        <!-- Alert Messages -->
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible alert-auto-hide mb-3" role="alert">
            <iconify-icon icon="ph:warning-circle" class="me-2"></iconify-icon><?= e($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible alert-auto-hide mb-3" role="alert">
            <iconify-icon icon="ph:check-circle" class="me-2"></iconify-icon><?= e($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="/login.php" id="loginForm" novalidate>
            <div class="form-group-custom">
                <label class="form-label-custom" for="email">
                    <iconify-icon icon="ph:envelope-simple" class="me-1"></iconify-icon> Alamat Email
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-input-custom"
                       placeholder="contoh@email.com"
                       value="<?= e($_POST['email'] ?? '') ?>"
                       required
                       autocomplete="email">
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom" for="password">
                    <iconify-icon icon="ph:lock-simple" class="me-1"></iconify-icon> Password
                </label>
                <div style="position:relative;">
                    <input type="password" 
                           id="password" 
                           name="password"
                           class="form-input-custom"
                           placeholder="Masukkan password Anda"
                           required
                           autocomplete="current-password"
                           style="padding-right:3rem;">
                    <button type="button" 
                            id="togglePassword"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                        <iconify-icon id="eyeIcon" icon="ph:eye"></iconify-icon>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-auth" id="submitBtn">
                <iconify-icon icon="ph:sign-in" class="me-2"></iconify-icon>Masuk
            </button>
        </form>

        <!-- Demo credentials hint -->
        <div class="mt-3 p-3 rounded-3" style="background:rgba(108,99,255,0.08);border:1px solid rgba(108,99,255,0.2);">
            <p style="font-size:0.78rem;color:var(--text-muted);margin:0;text-align:center;">
                <iconify-icon icon="ph:info" class="me-1"></iconify-icon>
                <strong style="color:var(--primary-light);">Demo:</strong>
                Admin: <code style="color:var(--accent);">admin@booknest.com</code> |
                User: <code style="color:var(--accent);">budi@email.com</code><br>
                Password: <code style="color:var(--accent);">password</code>
            </p>
        </div>

        <div class="auth-divider">atau</div>

        <div class="auth-footer">
            Belum punya akun? <a href="/register.php">Daftar sekarang</a>
        </div>
        <div class="auth-footer mt-2">
            <a href="/index.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.setAttribute('icon', 'ph:eye-slash');
        } else {
            pwd.type = 'password';
            icon.setAttribute('icon', 'ph:eye');
        }
    });

    // Loading state on submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        btn.disabled = true;
    });
</script>
</body>
</html>
