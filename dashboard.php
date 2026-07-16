<?php
/**
 * BookNest - Dashboard Pengguna
 * Menampilkan riwayat pesanan dan profil pengguna
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once 'includes/auth.php';
requireLogin(); // Wajib login

$db   = getDB();
$user = getCurrentUser();

// Ambil semua pesanan milik user ini (dengan JOIN ke buku dan kategori)
$stmt = $db->prepare("
    SELECT o.*, b.title, b.author, b.price AS book_price, c.name AS category_name, b.cover_img
    FROM orders o
    JOIN books b ON o.id_books = b.id_books
    JOIN categories c ON b.id_categories = c.id_categories
    WHERE o.id_users = ?
    ORDER BY o.ordered_at DESC
");
$stmt->execute([$user['id_users']]);
$orders = $stmt->fetchAll();

// Statistik pesanan
$statsStmt = $db->prepare("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS selesai,
        SUM(CASE WHEN status IN ('pending','confirmed','shipped') THEN 1 ELSE 0 END) AS aktif,
        SUM(total_price) AS total_bayar
    FROM orders WHERE id_users = ?
");
$statsStmt->execute([$user['id_users']]);
$stats = $statsStmt->fetch();

// Proses update profil
$profileError   = '';
$profileSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($name)) {
        $profileError = 'Nama tidak boleh kosong!';
    } else {
        $updateStmt = $db->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id_users=?");
        $updateStmt->execute([$name, $phone, $address, $user['id_users']]);
        $_SESSION['user_name'] = $name;
        $profileSuccess = 'Profil berhasil diperbarui!';
        $user = getCurrentUser(); // Refresh data
    }
}

// Proses ubah password
$pwdError   = '';
$pwdSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPwd = $_POST['current_password'] ?? '';
    $newPwd     = $_POST['new_password'] ?? '';
    $confirmPwd = $_POST['confirm_password'] ?? '';

    // Verifikasi password lama
    $stmt2 = $db->prepare("SELECT password FROM users WHERE id_users=?");
    $stmt2->execute([$user['id_users']]);
    $dbHash = $stmt2->fetchColumn();

    if (!password_verify($currentPwd, $dbHash)) {
        $pwdError = 'Password lama tidak sesuai!';
    } elseif (strlen($newPwd) < 6) {
        $pwdError = 'Password baru minimal 6 karakter!';
    } elseif ($newPwd !== $confirmPwd) {
        $pwdError = 'Konfirmasi password tidak cocok!';
    } else {
        $newHash = password_hash($newPwd, PASSWORD_DEFAULT);
        $db->prepare("UPDATE users SET password=? WHERE id_users=?")->execute([$newHash, $user['id_users']]);
        $pwdSuccess = 'Password berhasil diubah!';
    }
}

$pageTitle  = 'Dashboard - BookNest';
$activePage = 'dashboard';

// Emoji kategori
$categoryEmojis = [
    'Fiksi' => '<iconify-icon icon="ph:book-open-text"></iconify-icon>',
    'Non-Fiksi' => '<iconify-icon icon="ph:newspaper"></iconify-icon>',
    'Teknologi' => '<iconify-icon icon="ph:laptop"></iconify-icon>',
    'Pendidikan' => '<iconify-icon icon="ph:graduation-cap"></iconify-icon>',
    'Bisnis' => '<iconify-icon icon="ph:briefcase"></iconify-icon>',
    'Sains' => '<iconify-icon icon="ph:flask"></iconify-icon>'
];
require_once 'includes/header.php';
?>

<div class="container py-5">
    <!-- Page Title -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 style="font-size:1.8rem;font-weight:700;">
                Halo, <?= e($user['name']) ?>! 👋
            </h1>
            <p style="color:var(--text-muted);">Selamat datang di dashboard Anda</p>
        </div>
        <a href="/index.php" class="btn-primary-custom">
        <iconify-icon icon="ph:shopping-bag" class="me-1"></iconify-icon> Belanja Lagi
    </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card purple">
                <div class="stat-icon"><iconify-icon icon="ph:shopping-cart" style="font-size:2rem;"></iconify-icon></div>
                <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                <div class="stat-label">Total Pesanan</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card green">
                <div class="stat-icon"><iconify-icon icon="ph:check-circle" style="font-size:2rem;"></iconify-icon></div>
                <div class="stat-value"><?= $stats['selesai'] ?? 0 ?></div>
                <div class="stat-label">Pesanan Selesai</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card yellow">
                <div class="stat-icon"><iconify-icon icon="ph:clock-countdown" style="font-size:2rem;"></iconify-icon></div>
                <div class="stat-value"><?= $stats['aktif'] ?? 0 ?></div>
                <div class="stat-label">Pesanan Aktif</div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="stat-card red">
                <div class="stat-icon"><iconify-icon icon="ph:money" style="font-size:2rem;"></iconify-icon></div>
                <div class="stat-value" style="font-size:1.2rem;">
                    <?= formatRupiah($stats['total_bayar'] ?? 0) ?>
                </div>
                <div class="stat-label">Total Pembelian</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Riwayat Pesanan -->
        <div class="col-lg-8">
            <div class="table-card">
                <div class="table-card-header">
                    <h2 class="table-card-title"><iconify-icon icon="ph:package" class="me-2"></iconify-icon>Riwayat Pesanan</h2>
                </div>

                <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><iconify-icon icon="ph:mailbox"></iconify-icon></div>
                    <div class="empty-state-title">Belum ada pesanan</div>
                    <p>Yuk, mulai belanja buku favorit kamu!</p>
                    <a href="/index.php" class="btn-primary-custom mt-3">Jelajahi Buku</a>
                </div>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:0.75rem;">
                                        <!-- GAMBAR COVER MUNCUL DI SINI -->
                                        <!-- Coba gunakan jalur relatif ini jika yang sebelumnya tidak muncul -->
                                        <img src="/assets/images/covers/<?= e($order['cover_img'] ?? 'default.jpg') ?>" 
                                        style="width: 45px; height: 60px; object-fit: cover; border-radius: 4px;"
                                        onerror="this.src='/assets/images/covers/default.jpg';">
                                        <div>
                                            <div style="font-weight:600;"><?= e($order['title']) ?></div>
                                            <div style="font-size:0.78rem; color:var(--text-muted);"><?= e($order['author']) ?></div>
                                        </div>
                                    </div>
                                    </div>
                                    </td>
                                    <td><?= $order['quantity'] ?>x</td>
                                    <td><?= formatRupiah($order['total_price']) ?></td>
                                    <td><span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
                                    <td><?= date('d M Y', strtotime($order['ordered_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- Sidebar: Profil & Ubah Password -->
        <div class="col-lg-4">
            <!-- Profil Card -->
            <div class="table-card mb-4">
                <div class="table-card-header">
                    <h2 class="table-card-title"><iconify-icon icon="ph:user" class="me-2"></iconify-icon>Profil Saya</h2>
                </div>
                <div style="padding:1.5rem;">
                    <?php if ($profileError): ?>
                    <div class="alert alert-danger alert-auto-hide mb-3"><?= e($profileError) ?></div>
                    <?php endif; ?>
                    <?php if ($profileSuccess): ?>
                    <div class="alert alert-success alert-auto-hide mb-3"><?= e($profileSuccess) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Nama Lengkap</label>
                            <input type="text" name="name" class="form-input-custom"
                                   value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Email</label>
                            <input type="email" class="form-input-custom"
                                   value="<?= e($user['email']) ?>" disabled
                                   style="opacity:0.6;cursor:not-allowed;">
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Nomor HP</label>
                            <input type="tel" name="phone" class="form-input-custom"
                                   value="<?= e($user['phone'] ?? '') ?>" placeholder="081234567890">
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Alamat</label>
                            <textarea name="address" class="form-input-custom" rows="3"
                                      placeholder="Alamat lengkap Anda"><?= e($user['address'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn-primary-custom w-100" style="justify-content:center;">
                            <iconify-icon icon="ph:check-bold"></iconify-icon> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ubah Password -->
            <div class="table-card">
                <div class="table-card-header">
                    <h2 class="table-card-title"><iconify-icon icon="ph:lock-key" class="me-2"></iconify-icon>Keamanan</h2>
                </div>
                <div style="padding:1.5rem;">
                    <?php if ($pwdError): ?>
                    <div class="alert alert-danger alert-auto-hide mb-3"><?= e($pwdError) ?></div>
                    <?php endif; ?>
                    <?php if ($pwdSuccess): ?>
                    <div class="alert alert-success alert-auto-hide mb-3"><?= e($pwdSuccess) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group-custom">
                            <label class="form-label-custom">Password Lama</label>
                            <input type="password" name="current_password" class="form-input-custom"
                                   placeholder="Masukkan password lama" required>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Password Baru</label>
                            <input type="password" name="new_password" class="form-input-custom"
                                   placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="form-group-custom">
                            <label class="form-label-custom">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="form-input-custom"
                                   placeholder="Ulangi password baru" required>
                        </div>
                        <button type="submit" name="change_password" class="btn-secondary-custom w-100" style="justify-content:center;">
                            <iconify-icon icon="ph:shield-check"></iconify-icon> Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
