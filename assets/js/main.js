/* BookNest - JavaScript Utama */

document.addEventListener('DOMContentLoaded', function () {

    // =============================================
    // SEARCH & FILTER BUKU (Halaman Utama)
    // =============================================
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const bookCards = document.querySelectorAll('.book-item');
    const bookCount = document.getElementById('bookCount');

    function filterBooks() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedCategory = categoryFilter ? categoryFilter.value : '';
        let visibleCount = 0;

        bookCards.forEach(card => {
            const title = card.dataset.title?.toLowerCase() || '';
            const author = card.dataset.author?.toLowerCase() || '';
            const category = card.dataset.category || '';

            const matchSearch = !searchTerm || title.includes(searchTerm) || author.includes(searchTerm);
            const matchCategory = !selectedCategory || category === selectedCategory;

            if (matchSearch && matchCategory) {
                card.style.display = 'block';
                card.style.animation = 'fadeInUp 0.3s ease forwards';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (bookCount) {
            bookCount.textContent = visibleCount + ' buku ditemukan';
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterBooks);
    if (categoryFilter) categoryFilter.addEventListener('change', filterBooks);

    // =============================================
    // KONFIRMASI HAPUS
    // =============================================
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const message = this.dataset.confirm || 'Apakah Anda yakin ingin menghapus data ini?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // =============================================
    // AUTO HIDE ALERT
    // =============================================
    setTimeout(() => {
        document.querySelectorAll('.alert-auto-hide').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 4000);

    // =============================================
    // QUANTITY INPUT (Halaman Order)
    // =============================================
    const qtyInput = document.getElementById('quantity');
    const qtyIncrease = document.getElementById('qtyIncrease');
    const qtyDecrease = document.getElementById('qtyDecrease');
    const totalDisplay = document.getElementById('totalDisplay');
    const bookPrice = parseFloat(document.getElementById('bookPrice')?.value || 0);

    function updateTotal() {
        if (qtyInput && totalDisplay) {
            const qty = parseInt(qtyInput.value) || 1;
            const total = qty * bookPrice;
            totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }

    if (qtyIncrease) {
        qtyIncrease.addEventListener('click', () => {
            const maxStock = parseInt(qtyInput.max) || 99;
            if (parseInt(qtyInput.value) < maxStock) {
                qtyInput.value = parseInt(qtyInput.value) + 1;
                updateTotal();
            }
        });
    }

    if (qtyDecrease) {
        qtyDecrease.addEventListener('click', () => {
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
                updateTotal();
            }
        });
    }

    if (qtyInput) {
        qtyInput.addEventListener('input', updateTotal);
        updateTotal();
    }

    // =============================================
    // MOBILE SIDEBAR TOGGLE
    // =============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');

    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => {
            adminSidebar.classList.toggle('sidebar-open');
        });
    }

    // =============================================
    // TOGGLE DARK / LIGHT MODE
    // =============================================
    const themeToggleBtn = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    // Fungsi untuk memperbarui ikon Matahari/Bulan
    function updateThemeIcon() {
        if (!themeIcon) return;
        if (document.body.classList.contains('light-mode')) {
            themeIcon.className = 'bi bi-sun-fill';
            themeIcon.style.color = '#F6C000'; // Warna kuning
        } else {
            themeIcon.className = 'bi bi-moon-stars';
            themeIcon.style.color = 'var(--text-primary)'; // Warna bawaan
        }
    }

    // Jalankan pengecekan ikon saat pertama kali web dimuat
    updateThemeIcon();

    // Event ketika tombol diklik
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            const isLight = document.body.classList.contains('light-mode');

            // Simpan memori pilihan user di browser
            localStorage.setItem('theme', isLight ? 'light' : 'dark');

            updateThemeIcon();
        });
    }

    // =============================================
    // TOOLTIP BOOTSTRAP
    // =============================================
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(el => new bootstrap.Tooltip(el));

    // =============================================
    // ANIMASI ANGKA STAT CARDS (Admin Dashboard)
    // =============================================
    const statValues = document.querySelectorAll('.stat-value[data-target]');
    statValues.forEach(el => {
        const target = parseInt(el.dataset.target);
        let current = 0;
        const step = Math.ceil(target / 30);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString('id-ID');
            if (current >= target) clearInterval(timer);
        }, 40);
    });
});

// Fade-in-up animation keyframes via JS
const style = document.createElement('style');
style.textContent = `
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}
`;
document.head.appendChild(style);