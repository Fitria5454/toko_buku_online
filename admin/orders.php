<?php
/**
 * BookNest - Admin: Kelola Pesanan
 * Melihat semua pesanan dan mengubah status pesanan
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once '../includes/auth.php';
requireAdmin();

$db = getDB();

// =============================================
// UPDATE STATUS PESANAN (POST)
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $validStatuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

    if ($id > 0 && in_array($status, $validStatuses)) {
        $db->prepare("UPDATE orders SET status=? WHERE id_orders=?")->execute([$status, $id]);
        setFlash("Status pesanan #$id berhasil diubah menjadi \"$status\".", 'success');
    } else {
        setFlash('Gagal mengubah status pesanan.', 'danger');
    }
    header('Location: /admin/orders.php');
    exit;
}

// =============================================
// AMBIL DATA PESANAN
// =============================================
$filterStatus = $_GET['status'] ?? '';
$search       = trim($_GET['search'] ?? '');

$sql    = "
    SELECT o.*, u.name AS user_name, u.email AS user_email, u.phone AS user_phone,
           b.title AS book_title, b.author AS book_author, c.name AS category_name
    FROM orders o
    JOIN users u ON o.id_users = u.id_users
    JOIN books b ON o.id_books = b.id_books
    JOIN categories c ON b.id_categories = c.id_categories
    WHERE 1=1
";
$params = [];

if ($filterStatus) {
    $sql    .= " AND o.status = ?";
    $params[] = $filterStatus;
}
if ($search) {
    $sql    .= " AND (u.name LIKE ? OR b.title LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " ORDER BY o.ordered_at DESC";

$stmt   = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Hitung per status
$statusCounts = $db->query("SELECT status, COUNT(*) AS c FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle = 'Kelola Pesanan - Admin BookNest';
$adminPage = 'orders';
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
                <h1 class="admin-page-title"><iconify-icon icon="ph:shopping-cart" class="me-2"></iconify-icon>Kelola Pesanan</h1>
                <p class="admin-page-subtitle">Monitor dan perbarui status pesanan pelanggan</p>
            </div>
        </div>

        <?= getFlashMessage() ?>

        <!-- Filter Status Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="/admin/orders.php"
               class="btn-<?= !$filterStatus ? 'primary' : 'secondary' ?>-custom"
               style="padding:0.4rem 1rem;font-size:0.85rem;">
                Semua (<?= array_sum($statusCounts) ?>)
            </a>
            <?php
            $statusInfo = [
                'pending'=>'<iconify-icon icon="ph:clock-countdown" class="me-1"></iconify-icon> Menunggu',
                'confirmed'=>'<iconify-icon icon="ph:check-circle" class="me-1"></iconify-icon> Dikonfirmasi',
                'shipped'=>'<iconify-icon icon="ph:truck" class="me-1"></iconify-icon> Dikirim',
                'delivered'=>'<iconify-icon icon="ph:package" class="me-1"></iconify-icon> Selesai',
                'cancelled'=>'<iconify-icon icon="ph:x-circle" class="me-1"></iconify-icon> Dibatalkan'
            ];
            foreach ($statusInfo as $key => $label):
                $count = $statusCounts[$key] ?? 0;
            ?>
            <a href="/admin/orders.php?status=<?= $key ?>"
               class="btn-<?= $filterStatus === $key ? 'primary' : 'secondary' ?>-custom"
               style="padding:0.4rem 1rem;font-size:0.85rem;">
                <?= $label ?> (<?= $count ?>)
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Search -->
        <form method="GET" class="mb-4">
            <?php if ($filterStatus): ?>
            <input type="hidden" name="status" value="<?= e($filterStatus) ?>">
            <?php endif; ?>
            <div class="filter-bar" style="padding:1rem 1.5rem;">
                <div class="row g-3 align-items-center">
                    <div class="col-md-9">
                        <div class="search-input-wrapper">
                            <iconify-icon icon="ph:magnifying-glass" class="search-icon"></iconify-icon>
                            <input type="text" name="search" class="search-input"
                                   placeholder="Cari nama pembeli atau judul buku..."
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
                <h2 class="table-card-title">Daftar Pesanan (<?= count($orders) ?>)</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Pembeli</th>
                            <th>Buku</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="8" class="text-center" style="padding:3rem;color:var(--text-muted);">
                            Tidak ada pesanan ditemukan
                        </td></tr>
                    <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td style="color:var(--primary-light);font-weight:700;">#<?= $o['id_orders'] ?></td>
                            <td>
                                <div style="font-weight:600;color:var(--text-primary);"><?= e($o['user_name']) ?></div>
                                <div style="font-size:0.78rem;color:var(--text-muted);"><?= e($o['user_email']) ?></div>
                            </td>
                            <td>
                                <div style="font-weight:500;color:var(--text-primary);max-width:200px;">
                                    <?= e(mb_substr($o['book_title'], 0, 30)) ?>
                                </div>
                                <div style="font-size:0.78rem;color:var(--text-muted);"><?= e($o['book_author']) ?></div>
                            </td>
                            <td><?= $o['quantity'] ?>x</td>
                            <td style="font-weight:700;color:var(--text-primary);"><?= formatRupiah($o['total_price']) ?></td>
                            <td><span class="status-badge status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);">
                                <?= date('d M Y\nH:i', strtotime($o['ordered_at'])) ?>
                            </td>
                            <td>
                                <!-- Form Update Status (inline) -->
                                <form method="POST" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="order_id" value="<?= $o['id_orders'] ?>">
                                    <select name="status" class="filter-select" style="padding:0.3rem 0.5rem;font-size:0.8rem;width:130px;">
                                        <?php foreach (['pending','confirmed','shipped','delivered','cancelled'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-success-custom" style="white-space:nowrap;">
                                        <iconify-icon icon="ph:check-bold"></iconify-icon>
                                    </button>
                                </form>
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
