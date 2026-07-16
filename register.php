<?php
/**
 * BookNest - Halaman Registrasi
 * Pendaftaran pengguna baru dengan validasi lengkap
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

// Proses form registrasi (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerUser($_POST);

    if ($result['success']) {
        $success = $result['message'];
        // Auto-redirect ke login setelah 2 detik
        header('refresh:2;url=/login.php');
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Daftar Akun - BookNest';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar akun BookNest gratis dan mulai belanja buku favoritmu.">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:520px;">
        <!-- Logo -->
        <div class="auth-logo">
            <div style="font-size:3rem;">📚</div>
            <div class="auth-logo-text">BookNest</div>
        </div>

        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Bergabung dan nikmati ribuan koleksi buku pilihan</p>

        <!-- Alert Messages -->
        <?php if ($error): ?>
        <div class="alert alert-danger alert-auto-hide mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= e($error) ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= e($success) ?>
            <br><small>Mengalihkan ke halaman login...</small>
        </div>
        <?php endif; ?>

        <!-- Register Form -->
        <form method="POST" action="/register.php" id="registerForm" novalidate>
            <!-- Nama Lengkap -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="name">
                    <i class="bi bi-person me-1"></i> Nama Lengkap
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       class="form-input-custom"
                       placeholder="Nama lengkap Anda"
                       value="<?= e($_POST['name'] ?? '') ?>"
                       required
                       autocomplete="name">
            </div>

            <!-- Email -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="email">
                    <i class="bi bi-envelope me-1"></i> Alamat Email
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

            <!-- No. HP -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="phone">
                    <i class="bi bi-telephone me-1"></i> Nomor HP <span style="color:var(--text-muted)">(opsional)</span>
                </label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       class="form-input-custom"
                       placeholder="081234567890"
                       value="<?= e($_POST['phone'] ?? '') ?>"
                       autocomplete="tel">
            </div>

            <!-- Password -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="password">
                    <i class="bi bi-lock me-1"></i> Password
                </label>
                <div style="position:relative;">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-input-custom"
                           placeholder="Minimal 6 karakter"
                           required
                           autocomplete="new-password"
                           style="padding-right:3rem;">
                    <button type="button" id="togglePwd"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;">
                        <i class="bi bi-eye" id="eyeIcon1"></i>
                    </button>
                </div>
                <!-- Password Strength Bar -->
                <div id="strengthBar" style="height:4px;background:var(--border-light);border-radius:2px;margin-top:0.5rem;overflow:hidden;">
                    <div id="strengthFill" style="height:100%;width:0%;border-radius:2px;transition:all .3s;"></div>
                </div>
                <small id="strengthText" style="color:var(--text-muted);font-size:0.75rem;"></small>
            </div>

            <!-- Konfirmasi Password -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="confirm_password">
                    <i class="bi bi-lock-fill me-1"></i> Konfirmasi Password
                </label>
                <div style="position:relative;">
                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           class="form-input-custom"
                           placeholder="Ulangi password Anda"
                           required
                           autocomplete="new-password"
                           style="padding-right:3rem;">
                    <span id="matchIcon" style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);font-size:1rem;"></span>
                </div>
            </div>

            <button type="submit" class="btn-auth" id="submitBtn">
                <i class="bi bi-person-plus me-2"></i>Buat Akun
            </button>
        </form>

        <div class="auth-footer mt-3">
            Sudah punya akun? <a href="/login.php">Masuk di sini</a>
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
    document.getElementById('togglePwd').addEventListener('click', function() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon1');
        pwd.type = pwd.type === 'password' ? 'text' : 'password';
        icon.className = pwd.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const val = this.value;
        const fill = document.getElementById('strengthFill');
        const text = document.getElementById('strengthText');
        let strength = 0;
        if (val.length >= 6) strength++;
        if (val.length >= 10) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;

        const levels = [
            { pct: 0, color: '', label: '' },
            { pct: 20, color: 'var(--danger)', label: 'Sangat Lemah' },
            { pct: 40, color: 'var(--warning)', label: 'Lemah' },
            { pct: 60, color: 'var(--accent)', label: 'Sedang' },
            { pct: 80, color: 'var(--info)', label: 'Kuat' },
            { pct: 100, color: 'var(--success)', label: 'Sangat Kuat' },
        ];
        const level = levels[strength] || levels[0];
        fill.style.width = level.pct + '%';
        fill.style.background = level.color;
        text.textContent = level.label;
        text.style.color = level.color;
    });

    // Password match indicator
    document.getElementById('confirm_password').addEventListener('input', function() {
        const pwd = document.getElementById('password').value;
        const icon = document.getElementById('matchIcon');
        if (this.value === '') { icon.textContent = ''; return; }
        if (this.value === pwd) {
            icon.innerHTML = '<i class="bi bi-check-circle-fill" style="color:var(--success)"></i>';
        } else {
            icon.innerHTML = '<i class="bi bi-x-circle-fill" style="color:var(--danger)"></i>';
        }
    });

    // Loading state
    document.getElementById('registerForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendaftarkan...';
        btn.disabled = true;
    });
</script>
</body>
</html>
