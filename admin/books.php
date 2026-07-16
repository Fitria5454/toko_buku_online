<?php
/**
 * BookNest - Admin: Kelola Buku
 * Operasi CRUD (Create, Read, Update, Delete) untuk data buku
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once '../includes/auth.php';
requireAdmin();

$db = getDB();

// =============================================
// PROSES AKSI (POST)
// =============================================
$action = $_REQUEST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- CREATE ---
    if ($action === 'create') {
        $title       = trim($_POST['title'] ?? '');
        $author      = trim($_POST['author'] ?? '');
        $isbn        = trim($_POST['isbn'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $price       = (float)($_POST['price'] ?? 0);
        $stock       = (int)($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($title && $author && $category_id > 0 && $price > 0) {
            $db->prepare("
                INSERT INTO books (id_categories, title, author, isbn, price, stock, description)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ")->execute([$category_id, $title, $author, $isbn, $price, $stock, $description]);
            setFlash("Buku \"$title\" berhasil ditambahkan!", 'success');
        } else {
            setFlash('Data buku tidak lengkap! Pastikan judul, pengarang, kategori, dan harga terisi.', 'danger');
        }
        header('Location: /admin/books.php');
        exit;
    }

    // --- UPDATE ---
    if ($action === 'update') {
        $id          = (int)($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $author      = trim($_POST['author'] ?? '');
        $isbn        = trim($_POST['isbn'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $price       = (float)($_POST['price'] ?? 0);
        $stock       = (int)($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');

        if ($id > 0 && $title && $author && $category_id > 0 && $price > 0) {
            $db->prepare("
                UPDATE books SET id_categories=?, title=?, author=?, isbn=?, price=?, stock=?, description=?
                WHERE id_books=?
            ")->execute([$category_id, $title, $author, $isbn, $price, $stock, $description, $id]);
            setFlash("Buku berhasil diperbarui!", 'success');
        } else {
            setFlash('Gagal memperbarui. Periksa kembali data yang dimasukkan.', 'danger');
        }
        header('Location: /admin/books.php');
        exit;
    }
}

// --- DELETE (GET) ---
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Cek apakah buku ada di pesanan
    $count    = $db->query("SELECT COUNT(*) FROM orders WHERE id_books=$id")->fetchColumn();

    if ($count > 0) {
        setFlash('Buku tidak bisa dihapus karena sudah ada dalam pesanan.', 'warning');
    } else {
        $db->prepare("DELETE FROM books WHERE id_books=?")->execute([$id]);
        setFlash('Buku berhasil dihapus.', 'success');
    }
    header('Location: /admin/books.php');
    exit;
}

// =============================================
// AMBIL DATA
// =============================================
$search  = trim($_GET['search'] ?? '');
$sql     = "SELECT b.*, c.name AS category_name FROM books b JOIN categories c ON b.id_categories=c.id_categories WHERE 1=1";
$params  = [];
if ($search) {
    $sql    .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%";
}
$sql .= " ORDER BY b.id_books DESC";
$stmt  = $db->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Edit mode: ambil data buku yang akan diedit
$editBook = null;
if (isset($_GET['edit'])) {
    $stmt2    = $db->prepare("SELECT * FROM books WHERE id_books=?");
    $stmt2->execute([(int)$_GET['edit']]);
    $editBook = $stmt2->fetch();
}

$pageTitle  = 'Kelola Buku - Admin BookNest';
$adminPage  = 'books';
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
        <!-- Topbar -->
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title"><iconify-icon icon="ph:book-open" class="me-2"></iconify-icon>Kelola Buku</h1>
                <p class="admin-page-subtitle">Tambah, edit, dan hapus data buku</p>
            </div>
            <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalBook" id="btnTambah">
                <iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah Buku
            </button>
        </div>

        <?= getFlashMessage() ?>

        <!-- Search Bar -->
        <form method="GET" class="mb-4">
            <div class="filter-bar" style="padding:1rem 1.5rem;">
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <div class="search-input-wrapper">
                            <iconify-icon icon="ph:magnifying-glass" class="search-icon"></iconify-icon>
                            <input type="text" name="search" class="search-input"
                                   placeholder="Cari judul atau pengarang..."
                                   value="<?= e($search) ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn-primary-custom w-100" style="justify-content:center;padding:0.75rem;">
                            <iconify-icon icon="ph:magnifying-glass"></iconify-icon> Cari
                        </button>
                    </div>
                    <?php if ($search): ?>
                    <div class="col-md-2">
                        <a href="/admin/books.php" class="btn-secondary-custom w-100" style="justify-content:center;padding:0.72rem;">
                            <iconify-icon icon="ph:x"></iconify-icon> Reset
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="table-card">
            <div class="table-card-header">
                <h2 class="table-card-title">Daftar Buku (<?= count($books) ?>)</h2>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="6" class="text-center" style="padding:3rem;color:var(--text-muted);">
                                Tidak ada buku ditemukan
                            </td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($books as $i => $book): 
                        $stockClass = $book['stock'] > 10 ? 'status-delivered' : ($book['stock'] > 0 ? 'status-pending' : 'status-cancelled');
                    ?>
                        <tr>
                            <td style="color:var(--text-muted);"><?= $i+1 ?></td>
                            <td>
                                <div style="font-weight:600;color:var(--text-primary);"><?= e($book['title']) ?></div>
                                <div style="font-size:0.8rem;color:var(--text-muted);">
                                    <iconify-icon icon="ph:user" class="me-1"></iconify-icon><?= e($book['author']) ?>
                                    <?php if ($book['isbn']): ?>
                                    | ISBN: <?= e($book['isbn']) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="book-category-badge"><?= e($book['category_name']) ?></span></td>
                            <td style="font-weight:700;color:var(--text-primary);"><?= formatRupiah($book['price']) ?></td>
                            <td>
                                <span class="status-badge <?= $stockClass ?>">
                                    <?= $book['stock'] ?> stok
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn-success-custom btn-edit"
                                            data-book='<?= json_encode($book) ?>'>
                                        <iconify-icon icon="ph:pencil-simple"></iconify-icon> Edit
                                    </button>
                                    <a href="/admin/books.php?action=delete&id=<?= $book['id_books'] ?>"
                                       class="btn-danger-custom"
                                       data-confirm="Yakin ingin menghapus buku \"<?= e($book['title']) ?>\"?">
                                        <iconify-icon icon="ph:trash"></iconify-icon> Hapus
                                    </a>
                                </div>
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

<!-- MODAL: Tambah / Edit Buku -->
<div class="modal fade" id="modalBook" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title" id="modalTitle" style="font-weight:700;">Tambah Buku Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="bookForm">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="formId" value="">

                <div class="modal-body" style="padding:2rem;">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label-custom">Judul Buku <span style="color:var(--danger)">*</span></label>
                            <input type="text" name="title" id="formTitle" class="form-input-custom"
                                   placeholder="Judul buku" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">Kategori <span style="color:var(--danger)">*</span></label>
                            <select name="category_id" id="formCategory" class="filter-select" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id_categories'] ?>"><?= e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Nama Pengarang <span style="color:var(--danger)">*</span></label>
                            <input type="text" name="author" id="formAuthor" class="form-input-custom"
                                   placeholder="Nama pengarang" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">ISBN</label>
                            <input type="text" name="isbn" id="formIsbn" class="form-input-custom"
                                   placeholder="978-xxx-xxx-xx-x">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Harga (Rp) <span style="color:var(--danger)">*</span></label>
                            <input type="number" name="price" id="formPrice" class="form-input-custom"
                                   placeholder="85000" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Stok</label>
                            <input type="number" name="stock" id="formStock" class="form-input-custom"
                                   placeholder="50" min="0" value="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Deskripsi Buku</label>
                            <textarea name="description" id="formDesc" class="form-input-custom" rows="4"
                                      placeholder="Deskripsi singkat tentang buku..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom" id="modalSubmitBtn">
                        <iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
<script>
    const modal      = new bootstrap.Modal(document.getElementById('modalBook'));
    const modalTitle = document.getElementById('modalTitle');
    const formAction = document.getElementById('formAction');
    const formId     = document.getElementById('formId');
    const submitBtn  = document.getElementById('modalSubmitBtn');

    // Tombol Tambah → Reset form
    document.getElementById('btnTambah').addEventListener('click', function() {
        modalTitle.textContent = 'Tambah Buku Baru';
        formAction.value = 'create';
        formId.value     = '';
        document.getElementById('bookForm').reset();
        submitBtn.innerHTML = '<iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah Buku';
    });

    // Tombol Edit → Isi form dengan data buku
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function() {
            const book = JSON.parse(this.dataset.book);
            modalTitle.textContent = 'Edit Buku';
            formAction.value = 'update';
            formId.value     = book.id;

            document.getElementById('formTitle').value    = book.title;
            document.getElementById('formAuthor').value   = book.author;
            document.getElementById('formIsbn').value     = book.isbn || '';
            document.getElementById('formPrice').value    = book.price;
            document.getElementById('formStock').value    = book.stock;
            document.getElementById('formDesc').value     = book.description || '';

            // Set kategori
            const catSel = document.getElementById('formCategory');
            for (let opt of catSel.options) {
                opt.selected = (opt.value == book.id_categories);
            }
            submitBtn.innerHTML = '<iconify-icon icon="ph:check-bold"></iconify-icon> Simpan Perubahan';
            modal.show();
        });
    });
</script>
</body>
</html>
