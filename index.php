<?php
/**
 * BookNest - Halaman Utama (Toko / Katalog Buku)
 * Menampilkan hero section dan daftar buku dengan cover
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once 'includes/auth.php';

$db = getDB();

// Ambil semua kategori untuk filter
$categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Filter berdasarkan pencarian dan kategori
$search   = trim($_GET['search'] ?? '');
$catId    = (int)($_GET['category'] ?? 0);

$sql    = "SELECT b.*, c.name AS category_name 
            FROM books b 
            JOIN categories c ON b.id_categories = c.id_categories
            WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql    .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($catId > 0) {
    $sql    .= " AND b.id_categories = ?";
    $params[] = $catId;
}
$sql .= " ORDER BY b.created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

// Statistik untuk hero section
$totalBooks = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalCats  = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();

$pageTitle  = 'BookNest - Toko Buku Online Terpercaya';
$activePage = 'home';
require_once 'includes/header.php';
?>

<!-- =============================================
     HERO SECTION
     ============================================= -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="section-badge mb-3"><iconify-icon icon="ph:books" class="me-1"></iconify-icon> Toko Buku Online #1</div>
                <h1 class="hero-title">Temukan Buku <br> <span class="highlight">Favoritmu</span> di Sini</h1>
                <p class="hero-subtitle">Ribuan koleksi buku pilihan. Dari fiksi, teknologi, hingga bisnis — semua ada di BookNest.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#katalog" class="btn-primary-custom"><iconify-icon icon="ph:magnifying-glass" class="me-1"></iconify-icon> Jelajahi Katalog</a>
                    <?php if (!isLoggedIn()): ?>
                    <a href="/register.php" class="btn-secondary-custom"><iconify-icon icon="ph:user-plus" class="me-1"></iconify-icon> Daftar Gratis</a>
                    <?php endif; ?>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat-item"><span class="hero-stat-num"><?= $totalBooks ?>+</span><span class="hero-stat-label">Judul Buku</span></div>
                    <div class="hero-stat-item"><span class="hero-stat-num"><?= $totalUsers ?>+</span><span class="hero-stat-label">Pembaca</span></div>
                    <div class="hero-stat-item"><span class="hero-stat-num"><?= $totalCats ?>+</span><span class="hero-stat-label">Kategori</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =============================================
     KATALOG BUKU
     ============================================= -->
<section id="katalog" class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Katalog Buku</h2>
        </div>

        <div class="row g-4">
            <?php foreach ($books as $book): 
                $stockClass = $book['stock'] > 10 ? 'stock-available' : ($book['stock'] > 0 ? 'stock-low' : 'stock-empty');
                $stockText  = $book['stock'] > 10 ? 'Tersedia' : ($book['stock'] > 0 ? 'Stok Terbatas' : 'Habis');
                // Path gambar dari database
                $coverPath = !empty($book['cover_img']) ? 'assets/images/covers/' . $book['cover_img'] : 'assets/images/covers/default.jpg';
            ?>
            <div class="col-sm-6 col-md-4 col-xl-3">
                <div class="book-card h-100 d-flex flex-column">
                    <!-- TAMPILAN COVER BUKU -->
                    <div class="book-card-cover" style="padding:0; overflow:hidden; height:220px; background:#f8f9fa;">
                        <img src="<?= $coverPath ?>" 
                             alt="<?= e($book['title']) ?>" 
                             style="width:100%; height:100%; object-fit:cover;"
                             onerror="this.src='assets/images/covers/default.jpg';">
                    </div>

                    <div class="book-card-body d-flex flex-column flex-grow-1 p-3">
                        <span class="book-category-badge mb-2"><?= e($book['category_name']) ?></span>
                        <h3 class="book-title"><?= e($book['title']) ?></h3>
                        <p class="book-author"><iconify-icon icon="ph:user" class="me-1"></iconify-icon><?= e($book['author']) ?></p>
                        
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <span class="book-price"><?= formatRupiah($book['price']) ?></span>
                            <span class="book-stock-badge <?= $stockClass ?>"><?= $stockText ?></span>
                        </div>

                        <div class="mt-3">
                            <?php if ($book['stock'] > 0): ?>
                                <?php if (isLoggedIn()): ?>
                                <a href="/order.php?book_id=<?= $book['id_books'] ?>" class="btn-primary-custom w-100 justify-content-center">Pesan Sekarang</a>
                                <?php else: ?>
                                <a href="/login.php" class="btn-secondary-custom w-100 justify-content-center">Login untuk Pesan</a>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn-danger-custom w-100" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>