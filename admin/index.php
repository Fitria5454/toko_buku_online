<?php
/**
 * BookNest - Admin Dashboard (Beranda Panel Admin)
 * Menampilkan statistik dan ringkasan data toko dengan Cover Buku
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once '../includes/auth.php';
requireAdmin(); // Hanya admin yang bisa akses

$db = getDB();

// --- Statistik Utama ---
$totalBooks  = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalUsers  = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue= $db->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

// Pesanan terbaru (5 terakhir) - DIUBAH agar mengambil data cover_img
$recentOrders = $db->query("
    SELECT o.*, u.name AS user_name, b.title AS book_title, b.cover_img
    FROM orders o
    JOIN users u ON o.id_users = u.id_users
    JOIN books b ON o.id_books = b.id_books
    ORDER BY o.ordered_at DESC
    LIMIT 5
")->fetchAll();

// Buku stok menipis (stok <= 5)
$lowStockBooks = $db->query("
    SELECT b.*, c.name AS category_name
    FROM books b JOIN categories c ON b.id_categories = c.id_categories
    WHERE b.stock <= 5
    ORDER BY b.stock ASC
")->fetchAll();

// Pesanan per status
$orderStats = $db->query("
    SELECT status, COUNT(*) AS jumlah
    FROM orders GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle   = 'Dashboard Admin - BookNest';
$activePage  = 'admin';
$adminPage   = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
</head>
<body>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <?php require_once 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-content">
        <!-- Topbar -->
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title">Dashboard</h1>
                <p class="admin-page-subtitle">Ringkasan aktivitas toko BookNest</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span style="font-size:0.85rem;color:var(--text-muted);">
                    <i class="bi bi-calendar me-1"></i><?= date('d F Y') ?>
                </span>
                <a href="/index.php" target="_blank" class="btn-secondary-custom" style="padding:0.4rem 1rem;font-size:0.85rem;">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Toko
                </a>
            </div>
        </div>

        <?= getFlashMessage() ?>

        <!-- Stat Cards -->
        <div class="row g-4 mb-5">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card purple">
                    <div class="stat-icon">📚</div>
                    <div class="stat-value" data-target="<?= $totalBooks ?>"><?= $totalBooks ?></div>
                    <div class="stat-label">Total Buku</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card green">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value" data-target="<?= $totalUsers ?>"><?= $totalUsers ?></div>
                    <div class="stat-label">Total Pengguna</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card yellow">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-value" data-target="<?= $totalOrders ?>"><?= $totalOrders ?></div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card red">
                    <div class="stat-icon">💰</div>
                    <div class="stat-value" style="font-size:1.3rem;"><?= formatRupiah($totalRevenue) ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Status Pesanan -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">📊 Status Pesanan</h2>
                    </div>
                    <div class="d-flex flex-wrap gap-3 p-4">
                        <?php
                        $statusInfo = [
                            'pending'   => ['Menunggu', 'warning', '⏳'],
                            'confirmed' => ['Dikonfirmasi', 'info', '✅'],
                            'shipped'   => ['Dikirim', 'primary', '🚚'],
                            'delivered' => ['Selesai', 'success', '📦'],
                            'cancelled' => ['Dibatalkan', 'danger', '❌'],
                        ];
                        foreach ($statusInfo as $key => [$label, $color, $icon]):
                            $count = $orderStats[$key] ?? 0;
                        ?>
                        <div style="flex:1;min-width:120px;text-align:center;background:var(--bg-surface);
                                    border:1px solid var(--border-light);border-radius:var(--radius-md);padding:1rem;">
                            <div style="font-size:1.5rem;"><?= $icon ?></div>
                            <div style="font-size:1.8rem;font-weight:800;color:var(--text-primary);"><?= $count ?></div>
                            <div class="status-badge status-<?= $key ?>"><?= $label ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Pesanan Terbaru -->
            <div class="col-lg-7">
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">🕐 Pesanan Terbaru</h2>
                        <a href="/admin/orders.php" style="color:var(--primary-light);font-size:0.85rem;text-decoration:none;">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon">📭</div>
                        <div class="empty-state-title">Belum ada pesanan</div>
                    </div>
                    <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Pembeli</th>
                                <th>Buku</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentOrders as $o): 
                            $imgName = !empty($o['cover_img']) ? $o['cover_img'] : 'default.jpg';
                            $imgSrc  = '/assets/images/covers/' . $imgName;
                        ?>
                            <tr>
                                <td style="font-weight:600;"><?= e($o['user_name']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="/assets/images/covers/<?= e($o['cover_img'] ?? 'default.jpg') ?>" 
                                            style="width: 40px; height: 50px; object-fit: cover; border-radius: 4px;"
                                            onerror="this.src='/assets/images/covers/default.jpg';">
                                        <span><?= e($o['book_title']) ?></span>
                                    </div>
                                </td>
                                <td><?= formatRupiah($o['total_price']) ?></td>
                                <td><span class="status-badge status-<?= $o['status'] ?>"><?= $o['status'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="col-lg-5">
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">⚠️ Stok Menipis</h2>
                        <a href="/admin/books.php" style="color:var(--primary-light);font-size:0.85rem;text-decoration:none;">
                            Kelola <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <?php if (empty($lowStockBooks)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-state-icon">✅</div>
                        <div class="empty-state-title">Semua stok aman</div>
                    </div>
                    <?php else: ?>
                    <table class="data-table">
                        <thead><tr><th>Buku</th><th>Stok</th></tr></thead>
                        <tbody>
                        <?php foreach ($lowStockBooks as $lb): 
                            $imgName = !empty($lb['cover_img']) ? $lb['cover_img'] : 'default.jpg';
                            $imgSrc  = '/assets/images/covers/' . $imgName;
                        ?>
                            <tr>
                                <td style="max-width:180px;">
                                    <!-- Menampilkan Cover Buku Kecil di Tabel Admin -->
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= $imgSrc ?>" style="width: 35px; height: 45px; object-fit: cover; border-radius: 4px;" alt="">
                                        <div>
                                            <div style="font-weight:600;font-size:0.85rem;color:var(--text-primary);">
                                                <?= e(mb_substr($lb['title'], 0, 25)) ?>
                                            </div>
                                            <div style="font-size:0.75rem;color:var(--text-muted);"><?= e($lb['author']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge <?= $lb['stock'] == 0 ? 'status-cancelled' : 'status-pending' ?>">
                                        <?= $lb['stock'] ?> sisa
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>