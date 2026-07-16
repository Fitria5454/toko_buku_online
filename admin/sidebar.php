<?php
/**
 * BookNest - Admin Sidebar
 * Komponen navigasi sidebar untuk panel admin
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

$adminPage = $adminPage ?? '';
?>

<!-- Script Tema untuk Halaman Admin -->
<script>
    // 1. Terapkan tema saat halaman admin dimuat
    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-mode');
    }

    // 2. Fungsi sakelar khusus untuk admin
    function ubahTemaAdmin() {
        document.body.classList.toggle('light-mode');
        const isLight = document.body.classList.contains('light-mode');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
    }
</script>

<aside class="admin-sidebar">
    <!-- Logo -->
    <div class="admin-sidebar-logo">
        <a href="/admin/index.php" class="text-decoration-none">
            <span><iconify-icon icon="ph:book-open-text"></iconify-icon> BookNest</span>
        </a>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem;">Panel Administrator</div>
    </div>

    <!-- User Info -->
    <div style="padding:0.75rem 1.5rem;border-bottom:1px solid var(--border-light);margin-bottom:0.5rem;">
        <div style="font-size:0.8rem;color:var(--text-muted);">Login sebagai</div>
        <div style="font-size:0.9rem;font-weight:600;color:var(--text-primary);">
            <?= e($_SESSION['user_name'] ?? 'Admin') ?>
        </div>
        <span class="status-badge status-confirmed" style="font-size:0.7rem;">Admin</span>
    </div>

    <!-- Navigation -->
    <span class="admin-sidebar-title">Menu Utama</span>

    <a href="/admin/index.php" class="admin-nav-link <?= $adminPage === 'dashboard' ? 'active' : '' ?>">
        <iconify-icon icon="ph:gauge" class="nav-icon"></iconify-icon>
        Dashboard
    </a>

    <span class="admin-sidebar-title">Manajemen</span>

    <a href="/admin/books.php" class="admin-nav-link <?= $adminPage === 'books' ? 'active' : '' ?>">
        <iconify-icon icon="ph:book-open" class="nav-icon"></iconify-icon>
        Kelola Buku
    </a>

    <a href="/admin/categories.php" class="admin-nav-link <?= $adminPage === 'categories' ? 'active' : '' ?>">
        <iconify-icon icon="ph:squares-four" class="nav-icon"></iconify-icon>
        Kelola Kategori
    </a>

    <a href="/admin/orders.php" class="admin-nav-link <?= $adminPage === 'orders' ? 'active' : '' ?>">
        <iconify-icon icon="ph:shopping-bag" class="nav-icon"></iconify-icon>
        Kelola Pesanan
    </a>

    <a href="/admin/users.php" class="admin-nav-link <?= $adminPage === 'users' ? 'active' : '' ?>">
        <iconify-icon icon="ph:users" class="nav-icon"></iconify-icon>
        Kelola Pengguna
    </a>

    <span class="admin-sidebar-title">Akun</span>

    <!-- Tombol Ubah Tema Admin -->
    <a href="#" class="admin-nav-link" onclick="ubahTemaAdmin(); return false;">
        <iconify-icon icon="ph:palette" class="nav-icon"></iconify-icon>
        Ubah Tema
    </a>

    <a href="/index.php" target="_blank" class="admin-nav-link">
        <iconify-icon icon="ph:storefront" class="nav-icon"></iconify-icon>
        Lihat Toko
    </a>

    <a href="/logout.php" class="admin-nav-link" style="color:var(--danger)!important;"
       onclick="return confirm('Yakin ingin logout?')">
        <iconify-icon icon="ph:sign-out" class="nav-icon"></iconify-icon>
        Logout
    </a>
</aside>