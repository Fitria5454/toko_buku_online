<?php
/**
 * BookNest - Fungsi Autentikasi
 * Menangani login, logout, dan proteksi halaman
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

// Mulai sesi jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Cek apakah pengguna sudah login
 * @return bool
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Cek apakah pengguna adalah admin
 * @return bool
 */
function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Paksa halaman hanya bisa diakses oleh pengguna yang login
 * Redirect ke halaman login jika belum login
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: /login.php?msg=login_required');
        exit;
    }
}

/**
 * Paksa halaman hanya bisa diakses oleh admin
 * Redirect ke halaman utama jika bukan admin
 */
function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /index.php?msg=unauthorized');
        exit;
    }
}

/**
 * Mendapatkan data pengguna yang sedang login
 * @return array|null
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT id_users, name, email, role, phone, address FROM users WHERE id_users = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

/**
 * Proses login pengguna
 * @param string $email
 * @param string $password
 * @return array ['success' => bool, 'message' => string]
 */
function loginUser(string $email, string $password): array {
    // Validasi input
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email dan password harus diisi!'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Format email tidak valid!'];
    }

    $db = getDB();
    $stmt = $db->prepare("SELECT id_users, name, email, password, role FROM users WHERE email = ?");
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    // Verifikasi password menggunakan password_verify (aman terhadap timing attack)
    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Email atau password salah!'];
    }

    // Regenerasi session ID untuk mencegah session fixation
    session_regenerate_id(true);

    // Simpan data user ke session
    $_SESSION['user_id']   = $user['id_users'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role']      = $user['role'];

    return ['success' => true, 'message' => 'Login berhasil!'];
}

/**
 * Proses registrasi pengguna baru
 * @param array $data Data form registrasi
 * @return array ['success' => bool, 'message' => string]
 */
function registerUser(array $data): array {
    $name     = trim($data['name'] ?? '');
    $email    = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';
    $confirm  = $data['confirm_password'] ?? '';
    $phone    = trim($data['phone'] ?? '');

    // Validasi semua field
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Semua field wajib diisi!'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Format email tidak valid!'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password minimal 6 karakter!'];
    }

    if ($password !== $confirm) {
        return ['success' => false, 'message' => 'Konfirmasi password tidak cocok!'];
    }

    $db = getDB();

    // Cek apakah email sudah terdaftar
    $stmt = $db->prepare("SELECT id_users FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email sudah terdaftar! Gunakan email lain.'];
    }

    // Hash password menggunakan bcrypt (PASSWORD_DEFAULT = PASSWORD_BCRYPT)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simpan user baru ke database
    $stmt = $db->prepare(
        "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, 'user', ?)"
    );
    $stmt->execute([$name, $email, $hashedPassword, $phone]);

    return ['success' => true, 'message' => 'Registrasi berhasil! Silakan login.'];
}

/**
 * Logout pengguna
 * Menghapus semua data session
 */
function logoutUser(): void {
    session_unset();
    session_destroy();
    header('Location: /login.php?msg=logged_out');
    exit;
}

/**
 * Sanitasi output untuk mencegah XSS
 * @param string $str
 * @return string
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Format harga ke format Rupiah
 * @param float $price
 * @return string
 */
function formatRupiah(float $price): string {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * Tampilkan pesan flash dari session
 * @return string HTML pesan atau string kosong
 */
function getFlashMessage(): string {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $type = $flash['type'] ?? 'info';
        $msg  = e($flash['message']);
        return "<div class=\"alert alert-{$type} alert-dismissible fade show\" role=\"alert\">
                    {$msg}
                    <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
                </div>";
    }
    return '';
}

/**
 * Set pesan flash ke session
 * @param string $message
 * @param string $type (success|danger|warning|info)
 */
function setFlash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
