<?php

/**
 * BookNest - Halaman Pemesanan Buku
 * User memilih buku, menentukan jumlah, dan mengkonfirmasi pesanan
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once 'includes/auth.php';
requireLogin();

$db = getDB();
$bookId = (int)($_GET['book_id'] ?? 0);

// 1. Ambil data buku untuk detail halaman ini
$stmtBook = $db->prepare("SELECT b.*, c.name AS category_name FROM books b JOIN categories c ON b.id_categories = c.id_categories WHERE b.id_books = ?");
$stmtBook->execute([$bookId]);
$book = $stmtBook->fetch(); // <-- Variabel $book diisi di sini

// 2. Ambil data riwayat pesanan (yang barusan kita buat)
$stmtOrders = $db->prepare("
    SELECT o.*, b.title AS book_title, b.author, b.cover_img 
    FROM orders o 
    JOIN books b ON o.id_books = b.id_books 
    WHERE o.id_users = ? 
    ORDER BY o.ordered_at DESC
");
$stmtOrders->execute([$_SESSION['user_id']]);
$orders = $stmtOrders->fetchAll();

// Sekarang, pengecekan if (!$book) akan berjalan dengan benar!
if (!$book) {
    setFlash('Buku tidak ditemukan!', 'danger');
    header('Location: /index.php');
    exit;
}

if ($book['stock'] <= 0) {
    setFlash('Maaf, stok buku ini sudah habis.', 'warning');
    header('Location: /index.php');
    exit;
}

$error   = '';
$success = '';

// Proses form pemesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Logika untuk Admin (Update Status) - tetap ada untuk keamanan
    if (isset($_POST['update_status'])) {
        // ... (kode update status admin kamu)
    } 
    // 2. Logika untuk User (Pesan Buku)
    else {
        // MENANGKAP DATA DARI FORM HTML
        $qty   = (int)($_POST['quantity'] ?? 1);
        $notes = $_POST['notes'] ?? '';

        if ($qty <= 0 || $qty > $book['stock']) {
            $error = "Jumlah pesanan tidak valid atau stok tidak mencukupi.";
        } else {
            try {
                $db->beginTransaction();
                
                // Insert pesanan ke database
                $stmt = $db->prepare("INSERT INTO orders (id_users, id_books, quantity, total_price, notes, status, ordered_at) 
                                      VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
                
                $totalPrice = $qty * $book['price'];
                $stmt->execute([$_SESSION['user_id'], $book['id_books'], $qty, $totalPrice, $notes]);
                
                // Kurangi stok di tabel books
                $db->prepare("UPDATE books SET stock = stock - ? WHERE id_books = ?")
                   ->execute([$qty, $book['id_books']]);
                
                $db->commit();
                
                setFlash('Pesanan berhasil dibuat! Silakan tunggu konfirmasi.', 'success');
                header('Location: /index.php');
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                $error = "Terjadi kesalahan sistem saat memproses pesanan: " . $e->getMessage();
            }
        }
    }
}

 
$categoryEmojis = [
    'Fiksi' => '<iconify-icon icon="ph:book-open-text"></iconify-icon>',
    'Non-Fiksi' => '<iconify-icon icon="ph:newspaper"></iconify-icon>',
    'Teknologi' => '<iconify-icon icon="ph:laptop"></iconify-icon>',
    'Pendidikan' => '<iconify-icon icon="ph:graduation-cap"></iconify-icon>',
    'Bisnis' => '<iconify-icon icon="ph:briefcase"></iconify-icon>',
    'Sains' => '<iconify-icon icon="ph:flask"></iconify-icon>'
];
$pageTitle  = 'Pesan Buku - ' . $book['title'] . ' | BookNest';
$activePage = 'catalog';
require_once 'includes/header.php';
?>

<script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
<style>iconify-icon { display:inline-block; vertical-align:-0.15em; }</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb" style="background:none;padding:0;">
                    <li class="breadcrumb-item">
                        <a href="/index.php" style="color:var(--primary-light);text-decoration:none;">Beranda</a>
                    </li>
                    <li class="breadcrumb-item active" style="color:var(--text-muted);">Pesan Buku</li>
                </ol>
            </nav>

            <!-- Error Alert -->
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible alert-auto-hide mb-4" role="alert">
                <iconify-icon icon="ph:warning-circle" class="me-2"></iconify-icon><?= e($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Info Buku -->
                <div class="col-md-5">
                    <div class="book-card h-100">
                        <div class="book-card-cover" style="height:220px; padding:0; overflow:hidden; background:var(--bg-surface);">
                            <img src="/assets/images/covers/<?= e($book['cover_img'] ?? 'default.jpg') ?>"
                                 alt="<?= e($book['title']) ?>" 
                                 style="width:80%; height:100%; object-fit:contain; padding:10px;"
                                 onerror="this.src='/assets/images/covers/default.jpg';">
                        </div>
                        <div class="book-card-body">
                            <span class="book-category-badge"><?= e($book['category_name']) ?></span>
                            <h2 class="book-title" style="font-size:1.1rem;"><?= e($book['title']) ?></h2>
                            <p class="book-author"><iconify-icon icon="ph:user" class="me-1"></iconify-icon><?= e($book['author']) ?></p>
                            <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.6;">
                                <?= e($book['description'] ?? '') ?>
                            </p>
                            <hr style="border-color:var(--border-light);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);">Harga Satuan</div>
                                    <div class="book-price"><?= formatRupiah($book['price']) ?></div>
                                </div>
                                <div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);">Stok</div>
                                    <div style="font-weight:700;color:var(--success);"><?= $book['stock'] ?> tersisa</div>
                                </div>
                            </div>
                            <?php if ($book['isbn']): ?>
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-top:0.5rem;">
                                ISBN: <?= e($book['isbn']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Form Pemesanan -->
                <div class="col-md-7">
                    <div class="table-card">
                        <div class="table-card-header">
                            <h2 class="table-card-title"><iconify-icon icon="ph:shopping-cart" class="me-2"></iconify-icon>Form Pemesanan</h2>
                        </div>
                        <div style="padding:1.5rem;">
                            <form method="POST" id="orderForm">
                                <!-- Hidden book price for JS calculation -->
                                <input type="hidden" id="bookPrice" value="<?= $book['price'] ?>">

                                <!-- Quantity -->
                                <div class="form-group-custom">
                                    <label class="form-label-custom">Jumlah Pesanan</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <button type="button" id="qtyDecrease" 
                                                class="btn-secondary-custom" 
                                                style="padding:0.5rem 1rem;min-width:45px;justify-content:center;">
                                            <iconify-icon icon="ph:minus-bold"></iconify-icon>
                                        </button>
                                        <input type="number"
                                               id="quantity"
                                               name="quantity"
                                               class="form-input-custom text-center"
                                               value="1"
                                               min="1"
                                               max="<?= $book['stock'] ?>"
                                               style="width:80px;padding:0.5rem;">
                                        <button type="button" id="qtyIncrease"
                                                class="btn-secondary-custom"
                                                style="padding:0.5rem 1rem;min-width:45px;justify-content:center;">
                                            <iconify-icon icon="ph:plus-bold"></iconify-icon>
                                        </button>
                                        <span style="color:var(--text-muted);font-size:0.82rem;">
                                            Maks. <?= $book['stock'] ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- Catatan -->
                                <div class="form-group-custom">
                                    <label class="form-label-custom">Catatan <span style="color:var(--text-muted)">(opsional)</span></label>
                                    <textarea name="notes" class="form-input-custom" rows="3"
                                              placeholder="Catatan tambahan untuk pesanan Anda..."><?= e($_POST['notes'] ?? '') ?></textarea>
                                </div>

                                <!-- Summary -->
                                <div class="p-4 rounded-3 mb-4" style="background:var(--bg-surface);border:1px solid var(--border-color);">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span style="color:var(--text-secondary);">Harga Satuan</span>
                                        <span style="color:var(--text-primary);"><?= formatRupiah($book['price']) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span style="color:var(--text-secondary);">Jumlah</span>
                                        <span style="color:var(--text-primary);" id="qtyDisplay">1</span>
                                    </div>
                                    <hr style="border-color:var(--border-light);">
                                    <div class="d-flex justify-content-between">
                                        <span style="font-weight:700;color:var(--text-primary);">Total</span>
                                        <span style="font-weight:800;font-size:1.2rem;" class="text-gradient" id="totalDisplay">
                                            <?= formatRupiah($book['price']) ?>
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="btn-primary-custom w-100" 
                                        style="justify-content:center;padding:0.9rem;">
                                    <iconify-icon icon="ph:bag-check"></iconify-icon> Konfirmasi Pesanan
                                </button>
                                <a href="/index.php" class="btn-secondary-custom w-100 mt-2"
                                   style="justify-content:center;">
                                    <iconify-icon icon="ph:arrow-left"></iconify-icon> Batalkan
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Update qty display on change
document.getElementById('quantity').addEventListener('input', function() {
    document.getElementById('qtyDisplay').textContent = this.value;
});
</script>

<?php require_once 'includes/footer.php'; ?>
