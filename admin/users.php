<?php
/**
 * BookNest - Admin: Kelola Pengguna
 * Melihat daftar pengguna dan mengelola akun
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once '../includes/auth.php';
requireAdmin();

$db = getDB();

// =============================================
// PROSES AKSI
// =============================================
$action = $_REQUEST['action'] ?? '';

// Ubah Role User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_role') {
    $id      = (int)($_POST['id'] ?? 0);
    $newRole = $_POST['new_role'] ?? '';
    if ($id > 0 && in_array($newRole, ['admin', 'user']) && $id != $_SESSION['user_id']) {
        $db->prepare("UPDATE users SET role=? WHERE id_users=?")->execute([$newRole, $id]);
        setFlash("Role pengguna berhasil diubah menjadi \"$newRole\".", 'success');
    } else {
        setFlash('Tidak dapat mengubah role akun sendiri atau role tidak valid.', 'danger');
    }
    header('Location: /admin/users.php');
    exit;
}

// Hapus Pengguna
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id === (int)$_SESSION['user_id']) {
        setFlash('Tidak bisa menghapus akun yang sedang aktif!', 'danger');
    } else {
        $db->prepare("DELETE FROM users WHERE id_users=?")->execute([$id]);
        setFlash('Pengguna berhasil dihapus.', 'success');
    }
    header('Location: /admin/users.php');
    exit;
}

// =============================================
// AMBIL DATA
// =============================================
$search = trim($_GET['search'] ?? '');
$sql    = "SELECT u.*, 
                  COUNT(o.id_orders) AS order_count,
                  COALESCE(SUM(o.total_price), 0) AS total_spent
           FROM users u
           LEFT JOIN orders o ON u.id_users = o.id_users
           WHERE 1=1";
$params = [];

if ($search) {
    $sql    .= " AND (u.name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " GROUP BY u.id_users ORDER BY u.created_at DESC";

$stmt  = $db->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$pageTitle = 'Kelola Pengguna - Admin BookNest';
$adminPage = 'users';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <link href="/assets/css/style.css" rel="stylesheet">
    <style>iconify-icon { display:inline-block; vertical-align:-0.15em; }</style>
</head>
<body>
<div class="admin-layout">
    <?php require_once 'sidebar.php'; ?>
    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title"><iconify-icon icon="ph:users" class="me-2"></iconify-icon>Kelola Pengguna</h1>
                <p class="admin-page-subtitle">Daftar semua pengguna terdaftar di BookNest</p>
            </div>
            <div style="text-align:right;">
                <div style="font-size:1.5rem;font-weight:800;color:var(--text-primary);"><?= count($users) ?></div>
                <div style="font-size:0.8rem;color:var(--text-muted);">Total Pengguna</div>
            </div>
        </div>

        <?= getFlashMessage() ?>

        <!-- Search -->
        <form method="GET" class="mb-4">
            <div class="filter-bar" style="padding:1rem 1.5rem;">
                <div class="row g-3 align-items-center">
                    <div class="col-md-9">
                        <div class="search-input-wrapper">
                            <iconify-icon icon="ph:magnifying-glass" class="search-icon"></iconify-icon>
                            <input type="text" name="search" class="search-input"
                                   placeholder="Cari nama atau email..."
                                   value="<?= e($search) ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;padding:0.75rem;">
                            <iconify-icon icon="ph:magnifying-glass"></iconify-icon> Cari
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="table-card">
            <div class="table-card-header">
                <h2 class="table-card-title">Daftar Pengguna</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pengguna</th>
                            <th>Kontak</th>
                            <th>Role</th>
                            <th>Pesanan</th>
                            <th>Total Belanja</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="8" class="text-center" style="padding:3rem;color:var(--text-muted);">
                            Tidak ada pengguna ditemukan
                        </td></tr>
                    <?php else: ?>
                    <?php foreach ($users as $i => $user): 
                        $isMe = ($user['id_users'] == $_SESSION['user_id']);
                    ?>
                        <tr>
                            <td style="color:var(--text-muted);"><?= $i+1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;border-radius:50%;
                                                background:linear-gradient(135deg,var(--primary),var(--secondary));
                                                display:flex;align-items:center;justify-content:center;
                                                font-size:0.9rem;font-weight:700;color:#fff;flex-shrink:0;">
                                        <?= strtoupper(mb_substr($user['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;color:var(--text-primary);">
                                            <?= e($user['name']) ?>
                                            <?php if ($isMe): ?>
                                            <span class="status-badge status-confirmed" style="margin-left:4px;">Anda</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size:0.78rem;color:var(--text-muted);"><?= e($user['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:0.85rem;color:var(--text-muted);">
                                <?= e($user['phone'] ?? '-') ?>
                            </td>
                            <td>
                                <span class="status-badge <?= $user['role'] === 'admin' ? 'status-shipped' : 'status-delivered' ?>">
                                    <?= $user['role'] ?>
                                </span>
                            </td>
                            <td style="font-weight:600;color:var(--text-primary);"><?= $user['order_count'] ?>x</td>
                            <td style="font-weight:700;color:var(--text-primary);"><?= formatRupiah($user['total_spent']) ?></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);">
                                <?= date('d M Y', strtotime($user['created_at'])) ?>
                            </td>
                            <td>
                                <?php if (!$isMe): ?>
                                <div class="d-flex gap-2 flex-wrap">
                                    <!-- Toggle Role -->
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="toggle_role">
                                        <input type="hidden" name="id" value="<?= $user['id_users'] ?>">
                                        <input type="hidden" name="new_role" 
                                               value="<?= $user['role'] === 'admin' ? 'user' : 'admin' ?>">
                                        <button type="submit" class="btn-success-custom"
                                                onclick="return confirm('Ubah role menjadi <?= $user['role'] === 'admin' ? 'user' : 'admin' ?>?')">
                                            <iconify-icon icon="ph:arrows-left-right"></iconify-icon>
                                            <?= $user['role'] === 'admin' ? 'Jadikan User' : 'Jadikan Admin' ?>
                                        </button>
                                    </form>
                                    <!-- Hapus -->
                                     <a href="/admin/users.php?action=delete&id=<?= $user['id_users'] ?>"
                                       class="btn-danger-custom"
                                       data-confirm="Hapus pengguna \"<?= e($user['name']) ?>\"? Semua pesananya juga akan dihapus!">
                                        <iconify-icon icon="ph:trash"></iconify-icon>
                                    </a>
                                </div>
                                <?php else: ?>
                                <span style="font-size:0.8rem;color:var(--text-muted);">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
