<?php
/**
 * BookNest - Header Template
 * Digunakan di semua halaman publik
 * 
 * @var string $pageTitle   Judul halaman
 * @var string $activePage  Nama halaman aktif (untuk nav highlight)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';

$pageTitle  = $pageTitle ?? 'BookNest - Toko Buku Online';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BookNest - Toko buku online terpercaya. Temukan ribuan judul buku dengan harga terbaik.">
    <title><?= e($pageTitle) ?></title>

    <!-- Bootstrap 5 CSS -->
     <!-- Custom CSS -->
    <link href="/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Script Tema Bawaan & Logika Toggle (Anti Cache) -->
<script>
    // 1. Terapkan tema saat halaman pertama kali dimuat
    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-mode');
    }

    // 2. Fungsi sakelar yang dipanggil langsung saat tombol diklik
    function ubahTema() {
        document.body.classList.toggle('light-mode');
        const isLight = document.body.classList.contains('light-mode');
        
        // Simpan ke memori browser
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
        
        // Ubah ikon bulan/matahari
        const icon = document.getElementById('ikonTema');
        if (icon) {
            if (isLight) {
                icon.className = 'bi bi-sun-fill';
                icon.style.color = '#F6C000'; // Warna kuning terang
            } else {
                icon.className = 'bi bi-moon-stars';
                icon.style.color = 'var(--text-primary)'; // Kembali ke warna teks
            }
        }
    }

    // 3. Pastikan ikonnya benar (matahari) jika saat direfresh sedang mode terang
    document.addEventListener('DOMContentLoaded', () => {
        if (document.body.classList.contains('light-mode')) {
            const icon = document.getElementById('ikonTema');
            if (icon) {
                icon.className = 'bi bi-sun-fill';
                icon.style.color = '#F6C000';
            }
        }
    });
</script>

<!-- NAVBAR -->
<nav class="navbar navbar-booknest navbar-expand-lg">
    <div class="container">
        <!-- Brand -->
        <a class="text-decoration-none d-flex align-items-center gap-2" href="/index.php">
            <span style="font-size:1.5rem;">📚</span>
            <span class="navbar-brand-text">BookNest</span>
        </a>

        <!-- Toggle Mobile -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="bi bi-list" style="font-size:1.5rem; color:var(--text-primary);"></i>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link-custom <?= $activePage === 'home' ? 'active' : '' ?>" href="/index.php">
                        <i class="bi bi-house me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom <?= $activePage === 'catalog' ? 'active' : '' ?>" href="/index.php#katalog">
                        <i class="bi bi-grid me-1"></i> Katalog
                    </a>
                </li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link-custom <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="/dashboard.php">
                        <i class="bi bi-person-circle me-1"></i> Pesanan Saya
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link-custom <?= $activePage === 'admin' ? 'active' : '' ?>" href="/admin/index.php">
                        <i class="bi bi-shield-check me-1"></i> Admin
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>
            </ul>

            <!-- Auth Buttons & Theme Toggle -->
            <div class="d-flex align-items-center gap-2">
                
                <!-- TOMBOL MODE TERANG/GELAP -->
                <button onclick="ubahTema()" class="btn btn-link" style="font-size:1.2rem; color:var(--text-primary); text-decoration:none; padding: 0.2rem 0.5rem; margin-right: 0.5rem;">
                    <i class="bi bi-moon-stars" id="ikonTema"></i>
                </button>

                <?php if (isLoggedIn()): ?>
                    <span class="text-secondary small me-2">
                        <i class="bi bi-person-fill me-1"></i><?= e($_SESSION['user_name'] ?? 'User') ?>
                    </span>
                    <a href="/logout.php" class="btn-nav-login nav-link-custom">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="/login.php" class="btn-nav-login nav-link-custom">Masuk</a>
                    <a href="/register.php" class="btn-nav-register nav-link-custom">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<div class="container mt-3">
    <?= getFlashMessage() ?>
</div>