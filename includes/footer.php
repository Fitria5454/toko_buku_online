<?php
/**
 * BookNest - Footer Template
 * Digunakan di semua halaman publik
 */
?>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <!-- Brand -->
            <div class="col-lg-4">
                <div class="footer-brand"><iconify-icon icon="ph:book-open-text"></iconify-icon> BookNest</div>
                <p class="footer-tagline mb-3">Temukan ribuan buku pilihan terbaik dengan harga terjangkau. Belanja mudah, nyaman, dan terpercaya.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="footer-link" style="font-size:1.3rem;"><iconify-icon icon="ph:instagram-logo"></iconify-icon></a>
                    <a href="#" class="footer-link" style="font-size:1.3rem;"><iconify-icon icon="ph:x-logo"></iconify-icon></a>
                    <a href="#" class="footer-link" style="font-size:1.3rem;"><iconify-icon icon="ph:facebook-logo"></iconify-icon></a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="col-sm-6 col-lg-2">
                <h6 class="footer-heading">Navigasi</h6>
                <a href="/index.php" class="footer-link">Beranda</a>
                <a href="/index.php#katalog" class="footer-link">Katalog</a>
                <a href="/login.php" class="footer-link">Login</a>
                <a href="/register.php" class="footer-link">Daftar</a>
            </div>

            <!-- Kategori -->
            <div class="col-sm-6 col-lg-3">
                <h6 class="footer-heading">Kategori Populer</h6>
                <a href="/index.php?category=3" class="footer-link">Teknologi</a>
                <a href="/index.php?category=1" class="footer-link">Fiksi</a>
                <a href="/index.php?category=5" class="footer-link">Bisnis</a>
                <a href="/index.php?category=4" class="footer-link">Pendidikan</a>
            </div>

            <!-- Kontak -->
            <div class="col-lg-3">
                <h6 class="footer-heading">Kontak</h6>
                <p class="footer-link"><iconify-icon icon="ph:envelope-simple" class="me-2"></iconify-icon>info@booknest.id</p>
                <p class="footer-link"><iconify-icon icon="ph:phone" class="me-2"></iconify-icon>+62 812-3456-7890</p>
                <p class="footer-link"><iconify-icon icon="ph:map-pin" class="me-2"></iconify-icon>Jl. Pustaka No. 1, Kota Buku</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 BookNest. Dibuat dengan <iconify-icon icon="ph:heart-fill" style="color:red;"></iconify-icon> oleh <strong>Kelompok 1</strong> — Pemrograman Web 2B</p>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="/assets/js/main.js"></script>
</body>
</html>
