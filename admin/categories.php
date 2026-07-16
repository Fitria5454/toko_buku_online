<?php
/**
 * BookNest - Admin: Kelola Kategori
 * Operasi CRUD untuk data kategori buku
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CREATE
    if ($action === 'create') {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($name) {
            $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)")
               ->execute([$name, $description]);
            setFlash("Kategori \"$name\" berhasil ditambahkan!", 'success');
        } else {
            setFlash('Nama kategori tidak boleh kosong!', 'danger');
        }
        header('Location: /admin/categories.php');
        exit;
    }

    // UPDATE
    if ($action === 'update') {
        $id          = (int)($_POST['id'] ?? 0);
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($id > 0 && $name) {
            $db->prepare("UPDATE categories SET name=?, description=? WHERE id_categories=?")
               ->execute([$name, $description, $id]);
            setFlash("Kategori berhasil diperbarui!", 'success');
        } else {
            setFlash('Nama kategori tidak boleh kosong!', 'danger');
        }
        header('Location: /admin/categories.php');
        exit;
    }
}

// DELETE
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Cek apakah kategori masih dipakai buku
    $bookCount = $db->query("SELECT COUNT(*) FROM books WHERE id_categories=$id")->fetchColumn();
    if ($bookCount > 0) {
        setFlash("Kategori tidak bisa dihapus karena masih digunakan oleh $bookCount buku.", 'warning');
    } else {
        $db->prepare("DELETE FROM categories WHERE id_categories=?")->execute([$id]);
        setFlash('Kategori berhasil dihapus.', 'success');
    }
    header('Location: /admin/categories.php');
    exit;
}

// Ambil semua kategori + jumlah buku per kategori
$categories = $db->query("
    SELECT c.*, COUNT(b.id_books) AS book_count
    FROM categories c
    LEFT JOIN books b ON c.id_categories = b.id_categories
    GROUP BY c.id_categories
    ORDER BY c.name ASC
")->fetchAll();

$pageTitle = 'Kelola Kategori - Admin BookNest';
$adminPage = 'categories';

$categoryEmojis = [
    'Fiksi' => '<iconify-icon icon="ph:book-open-text"></iconify-icon>',
    'Non-Fiksi' => '<iconify-icon icon="ph:newspaper"></iconify-icon>',
    'Teknologi' => '<iconify-icon icon="ph:laptop"></iconify-icon>',
    'Pendidikan' => '<iconify-icon icon="ph:graduation-cap"></iconify-icon>',
    'Bisnis' => '<iconify-icon icon="ph:briefcase"></iconify-icon>',
    'Sains' => '<iconify-icon icon="ph:flask"></iconify-icon>'
];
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
                <h1 class="admin-page-title"><iconify-icon icon="ph:squares-four" class="me-2"></iconify-icon>Kelola Kategori</h1>
                <p class="admin-page-subtitle">Tambah dan kelola kategori buku</p>
            </div>
            <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalCategory" id="btnTambah">
                <iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah Kategori
            </button>
        </div>

        <?= getFlashMessage() ?>

        <div class="row g-4">
            <!-- Grid Kategori -->
            <?php foreach ($categories as $cat): 
                $emoji = $categoryEmojis[$cat['name']] ?? '<iconify-icon icon="ph:folder"></iconify-icon>';
            ?>
            <div class="col-sm-6 col-lg-4">
                <div class="stat-card" style="cursor:default;">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1rem;">
                        <div style="font-size:2.5rem;"><?= $emoji ?></div>
                        <div class="d-flex gap-2">
                            <button class="btn-success-custom btn-edit-cat"
                                    data-id="<?= $cat['id_categories'] ?>"
                                    data-name="<?= e($cat['name']) ?>"
                                    data-desc="<?= e($cat['description'] ?? '') ?>">
                                <iconify-icon icon="ph:pencil-simple"></iconify-icon>
                            </button>
                            <a href="/admin/categories.php?action=delete&id=<?= $cat['id_categories'] ?>"
                               class="btn-danger-custom"
                               data-confirm="Hapus kategori \"<?= e($cat['name']) ?>\"?">
                                <iconify-icon icon="ph:trash"></iconify-icon>
                            </a>
                        </div>
                    </div>
                    <div style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:0.3rem;">
                        <?= e($cat['name']) ?>
                    </div>
                    <div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">
                        <?= e($cat['description'] ?? '-') ?>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="book-category-badge"><?= $cat['book_count'] ?> Buku</span>
                        <a href="/admin/books.php" style="font-size:0.8rem;color:var(--primary-light);text-decoration:none;">
                            Lihat buku →
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($categories)): ?>
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-state-icon"><iconify-icon icon="ph:squares-four"></iconify-icon></div>
                    <div class="empty-state-title">Belum ada kategori</div>
                    <button class="btn-primary-custom mt-3" data-bs-toggle="modal" data-bs-target="#modalCategory">
                        Tambah Kategori Pertama
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- MODAL Tambah/Edit Kategori -->
<div class="modal fade" id="modalCategory" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title" id="catModalTitle" style="font-weight:700;">Tambah Kategori</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" id="catAction" value="create">
                <input type="hidden" name="id" id="catId" value="">
                <div class="modal-body" style="padding:2rem;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Nama Kategori <span style="color:var(--danger)">*</span></label>
                        <input type="text" name="name" id="catName" class="form-input-custom"
                               placeholder="cth: Fiksi, Teknologi..." required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Deskripsi</label>
                        <textarea name="description" id="catDesc" class="form-input-custom" rows="3"
                                  placeholder="Deskripsi singkat kategori ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom" id="catSubmitBtn">
                        <iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
<script>
    const catModal = new bootstrap.Modal(document.getElementById('modalCategory'));

    document.getElementById('btnTambah').addEventListener('click', function() {
        document.getElementById('catModalTitle').textContent = 'Tambah Kategori';
        document.getElementById('catAction').value = 'create';
        document.getElementById('catId').value     = '';
        document.getElementById('catName').value   = '';
        document.getElementById('catDesc').value   = '';
        document.getElementById('catSubmitBtn').innerHTML = '<iconify-icon icon="ph:plus-bold"></iconify-icon> Tambah';
    });

    document.querySelectorAll('.btn-edit-cat').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('catModalTitle').textContent = 'Edit Kategori';
            document.getElementById('catAction').value = 'update';
            document.getElementById('catId').value     = this.dataset.id;
            document.getElementById('catName').value   = this.dataset.name;
            document.getElementById('catDesc').value   = this.dataset.desc;
            document.getElementById('catSubmitBtn').innerHTML = '<iconify-icon icon="ph:check-bold"></iconify-icon> Simpan';
            catModal.show();
        });
    });
</script>
</body>
</html>
